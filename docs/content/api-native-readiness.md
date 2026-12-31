## API-first architecture

OxyFit keeps business logic, authentication, authorisation, tenant resolution, database access, file handling, notifications, payments and reporting in the PHP backend so the web app and any future native clients (iOS, Android, Windows or macOS — none has been built yet) share one authoritative API surface. Presentation (the web shell and future native apps) consumes documented, versioned endpoints; no business rule should live only in a client.

## Versioning and compatibility

- Stable API endpoints are available under `/api/v1/...`. Unversioned legacy paths remain supported for the web app; `/api/v1` paths map to the same stable v1 contract.
- Unsupported versions are rejected with `400` and include the list of `supportedApiVersions`.
- Every API response carries `X-OxyFit-Api-Version` and `X-OxyFit-Request-Id` headers.
- Responses use consistent JSON envelopes (`success`, resource payloads, `error`, `fieldErrors`) and HTTP status codes.
- New fields are additive where possible; breaking changes require a new API version and migration notes.

## Authentication and sessions

- Native clients authenticate with the same login/MFA endpoints and receive a bearer access token plus a refresh token (`token`, `accessToken`, `refreshToken`).
- Refresh tokens are opaque, stored hashed server-side and rotated on every refresh. Reusing an already-rotated token revokes the whole token family (reuse detection).
- Client logout and explicit revocation endpoints invalidate refresh tokens and revoke active sessions.
- Bearer-token API requests are stateless: they do not rely on browser cookies and do not require a CSRF cookie token, while cookie-based browser sessions continue to enforce CSRF/Origin checks.
- Tokens are never stored in plain text on the server and secrets are never returned to clients or embedded in apps.

## Authorisation and tenant scoping

- Every request re-checks RBAC permissions and organisation/branch scope server-side.
- Tenant identity is resolved from the validated request host (or the authenticated user's organisation), never from an arbitrary query parameter or untrusted header.
- Cross-tenant or cross-branch resource IDs are rejected; list endpoints filter by scope.
- CRM is restricted to management roles; trainer/member PT access is restricted to explicit assignments; BMI and form routes enforce the same policy as the web app.

## Rate limits, validation and audit

- Sensitive endpoints (public quotes, form tokens, contact/enquiry, public form submissions, login) apply rate limits.
- All inputs are validated and sanitised server-side with structured per-field validation errors.
- List endpoints support pagination/filtering where applicable (for example form submissions with `limit`, `offset`, `q`, `status`, `from`, `to`).
- Security-relevant actions are written to the audit log with actor, role, tenant and branch context.

## Files, payments and notifications

- Uploaded files are validated by MIME type, extension, size and content, stored outside direct web execution and served only through authorised or signed download endpoints.
- Payment state is never trusted from a browser redirect; gateways confirm via signed webhooks plus server-side verification, with idempotent status transitions.
- Notifications use central sender configuration; no SMTP secrets are exposed by public endpoints, apps or API payloads.

## Device registration and push readiness

- `POST /api/v1/devices` registers a device token for the authenticated user and organisation; `GET /api/v1/devices` lists only the caller's devices; `DELETE /api/v1/devices` requires ownership.
- `GET /api/v1/devices/push-config` returns push readiness metadata (`registrationEnabled`, provider state, delivery state, config endpoint). Registration is available, but delivery is only marked operational when provider credentials are configured and verified.

## API documentation and environment

The mobile app configuration endpoint (`/api/public/mobile-config`) publishes the API base URL, API version, tenant pattern, white-label branding and store readiness metadata. Client apps should fetch this configuration at runtime rather than hardcoding environment URLs or a single tenant.
