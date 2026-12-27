## Platform subscription pricing

Public subscription pricing on `https://www.oxyfit.org/pricing` is controlled centrally by authorised platform administration through **System → Platform Pricing**. Tenant membership fees and receipt tax settings are separate and remain configured per organisation. Permitted tenant managers can manage their own organisation's subscription record from **Organisation Subscription**.

## Pricing rules

The public calculator calls the server quote endpoint, which recomputes every figure from the centrally saved configuration:

```
Total = Base price (or included branch pricing)
      + (Additional branches × Additional branch price)
      + Priced add-ons
      − Cycle discount
      − Promotion code discount
      + Applicable taxes
```

- Each plan defines its own name, summary, base price, included branches, additional branch price, trial days, effective-from date and active/inactive state.
- One or more branches may be included in a plan; every additional branch is priced using that plan's additional branch rate.
- Billing cycles (monthly, quarterly, annual or custom durations) support configurable labels, durations and percentage discounts.
- Priced add-ons have a label, price, unit (monthly or per cycle) and active state; discount codes support percentage or fixed amounts with optional expiry dates.
- Tax rate, tax label, currency and symbol, plan inclusions, public add-on text and notes are configurable.
- Rates are never invented or defaulted: until authorised platform administration configures positive base and additional-branch rates, pricing shows a contact-for-quote state and checkout stays disabled. Only active plans that have reached their effective date appear publicly.

## Server-side calculation and validation

The public calculator posts the selected plan, number of branches, billing cycle, add-on quantities and optional discount code to the quote endpoint. The server reads the saved configuration, recalculates every price, validates quantities/discount/tax/plan availability and ignores any client-supplied prices or totals. Invalid or unknown plans, add-ons, codes or branch counts are rejected with `400`.

## Version history, effective dates and audit

- Every save creates an immutable pricing version snapshot with version number, timestamp, currency, plan count, active state and summary.
- The Platform Pricing screen shows the version history table with a refresh action.
- Effective dates and active/inactive flags control what is currently published publicly.
- Every update writes an audit entry; public pricing responses are served with no-store caching.

## Tenant subscription management

Permitted tenant managers (and authorised platform administration) can create and manage subscriptions for an organisation:

- Select a centrally configured plan, branch count, billing cycle, add-ons and optional discount code, then calculate a server-validated quote.
- Creating a subscription stores a server-priced snapshot (prices, cycle, discounts, tax, total, pricing version, period dates). The snapshot is immutable and historical subscriptions/invoices are never silently rewritten.
- Status changes (`trialing`, `active`, `past_due`, `cancelled`) and authorised additive billing adjustments (with mandatory reason) are recorded with actor and timestamp in subscription history.
- Cross-tenant access and management by unauthorised roles are rejected server-side.

## Checkout gating

Checkout is enabled only when:

1. positive base and additional-branch rates are configured, and
2. authorised platform administration explicitly enables checkout.

When checkout is disabled or pricing is unconfigured, visitors use the enquiry form to contact the sales team. Subscription enquiries are stored as enquiries for authorised CRM users and notify the central enquiry identity.

> [!IMPORTANT]
> Do not publish rates you have not approved. Save a draft with empty rates to keep the public page in its unconfigured state.
