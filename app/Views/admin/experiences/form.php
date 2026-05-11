<?= $this->extend('admin/layout') ?>
<?= $this->section('title') ?><?= $experience ? 'Edit' : 'Tambah' ?> Pengalaman<?= $this->endSection() ?>
<?= $this->section('content') ?>

<div style="margin-bottom:20px">
  <a href="/admin/experiences" class="btn btn-ghost btn-sm">← Kembali</a>
</div>

<div class="form-card">
  <form action="<?= $experience ? '/admin/experiences/update/'.$experience['id'] : '/admin/experiences/store' ?>" method="POST">
    <?= csrf_field() ?>

    <div class="form-row">
      <div class="form-group">
        <label>Nama Perusahaan</label>
        <input type="text" name="company" value="<?= esc($experience['company'] ?? '') ?>" placeholder="PT. Example" required>
      </div>
      <div class="form-group">
        <label>Posisi / Jabatan</label>
        <input type="text" name="role" value="<?= esc($experience['role'] ?? '') ?>" placeholder="Full Stack Developer" required>
      </div>
    </div>

    <div class="form-row">
      <div class="form-group">
        <label>Dari (tahun/bulan)</label>
        <input type="text" name="from" value="<?= esc($experience['from'] ?? '') ?>" placeholder="Jan 2022">
      </div>
      <div class="form-group">
        <label>Sampai</label>
        <input type="text" name="to" value="<?= esc($experience['to'] ?? '') ?>" placeholder="Des 2023 atau Sekarang">
      </div>
    </div>

    <div class="form-group">
      <label>Deskripsi</label>
      <textarea name="desc" placeholder="Deskripsi pekerjaan dan pencapaian..."><?= esc($experience['desc'] ?? '') ?></textarea>
    </div>

    <div class="form-group">
      <label>Tags Teknologi (pisah koma)</label>
      <input type="text" name="tags" value="<?= esc($experience['tags'] ?? '') ?>" placeholder="Laravel, React, MySQL">
    </div>

    <div class="form-group">
      <label>Urutan Tampil</label>
      <input type="number" name="sort_order" value="<?= $experience['sort_order'] ?? 0 ?>" min="0">
    </div>

    <div class="form-actions">
      <button type="submit" class="btn btn-primary"><?= $experience ? 'Simpan Perubahan' : 'Tambah Pengalaman' ?></button>
      <a href="/admin/experiences" class="btn btn-ghost">Batal</a>
    </div>
  </form>
</div>

<?= $this->endSection() ?>
