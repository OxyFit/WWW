## How access works

OxyFit combines a **role** with per-role **permissions**. Menus, buttons and API requests all check the same permission set — hiding a menu is never the only protection. Roles and permissions are centralised in `includes/auth.php` and enforced server-side for every organisation and branch.

| Role | Responsibilities |
|---|---|
| Administrator | Manages the organisation, branches, staff, members, configuration, subscriptions and permissions |
| Global Manager | Manages authorised organisation-wide operations, assigned branches, reports, staff and members |
| Branch Manager | Manages only assigned branches, their staff, members, reports and branch settings |
| Staff | Accesses assigned modules, member activities and records; includes trainer capability for assigned Personal Training and BMI work |
| Front Desk | Handles reception, member registration and check-in, attendance, enquiries/CRM and permitted member information |
| Member | Uses the member portal for their own profile, membership and payments, assigned trainers/plans, own attendance and fitness records, permitted forms and notifications |

The organisation **Administrator** manages its own organisation's branches, staff, members, branding and business configuration, tax settings, plans, bank details, subscriptions and permissions, always scoped server-side to that organisation. Platform-level controls — tenant organisations, application identity, identity providers (OIDC/Google SSO), ecosystem ID formats, platform subscription pricing, payment gateway credentials, release versions, demo dataset controls, platform security policy, full database backups and public website banner/gallery — are managed separately by the reserved internal platform-operator account and are never customer-facing role options.

Custom roles are retired. Legacy stored role names are normalised to the six canonical roles during migration, and raw deprecated role keys are rejected by staff APIs. Assign only the canonical roles above.

## Role views on mobile

These screens are captured from the live OxyFit mobile interface using an isolated demo workspace with realistic sample data — no production data or credentials are shown.

![Administrator — Administration Overview](images/roles/administrator.jpg)

![Global Manager — Finance, ledger and collections](images/roles/global-manager.jpg)

![Branch Manager — Branch management for assigned locations](images/roles/branch-manager.jpg)

![Staff — Daily attendance workspace](images/roles/staff.jpg)

![Front Desk — Enquiries and CRM pipeline](images/roles/front-desk.jpg)

![Member — Personal membership portal](images/roles/member.jpg)

## Adjust permissions (RBAC Policy)

1. Open **Staff & Users → RBAC Policy**.
2. Select a role using the role chips.
3. Click a permission chip to switch it on (tick) or off.
4. Changes save immediately and apply to everyone with that role.

The matrix supports select-all and copying permissions from another role. A role can never be granted permissions above the ceiling allowed for your account, and every permission change is written to the audit log.

Tips:

- Grant the fewest permissions needed for the job.
- **Total Income** is restricted to Administrator, Global Manager and Branch Manager unless explicitly granted.
- Staff BMI and Personal Training access is limited to assigned members/trainers; Front Desk CRM access is limited to the CRM modules it is granted.
- Server-side checks enforce organisation, branch and permission rules even if a request is crafted manually.
