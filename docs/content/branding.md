## OxyFit default branding

OxyFit ships with its own name, logo, icon and colour. These defaults are used on the login screen, dashboard shell, sidebar, header, footer, public website, emails, notifications, generated documents and error pages.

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

## Official OxyFit brand kit

Every official OxyFit Brandkit asset ships with Core, Public, Docs and Legal and is published in the [OxyFit Branding repository](https://github.com/OxyFit/Branding). The public website also provides a downloadable **Brand kit** page at https://www.oxyfit.org/branding.

### Logos, icons and reference

| Asset | Files |
| --- | --- |
| Light-background logo | `/assets/brandkit/logos/oxyfit-logo-light.svg`, `/assets/brandkit/logos/oxyfit-logo-light.png` |
| Dark-background logo | `/assets/brandkit/logos/oxyfit-logo-dark.svg`, `/assets/brandkit/logos/oxyfit-logo-dark.png` |
| Icon mark | `/assets/brandkit/icons/oxyfit-icon.svg` (plus `/assets/oxyfit-icon.png`) |
| App icon | `/assets/brandkit/icons/oxyfit-app-icon.png` |
| Favicon | `/assets/brandkit/icons/oxyfit-favicon.ico` (plus `/assets/favicon.png`) |
| Logo usage reference | `/assets/brandkit/references/oxyfit-logo-preview.png` |

### Photography and backgrounds

| Asset | File |
| --- | --- |
| Default background artwork | `/assets/brandkit/photography/bg.png` (also `/assets/bg.png`) |
| Default member avatar | `/assets/brandkit/photography/user.jpg` (also `/assets/user.jpg`) |
| OxyFit Gym Wall | `/assets/brandkit/backgrounds/oxyfit-gym-wall.jpg` |
| OxyFit Strength Story | `/assets/brandkit/backgrounds/oxyfit-strength-story.jpg` |
| OxyFit Strength | `/assets/brandkit/backgrounds/oxyfit-strength.jpg` |
| OxyFit Studio | `/assets/brandkit/backgrounds/oxyfit-studio.jpg` |

The login screen uses the official OxyFit Studio background by default, and the public, docs and legal sites use the official brand backgrounds in their hero sections with the shared visual language.

### Business templates

| Template | File |
| --- | --- |
| Finance invoice (Excel) | `/assets/brandkit/finance/oxyfit-invoice.xlsx` |
| Finance payslip (Excel) | `/assets/brandkit/finance/oxyfit-payslip.xlsx` |
| Presentation (PowerPoint) | `/assets/brandkit/presentations/oxyfit-powerpoint-template.pptx` |
| Fitness proposal (Word) | `/assets/brandkit/documents/oxyfit-fitness-proposal.docx` |
| Letterhead (Word) | `/assets/brandkit/documents/oxyfit-letterhead.docx` |

### Brand foundations

- Typography: **Plus Jakarta Sans** with Material Symbols icons.
- Brand red: `#DA092D`; ink: `#0F172B`; light surface: `#F8FAFC`.
- Maximum UI corner radius: `10px`.
- Use the light logo on light surfaces and the dark logo on dark surfaces; keep clear space around the mark and do not recolour it.
