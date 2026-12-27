## Personal Training overview

Personal Training (PT) connects members to trainers through explicit manager-created assignments while keeping every record inside the member's organisation and branch. PT is available to authorised managers, Administrators, Global Managers, Staff with trainer capability and Members (through the member portal).

## Assigning members to trainers

Authorised managers open **Personal Training** and create an assignment with:

- member and trainer selection (only active, eligible staff in the same organisation/branch scope)
- assignment type (`individual` or `group`) and optional group name
- start date, optional end date, status and notes

Active duplicate assignments for the same member and trainer are rejected. Every assignment, update, profile change, availability change, plan and session writes an entry to assignment history and the PT audit log with actor, role, timestamp and details.

By default a member can have only one active trainer at a time. Managers with permission can enable **Multiple trainers per member** in Personal Training → Trainer Availability & Workload. When disabled, assigning a second active trainer is rejected by the server.

## Trainer directory restrictions

Trainers do not receive a tenant-wide member or trainer directory:

- Trainers see only members explicitly assigned to them by a manager.
- Trainers cannot browse other trainers, self-assign members or open another trainer's workspace.
- Trainer profiles expose limited fields (display name, designation, qualifications, short bio, availability) and are editable only for the trainer's own profile.
- Member and assignment queries are always filtered by organisation and branch scope on the server; cross-tenant and cross-branch IDs are rejected.

## Trainer profile, availability and workload

Trainers manage weekly availability slots (day, start/end time, maximum clients) for their own schedule. The overview shows availability, workload counts and active assignments so managers can balance caseload. Tenant managers control settings such as multiple-trainer mode; trainers cannot change tenant-wide PT policy.

## Trainer workspace

For each assignment the trainer workspace provides:

- **Member profile** — goals, assessments, medical notes and trainer notes (medical/trainer notes are never exposed to the member API)
- **Workout plans** — title, goal, dates, daily entries, status and notes
- **Diet plans** — title, goal, meals, dates, status and notes
- **Sessions** — date, start/end time, status, attendance, notes, trainer feedback and member feedback
- **History** — assignment history and audit entries

Only the assigned trainer or an authorised manager can create or modify plans and sessions. Members have read-only access to plans/sessions and can submit session feedback only.

## Member trainer view

Members have a restricted **Training** section in the member portal. They can see only their assigned trainer(s) with limited profile details (display name, designation, qualifications, short bio and availability), plus their own PT assignments, status and assignment history, workout/diet plans, sessions, attendance and feedback.

Members cannot browse trainers or other members, see other members' assignments or view internal trainer notes. When multiple-trainer mode is disabled, only the single active assignment is shown.

## Isolation and audit

Every PT endpoint checks authentication, organisation and branch access, plus the caller's role and assignment relationship. Trainers cannot access another trainer's assignment or a member from another branch. Members are restricted to their own member record. All PT mutations are written to the audit log and assignment history is preserved even when assignments end.
