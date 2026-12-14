<?php
$coreFeatures = [
  [
    'icon'  => 'ti-credit-card-pay',
    'title' => 'Automated Rent Collection',
    'desc'  => 'Schedule recurring payments, send smart reminders, and reconcile deposits automatically.'
  ],
  [
    'icon'  => 'ti-user-shield',
    'title' => 'Smart Tenant Screening',
    'desc'  => 'Verify applicants faster with structured screening workflows and digital leasing.'
  ],
  [
    'icon'  => 'ti-chart-dots-3',
    'title' => 'Real-Time Analytics',
    'desc'  => 'Monitor occupancy rates, cash flow, and portfolio performance from live widgets.'
  ],
  [
    'icon'  => 'ti-device-mobile-check',
    'title' => 'Manage Anywhere',
    'desc'  => 'Access properties, documents, and maintenance updates securely from any device.'
  ],
];
?>
<section id="features-6" class="rg-section">
  <div class="rg-container">
    <div class="section-header section-header--center">
      <span class="eyebrow" data-reveal>
        <i class="ti ti-layout-grid"></i>
        Core Capabilities
      </span>
      <h2 class="display-lg" data-spring-text>Everything You Need in One Place</h2>
      <p class="lead-text" data-reveal>
        Easily organize your properties, tenants, and files while keeping every workflow connected.
      </p>
    </div>

    <div class="rg-grid rg-grid--4">
      <?php foreach ($coreFeatures as $index => $feature): ?>
        <article class="rg-card" data-spotlight data-reveal style="--reveal-delay: <?= $index * 90 ?>ms;">
          <div class="rg-card__icon">
            <i class="ti <?= htmlspecialchars($feature['icon']) ?>"></i>
          </div>
          <h3 class="rg-card__title"><?= htmlspecialchars($feature['title']) ?></h3>
          <p class="rg-card__desc"><?= htmlspecialchars($feature['desc']) ?></p>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>
