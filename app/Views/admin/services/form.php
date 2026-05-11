<?= $this->extend('admin/layout') ?>
<?= $this->section('title') ?><?= $service ? 'Edit' : 'Tambah' ?> Layanan<?= $this->endSection() ?>
<?= $this->section('content') ?>

<div style="margin-bottom:20px">
  <a href="/admin/services" class="btn btn-ghost btn-sm">← Kembali</a>
</div>

<div class="form-card">
  <form action="<?= $service ? '/admin/services/update/'.$service['id'] : '/admin/services/store' ?>" method="POST">
    <?= csrf_field() ?>

    <div class="form-row">
      <div class="form-group">
        <label>Nomor (misal: 01)</label>
        <input type="text" name="number" value="<?= esc($service['number'] ?? '') ?>" placeholder="01" required>
      </div>
      <div class="form-group">
        <label>Urutan Tampil</label>
        <input type="number" name="sort_order" value="<?= $service['sort_order'] ?? 0 ?>" min="0">
      </div>
    </div>

    <div class="form-group">
      <label>Judul Layanan</label>
      <input type="text" name="title" value="<?= esc($service['title'] ?? '') ?>" placeholder="Web Development" required>
    </div>

    <div class="form-group">
      <label>Deskripsi</label>
      <textarea name="desc" placeholder="Deskripsi layanan..."><?= esc($service['desc'] ?? '') ?></textarea>
    </div>

    <div class="form-group">
      <label>Tags (pisah dengan koma)</label>
      <input type="text" name="tags" value="<?= esc($service['tags'] ?? '') ?>" placeholder="React, Laravel, Next.js">
      <div class="form-hint">Contoh: React, Laravel, Next.js</div>
    </div>

    <div class="form-group">
      <label>Icon SVG</label>
      <textarea name="icon" placeholder="Paste kode SVG icon di sini..."><?= $service['icon'] ?? '' ?></textarea>
      <div class="form-hint">Paste kode SVG. Contoh dari heroicons.com atau tabler-icons.io</div>
    </div>

    <div class="form-actions">
      <button type="submit" class="btn btn-primary"><?= $service ? 'Simpan Perubahan' : 'Tambah Layanan' ?></button>
      <a href="/admin/services" class="btn btn-ghost">Batal</a>
    </div>
  </form>
</div>

<?= $this->endSection() ?>