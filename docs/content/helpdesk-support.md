## Helpdesk overview

Every signed-in user — Members, Staff (including trainers), Branch Managers, Administrators and Global Managers — can raise support tickets from the app or the member portal. Tickets are stored per organisation and branch, with a unique ticket number for tracking.

## Roles and ownership

- **Members** create tickets and see only their own ticket history.
- **Staff and trainers** create tickets for their own organisation and can follow tickets they raise or are assigned to.
- **Administrators and branch managers** manage tickets within their organisation and branch scope.
- **Global managers** can manage tickets across tenants only with the appropriate management permission.
- **The platform operator account** has full cross-tenant helpdesk management (customer-facing access is via authorised management roles and support permissions).

API routes enforce organisation and branch isolation on every ticket, comment, attachment and event lookup. A ticket ID from another tenant is rejected.

## Ticket workflow

Each ticket records:

- unique ticket number, subject, description and category
- priority and status (open, in progress, pending, resolved, closed)
- requester, contact email, organisation, branch, source and tags
- assigned agent or role, assignment timestamp and assigner
- escalation level, escalation actor and timestamp
- closure actor and timestamp
- SLA due date, reminder metadata and full event history

Tickets can be assigned, escalated, commented on, updated and closed. Creating, assigning, escalating, reminding and closing a ticket triggers in-app notification records for the relevant parties.

## Comments, attachments and history

- Comments are stored separately with author, role, timestamp and internal/public visibility flags.
- Attachments are stored through the validated attachment endpoint and downloaded through the authorised helpdesk API only; direct browsing of uploaded helpdesk files is blocked.
- Every status change, assignment, escalation, comment and closure is written to ticket events so managers can review the full history.

## Automation and notifications

Authorised automation can open tickets through the support automation endpoint with a dedupe key, preventing duplicate alerts for the same incident. Support notifications are recorded in the notification centre.

> [!NOTE]
> Inbound email-to-ticket is not enabled by default. Do not rely on email piping unless your hosting environment has been configured and tested for it. Outbound support and notification email uses the configured SMTP profile.

## Member portal

Members see their ticket list and status in **Support tickets**, can open a ticket with a category and priority, and can add replies or attachments after creation. Invisible form-token protection, a honeypot field, rate limiting and CSRF protection apply to ticket creation forms.
