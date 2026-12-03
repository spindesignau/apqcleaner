# Apqcleaner — Project state

> Read by every NexusOps agent before it starts work. Agents update this file at the end of each task.

## Current status
Existing laravel site brought into NexusOps on 2026-12-02 (from github.com/spindesignau/apqcleaner). Nothing has been changed in how it works.

## Recently completed
- 2026-12-02 — Brought into NexusOps: project notes added. The site's own code was not changed.
- 2026-12-02 — NexusOps compatibility check: .gitignore already covered vendor, node_modules, .env*, build output, logs and uploads (added `.claude/settings.local.json`); .env.example gained the missing `APQ_BACKUP_KEEP_DAYS`, `APQ_BACKUP_METHOD`, `MOBILEMESSAGE_BASE_URL`; the existing tests workflow (sqlite + MariaDB matrix, pint, lang check, artisan test) suits the app. No IMPORT-TODO.md needed (nothing failed to copy).

- 2026-12-03 — Staging deployed at eab8247 via `deploy-staging.yml` (earlier run failed with "Disk quota exceeded" on the staging cPanel account `spinwebsites`; re-run passed, /up and /login 200). `.nexus.json` staging deploy now points at `deploy-staging.yml` (the kit's `deploy.yml` isn't on GitHub's default branch, so dispatch 404'd).

## In progress
- Nothing recorded yet.

## Known issues / tech debt
- None recorded yet.

## Next up
- Check ARCHITECTURE.md: NexusOps wrote it from the files it found, so it may be incomplete.
- Needs a person/server for full NexusOps compatibility:
  - Deploy setup: `.nexus.json` still has placeholder health URLs (apqcleaner.example.com) and no environments; set real staging/production addresses and create `staging` and `main` branches.
  - Repo secrets/variables for deploy.yml (SSH host/user/path) or, for the live host, the pull deploy (publish-release.yml + cron on the server).
  - Cron on each server: `php artisan schedule:run` every minute, plus a queue worker (QUEUE_CONNECTION=database).
  - DNS for staging and production hostnames.
  - Server `.env` values (never in Git): APP_KEY, DB_*, XERO_*, MOBILEMESSAGE_*, APQ_ADMIN_*, MAIL_*.
  - GitHub's default branch is `claude/brave-fermat-5h2y4z`, not `main`; `deploy.yml` only exists on main/staging/dev, so the kit's deploy workflow can't be dispatched. Decide: change the default branch to `main`, or keep using `deploy-staging.yml` / `publish-release.yml`. `.nexus.json` production still names `deploy.yml` (untouched).
  - Staging account `spinwebsites` hit its disk quota once (21 GB used, many projects); watch it.
