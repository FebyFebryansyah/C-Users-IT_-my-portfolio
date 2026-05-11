<?= $this->extend('admin/layout') ?>
<?= $this->section('title') ?>Pesan Masuk<?= $this->endSection() ?>
<?= $this->section('content') ?>

<?php if (empty($messages)): ?>
  <div class="table-wrap">
    <div class="empty-state"><svg viewBox="0 0 24 24"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg><p>Belum ada pesan masuk</p></div>
  </div>
<?php else: ?>
  <?php foreach ($messages as $msg): ?>
  <div class="msg-card <?= !$msg['is_read'] ? 'unread' : '' ?>">
    <div class="msg-header">
      <div>
        <div class="msg-from">
          <?= esc($msg['name']) ?>
          <span><?= esc($msg['email']) ?></span>
          <?php if (!$msg['is_read']): ?><span class="badge badge-red" style="margin-left:8px">Baru</span><?php endif; ?>
        </div>
      </div>
      <div class="msg-date"><?= date('d M Y · H:i', strtotime($msg['created_at'])) ?></div>
    </div>
    <div class="msg-subject"><?= esc($msg['subject']) ?></div>
    <div class="msg-preview"><?= esc($msg['message']) ?></div>
    <div style="display:flex;gap:8px;margin-top:14px">
      <a href="/admin/messages/show/<?= $msg['id'] ?>" class="btn btn-ghost btn-sm">Buka Pesan</a>
      <a href="/admin/messages/delete/<?= $msg['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Hapus pesan ini?')">Hapus</a>
    </div>
  </div>
  <?php endforeach; ?>
<?php endif; ?>

<?= $this->endSection() ?>
