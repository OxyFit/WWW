## Personal Training overview

Personal Training (PT) links members to trainers with an individual or group assignment, while keeping every record inside the member's organisation and branch. PT is available to authorised managers, tenant administrators, global managers, trainers and members (through their own member portal).

## Assigning members to trainers

Authorised managers open **Personal Training** and create an assignment with:

- member and trainer selection (only active, eligible staff in the same organisation/branch scope)
- assignment type (`individual` or `group`) and optional group name
- start date, optional end date, status and notes

Active duplicate assignments for the same member and trainer are rejected. Every assignment writes an entry to assignment history (assigned, updated, profile/plan/session events) and the PT audit log.

Trainers see only their own assignments. Members see only assignments linked to their member record. Managers are scoped by organisation and branch; the platform owner can review across organisations.

## Trainer availability and workload

Trainers manage weekly availability slots (day, start/end time, maximum clients). The overview shows available slots, workload counts and active assignments so managers can balance caseload.

## Trainer workspace

For each assignment the trainer workspace provides:

- **Member profile** — goals, assessments, medical notes and trainer notes (medical/trainer notes are never exposed to the member API)
- **Workout plans** — title, goal, dates, daily entries, status and notes
- **Diet plans** — title, goal, meals, dates, status and notes
- **Sessions** — date, start/end time, status, attendance, notes, trainer feedback and member feedback
- **History** — assignment history and audit entries

Only the assigned trainer or an authorised manager can create or modify plans and sessions. Members have read-only access to plans/sessions and can submit session feedback only.

## Member workspace

Members see their assigned trainer, goals, workout and diet plans, upcoming and past sessions, attendance and history in the member portal **Training** section. Members cannot modify plans or session status.

## Isolation and audit

Every PT endpoint checks authentication, organisation and branch access. Trainers cannot access another trainer's assignment or a member from another branch. All assignment, availability, profile, plan and session changes are written to the PT audit log with actor, role, timestamp and details.
