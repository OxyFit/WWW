<?php
require __DIR__ . '/_layout.php';
oxyPublicHeader(['file' => 'index', 'active' => '', 'description' => 'OxyFit is membership management software for gyms, studios and sports academies: members, attendance, fees, payments, CRM, documentation and live demo.']);
$pricingBase = (float)(oxyPublicData('pricing')['baseMonthly'] ?? 1799);
$features = oxyPublicData('features')['categories'] ?? [];
$solutions = oxyPublicData('solutions')['solutions'] ?? [];
$featureCount = array_sum(array_map(fn($c) => count($c['items'] ?? []), $features));
$highlight = array_slice($features, 0, 6);
?>
<main id="main">
  <section class="hero">
    <div class="container hero-grid">
      <div>
        <span class="eyebrow"><span class="material-symbols-outlined">bolt</span> Membership management software</span>
        <h1>Run your <span class="rotator" data-rotator='["gym","studio","academy","sports club"]'><span class="rotator-word">gym</span></span><br>without the paperwork.</h1>
        <p class="hero-lede">OxyFit brings members, attendance, fees, payments, enquiries and WhatsApp into one simple system — for one branch or many.</p>
        <div class="hero-actions">
          <a href="pricing" class="btn btn-primary btn-lg"><span class="material-symbols-outlined">sell</span> See pricing</a>
          <a href="<?= oxyE(OXY_DEMO_URL) ?>" target="_blank" rel="noopener" class="btn btn-ghost btn-lg btn-demo"><span class="material-symbols-outlined">open_in_new</span> Open live demo</a>
        </div>
        <ul class="hero-points" role="list">
          <li><span class="material-symbols-outlined">check_circle</span> Every module included</li>
          <li><span class="material-symbols-outlined">check_circle</span> Guided onboarding and migration help</li>
          <li><span class="material-symbols-outlined">check_circle</span> Works on any phone or computer</li>
        </ul>
      </div>
      <div class="hero-visual">
        <div class="browser">
          <div class="browser-bar"><i></i><i></i><i></i></div>
          <a class="hero-shot" href="assets/img/screenshots/tenant-admin-dashboard.jpg" data-lightbox data-lightbox-title="Administration dashboard overview" data-lightbox-caption="Organisation-wide view of members, staff, income, expenses, dues and attendance." aria-label="Open administration dashboard overview screenshot in full-screen viewer">
            <img src="assets/img/screenshots/tenant-admin-dashboard.jpg" alt="OxyFit administration overview with membership, staffing, revenue and attendance cards" width="1440" height="1024" fetchpriority="high">
          </a>
        </div>
        <div class="float-card float-a"><span class="material-symbols-outlined">verified</span><div><strong>Payment approved</strong><small>Receipt sent on WhatsApp</small></div></div>
        <div class="float-card float-b"><span class="material-symbols-outlined">qr_code_scanner</span><div><strong>Checked in</strong><small>QR scan at the front desk</small></div></div>
      </div>
    </div>
  </section>

  <section class="biz-strip" aria-label="Businesses OxyFit is built for">
    <div class="container">
      <p>Built for every kind of membership business</p>
      <div class="biz-list">
<?php foreach ($solutions as $s): ?>
        <a class="biz-item" href="services#<?= oxyE($s['id']) ?>"><span class="material-symbols-outlined"><?= oxyE($s['icon']) ?></span><?= oxyE($s['title']) ?></a>
<?php endforeach; ?>
      </div>
    </div>
  </section>

  <section class="section">
    <div class="container">
      <div class="section-head center reveal">
        <span class="eyebrow">Everything in one place</span>
        <h2>The tools you use every day, working together</h2>
        <p>Stop switching between registers, spreadsheets and chat apps. Every module shares the same member record.</p>
      </div>
      <div class="card-grid">
<?php foreach ($highlight as $c): ?>
        <article class="card reveal">
          <div class="card-ico"><span class="material-symbols-outlined"><?= oxyE($c['icon']) ?></span></div>
          <h3><?= oxyE($c['title']) ?></h3>
          <p><?= oxyE($c['summary']) ?></p>
        </article>
<?php endforeach; ?>
      </div>
      <p style="text-align:center;margin-top:32px"><a href="features" class="btn btn-ghost">Explore all <?= (int)$featureCount ?> features</a></p>
    </div>
  </section>

  <section class="section section-alt">
    <div class="container">
      <div class="section-head center reveal">
        <span class="eyebrow">Get started</span>
        <h2>Live in days, not months</h2>
      </div>
      <div class="steps">
        <div class="step reveal"><h3>Tell us about your business</h3><p>Pick your business type. OxyFit sets the right wording, levels and defaults for you.</p></div>
        <div class="step reveal"><h3>Add branches and staff</h3><p>Add branches and invite staff with the right role for each person.</p></div>
        <div class="step reveal"><h3>Bring members in</h3><p>Import your existing members from CSV or share the online application form.</p></div>
      </div>
    </div>
  </section>

  <section class="section">
    <div class="container">
      <div class="stats">
        <div class="stat reveal"><strong><?= count($features) ?></strong><span>connected modules</span></div>
        <div class="stat reveal"><strong>6</strong><span>ready-made roles</span></div>
        <div class="stat reveal"><strong><?= count($solutions) ?></strong><span>business types</span></div>
        <div class="stat reveal"><strong><?= oxyE(oxyMoney($pricingBase)) ?></strong><span>starting per month</span></div>
      </div>
    </div>
  </section>

  <section class="section section-alt" id="screenshots">
    <div class="container">
      <div class="section-head center reveal">
        <span class="eyebrow"><span class="material-symbols-outlined">photo_library</span> Product screenshots</span>
        <h2>See the workspace your team will use every day</h2>
        <p>Every screen below is captured from the OxyFit application running with a controlled demo dataset — no mockups or stock dashboards.</p>
      </div>
      <div class="shot-grid shot-grid-3">
        <figure class="shot-card reveal">
          <a class="shot-frame" href="assets/img/screenshots/tenant-admin-dashboard.jpg" data-lightbox data-lightbox-title="Administration dashboard" data-lightbox-caption="Members, staff, revenue, expenses, dues and attendance at a glance." aria-label="Open Administration dashboard screenshot in full-screen viewer">
            <img src="assets/img/screenshots/tenant-admin-dashboard.jpg" alt="OxyFit tenant administration dashboard with member, staff, income, expense, dues and attendance cards" width="1440" height="1024" loading="lazy" decoding="async">
          </a>
          <figcaption><strong>Administration dashboard</strong><span>Members, staff, revenue, expenses, dues and attendance at a glance.</span></figcaption>
        </figure>
        <figure class="shot-card reveal">
          <a class="shot-frame" href="assets/img/screenshots/crm-enquiries.jpg" data-lightbox data-lightbox-title="Enquiries &amp; CRM" data-lightbox-caption="Track leads from first contact to enrolment with stage counts and follow-ups." aria-label="Open Enquiries &amp; CRM screenshot in full-screen viewer">
            <img src="assets/img/screenshots/crm-enquiries.jpg" alt="OxyFit enquiries and CRM pipeline with lead stages, follow-up dates and owners" width="1440" height="1024" loading="lazy" decoding="async">
          </a>
          <figcaption><strong>Enquiries &amp; CRM</strong><span>Track leads from first contact to enrolment with stage counts and follow-ups.</span></figcaption>
        </figure>
        <figure class="shot-card reveal">
          <a class="shot-frame" href="assets/img/screenshots/attendance.jpg" data-lightbox data-lightbox-title="Attendance" data-lightbox-caption="Daily check-ins by branch with present, excused and absent states." aria-label="Open Attendance screenshot in full-screen viewer">
            <img src="assets/img/screenshots/attendance.jpg" alt="OxyFit daily attendance screen showing member check-ins, branch filters and present, excused and absent counts" width="1440" height="1024" loading="lazy" decoding="async">
          </a>
          <figcaption><strong>Attendance</strong><span>Daily check-ins by branch with present, excused and absent states.</span></figcaption>
        </figure>
        <figure class="shot-card reveal">
          <a class="shot-frame" href="assets/img/screenshots/payments-financials.jpg" data-lightbox data-lightbox-title="Payments &amp; finance" data-lightbox-caption="Collections, expenses, dues and receipts in one ledger." aria-label="Open Payments &amp; finance screenshot in full-screen viewer">
            <img src="assets/img/screenshots/payments-financials.jpg" alt="OxyFit finance dashboard with collected payments, expenses, outstanding dues and six-month trend chart" width="1440" height="1024" loading="lazy" decoding="async">
          </a>
          <figcaption><strong>Payments &amp; finance</strong><span>Collections, expenses, dues and receipts in one ledger.</span></figcaption>
        </figure>
        <figure class="shot-card reveal">
          <a class="shot-frame" href="assets/img/screenshots/personal-training.jpg" data-lightbox data-lightbox-title="Personal training" data-lightbox-caption="Assign members to trainers, manage plans, sessions and workload." aria-label="Open Personal training screenshot in full-screen viewer">
            <img src="assets/img/screenshots/personal-training.jpg" alt="OxyFit personal training assignments showing members, trainers, training types, dates and status" width="1440" height="1024" loading="lazy" decoding="async">
          </a>
          <figcaption><strong>Personal training</strong><span>Assign members to trainers, manage plans, sessions and workload.</span></figcaption>
        </figure>
        <figure class="shot-card reveal">
          <a class="shot-frame" href="assets/img/screenshots/bmi-analytics.jpg" data-lightbox data-lightbox-title="Monthly BMI analytics" data-lightbox-caption="Server-calculated BMI history, trend charts and screening categories." aria-label="Open Monthly BMI analytics screenshot in full-screen viewer">
            <img src="assets/img/screenshots/bmi-analytics.jpg" alt="OxyFit monthly BMI analytics with measurement entry, summary cards, trend charts and history table" width="1440" height="1024" loading="lazy" decoding="async">
          </a>
          <figcaption><strong>Monthly BMI analytics</strong><span>Server-calculated BMI history, trend charts and screening categories.</span></figcaption>
        </figure>
      </div>
    </div>
  </section>

  <section class="section">
    <div class="container" style="display:grid;gap:28px;grid-template-columns:repeat(auto-fit,minmax(300px,1fr));align-items:center">
      <div class="reveal">
        <span class="eyebrow">Built for trust</span>
        <h2 style="font-size:clamp(1.8rem,3vw,2.4rem);margin-top:10px">Your members. Your data. Your control.</h2>
        <p style="margin-top:14px;color:var(--muted)">Every organisation runs in its own isolated workspace with role-based access, audited actions and secure payments verified before they are recorded.</p>
        <a href="about" class="btn btn-primary" style="margin-top:22px">About OxyFit</a>
      </div>
      <ul class="ticks reveal" role="list" style="font-size:1rem">
        <li><span class="material-symbols-outlined">check_circle</span>Separate workspace for every gym, studio or academy</li>
        <li><span class="material-symbols-outlined">check_circle</span>Role-based access for owners, managers, front desk and trainers</li>
        <li><span class="material-symbols-outlined">check_circle</span>Payment confirmations only after verification</li>
        <li><span class="material-symbols-outlined">check_circle</span>Export your member records whenever you need them</li>
        <li><span class="material-symbols-outlined">check_circle</span>Built-in audit trail for sensitive changes</li>
      </ul>
    </div>
  </section>

  <section class="section section-alt">
    <div class="container">
      <div class="section-head center reveal">
        <span class="eyebrow">Help and transparency</span>
        <h2>Support that stays close</h2>
        <p>See transparent pricing, read the documentation or report a public issue on our Bug Tracker.</p>
      </div>
      <div class="card-grid">
        <article class="card reveal"><div class="card-ico"><span class="material-symbols-outlined">sell</span></div><h3>Pricing &amp; branch calculator</h3><p>Clear monthly, 3-month, 6-month and yearly plans with a calculator for multiple branches.</p><a class="text-link" href="pricing">View pricing <span class="material-symbols-outlined">arrow_forward</span></a></article>
        <article class="card reveal"><div class="card-ico"><span class="material-symbols-outlined">bug_report</span></div><h3>Bug Tracker</h3><p>Report a problem with the public website or product and receive a reference to follow up.</p><a class="text-link" href="bugs">Report an issue <span class="material-symbols-outlined">arrow_forward</span></a></article>
        <article class="card reveal"><div class="card-ico"><span class="material-symbols-outlined">support_agent</span></div><h3>Talk to our team</h3><p>Questions about onboarding, migration or subscriptions? We reply within one business day.</p><a class="text-link" href="https://www.oxyfit.org/contact">Contact us <span class="material-symbols-outlined">arrow_forward</span></a></article>
      </div>
    </div>
  </section>

<?php oxyPublicInstagramGallery(); ?>

<?php oxyPublicCta(); ?>
</main>
<?php oxyPublicFooter(); ?>
