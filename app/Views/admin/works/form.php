<?= $this->extend('admin/layout') ?>
<?= $this->section('title') ?><?= $work ? 'Edit' : 'Tambah' ?> Portfolio<?= $this->endSection() ?>
<?= $this->section('content') ?>

<div style="margin-bottom:20px">
  <a href="/admin/works" class="btn btn-ghost btn-sm">← Kembali</a>
</div>

<div class="form-card">
  <form action="<?= $work ? '/admin/works/update/'.$work['id'] : '/admin/works/store' ?>" method="POST" enctype="multipart/form-data">
    <?= csrf_field() ?>

    <div class="form-group">
      <label>Judul Project</label>
      <input type="text" name="title" value="<?= esc($work['title'] ?? '') ?>" placeholder="Nama project" required>
    </div>

    <div class="form-group">
      <label>Deskripsi Singkat (tampil di card)</label>
      <textarea name="desc" placeholder="Deskripsi singkat 1-2 kalimat..."><?= esc($work['desc'] ?? '') ?></textarea>
    </div>

    <div class="form-group">
      <label>Deskripsi Lengkap (tampil di popup modal)</label>
      <textarea name="desc_full" placeholder="Jelaskan project secara detail — teknologi yang digunakan, tantangan, solusi, hasil yang dicapai..." style="min-height:160px"><?= esc($work['desc_full'] ?? '') ?></textarea>
      <div class="form-hint">Ini yang muncul saat pengunjung klik card portfolio kamu.</div>
    </div>

    <div class="form-row">
      <div class="form-group">
        <label>Kategori</label>
        <input type="text" name="category" value="<?= esc($work['category'] ?? '') ?>" placeholder="Web Development">
      </div>
      <div class="form-group">
        <label>Tahun</label>
        <input type="text" name="year" value="<?= esc($work['year'] ?? date('Y')) ?>" placeholder="2024">
      </div>
    </div>

    <div class="form-group">
      <label>URL Project</label>
      <input type="url" name="url" value="<?= esc($work['url'] ?? '') ?>" placeholder="https://example.com">
    </div>

    <div class="form-group">
      <label>Gambar Thumbnail</label>
      <?php if (!empty($work['image'])): ?>
        <div style="margin-bottom:10px">
          <img src="<?= base_url($work['image']) ?>" style="height:80px;border-radius:6px;object-fit:cover">
          <div class="form-hint">Gambar saat ini. Upload baru untuk mengganti.</div>
        </div>
      <?php endif; ?>
      <input type="file" name="image" accept="image/*" style="background:transparent;border:1px dashed var(--border);padding:12px;color:var(--muted)">
      <div class="form-hint">Format: JPG, PNG, WebP. Maks 2MB.</div>
    </div>

    <div class="form-row">
      <div class="form-group">
        <label>Warna Aksen (jika tidak ada gambar)</label>
        <input type="color" name="color" value="<?= $work['color'] ?? '#1a1a2e' ?>" style="height:44px;padding:4px 8px;cursor:pointer">
      </div>
      <div class="form-group">
        <label>Progress (%)</label>
        <input type="number" name="progress" value="<?= $work['progress'] ?? 100 ?>" min="0" max="100">
      </div>
    </div>

    <div class="form-group">
      <label>Urutan Tampil</label>
      <input type="number" name="sort_order" value="<?= $work['sort_order'] ?? 0 ?>" min="0">
    </div>

    <div class="form-actions">
      <button type="submit" class="btn btn-primary"><?= $work ? 'Simpan Perubahan' : 'Tambah Portfolio' ?></button>
      <a href="/admin/works" class="btn btn-ghost">Batal</a>
    </div>
  </form>
</div>

<?= $this->endSection() ?>