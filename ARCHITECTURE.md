# Apqcleaner — Architecture

> The rules agents must follow. Propose changes here before changing the code.
> First written by NexusOps on 2026-12-02 from the files in the project: check it and add what's missing.

## Stack
- Laravel 12.0 (PHP 8.2), Tailwind, Vite.
- Database: mariadb (from .env.example).

## Layout
- `.github/` — GitHub Actions (CI)
- `app/` — PHP application code
- `brand/`
- `config/` — settings
- `database/` — migrations and seeders
- `deploy/` — deploy scripts
- `docs/`
- `lang/`
- `public/` — the web root (what the browser can reach)
- `resources/` — views, front-end source
- `routes/` — URL routes
- `tests/` — automated tests

## Commands
- `php artisan test` — run the tests
- `npm run build` — build the front end

## Environments
| Environment | Address | Branch |
|---|---|---|
| Local | https://apqcleaner.test | `dev` |
| Staging | https://apqcleaner.spinstaging.com | `staging` |
| Production | https://apqcleaner.com.au | `main` |

### How each environment deploys
- **Staging** (cPanel account `spinwebsites`): push deploy, `deploy-staging.yml` runs on every push to `staging`.
- **Production** (cPanel account `apqclean` on Synergy Wholesale, `syn02ee.syd7.hostyourservices.net`): **pull deploy**. The host's firewall blocks SSH from GitHub, so nothing is pushed. `publish-release.yml` tests and builds the app and publishes a GitHub Release. A cron job on the server (`.github/scripts/pull-deploy.sh`) installs a new release within 5 minutes, backs up the database, migrates, checks `/up`, and rolls back if the check fails. Runbook: `docs/LAUNCH.md`.
- Production's `.env` lives only on the server (`~/apqcleaner/.env`), including the read-only GitHub deploy token (`GITHUB_DEPLOY_TOKEN`). Never commit it.
- NexusOps reaches the `apqclean` cPanel account through an API token kept in the Mac's Keychain (vault item `whm.<server id>.token`, or created by the Synergy "Connect" button). It is for viewing the account (domains, SSL, cron), not for SSH or file pushes.

## Conventions
- Work happens on `dev`; `staging` and `main` only move through NexusOps promotion.
- Keep secrets out of Git: `.env` files stay on the computer or server they belong to.

## Decisions
- 2026-12-02 — Brought into NexusOps (from github.com/spindesignau/apqcleaner).
- 2026-12-03 — Production is live at https://apqcleaner.com.au and deploys by pull (`publish-release.yml` + server cron), not by SSH push. `.nexus.json` production deploy names `publish-release.yml` with health `https://apqcleaner.com.au/up`.
- 2026-12-04 — Public page uses a champagne-gold highlight (`--color-gold*` tokens in `resources/css/app.css`) as the complement to navy and sage. Use it for emphasis only (buttons, heading highlights, ticker, number badges); gold text on light backgrounds must use `gold-700`. Motion on the page must respect `prefers-reduced-motion`.
- 2026-12-16 — Public page: heading emphasis is a tilted box with a moving dashed gold border (`.tagbox`, `.tagbox-dark` in `resources/css/app.css`), not a highlighter wipe. Sections use full-width photos behind their own text; services are compact tiles (six across). Public contact details live in `config/apq.php` (`contact.phone`, `contact.email`), not hard-coded in views.
- 2026-12-17 — Deleting a client is a soft delete via `ClientDeleter` (never a hard delete): past visits, invoices, timesheets and messages must keep their client, so those relations use `withTrashed()`. Imports ignore deleted clients when checking for duplicates.
