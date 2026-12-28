<?php
require __DIR__ . '/_layout.php';
oxyPublicHeader([
    'file' => 'pricing',
    'active' => '',
    'suffix' => 'Pricing',
    'description' => 'OxyFit pricing: every feature included from ₹1,799 per month. Choose monthly, 3-month, 6-month or yearly billing and calculate pricing for one branch or multiple branches.',
]);
$pricingFallback = oxyPublicData('pricing');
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
if (!is_array($initialPricing)) {
    $initialPricing = $pricingFallback;
} else {
    // Supporting display content (FAQ and historical inclusion defaults) is always available.
    $initialPricing['faq'] = $pricingFallback['faq'] ?? [];
}
$cycles = [];
foreach (($initialPricing['billingCycles'] ?? []) as $cy) {
    if (!is_array($cy)) continue;
    $months = max(1, (int)($cy['months'] ?? 1));
    $price = isset($cy['price']) && is_numeric($cy['price']) && (float)$cy['price'] > 0 ? (float)$cy['price'] : null;
    if ($price === null) continue;
    $cycles[] = [
        'key' => (string)($cy['key'] ?? 'monthly'),
        'label' => (string)($cy['label'] ?? 'Monthly'),
        'months' => $months,
        'price' => $price,
        'perMonth' => $price / $months,
        'discountPct' => (float)($cy['discountPct'] ?? 0),
        'badge' => (string)($cy['badge'] ?? ''),
        'summary' => (string)($cy['summary'] ?? ''),
        'popular' => !empty($cy['popular']),
    ];
}
if (empty($cycles)) {
    $cycles[] = ['key' => 'monthly', 'label' => 'Monthly', 'months' => 1, 'price' => 1799.0, 'perMonth' => 1799.0, 'discountPct' => 0, 'badge' => '', 'summary' => 'Pay month to month. Cancel any time.', 'popular' => false];
}
$popular = null;
foreach ($cycles as $cy) { if (!empty($cy['popular'])) { $popular = $cy; break; } }
$popular = $popular ?: $cycles[0];
$baseMonthly = (float)($initialPricing['baseSubscription'] ?? $pricingFallback['baseMonthly'] ?? 1799);
$inclusions = $initialPricing['inclusions'] ?? $initialPricing['included'] ?? $pricingFallback['inclusions'] ?? [];
$branchPackages = $initialPricing['branchPackages'] ?? $pricingFallback['branchPackages'] ?? [];
$taxNote = (string)($initialPricing['taxNote'] ?? $pricingFallback['taxNote'] ?? '');
$billingNote = (string)($initialPricing['billingNote'] ?? $pricingFallback['billingNote'] ?? '');
$branchRateConfigured = !empty($initialPricing['branchRateConfigured']);
$pricingJson = json_encode($initialPricing, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT);
$features = oxyPublicData('features')['categories'] ?? [];
$faq = $pricingFallback['faq'] ?? [];
$enquiryHref = 'https://www.oxyfit.org/contact?type=subscription#contact-form';
$periodLabel = static function (int $months): string {
    return $months === 1 ? '/ month' : '/ ' . $months . ' months';
};
?>
<main id="main">
  <section class="page-hero center">
    <div class="container">
      <span class="eyebrow">Pricing</span>
      <h1>Simple pricing. Every feature included.</h1>
      <p>One plan for your whole business. Pick how often you want to pay — longer billing cycles cost less per month. The base subscription includes your first branch.</p>
    </div>
  </section>

  <section class="section" style="padding-top:8px" data-pricing>
    <div class="container">
      <div style="text-align:center">
        <div class="cycle-switch" role="group" aria-label="Billing cycle">
<?php foreach ($cycles as $cy): ?>
          <button type="button" data-cycle="<?= oxyE($cy['key']) ?>" aria-pressed="<?= $cy['key'] === $popular['key'] ? 'true' : 'false' ?>"><?= oxyE($cy['label']) ?><?php if ($cy['badge'] !== ''): ?><span class="cs-badge"><?= oxyE($cy['badge']) ?></span><?php endif; ?></button>
<?php endforeach; ?>
        </div>
      </div>

      <div class="price-wrap">
        <div class="price-card">
          <span class="plan-badge" data-plan-badge<?= $popular['badge'] === '' ? ' hidden' : '' ?>><?= oxyE($popular['badge']) ?></span>
          <div class="plan-name" data-plan-name><?= oxyE($popular['label']) ?> plan</div>
          <div class="price-figure"><strong data-plan-price><?= oxyE(oxyMoney($popular['price'])) ?></strong><span data-plan-period><?= oxyE($periodLabel($popular['months'])) ?></span></div>
          <p class="price-meta" data-plan-meta><?= $popular['months'] === 1 ? 'Billed monthly.' : 'Works out to ' . oxyE(oxyMoney($popular['perMonth'])) . ' / month.' ?><?php $saving = max(0, $baseMonthly * $popular['months'] - $popular['price']); if ($saving > 0): ?> <span class="save">You save <?= oxyE(oxyMoney($saving)) ?>.</span><?php endif; ?></p>
          <p style="margin-top:6px;color:var(--muted);font-size:0.9rem" data-plan-summary><?= oxyE($popular['summary']) ?></p>
          <a href="<?= oxyE($enquiryHref) ?>" class="btn btn-primary btn-lg" data-plan-cta>Get started</a>
          <a href="<?= oxyE(OXY_DEMO_URL) ?>" target="_blank" rel="noopener" class="btn btn-ghost" style="margin-top:10px">Open live demo</a>
          <p class="price-note"><?= oxyE($taxNote) ?></p>
        </div>
        <div class="price-included">
          <h3>Included in every plan</h3>
          <ul class="ticks" role="list">
<?php foreach ($inclusions as $inc): ?>
            <li><span class="material-symbols-outlined">check_circle</span><?= oxyE($inc) ?></li>
<?php endforeach; ?>
          </ul>
          <p style="margin-top:20px;font-size:0.9rem;color:var(--muted)"><?= oxyE($billingNote) ?></p>
        </div>
      </div>

      <div class="table-scroll">
        <table class="plan-table" aria-label="Billing options">
          <thead><tr><th>Billing cycle</th><th>Price</th><th>Per month</th><th>You save</th></tr></thead>
          <tbody>
<?php foreach ($cycles as $cy): $saving = max(0, $baseMonthly * $cy['months'] - $cy['price']); ?>
            <tr data-plan-row="<?= oxyE($cy['key']) ?>" tabindex="0" role="button"<?= $cy['key'] === $popular['key'] ? ' class="is-current"' : '' ?>>
              <td><strong><?= oxyE($cy['label']) ?></strong><?php if ($cy['badge'] !== ''): ?> <span class="row-badge"><?= oxyE($cy['badge']) ?></span><?php endif; ?></td>
              <td class="num"><?= oxyE(oxyMoney($cy['price'])) ?></td>
              <td><?= oxyE(oxyMoney($cy['perMonth'])) ?></td>
              <td><?= $saving > 0 ? oxyE(oxyMoney($saving)) : '—' ?></td>
            </tr>
<?php endforeach; ?>
          </tbody>
        </table>
      </div>
      <p class="pricing-footnote"><?= oxyE($taxNote) ?> Every subscription includes every product feature — longer billing cycles simply lower the effective monthly cost.</p>
    </div>
    <script type="application/json" id="pricing-data"><?= json_encode(['baseMonthly' => $baseMonthly, 'plans' => $cycles], JSON_HEX_TAG | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE) ?></script>
  </section>

  <section class="section section-alt" id="calculator">
    <div class="container">
      <div class="section-head center">
        <span class="eyebrow">Branch calculator</span>
        <h2>One base subscription, priced for your branches</h2>
        <p>The base subscription includes one branch. Additional branches are charged per branch using the configured rate, with package discounts applied where eligible. All totals are calculated and validated on the server.</p>
      </div>

      <div class="pricing-calculator-card" data-pricing-app data-initial-pricing="<?= oxyE($pricingJson) ?>">
        <div class="pricing-calc-grid">
          <form class="pricing-calc-form" data-pricing-form novalidate>
            <div class="field">
              <label for="p-cycle">Billing frequency</label>
              <select id="p-cycle" name="billingCycle" class="select"></select>
              <span class="field-error"></span>
            </div>
            <div class="field">
              <label for="p-branches">Total number of branches <span class="req">*</span></label>
              <input id="p-branches" name="branches" type="number" min="1" max="500" step="1" value="1" class="input" inputmode="numeric" required>
              <small class="field-hint">One branch is included in the base subscription. For example, 3 total branches = 1 included branch + 2 additional branches.</small>
              <span class="field-error"></span>
            </div>
            <div class="field">
              <label for="p-package">Branch package</label>
              <select id="p-package" name="packageId" class="select"></select>
              <small class="field-hint">Packages and discount tiers are configured by OxyFit. The 3-branch package includes a 10% discount on eligible branch charges.</small>
              <span class="field-error"></span>
            </div>
            <div class="pricing-enterprise-note" data-enterprise-note hidden>
              <span class="material-symbols-outlined">apartment</span>
              <div>
                <strong>Enterprise enquiry</strong>
                <p>For 11 or more branches, our team prepares a tailored enterprise quotation. Use the enquiry link below and include your branch count.</p>
              </div>
            </div>
            <div class="pricing-actions">
              <button type="button" class="btn btn-primary" data-pricing-calculate>Calculate total</button>
              <a class="btn btn-ghost" href="<?= oxyE($enquiryHref) ?>" data-pricing-enquiry>Request a tailored quote</a>
              <a class="btn btn-primary" href="<?= oxyE($enquiryHref) ?>" data-pricing-enterprise hidden>Enquire about Enterprise</a>
            </div>
            <noscript><p class="pricing-formula">JavaScript is required for live calculations. Email <a href="mailto:<?= oxyE(oxyPublicEmail('enquiry')) ?>"><?= oxyE(oxyPublicEmail('enquiry')) ?></a> for a tailored quote.</p></noscript>
          </form>

          <div class="pricing-calc-result" aria-live="polite">
            <div class="pricing-calc-head">
              <h3>Your estimate</h3>
              <p data-pricing-status role="status">Choose your billing cycle and branch count.</p>
            </div>
            <div class="pricing-breakdown-summary" aria-label="How your estimate is calculated">
              <div><strong>Base Subscription</strong><span>Includes 1 branch and every product feature for the selected billing period.</span></div>
              <div><strong>Additional Branches</strong><span>Charged per branch at the configured rate, with package discounts applied to eligible branch charges.</span></div>
            </div>
            <div class="pricing-breakdown" data-pricing-breakdown>
              <p class="pricing-breakdown-empty">Enter your branch count to see the full breakdown.</p>
            </div>
            <p class="pricing-formula" data-pricing-formula>Subtotal = Base subscription for the billing period + eligible additional-branch charges (after billing-cycle and package discounts) + applicable taxes.</p>
          </div>
        </div>

        <div class="pricing-package-strip" aria-label="Available branch packages">
<?php foreach ($branchPackages as $pkg): ?>
          <div class="pricing-package-item">
            <strong><?= oxyE($pkg['label'] ?? '') ?></strong>
            <span><?= (int)($pkg['minBranches'] ?? 1) === (int)($pkg['maxBranches'] ?? 1) ? (int)($pkg['minBranches'] ?? 1) . ' branches' : (int)($pkg['minBranches'] ?? 1) . '–' . (int)($pkg['maxBranches'] ?? 500) . ' branches' ?></span>
            <small><?= !empty($pkg['enterprise']) ? 'Enterprise enquiry' : ((float)($pkg['discountPct'] ?? 0) > 0 ? number_format((float)$pkg['discountPct'], 2) . '% branch discount' : 'Standard branch rate') ?></small>
          </div>
<?php endforeach; ?>
        </div>

        <div class="pricing-rate-state<?= $branchRateConfigured ? ' is-ready' : '' ?>" data-branch-rate-state>
          <span class="material-symbols-outlined"><?= $branchRateConfigured ? 'check_circle' : 'info' ?></span>
          <p data-branch-rate-message><?= $branchRateConfigured
              ? 'Additional branch rates are configured. Your estimate updates as you change billing frequency, branches or package.'
              : 'The base subscription for one branch is shown below. Per-branch add-on rates are confirmed on your tailored quotation — request a quote for multiple branches or Enterprise.' ?></p>
        </div>
      </div>
    </div>
  </section>

  <section class="section" id="explorer">
    <div class="container" data-feature-explorer>
      <div class="section-head center">
        <span class="eyebrow">What you get</span>
        <h2>Every feature, explained</h2>
        <p>Open any section to see what is included and how it works. Every subscription plan includes every feature.</p>
      </div>
      <div class="acc-tools">
        <label class="acc-search"><span class="material-symbols-outlined">search</span><span class="sr-only">Search features</span><input type="search" placeholder="Search features, e.g. WhatsApp or GST" data-feature-search></label>
        <button type="button" class="acc-toggle-all" data-toggle-all>Expand all</button>
      </div>
<?php foreach ($features as $c): ?>
      <details class="acc" id="<?= oxyE($c['id']) ?>">
        <summary>
          <span class="acc-ico"><span class="material-symbols-outlined"><?= oxyE($c['icon']) ?></span></span>
          <span class="acc-title"><strong><?= oxyE($c['title']) ?></strong><small><?= oxyE($c['summary']) ?></small></span>
          <span class="acc-count"><?= count($c['items'] ?? []) ?> features</span>
          <span class="material-symbols-outlined acc-chev">expand_more</span>
        </summary>
        <div class="acc-body">
<?php foreach ($c['items'] ?? [] as $it): ?>
          <div class="acc-item"><strong><span class="material-symbols-outlined">check_circle</span><span data-hl><?= oxyE($it['name']) ?></span></strong><p data-hl><?= oxyE($it['description']) ?></p></div>
<?php endforeach; ?>
        </div>
      </details>
<?php endforeach; ?>
      <p class="acc-empty" data-feature-empty hidden>No features match your search.</p>
    </div>
  </section>

  <section class="section section-alt" id="faq">
    <div class="container">
      <div class="section-head center"><span class="eyebrow">Pricing FAQ</span><h2>Pricing questions</h2></div>
      <div class="faq">
<?php foreach ($faq as $f): ?>
        <details><summary><?= oxyE($f['q'] ?? '') ?> <span class="material-symbols-outlined">add</span></summary><p><?= oxyE($f['a'] ?? '') ?></p></details>
<?php endforeach; ?>
      </div>
    </div>
  </section>

<?php oxyPublicCta(); ?>
</main>
<?php oxyPublicFooter(); ?>
