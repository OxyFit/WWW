<?php
require __DIR__ . '/_layout.php';
oxyPublicHeader(['file' => 'branding', 'active' => 'branding', 'suffix' => 'Brand kit', 'description' => 'Download the official OxyFit brand kit: logos, icons, app icon, favicons, brand photography, backgrounds, finance templates, presentation template and document templates.']);
$assetsBase = 'assets/brandkit';
$logoItems = [
    ['name' => 'Logo — light', 'file' => 'logos/oxyfit-logo-light.svg', 'png' => 'logos/oxyfit-logo-light.png', 'preview' => 'logos/oxyfit-logo-light.png', 'bg' => 'light'],
    ['name' => 'Logo — dark', 'file' => 'logos/oxyfit-logo-dark.svg', 'png' => 'logos/oxyfit-logo-dark.png', 'preview' => 'logos/oxyfit-logo-dark.png', 'bg' => 'dark'],
    ['name' => 'Icon mark', 'file' => 'icons/oxyfit-icon.svg', 'png' => '', 'preview' => 'assets/img/oxyfit-icon.png', 'bg' => 'light'],
    ['name' => 'App icon', 'file' => 'icons/oxyfit-app-icon.png', 'png' => '', 'preview' => 'icons/oxyfit-app-icon.png', 'bg' => 'light'],
    ['name' => 'Favicon', 'file' => 'icons/oxyfit-favicon.ico', 'png' => '', 'preview' => 'assets/img/favicon.png', 'bg' => 'light'],
];
$backgrounds = [
    ['OxyFit Gym Wall', 'backgrounds/oxyfit-gym-wall.jpg'],
    ['OxyFit Strength Story', 'backgrounds/oxyfit-strength-story.jpg'],
    ['OxyFit Strength', 'backgrounds/oxyfit-strength.jpg'],
    ['OxyFit Studio', 'backgrounds/oxyfit-studio.jpg'],
];
$templates = [
    ['Finance template — Invoice', 'Excel workbook', 'finance/oxyfit-invoice.xlsx', 'table_chart'],
    ['Finance template — Payslip', 'Excel workbook', 'finance/oxyfit-payslip.xlsx', 'receipt_long'],
    ['PowerPoint template', 'Presentation', 'presentations/oxyfit-powerpoint-template.pptx', 'slideshow'],
    ['Word template — Fitness proposal', 'Word document', 'documents/oxyfit-fitness-proposal.docx', 'description'],
    ['Word template — Letterhead', 'Word document', 'documents/oxyfit-letterhead.docx', 'history_edu'],
];
?>
<main id="main">
  <section class="page-hero brand-hero">
    <div class="container">
      <span class="eyebrow"><span class="material-symbols-outlined">palette</span> Brand kit</span>
      <h1>Official OxyFit brand assets</h1>
      <p>Logos, icons, brand photography, backgrounds and business templates for partners, media and teams working with OxyFit. Keep the brand red <strong>#DA092D</strong>, ink <strong>#0F172B</strong>, Plus Jakarta Sans typography and a maximum 10px UI corner radius.</p>
      <div class="hero-actions">
        <a class="btn btn-primary" href="<?= oxyE($assetsBase) ?>/references/oxyfit-logo-preview.png" download><span class="material-symbols-outlined">download</span> Logo preview</a>
        <a class="btn btn-ghost" href="<?= oxyE(OXY_DOCS_URL) ?>/branding"><span class="material-symbols-outlined">menu_book</span> Branding guide</a>
      </div>
    </div>
  </section>

  <section class="section" style="padding-top:24px">
    <div class="container">
      <div class="section-head">
        <span class="eyebrow">Logos &amp; icons</span>
        <h2>Marks for light and dark surfaces</h2>
        <p>Use the full logo where space allows and the red-C icon for compact app and favicon placements.</p>
      </div>
      <div class="brand-asset-grid">
<?php foreach ($logoItems as $item): ?>
        <article class="brand-asset-card">
          <div class="brand-asset-preview brand-asset-<?= oxyE($item['bg']) ?>"><img src="<?= oxyE($assetsBase . '/' . $item['preview']) ?>" alt="<?= oxyE($item['name']) ?>" loading="lazy"></div>
          <h3><?= oxyE($item['name']) ?></h3>
          <div class="brand-downloads">
            <a class="text-link" href="<?= oxyE($assetsBase . '/' . $item['file']) ?>" download><span class="material-symbols-outlined">download</span> <?= oxyE(strtoupper(pathinfo($item['file'], PATHINFO_EXTENSION))) ?></a>
<?php if ($item['png'] !== ''): ?>
            <a class="text-link" href="<?= oxyE($assetsBase . '/' . $item['png']) ?>" download><span class="material-symbols-outlined">download</span> PNG</a>
<?php endif; ?>
          </div>
        </article>
<?php endforeach; ?>
      </div>
      <figure class="brand-reference-card">
        <img src="<?= oxyE($assetsBase) ?>/references/oxyfit-logo-preview.png" alt="OxyFit logo usage preview on light and dark backgrounds" loading="lazy">
        <figcaption><strong>Logo usage reference</strong><span>Approved light and dark logo presentation. <a href="<?= oxyE($assetsBase) ?>/references/oxyfit-logo-preview.png" download>Download reference PNG</a>.</span></figcaption>
      </figure>
    </div>
  </section>

  <section class="section section-alt">
    <div class="container">
      <div class="section-head">
        <span class="eyebrow">Colour, type &amp; imagery</span>
        <h2>Brand foundations</h2>
      </div>
      <div class="brand-token-grid">
        <article class="brand-token-card"><span class="brand-swatch brand-swatch-red"></span><h3>Brand red</h3><p><code>#DA092D</code> — primary actions, highlights and icon accents.</p></article>
        <article class="brand-token-card"><span class="brand-swatch brand-swatch-ink"></span><h3>Ink</h3><p><code>#0F172B</code> — headings, body copy and dark surfaces.</p></article>
        <article class="brand-token-card"><span class="brand-swatch brand-swatch-light"></span><h3>Surface</h3><p><code>#F8FAFC</code> — light page and card surfaces.</p></article>
        <article class="brand-token-card"><span class="brand-token-ico"><span class="material-symbols-outlined">text_fields</span></span><h3>Typography</h3><p><strong>Plus Jakarta Sans</strong> with Material Symbols icons and a maximum 10px UI radius.</p></article>
      </div>
      <div class="brand-photo-grid">
        <article class="brand-asset-card">
          <div class="brand-asset-preview brand-asset-photo"><img src="assets/img/bg.png" alt="OxyFit brand background artwork" loading="lazy"></div>
          <h3>Brand background artwork</h3>
          <a class="text-link" href="<?= oxyE($assetsBase) ?>/photography/bg.png" download><span class="material-symbols-outlined">download</span> Download PNG</a>
        </article>
        <article class="brand-asset-card">
          <div class="brand-asset-preview brand-asset-photo"><img src="assets/img/user.jpg" alt="OxyFit default member avatar" loading="lazy"></div>
          <h3>Default avatar</h3>
          <a class="text-link" href="<?= oxyE($assetsBase) ?>/photography/user.jpg" download><span class="material-symbols-outlined">download</span> Download JPG</a>
        </article>
      </div>
    </div>
  </section>

  <section class="section">
    <div class="container">
      <div class="section-head">
        <span class="eyebrow">Backgrounds</span>
        <h2>Official photography backgrounds</h2>
        <p>Four approved backgrounds for login screens, campaigns and presentation covers.</p>
      </div>
      <div class="brand-bg-grid">
<?php foreach ($backgrounds as $bg): ?>
        <figure class="brand-bg-card">
          <img src="<?= oxyE($assetsBase . '/' . $bg[1]) ?>" alt="<?= oxyE($bg[0]) ?> background" loading="lazy">
          <figcaption><strong><?= oxyE($bg[0]) ?></strong><a class="text-link" href="<?= oxyE($assetsBase . '/' . $bg[1]) ?>" download><span class="material-symbols-outlined">download</span> JPG</a></figcaption>
        </figure>
<?php endforeach; ?>
      </div>
    </div>
  </section>

  <section class="section section-alt">
    <div class="container">
      <div class="section-head">
        <span class="eyebrow">Templates</span>
        <h2>Finance, presentation and document templates</h2>
        <p>Editable OxyFit-branded templates for invoices, payslips, proposals, letterhead and presentations.</p>
      </div>
      <div class="brand-download-grid">
<?php foreach ($templates as $tpl): ?>
        <article class="brand-download-card">
          <span class="card-ico"><span class="material-symbols-outlined"><?= oxyE($tpl[3]) ?></span></span>
          <div>
            <h3><?= oxyE($tpl[0]) ?></h3>
            <p><?= oxyE($tpl[1]) ?></p>
          </div>
          <a class="btn btn-ghost btn-sm" href="<?= oxyE($assetsBase . '/' . $tpl[2]) ?>" download><span class="material-symbols-outlined">download</span> Download</a>
        </article>
<?php endforeach; ?>
      </div>
    </div>
  </section>
</main>
<?php oxyPublicFooter(); ?>
