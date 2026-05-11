<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<!-- ═══════════════════════════ HERO ═══════════════════════════ -->
<section class="hero" id="home">
    <div class="hero-grid-lines"></div>
    <div class="deco-circle"></div>
    <div class="hero-title-wrap">
        <div class="line-outer"><span class="hero-line line-1" data-reveal="0">ANDHIKA</span></div>
        <div class="line-outer"><span class="hero-line line-2" data-reveal="1">BAYU</span></div>
        <div class="line-outer"><span class="hero-line line-3" data-reveal="2">PERMANA<span class="accent-red">.</span></span></div>
    </div>
    <div class="hero-sub js-reveal-sub">
        <div class="hero-badge-wrap">
            <div class="hero-badge"><span class="badge-dot"></span><span>Available for work</span></div>
            <p class="sub-desc">Membangun aplikasi dengan kecepatan kilat. Spesialis <em>web &amp; mobile development</em> — dari desain hingga deployment, satu tangan nyaman.</p>
        </div>
        <div class="sub-ctas">
            <a href="#works" class="btn-hero btn-yellow">Lihat Karya <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M12 5l7 7-7 7"/></svg></a>
            <a href="#contact" class="btn-hero btn-outline">Hubungi Saya</a>
        </div>
    </div>
    <div class="stats-row js-reveal-stats">
        <div class="stat-chip"><span class="sc-num" data-count="50" data-suffix="+">0</span><span class="sc-label">Proyek Selesai</span></div>
        <div class="stat-chip"><span class="sc-num" data-count="5" data-suffix="+">0</span><span class="sc-label">Tahun Pengalaman</span></div>
        <div class="stat-chip"><span class="sc-num" data-count="30" data-suffix="+">0</span><span class="sc-label">Klien Puas</span></div>
        <div class="stat-chip"><span class="sc-num" data-count="500" data-suffix="+">0</span><span class="sc-label">Baris Kode / Hari</span></div>
    </div>
    <div class="scroll-hint js-reveal-scroll"><div class="sh-line"></div><span class="sh-text">Scroll</span></div>
</section>

<!-- ═══════════════════════════ MARQUEE KUNING ═══════════════════════════ -->
<div class="marquee-yellow js-reveal-mq1">
    <div class="mq-track">
        <?php $mqItems = ['React','Laravel','Flutter','Node.js','TypeScript','PostgreSQL','CI4','Figma','Next.js','Python'];
        for ($i=0;$i<3;$i++): foreach ($mqItems as $item): ?>
            <span class="mq-item"><?= esc($item) ?> <span class="mq-sep">✦</span></span>
        <?php endforeach; endfor; ?>
    </div>
</div>

<!-- ═══════════════════════════ MARQUEE GELAP ═══════════════════════════ -->
<div class="marquee-dark js-reveal-mq2">
    <div class="mq-track-rev">
        <?php $mqSkills = ['available for work','open to projects','full-stack developer','based in indonesia','react · laravel · flutter · ci4 · node.js · postgresql'];
        for ($i=0;$i<4;$i++): foreach ($mqSkills as $skill): ?>
            <span class="mq-skill"><?= esc($skill) ?> <span style="margin:0 16px;opacity:.25">—</span></span>
        <?php endforeach; endfor; ?>
    </div>
</div>

<!-- ═══════════════════════════ SERVICES ═══════════════════════════ -->
<section class="services" id="services">
    <div class="container">
        <div class="section-header">
            <span class="section-tag">// 01 — LAYANAN</span>
            <h2>Apa yang Bisa <span class="accent-text">SAYA</span> Lakukan</h2>
        </div>
        <div class="services-grid">
            <?php foreach ($services as $service): ?>
            <div class="service-card" data-tilt>
                <div class="card-number"><?= $service['number'] ?></div>
                <div class="card-icon"><?= $service['icon'] ?></div>
                <h3><?= $service['title'] ?></h3>
                <p><?= $service['desc'] ?></p>
                <div class="card-tags"><?php foreach ($service['tags'] as $tag): ?><span class="tag"><?= $tag ?></span><?php endforeach; ?></div>
                <div class="card-arrow"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M7 17L17 7M17 7H7M17 7v10"/></svg></div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ═══════════════════════════ WORKS — MASONRY + MODAL ═══════════════════════════ -->
<section class="works" id="works">
    <div class="container">
        <div class="section-header">
            <span class="section-tag">// 02 — PORTOFOLIO</span>
            <h2>Karya <span class="accent-text">Terbaik</span></h2>
        </div>

        <div class="masonry-grid">
            <?php foreach ($works as $i => $work): ?>
            <article
                class="masonry-item <?= $i === 0 ? 'masonry-featured' : '' ?>"
                data-id="<?= $work['id'] ?>"
                data-title="<?= esc($work['title']) ?>"
                data-desc="<?= esc($work['desc']) ?>" data-desc-full="<?= esc($work['desc_full'] ?? $work['desc']) ?>"
                data-category="<?= esc($work['category']) ?>"
                data-year="<?= esc($work['year']) ?>"
                data-url="<?= esc($work['url']) ?>"
                data-image="<?= $work['image'] ? base_url($work['image']) : '' ?>"
                data-color="<?= esc($work['color']) ?>"
            >
                <div class="masonry-inner">
                    <!-- Thumbnail: gambar jika ada, fallback ke warna -->
                    <div class="masonry-thumb">
                        <?php if ($work['image']): ?>
                            <img
                                src="<?= base_url($work['image']) ?>"
                                alt="<?= esc($work['title']) ?>"
                                class="masonry-img"
                                loading="lazy"
                            >
                        <?php else: ?>
                            <div class="masonry-bg" style="background:<?= $work['color'] ?>"></div>
                        <?php endif; ?>
                        <div class="masonry-overlay">
                            <span class="masonry-visit">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                                Lihat Detail
                            </span>
                        </div>
                    </div>
                    <!-- Info -->
                    <div class="masonry-info">
                        <div class="masonry-meta">
                            <span class="masonry-cat"><?= esc($work['category']) ?></span>
                            <span class="masonry-year"><?= esc($work['year']) ?></span>
                        </div>
                        <h3 class="masonry-title"><?= esc($work['title']) ?></h3>
                        <p class="masonry-desc"><?= esc($work['desc']) ?></p>
                    </div>
                </div>
            </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ═══════════════════════════ MODAL PROJECT ═══════════════════════════ -->
<div class="work-modal-backdrop" id="workModalBackdrop">
    <div class="work-modal" id="workModal">
        <button class="work-modal-close" id="workModalClose">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
        </button>

        <!-- Gambar besar -->
        <div class="wm-image" id="wmImage"></div>

        <!-- Konten -->
        <div class="wm-body">
            <div class="wm-meta">
                <span class="wm-cat" id="wmCat"></span>
                <span class="wm-year" id="wmYear"></span>
            </div>
            <h2 class="wm-title" id="wmTitle"></h2>
            <p class="wm-desc" id="wmDesc"></p>
            <a href="#" class="wm-btn" id="wmBtn" target="_blank" rel="noopener">
                Kunjungi Project
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>
            </a>
        </div>
    </div>
</div>

<!-- ═══════════════════════════ EXPERIENCE ═══════════════════════════ -->
<section class="experience" id="experience">
    <div class="container">
        <div class="section-header">
            <span class="section-tag">// 03 — PERJALANAN</span>
            <h2>Rekam <span class="accent-text">Jejak</span></h2>
        </div>
        <div class="accordion">
            <?php foreach ($experiences as $i => $exp): ?>
            <div class="acc-item <?= $i === 0 ? 'acc-open' : '' ?>">
                <button class="acc-header" onclick="toggleAcc(this)">
                    <span class="acc-title"><?= esc($exp['role']) ?> @ <?= esc($exp['company']) ?></span>
                    <span class="acc-year"><?= esc($exp['from']) ?> — <?= esc($exp['to']) ?></span>
                    <span class="acc-icon">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                    </span>
                </button>
                <div class="acc-body">
                    <div class="acc-inner">
                        <div class="acc-tags">
                            <?php foreach ($exp['tags'] as $tag): ?>
                            <span class="acc-tag"><?= esc($tag) ?></span>
                            <?php endforeach; ?>
                        </div>
                        <p class="acc-desc"><?= esc($exp['desc']) ?></p>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
    <script>
function toggleAcc(btn) {
    const item = btn.closest('.acc-item');
    const isOpen = item.classList.contains('acc-open');
    document.querySelectorAll('.acc-item.acc-open')
        .forEach(el => el.classList.remove('acc-open'));
    if (!isOpen) item.classList.add('acc-open');
}
</script>
</section>

<!-- ═══════════════════════════ SKILLS ═══════════════════════════ -->
<section class="skills" id="skills">
    <div class="container">
        <div class="section-header">
            <span class="section-tag">// 04 — KEAHLIAN</span>
            <h2>Tech <span class="accent-text">STACK</span> & Skill</h2>
        </div>
        <div class="skills-grid">
            <div class="bars-col">
                <?php foreach ($skill_groups as $group): ?>
                <div class="skill-group">
                    <div class="group-label"><?= esc($group['label']) ?></div>
                    <?php foreach ($group['skills'] as $skill): ?>
                    <div class="skill-row">
                        <div class="skill-meta">
                            <span class="skill-name"><?= esc($skill['name']) ?></span>
                            <span class="skill-pct">0%</span>
                        </div>
                        <div class="bar-track"><div class="bar-fill" data-pct="<?= $skill['pct'] ?>"></div></div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php endforeach; ?>
            </div>
            <div class="radials-col">
                <?php $colors=['cyan','pink','gold','green'];
                foreach ($skill_categories as $i => $cat): $color=$colors[$i%4]; ?>
                <div class="radial-card">
                    <svg class="radial-svg" width="100" height="100" viewBox="0 0 100 100">
                        <circle class="radial-track" cx="50" cy="50" r="40"/>
                        <circle class="radial-bar <?= $color ?>" cx="50" cy="50" r="40" transform="rotate(-90 50 50)" data-pct="<?= $cat['pct'] ?>"/>
                    </svg>
                    <div class="radial-label <?= $color ?>">0%</div>
                    <div class="radial-name"><?= esc($cat['name']) ?></div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

<!-- ═══════════════════════════ CONTACT + TESTIMONIAL ═══════════════════════════ -->
<section class="contact" id="contact">
  <div class="container">

    <div class="contact-testi-wrap">

      <!-- KIRI: Info kontak -->
      <div class="contact-left-col">
        <div class="contact-info">
          <span class="section-tag">// 04 — KONTAK</span>
          <h2>Mari Kita<br><span class="accent-text">BEKERJA SAMA</span></h2>
          <p>Punya proyek yang ingin diwujudkan? Isi form atau hubungi langsung lewat channel di bawah.</p>
          <div class="contact-channels">
            <a href="mailto:andhika@email.com" class="channel-item">
              <div class="ch-icon"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,12 2,6"/></svg></div>
              <div><span class="ch-label">Email</span><span class="ch-value">andhika@email.com</span></div>
            </a>
            <a href="https://wa.me/628XXXXXXXXX" target="_blank" class="channel-item">
              <div class="ch-icon"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg></div>
              <div><span class="ch-label">WhatsApp</span><span class="ch-value">+62 8XX XXXX XXXX</span></div>
            </a>
            <a href="https://linkedin.com/in/username" target="_blank" class="channel-item">
              <div class="ch-icon"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6z"/><rect x="2" y="9" width="4" height="12"/><circle cx="4" cy="4" r="2"/></svg></div>
              <div><span class="ch-label">LinkedIn</span><span class="ch-value">linkedin.com/in/username</span></div>
            </a>
          </div>
          <div class="availability-badge"><span class="avail-dot"></span><span>Tersedia untuk project baru</span></div>
        </div>
      </div>

      <!-- TENGAH: Testimonial -->
      <div class="testi-right-col">
        <?php
        $testimonials = [
          [
            'name'  => 'Budi Santoso',
            'role'  => 'CEO & Founder — PT. Maju Bersama',
            'text'  => 'Andhika adalah developer yang sangat profesional. Proyek kami selesai tepat waktu dengan kualitas yang melebihi ekspektasi. Komunikasinya sangat baik dari awal hingga akhir.',
            'color' => '#7C3AED',
          ],
          [
            'name'  => 'Sari Dewi',
            'role'  => 'Product Manager — Startup Digital ID',
            'text'  => 'Sangat terkesan dengan kemampuan teknis dan kreativitasnya. Andhika memberikan saran yang sangat membantu produk kami berkembang.',
            'color' => '#2563EB',
          ],
          [
            'name'  => 'Reza Firmansyah',
            'role'  => 'CTO — TechVenture Indonesia',
            'text'  => 'Salah satu developer terbaik yang pernah bekerja sama dengan tim kami. Detail-oriented dan selalu memberikan solusi terbaik.',
            'color' => '#7C3AED',
          ],
        ];
        ?>
        <div class="testi-grid-right">
          <!-- Card besar kiri -->
          <div class="testi-card testi-big" style="--tcard-color: <?= $testimonials[0]['color'] ?>">
            <div class="testi-quote">"</div>
            <p class="testi-text"><?= esc($testimonials[0]['text']) ?></p>
            <div class="testi-author">
              <div class="testi-avatar"><?= strtoupper(substr($testimonials[0]['name'], 0, 1)) ?></div>
              <div>
                <div class="testi-name"><?= esc($testimonials[0]['name']) ?></div>
                <div class="testi-role"><?= esc($testimonials[0]['role']) ?></div>
              </div>
            </div>
          </div>
          <!-- Stack kanan: 2 card kecil -->
          <div class="testi-stack">
            <?php for ($i = 1; $i <= 2; $i++): ?>
            <div class="testi-card" style="--tcard-color: <?= $testimonials[$i]['color'] ?>">
              <div class="testi-quote">"</div>
              <p class="testi-text"><?= esc($testimonials[$i]['text']) ?></p>
              <div class="testi-author">
                <div class="testi-avatar"><?= strtoupper(substr($testimonials[$i]['name'], 0, 1)) ?></div>
                <div>
                  <div class="testi-name"><?= esc($testimonials[$i]['name']) ?></div>
                  <div class="testi-role"><?= esc($testimonials[$i]['role']) ?></div>
                </div>
              </div>
            </div>
            <?php endfor; ?>
          </div>
        </div>
      </div>

      <!-- KANAN: Form -->
      <div class="contact-form-col">
        <div class="contact-glow"></div>
        <form class="cf-form" id="contactForm" novalidate>
          <?= csrf_field() ?>
          <div class="cf-field" id="cf-name">
            <input type="text" id="cf_name" name="name" placeholder=" " autocomplete="off" maxlength="100">
            <label for="cf_name">Nama Lengkap</label>
            <span class="cf-err">Nama minimal 2 karakter</span>
          </div>
          <div class="cf-field" id="cf-email">
            <input type="email" id="cf_email" name="email" placeholder=" " autocomplete="off">
            <label for="cf_email">Email Address</label>
            <span class="cf-err">Format email tidak valid</span>
          </div>
          <div class="cf-field" id="cf-subject">
            <input type="text" id="cf_subject" name="subject" placeholder=" " autocomplete="off" maxlength="150">
            <label for="cf_subject">Subjek / Jenis Project</label>
            <span class="cf-err">Subjek tidak boleh kosong</span>
          </div>
          <div class="cf-field" id="cf-budget">
            <input type="text" id="cf_budget" name="budget" placeholder=" " autocomplete="off" maxlength="100">
            <label for="cf_budget">Estimasi Budget (opsional)</label>
          </div>
          <div class="cf-field" id="cf-message">
            <textarea id="cf_message" name="message" placeholder=" " maxlength="500"></textarea>
            <label for="cf_message">Pesan / Deskripsi Project</label>
            <span class="cf-err">Pesan minimal 20 karakter</span>
            <span class="cf-count" id="cfCount">0 / 500</span>
          </div>
          <!-- Math Captcha -->
<!-- Math Captcha -->
<div class="cf-captcha-wrap">
    <span class="cf-captcha-question" id="captchaQuestion"></span>
    <div class="cf-field" style="margin-top:10px;">
        <input type="text" id="cf_captcha" name="captcha_answer" placeholder=" " autocomplete="off" maxlength="5">
        <label for="cf_captcha">Jawaban kamu</label>
        <span class="cf-err">Jawaban salah, coba lagi</span>
    </div>
    <input type="hidden" id="captchaAnswer" name="captcha_hash">
</div>
          <button type="submit" class="cf-submit" id="cfSubmit">
            <span class="cf-btn-text" data-text="KIRIM PESAN">KIRIM PESAN</span>
            <svg class="cf-arrow" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
            <div class="cf-spinner"></div>
          </button>
        </form>
        <div class="cf-success" id="cfSuccess">
          <div class="cf-success-icon"><svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="#00FF9F" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg></div>
          <div class="cf-terminal">
            <div class="cf-tline">&gt; Mengirim pesan ke ABP.DEV...</div>
            <div class="cf-tline">&gt; CSRF token verified ✓</div>
            <div class="cf-tline">&gt; Email terkirim ✓</div>
            <div class="cf-tline cf-tline--green">&gt; Sukses! Saya akan membalas dalam 24 jam. <span class="cf-cursor"></span></div>
          </div>
        </div>
        <div class="cf-error-box" id="cfErrorBox"></div>
      </div>

    </div>
  </div>
</section><!-- ═══════════════════════════ MODAL JS + CSS ═══════════════════════════ -->
<style>
/* Masonry image */
.masonry-img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
    transition: transform 0.5s var(--ease-out);
}
.masonry-item:hover .masonry-img { transform: scale(1.06); }
.masonry-item { cursor: pointer; }
.masonry-inner { cursor: pointer; }

/* Modal backdrop */
.work-modal-backdrop {
    position: fixed; inset: 0; z-index: 9000;
    background: rgba(0,0,0,0.85);
    backdrop-filter: blur(8px);
    display: flex; align-items: center; justify-content: center;
    padding: 20px;
    opacity: 0; visibility: hidden;
    transition: opacity 0.35s ease, visibility 0.35s ease;
}
.work-modal-backdrop.open {
    opacity: 1; visibility: visible;
}

/* Modal box */
.work-modal {
    background: var(--bg-card);
    border: 1px solid var(--border);
    border-radius: 16px;
    max-width: 680px;
    width: 100%;
    max-height: 90vh;
    overflow-y: auto;
    position: relative;
    transform: translateY(24px) scale(0.97);
    transition: transform 0.35s var(--ease-out);
}
.work-modal-backdrop.open .work-modal {
    transform: translateY(0) scale(1);
}
body:not(.light) .work-modal {
    background: rgba(13,13,26,0.98);
    box-shadow: 0 0 60px rgba(0,240,255,0.08), 0 32px 80px rgba(0,0,0,0.6);
}

/* Close button */
.work-modal-close {
    position: absolute; top: 16px; right: 16px; z-index: 10;
    width: 36px; height: 36px; border-radius: 50%;
    background: rgba(255,255,255,0.08);
    border: 1px solid var(--border);
    display: flex; align-items: center; justify-content: center;
    cursor: pointer; color: var(--text-secondary);
    transition: background 0.2s, color 0.2s;
}
.work-modal-close:hover { background: rgba(255,45,85,0.15); color: var(--accent-red); }

/* Modal image */
.wm-image {
    width: 100%; height: 280px;
    border-radius: 16px 16px 0 0;
    overflow: hidden;
    background: var(--bg-card);
}
.wm-image img {
    width: 100%; height: 100%;
    object-fit: cover;
}
.wm-image-placeholder {
    width: 100%; height: 100%;
}

/* Modal body */
.wm-body { padding: 28px 32px 32px; }

.wm-meta {
    display: flex; align-items: center; gap: 12px;
    margin-bottom: 12px;
}
.wm-cat {
    font-family: var(--font-mono); font-size: 11px;
    letter-spacing: 0.1em; color: var(--accent);
    text-transform: uppercase;
}
.wm-year {
    font-family: var(--font-mono); font-size: 11px;
    color: var(--text-secondary);
}

.wm-title {
    font-family: 'Barlow Condensed', sans-serif;
    font-size: 2rem; font-weight: 900;
    color: var(--text-primary); line-height: 1.1;
    margin-bottom: 16px;
    -webkit-font-smoothing: antialiased;
}

.wm-desc {
    font-size: 14px; color: var(--text-secondary);
    line-height: 1.85; margin-bottom: 28px;
}

.wm-btn {
    display: inline-flex; align-items: center; gap: 8px;
    background: var(--accent); color: #08080F;
    font-family: var(--font-mono); font-size: 12px;
    font-weight: 700; letter-spacing: 0.08em;
    padding: 12px 24px; border-radius: 6px;
    text-decoration: none;
    transition: filter 0.2s, transform 0.2s, box-shadow 0.2s;
    box-shadow: 0 0 20px var(--glow-accent);
}
.wm-btn:hover {
    filter: brightness(1.1);
    transform: translateY(-2px);
    box-shadow: 0 0 30px var(--accent);
}
body.light .wm-btn { color: #1a1200; box-shadow: none; }

@media (max-width: 560px) {
    .wm-image { height: 200px; }
    .wm-body { padding: 20px; }
    .wm-title { font-size: 1.5rem; }
}
</style>

<script>
(function () {
    const backdrop = document.getElementById('workModalBackdrop');
    const modal    = document.getElementById('workModal');
    const closeBtn = document.getElementById('workModalClose');

    const wmImage = document.getElementById('wmImage');
    const wmCat   = document.getElementById('wmCat');
    const wmYear  = document.getElementById('wmYear');
    const wmTitle = document.getElementById('wmTitle');
    const wmDesc  = document.getElementById('wmDesc');
    const wmBtn   = document.getElementById('wmBtn');

    function openModal(data) {
        // Gambar
        wmImage.innerHTML = data.image
            ? `<img src="${data.image}" alt="${data.title}">`
            : `<div class="wm-image-placeholder" style="background:${data.color}"></div>`;

        wmCat.textContent   = data.category;
        wmYear.textContent  = data.year;
        wmTitle.textContent = data.title;
        wmDesc.innerHTML = (data.descFull || data.desc).replace(/\n/g, '<br>');
        const baseUrl = document.querySelector('meta[name="base-url"]').getAttribute('content').replace(/\/+$/, '');
wmBtn.href = baseUrl + '/works/' + data.id;

        backdrop.classList.add('open');
        document.body.style.overflow = 'hidden';
    }

    function closeModal() {
        backdrop.classList.remove('open');
        document.body.style.overflow = '';
    }

    // Klik card
    document.querySelectorAll('.masonry-item').forEach(item => {
        item.addEventListener('click', function () {
            openModal({
                id       : this.dataset.id, 
                title    : this.dataset.title,
                desc     : this.dataset.desc,
                descFull : this.dataset.descFull,
                category : this.dataset.category,
                year     : this.dataset.year,
                url      : this.dataset.url,
                image    : this.dataset.image,
                color    : this.dataset.color,
            });
        });
    });

    // Tutup modal
    closeBtn.addEventListener('click', closeModal);
    backdrop.addEventListener('click', function (e) {
        if (e.target === backdrop) closeModal();
    });
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') closeModal();
    });
})();
</script>

<script>
(function(){
    // Generate soal random
    function generateCaptcha() {
        const ops = ['+', '-', 'x'];
        const op  = ops[Math.floor(Math.random() * ops.length)];
        let a, b, answer;

        if (op === '+') {
            a = Math.floor(Math.random() * 10) + 1;
            b = Math.floor(Math.random() * 10) + 1;
            answer = a + b;
        } else if (op === '-') {
            a = Math.floor(Math.random() * 10) + 5;
            b = Math.floor(Math.random() * 5) + 1;
            answer = a - b;
        } else {
            a = Math.floor(Math.random() * 5) + 1;
            b = Math.floor(Math.random() * 5) + 1;
            answer = a * b;
        }

        document.getElementById('captchaQuestion').textContent = `Berapa ${a} ${op} ${b}`;
        document.getElementById('captchaAnswer').value = answer;
    }

    generateCaptcha();

    // Validasi sebelum submit
    const form = document.getElementById('contactForm');
    form.addEventListener('submit', function(e) {
        const userAnswer = parseInt(document.getElementById('cf_captcha').value);
        const correctAnswer = parseInt(document.getElementById('captchaAnswer').value);
        const field = document.getElementById('cf_captcha').closest('.cf-field');

        if (isNaN(userAnswer) || userAnswer !== correctAnswer) {
            e.stopImmediatePropagation();
            e.preventDefault();
            field.classList.add('error');
            field.classList.remove('valid');
            generateCaptcha(); // ganti soal baru setelah salah
            document.getElementById('cf_captcha').value = '';
            return false;
        } else {
            field.classList.remove('error');
            field.classList.add('valid');
        }
    }, true);
})();
</script>

<?= $this->endSection() ?>

