<?= $this->extend('admin/layout') ?>
<?= $this->section('title') ?>Layanan<?= $this->endSection() ?>
<?= $this->section('content') ?>

<div class="table-wrap">
  <div class="table-head">
    <h3>Daftar Layanan</h3>
    <a href="/admin/services/create" class="btn btn-primary">+ Tambah Layanan</a>
  </div>
  <?php if (empty($services)): ?>
    <div class="empty-state"><svg viewBox="0 0 24 24"><polyline points="16 18 22 12 16 6"/><polyline points="8 6 2 12 8 18"/></svg><p>Belum ada layanan</p></div>
  <?php else: ?>
  <table>
    <thead><tr><th>#</th><th>Judul</th><th>Tags</th><th>Urutan</th><th>Aksi</th></tr></thead>
    <tbody>
      <?php foreach ($services as $s): ?>
      <tr>
        <td style="font-family:var(--mono);color:var(--muted)"><?= esc($s['number']) ?></td>
        <td><?= esc($s['title']) ?></td>
        <td style="font-size:12px;color:var(--muted)"><?= esc($s['tags']) ?></td>
        <td style="font-family:var(--mono)"><?= $s['sort_order'] ?></td>
        <td>
          <div style="display:flex;gap:8px">
            <a href="/admin/services/edit/<?= $s['id'] ?>" class="btn btn-ghost btn-sm">Edit</a>
            <a href="/admin/services/delete/<?= $s['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Hapus layanan ini?')">Hapus</a>
          </div>
        </td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
  <?php endif; ?>
</div>

<?= $this->endSection() ?>