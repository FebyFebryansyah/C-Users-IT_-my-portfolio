(function () {
  'use strict';

  const DELAYS = {
    center: 100,
    lines:  [200, 380, 560],
    sub:    800,
    stats:  1100,
    mq1:    1500,
    mq2:    1700,
    scroll: 1900,
  };

  function runReveal() {

    /* 1. hero-center wrapper */
    document.querySelector('.js-reveal-center')?.classList.add('revealed');

    /* 2. Lines clip-path */
    document.querySelectorAll('.hero-line').forEach((el, i) => {
      setTimeout(() => el.classList.add('revealed'), DELAYS.lines[i] ?? i * 180);
    });

    /* 3. Tagline + CTA */
    setTimeout(() => {
      document.querySelectorAll('.js-reveal-sub').forEach(el => el.classList.add('revealed'));
    }, DELAYS.sub);

    /* 4. Featured row + Stats */
    setTimeout(() => {
      document.querySelectorAll('.js-reveal-stats').forEach(el => el.classList.add('revealed'));
      startCounters();
    }, DELAYS.stats);

    /* 5. Marquees */
    setTimeout(() => document.querySelector('.js-reveal-mq1')?.classList.add('revealed'), DELAYS.mq1);
    setTimeout(() => document.querySelector('.js-reveal-mq2')?.classList.add('revealed'), DELAYS.mq2);

    /* 6. Scroll hint */
    setTimeout(() => document.querySelector('.js-reveal-scroll')?.classList.add('revealed'), DELAYS.scroll);
  }

  /* ── COUNTER ── */
  function easeOutCubic(t) { return 1 - Math.pow(1 - t, 3); }

  function animateCount(el, target, suffix, duration) {
    const start = performance.now();
    (function tick(now) {
      const p = Math.min((now - start) / duration, 1);
      el.textContent = Math.floor(easeOutCubic(p) * target) + (p >= 1 ? suffix : '');
      if (p < 1) requestAnimationFrame(tick);
    })(performance.now());
  }

  function startCounters() {
    document.querySelectorAll('.sc-num[data-count]').forEach(el => {
      animateCount(el, parseInt(el.dataset.count, 10), el.dataset.suffix ?? '+', 1800);
    });
  }

  /* ── TOPBAR SCROLL ── */
  const topbar = document.querySelector('.topbar');
  if (topbar) {
    window.addEventListener('scroll', () => {
      const scrolled = window.scrollY > 60;
      topbar.style.background     = scrolled ? 'rgba(6,6,6,0.85)' : 'transparent';
      topbar.style.backdropFilter = scrolled ? 'blur(16px)' : 'none';
      topbar.style.borderBottom   = scrolled ? '1px solid rgba(255,255,255,0.06)' : 'none';
      topbar.style.transition     = 'all 0.4s ease';
    }, { passive: true });
  }

  /* ── SMOOTH SCROLL ── */
  document.querySelectorAll('a[href^="#"]').forEach(a => {
    a.addEventListener('click', e => {
      const target = document.querySelector(a.getAttribute('href'));
      if (target) { e.preventDefault(); target.scrollIntoView({ behavior: 'smooth', block: 'start' }); }
    });
  });

  /* ── BOOT ── */
  requestAnimationFrame(() => requestAnimationFrame(() => setTimeout(runReveal, DELAYS.center)));

})();
