/* ══════════════════════════════════════════
   YF.DEV Portfolio — JavaScript
   ══════════════════════════════════════════ */

(function () {
  'use strict';

  /* ─── CUSTOM CURSOR ─── */
  const cursor   = document.getElementById('cursor');
  const follower = document.getElementById('cursor-follower');
  let mouseX = 0, mouseY = 0, followerX = 0, followerY = 0;

  document.addEventListener('mousemove', e => {
    mouseX = e.clientX;
    mouseY = e.clientY;
    if (cursor) {
      cursor.style.left = mouseX + 'px';
      cursor.style.top  = mouseY + 'px';
    }
  });

  function animateFollower() {
    followerX += (mouseX - followerX) * 0.12;
    followerY += (mouseY - followerY) * 0.12;
    if (follower) {
      follower.style.left = followerX + 'px';
      follower.style.top  = followerY + 'px';
    }
    requestAnimationFrame(animateFollower);
  }
  animateFollower();

  /* ─── NAVBAR SCROLL ─── */
  const navbar = document.getElementById('navbar');
  window.addEventListener('scroll', () => {
    if (navbar) navbar.classList.toggle('scrolled', window.scrollY > 40);
  }, { passive: true });

  /* ─── MOBILE NAV TOGGLE ─── */
  const toggle   = document.getElementById('navToggle');
  const navLinks = document.getElementById('navLinks');
  if (toggle && navLinks) {
    toggle.addEventListener('click', () => {
      const open = navLinks.classList.toggle('open');
      navLinks.style.cssText = open
        ? 'display:flex;flex-direction:column;position:fixed;top:72px;left:0;right:0;background:rgba(10,10,10,0.98);backdrop-filter:blur(20px);padding:24px;gap:4px;border-bottom:1px solid rgba(255,255,255,0.07);z-index:99;'
        : '';
    });
    navLinks.querySelectorAll('a').forEach(a =>
      a.addEventListener('click', () => {
        navLinks.classList.remove('open');
        navLinks.style.cssText = '';
      })
    );
  }

  /* ─── ACTIVE NAV LINK ─── */
  const sections = document.querySelectorAll('section[id]');
  function setActiveNav() {
    const y = window.scrollY + 120;
    sections.forEach(sec => {
      const link = document.querySelector(`.nav-link[href="#${sec.id}"]`);
      if (!link) return;
      const inView = y >= sec.offsetTop && y < sec.offsetTop + sec.offsetHeight;
      link.classList.toggle('active', inView);
      if (inView) link.style.color = 'var(--accent)';
      else link.style.color = '';
    });
  }
  window.addEventListener('scroll', setActiveNav, { passive: true });

  /* ─── COUNTER ANIMATION ─── */
  function animateCounters() {
    document.querySelectorAll('.stat-num[data-count]').forEach(el => {
      const target = parseInt(el.dataset.count, 10);
      const duration = 1800;
      const start = performance.now();
      function tick(now) {
        const p = Math.min((now - start) / duration, 1);
        const eased = 1 - Math.pow(1 - p, 3);
        el.textContent = Math.floor(eased * target);
        if (p < 1) requestAnimationFrame(tick);
        else el.textContent = target;
      }
      requestAnimationFrame(tick);
    });
  }

  /* ─── SCROLL REVEAL ─── */
  const revealObs = new IntersectionObserver(
    entries => entries.forEach(e => {
      if (e.isIntersecting) {
        e.target.classList.add('visible');
        revealObs.unobserve(e.target);
      }
    }),
    { threshold: 0.12 }
  );
  document.querySelectorAll('.service-card, .work-card, .timeline-item, .contact-card').forEach(el => {
    el.classList.add('reveal');
    revealObs.observe(el);
  });

  /* ─── COUNTER TRIGGER ─── */
  const heroObs = new IntersectionObserver(
    entries => entries.forEach(e => {
      if (e.isIntersecting) { animateCounters(); heroObs.unobserve(e.target); }
    }),
    { threshold: 0.4 }
  );
  const statsEl = document.querySelector('.hero-stats');
  if (statsEl) heroObs.observe(statsEl);

  /* ─── PROGRESS BARS ─── */
  const barObs = new IntersectionObserver(
    entries => entries.forEach(e => {
      if (e.isIntersecting) {
        e.target.querySelectorAll('.progress-bar').forEach(bar => {
          bar.style.width = bar.style.width; // trigger repaint
        });
        barObs.unobserve(e.target);
      }
    }),
    { threshold: 0.3 }
  );
  document.querySelectorAll('.work-card').forEach(c => barObs.observe(c));

  /* ─── SMOOTH SCROLL ─── */
  document.querySelectorAll('a[href^="#"]').forEach(a => {
    a.addEventListener('click', e => {
      const target = document.querySelector(a.getAttribute('href'));
      if (target) {
        e.preventDefault();
        target.scrollIntoView({ behavior: 'smooth', block: 'start' });
      }
    });
  });

  /* ─── PARALLAX BLOBS ─── */
  window.addEventListener('mousemove', e => {
    const x = (e.clientX / window.innerWidth - 0.5) * 30;
    const y = (e.clientY / window.innerHeight - 0.5) * 30;
    document.querySelectorAll('.blob').forEach((b, i) => {
      const factor = (i + 1) * 0.4;
      b.style.transform = `translate(${x * factor}px, ${y * factor}px)`;
    });
  }, { passive: true });

  /* ─── TILT CARDS ─── */
  document.querySelectorAll('[data-tilt]').forEach(card => {
    card.addEventListener('mousemove', e => {
      const rect = card.getBoundingClientRect();
      const cx = rect.left + rect.width / 2;
      const cy = rect.top + rect.height / 2;
      const rx = ((e.clientY - cy) / (rect.height / 2)) * -6;
      const ry = ((e.clientX - cx) / (rect.width / 2)) * 6;
      card.style.transform = `translateY(-6px) perspective(800px) rotateX(${rx}deg) rotateY(${ry}deg)`;
    });
    card.addEventListener('mouseleave', () => {
      card.style.transform = '';
    });
  });

  /* ─── PAGE LOADED ─── */
  document.body.classList.add('loaded');

})();
