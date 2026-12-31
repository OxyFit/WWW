## Exporting records

Use exports from individual lists or the **Data Export Center** to download members, payments, attendance, enquiries and other datasets as CSV or Excel. Exports respect your branch permissions.

## Database backup

Download a database backup from the app's backup tools. Backups contain your organisation data and are redacted where required to avoid exposing secrets in downloadable files.

- Store backups in a secure location.
- Keep regular copies off the server.
- Restrict access to backup files — they are blocked from direct web download by server configuration.

## Recovery data

Keep the original pre-upgrade or pre-import backup supplied during setup or migration. Test a restore on a copy before restoring production data.

## Verified maintenance backups and recovery

Platform administrators can use the installed ecosystem console (`/setup?force=1`) or **System & Admin → Deployment** to maintain an existing installation. Sensitive actions require an authenticated platform administrator session, CSRF protection, recent step-up re-authentication and audit logging; tenant administrators are denied.

- **Overwrite Repair & Update** is non-destructive. It creates and verifies a pre-repair backup, locks deployment, snapshots the current release, re-applies code/schema/table/database changes and can apply a staged release package while preserving protected files, configuration secrets, uploads and customer data. It requires the exact confirmation phrase `REPAIR AND UPDATE` and is blocked for unsafe installation states.
- **Clean Reset** is destructive and never runs silently. It validates the Application Base URL before any data is dropped, creates and verifies a pre-reset backup, locks deployment, drops and recreates application tables, re-provisions the built-in platform administrator (`root`/name `ROOT`) and administrator (`admin`/name `Administrator`) with their permanent identities using supplied passwords, or randomly generated temporary passwords (returned once and required to be changed at first sign-in) when left blank, reapplies organisation/module/settings and host binding, and preserves protected configuration secrets and uploads. It requires administrator step-up, warning acknowledgement, explicit authorisation and the exact confirmation phrase `CLEAN RESET ALL DATA`; credentials are returned only when explicitly requested and existing sessions must sign in again.
- **Release package deployment** validates the uploaded Core ZIP, previews compatibility and migrations, takes a verified pre-deployment backup, applies migrations and files, runs health checks and automatically restores previous code if health checks fail. Database restore remains a separate explicit action with its own exact confirmation phrase and pre-restore safety backup; automatic rollback is code-only and never overwrites newer customer transactions.

Keep independent off-server backups and rehearse destructive operations on an isolated sanitized copy whenever possible.

## Deleting data

Destructive actions such as wiping data require elevated permissions and confirmation. Review permissions carefully and keep a current backup before making bulk changes.
