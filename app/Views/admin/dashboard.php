<?= $this->extend('admin/layout') ?>
<?= $this->section('title') ?>Dashboard<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="stat-cards">
  <div class="stat-card">
    <div class="stat-num"><?= $total_services ?></div>
    <div class="stat-label">Layanan</div>
  </div>
  <div class="stat-card">
    <div class="stat-num"><?= $total_works ?></div>
    <div class="stat-label">Portfolio</div>
  </div>
  <div class="stat-card">
    <div class="stat-num"><?= $total_experiences ?></div>
    <div class="stat-label">Pengalaman</div>
  </div>
  <div class="stat-card">
    <div class="stat-num" style="color:<?= $unread_messages > 0 ? 'var(--red)' : 'var(--accent)' ?>"><?= $unread_messages ?></div>
    <div class="stat-label">Pesan Belum Dibaca</div>
  </div>
</div>

<div class="table-wrap">
  <div class="table-head">
    <h3>Pesan Terbaru</h3>
    <a href="/admin/messages" class="btn btn-ghost btn-sm">Lihat Semua</a>
  </div>

  <?php if (empty($recent_messages)): ?>
    <div class="empty-state">
      <svg viewBox="0 0 24 24"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
      <p>Belum ada pesan masuk</p>
    </div>
  <?php else: ?>
    <table>
      <thead>
        <tr>
          <th>Dari</th>
          <th>Subjek</th>
          <th>Waktu</th>
          <th>Status</th>
          <th></th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($recent_messages as $msg): ?>
        <tr>
          <td>
            <div style="font-weight:500"><?= esc($msg['name']) ?></div>
            <div style="font-size:11px;color:var(--muted)"><?= esc($msg['email']) ?></div>
          </td>
          <td><?= esc($msg['subject']) ?></td>
          <td style="font-family:var(--mono);font-size:11px;color:var(--muted)"><?= date('d M Y H:i', strtotime($msg['created_at'])) ?></td>
          <td>
            <?php if ($msg['is_read']): ?>
              <span class="badge badge-cyan">Dibaca</span>
            <?php else: ?>
              <span class="badge badge-red">Baru</span>
            <?php endif; ?>
          </td>
          <td><a href="/admin/messages/show/<?= $msg['id'] ?>" class="btn btn-ghost btn-sm">Buka</a></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  <?php endif; ?>
</div>

<?= $this->endSection() ?>