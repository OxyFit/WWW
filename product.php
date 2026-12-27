<?php
require __DIR__ . '/_layout.php';
oxyPublicHeader(['file' => 'product', 'active' => 'product', 'suffix' => 'Product overview', 'description' => 'OxyFit product overview: one connected workspace for members, attendance, fees, payments, CRM, communication, staff, branches and reporting.']);
$features = oxyPublicData('features')['categories'] ?? [];
$solutions = oxyPublicData('solutions')['solutions'] ?? [];
$total = array_sum(array_map(fn($c) => count($c['items'] ?? []), $features));
$shotGroups = [
    [
        'id' => 'daily-operations',
        'eyebrow' => 'Daily operations',
        'title' => 'Run the front desk, floor and back office',
        'intro' => 'A connected view of members, staff, attendance, payments, enquiries and support — scoped to the branches each person is allowed to see.',
        'shots' => [
            ['operations-dashboard', 'Operations dashboard', 'Branch-level overview of members, revenue, dues and today’s attendance.'],
            ['members-directory', 'Member directory', 'Search and manage member profiles, branches, plans and status.'],
            ['staff-trainers', 'Staff & trainers', 'Staff accounts, roles, branch assignments and designations.'],
            ['attendance', 'Member attendance', 'Daily check-ins with present, excused and absent states.'],
            ['payments-financials', 'Payments & finance', 'Collections, expenses, dues, receipts and six-month trends.'],
            ['crm-enquiries', 'Enquiries & CRM', 'Lead pipeline, follow-ups and ownership from enquiry to admission.'],
            ['helpdesk-support', 'Helpdesk & support', 'Ticket queues with status, priority, assignment and history.'],
            ['reports-exports', 'Reports & exports', 'Role-aware CSV, Excel and PDF exports with an audit trail.'],
        ],
    ],
    [
        'id' => 'training-wellness',
        'eyebrow' => 'Training & wellness',
        'title' => 'Personal training and monthly BMI progress',
        'intro' => 'Trainers get their own workspace and members see their plans, sessions and measurements — with isolated branch data and a full audit history.',
        'shots' => [
            ['personal-training', 'Personal training assignments', 'Assign members to trainers with individual or group programmes and dates.'],
            ['trainer-workspace', 'Trainer workspace', 'Member goals, assessments, workout plans, diet plans, sessions and history.'],
            ['personal-training-availability', 'Trainer availability', 'Weekly availability slots, client capacity and live workload counts.'],
            ['bmi-analytics', 'Monthly BMI analytics', 'Server-calculated BMI, trend charts, filters and screening categories.'],
            ['member-training', 'Member training portal', 'Members view their trainer, goals, plans, sessions and feedback.'],
            ['member-bmi', 'Member BMI & progress', 'Members record measurements and review their private monthly history.'],
        ],
    ],
    [
        'id' => 'platform-config',
        'eyebrow' => 'Platform & configuration',
        'title' => 'Controls for owners and administrators',
        'intro' => 'Role-based permissions, dynamic forms, security policy and platform pricing are configured from the app and enforced on the server.',
        'shots' => [
            ['platform-admin-dashboard', 'Platform operator dashboard', 'Platform-wide health, institutions, revenue, expenses, attendance and support.'],
            ['rbac-permissions', 'Roles & permissions', 'Granular role grants with inherited limits and clear permission groups.'],
            ['form-builder', 'Dynamic form builder', 'Drag-and-drop fields, conditional logic, preview, publishing and submissions.'],
            ['public-dynamic-form', 'Published public form', 'Mobile-friendly public forms with unique URLs, security checks and deduplication.'],
            ['platform-pricing', 'Subscription pricing', 'Configure plans, billing frequency, branch add-ons, taxes and checkout availability.'],
            ['platform-security', 'Security policy', 'Password rules, lockouts, MFA and step-up confirmation controls.'],
        ],
    ],
];
$mobileShots = [
    ['mobile-admin-dashboard', 'Mobile administration', 'Responsive navigation and overview cards on a phone viewport.'],
    ['mobile-bmi', 'Mobile BMI analytics', 'Measurement entry and filters adapt cleanly to smaller screens.'],
];
?>
<main id="main">
  <section class="page-hero">
    <div class="container">
      <span class="eyebrow">Product overview</span>
      <h1>One workspace for every part of your membership business</h1>
      <p>OxyFit connects front desk, coaching, finance and communication around a single member record. Everyone sees the right data for their role, and every branch stays in sync.</p>
      <p style="margin-top:22px;display:flex;gap:10px;flex-wrap:wrap">
        <a href="demo" class="btn btn-primary">Book a free demo</a>
        <a href="features" class="btn btn-ghost">View all features</a>
      </p>
    </div>
  </section>

  <section class="section" style="padding-top:16px">
    <div class="container">
      <div class="section-head center reveal">
        <span class="eyebrow">How it fits together</span>
        <h2>From first enquiry to renewal</h2>
      </div>
      <div class="steps">
        <div class="step reveal"><h3>Capture and admit</h3><p>Track enquiries in the CRM and convert them into admissions. Share an online admission form or import existing members.</p></div>
        <div class="step reveal"><h3>Run the day</h3><p>Mark attendance with QR check-in, manage classes and schedules, and keep staff and branches organised.</p></div>
        <div class="step reveal"><h3>Get paid accurately</h3><p>Verify UPI and bank transfers, reconcile payments, issue receipts or tax invoices and track dues with reminders.</p></div>
        <div class="step reveal"><h3>Keep everyone informed</h3><p>Send email and WhatsApp updates through configurable templates, automations and notifications.</p></div>
      </div>
    </div>
  </section>

  <section class="section section-alt">
    <div class="container">
      <div class="section-head center reveal">
        <span class="eyebrow">Modules</span>
        <h2><?= (int)$total ?> features across <?= count($features) ?> connected modules</h2>
        <p>Each business type gets the right vocabulary and defaults from day one — from Fitness Level for gyms to Belt for martial arts academies.</p>
      </div>
      <div class="card-grid">
<?php foreach ($features as $c): ?>
        <article class="card reveal">
          <div class="card-ico"><span class="material-symbols-outlined"><?= oxyE($c['icon']) ?></span></div>
          <h3><?= oxyE($c['title']) ?></h3>
          <p><?= oxyE($c['summary']) ?></p>
          <a class="text-link" href="features#<?= oxyE($c['id']) ?>">See details <span class="material-symbols-outlined">arrow_forward</span></a>
        </article>
<?php endforeach; ?>
      </div>
    </div>
  </section>

  <section class="section" id="screenshots" style="padding-top:24px">
    <div class="container">
      <div class="section-head center reveal">
        <span class="eyebrow"><span class="material-symbols-outlined">photo_library</span> Product screenshots</span>
        <h2>Inside OxyFit, captured from the live app</h2>
        <p>These screens use a controlled demo workspace with sample branches, staff and members. Click any screenshot to open it at full size.</p>
      </div>
<?php foreach ($shotGroups as $group): ?>
      <div class="shot-group reveal" id="shots-<?= oxyE($group['id']) ?>">
        <div class="shot-group-head">
          <span class="eyebrow"><?= oxyE($group['eyebrow']) ?></span>
          <h3><?= oxyE($group['title']) ?></h3>
          <p><?= oxyE($group['intro']) ?></p>
        </div>
        <div class="shot-grid shot-grid-2">
<?php foreach ($group['shots'] as [$slug, $label, $caption]): ?>
          <figure class="shot-card">
            <a class="shot-frame" href="assets/img/screenshots/<?= oxyE($slug) ?>.jpg" data-lightbox data-lightbox-title="<?= oxyE($label) ?>" data-lightbox-caption="<?= oxyE($caption) ?>" aria-label="Open <?= oxyE($label) ?> screenshot in full-screen viewer">
              <img src="assets/img/screenshots/<?= oxyE($slug) ?>.jpg" alt="<?= oxyE($label . ' — ' . $caption) ?>" width="1440" height="1024" loading="lazy" decoding="async">
            </a>
            <figcaption><strong><?= oxyE($label) ?></strong><span><?= oxyE($caption) ?></span></figcaption>
          </figure>
<?php endforeach; ?>
        </div>
      </div>
<?php endforeach; ?>
      <div class="shot-group reveal" id="shots-mobile">
        <div class="shot-group-head">
          <span class="eyebrow">Mobile</span>
          <h3>Responsive on phones and tablets</h3>
          <p>The same workspace, member portal and forms work in modern mobile browsers without installing an app.</p>
        </div>
        <div class="shot-mobile-grid">
<?php foreach ($mobileShots as [$slug, $label, $caption]): ?>
          <figure class="shot-card shot-card-mobile">
            <a class="shot-frame" href="assets/img/screenshots/<?= oxyE($slug) ?>.jpg" data-lightbox data-lightbox-title="<?= oxyE($label) ?>" data-lightbox-caption="<?= oxyE($caption) ?>" aria-label="Open <?= oxyE($label) ?> screenshot in full-screen viewer">
              <img src="assets/img/screenshots/<?= oxyE($slug) ?>.jpg" alt="<?= oxyE($label . ' — ' . $caption) ?>" width="780" height="1688" loading="lazy" decoding="async">
            </a>
            <figcaption><strong><?= oxyE($label) ?></strong><span><?= oxyE($caption) ?></span></figcaption>
          </figure>
<?php endforeach; ?>
        </div>
      </div>
    </div>
  </section>

  <section class="section section-alt">
    <div class="container" style="display:grid;gap:28px;grid-template-columns:repeat(auto-fit,minmax(280px,1fr))">
      <article class="card reveal">
        <div class="card-ico"><span class="material-symbols-outlined">groups</span></div>
        <h3>Buy-in from day one</h3>
        <p>Front desk, managers, trainers and owners each get a role with only the permissions they need. Screens stay simple and consistent everywhere.</p>
      </article>
      <article class="card reveal">
        <div class="card-ico"><span class="material-symbols-outlined">shield_lock</span></div>
        <h3>Isolated and audited</h3>
        <p>Each organisation is separated at the server, sessions are validated against the configured tenant host and sensitive actions are recorded in the audit log.</p>
      </article>
      <article class="card reveal">
        <div class="card-ico"><span class="material-symbols-outlined">devices</span></div>
        <h3>Works everywhere</h3>
        <p>Use OxyFit on desktop, tablet, laptop or phone. Member portals and admission forms work in any modern browser without installing anything.</p>
      </article>
    </div>
  </section>

  <section class="section">
    <div class="container">
      <div class="section-head center reveal">
        <span class="eyebrow">Business types</span>
        <h2>Shaped around how you already work</h2>
      </div>
      <div class="biz-list" style="display:flex;flex-wrap:wrap;gap:10px;justify-content:center">
<?php foreach ($solutions as $s): ?>
        <a class="btn btn-ghost btn-sm" href="solutions#<?= oxyE($s['id']) ?>"><span class="material-symbols-outlined"><?= oxyE($s['icon']) ?></span> <?= oxyE($s['title']) ?></a>
<?php endforeach; ?>
      </div>
      <p style="text-align:center;margin-top:32px">Need a closer look? <a class="text-link" href="demo">Book a demo</a> and we will tailor the walkthrough to your business.</p>
    </div>
  </section>

<?php oxyPublicCta(); ?>
</main>
<?php oxyPublicFooter(); ?>
