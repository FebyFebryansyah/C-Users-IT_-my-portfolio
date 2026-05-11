<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($work['title']) ?> — ABP.DEV</title>
    <meta name="base-url" content="<?= base_url() ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Syne:wght@400;600;700;800&family=Space+Mono:wght@400;700&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= base_url('assets/css/main.css') ?>">
    <script>
        (function(){
            const t = localStorage.getItem('theme');
            if(t === 'light') document.documentElement.classList.add('preload-light');
        })();
    </script>
    <style>
        html.preload-light body { background: #F5F3EE !important; }

        /* ── WORK DETAIL PAGE ── */
        .wd-page {
            min-height: 100vh;
            padding-top: var(--nav-h);
        }

        /* Hero banner */
        .wd-hero {
            position: relative;
            height: 60vh;
            min-height: 360px;
            overflow: hidden;
            display: flex;
            align-items: flex-end;
        }
        .wd-hero-bg {
            position: absolute;
            inset: 0;
            z-index: 0;
        }
        .wd-hero-bg img {
            width: 100%; height: 100%;
            object-fit: cover;
        }
        .wd-hero-bg-color {
            width: 100%; height: 100%;
        }
        .wd-hero-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(to top, rgba(8,8,15,0.95) 0%, rgba(8,8,15,0.4) 60%, transparent 100%);
            z-index: 1;
        }
        body.light .wd-hero-overlay {
            background: linear-gradient(to top, rgba(245,243,238,0.95) 0%, rgba(245,243,238,0.4) 60%, transparent 100%);
        }
        .wd-hero-content {
            position: relative;
            z-index: 2;
            padding: 0 clamp(24px, 6vw, 80px) 48px;
            width: 100%;
        }
        .wd-breadcrumb {
            font-family: var(--font-mono);
            font-size: 11px;
            letter-spacing: 0.1em;
            color: var(--text-secondary);
            margin-bottom: 16px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .wd-breadcrumb a { color: var(--accent); }
        .wd-breadcrumb a:hover { text-decoration: underline; }
        .wd-category {
            font-family: var(--font-mono);
            font-size: 12px;
            letter-spacing: 0.12em;
            color: var(--accent);
            text-transform: uppercase;
            margin-bottom: 12px;
            display: block;
        }
        .wd-title {
            font-family: 'Bebas Neue', sans-serif;
            font-size: clamp(40px, 7vw, 88px);
            font-weight: 400;
            color: var(--text-primary);
            line-height: 0.95;
            letter-spacing: 0.01em;
        }

        /* Body content */
        .wd-body {
            display: grid;
            grid-template-columns: 1fr 280px;
            gap: 64px;
            max-width: 1200px;
            margin: 0 auto;
            padding: 64px clamp(24px, 6vw, 80px) 120px;
        }

        /* Left: desc */
        .wd-desc-label {
            font-family: var(--font-mono);
            font-size: 10px;
            letter-spacing: 0.18em;
            color: var(--accent);
            text-transform: uppercase;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .wd-desc-label::after {
            content: '';
            flex: 1;
            height: 1px;
            background: var(--border);
        }
        .wd-desc-text {
            font-size: 15px;
            color: var(--text-secondary);
            line-height: 1.9;
            white-space: pre-line;
        }

        /* Right: meta sidebar */
        .wd-sidebar {
            display: flex;
            flex-direction: column;
            gap: 32px;
        }
        .wd-meta-block {}
        .wd-meta-label {
            font-family: var(--font-mono);
            font-size: 10px;
            letter-spacing: 0.16em;
            color: var(--text-secondary);
            text-transform: uppercase;
            margin-bottom: 8px;
            padding-bottom: 8px;
            border-bottom: 1px solid var(--border);
        }
        .wd-meta-value {
            font-size: 14px;
            color: var(--text-primary);
            font-weight: 500;
        }
        .wd-open-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: var(--accent);
            color: #08080F;
            font-family: var(--font-mono);
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 0.08em;
            padding: 13px 24px;
            border-radius: 6px;
            text-decoration: none;
            transition: filter 0.2s, transform 0.2s, box-shadow 0.2s;
            box-shadow: 0 0 20px var(--glow-accent);
            margin-top: 8px;
        }
        .wd-open-btn:hover {
            filter: brightness(1.1);
            transform: translateY(-2px);
            box-shadow: 0 0 30px var(--accent);
        }
        body.light .wd-open-btn { color: #1a1200; box-shadow: none; }

        /* Screenshots section */
        .wd-screenshots {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 clamp(24px, 6vw, 80px) 80px;
        }
        .wd-screenshots-label {
            font-family: var(--font-mono);
            font-size: 10px;
            letter-spacing: 0.18em;
            color: var(--accent);
            text-transform: uppercase;
            margin-bottom: 24px;
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .wd-screenshots-label::after {
            content: '';
            flex: 1;
            height: 1px;
            background: var(--border);
        }
        .wd-screenshot-main {
            width: 100%;
            border-radius: 12px;
            overflow: hidden;
            border: 1px solid var(--border);
            box-shadow: 0 24px 80px rgba(0,0,0,0.4);
        }
        .wd-screenshot-main img {
            width: 100%;
            display: block;
        }

        /* Back button */
        .wd-back {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-family: var(--font-mono);
            font-size: 12px;
            letter-spacing: 0.08em;
            color: var(--text-secondary);
            text-decoration: none;
            padding: 10px 0;
            transition: color 0.2s;
            margin: 0 clamp(24px, 6vw, 80px);
            padding-top: 32px;
            display: flex;
        }
        .wd-back:hover { color: var(--accent); }

        @media (max-width: 768px) {
            .wd-body { grid-template-columns: 1fr; gap: 40px; padding: 40px 24px 80px; }
            .wd-hero { height: 45vh; }
            .wd-screenshots { padding: 0 24px 60px; }
        }
    </style>
</head>
<body>

<div class="cursor" id="cursor"></div>
<div class="cursor-follower" id="cursor-follower"></div>
<div class="noise-overlay"></div>

<!-- NAVBAR -->
<nav class="navbar" id="navbar">
    <div class="nav-logo">
        <a href="<?= base_url('/') ?>">ABP<span class="accent">.</span>DEV</a>
    </div>
    <ul class="nav-links" id="navLinks">
        <li><a href="<?= base_url('/') ?>#home" class="nav-link">Home</a></li>
        <li><a href="<?= base_url('/') ?>#services" class="nav-link">Layanan</a></li>
        <li><a href="<?= base_url('/') ?>#works" class="nav-link">Karya</a></li>
        <li><a href="<?= base_url('/') ?>#experience" class="nav-link">Pengalaman</a></li>
        <li><a href="<?= base_url('/') ?>#contact" class="nav-link cta-nav">Hubungi Saya</a></li>
    </ul>
    <button class="theme-toggle" id="themeToggle" aria-label="Toggle tema">
        <span class="icon-dark">🌙</span>
        <span class="icon-light">☀️</span>
    </button>
    <button class="nav-toggle" id="navToggle" aria-label="Menu">
        <span></span><span></span><span></span>
    </button>
</nav>

<div class="wd-page">

    <!-- HERO BANNER -->
    <div class="wd-hero">
        <div class="wd-hero-bg">
            <?php if ($work['image']): ?>
                <img src="<?= base_url($work['image']) ?>" alt="<?= esc($work['title']) ?>">
            <?php else: ?>
                <div class="wd-hero-bg-color" style="background:<?= esc($work['color']) ?>"></div>
            <?php endif; ?>
        </div>
        <div class="wd-hero-overlay"></div>
        <div class="wd-hero-content">
            <div class="wd-breadcrumb">
                <a href="<?= base_url('/') ?>">Home</a>
                <span>›</span>
                <a href="<?= base_url('/') ?>#works">Portfolio</a>
                <span>›</span>
                <span><?= esc($work['title']) ?></span>
            </div>
            <span class="wd-category"><?= esc($work['category']) ?></span>
            <h1 class="wd-title"><?= esc($work['title']) ?></h1>
        </div>
    </div>

    <!-- BACK LINK -->
    <a href="<?= base_url('/') ?>#works" class="wd-back">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M19 12H5M12 5l-7 7 7 7"/></svg>
        Kembali ke Portfolio
    </a>

    <!-- BODY -->
    <div class="wd-body">

        <!-- LEFT: Deskripsi -->
        <div class="wd-left">
            <div class="wd-desc-label">Tentang Project</div>
            <p class="wd-desc-text"><?= esc($work['desc_full'] ?: $work['desc']) ?></p>
        </div>

        <!-- RIGHT: Sidebar meta -->
        <div class="wd-sidebar">
            <div class="wd-meta-block">
                <div class="wd-meta-label">Kategori</div>
                <div class="wd-meta-value"><?= esc($work['category']) ?></div>
            </div>
            <div class="wd-meta-block">
                <div class="wd-meta-label">Tahun</div>
                <div class="wd-meta-value"><?= esc($work['year']) ?></div>
            </div>
            <?php if ($work['url'] && $work['url'] !== '#'): ?>
            <div class="wd-meta-block">
                <div class="wd-meta-label">Link Project</div>
                <a href="<?= esc($work['url']) ?>" target="_blank" rel="noopener" class="wd-open-btn">
                    Open Project
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>
                </a>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- SCREENSHOT BESAR (jika ada gambar) -->
    <?php if ($work['image']): ?>
    <div class="wd-screenshots">
        <div class="wd-screenshots-label">Screenshot</div>
        <div class="wd-screenshot-main">
            <img src="<?= base_url($work['image']) ?>" alt="<?= esc($work['title']) ?>">
        </div>
    </div>
    <?php endif; ?>

</div>

<!-- FOOTER -->
<footer class="footer">
    <div class="footer-inner">
        <div class="footer-left">
            <span class="footer-logo">ABP<span class="accent">.</span>DEV</span>
            <p>© <?= date('Y') ?> dibuat dengan ☕ &amp; semangat.</p>
        </div>
        <div class="footer-right">
            <a href="#" class="footer-social">GitHub</a>
            <a href="#" class="footer-social">LinkedIn</a>
            <a href="#" class="footer-social">Twitter</a>
        </div>
    </div>
</footer>

<script src="<?= base_url('assets/js/main.js') ?>"></script>
<script>
(function(){
    // Navbar scroll
    const navbar = document.getElementById('navbar');
    window.addEventListener('scroll', () => {
        navbar.classList.toggle('scrolled', window.scrollY > 40);
    }, { passive: true });

    // Cursor
    const cursor = document.getElementById('cursor');
    const follower = document.getElementById('cursor-follower');
    if (cursor) {
        document.addEventListener('mousemove', e => {
            cursor.style.left = e.clientX + 'px';
            cursor.style.top  = e.clientY + 'px';
            setTimeout(() => {
                follower.style.left = e.clientX + 'px';
                follower.style.top  = e.clientY + 'px';
            }, 80);
        });
    }

    // Theme toggle
    const btn  = document.getElementById('themeToggle');
    const body = document.body;
    if (localStorage.getItem('theme') === 'light') body.classList.add('light');
    btn.addEventListener('click', () => {
        body.classList.toggle('light');
        localStorage.setItem('theme', body.classList.contains('light') ? 'light' : 'dark');
    });
})();
</script>

</body>
</html>