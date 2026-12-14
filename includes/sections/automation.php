<?php
$automationItems = [
  [
    'icon'  => 'ti-robot',
    'title' => 'Built-in Automation',
    'desc'  => 'Save time with automation that handles repetitive property tasks for you. From rent collection to reminders, everything runs seamlessly in the background.'
  ],
  [
    'icon'  => 'ti-git-branch',
    'title' => 'Automatic Workflows',
    'desc'  => 'Streamline daily operations with smart workflows designed for landlords and managers. Set it once, and let RentGeniux handle the rest.'
  ],
  [
    'icon'  => 'ti-chart-pie',
    'title' => 'Real-Time Analytics',
    'desc'  => 'Stay ahead with instant insights into payments, occupancy, and performance. Make faster, smarter decisions with live data at your fingertips.'
  ],
];
?>
<!-- Why RentGeniux CTA Banner -->
<section class="rg-section" style="padding-top: 0;">
  <div class="rg-container">
    <div class="rg-cta-banner" data-reveal="scale">
      <div class="rg-split">
        <div class="rg-col-7">
          <span class="eyebrow eyebrow--dark">
            <i class="ti ti-award"></i>
            Why Choose Us
          </span>
          <h2 class="display-md" data-spring-text>Why RentGeniux?</h2>
          <p class="lead-text" style="color: var(--text-on-dark-muted); margin-top: 1rem;">
            We care about your properties and your peace of mind. Everything we do is designed to simplify your workflow, improve tenant relationships, and maximize your rental income.
          </p>
          <div style="margin-top: 1.75rem;">
            <a href="/contact" class="rg-btn rg-btn--primary scroll-link" data-magnetic>
              <span>Unlock My Dashboard</span>
              <i class="ti ti-arrow-right"></i>
            </a>
          </div>
        </div>

        <div class="rg-col-5">
          <img src="images/shortbanner.png" alt="RentGeniux Platform Overview" style="margin-inline: auto;" loading="lazy">
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Automation & Workflows Detail -->
<section class="rg-section rg-section--subtle">
  <div class="rg-container">
    <div class="rg-split">
      <div class="rg-col-6" data-reveal="left">
        <div class="rg-media-card">
          <img src="images/img-05.png" alt="RentGeniux Built-in Automation" loading="lazy">
        </div>
      </div>

      <div class="rg-col-6">
        <div style="display: flex; flex-direction: column; gap: 0.75rem;">
          <?php foreach ($automationItems as $i => $item): ?>
            <div class="rg-feature-item" data-reveal style="--reveal-delay: <?= $i * 100 ?>ms;">
              <div class="rg-feature-item__icon">
                <i class="ti <?= htmlspecialchars($item['icon']) ?>"></i>
              </div>
              <div>
                <h3><?= htmlspecialchars($item['title']) ?></h3>
                <p><?= htmlspecialchars($item['desc']) ?></p>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </div>
</section>
