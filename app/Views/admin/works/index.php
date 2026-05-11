<?= $this->extend('admin/layout') ?>
<?= $this->section('title') ?>Portfolio<?= $this->endSection() ?>
<?= $this->section('content') ?>

<div class="table-wrap">
  <div class="table-head">
    <h3>Daftar Portfolio</h3>
    <a href="/admin/works/create" class="btn btn-primary">+ Tambah Portfolio</a>
  </div>
  <?php if (empty($works)): ?>
    <div class="empty-state"><svg viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="2"/><path d="M3 9h18M9 21V9"/></svg><p>Belum ada portfolio</p></div>
  <?php else: ?>
  <table>
    <thead><tr><th>Gambar</th><th>Judul</th><th>Kategori</th><th>Tahun</th><th>Urutan</th><th>Aksi</th></tr></thead>
    <tbody>
      <?php foreach ($works as $w): ?>
      <tr>
        <td>
          <?php if ($w['image']): ?>
            <img src="<?= base_url($w['image']) ?>" class="td-img" alt="">
          <?php else: ?>
            <div class="td-img" style="display:flex;align-items:center;justify-content:center;font-size:10px;color:var(--muted)">No img</div>
          <?php endif; ?>
        </td>
        <td><?= esc($w['title']) ?></td>
        <td><span class="badge badge-cyan"><?= esc($w['category']) ?></span></td>
        <td style="font-family:var(--mono)"><?= esc($w['year']) ?></td>
        <td style="font-family:var(--mono)"><?= $w['sort_order'] ?></td>
        <td>
          <div style="display:flex;gap:8px">
            <a href="/admin/works/edit/<?= $w['id'] ?>" class="btn btn-ghost btn-sm">Edit</a>
            <a href="/admin/works/delete/<?= $w['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Hapus portfolio ini?')">Hapus</a>
          </div>
        </td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
  <?php endif; ?>
</div>

<?= $this->endSection() ?>
