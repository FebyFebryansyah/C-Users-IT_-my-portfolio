<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'ABP.DEV — Full-Stack Developer' ?></title>
    <meta name="description" content="<?= $meta_desc ?? 'Full-Stack Developer spesialis web & mobile development' ?>">
    <meta name="base-url" content="<?= base_url() ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Syne:wght@400;600;700;800&family=Space+Mono:ital,wght@0,400;0,700;1,400&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= base_url('assets/css/main.css') ?>">
    <?= $this->renderSection('head') ?>
    <!-- Terapkan tema sebelum render supaya tidak flicker -->
    <script>
        (function(){
            const t = localStorage.getItem('theme');
            if(t === 'light') document.documentElement.classList.add('preload-light');
        })();
    </script>
    <style>
        html.preload-light body { background: #F5F3EE !important; }
    </style>
</head>
<body>
<div id="preloader">

  <!-- Corner brackets -->
  <div class="pre-corner pre-tl"></div>
  <div class="pre-corner pre-tr"></div>
  <div class="pre-corner pre-bl"></div>
  <div class="pre-corner pre-br"></div>

  <!-- Ambient glow -->
  <div class="pre-glow"></div>

  <div class="pre-content">
    <!-- Status line -->
    <div class="pre-status" id="preStatus">Initializing...</div>

    <!-- Main name — GANTI dengan nama kamu -->
    <div class="pre-name" data-text="ANDHIKA">ANDHIKA</div>
    <div class="pre-sub">Full-Stack Developer</div>

    <!-- Progress bar -->
    <div class="pre-progress-wrap">
      <div class="pre-progress-meta">
        <span>LOADING PORTFOLIO</span>
        <span id="prePctLabel">0%</span>
      </div>
      <div class="pre-track">
        <div class="pre-fill" id="preFill"></div>
      </div>
      <div class="pre-pct" id="prePct">0</div>
      <div class="pre-log" id="preLog">&nbsp;</div>
    </div>
  </div>

</div>
<div class="cursor" id="cursor"></div>
<div class="cursor-follower" id="cursor-follower"></div>
<div class="noise-overlay"></div>

<nav class="navbar" id="navbar">
    <div class="nav-logo">
        <a href="<?= base_url('/') ?>">ABP<span class="accent">.</span>DEV</a>
    </div>
    <ul class="nav-links" id="navLinks">
        <li><a href="#home" class="nav-link">Home</a></li>
        <li><a href="#services" class="nav-link">Layanan</a></li>
        <li><a href="#works" class="nav-link">Karya</a></li>
        <li><a href="#experience" class="nav-link">Pengalaman</a></li>
        <li><a href="#contact" class="nav-link cta-nav">Hubungi Saya</a></li>
    </ul>

    <!-- THEME TOGGLE -->
    <button class="theme-toggle" id="themeToggle" aria-label="Toggle tema" title="Ganti tema">
        <span class="icon-dark">🌙</span>
        <span class="icon-light">☀️</span>
    </button>

    <button class="nav-toggle" id="navToggle" aria-label="Menu">
        <span></span><span></span><span></span>
    </button>
</nav>

<?= $this->renderSection('content') ?>

<footer class="footer">
    <div class="footer-inner">
        <div class="footer-left">
            <span class="footer-logo">ABP<span class="accent">.</span>DEV</span>
            <p>© <?= date('Y') ?> dibuat dengan cikoplay jeung jisamsay ☕ &amp; semangat.</p>
        </div>
        <div class="footer-right">
            <a href="#" class="footer-social">GitHub</a>
            <a href="#" class="footer-social">LinkedIn</a>
            <a href="#" class="footer-social">Twitter</a>
        </div>
    </div>
</footer>
<script src="<?= base_url('assets/js/preloader.js') ?>"></script>
<script src="<?= base_url('assets/js/main.js') ?>"></script>
<script src="<?= base_url('assets/js/hero.js') ?>"></script>
<script src="<?= base_url('assets/js/contact-form.js') ?>"></script>
<!-- THEME TOGGLE SCRIPT -->
<script>
(function(){
    const btn  = document.getElementById('themeToggle');
    const body = document.body;
    const saved = localStorage.getItem('theme');

    // Terapkan tema tersimpan
    if(saved === 'light') body.classList.add('light');

    btn.addEventListener('click', function(){
        body.classList.toggle('light');
        const current = body.classList.contains('light') ? 'light' : 'dark';
        localStorage.setItem('theme', current);
    });
})();
</script>

<?= $this->renderSection('scripts') ?>
<script src="<?= base_url('assets/js/skills.js') ?>"></script>
</body>
</html>
