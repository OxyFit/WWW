## OxyFit default branding

OxyFit ships with its own name, logo, icon and colour. These defaults are used on the login screen, dashboard shell, sidebar, header, footer, public website, emails, notifications, generated documents, installer and error pages.

## Tenant branding

Organisation admins can configure organisation branding under **Branding**:

- application title and subtitle
- logo, favicon/app icon and login background
- sidebar/login/mobile logos for specific placements
- primary colour and links (support, privacy, terms)
- ID card logo and branding

Uploaded files are validated by type and size. Unsafe URLs are rejected. If a custom logo is missing or invalid, OxyFit falls back to the OxyFit logo.

## Branding & application configuration

Page cards follow a consistent header and footer layout with save actions. Saving branding writes to the central configuration and updates the app and public pages without code edits.

## Platform vs tenant

Core platform branding and policy are managed privately by authorised platform administration. Administrators manage their own organisation branding within allowed fields.


## White-label mobile configuration

Tenant branding also feeds the central mobile configuration payload (`/api/public/mobile-config` → `config.whiteLabel`), supplying app name, subtitle, icon/logo/splash assets, colours, typography, deep-link settings, legal links and store readiness for native apps built against the shared backend. Branding is resolved from the validated tenant host and never from request parameters. See **White-label mobile readiness** for details.
