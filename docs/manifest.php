<?php
return json_decode(<<<'JSON'
{
  "categories": [
    {
      "id": "start",
      "title": "Start here",
      "icon": "rocket_launch",
      "topics": [
        "getting-started",
        "roles-permissions"
      ]
    },
    {
      "id": "operations",
      "title": "Members & operations",
      "icon": "groups",
      "topics": [
        "members-admissions",
        "plans-fees",
        "attendance-kiosk",
        "belt-exams",
        "classes-schedule",
        "crm-enquiries",
        "member-portal",
        "personal-training",
        "bmi-analytics",
        "dynamic-forms",
        "helpdesk-support"
      ]
    },
    {
      "id": "money",
      "title": "Payments & finance",
      "icon": "payments",
      "topics": [
        "payments-verification",
        "finance-ledger"
      ]
    },
    {
      "id": "admin",
      "title": "Administration",
      "icon": "admin_panel_settings",
      "topics": [
        "staff-branches",
        "communication",
        "notifications",
        "id-cards",
        "reports-audit"
      ]
    },
    {
      "id": "config",
      "title": "Configuration",
      "icon": "tune",
      "topics": [
        "branding",
        "banner-gallery",
        "smtp-email",
        "platform-pricing"
      ]
    },
    {
      "id": "reference",
      "title": "Data & help",
      "icon": "menu_book",
      "topics": [
        "data-export-backup",
        "security-privacy",
        "troubleshooting",
        "release-compatibility"
      ]
    },
    {
      "id": "deployment",
      "title": "Deployment & tenancy",
      "icon": "dns",
      "topics": [
        "multi-tenant-domains",
        "white-label-mobile",
        "api-native-readiness",
        "demo-data-management",
        "module-access"
      ]
    }
  ],
  "topics": {
    "getting-started": {
      "title": "Getting started",
      "category": "start",
      "icon": "rocket_launch",
      "summary": "Sign in, change your password, find your way around and run OxyFit locally.",
      "file": "getting-started.md",
      "categoryTitle": "Start here"
    },
    "roles-permissions": {
      "title": "Roles & permissions",
      "category": "start",
      "icon": "badge",
      "summary": "Understand what each role can see and how RBAC Policy controls access.",
      "file": "roles-permissions.md",
      "categoryTitle": "Start here"
    },
    "members-admissions": {
      "title": "Members & admissions",
      "category": "operations",
      "icon": "person_add",
      "summary": "Register members, approve online applications, import and export the directory.",
      "file": "members-admissions.md",
      "categoryTitle": "Members & operations"
    },
    "plans-fees": {
      "title": "Plans, levels & fees",
      "category": "operations",
      "icon": "sell",
      "summary": "Set membership plans, levels, custom fees and business terminology.",
      "file": "plans-fees.md",
      "categoryTitle": "Members & operations"
    },
    "payments-verification": {
      "title": "Payments & verification",
      "category": "money",
      "icon": "verified",
      "summary": "UPI, bank transfer, gateway payments, partial payments and approval rules.",
      "file": "payments-verification.md",
      "categoryTitle": "Payments & finance"
    },
    "attendance-kiosk": {
      "title": "Attendance & QR check-in",
      "category": "operations",
      "icon": "qr_code_scanner",
      "summary": "Mark daily attendance, use the QR kiosk and review holidays and history.",
      "file": "attendance-kiosk.md",
      "categoryTitle": "Members & operations"
    },
    "belt-exams": {
      "title": "Belt exams & applications",
      "category": "operations",
      "icon": "sports_martial_arts",
      "summary": "Configure levels, open the belt exam portal and manage candidate applications.",
      "file": "belt-exams.md",
      "categoryTitle": "Members & operations"
    },
    "classes-schedule": {
      "title": "Classes & schedules",
      "category": "operations",
      "icon": "calendar_month",
      "summary": "Plan training sessions, assign instructors and view schedules by branch.",
      "file": "classes-schedule.md",
      "categoryTitle": "Members & operations"
    },
    "crm-enquiries": {
      "title": "Enquiries & CRM",
      "category": "operations",
      "icon": "handshake",
      "summary": "Capture leads, schedule follow-ups and convert enquiries into admissions.",
      "file": "crm-enquiries.md",
      "categoryTitle": "Members & operations"
    },
    "member-portal": {
      "title": "Member portal",
      "category": "operations",
      "icon": "account_circle",
      "summary": "What members can do: profile, ID card, fees, attendance, schedule and tickets.",
      "file": "member-portal.md",
      "categoryTitle": "Members & operations"
    },
    "finance-ledger": {
      "title": "Finance & ledger",
      "category": "money",
      "icon": "account_balance_wallet",
      "summary": "Track verified income, expenses, vendors, staff salaries and ledger exports.",
      "file": "finance-ledger.md",
      "categoryTitle": "Payments & finance"
    },
    "staff-branches": {
      "title": "Staff, branches & access",
      "category": "admin",
      "icon": "admin_panel_settings",
      "summary": "Add branches, create staff accounts and control what each person can access.",
      "file": "staff-branches.md",
      "categoryTitle": "Administration"
    },
    "communication": {
      "title": "Email, WhatsApp & templates",
      "category": "admin",
      "icon": "forum",
      "summary": "Configure email and WhatsApp, edit message templates and send notifications.",
      "file": "communication.md",
      "categoryTitle": "Administration"
    },
    "notifications": {
      "title": "Notification centre & workflows",
      "category": "admin",
      "icon": "notifications",
      "summary": "Review alerts, notification history and automated workflow settings.",
      "file": "notifications.md",
      "categoryTitle": "Administration"
    },
    "id-cards": {
      "title": "ID cards & public verification",
      "category": "admin",
      "icon": "badge",
      "summary": "Design branded digital ID cards and verify them with a public QR link.",
      "file": "id-cards.md",
      "categoryTitle": "Administration"
    },
    "reports-audit": {
      "title": "Dashboards, reports & audit",
      "category": "admin",
      "icon": "analytics",
      "summary": "Use role dashboards, the export centre and audit logs to run and review the business.",
      "file": "reports-audit.md",
      "categoryTitle": "Administration"
    },
    "branding": {
      "title": "Branding & application configuration",
      "category": "config",
      "icon": "palette",
      "summary": "Apply OxyFit or tenant branding across the app, portals, emails and ID cards.",
      "file": "branding.md",
      "categoryTitle": "Configuration"
    },
    "banner-gallery": {
      "title": "Website banner & Instagram gallery",
      "category": "config",
      "icon": "photo_camera",
      "summary": "Publish a platform announcement banner and a safe Instagram gallery.",
      "file": "banner-gallery.md",
      "categoryTitle": "Configuration"
    },
    "smtp-email": {
      "title": "SMTP & email delivery",
      "category": "config",
      "icon": "mark_email_read",
      "summary": "Set up your mail server, sender identity and test email delivery.",
      "file": "smtp-email.md",
      "categoryTitle": "Configuration"
    },
    "data-export-backup": {
      "title": "Data export, backup & recovery",
      "category": "reference",
      "icon": "backup",
      "summary": "Export your records, download backups and keep recovery copies safe.",
      "file": "data-export-backup.md",
      "categoryTitle": "Data & help"
    },
    "security-privacy": {
      "title": "Security & data protection",
      "category": "reference",
      "icon": "shield_lock",
      "summary": "How OxyFit isolates organisations, protects accounts and verifies payments.",
      "file": "security-privacy.md",
      "categoryTitle": "Data & help"
    },
    "troubleshooting": {
      "title": "Troubleshooting & FAQ",
      "category": "reference",
      "icon": "build_circle",
      "summary": "Fix common sign-in, email, WhatsApp, payment and hosting problems.",
      "file": "troubleshooting.md",
      "categoryTitle": "Data & help"
    },
    "multi-tenant-domains": {
      "title": "Multi-tenant domains & hosting",
      "category": "deployment",
      "icon": "dns",
      "summary": "Map customer subdomains, custom domains, the public website and docs to the right tenant safely.",
      "file": "multi-tenant-domains.md",
      "categoryTitle": "Deployment & tenancy"
    },
    "demo-data-management": {
      "title": "Demo data management",
      "category": "deployment",
      "icon": "dataset",
      "summary": "Import, restore, delete and schedule the clearly marked demo dataset without touching genuine records.",
      "file": "demo-data-management.md",
      "categoryTitle": "Deployment & tenancy"
    },
    "module-access": {
      "title": "Module access & gating",
      "category": "deployment",
      "icon": "toggle_on",
      "summary": "Enable or disable admissions and belt exam modules centrally while keeping data and permissions intact.",
      "file": "module-access.md",
      "categoryTitle": "Deployment & tenancy"
    },
    "personal-training": {
      "title": "Personal Training",
      "category": "operations",
      "icon": "fitness_center",
      "summary": "Assign members to trainers, manage availability and workloads, and run trainer and member PT workspaces.",
      "file": "personal-training.md",
      "categoryTitle": "Members & operations"
    },
    "bmi-analytics": {
      "title": "Monthly BMI analytics",
      "category": "operations",
      "icon": "monitor_weight",
      "summary": "Record height, weight and BMI history with charts, age-appropriate screening caveats, unit conversion and privacy controls.",
      "file": "bmi-analytics.md",
      "categoryTitle": "Members & operations"
    },
    "dynamic-forms": {
      "title": "Dynamic form builder",
      "category": "operations",
      "icon": "dynamic_form",
      "summary": "Build multi-page conditional forms, publish public links and review, export and protect submissions.",
      "file": "dynamic-forms.md",
      "categoryTitle": "Members & operations"
    },
    "helpdesk-support": {
      "title": "Helpdesk & support tickets",
      "category": "operations",
      "icon": "support_agent",
      "summary": "Raise, assign, escalate, comment on and close support tickets with full history and tenant isolation.",
      "file": "helpdesk-support.md",
      "categoryTitle": "Members & operations"
    },
    "platform-pricing": {
      "title": "Platform subscription pricing",
      "category": "config",
      "icon": "price_check",
      "summary": "Control public subscription pricing, branch add-ons, billing cycles and checkout gating.",
      "file": "platform-pricing.md",
      "categoryTitle": "Configuration"
    },
    "white-label-mobile": {
      "title": "White-label mobile readiness",
      "category": "deployment",
      "icon": "phone_iphone",
      "summary": "Central tenant branding, mobile configuration payload, store readiness and host-only tenant resolution for native apps.",
      "file": "white-label-mobile.md",
      "categoryTitle": "Deployment & tenancy"
    },
    "api-native-readiness": {
      "title": "API & native app readiness",
      "category": "deployment",
      "icon": "api",
      "summary": "Versioned API surface, token authentication with refresh rotation, RBAC scoping, devices, push readiness and compatibility rules.",
      "file": "api-native-readiness.md",
      "categoryTitle": "Deployment & tenancy"
    },
    "release-compatibility": {
      "title": "Version history & release compatibility",
      "category": "reference",
      "icon": "verified",
      "summary": "Shared ecosystem release identifier, per-project version compatibility matrix and documented upgrade paths.",
      "file": "release-compatibility.md",
      "categoryTitle": "Data & help"
    }
  },
  "currentVersion": "2.1.0",
  "versions": [
    {
      "version": "2.1.0",
      "date": "2026-12-27",
      "status": "Current",
      "type": "Feature and rebuild release",
      "ecosystemRelease": "2026.12.27",
      "summary": "Second full ecosystem rebuild: historical subscription pricing and branch calculator restored, Public marketing navigation and pages restored with Product/Services mega menus, Docs and Legal unified with the Public design system, and coordinated release metadata with all four project software versions aligned at 2.1.0.",
      "features": [
        "Public pricing restored from the verified historical pricing presentation with Monthly (Rs 1,799 base), 3-month, 6-month and Yearly billing cycles and all features included in every cycle",
        "Backend-validated branch pricing calculator with included branch, additional branch charges, configurable branch packages (including the 3-branch 10% discount tier), applicable tax and enterprise enquiry state",
        "Authorised platform pricing management for administrators and configured pricing managers with version history and immutable subscription pricing snapshots",
        "Public website header navigation restored with Product and Services mega menus, Pricing and a Company dropdown containing About, FAQ, Contact and Bug Tracker in that order, a Contact Us header button and absolute Contact links; Product overview, Features, Services, Demo and FAQ pages restored and /solutions redirected to /services",
        "Shared ecosystem release identifier and four-project compatibility matrix documented alongside per-project release metadata and changelogs, with Core/Public/Docs/Legal site software versions aligned at 2.1.0 and the legal policy set aligned at 2.1.0",
        "Documentation and Legal headers, footers, typography, colour tokens and components unified with the Public product website",
        "OxyFit Brandkit source assets applied across Core, Public, Docs and Legal using only the exact 17 official files: light/dark logo SVGs and PNGs, transparent icon, app icon, favicon ICO, three photography backgrounds, avatar, logo preview and business templates",
        "Professional customer invoices, payment receipts and staff payslips with optional tax breakdown, tax-inclusive fee snapshots and admin/root payroll access",
        "Referral tracking records who referred each customer and the salesperson who onboarded them, with configurable referral bonus settings and qualifying/payout lifecycle"
      ],
      "improvements": [
        "Footer logo enlarged approximately 40% with consistent branding, Documentation link, CONZEX copyright wording and CIN across Public, Docs and Legal",
        "Legal policy links removed from the Legal main header and kept only in the footer copyright/legal section; duplicate ownership blocks removed from Legal content",
        "Docs and Legal now use Plus Jakarta Sans, the OxyFit colour system, shared header/footer layout and the global maximum 10px corner radius",
        "Restored Public marketing pages updated to the shared design, central contact details and current legal URLs; duplicate legal pages remain on legal.oxyfit.org and legacy links were replaced",
        "Public navigation uses accessible Product/Services mega menus and a Company dropdown on desktop with collapsible grouped links on mobile",
        "Docs buttons, version history notes and compatibility links refined; search, breadcrumbs, on-page contents, prev/next navigation and image lightbox preserved",
        "Footer mobile-app promotional store badges removed from the Public footer while Core mobile app infrastructure remains intact",
        "Docs and Public pages no longer reference installation wizards or backend setup guides; deployment guidance lives in the hosting/install documentation generated in the project root"
      ],
      "fixes": [
        "Restored historical pricing figures and billing cycle labels from verified Public history instead of arbitrary pricing",
        "Corrected Public clean-URL checks, navigation references and legacy links across restored marketing pages",
        "Restored Product, Features, Services, Demo and FAQ pages and redirected the legacy Solutions URL to canonical Services",
        "Fixed stale Docs call-to-action styling and the obsolete pricing/FAQ link on the documentation home",
        "Removed duplicate company ownership and CIN blocks outside the footer copyright section",
        "Aligned the displayed Legal policy version and every public-facing Contact link with the current 2.1.0 release and canonical https://www.oxyfit.org/contact URL"
      ],
      "security": [
        "Public pricing quotes are recalculated and validated server-side; client-supplied totals are ignored",
        "Platform pricing management is restricted server-side to root, tenant administrators and explicitly configured pricing managers",
        "Subscription snapshots preserve the pricing version and issued amounts when pricing configuration later changes",
        "Pricing configuration updates are audit logged and partial updates preserve omitted configuration keys"
      ],
      "breakingChanges": [
        "Legacy Public /solutions URL now 301 redirects to canonical /services; duplicate Public legal pages (/privacy, /terms, /cookie) and unused /company and /support routes remain removed",
        "Legal header no longer exposes legal policy links; policy navigation remains in the Legal sidebar and Terms/Privacy/Cookies remain in the footer legal section",
        "Legal site software version is aligned to 2.1.0 with Core, Public and Docs; the legal policy set aligned at 2.1.0",
        "Additional-branch pricing requires an authorised administrator or pricing manager to configure the per-branch rate before multi-branch quotes can be calculated"
      ],
      "migrations": [
        "No destructive database schema migration; existing schema remains compatible",
        "Platform pricing configuration gains branchPackages, pricingManagers, cycle price labels and version history; saved configuration is normalised with defaults",
        "Existing subscriptions and invoices keep their stored snapshots and amounts; new snapshots record pricingVersion",
        "Additive fields and tables for referrals, referral bonus settings and tax-inclusive fee snapshot breakdowns; no destructive changes to existing records",
        "Payslip salary transactions enforce duplicate staff/month guards while allowing admin/root payroll generation"
      ],
      "compatibility": "PHP 8.1+ with MySQL 8 / MariaDB 10.4+ or SQLite for local testing; Apache, LiteSpeed or cPanel-compatible hosting. No Node server, Redis or Docker required. Public website, Docs and Legal are independently deployable static/PHP projects with no shared database dependency.",
      "url": ""
    },
    {
      "version": "2.0.0",
      "date": "2026-12-26",
      "status": "Current",
      "type": "Major platform release",
      "summary": "Connected fitness platform upgrade covering role-scoped CRM, personal training, lifetime BMI and body-composition analytics, dynamic forms, subscription pricing, white-label readiness and stronger security.",
      "features": [
        "Role-scoped Personal Training assignments, trainer workspaces and member portal",
        "Lifetime BMI and body-composition analytics with goals, exports and printable history",
        "Dynamic form builder with conditional logic, publishing controls and submissions export",
        "Subscription pricing calculator with plans, add-ons, discounts, version history and tenant subscription snapshots",
        "Central tenant branding, host-only tenant resolution, white-label mobile configuration and versioned native API"
      ],
      "improvements": [
        "Unified OxyFit design language across the SaaS app, public website and documentation",
        "Clearer permissions, empty states, validation messages and audit trails",
        "Public website navigation, screenshot gallery and documentation search improvements"
      ],
      "fixes": [
        "Tightened tenant and branch isolation across CRM, training, BMI and forms",
        "Corrected unit conversion, measurement precision and historical record preservation",
        "Improved upload validation, CSV export safety and session handling"
      ],
      "security": [
        "CRM access restricted to tenant management roles with server-side enforcement",
        "Trainer and member visibility limited to explicit assignments",
        "Hardened authentication, CSRF, invisible form-token protection, rate limiting and payment webhook verification",
        "Removed internal platform terminology and internal sender addresses from public surfaces"
      ],
      "breakingChanges": [
        "CRM navigation and APIs are unavailable to non-management roles",
        "Members cannot browse a trainer directory; only assigned trainers are visible",
        "Public website displays enquiry@oxyfit.org as its only contact mailbox"
      ],
      "migrations": [
        "member_bmi_records extended with body-composition, vitals, source and audit fields",
        "member_bmi_record_audit, member_bmi_goals and pt_trainer_profiles tables added",
        "dynamic_forms extended with availability windows, limits, timezone and theme settings",
        "Stale CRM permissions removed from non-management roles"
      ],
      "compatibility": "PHP 8.1+ with MySQL 8 / MariaDB 10.4+ or SQLite for local testing; Apache, LiteSpeed or cPanel-compatible hosting. No Node server, Redis or Docker required.",
      "url": ""
    }
  ],
  "ecosystemRelease": "2026.12.27",
  "releaseDate": "2026-12-27",
  "projectVersions": {
    "core": "2.1.0",
    "public": "2.1.0",
    "docs": "2.1.0",
    "legalSite": "2.1.0",
    "legalPolicy": "2.1.0"
  }
}
JSON, true);
