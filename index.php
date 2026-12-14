<?php
/**
 * RentGeniux — Main Entry Point
 * Assembles modular layout partials and page sections.
 */
require __DIR__ . '/includes/head.php';
require __DIR__ . '/includes/header.php';
?>

<main id="main-content">
  <?php
  require __DIR__ . '/includes/sections/hero.php';
  require __DIR__ . '/includes/sections/features.php';
  require __DIR__ . '/includes/sections/property-types.php';
  require __DIR__ . '/includes/sections/insights.php';
  require __DIR__ . '/includes/sections/dashboard.php';
  require __DIR__ . '/includes/sections/automation.php';
  require __DIR__ . '/includes/sections/accounting.php';
  require __DIR__ . '/includes/sections/workflows.php';
  ?>
</main>

<?php require __DIR__ . '/includes/footer.php'; ?>
