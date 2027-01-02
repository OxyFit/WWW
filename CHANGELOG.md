# OxyFit Public Website Changelog

Repository: https://github.com/OxyFit/WWW — independently versioned, grouped by ecosystem release.

## [Unreleased]
- Fixed standalone public deployment HTTP 500 by loading the self-contained `_analytics.php` helper instead of the workspace `config/analytics.php`; public GTM container isolation (`GTM-PRNT6C8R` only) is unchanged.
- Updated tenancy and demo documentation: concrete HTTPS public tenant subdomains `https://<subdomain>.oxyfit.app` are accepted in Application Base URL (reserved/apex/nested hosts rejected), and demo provisioning now applies explicit env passwords on re-runs and always prints generated passwords.

## [2.1.0] — 2026-12-27 — Ecosystem release 2026.12.27
- Restored historical pricing presentation: Monthly ₹1,799, 3 months ₹5,099 (Save 5%), 6 months ₹9,699 (Save 10%), Yearly ₹17,990 (2 months free); all features included; prices exclude GST.
- Added backend-validated branch calculator with cycle, branch count, package and Enterprise enquiry states.
- Restored professional header navigation: Product and Services accessibly grouped mega menus, Pricing link, a Company dropdown containing About, FAQ, Contact and Bug Tracker in that order, and a Contact Us CTA linking to https://www.oxyfit.org/contact, with mobile grouped navigation.
- Restored Product overview, Features, Services, Demo and FAQ pages and redirected the legacy `/solutions` URL to canonical `/services`; duplicate public legal pages and unused company/support routes remain removed.
- Rebuilt header/footer; footer logo enlarged ~40%; Documentation link, exact CONZEX copyright wording and CIN; legal links only in footer legal section.
- Removed mobile app store badges from the footer; aligned typography, colour tokens and max 10px radius with Docs and Legal.
- All public-facing Contact/Contact Us links resolve to https://www.oxyfit.org/contact; removed installation/setup-guide references from public pages.
- Replaced header/footer logos, icons, favicons and metadata imagery with official OxyFit Brandkit source assets and bundled only the 19 Brandkit source files (five official backgrounds, default avatar, logo preview reference, Excel invoice/payslip templates, PowerPoint template and Word proposal/letterhead templates); non-source background and social artwork was removed.
- Added a downloadable **Brand kit** page at `/branding` (linked from footer Resources) and applied the official brand backgrounds, `#DA092D` / `#0F172B` tokens, Plus Jakarta Sans typography and maximum 10px radius.
- Documented strict fresh-install FQDN requirements, Application Base URL auto-detection, the explicit **Is this a demo?** checkbox for `https://demo.oxyfit.app`, and `demo.oxyfit.app` exclusivity as the live demo workspace with sample data.

## [2.0.0] — 2026-12-25 — Ecosystem release 2026.12.25
- Initial separated Public website release (enquiry-led pages, bug tracker, shared domain configuration).
