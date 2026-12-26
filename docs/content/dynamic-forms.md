## Form builder overview

The dynamic form builder lets authorised administrators create Google-Forms-style forms without code. Forms are stored in the database with a version record for every publish, and responses are stored as structured submissions with history and export support.

Default access is limited to the platform owner, tenant administrators and global managers. Other roles (manager, staff, trainer) only get access when an explicit `forms` permission is granted by an administrator.

## Building a form

Open the **Forms** module from the sidebar. The builder supports:

- **Components** — text, textarea, email, phone, number, date, time, dropdown, multi-select, radio, checkboxes, file upload, image upload, URL, address, section heading, description, rating, yes/no, consent and signature.
- **Drag-and-drop ordering** of fields and field configuration (label, description, placeholder, default value, options, required/optional, width).
- **Validation** — max length, min/max number, pattern, rating scale and upload size/type controls.
- **Conditional visibility** — show or hide a field based on another field's value using equals, not equals, contains, empty/not empty or greater/less-than rules.
- **Multi-page forms** with page assignment per field and Back/Next navigation.
- **Preview** before publishing, **publish/unpublish**, and versioned form definitions.
- **Organisation and branch scoping** — forms belong to the creator's organisation and branch.
- **Respondent notifications** to the configured notification email (or the central notification identity when none is set).

## Public links and access control

Publishing a form can enable a unique public URL:

```
https://<your-domain>/form?slug=<form-slug>
```

(or `/forms/<form-slug>`). Guests can open and submit published public forms; restricted forms require sign-in and matching roles. Forms that are not public or not published are rejected by the API.

## Submissions, export and reporting

The **Submissions** view lists responses with respondent, timestamp, field values, status and uploaded file links. Authorised users can:

- view submission history and events
- download uploaded files through the authorised download API
- export responses to CSV for reporting
- audit form creation, publishing, submission and export actions

## Security

- All validation is repeated server-side, not just in the browser; hidden conditional fields are only skipped when their condition is false for the submitted data.
- Guest submissions require the security check (captcha); signed-in submissions require a valid CSRF token.
- Duplicate identical submissions from the same IP within two minutes are rejected with HTTP 409.
- Uploads are validated by MIME type, extension, size and decoded content, stored outside direct browsing (`uploads/forms/` is blocked by `.htaccess` and the app router) and served only through authorised endpoints.
- Text values are sanitized and escaped on output to prevent XSS; parameterised queries prevent SQL injection.
- Cross-tenant and cross-branch form/submission access is rejected server-side; role-restricted forms are enforced in both fetch and submit endpoints.
