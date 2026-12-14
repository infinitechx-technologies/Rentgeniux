<?php
$basePath = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '')), '/');
$baseUrl = ($basePath === '' ? '' : $basePath) . '/';
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <base href="<?= htmlspecialchars($baseUrl) ?>">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="Manage properties, tenants, rent collections, and maintenance in one platform. RentGeniux is an AI-enabled property management software built for landlords & property managers.">
  <meta name="keywords" content="Property management software, rental management software, landlord software, tenant management, rent collection software, property accounting software, lease management tool, maintenance request system, AI property management, real estate management platform">

  <title>RentGeniux — AI-Powered Property Rental Software</title>

  <!-- Favicons -->
  <link rel="shortcut icon" href="images/favicon.ico?v=3" type="image/x-icon">
  <link rel="icon" href="images/favicon.ico?v=3" type="image/x-icon">
  <link rel="apple-touch-icon" sizes="152x152" href="images/apple-touch-icon-152x152.png?v=3">
  <link rel="apple-touch-icon" href="images/apple-touch-icon.png?v=3">

  <!-- Fonts: Space Grotesk (Display) + Plus Jakarta Sans (Body) -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet">

  <!-- Tabler Icons -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/dist/tabler-icons.min.css">

  <!-- International Telephone Input -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.19/css/intlTelInput.css">

  <!-- Structured App Styles -->
  <link rel="stylesheet" href="assets/css/tokens.css?v=3">
  <link rel="stylesheet" href="assets/css/base.css?v=3">
  <link rel="stylesheet" href="assets/css/components.css?v=3">
  <link rel="stylesheet" href="assets/css/motion.css?v=3">

  <!-- Structured Data (JSON-LD) -->
  <script type="application/ld+json">
  {
    "@context": "http://www.schema.org",
    "@type": "Organization",
    "name": "RentGeniux",
    "url": "https://rentgeniux.com/",
    "sameAs": [
      "https://www.linkedin.com/company/infinitechx-technologies-pvt-ltdofficial"
    ],
    "logo": "https://rentgeniux.com/images/logo1.png",
    "image": "https://rentgeniux.com/images/logo1.png",
    "description": "Manage properties, tenants, rent collections, and maintenance in one platform. RentGeniux is an AI-enabled property management software built for landlords & property managers.",
    "address": {
      "@type": "PostalAddress",
      "streetAddress": "3201 Dallas Parkway, Suite 200",
      "addressLocality": "Frisco",
      "addressRegion": "Texas",
      "postalCode": "75034",
      "addressCountry": "USA"
    }
  }
  </script>
</head>
<body>
  <!-- Scroll Progress Indicator -->
  <div class="scroll-progress" aria-hidden="true">
    <div class="scroll-progress__bar" id="scrollProgressBar"></div>
  </div>
