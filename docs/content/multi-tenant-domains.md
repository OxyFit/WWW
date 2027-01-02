# Multi-tenant domains & hosting

OxyFit separates its public website, documentation portal, legal policy site and SaaS application onto distinct domains. The active organisation is always resolved from the validated request hostname, never from a query parameter or arbitrary header.

## Domain separation

| Host pattern | Purpose | Behaviour |
| --- | --- | --- |
| `www.oxyfit.org` | Public website | Marketing, support, FAQ, demo booking and the public Bug Tracker |
| `oxyfit.org` | Bare public domain | `301` redirect to `https://www.oxyfit.org/` |
| `docs.oxyfit.org` | Documentation | Docs only; app/API/public paths return `421` |
| `legal.oxyfit.org` | Legal policies | Standalone OxyFit legal policy site; app/API/public paths return `421` |
| `www.oxyfit.app` | Legacy public host | `301` redirect to `https://www.oxyfit.org/` |
| `docs.oxyfit.app` | Legacy docs host | `301` redirect to `https://docs.oxyfit.org/` (strips `/docs`) |
| `oxyfit.app` | SaaS base / API | App shell, APIs and mobile config; designated public redirect only when enabled |
| `demo.oxyfit.app` | Live demo workspace only | Resolves to the provisioned `demo` organisation (`scripts/setup_demo_tenant.php`), or to the default organisation only for an explicitly confirmed demo setup; never falls back unconditionally, returns `400` otherwise, and never redirects to the public site |
| `cust1.oxyfit.app` | Customer tenant | Resolves to that customer's organisation and never redirects |
| `app.oxyfit.app` | Hosted app host | Reserved platform app host |
| Custom hostname | Customer-owned domain | Resolves through a validated host mapping |

All hosts are validated against the central domain configuration and an explicit allowlist. Unknown or malformed hosts are rejected with `400`, which prevents host-header injection and cross-tenant leakage. `oxyfit.app` bare host redirects to the public site only when `OXYFIT_APEX_REDIRECT_TO_PUBLIC=1` is set; API and cron paths remain available for mobile clients.

The setup wizard auto-detects the current request origin into the Application Base URL field and prefills it for editing. A normal fresh installation requires an explicit production FQDN or a concrete public tenant subdomain `https://<subdomain>.oxyfit.app`: one public tenant label under the SaaS domain, HTTPS only (for example `https://studio.oxyfit.app`). The backend rejects blank values, localhost/IPs, non-production suffixes, `www.oxyfit.org`, `docs.oxyfit.org`, `legal.oxyfit.org`, the `oxyfit.app` apex, nested hosts, `*.oxyfit.org` subdomains, reserved labels (`www`, `docs`, `legal`, `app`, `api`, `admin`, `static`, `cdn`, `mail`) and other reserved OxyFit platform hosts. A literal `*` wildcard is not a valid FQDN and is rejected. When the detected or entered address is not a valid production FQDN, the wizard shows an explicit **Is this a demo?** checkbox; ticking it locks the URL to exactly `https://demo.oxyfit.app` and the backend accepts the demo host only with that confirmation. The validated URL is stored as `appBaseUrl` (used dynamically for site/email/cron links even when the request host is unavailable) and binds the default organisation via `oxyfitPersistDefaultTenantHost()` — never from `HTTP_HOST`. `demo.oxyfit.app` resolves to the `demo` organisation provisioned by `scripts/setup_demo_tenant.php` (which releases any default-tenant claim), or to the default organisation only for an explicitly confirmed demo setup; otherwise it returns `400` and never falls back. If an existing installation has a blank default tenant `domain`, the explicitly configured deployment origin (persisted `appBaseUrl` or canonical `OXYFIT_SITE_URL` / `APP_URL`) resolves and safely binds that host on demand, and **Safe Repair existing database** can bind it during repair; arbitrary request hosts stay rejected, another active tenant mapping is never displaced, and a non-empty default mapping is never overwritten.

## Central configuration

Every domain and URL is defined once in `public/_domains.php`:

- `oxyfitDomainConfig()` — canonical public, docs, legal, SaaS, API, mobile, demo, contact and phone settings.
- `oxyfitDomainClassifyHost()` — classifies reserved hosts and legacy redirects.
- `oxyfitPublicUrl()`, `oxyfitDocsUrl()`, `oxyfitLegalUrl()`, `oxyfitTenantUrl()` — URL builders for the public site, docs, legal site and tenant subdomains.
- `oxyfitDomainDefineConstants()` — publishes `OXYFIT_PUBLIC_URL`, `OXYFIT_DOCS_URL`, `OXYFIT_LEGAL_URL`, `OXYFIT_SAAS_URL`, `OXYFIT_API_URL`, `OXYFIT_LOGIN_URL`, `OXYFIT_DEMO_URL`, `OXYFIT_TENANT_PATTERN`, `OXYFIT_MOBILE_CONFIG_URL`, `OXYFIT_PRODUCT_EMAIL` and related constants.

Host resolution lives in `includes/functions.php` and is enforced before authentication, session loading, API routing, file access and white-label configuration:

- `oxyfitNormalizeRequestHost()` — normalises case, port and trailing dot.
- `oxyfitPlatformDomainList()` — lists configured platform domains.
- `oxyfitResolveHostContext()` — returns the host type, context and tenant mapping.
- `oxyfitEnforceHostPolicy()` — enforces canonical HTTPS, legacy redirects and strict entry separation.
- `resolveInstitutionIdByHost()` — maps the host to an organisation for auth, branding and public flows.

The API router, main app shell, public site, docs renderer, legal policy site, admission form, belt exam form and published dynamic form page all enforce host policy before serving content. Tenant identity for sessions, branding and `/api/public/mobile-config` white-label payloads is derived only from the validated host context or the authenticated user's organisation — never from `?tenant=`, `?institution=` or arbitrary headers. This prevents host-header injection, cross-tenant access, session switching/leakage, file cross-access and push/device leakage.

## Environment configuration

Set these in `.env` (or in your hosting environment) only when overriding the central defaults:

```ini
# Central defaults (shown for reference — these are used when unset)
OXYFIT_PUBLIC_SITE_URL=https://www.oxyfit.org
OXYFIT_DOCS_URL=https://docs.oxyfit.org
OXYFIT_LEGAL_URL=https://legal.oxyfit.org
OXYFIT_SAAS_URL=https://oxyfit.app
OXYFIT_API_URL=https://oxyfit.app/api
OXYFIT_DEMO_URL=https://demo.oxyfit.app
OXYFIT_MOBILE_CONFIG_URL=https://oxyfit.app/api/public/mobile-config
OXYFIT_PLATFORM_BASE_DOMAIN=oxyfit.app
OXYFIT_ENQUIRY_EMAIL=enquiry@oxyfit.org
OXYFIT_PUBLIC_EMAIL=enquiry@oxyfit.org
# Internal notification/support sender addresses are configured privately by platform administration
# and are never published on the public website or docs.
OXYFIT_PUBLIC_PHONE=+91 80070 60308

# Optional deployment overrides
OXYFIT_ALLOWED_HOSTS=demo.oxyfit.app,cust1.oxyfit.app
OXYFIT_APEX_REDIRECT_TO_PUBLIC=0
# Only for local development:
OXYFIT_ALLOW_UNKNOWN_HOSTS=1
```

Deploy `public/` to the public website web folder, `public/docs/` to the documentation host folder, `legal/` to the legal policy host folder, and the core app to the SaaS host. The bundled `.htaccess` files provide extension-free routes, canonical redirects and security headers on Apache/LiteSpeed. On Nginx, add equivalent try-files rules and pass the original `Host` header to PHP. Standalone release archives are `oxyfit-public`, `oxyfit-docs`, `oxyfit-legal` and `oxyfit-core` built by `./scripts/package-release.sh`.

## Sessions, branding and auth

- Session cookies are scoped to the resolved tenant. A user from another organisation cannot authenticate or keep a session on a tenant host.
- Tenant branding is applied only when configured and valid; missing logos or colours fall back to the central OxyFit defaults.
- Mobile apps must use the SaaS API base URL and resolve the tenant from the selected tenant subdomain or validated host; never hardcode a single customer tenant.
- Wildcard DNS (`*.oxyfit.app`) plus a valid TLS certificate is recommended for subdomain deployments. Custom domains need their own certificate and a mapping to the correct organisation.
- Configured subdomains such as `cus1.oxyfit.app`, `abc.oxyfit.app` and `demo.oxyfit.app` resolve to their mapped organisations server-side; `demo.oxyfit.app` resolves only to the provisioned `demo` tenant or an explicitly confirmed demo setup, and demo and tenant hosts never redirect to the public website.
- Mobile apps fetch tenant branding/environment from `/api/public/mobile-config` for the resolved host. See **White-label mobile readiness** and **API & native app readiness**.

> [!WARNING]
> Request parameters such as `?institution=...` are never trusted on their own. Tenant selection always requires the host to be configured and allowed. Do not enable `OXYFIT_ALLOW_UNKNOWN_HOSTS` in production.
