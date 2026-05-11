/**
 * preloader.js — Cyberpunk Neon Preloader
 * Load PERTAMA sebelum script lain di main.php
 *
 * Cara pakai: <script src="<?= base_url('assets/js/preloader.js') ?>"></script>
 * Letakkan sebelum </body>, SEBELUM main.js dan hero.js
 */
(function () {
  'use strict';

  // Jangan jalankan di light mode (opsional — hapus jika ingin selalu jalan)
  // if (localStorage.getItem('theme') === 'light') {
  //   document.getElementById('preloader').style.display = 'none';
  //   return;
  // }

  /* ── Elemen ── */
  const preloader = document.getElementById('preloader');
  const fill      = document.getElementById('preFill');
  const pctNum    = document.getElementById('prePct');
  const pctLabel  = document.getElementById('prePctLabel');
  const logEl     = document.getElementById('preLog');
  const statusEl  = document.getElementById('preStatus');

  if (!preloader) return;

  /* ── Tambahkan class ke body saat loading ── */
  document.body.classList.add('pre-loading');

  /* ── Log messages ── */
  const LOGS = [
    'Booting system...',
    'Loading assets...',
    'Compiling shaders...',
    'Connecting database...',
    'Rendering UI components...',
    'Initializing animations...',
    'Optimizing performance...',
    'Almost there...',
    'Launch ready ✓',
  ];

  /* ── Status text berdasarkan progress ── */
  function getStatus(p) {
    if (p < 25)  return 'Initializing...';
    if (p < 55)  return 'Loading assets...';
    if (p < 80)  return 'Compiling...';
    if (p < 98)  return 'Finalizing...';
    return 'Ready.';
  }

  /* ── Set progress ── */
  function setProgress(val) {
    val = Math.min(100, Math.max(0, val));
    const rounded = Math.round(val);
    fill.style.width    = val + '%';
    pctNum.textContent  = rounded;
    pctLabel.textContent = rounded + '%';
    if (statusEl) statusEl.textContent = getStatus(rounded);
  }

  /* ── Progress simulation (uneven — realistic feel) ── */
  const STAGES = [
    { target: 12,  delay: 0,   speed: 20  },
    { target: 35,  delay: 200, speed: 28  },
    { target: 55,  delay: 100, speed: 14  },
    { target: 70,  delay: 300, speed: 22  },
    { target: 82,  delay: 200, speed: 10  },
    { target: 91,  delay: 150, speed: 18  },
    { target: 97,  delay: 100, speed: 25  },
    { target: 100, delay: 200, speed: 30  },
  ];

  let current  = 0;
  let stageIdx = 0;
  let logIdx   = 0;

  /* rotate log every N ms */
  const logTimer = setInterval(() => {
    if (logIdx < LOGS.length && logEl) {
      logEl.textContent = '> ' + LOGS[logIdx++];
    }
  }, 500);

  function runStage() {
    if (stageIdx >= STAGES.length) { finish(); return; }

    const { target, delay, speed } = STAGES[stageIdx];

    setTimeout(() => {
      const ticker = setInterval(() => {
        current += Math.random() * 1.8 + 0.4;
        if (current >= target) {
          current = target;
          clearInterval(ticker);
          stageIdx++;
          runStage();
        }
        setProgress(current);
      }, speed);
    }, delay);
  }

  /* ── Finish & hide preloader ── */
  function finish() {
    clearInterval(logTimer);
    setProgress(100);
    if (logEl) logEl.textContent = '> Launch sequence complete.';
    if (statusEl) statusEl.textContent = 'Ready.';

    setTimeout(() => {
      preloader.classList.add('pre-hidden');
      document.body.classList.remove('pre-loading');
      document.body.classList.add('pre-done');
    }, 700);
  }

  /* ── Kickoff ── */
  runStage();

  /* ── Safety net: kalau page sudah load tapi preloader stuck ── */
  window.addEventListener('load', () => {
    setTimeout(() => {
      if (!preloader.classList.contains('pre-hidden')) {
        finish();
      }
    }, 500);
  });

})();
