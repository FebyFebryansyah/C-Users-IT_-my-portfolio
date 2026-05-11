/**
 * contact-form.js — AJAX Contact Form CI4
 */
(function () {
  'use strict';

  const form      = document.getElementById('contactForm');
  const submitBtn = document.getElementById('cfSubmit');
  const success   = document.getElementById('cfSuccess');
  const errorBox  = document.getElementById('cfErrorBox');
  const msgEl     = document.getElementById('cf_message');
  const counter   = document.getElementById('cfCount');

  if (!form) return;

  /* ── CHAR COUNTER ── */
  if (msgEl && counter) {
    msgEl.addEventListener('input', () => {
      const len = msgEl.value.length;
      counter.textContent = len + ' / 500';
      counter.className = 'cf-count' + (len > 450 ? ' over' : len > 350 ? ' warn' : '');
    });
  }

  /* ── VALIDATION ── */
  const RULES = {
    'cf_name':    { fieldId: 'cf-name',    fn: v => v.trim().length >= 2 },
    'cf_email':   { fieldId: 'cf-email',   fn: v => /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v.trim()) },
    'cf_subject': { fieldId: 'cf-subject', fn: v => v.trim().length >= 3 },
    'cf_message': { fieldId: 'cf-message', fn: v => v.trim().length >= 20 },
  };

  function validateField(inputId) {
    const rule  = RULES[inputId];
    if (!rule) return true;
    const input = document.getElementById(inputId);
    const field = document.getElementById(rule.fieldId);
    if (!input || !field) return true;
    const val = input.value;
    if (val === '') { field.className = 'cf-field'; return false; }
    const ok = rule.fn(val);
    field.className = 'cf-field ' + (ok ? 'valid' : 'error');
    return ok;
  }

  function validateAll() {
    return Object.keys(RULES).map(id => validateField(id)).every(Boolean);
  }

  /* Bind blur listeners */
  Object.keys(RULES).forEach(id => {
    const el = document.getElementById(id);
    if (el) el.addEventListener('blur', () => validateField(id));
  });

  /* ── SUBMIT ── */
  form.addEventListener('submit', async e => {
    e.preventDefault();
    if (!validateAll()) return;

    submitBtn.classList.add('loading');
    if (errorBox) { errorBox.style.display = 'none'; }

    const data = new FormData(form);

    /* Ambil base URL dari meta tag atau gunakan path relatif */
    const baseUrl = document.querySelector('meta[name="base-url"]')
      ? document.querySelector('meta[name="base-url"]').getAttribute('content')
      : window.location.origin;

    const contactUrl = baseUrl.replace(/\/+$/, '') + '/contact/send';

    try {
      const res  = await fetch(contactUrl, {
        method:  'POST',
        headers: { 'X-Requested-With': 'XMLHttpRequest' },
        body:    data,
      });
      const json = await res.json();

      submitBtn.classList.remove('loading');

      if (json.success) {
        form.style.display = 'none';
        success.style.display = 'flex';
      } else {
        const msg = json.message || 'Terjadi kesalahan. Coba lagi.';
        if (errorBox) {
          errorBox.textContent = '> Error: ' + msg;
          errorBox.style.display = 'block';
        }
        if (json.errors) {
          Object.entries(json.errors).forEach(([field, errMsg]) => {
            const fieldEl = document.getElementById('cf-' + field);
            if (fieldEl) {
              fieldEl.className = 'cf-field error';
              const errEl = fieldEl.querySelector('.cf-err');
              if (errEl) errEl.textContent = errMsg;
            }
          });
        }
      }
    } catch (err) {
      submitBtn.classList.remove('loading');
      if (errorBox) {
        errorBox.textContent = '> Koneksi gagal. Periksa internet kamu.';
        errorBox.style.display = 'block';
      }
    }
  });

})();