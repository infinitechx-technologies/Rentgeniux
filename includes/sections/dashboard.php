<?php
$solutions = [
  [
    'icon'  => 'ti-sparkles',
    'title' => 'Friendly Interface',
    'desc'  => 'An intuitive design that makes managing properties simple for everyone.'
  ],
  [
    'icon'  => 'ti-users',
    'title' => 'Multiple Accounts',
    'desc'  => 'Easily manage multiple properties and users from a single platform.'
  ],
  [
    'icon'  => 'ti-shield-lock',
    'title' => 'Data Protection',
    'desc'  => 'Your information is secured with advanced encryption and privacy safeguards.'
  ],
];
?>
<!-- Intuitive Dashboard Dark Band -->
<section class="rg-section rg-section--dark">
  <div class="rg-container">
    <div class="rg-split">
      <div class="rg-col-7" data-reveal="left">
        <img src="images/img-14.png" alt="RentGeniux Intuitive Dashboard" style="border-radius: var(--radius-lg);" loading="lazy">
      </div>

      <div class="rg-col-5">
        <span class="eyebrow eyebrow--dark" data-reveal>
          <i class="ti ti-dashboard"></i>
          Intuitive Dashboard
        </span>
        <h2 class="display-md" data-spring-text>A single tool for all your needs</h2>

        <ul class="rg-checklist">
          <li data-reveal style="--reveal-delay: 80ms;">
            <span class="rg-checklist__icon"><i class="ti ti-check"></i></span>
            <span>Track rent, monitor tenants, and review insights &mdash; all from a single, streamlined view.</span>
          </li>
          <li data-reveal style="--reveal-delay: 160ms;">
            <span class="rg-checklist__icon"><i class="ti ti-check"></i></span>
            <span>Save time and effort with an intuitive dashboard that puts property management at your fingertips.</span>
          </li>
        </ul>
      </div>
    </div>
  </div>
</section>

<!-- Complete Solutions Grid -->
<section id="features-2" class="rg-section">
  <div class="rg-container">
    <div class="section-header section-header--center">
      <span class="eyebrow" data-reveal>
        <i class="ti ti-stack-2"></i>
        Complete Platform
      </span>
      <h2 class="display-lg" data-spring-text>The Complete Solutions</h2>
      <p class="lead-text" data-reveal>
        Simplify your workflow with everything you need in one place.
      </p>
    </div>

    <div class="rg-grid rg-grid--3">
      <?php foreach ($solutions as $index => $item): ?>
        <article class="rg-card" data-spotlight data-reveal style="--reveal-delay: <?= $index * 100 ?>ms;">
          <div class="rg-card__icon">
            <i class="ti <?= htmlspecialchars($item['icon']) ?>"></i>
          </div>
          <h3 class="rg-card__title"><?= htmlspecialchars($item['title']) ?></h3>
          <p class="rg-card__desc"><?= htmlspecialchars($item['desc']) ?></p>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>
