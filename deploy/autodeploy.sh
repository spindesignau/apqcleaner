#!/usr/bin/env bash
# Apqcleaner pull deploy, run by cron on the server every minute. Added by `nexus-ship kit`.
#
# The server's firewall keeps SSH closed to the internet, so GitHub can't push a release in. Instead the
# server pulls: Actions › Deploy (or `nexus-ship deploy`) moves the `production-ready` (or `staging-ready`)
# branch to the chosen commit of main plus its built front end, and this script deploys it when it changes.
# Outgoing connections only (GitHub over port 443), so no port needs opening.
#
# cPanel → Cron Jobs (every minute):
#   * * * * * PHP_BIN=/usr/local/bin/php /bin/bash $HOME/repositories/apqcleaner/deploy/autodeploy.sh
# (/usr/local/bin/php follows the account's CloudLinux PHP Selector version.)
# Staging, the same script with its own branch, folder and address:
#   * * * * * BRANCH=staging-ready ROOT=$HOME/apqcleaner-staging/app URL=https://apqcleaner-staging.example.com/up PHP_BIN=/usr/local/bin/php /bin/bash $HOME/repositories/apqcleaner/deploy/autodeploy.sh
#
# Each release is built in its own folder and switched in by deploy/activate.sh (migrations, caches,
# atomic `current` link, last 5 kept), so the site never runs half-updated code. Then it checks the site
# answers; if not, it points `current` back at the previous release. Quiet when there's nothing to do;
# prints only when something goes wrong, so cron emails you just then. A commit that fails isn't tried
# again until a new one is published. Full log: ~/logs/autodeploy-<branch>.log. Run it by hand the same
# way to deploy straight away.

set -uo pipefail

BRANCH="${BRANCH:-production-ready}"
STATE="${STATE:-$HOME/.autodeploy-$BRANCH}"
mkdir -p "$STATE"

# The deploy resets the repository this file lives in; bash reads scripts as it goes, so run from a copy.
if [ -z "${NEXUS_AUTODEPLOY_COPY:-}" ]; then
  cp "$0" "$STATE/run.sh"
  NEXUS_AUTODEPLOY_COPY=1 exec /bin/bash "$STATE/run.sh" "$@"
fi

REPO="${REPO:-$HOME/repositories/apqcleaner}"
ROOT="${ROOT:-$HOME/apqcleaner/app}"
URL="${URL:-https://apqcleaner.example.com/up}"
NEEDS_BUILD=1   # 1 = the release must carry public/build (the server has no Node)
PHP="${PHP_BIN:-php}"
# Cron's PATH is bare (/usr/bin:/bin), so look where cPanel and hand installs usually put Composer.
COMPOSER="${COMPOSER_BIN:-}"
if [ -z "$COMPOSER" ]; then
  for c in "$(command -v composer 2>/dev/null)" /usr/local/bin/composer /opt/cpanel/composer/bin/composer \
           "$HOME/bin/composer" "$HOME/bin/composer.phar" "$HOME/composer.phar"; do
    [ -n "$c" ] && [ -f "$c" ] && { COMPOSER="$c"; break; }
  done
  COMPOSER="${COMPOSER:-$HOME/bin/composer}"
fi
LOG="${LOG:-$HOME/logs/autodeploy-$BRANCH.log}"
mkdir -p "$(dirname "$LOG")"
export PHP_BIN="$PHP"

# One run at a time: a deploy outlasts the 1-minute interval; later runs just skip.
exec 9>"$STATE/lock"
flock -n 9 || exit 0

log()  { printf '%s %s\n' "$(date '+%F %T')" "$*" >> "$LOG"; }
fail() {
  log "FAILED: $*"
  # Say it once per problem, not every minute.
  if [ "$(cat "$STATE/last-error" 2>/dev/null)" != "$*" ]; then
    echo "$*" > "$STATE/last-error"
    echo "Apqcleaner auto-deploy ($BRANCH): $*"
    echo "Last lines of $LOG:"
    tail -n 30 "$LOG"
  fi
  exit 1
}

# Keep the log to a sensible size.
if [ -f "$LOG" ] && [ "$(wc -l < "$LOG")" -gt 5000 ]; then
  tail -n 2000 "$LOG" > "$LOG.tmp" && mv "$LOG.tmp" "$LOG"
fi

cd "$REPO" 2>/dev/null || fail "no Git repository at $REPO"
# Nothing published yet (a new project before its first promote): nothing to deploy and nothing to email about.
git ls-remote --exit-code origin "refs/heads/$BRANCH" >/dev/null 2>>"$LOG"
[ $? -eq 2 ] && exit 0
git fetch -q origin "+refs/heads/$BRANCH:refs/remotes/origin/$BRANCH" 2>>"$LOG" \
  || fail "couldn't fetch $BRANCH from GitHub"
rm -f "$STATE/last-error"

target=$(git rev-parse "origin/$BRANCH")
deployed=$(cat "$ROOT/current/.deployed-commit" 2>/dev/null || true)

[ "$target" = "$deployed" ] && exit 0
[ "$target" = "$(cat "$STATE/failed" 2>/dev/null)" ] && exit 0

log "Deploying $(git log -1 --format='%h %s' "$target")"
# From here on, a failure is about this commit: don't try it again every minute, wait for a new one.
give_up() { echo "$target" > "$STATE/failed"; fail "$@"; }
git checkout -q --detach "$target" 2>>"$LOG" || give_up "couldn't move $REPO to ${target:0:7}"

# Build the release: the published files (code + built front end), then the PHP packages from composer.lock.
RELEASE="$(date -u +%Y%m%d%H%M%S)-${target:0:7}"
BUILD="$STATE/build/$RELEASE"
INCOMING="$STATE/incoming"
rm -rf "$STATE/build" && mkdir -p "$BUILD" "$INCOMING"
git archive "$target" | tar -x -C "$BUILD" || give_up "couldn't unpack ${target:0:7}"
rm -rf "$BUILD/tests" "$BUILD/node_modules"
[ "$NEEDS_BUILD" = 0 ] || [ -f "$BUILD/public/build/manifest.json" ] || give_up "${target:0:7} has no built front end (public/build). Publish it with Actions › Deploy, not by pushing $BRANCH by hand"
[ -f "$BUILD/composer.lock" ] || give_up "${target:0:7} has no composer.lock"
echo "$target" > "$BUILD/.deployed-commit"

if ! (cd "$BUILD" && "$PHP" "$COMPOSER" install --no-dev --optimize-autoloader --no-interaction --prefer-dist --no-progress) >> "$LOG" 2>&1; then
  give_up "installing PHP packages for ${target:0:7} failed — the live site wasn't touched"
fi

# Hand over to activate.sh, which expects the release as a tarball next to itself.
(cd "$BUILD" && tar -czf "$INCOMING/$RELEASE.tar.gz" .) || give_up "couldn't package ${target:0:7}"
cp "$BUILD/deploy/activate.sh" "$INCOMING/activate.sh"
rm -rf "$STATE/build"

if ! bash "$INCOMING/activate.sh" "$ROOT" "$RELEASE" >> "$LOG" 2>&1; then
  give_up "activating ${target:0:7} failed — the previous release is still live"
fi

# Check the site answers. If it doesn't, put the previous release back (code only: migrations that ran stay).
code=000
for _ in 1 2 3 4 5; do
  code=$(curl -s -o /dev/null -w '%{http_code}' --max-time 30 "$URL" || true)
  [ "$code" = "200" ] && break
  sleep 5
done
if [ "$code" != "200" ]; then
  echo "$target" > "$STATE/failed"
  previous=$(ls -1 "$ROOT/releases" | grep -vx "$RELEASE" | sort | tail -n 1)
  if [ -n "$previous" ]; then
    ln -sfn "$ROOT/releases/$previous" "$ROOT/current.tmp" && mv -Tf "$ROOT/current.tmp" "$ROOT/current"
    (cd "$ROOT/current" && "$PHP" artisan optimize && "$PHP" artisan queue:restart) >> "$LOG" 2>&1 || true
    rm -rf "$ROOT/releases/$RELEASE"
    fail "deployed ${target:0:7}, but $URL answered HTTP $code, so it's rolled back to $previous"
  fi
  fail "deployed ${target:0:7}, but $URL answers HTTP $code and there's no earlier release to go back to"
fi
rm -f "$STATE/failed"
log "Deployed ${target:0:7} as $RELEASE — $URL answers 200"
