/**
 * skills.js — Animated skill bars + radial charts
 * Trigger saat section masuk viewport (IntersectionObserver)
 * Tambahkan ke main.js atau load sebagai file terpisah
 */
(function () {
  'use strict';

  const CIRC = 2 * Math.PI * 40; // r=40 → ±251.3

  let triggered = false;

  /* ── ANIMATE BARS ── */
  function animateBars() {
    document.querySelectorAll('.bar-fill[data-pct]').forEach((bar, i) => {
      const pct    = parseInt(bar.dataset.pct, 10);
      const pctEl  = bar.closest('.skill-row').querySelector('.skill-pct');
      const delay  = i * 90;

      setTimeout(() => {
        bar.style.width = pct + '%';
        bar.classList.add('animated');

        /* counter */
        const dur = 1400;
        const start = performance.now();
        (function tick(now) {
          const p  = Math.min((now - start) / dur, 1);
          const ep = 1 - Math.pow(1 - p, 3);
          pctEl.textContent = Math.round(ep * pct) + '%';
          if (p < 1) requestAnimationFrame(tick);
        })(performance.now());
      }, delay);
    });
  }

  /* ── ANIMATE RADIALS ── */
  function animateRadials() {
    document.querySelectorAll('.radial-bar[data-pct]').forEach((arc, i) => {
      const pct    = parseInt(arc.dataset.pct, 10);
      const card   = arc.closest('.radial-card');
      const label  = card ? card.querySelector('.radial-label') : null;
      const delay  = i * 130;
      const target = CIRC - (CIRC * pct / 100);

      setTimeout(() => {
        arc.style.strokeDashoffset = target;

        if (label) {
          const dur = 1600;
          const start = performance.now();
          (function tick(now) {
            const p  = Math.min((now - start) / dur, 1);
            const ep = 1 - Math.pow(1 - p, 3);
            label.textContent = Math.round(ep * pct) + '%';
            if (p < 1) requestAnimationFrame(tick);
          })(performance.now());
        }
      }, delay);
    });
  }

  /* ── INTERSECTION OBSERVER ── */
  const section = document.getElementById('skills');
  if (!section) return;

  const obs = new IntersectionObserver(
    entries => entries.forEach(e => {
      if (e.isIntersecting && !triggered) {
        triggered = true;
        animateBars();
        animateRadials();
        obs.disconnect();
      }
    }),
    { threshold: 0.15 }
  );

  obs.observe(section);
})();
