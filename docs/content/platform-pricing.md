## Platform subscription pricing

Public subscription pricing on `https://www.oxyfit.org/pricing` is controlled centrally by the platform owner through **System → Platform Pricing**. Tenant membership fees and receipt tax settings are separate and remain configured per organisation.

## Pricing rules

The public calculator follows this formula:

```
Total = Base Subscription + (Additional Branches × Branch Add-on Rate) + Applicable Taxes
```

- One branch is always included in the base subscription.
- Every additional branch is a mandatory paid add-on.
- Billing cycles (monthly, quarterly, annual or custom durations) support configurable labels, durations and discounts.
- Tax rate, tax label, currency, inclusions, add-ons and notes are configurable.
- Rates are never invented or defaulted: until the platform owner configures a base subscription and branch add-on rate, pricing shows a contact-for-quote state and checkout stays disabled.

## Server-side calculation

The public calculator calls the quote endpoint, which reads the saved configuration from the database and recomputes every figure server-side. Client-supplied prices, rates, discounts or totals are ignored. Number of branches and billing cycle are validated on the server.

## Checkout gating

Checkout is enabled only when:

1. both a positive base subscription and a positive branch add-on rate are configured, and
2. the platform owner explicitly enables checkout.

When checkout is disabled or pricing is unconfigured, visitors use the enquiry form to contact the sales team. Subscription enquiries are stored as enquiries for authorised CRM users and notify the enquiry identity.

## Updating pricing

Only the platform owner can read or update platform pricing through the root pricing API. Every update writes an audit entry. Public pricing responses are served with no-store caching.

> [!IMPORTANT]
> Do not publish rates you have not approved. Save a draft with empty rates to keep the public page in its unconfigured state.
