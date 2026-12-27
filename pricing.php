<?php
require __DIR__ . '/_layout.php';
oxyPublicHeader(['file' => 'pricing', 'active' => 'pricing', 'suffix' => 'Pricing', 'description' => 'OxyFit subscription pricing: one branch included in the base subscription, additional branches as paid add-ons, with applicable taxes. Request a tailored quote for your organisation.']);
$initialPricing = null;
try {
    $appRoot = dirname(__DIR__);
    if (is_file($appRoot . '/includes/functions.php') && is_file($appRoot . '/includes/db.php')) {
        if (!function_exists('oxyfitGetPricingConfig')) {
            require_once $appRoot . '/config/app.php';
            require_once $appRoot . '/includes/db.php';
            require_once $appRoot . '/includes/functions.php';
        }
        if (function_exists('oxyfitGetPricingConfig') && checkDBConnection()) {
            $initialPricing = oxyfitPublicPricingPayload(oxyfitGetPricingConfig(getDB()));
        }
    }
} catch (Throwable $e) {
    $initialPricing = null;
}
$initialConfigured = is_array($initialPricing) && !empty($initialPricing['configured']);
$pricingJson = $initialPricing ? json_encode($initialPricing, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) : 'null';
?>
<main id="main">
  <section class="page-hero">
    <div class="container">
      <span class="eyebrow">Pricing</span>
      <h1>One subscription, shaped around your branches</h1>
      <p>Your OxyFit base subscription includes one branch, with additional branches added as paid add-ons and applicable taxes shown separately. Request a tailored proposal for your organisation and rollout plan.</p>
    </div>
  </section>

  <section class="section" style="padding-top:16px">
    <div class="container pricing-layout" data-pricing-app data-initial-pricing="<?= oxyE($pricingJson) ?>">
      <div class="pricing-main">
        <div class="info-card pricing-enquiry-view" data-pricing-enquiry-view<?= $initialConfigured ? ' hidden' : '' ?>>
          <span class="eyebrow">Tailored proposal</span>
          <h2>Request pricing for your branches and team size</h2>
          <p class="pricing-lede">Every fitness business runs differently. Tell us how many branches you operate, the size of your team and when you plan to go live, and we will prepare a clear subscription proposal for your organisation.</p>

          <div class="pricing-structure">
            <article class="pricing-structure-item">
              <span class="card-ico"><span class="material-symbols-outlined">storefront</span></span>
              <h3>Base subscription</h3>
              <p>One branch is included in the base subscription, covering the complete OxyFit platform and core modules.</p>
            </article>
            <article class="pricing-structure-item">
              <span class="card-ico"><span class="material-symbols-outlined">account_tree</span></span>
              <h3>Additional branches</h3>
              <p>Each extra branch is added as a paid add-on. Your proposal shows the branch rate and total for the branches you need.</p>
            </article>
            <article class="pricing-structure-item">
              <span class="card-ico"><span class="material-symbols-outlined">receipt_long</span></span>
              <h3>Taxes &amp; billing cycle</h3>
              <p>Applicable taxes and billing frequency are listed separately, so the total payable is clear before you commit.</p>
            </article>
          </div>

          <ul class="ticks pricing-enquiry-points" role="list">
            <li><span class="material-symbols-outlined">check_circle</span>One connected platform with members, attendance, fees, payments, CRM and reporting</li>
            <li><span class="material-symbols-outlined">check_circle</span>Clear branch-by-branch pricing with no hidden charges</li>
            <li><span class="material-symbols-outlined">check_circle</span>Onboarding guidance, data migration help and documentation included</li>
          </ul>

          <div class="pricing-actions">
            <a class="btn btn-primary" href="contact?type=subscription#contact-form">Request a tailored quote</a>
            <a class="btn btn-ghost" href="demo">Book a walkthrough</a>
          </div>
          <p class="pricing-formula">Each proposal is confirmed in writing with the base subscription, additional branch pricing and applicable taxes listed separately.</p>
        </div>

        <div class="form-card pricing-calculator" data-pricing-calculator-view<?= $initialConfigured ? '' : ' hidden' ?>>
          <h2>Subscription calculator</h2>
          <p data-pricing-status role="status" aria-live="polite"></p>

          <form data-pricing-form novalidate>
            <div class="form-grid">
              <div class="field full" data-pricing-plan-wrap hidden>
                <label for="p-plan">Subscription plan</label>
                <select id="p-plan" name="planId" class="select"></select>
                <small class="field-hint" data-pricing-plan-hint></small>
                <span class="field-error"></span>
              </div>
              <div class="field full">
                <label for="p-branches">Number of branches <span class="req">*</span></label>
                <input id="p-branches" name="branches" type="number" min="1" max="500" step="1" value="1" class="input" inputmode="numeric" required>
                <small class="field-hint">One branch is included in the base subscription. Additional branches are charged at the branch add-on rate.</small>
                <span class="field-error"></span>
              </div>
              <div class="field full" data-pricing-cycle-wrap hidden>
                <label for="p-cycle">Billing frequency</label>
                <select id="p-cycle" name="billingCycle" class="select"></select>
                <span class="field-error"></span>
              </div>
              <div class="field full" data-pricing-addons-wrap hidden>
                <div class="field-label">Optional add-ons</div>
                <div data-pricing-addon-list class="space-y-2"></div>
              </div>
              <div class="field full">
                <label for="p-discount">Discount code (optional)</label>
                <input id="p-discount" name="discountCode" type="text" class="input" maxlength="40" autocomplete="off" placeholder="Enter a configured promotion code">
                <span class="field-error"></span>
              </div>
              <div class="field full">
                <div class="pricing-breakdown" data-pricing-breakdown aria-live="polite"></div>
              </div>
            </div>
            <div class="pricing-actions">
              <button type="button" class="btn btn-primary" data-pricing-calculate disabled>Calculate total</button>
              <a class="btn btn-ghost" href="contact?type=subscription#contact-form" data-pricing-enquiry>Enquire about pricing</a>
              <a class="btn btn-primary" href="contact?type=subscription#contact-form" data-pricing-checkout hidden aria-disabled="true">Continue to checkout enquiry</a>
            </div>
            <p class="pricing-formula">Total = Base Subscription + (Additional Branches × Branch Add-on Rate) + Applicable Taxes</p>
          </form>
        </div>
      </div>

      <div>
        <div class="info-card" data-pricing-plan>
          <h3 data-pricing-plan-name>OxyFit Subscription</h3>
          <p data-pricing-plan-summary>Complete OxyFit platform with one branch included. Additional branches are paid add-ons.</p>
          <div class="pricing-rate" data-pricing-rate hidden></div>
          <ul class="ticks" role="list" data-pricing-inclusions></ul>
          <div data-pricing-addons-wrap hidden>
            <h4 style="font-size:0.98rem;margin-top:18px">Add-ons</h4>
            <ul class="ticks" role="list" data-pricing-addons></ul>
          </div>
          <p class="pricing-note" data-pricing-notes hidden></p>
        </div>
        <div class="info-card" style="margin-top:16px">
          <h3 style="font-size:1rem">What's always included</h3>
          <ul class="ticks" role="list">
            <li><span class="material-symbols-outlined">check_circle</span>Members, attendance, fees, payments and receipts</li>
            <li><span class="material-symbols-outlined">check_circle</span>Role-based access control for six standard roles</li>
            <li><span class="material-symbols-outlined">check_circle</span>CRM enquiries, helpdesk and notifications</li>
            <li><span class="material-symbols-outlined">check_circle</span>Personal Training, monthly BMI analytics and form builder</li>
            <li><span class="material-symbols-outlined">check_circle</span>Self-hosted deployment support via our documentation team</li>
          </ul>
          <p style="margin-top:14px;color:var(--muted);font-size:0.9rem">Need a walkthrough first? <a class="text-link" href="demo">Book a demo</a> or <a class="text-link" href="<?= oxyE(OXY_DEMO_URL) ?>" target="_blank" rel="noopener">open the live demo</a>.</p>
        </div>
      </div>
    </div>
  </section>

  <section class="section" style="padding-top:0" id="pricing-enquiry">
    <div class="container contact-grid">
      <div>
        <div class="info-card">
          <h3 style="font-size:1.05rem;margin-bottom:6px">How billing works</h3>
          <ul class="ticks" role="list">
            <li><span class="material-symbols-outlined">check_circle</span>Base subscription covers one branch</li>
            <li><span class="material-symbols-outlined">check_circle</span>Additional branches are mandatory paid add-ons</li>
            <li><span class="material-symbols-outlined">check_circle</span>Taxes are added as applicable and shown separately</li>
            <li><span class="material-symbols-outlined">check_circle</span>All totals are recalculated and validated on the server</li>
            <li><span class="material-symbols-outlined">check_circle</span>Existing customer billing stays unchanged</li>
          </ul>
          <p style="margin-top:14px;color:var(--muted);font-size:0.9rem">Questions? Email <a class="text-link" href="mailto:<?= oxyE(oxyPublicEmail('enquiry')) ?>"><?= oxyE(oxyPublicEmail('enquiry')) ?></a>.</p>
        </div>
      </div>
      <?php oxyPublicContactForm('subscription', 'Request a subscription quote', 'Tell us how many branches you need and we will confirm your quote and onboarding plan.'); ?>
    </div>
  </section>
</main>
<?php oxyPublicFooter(); ?>
