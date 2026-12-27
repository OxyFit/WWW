## White-label mobile readiness

OxyFit supports tenant-branded native apps from a single shared backend. There are no customer-specific code forks: branding and environment details are configured centrally per tenant and delivered by the server.

## Central configuration

`GET /api/public/mobile-config` returns a `whiteLabel` block resolved server-side from the validated request host. It includes:

- **Identity** — tenant ID, tenant code, tenant name, application name and subtitle
- **Branding** — logo URL, app icon URL, splash configuration (colours, logo, background image), primary/secondary colours and typography
- **Environment** — API base URL, API version (`v1`), API v1 base URL, SaaS base URL, tenant URL pattern, demo/public/docs URLs
- **Deep links** — URL scheme, host and path prefix
- **Push** — registration capability, provider, provider-configured flag, delivery-operational flag and config endpoint (see API docs)
- **Legal/support** — privacy URL, terms URL and support URL from tenant branding
- **Store metadata** — Android and iOS listing readiness with `verified` flags

## Branding behaviour

Tenant branding comes from the organisation's branding configuration (app title/subtitle, logos, colours, splash/login background, legal links). When a tenant has not overridden a value, central OxyFit defaults are used. The web app, public site, docs, member portal and public forms use the same design tokens (primary `#DA092D`, secondary `#0F172B`).

## Tenant resolution and isolation

- The tenant is resolved from the request `Host` header after validation against configured domains/subdomains (for example `cust1.oxyfit.app`, `abc.oxyfit.app`, `demo.oxyfit.app`).
- Request parameters such as `?tenant=` or `?institution=` cannot switch white-label configuration; unconfigured or malformed hosts are rejected.
- Unknown hosts are not allowed in production; host-header injection and cross-tenant branding/session/file/push leakage are prevented server-side.
- Sessions and tokens are bound to the authenticated user's organisation; cross-tenant API access is rejected even if a client swaps host headers.

## Native app contract

Native apps should:

1. Resolve the tenant from the configured subdomain/host or user-selected workspace URL.
2. Fetch `/api/public/mobile-config` and apply the returned white-label values at runtime (no hardcoded colours, logos, tenant IDs or API hosts).
3. Authenticate with the versioned API, store refresh tokens in platform secure storage and rotate on refresh.
4. Register devices and push tokens per authenticated user/organisation using `/api/v1/devices`.
5. Never embed platform credentials, internal sender addresses or admin secrets in app binaries.

## Store and delivery claims

- Mobile apps are not claimed as published until real builds are signed, listed and verified with the stores.
- Android listing metadata is marked `verified` only when a valid Play Store URL is configured; iOS listing metadata stays hidden/unverified until a real App Store URL (`https://apps.apple.com/...`) is supplied.
- Push delivery is reported as operational only when provider credentials and delivery are configured and verified; otherwise it is advertised as registration/configuration readiness only.

## Web storefront and app configuration

The public website and documentation do not advertise unavailable apps. Store badges/links appear only when the corresponding verified store URL exists in central configuration.
