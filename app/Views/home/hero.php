{{-- app/Views/home/hero.php --}}
{{-- pp/Views/home/index.php --}}
<?= $this->extend('layouts/main') ?>
<?= $this->section('head') ?>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=DM+Sans:wght@300;400&family=Space+Mono:wght@400;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= base_url('assets/css/hero.css') ?>">
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<!-- ═══════════════════ HERO SECTION ═══════════════════ -->
<section class="hero" id="hero">

  <!-- Grid lines decorative -->
  <div class="hero-grid-lines"></div>

  <!-- Decorative circle -->
  <div class="deco-circle"></div>

  <!-- ── TOP BAR (jika tidak pakai navbar global) ── -->
  <div class="topbar">
    <div class="tb-logo"><?= $name_abbr ?? 'YF' ?><span class="tb-dot-logo">.</span>DEV</div>
    <div class="tb-right">
      <a href="#services" class="tb-link">Layanan</a>
      <a href="#works"    class="tb-link">Karya</a>
      <a href="#experience" class="tb-link">Pengalaman</a>
      <a href="#contact"  class="tb-link">Kontak</a>
      <div class="tb-avail"></div>
    </div>
  </div>

  <!-- ── GIANT CLIP-PATH TEXT ── -->
  <div class="hero-title-wrap">

    <div class="line-outer">
      <span class="hero-line line-1" data-reveal="0"><?= $hero_line1 ?? 'FULL-STACK' ?></span>
    </div>

    <div class="line-outer">
      <span class="hero-line line-2" data-reveal="1"><?= $hero_line2 ?? 'DEVELOPER' ?></span>
    </div>

    <div class="line-outer">
      <span class="hero-line line-3" data-reveal="2">
        <?= $hero_line3a ?? 'YANG' ?>&nbsp;<span class="accent-red"><?= $hero_line3b ?? 'MEMBANGUN' ?></span>
      </span>
    </div>

  </div>

  <!-- ── SUB ROW ── -->
  <div class="hero-sub js-reveal-sub">
    <p class="sub-desc">
      <?= $tagline ?? 'Membangun aplikasi dari <em>nol hingga deploy</em> — web, mobile, dan API yang scalable.' ?>
    </p>
    <div class="sub-ctas">
      <a href="#works"   class="btn-hero btn-yellow">Lihat Karya</a>
      <a href="#contact" class="btn-hero btn-outline">Hubungi Saya</a>
    </div>
  </div>

  <!-- ── STATS ROW ── -->
  <div class="stats-row js-reveal-stats">
    <?php foreach ($stats as $stat): ?>
    <div class="stat-chip">
      <span class="sc-num" data-count="<?= $stat['value'] ?>" data-suffix="<?= $stat['suffix'] ?? '+' ?>">0</span>
      <span class="sc-label"><?= $stat['label'] ?></span>
    </div>
    <?php endforeach; ?>
  </div>

  <!-- Scroll hint -->
  <div class="scroll-hint js-reveal-scroll">
    <span class="sh-text">Scroll</span>
    <div class="sh-line"></div>
  </div>

</section>

<!-- ═══════════════════ MARQUEE YELLOW ═══════════════════ -->
<div class="marquee-yellow js-reveal-mq1">
  <div class="mq-track">
    <?php for ($i = 0; $i < 3; $i++): ?>
      <?php foreach ($marquee_items as $item): ?>
        <span class="mq-item"><?= esc($item) ?> <span class="mq-sep">✦</span></span>
      <?php endforeach; ?>
    <?php endfor; ?>
  </div>
</div>

<!-- ═══════════════════ MARQUEE DARK REVERSE ═══════════════════ -->
<div class="marquee-dark js-reveal-mq2">
  <div class="mq-track-rev">
    <?php for ($i = 0; $i < 4; $i++): ?>
      <?php foreach ($marquee_skills as $skill): ?>
        <span class="mq-skill"><?= esc($skill) ?> <span style="margin:0 16px;opacity:.25">—</span></span>
      <?php endforeach; ?>
    <?php endfor; ?>
  </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="<?= base_url('assets/js/hero.js') ?>"></script>
<?= $this->endSection() ?>
