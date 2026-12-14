/**
 * RentGeniux — Application Controller
 * Virtual URL routing, mobile drawer, and lead enquiry form submission.
 */
(function () {
  'use strict';

  const SECTION_MAP = {
    '/features':   'features-6',
    '/solutions':  'features-2',
    '/insights':   'lnk-2',
    '/about':      'lnk-1',
    '/accounting': 'bg--03-acc',
    '/contact':    'hero-26',
  };

  /* ---------- Smooth Section Scrolling ---------- */
  function scrollToSection(path) {
    const targetId = SECTION_MAP[path];
    if (!targetId) return;
    const el = document.getElementById(targetId);
    if (!el) return;

    if (window.rgLenis) {
      window.rgLenis.scrollTo(el, { offset: -72, duration: 1.1 });
    } else {
      el.scrollIntoView({ behavior: 'smooth' });
    }
  }

  function initRouting() {
    const drawer = document.getElementById('mobileDrawer');
    const toggle = document.getElementById('menuToggle');

    document.querySelectorAll('.scroll-link').forEach((link) => {
      link.addEventListener('click', (e) => {
        const url = new URL(link.href, window.location.origin);
        if (!SECTION_MAP[url.pathname]) return;

        e.preventDefault();
        window.history.pushState({}, '', url.pathname);
        scrollToSection(url.pathname);

        if (drawer && drawer.classList.contains('is-open')) {
          drawer.classList.remove('is-open');
          drawer.setAttribute('aria-hidden', 'true');
          if (toggle) toggle.setAttribute('aria-expanded', 'false');
        }
      });
    });

    if (SECTION_MAP[window.location.pathname]) {
      setTimeout(() => scrollToSection(window.location.pathname), 120);
    }

    window.addEventListener('popstate', () => scrollToSection(window.location.pathname));
  }

  /* ---------- Mobile Drawer ---------- */
  function initMobileMenu() {
    const toggle = document.getElementById('menuToggle');
    const close = document.getElementById('menuClose');
    const drawer = document.getElementById('mobileDrawer');
    if (!toggle || !close || !drawer) return;

    const setOpen = (open) => {
      drawer.classList.toggle('is-open', open);
      drawer.setAttribute('aria-hidden', String(!open));
      toggle.setAttribute('aria-expanded', String(open));
      if (window.rgLenis) {
        open ? window.rgLenis.stop() : window.rgLenis.start();
      }
    };

    toggle.addEventListener('click', () => setOpen(true));
    close.addEventListener('click', () => setOpen(false));
    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape' && drawer.classList.contains('is-open')) setOpen(false);
    });
  }

  /* ---------- Lead Enquiry Form ---------- */
  function initEnquiryForm() {
    const form = document.getElementById('enquiryForm');
    const phoneInput = document.getElementById('phone');
    const alertBox = document.getElementById('formAlert');
    if (!form || !phoneInput) return;

    const showAlert = (type, message) => {
      if (!alertBox) return;
      alertBox.className = `rg-form__alert is-visible rg-form__alert--${type}`;
      alertBox.innerHTML = `<i class="ti ${type === 'success' ? 'ti-circle-check' : 'ti-alert-circle'}"></i><span>${message}</span>`;
    };

    let iti = null;
    if (typeof window.intlTelInput === 'function') {
      iti = window.intlTelInput(phoneInput, {
        initialCountry: 'us',
        separateDialCode: true,
        preferredCountries: ['us', 'in', 'gb', 'ae'],
        utilsScript: 'https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.19/js/utils.js',
      });
    }

    form.addEventListener('submit', async (e) => {
      e.preventDefault();

      const name = form.querySelector('#name').value.trim();
      const email = form.querySelector('#email').value.trim();
      const phone = iti ? iti.getNumber() : phoneInput.value.trim();
      const countryData = iti ? iti.getSelectedCountryData() : { name: '' };

      if (!name || !email || !phone) {
        showAlert('error', 'Please fill in all required fields before submitting.');
        return;
      }

      if (iti && !iti.isValidNumber()) {
        showAlert('error', 'Please enter a valid phone number with country code.');
        return;
      }

      const recaptchaToken = typeof window.grecaptcha !== 'undefined' ? window.grecaptcha.getResponse() : '';
      const submitBtn = form.querySelector('.submit-btn');
      const originalHtml = submitBtn.innerHTML;
      submitBtn.disabled = true;
      submitBtn.innerHTML = '<span>Sending...</span><i class="ti ti-loader-2"></i>';

      try {
        const body = new URLSearchParams({
          name,
          email,
          phone,
          country_name: countryData.name || '',
          'g-recaptcha-response': recaptchaToken,
        });

        const response = await fetch('mail.php', {
          method: 'POST',
          headers: { 'Content-Type': 'application/x-www-form-urlencoded;charset=UTF-8' },
          body: body.toString(),
        });

        const text = await response.text();
        if (response.ok) {
          showAlert('success', 'Your enquiry has been sent successfully! We will reach out shortly.');
          form.reset();
          if (iti) iti.setNumber('');
          if (typeof window.grecaptcha !== 'undefined') window.grecaptcha.reset();
        } else {
          showAlert('error', text || 'Verification failed. Please check reCAPTCHA and try again.');
        }
      } catch (err) {
        showAlert('error', 'Failed to send your enquiry. Please try again later.');
      } finally {
        submitBtn.disabled = false;
        submitBtn.innerHTML = originalHtml;
      }
    });
  }

  document.addEventListener('DOMContentLoaded', () => {
    initRouting();
    initMobileMenu();
    initEnquiryForm();
  });
})();
