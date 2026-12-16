# Apqcleaner — Project state

> Read by every NexusOps agent before it starts work. Agents update this file at the end of each task.

## Current status
Existing laravel site brought into NexusOps on 2026-12-02 (from github.com/spindesignau/apqcleaner). Nothing has been changed in how it works.

## Recently completed
- 2026-12-02 — Brought into NexusOps: project notes added. The site's own code was not changed.
- 2026-12-02 — NexusOps compatibility check: .gitignore already covered vendor, node_modules, .env*, build output, logs and uploads (added `.claude/settings.local.json`); .env.example gained the missing `APQ_BACKUP_KEEP_DAYS`, `APQ_BACKUP_METHOD`, `MOBILEMESSAGE_BASE_URL`; the existing tests workflow (sqlite + MariaDB matrix, pint, lang check, artisan test) suits the app. No IMPORT-TODO.md needed (nothing failed to copy).

- 2026-12-03 — Staging deployed at eab8247 via `deploy-staging.yml` (earlier run failed with "Disk quota exceeded" on the staging cPanel account `spinwebsites`; re-run passed, /up and /login 200). `.nexus.json` staging deploy now points at `deploy-staging.yml` (the kit's `deploy.yml` isn't on GitHub's default branch, so dispatch 404'd).

- 2026-12-03 — Production is live at https://apqcleaner.com.au on cPanel account `apqclean` (Synergy Wholesale, pull deploy, see `docs/LAUNCH.md`), and that account is now connected to NexusOps. `.nexus.json` production deploy now uses `publish-release.yml` (ref `main`) with health `https://apqcleaner.com.au/up`; staging health is `https://apqcleaner.spinstaging.com/up`. `ARCHITECTURE.md` environments table and deploy notes updated. Releasing to live = run `publish-release` (or push a `v*` tag); the server installs it within 5 minutes.

- 2026-12-03 — Public home page: `/` now shows [resources/views/landing.blade.php](resources/views/landing.blade.php) to visitors who are not signed in (signed-in users are still redirected to their start page; login stays at `/login`). Sections from `APQ_About_Us_English.pdf`: About Us, Our Team, Our Approach, Our Philosophy, Our Commitment, then Contact Us at the bottom. Logo top left, menu across the top with scroll highlighting, scroll-in animations (`resources/js/landing.js`, `resources/css/app.css`), inline icons (`components/icon.blade.php`), photos in `public/images/about/`. Text is in `lang/{en,es}/landing.php` (Spanish is a draft translation, needs review). Contact shows `MAIL_FROM_ADDRESS` and, if set, the business phone (Admin → SMS). PWA `start_url` is now `/login`. Tests: `tests/Feature/LandingPageTest.php`.

- 2026-12-04 — Staff import: new `php artisan apq:import:staff-list <file.json> [--commit]` ([app/Console/Commands/ImportStaffList.php](app/Console/Commands/ImportStaffList.php)) adds or updates staff by email (mobile, ABN, notes, weekday/Saturday/Sunday rates; ABN means contractor, otherwise casual; temporary passwords printed once, `must_change_password` set). The six team members' details are in `storage/app/private/staff-list.json` (gitignored, not in Git) and have **not** been loaded into any database yet. The system has no public-holiday rate, so $55 public-holiday pay is recorded in each person's notes only. Alba's Saturday/Sunday rates are blank (TBC), so weekends use her $40 weekday rate. Tests: `tests/Feature/ImportStaffListTest.php`.

- 2026-12-04 — Public page redesign (more dynamic): added a champagne-gold highlight colour (`gold`, `gold-400`, `gold-700`, `gold-50` in `resources/css/app.css`) alongside the navy/sage brand. [landing.blade.php](resources/views/landing.blade.php) now has a gradient hero with glows, a spinning dashed ring, tilting photo with floating chips and Ken Burns zoom, a wave divider, an overlapping stats strip with counters (2022 / 3 steps / 4 pillars), a gold scrolling ticker of the values, gold highlighter-wipe on headings, numbered steps, cards with a growing gold bar and turning watermark icons, parallax photos, a pull-quote card, and Contact as a dark panel with a gold sign-in card. The header has a gold scroll-progress bar and gold buttons with a ripple. Scripts in [resources/js/landing.js](resources/js/landing.js); everything moving is off for reduced-motion. All original text is kept; only short stat labels were added (`landing.stats.*`, en + es draft). Styling ideas came from the Jim's laundry reference page; none of its content was copied. The test now compares page text with tags stripped. Not viewed in a browser: the local site returns 500 because there is no local `.env`.

- 2026-12-04 — Services added to the public page: new **Our Services** section ([landing.blade.php](resources/views/landing.blade.php), menu item between Our Approach and Our Philosophy) from `APQ_Services_Clean.pdf` / `APQ_Services_Illustrated_Updated.pdf`: 01 Residential (Regular, Deep, Airbnb), 02 Commercial (Office, Business, Professional Spaces), 03 Specialised (End of Lease, Post-Construction, Window, Oven, BBQ, Steam, Appliance, Outdoor, Bespoke), then the "Our Commitment to Quality" note. Photos from the PDF are in `public/images/services/` (resized to 960px). BBQ Cleaning opens a 3-photo gallery. **No photo yet** for Airbnb, End of Lease, Post-Construction and Outdoor: they show a branded navy/gold tile until photos arrive (set the photo name in the `$groups` list at the top of the Blade file). Text in `lang/{en,es}/landing.php` under `services` (Spanish is a draft). Tests extended in `tests/Feature/LandingPageTest.php`.

- 2026-12-04 — Public page v3: the scrolling ticker is gone, replaced by a dark panel of eight value tiles (Sophistication, Discretion, Personalised attention, Professional standards, Belongings, Privacy, Routines, Small details) with a cursor-following gold glow and lift on hover. The page is now full width (no centred max-width; wider side padding on large screens). New gentle motion: hero headline words rise in one by one, twinkling gold sparks in the hero, a sheen across gold buttons, photos wipe in on scroll, glow follows the pointer over cards, and service cards lift on hover. All of it is off for reduced-motion. Not viewed in a browser (no local `.env`); tests and build pass.

- 2026-12-07 — Fixed staging promote CI failure (55 tests failed on sqlite): commit 59c29c7 had deleted `storage/framework/{cache/data,sessions,views}/.gitignore`, so those folders don't exist on a fresh checkout and Blade couldn't compile views. Restored the three files. Not run locally (this machine has no PHP sqlite driver).

- 2026-12-16 — Public page v4 ([landing.blade.php](resources/views/landing.blade.php), [partials/landing-service-tile.blade.php](resources/views/partials/landing-service-tile.blade.php), [components/landing-bg.blade.php](resources/views/components/landing-bg.blade.php)): new interactive hero (headline "Sophistication in every detail", full-width photo, pointer spotlight and drifting layers, rotating service name, Call / Email buttons); **About Us is its own section** with an edge-to-edge photo; heading highlight is now a tilted box with a marching dashed gold border (`.tagbox` / `.tagbox-dark`, replaces the gold wipe); the eight values are photo tiles that come alive on hover/focus/tap; Team and Commitment sit on full-width photos, Approach and Philosophy end with edge-to-edge photo strips; Services are compact tiles (Residential + Commercial side by side, 3 each; Specialised six across, with the quality note filling the last row). Phone **0466 993 688** and email **apqcleaningservice@gmail.com** are in the header, hero, Contact, footer and sign-in page (`config/apq.contact.*`, env `APQ_CONTACT_PHONE/EMAIL`; Admin → SMS business phone overrides the phone). Approach heading is now "Our Approach" (the tagline moved to the hero). Spanish text updated (draft). Not viewed in a browser (no local site); tests and build pass. Outgoing mail "from" address was not changed.

- 2026-12-16 — Yellow boxes on the public page are now dark blue with white/gold text and much larger text and icons: the "Our Commitment to Quality" note, the Contact sign-in card, the stats icon chips and the Contact email/phone icons. Envato photo links for the four missing service photos were sent to the owner to download.

- 2026-12-16 — Public page footer: "Site by" + Spin logo (`public/images/spin-logo.png`, max 20px high) linking to https://spindesign.com.au in a new tab. The link address was inferred from the team's email domain: confirm it.

- 2026-12-16 — Photos added for Airbnb (towels), End of Lease (sweeping among moving boxes), Post-Construction (two women cleaning a renovated room) and Outdoor (pressure-washing pavers) in `public/images/services/` (cropped 720×960 from the owner's Envato Elements downloads; licence is the owner's). Every service tile now has a photo.

- 2026-12-17 — Client delete: Admin → Client page has a *Delete client* button (confirm dialog, `DELETE admin/clients/{client}`, [ClientDeleter](app/Services/ClientDeleter.php)): soft delete, schedules switched off, future untouched visits removed, audit `client.deleted`; past visits/invoices/timesheets/SMS keep working (their `client()` relations use `withTrashed`). New `php artisan apq:clients:delete-all [--commit]` (dry run by default). The client importer no longer counts deleted clients as duplicates. Tests: `tests/Feature/ClientDeleteTest.php`. The owner's spreadsheet (`Database APQ Cleaner Service.csv`, 198 rows, 193 marked "Cancelled") dry-runs to 5 clients (default) or 190 + 8 same-name duplicates (cancelled kept as inactive). **Not run on the live site**: nothing was deleted or imported in any real database; the owner must run the delete and import on production (steps given in the reply).

## In progress
- Nothing recorded yet.

## Known issues / tech debt
- None recorded yet.

## Next up

- Review the Spanish service names.
- Check ARCHITECTURE.md: NexusOps wrote it from the files it found, so it may be incomplete.
- Needs a person/server for full NexusOps compatibility:
  - Confirm the live cron jobs and queue worker (`php artisan schedule:run` every minute, QUEUE_CONNECTION=database): Admin → Settings → System status should show Scheduled tasks, Background jobs and Latest release green.
  - Confirm `deploy-production.yml` (SSH push) is unused for the live host; it can't reach it.
  - Finish LAUNCH.md §6 and §8 if not done: Xero redirect URI and webhook, Mobile Message webhooks, go-live checks.
  - The production GitHub deploy token expires (1 year); renew it and update the server's `.env`.
  - GitHub's default branch is `claude/brave-fermat-5h2y4z`, not `main`. `publish-release.yml` is on it, so it can be dispatched; `deploy.yml` isn't, so use `deploy-staging.yml` for staging.
  - Staging account `spinwebsites` hit its disk quota once (21 GB used, many projects); watch it.
