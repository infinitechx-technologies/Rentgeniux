<?php
$navItems = [
  ['href' => '/features',   'label' => 'Features'],
  ['href' => '/solutions',  'label' => 'Solutions'],
  ['href' => '/insights',   'label' => 'Insights'],
  ['href' => '/about',      'label' => 'About'],
  ['href' => '/accounting', 'label' => 'Accounting'],
];
?>
<header class="rg-header" id="rgHeader">
  <div class="rg-container rg-header__inner">
    <a href="/contact" class="rg-logo scroll-link" aria-label="RentGeniux Home">
      <img src="images/logo_light.png" alt="RentGeniux" class="rg-logo__light">
      <img src="images/logo_dark.png" alt="RentGeniux" class="rg-logo__dark">
    </a>

    <nav class="rg-nav" aria-label="Primary Navigation">
      <?php foreach ($navItems as $item): ?>
        <a href="<?= htmlspecialchars($item['href']) ?>" class="rg-nav__link scroll-link">
          <?= htmlspecialchars($item['label']) ?>
        </a>
      <?php endforeach; ?>
    </nav>

    <div class="rg-header__actions">
      <a href="/contact" class="rg-btn rg-btn--primary rg-header__cta scroll-link" data-magnetic>
        <span>Contact Us</span>
        <i class="ti ti-arrow-up-right"></i>
      </a>
      <button type="button" class="rg-menu-toggle" id="menuToggle" aria-label="Open menu" aria-expanded="false">
        <i class="ti ti-menu-2"></i>
      </button>
    </div>
  </div>
</header>

<!-- Mobile Drawer -->
<div class="rg-mobile-drawer" id="mobileDrawer" aria-hidden="true">
  <button type="button" class="rg-mobile-drawer__close" id="menuClose" aria-label="Close menu">
    <i class="ti ti-x"></i>
  </button>
  <nav class="rg-mobile-drawer__links" aria-label="Mobile Navigation">
    <?php foreach ($navItems as $item): ?>
      <a href="<?= htmlspecialchars($item['href']) ?>" class="rg-mobile-drawer__link scroll-link">
        <?= htmlspecialchars($item['label']) ?>
      </a>
    <?php endforeach; ?>
  </nav>
  <a href="/contact" class="rg-btn rg-btn--primary scroll-link">
    <span>Contact Us</span>
    <i class="ti ti-arrow-up-right"></i>
  </a>
</div>
