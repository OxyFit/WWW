## Form builder overview

The dynamic form builder lets authorised administrators create multi-page forms without code. Forms are stored in the database with an immutable version snapshot for every save/publish, and responses are stored as structured submissions with status history, analytics and export support.

Default builder access is limited to Administrators and Global Managers; other management roles (for example Branch Managers) only get access when an explicit `forms` permission is granted by an Administrator. Staff, Front Desk and Member roles have no builder access.

## Building a form

Open the **Forms** module from the sidebar. The builder supports:

- **Components** — text, textarea, email, phone, number, date, time, dropdown, multi-select, radio, checkboxes, file upload, image upload, URL, address, section heading, description, rating, yes/no, consent, terms acceptance and signature.
- **Drag-and-drop ordering**, duplicate, delete, move up/down, and per-field editing of label, description, placeholder, default value, options, required state, width and validation.
- **Repeatable fields** — any scalar input can be marked repeatable with minimum and maximum row counts; respondents can add/remove rows and the server validates the array.
- **Conditional logic** — show or hide a field or section based on another field using equals, not equals, contains, empty/not empty or greater/less-than rules.
- **Page breaks** — assign fields to pages and add new pages in the builder; the published form renders Back/Next navigation with a progress indicator.
- **Theme controls** — primary/secondary/background/text colours, font family, layout (centered card, wide card, minimal), optional logo URL and cover image URL.
- **Preview** in desktop and mobile frames before publishing.
- **Draft, publish/unpublish, close/reopen and version history** — loading an older schema into the builder creates an unsaved draft; saving creates a new version and never overwrites history.
- **Submissions console** — search (responder, email, answer text, ID), filter by status/date range, paginate, update review status and export the filtered CSV.
- **Analytics** — total/today/last-7-day response counts, status breakdown, daily response chart and per-field completion rates.
- **Organisation and branch scoping** — forms belong to the creator's organisation and optionally a specific branch.
- **Respondent notifications** — sent to the form's configured notification address (or the central notification identity when none is set).

## Availability, scheduling and access

Forms stay available until closed/unpublished unless a schedule or cap is configured:

- **Optional start/end date-time with a timezone** — values are validated and stored timezone-aware; visitors before the start see a clear "not open yet" message, and after the end the form auto-closes as expired.
- **Maximum submissions** — once the cap is reached the form auto-closes and later submissions are rejected.
- **One response per member** — enforced for signed-in members by user ID and for guests by email.
- **Optional authentication** — publish as a public link, signed-in only, or restricted to selected roles.
- **Branch restriction** — a form tied to a branch is rejected for users outside that branch scope.
- **Automatic closure and clear messages** — API responses return HTTP `410` with closed/expired/capacity messages (or `403` before start), and the public form page surfaces the message instead of a generic error.

Publishing with a public URL enables:

```
https://<your-domain>/form?slug=<form-slug>
```

(or `/forms/<form-slug>`). Forms that are not public or not published are rejected by the API.

## Submissions, export and reporting

The **Submissions** view lists responses with respondent, timestamp, field values, status and uploaded file links. Authorised users can:

- view submission history and events
- search/filter/paginate responses and update status (`submitted`, `reviewed`, `flagged`, `archived`)
- download uploaded files through the authorised download API
- export filtered responses to CSV for reporting
- audit form creation, publishing, closing, submission and export actions

## Security

- All validation is repeated server-side, not just in the browser; hidden conditional fields are only skipped when their condition is false for the submitted data.
- Terms/consent must be explicitly accepted; repeatable arrays are validated for min/max counts and each item is validated individually.
- Guest submissions are protected by an invisible signed form token, a honeypot field and rate limiting; signed-in submissions require a valid CSRF token.
- Duplicate identical submissions from the same IP within two minutes are rejected with HTTP 409.
- Uploads are validated by MIME type, extension, size and decoded content, stored outside direct browsing (`uploads/forms/` is blocked by `.htaccess` and the app router) and served only through authorised endpoints.
- Theme links (logo/cover) accept only `http(s)` URLs; colours are validated as hex values; text values are escaped on output to prevent XSS and all queries are parameterised.
- Cross-tenant and cross-branch form/submission/version/analytics access is rejected server-side; role-restricted forms are enforced in both fetch and submit endpoints.
