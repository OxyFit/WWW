<?php
require __DIR__ . '/_layout.php';
oxyPublicHeader(['file' => 'pricing', 'active' => 'pricing', 'suffix' => 'Pricing', 'description' => 'OxyFit subscription pricing: one branch included in the base subscription, additional branches as paid add-ons, with applicable taxes. Build a server-validated quote and enquire or start checkout.']);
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
$pricingJson = $initialPricing ? json_encode($initialPricing, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) : 'null';
?>
<main id="main">
  <section class="page-hero">
    <div class="container">
      <span class="eyebrow">Pricing</span>
      <h1>Simple subscription, one branch included</h1>
      <p>Your OxyFit base subscription includes one branch. Every additional branch is a paid add-on. Use the calculator below for a server-validated estimate including applicable taxes.</p>
    </div>
  </section>

  <section class="section" style="padding-top:16px">
    <div class="container pricing-layout" data-pricing-app data-initial-pricing="<?= oxyE($pricingJson) ?>">
      <div class="form-card pricing-calculator">
        <h2>Subscription calculator</h2>
        <p data-pricing-status role="status" aria-live="polite">Loading current pricing…</p>

        <div class="pricing-banner" data-pricing-unconfigured hidden>
          <strong>Pricing is not published yet</strong>
          <span>Our team is finalising subscription rates. Send an enquiry and we will share a tailored quote for your branches — no rates are shown until they are officially configured.</span>
        </div>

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
            <a class="btn btn-ghost" href="contact?type=subscription" data-pricing-enquiry>Enquire about pricing</a>
            <a class="btn btn-primary" href="contact?type=subscription" data-pricing-checkout hidden aria-disabled="true">Continue to checkout enquiry</a>
          </div>
          <p class="pricing-formula">Total = Base Subscription + (Additional Branches × Branch Add-on Rate) + Applicable Taxes</p>
        </form>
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
            <li><span class="material-symbols-outlined">check_circle</span>Roles and branch-level access control</li>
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
