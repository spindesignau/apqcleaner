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
| Staging | not set up yet | `staging` |
| Production | not set up yet | `main` |

## Conventions
- Work happens on `dev`; `staging` and `main` only move through NexusOps promotion.
- Keep secrets out of Git: `.env` files stay on the computer or server they belong to.

## Decisions
- 2026-12-02 — Brought into NexusOps (from github.com/spindesignau/apqcleaner).
