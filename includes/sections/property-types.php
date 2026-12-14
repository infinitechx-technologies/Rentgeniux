<?php
$propertyTypes = [
  ['icon' => 'ti-home-2',         'label' => 'Residential'],
  ['icon' => 'ti-building-skyscraper', 'label' => 'Commercial'],
  ['icon' => 'ti-building-community',  'label' => 'Affordable Housing'],
  ['icon' => 'ti-users-group',    'label' => 'HOA'],
];
?>
<section id="lnk-1" class="rg-section rg-section--subtle">
  <div class="rg-container">
    <div class="rg-split">
      <div class="rg-col-7" data-reveal="left">
        <div class="rg-media-card" data-parallax="-0.04">
          <img src="images/property-flow.png" alt="RentGeniux Property Management Flow" loading="lazy">
        </div>
      </div>

      <div class="rg-col-5">
        <span class="eyebrow" data-reveal>
          <i class="ti ti-building"></i>
          Built for Every Portfolio
        </span>
        <h2 class="display-md" data-spring-text>Property Management Made Simple</h2>
        <p class="lead-text" style="margin-top: 1rem;" data-reveal>
          Everything you need to manage rentals, tenants, and payments &mdash; without the hassle.
        </p>

        <h3 style="margin-top: 2rem; font-size: 1.15rem;" data-reveal>Property Types We Serve</h3>
        <div class="rg-type-list">
          <?php foreach ($propertyTypes as $i => $type): ?>
            <div class="rg-type-pill" data-reveal style="--reveal-delay: <?= $i * 75 ?>ms;">
              <i class="ti <?= htmlspecialchars($type['icon']) ?>"></i>
              <span><?= htmlspecialchars($type['label']) ?></span>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </div>
</section>
