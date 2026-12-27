## Platform subscription pricing

Public subscription pricing on `https://www.oxyfit.org/pricing` is controlled centrally by authorised platform pricing managers through **System → Platform Pricing**. Permitted users are the platform operator, tenant administrators and any usernames explicitly listed in `pricingManagers`. Tenant membership fees and receipt tax settings are separate and remain configured per organisation. Permitted tenant managers can manage their own organisation's subscription record from **Organisation Subscription**.

## Restored pricing presentation

The public pricing page restores the verified historical presentation:

- **Monthly** — ₹1,799 per month
- **3 months (quarterly)** — ₹5,099, Save 5%
- **6 months (half-yearly)** — ₹9,699, Save 10%
- **Yearly** — ₹17,990, 2 months free (pay for 10 months, get 12)
- Every billing cycle includes every product feature; prices exclude GST and GST is added where applicable.

Historical monthly base prices and fixed cycle prices are stored in the pricing configuration so the public page does not depend on hardcoded frontend maths.

## Pricing rules and branch calculator

The public calculator calls the server quote endpoint, which recomputes every figure from the centrally saved configuration:

```
Subtotal = Base Subscription for the billing period
         + eligible Additional Branches × per-branch rate
           (after billing-cycle and package discounts)
         + priced add-ons − promotion code discount
Tax      = applicable tax rate on taxable subtotal
Total    = Subtotal + Tax
```

- Each plan defines its name, summary, base price, fixed or percentage billing-cycle prices, included branch count, additional branch rate, trial days, effective-from date and active/inactive state.
- One branch is included in the base subscription by default. Additional branches are charged at the configured per-branch rate and multiplied by the selected billing period.
- Branch packages are configurable and not hardcoded in the frontend. Default tiers include Standard (1–2 branches, 0%), 3-branch package (3 branches, 10% discount on eligible branch charges), up to 5 branches, up to 10 branches and Enterprise (11+ branches, enquiry state).
- The calculator shows base subscription, included branch count, additional branch count, per-branch charges, package discount, billing period, tax where applicable and final payable amount.
- Required example: **1 default included branch + 2 additional branches = 3 total branches**, which matches the 3-branch package and applies the **10% package discount** to eligible additional-branch charges.
- Rates are never invented: the historical per-branch add-on rate is intentionally unset until an authorised pricing manager configures an approved value. Until then single-branch base plans calculate normally while multi-branch quotes show a clear tailored-quote/enquiry state.
- Priced add-ons have a label, price, unit and active state; discount codes support percentage or fixed amounts with optional expiry dates.
- Tax rate, tax label, currency, symbol, inclusions, billing notes, FAQ content and cycle labels are configurable.

## Server-side calculation and validation

The public calculator posts the selected plan/package, branch count, billing cycle, add-ons and optional promotion code to the quote endpoint. The server reads the saved configuration, recalculates every price, validates quantities, branch limits, taxes, package eligibility and plan availability, and ignores any client-supplied prices or totals. Invalid or unknown plans, add-ons, codes, packages or branch counts are rejected with `400`.

## Version history, effective dates and audit

- Every save creates a new immutable pricing version snapshot with version number, timestamp, currency, plan/package counts, active state and summary.
- The Platform Pricing screen shows the version history table with a refresh action; partial updates merge omitted keys with the currently saved configuration so branch packages and pricing managers are not lost.
- Effective dates and active/inactive flags control what is currently published publicly.
- Every update writes an audit entry; public pricing responses are served with no-store caching.

## Tenant subscription management

Permitted tenant managers (and authorised platform administration) can create and manage subscriptions for an organisation:

- Select a centrally configured plan, package, branch count, billing cycle, add-ons and optional discount code, then calculate a server-validated quote.
- Creating a subscription stores a server-priced snapshot (prices, cycle, discounts, tax, total, pricing version, period dates). The snapshot is immutable and historical subscriptions/invoices are never silently rewritten.
- Status changes (`trialing`, `active`, `past_due`, `cancelled`) and authorised additive billing adjustments (with mandatory reason) are recorded with actor and timestamp in subscription history.
- Cross-tenant access and management by unauthorised roles are rejected server-side.

## Checkout gating

Checkout is enabled only when the configured pricing is complete (including positive branch pricing where multi-branch checkout is offered) and authorised platform administration explicitly enables checkout. When checkout is disabled or a multi-branch rate is unconfigured, visitors use the enquiry/enterprise form to contact the team; subscription enquiries are stored as enquiries for authorised CRM users and notify the central enquiry identity.

> [!IMPORTANT]
> Do not publish rates you have not approved. Confirm approved per-branch rates before enabling multi-branch quotes or checkout.
