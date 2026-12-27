<?php
require __DIR__ . '/_layout.php';
oxyPublicHeader(['file' => 'contact', 'active' => 'contact', 'suffix' => 'Contact', 'description' => 'Talk to the OxyFit team about the product, a demo, onboarding or technical support. Email ' . oxyPublicContactEmail() . ' or call ' . oxyPublicContactPhone() . '.']);
?>
<main id="main">
  <section class="page-hero">
    <div class="container">
      <span class="eyebrow">Contact</span>
      <h1>Let's talk about your business</h1>
      <p>Questions about OxyFit, a demo, migrating your existing members or your account — send us a message and a real person will reply.</p>
    </div>
  </section>

  <section class="section" style="padding-top:16px">
    <div class="container contact-grid">
      <div>
<?php oxyPublicContactInfo(); ?>
        <div class="info-card" style="margin-top:16px">
          <h3 style="font-size:1rem">Looking for a quick answer?</h3>
          <p style="margin-top:6px;color:var(--muted);font-size:0.92rem">Read the <a class="text-link" href="<?= oxyE(OXY_DOCS_URL) ?>">documentation</a>, see <a class="text-link" href="pricing">pricing and the branch calculator</a>, or report a public issue on the <a class="text-link" href="bugs">Bug Tracker</a>.</p>
          <a href="<?= oxyE(OXY_DOCS_URL) ?>" class="btn btn-ghost btn-sm" style="margin-top:14px">Open documentation</a>
        </div>
      </div>
<?php oxyPublicContactForm('general', 'Send us a message', 'Every message reaches our team at ' . oxyPublicContactEmail() . '.'); ?>
    </div>
  </section>
</main>
<?php oxyPublicFooter(); ?>
