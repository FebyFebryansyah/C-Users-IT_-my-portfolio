<?= $this->extend('admin/layout') ?>
<?= $this->section('title') ?>Pengalaman<?= $this->endSection() ?>
<?= $this->section('content') ?>

<div class="table-wrap">
  <div class="table-head">
    <h3>Rekam Jejak</h3>
    <a href="/admin/experiences/create" class="btn btn-primary">+ Tambah Pengalaman</a>
  </div>
  <?php if (empty($experiences)): ?>
    <div class="empty-state"><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg><p>Belum ada pengalaman</p></div>
  <?php else: ?>
  <table>
    <thead><tr><th>Perusahaan</th><th>Posisi</th><th>Periode</th><th>Urutan</th><th>Aksi</th></tr></thead>
    <tbody>
      <?php foreach ($experiences as $e): ?>
      <tr>
        <td><span class="badge badge-cyan"><?= esc($e['company']) ?></span></td>
        <td><?= esc($e['role']) ?></td>
        <td style="font-family:var(--mono);font-size:11px;color:var(--muted)"><?= esc($e['from']) ?> → <?= esc($e['to']) ?></td>
        <td style="font-family:var(--mono)"><?= $e['sort_order'] ?></td>
        <td>
          <div style="display:flex;gap:8px">
            <a href="/admin/experiences/edit/<?= $e['id'] ?>" class="btn btn-ghost btn-sm">Edit</a>
            <a href="/admin/experiences/delete/<?= $e['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Hapus pengalaman ini?')">Hapus</a>
          </div>
        </td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
  <?php endif; ?>
</div>

<?= $this->endSection() ?>
