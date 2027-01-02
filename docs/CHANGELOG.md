# OxyFit Documentation Changelog

Repository: https://github.com/OxyFit/Docs — independently versioned, grouped by ecosystem release.

## [Unreleased] — Ecosystem console, setup timeline, repair & clean reset
- Documented Core `2.4.1`: the light-only Core interface (no theme switcher, stored appearance cookie, dark stylesheet or OS-preference switching) and configured deployment-origin resolution for a blank default tenant host (`appBaseUrl` or canonical `OXYFIT_SITE_URL` / `APP_URL`, including safe-repair binding, without overriding another tenant mapping or trusting `HTTP_HOST`).
- Documented Application Base URL acceptance of concrete HTTPS public tenant subdomains `https://<subdomain>.oxyfit.app` (apex, nested, non-HTTPS, literal `*` and reserved labels rejected) and demo provisioning that applies explicit `OXYFIT_DEMO_*_PASSWORD` values on idempotent re-runs, clears lockout state and always prints generated passwords.
- Documented the accessible 8-step collapsible setup timeline (completed steps collapse, active step expands, future steps remain gated, draft progress persists in session storage), with built-in `root`/`ROOT` and `admin`/`Administrator` identities provisioned with passwords supplied during setup or generated at random, which must be changed at first sign-in (no fixed default passwords).
- Updated Brandkit documentation to the five official backgrounds (Ground, Strength Story, Strength, Studio, Yoga) bundled with exact source filenames.
- Documented the installed administrator-only ecosystem console at `/setup?force=1` for status, health checks, migrations, backups, releases/runs/logs, package deployment, verified restore and previous-release restore.
- Documented non-destructive **Overwrite Repair & Update** (`REPAIR AND UPDATE`) with verified `pre_repair` backup, deployment lock, schema/table/database sync, optional staged release and preserved protected files/data/secrets/uploads.
- Documented destructive **Clean Reset** (`CLEAN RESET ALL DATA`) requiring administrator session, CSRF, step-up, warning acknowledgement, verified `pre_reset` backup, early base-URL validation, table drop/recreate, built-in account re-provisioning with supplied or randomly generated temporary passwords that must be changed at first sign-in, credentials returned only when requested, and preserved secrets/uploads.
- Documented the ROOT-only Core upgrade workflow (version, dependency and database checks, verified backup, maintenance mode, migrations, cache reset, health checks, per-organisation migration status, failure reporting, rollback) and the recovery steps after a failed upgrade; corrected the Core minimum to PHP 8.0.
- Clarified in the native-readiness guide that no iOS, Android, Windows or macOS app has been built yet; the versioned API is ready for future clients.
- Clarified verified backup preservation and recovery guidance in the data and backup guide; all existing policy draft notices, historical pricing and `2.1.0` versions are unchanged.

## [2.1.0] — 2026-12-27 — Ecosystem release 2026.12.27
- Added Version history & release compatibility topic with the shared ecosystem release identifier and four-project compatibility matrix, with all four software versions and the displayed Legal policy version aligned at `2.1.0`.
- Updated compatibility and upgrade notes for the restored Public navigation/pages, canonical `/services` route and `/solutions` redirect.
- Rebuilt Docs header/footer to match Public design language: logo, typography, colour tokens, max 10px radius, Contact/About/Bug Tracker nav, enlarged footer logo, Documentation link, copyright/CIN and legal links.
- Preserved search, breadcrumbs, on-page contents, prev/next navigation, version selector and image lightbox.
- Fixed stale home CTA link (pricing FAQ) and button styles.
- Renamed the Docs header CTA to Contact Us and pointed all Contact links at https://www.oxyfit.org/contact; removed installation-wizard and setup-guide references.
- Documented professional invoices/receipts with optional tax, staff payslips and referral/salesperson tracking.
- Replaced Docs logos, icons, favicons and metadata imagery with official OxyFit Brandkit source assets, bundled only the 19 Brandkit source files (five official backgrounds, default avatar, finance/presentation/Word templates and logo preview reference), applied the official brand hero background and linked downloads from the Branding guide and footer.
- Documented Application Base URL auto-detection, the strict production FQDN requirement with the explicit **Is this a demo?** checkbox accepting only exactly `https://demo.oxyfit.app`, dynamic `appBaseUrl` usage and `demo.oxyfit.app` resolution to the provisioned demo tenant or an explicitly confirmed demo setup.

## [2.0.0] — 2026-12-26 — Ecosystem release 2026.12.25
- 33 documentation topics with version history, deployment/tenancy guides, on-page TOC, callouts and search.
