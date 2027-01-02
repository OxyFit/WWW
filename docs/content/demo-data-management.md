# Demo data management

The platform administrator can import, restore, delete and schedule a clearly marked demo dataset from **System → Demo Data Management**. It is designed for demos and training without risking genuine business records.

## What gets created

The default demo batch creates exactly **five records** in each applicable category, with valid relationships between them:

- Members and attendance
- Fee payments and ledger entries
- Vendors and expenses
- Training schedules, batches and batch members
- Enquiries
- Belt exam applications
- Pending admissions

Every demo row carries `isDemo = 1` and a unique `demoBatchId`, and belongs to the selected organisation. Demo batches and recent runs are recorded separately in `demo_data_batches` and `demo_data_runs`.

## Actions

| Action | Effect |
| --- | --- |
| **Import Demo Data** | Replaces the active demo batch with a fresh one. |
| **Restore Default Demo Data** | Recreates the default dataset immediately. |
| **Run Restoration Now** | Runs the same idempotent restoration used by the hourly scheduler. |
| **Delete Demo Data** | Deletes only rows marked as demo for the current organisation. |
| **Save Demo Settings** | Enables or disables automatic hourly restoration. |

Deletion is scoped to `isDemo = 1` and the active batch/organisation, and runs in a transaction in dependency-safe order (memberships before batches and members, expenses before vendors, linked records before parents). Genuine records, users, configuration and production data are never modified.

## Automatic hourly restoration

When enabled, a short-lived database lock prevents two runs from overlapping. The scheduler runs through:

- `php api/cron.php` from the hosting cron (recommended hourly).
- `GET/POST /api/cron/demo-restore` with the `X-Cron-Secret` header, CLI, or an authenticated administrator session.
- The manual **Run Restoration Now** button.

A scheduled run only recreates the demo batch when it is due, so running the cron more often than once per hour does not duplicate records. Results, timestamps, errors and the next scheduled run are shown in the status cards and recent-runs table.

> [!NOTE]
> Automatic restoration applies to organisations with an active demo batch and the setting enabled. If no demo batch exists, the scheduler skips the run rather than creating demo data unexpectedly.

## Hosted demo tenant (`demo.oxyfit.app`)

`demo.oxyfit.app` is an isolated OxyFit SaaS organisation (code `demo`, id `demo`) on the same application deployment as the tenant workspaces, provisioned exclusively for the live demo workspace with sample data. It never serves the public website and never redirects to `oxyfit.org`. The demo host resolves to this provisioned `demo` organisation from the central domain configuration, so browsers and mobile clients see only demo-tenant branding and data. A fresh production installation rejects `demo.oxyfit.app` as its FQDN; the only exception is an explicit **Is this a demo?** confirmation in setup, which accepts only exactly `https://demo.oxyfit.app` and binds the default organisation to the demo host. Otherwise the demo host never falls back to the default organisation — it returns `400` until `scripts/setup_demo_tenant.php` has provisioned the demo tenant and claimed the host.

Provision or refresh it from the server CLI (requires an already-installed database):

```bash
OXYFIT_DEMO_ADMIN_PASSWORD='...' \\
OXYFIT_DEMO_MANAGER_PASSWORD='...' \\
OXYFIT_DEMO_BRANCH_MANAGER_PASSWORD='...' \\
OXYFIT_DEMO_TRAINER_PASSWORD='...' \\
OXYFIT_DEMO_FRONTDESK_PASSWORD='...' \\
OXYFIT_DEMO_MEMBER_PASSWORD='...' \\
php scripts/setup_demo_tenant.php --show
```

The script is idempotent and creates/updates:

- the `demo` institution with default OxyFit branding (`#DA092D`, default logo) and subdomain mapping `demo.oxyfit.app`;
- two branches (`HQ`, `KORA`) for branch-isolation demonstrations;
- demo accounts for all six canonical roles: `demo.admin` (Administrator), `demo.manager` (Global Manager), `demo.branchmanager` (Branch Manager, assigned to the HQ branch), `demo.trainer` (Staff with trainer capability), `demo.frontdesk` (Front Desk) and `demo.member` (Member, linked to a demo member record), plus five job-role demo accounts (`demo.salesmanager`, `demo.salesexec`, `demo.pttrainer`, `demo.coach`, `demo.accounts`);
- the controlled demo dataset (five records per category, all marked as demo) and enables automatic hourly restoration.

Passwords are read from the `OXYFIT_DEMO_*_PASSWORD` environment variables. An explicitly supplied env password creates the account or updates its existing password on the next run (even without `--force`) and clears any lockout. When an account is created or reset without an env password, a random password is generated and always printed so the operator can sign in; only a hash is stored. Running without env passwords or `--force` preserves existing passwords. Re-run with `--force` to reset every demo account password from env values (or freshly generated and printed) and replace the demo dataset. `--show` also prints the full account status table including unchanged accounts and env-supplied passwords; `--no-data` skips the dataset import.

If hosted demo sign-in reports `Invalid username or password credentials.`, re-run the provisioning script with the intended `OXYFIT_DEMO_*_PASSWORD` values (now applied to existing accounts without needing `--force`) or with `--show` to inspect account status; for `root`/`admin` recovery use `scripts/provision_accounts.php --force` with `OXYFIT_ROOT_PASSWORD`/`OXYFIT_ADMIN_PASSWORD`.

The demo host login card shows this exact note by default: `Demo workspace with sample data only. Sign in with the demo account shared by the OxyFit team, or request access at oxyfit.org/demo.` `OXYFIT_DEMO_LOGIN_HINT` (or the `demoLoginHint` config key) can override it, for example with the published demo usernames. Do not publish the Administrator or platform-operator credentials. For a public demo, publish only the read-only Member account (`demo.member`) if you do not want visitors to see management or reception screens.

Reset and restore the hosted demo dataset at any time with either option:

- **System → Demo Data Management → Restore Default Demo Data / Run Restoration Now** (platform administrator), or
- `php scripts/setup_demo_tenant.php --force` (resets accounts and dataset), or
- the scheduled `api/cron.php` / `/api/cron/demo-restore` hourly restoration.

> [!TIP]
> Keep a separate database or database user for the demo host if possible, and never seed real customer data into the demo organisation. Demo rows are marked `isDemo = 1` and reset operations only touch marked demo rows.
