#!/usr/bin/env bash
# Zero-downtime release activation on cPanel. Added by `nexus-ship kit`.
# Layout:  $ROOT/releases/<release>  $ROOT/shared/{.env,storage}  $ROOT/current -> releases/<release>
# The subdomain's document root points at $ROOT/current/public.
# The release tarball is uploaded next to this script, in the deploy user's private incoming folder.
set -euo pipefail

ROOT="${1:?usage: activate.sh <root> <release>}"
RELEASE="${2:?usage: activate.sh <root> <release>}"
KEEP=5
PHP="${PHP_BIN:-php}"
INCOMING="$(cd "$(dirname "$0")" && pwd)"
TARBALL="$INCOMING/$RELEASE.tar.gz"

mkdir -p "$ROOT/releases" "$ROOT/shared/storage"/{app/public,framework/{cache,sessions,views},logs}
DIR="$ROOT/releases/$RELEASE"

# If anything fails before the release goes live, remove the half-built folder so releases/
# only ever holds releases that were activated (the workflow's rollback relies on this).
cleanup() {
  if [ $? -ne 0 ] && [ "$(readlink "$ROOT/current" 2>/dev/null)" != "$DIR" ]; then
    rm -rf "$DIR"
  fi
  rm -f "$TARBALL"
}
trap cleanup EXIT

[ -f "$ROOT/shared/.env" ] || { echo "Missing $ROOT/shared/.env — create it from .env.example first."; exit 1; }

mkdir -p "$DIR"
tar -xzf "$TARBALL" -C "$DIR"

ln -sfn "$ROOT/shared/.env" "$DIR/.env"
rm -rf "$DIR/storage" && ln -sfn "$ROOT/shared/storage" "$DIR/storage"

cd "$DIR"
"$PHP" artisan migrate --force
# Project-specific steps (seeders and so on) go in deploy/after-migrate.sh, run here if present.
[ -f deploy/after-migrate.sh ] && PHP="$PHP" bash deploy/after-migrate.sh
"$PHP" artisan optimize
"$PHP" artisan storage:link || true

# The web server (LiteSpeed as "nobody") must be able to walk down to public/ to serve CSS/JS/images;
# nothing else is opened up, and shared/ (.env, storage) stays private to the account.
chmod 711 "$ROOT" "$ROOT/releases" "$DIR"
chmod -R o+rX "$DIR/public"

# cPanel makes the document root ($ROOT/current/public) as plain folders, and can make it again after setup
# removed it. `current` has to be a link, so move a plain folder aside (kept, not deleted) before switching.
if [ -d "$ROOT/current" ] && [ ! -L "$ROOT/current" ]; then
  mv "$ROOT/current" "$ROOT/current.cpanel-$(date +%Y%m%d%H%M%S)"
fi
ln -sfn "$DIR" "$ROOT/current.tmp" && mv -Tf "$ROOT/current.tmp" "$ROOT/current"
"$PHP" artisan queue:restart || true

# Keep the last $KEEP releases.
ls -1dt "$ROOT"/releases/* | tail -n +$((KEEP + 1)) | xargs -r rm -rf
echo "Activated $RELEASE"
