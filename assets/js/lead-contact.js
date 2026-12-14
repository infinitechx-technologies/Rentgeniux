/**
 * RentGeniux — Standalone Lead Contact Form
 * Connected to lead-contact-api.php (send_otp, verify_otp, submit_lead).
 */
(function () {
  'use strict';

  const API_URL = 'lead-contact-api.php';
  const form = document.getElementById('leadContactForm');
  if (!form) return;

  const nameInput = document.getElementById('leadName');
  const phoneInput = document.getElementById('leadPhone');
  const phoneGroup = document.getElementById('phoneGroup');
  const emailInput = document.getElementById('leadEmail');
  const messageInput = document.getElementById('leadMessage');
  const charCount = document.getElementById('messageCharCount');

  const sendOtpBtn = document.getElementById('sendOtpBtn');
  const otpPanel = document.getElementById('otpPanel');
  const otpDigits = Array.from(document.querySelectorAll('.lead-otp-digit'));
  const verifyOtpBtn = document.getElementById('verifyOtpBtn');
  const resendOtpBtn = document.getElementById('resendOtpBtn');
  const otpTimerEl = document.getElementById('otpTimer');
  const verifiedBadge = document.getElementById('emailVerifiedBadge');
  const formAlert = document.getElementById('leadFormAlert');
  const submitBtn = form.querySelector('.lead-submit');

  let emailVerified = false;
  let resendTimer = null;

  /* ---------- Helpers ---------- */
  async function postApi(payload) {
    const response = await fetch(API_URL, {
      method: 'POST',
      headers: { 'Content-Type': 'application/x-www-form-urlencoded;charset=UTF-8' },
      credentials: 'same-origin',
      body: new URLSearchParams(payload).toString(),
    });
    const data = await response.json().catch(() => ({ ok: false, message: 'Unexpected server response.' }));
    return { ok: response.ok && data.ok, message: data.message || '' };
  }

  function showAlert(type, message, focusAlert = false) {
    formAlert.className = `rg-form__alert is-visible rg-form__alert--${type}`;
    formAlert.innerHTML = `<i class="ti ${type === 'success' ? 'ti-circle-check' : 'ti-alert-circle'}"></i><span>${message}</span>`;

    if (focusAlert) {
      formAlert.setAttribute('tabindex', '-1');
      if (window.rgLenis) {
        window.rgLenis.scrollTo(formAlert, { offset: -36, duration: 0.9 });
      } else {
        formAlert.scrollIntoView({ behavior: 'smooth', block: 'center' });
      }
      setTimeout(() => {
        formAlert.focus({ preventScroll: true });
      }, 250);
    }
  }

  function hideAlert() {
    formAlert.className = 'rg-form__alert';
    formAlert.innerHTML = '';
  }

  function setFieldError(errorId, message) {
    const el = document.getElementById(errorId);
    if (!el) return;
    el.textContent = message || '';
    el.classList.toggle('is-visible', Boolean(message));
  }

  const OTP_COOLDOWN_SECONDS = 90; // 1:30

  function formatCountdown(totalSeconds) {
    const mins = Math.floor(totalSeconds / 60);
    const secs = String(totalSeconds % 60).padStart(2, '0');
    return `${mins}:${secs}`;
  }

  function resetOtpState() {
    clearInterval(resendTimer);
    emailVerified = false;
    otpDigits.forEach((d) => { d.value = ''; });
    otpPanel.classList.remove('is-open');
    verifiedBadge.classList.remove('is-visible');
    emailInput.classList.remove('is-valid', 'is-error');
    sendOtpBtn.disabled = false;
    sendOtpBtn.innerHTML = '<i class="ti ti-shield-check"></i><span>Send OTP</span>';
    resendOtpBtn.disabled = true;
    otpTimerEl.textContent = `Resend in ${formatCountdown(OTP_COOLDOWN_SECONDS)}`;
  }

  function resetEntireForm() {
    form.reset();
    resetOtpState();
    nameInput.classList.remove('is-error');
    phoneGroup.classList.remove('is-error');
    setFieldError('nameError', '');
    setFieldError('phoneError', '');
    setFieldError('emailError', '');
    setFieldError('messageError', '');
    charCount.textContent = '0 / 1000';
  }

  /* ---------- 1. US Phone Formatting & Validation ---------- */
  function formatUSPhone(raw) {
    let digits = raw.replace(/\D/g, '');
    if (digits.length === 11 && digits.startsWith('1')) {
      digits = digits.slice(1);
    }
    digits = digits.slice(0, 10);

    if (digits.length > 6) {
      return `(${digits.slice(0, 3)}) ${digits.slice(3, 6)}-${digits.slice(6)}`;
    }
    if (digits.length > 3) {
      return `(${digits.slice(0, 3)}) ${digits.slice(3)}`;
    }
    if (digits.length > 0) {
      return `(${digits}`;
    }
    return '';
  }

  function isValidUSPhone(value) {
    const digits = value.replace(/\D/g, '');
    return /^[2-9]\d{2}[2-9]\d{6}$/.test(digits);
  }

  phoneInput.addEventListener('input', (e) => {
    e.target.value = formatUSPhone(e.target.value);
    phoneGroup.classList.remove('is-error');
    setFieldError('phoneError', '');
  });

  /* ---------- 2. Email OTP Flow ---------- */
  function isValidEmail(val) {
    return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(val);
  }

  function startResendCountdown(seconds = OTP_COOLDOWN_SECONDS) {
    clearInterval(resendTimer);
    let remaining = seconds;
    resendOtpBtn.disabled = true;
    otpTimerEl.textContent = `Resend in ${formatCountdown(remaining)}`;

    resendTimer = setInterval(() => {
      remaining -= 1;
      if (remaining <= 0) {
        clearInterval(resendTimer);
        resendOtpBtn.disabled = false;
        otpTimerEl.textContent = 'Resend OTP';
      } else {
        otpTimerEl.textContent = `Resend in ${formatCountdown(remaining)}`;
      }
    }, 1000);
  }

  async function triggerSendOtp(isResend = false) {
    const email = emailInput.value.trim();
    if (!isValidEmail(email)) {
      emailInput.classList.add('is-error');
      setFieldError('emailError', 'Please enter a valid email address before requesting an OTP.');
      return;
    }

    hideAlert();
    emailInput.classList.remove('is-error');
    setFieldError('emailError', '');
    sendOtpBtn.disabled = true;

    if (isResend) {
      resendOtpBtn.disabled = true;
      otpTimerEl.innerHTML = '<i class="ti ti-loader-2 rg-spin"></i> Resending...';
    } else {
      sendOtpBtn.innerHTML = '<i class="ti ti-loader-2 rg-spin"></i><span>Sending...</span>';
    }

    try {
      const res = await postApi({ action: 'send_otp', email });
      if (res.ok) {
        otpPanel.classList.add('is-open');
        otpDigits.forEach((d) => { d.value = ''; });
        sendOtpBtn.innerHTML = '<i class="ti ti-mail-forward"></i><span>OTP Sent</span>';
        startResendCountdown(OTP_COOLDOWN_SECONDS);
        otpDigits[0].focus();
      } else {
        setFieldError('emailError', res.message || 'Failed to send OTP. Please try again.');
        if (isResend) {
          resendOtpBtn.disabled = false;
          otpTimerEl.textContent = 'Resend OTP';
        } else {
          sendOtpBtn.disabled = false;
          sendOtpBtn.innerHTML = '<i class="ti ti-shield-check"></i><span>Send OTP</span>';
        }
      }
    } catch (err) {
      setFieldError('emailError', 'Network error while sending OTP. Please try again.');
      if (isResend) {
        resendOtpBtn.disabled = false;
        otpTimerEl.textContent = 'Resend OTP';
      } else {
        sendOtpBtn.disabled = false;
        sendOtpBtn.innerHTML = '<i class="ti ti-shield-check"></i><span>Send OTP</span>';
      }
    }
  }

  sendOtpBtn.addEventListener('click', () => triggerSendOtp(false));
  resendOtpBtn.addEventListener('click', () => triggerSendOtp(true));

  emailInput.addEventListener('input', () => {
    if (emailVerified || otpPanel.classList.contains('is-open')) {
      resetOtpState();
    }
    emailInput.classList.remove('is-error');
    setFieldError('emailError', '');
  });

  // 6-digit OTP box auto-advance, backspace, and paste
  otpDigits.forEach((input, idx) => {
    input.addEventListener('input', (e) => {
      const val = e.target.value.replace(/\D/g, '').slice(0, 1);
      e.target.value = val;
      if (val && idx < otpDigits.length - 1) {
        otpDigits[idx + 1].focus();
      }
    });

    input.addEventListener('keydown', (e) => {
      if (e.key === 'Backspace' && !input.value && idx > 0) {
        otpDigits[idx - 1].focus();
      }
    });

    input.addEventListener('paste', (e) => {
      const pasted = (e.clipboardData || window.clipboardData).getData('text').replace(/\D/g, '').slice(0, 6);
      if (!pasted) return;
      e.preventDefault();
      pasted.split('').forEach((char, i) => {
        if (otpDigits[i]) otpDigits[i].value = char;
      });
      const focusIdx = Math.min(pasted.length, otpDigits.length - 1);
      otpDigits[focusIdx].focus();
    });
  });

  verifyOtpBtn.addEventListener('click', async () => {
    const email = emailInput.value.trim();
    const otp = otpDigits.map((d) => d.value).join('');
    if (otp.length < 6) {
      setFieldError('emailError', 'Please enter the complete 6-digit verification code.');
      return;
    }

    setFieldError('emailError', '');
    verifyOtpBtn.disabled = true;
    const origHtml = verifyOtpBtn.innerHTML;
    verifyOtpBtn.innerHTML = '<span>Verifying...</span>';

    try {
      const res = await postApi({ action: 'verify_otp', email, otp });
      if (res.ok) {
        emailVerified = true;
        clearInterval(resendTimer);
        otpPanel.classList.remove('is-open');
        verifiedBadge.classList.add('is-visible');
        emailInput.classList.add('is-valid');
        sendOtpBtn.disabled = true;
        sendOtpBtn.innerHTML = '<i class="ti ti-check"></i><span>Verified</span>';
      } else {
        setFieldError('emailError', res.message || 'Invalid verification code.');
      }
    } catch (err) {
      setFieldError('emailError', 'Network error while verifying code. Please try again.');
    } finally {
      verifyOtpBtn.disabled = false;
      verifyOtpBtn.innerHTML = origHtml;
    }
  });

  /* ---------- 3. Message Character Counter ---------- */
  messageInput.addEventListener('input', () => {
    charCount.textContent = `${messageInput.value.length} / 1000`;
    setFieldError('messageError', '');
  });

  /* ---------- 4. Form Submit ---------- */
  form.addEventListener('submit', async (e) => {
    e.preventDefault();
    hideAlert();

    let valid = true;

    if (!nameInput.value.trim()) {
      nameInput.classList.add('is-error');
      setFieldError('nameError', 'Please enter your full name.');
      valid = false;
    } else {
      nameInput.classList.remove('is-error');
      setFieldError('nameError', '');
    }

    if (!isValidUSPhone(phoneInput.value)) {
      phoneGroup.classList.add('is-error');
      setFieldError('phoneError', 'Please enter a valid 10-digit US phone number.');
      valid = false;
    }

    if (!isValidEmail(emailInput.value.trim())) {
      emailInput.classList.add('is-error');
      setFieldError('emailError', 'Please enter a valid email address.');
      valid = false;
    } else if (!emailVerified) {
      setFieldError('emailError', 'Please verify your email address with OTP before submitting.');
      valid = false;
    }

    if (!messageInput.value.trim()) {
      setFieldError('messageError', 'Please enter your message.');
      valid = false;
    }

    if (!valid) return;

    const origBtnHtml = submitBtn.innerHTML;
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<span>Submitting...</span><i class="ti ti-loader-2"></i>';

    try {
      const res = await postApi({
        action: 'submit_lead',
        name: nameInput.value.trim(),
        phone: phoneInput.value.trim(),
        email: emailInput.value.trim(),
        message: messageInput.value.trim(),
      });

      if (res.ok) {
        resetEntireForm();
        showAlert('success', res.message || 'Thank you! Your enquiry has been submitted successfully.', true);
      } else {
        showAlert('error', res.message || 'Unable to submit enquiry. Please try again.', true);
      }
    } catch (err) {
      showAlert('error', 'Network error while submitting your enquiry. Please try again.', true);
    } finally {
      submitBtn.disabled = false;
      submitBtn.innerHTML = origBtnHtml;
    }
  });
})();
