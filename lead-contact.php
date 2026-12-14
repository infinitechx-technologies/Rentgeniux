<?php
/**
 * RentGeniux — Direct-Link Lead Contact Page
 * Standalone page (not linked from main navigation).
 */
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
  <meta name="robots" content="noindex, nofollow">
  <title>Contact RentGeniux — Direct Lead Enquiry</title>

  <link rel="shortcut icon" href="images/favicon.ico?v=3" type="image/x-icon">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/dist/tabler-icons.min.css">

  <link rel="stylesheet" href="assets/css/tokens.css?v=4">
  <link rel="stylesheet" href="assets/css/base.css?v=4">
  <link rel="stylesheet" href="assets/css/components.css?v=4">
  <link rel="stylesheet" href="assets/css/motion.css?v=4">
  <link rel="stylesheet" href="assets/css/lead-contact.css?v=4">
</head>
<body class="lead-page">
  <div class="rg-hero__grid-bg" aria-hidden="true"></div>

  <!-- Minimal Top Bar (No Navigation Menu) -->
  <header class="lead-topbar">
    <div class="rg-container lead-topbar__inner">
      <div class="lead-topbar__logo">
        <img src="images/logo_light.png" alt="RentGeniux">
      </div>
    </div>
  </header>

  <main class="lead-main">
    <div class="rg-container">
      <div class="lead-layout">
        <!-- Left Context Column -->
        <div>
          <span class="eyebrow eyebrow--dark" data-reveal>
            <i class="ti ti-sparkles"></i>
            Direct Lead Request
          </span>

          <h1 class="display-lg" data-spring-text data-spring-immediate>
            Let&rsquo;s Simplify Your <span class="text-gradient">Property Operations</span>
          </h1>

          <p class="lead-text" style="color: var(--text-on-dark-muted); margin-top: 1.1rem;" data-reveal style="--reveal-delay: 120ms;">
            Share your details below and our team will connect with you to walk through RentGeniux tailored to your portfolio.
          </p>

          <ul class="lead-info__list">
            <li class="lead-info__item" data-reveal style="--reveal-delay: 160ms;">
              <span class="lead-info__icon"><i class="ti ti-building"></i></span>
              <div>
                <strong>Manage Properties</strong>
                Track and manage all your properties effortlessly.
              </div>
            </li>
            <li class="lead-info__item" data-reveal style="--reveal-delay: 210ms;">
              <span class="lead-info__icon"><i class="ti ti-messages"></i></span>
              <div>
                <strong>Engage Tenants</strong>
                Communicate and serve tenants better.
              </div>
            </li>
            <li class="lead-info__item" data-reveal style="--reveal-delay: 260ms;">
              <span class="lead-info__icon"><i class="ti ti-tool"></i></span>
              <div>
                <strong>Handle Maintenance</strong>
                Resolve requests faster and smarter.
              </div>
            </li>
            <li class="lead-info__item" data-reveal style="--reveal-delay: 310ms;">
              <span class="lead-info__icon"><i class="ti ti-trending-up"></i></span>
              <div>
                <strong>Grow Your Business</strong>
                Get insights and scale with confidence.
              </div>
            </li>
          </ul>
        </div>

        <!-- Right Lead Form Card -->
        <div class="lead-card" data-reveal="right" style="--reveal-delay: 140ms;">
          <div class="lead-card__header">
            <h2>Send Us Your Enquiry</h2>
            <p>All fields are required. US phone numbers and email OTP verification are enforced.</p>
          </div>

          <div id="leadFormAlert" class="rg-form__alert" role="alert"></div>

          <form id="leadContactForm" class="lead-form" novalidate>
            <!-- Name + US Phone side-by-side on desktop -->
            <div class="lead-row-2">
              <div class="lead-field">
                <label for="leadName" class="lead-label">
                  <span>Full Name *</span>
                </label>
                <div class="lead-input-wrap">
                  <i class="ti ti-user lead-input-icon"></i>
                  <input type="text" id="leadName" name="name" class="lead-input" placeholder="Your full name" autocomplete="name" required>
                </div>
                <span id="nameError" class="lead-field__error"></span>
              </div>

              <div class="lead-field">
                <label for="leadPhone" class="lead-label">
                  <span>Phone (US Only) *</span>
                </label>
                <div class="lead-phone-group" id="phoneGroup">
                  <span class="lead-phone-prefix" aria-label="United States country code">
                    <span>+1</span>
                  </span>
                  <input type="tel" id="leadPhone" name="phone" class="lead-phone-input" placeholder="(555) 234-5678" inputmode="numeric" maxlength="14" autocomplete="tel-national" required>
                </div>
                <span id="phoneError" class="lead-field__error"></span>
              </div>
            </div>

            <!-- Email + OTP Verification -->
            <div class="lead-field">
              <label for="leadEmail" class="lead-label">
                <span>Email Address *</span>
                <span class="lead-label__hint">OTP verification required</span>
              </label>
              <div class="lead-email-row">
                <div class="lead-input-wrap">
                  <i class="ti ti-mail lead-input-icon"></i>
                  <input type="email" id="leadEmail" name="email" class="lead-input" placeholder="you@company.com" autocomplete="email" required>
                </div>
                <button type="button" id="sendOtpBtn" class="lead-otp-trigger">
                  <i class="ti ti-shield-check"></i>
                  <span>Send OTP</span>
                </button>
              </div>

              <!-- 6-Digit OTP Verification Drawer -->
              <div id="otpPanel" class="lead-otp-panel" aria-live="polite">
                <div class="lead-otp-panel__top">
                  <span>Enter the 6-digit code sent to your email</span>
                  <i class="ti ti-key" style="color: var(--rg-primary);"></i>
                </div>
                <div class="lead-otp-boxes">
                  <input type="text" class="lead-otp-digit" inputmode="numeric" maxlength="1" aria-label="OTP digit 1">
                  <input type="text" class="lead-otp-digit" inputmode="numeric" maxlength="1" aria-label="OTP digit 2">
                  <input type="text" class="lead-otp-digit" inputmode="numeric" maxlength="1" aria-label="OTP digit 3">
                  <input type="text" class="lead-otp-digit" inputmode="numeric" maxlength="1" aria-label="OTP digit 4">
                  <input type="text" class="lead-otp-digit" inputmode="numeric" maxlength="1" aria-label="OTP digit 5">
                  <input type="text" class="lead-otp-digit" inputmode="numeric" maxlength="1" aria-label="OTP digit 6">
                </div>
                <div class="lead-otp-actions">
                  <button type="button" id="resendOtpBtn" class="lead-otp-resend" disabled>
                    <span id="otpTimer">Resend in 1:30</span>
                  </button>
                  <button type="button" id="verifyOtpBtn" class="rg-btn rg-btn--primary" style="padding: 0.55rem 1.15rem; font-size: 0.86rem;">
                    <span>Verify Code</span>
                    <i class="ti ti-check"></i>
                  </button>
                </div>
              </div>

              <div id="emailVerifiedBadge" class="lead-verified-badge">
                <i class="ti ti-circle-check-filled"></i>
                <span>Email verified successfully</span>
              </div>
              <span id="emailError" class="lead-field__error"></span>
            </div>

            <!-- Message -->
            <div class="lead-field">
              <label for="leadMessage" class="lead-label">
                <span>Message *</span>
                <span id="messageCharCount" class="lead-label__hint">0 / 1000</span>
              </label>
              <textarea id="leadMessage" name="message" class="lead-textarea" maxlength="1000" placeholder="Tell us about your properties, unit count, or questions..." required></textarea>
              <span id="messageError" class="lead-field__error"></span>
            </div>

            <button type="submit" class="rg-btn rg-btn--primary lead-submit" data-magnetic>
              <span>Submit Enquiry</span>
              <i class="ti ti-send"></i>
            </button>
          </form>
        </div>
      </div>
    </div>
  </main>

  <footer class="lead-footer">
    &copy; <?= date('Y') ?> RentGeniux. All Rights Reserved.
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/lenis@1.1.18/dist/lenis.min.js"></script>
  <script src="assets/js/spring-text.js?v=4"></script>
  <script src="assets/js/motion.js?v=4"></script>
  <script src="assets/js/lead-contact.js?v=4"></script>
</body>
</html>
