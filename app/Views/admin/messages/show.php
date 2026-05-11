<?= $this->extend('admin/layout') ?>
<?= $this->section('title') ?>Detail Pesan<?= $this->endSection() ?>
<?= $this->section('content') ?>

<div style="margin-bottom:20px">
  <a href="/admin/messages" class="btn btn-ghost btn-sm">← Kembali</a>
</div>

<div class="form-card" style="max-width:720px">
  <div style="display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:24px;padding-bottom:20px;border-bottom:1px solid var(--border)">
    <div>
      <div style="font-size:18px;font-weight:500;margin-bottom:4px"><?= esc($message['name']) ?></div>
      <div style="font-family:var(--mono);font-size:12px;color:var(--accent)"><?= esc($message['email']) ?></div>
    </div>
    <div style="font-family:var(--mono);font-size:11px;color:var(--muted);text-align:right">
      <?= date('d M Y', strtotime($message['created_at'])) ?><br>
      <?= date('H:i', strtotime($message['created_at'])) ?>
    </div>
  </div>

  <div style="margin-bottom:16px">
    <div style="font-family:var(--mono);font-size:10px;letter-spacing:0.1em;color:var(--muted);text-transform:uppercase;margin-bottom:6px">Subjek</div>
    <div style="font-size:16px;font-weight:500"><?= esc($message['subject']) ?></div>
  </div>

  <?php if ($message['budget']): ?>
  <div style="margin-bottom:16px">
    <div style="font-family:var(--mono);font-size:10px;letter-spacing:0.1em;color:var(--muted);text-transform:uppercase;margin-bottom:6px">Estimasi Budget</div>
    <span class="badge badge-green"><?= esc($message['budget']) ?></span>
  </div>
  <?php endif; ?>

  <div style="margin-bottom:24px">
    <div style="font-family:var(--mono);font-size:10px;letter-spacing:0.1em;color:var(--muted);text-transform:uppercase;margin-bottom:10px">Pesan</div>
    <div style="background:rgba(0,240,255,0.03);border:1px solid var(--border);border-radius:8px;padding:18px;font-size:14px;line-height:1.8;white-space:pre-wrap"><?= esc($message['message']) ?></div>
  </div>

  <div style="display:flex;gap:10px">
    <a href="mailto:<?= esc($message['email']) ?>?subject=Re: <?= esc($message['subject']) ?>" class="btn btn-primary">Balas via Email</a>
    <a href="/admin/messages/delete/<?= $message['id'] ?>" class="btn btn-danger" onclick="return confirm('Hapus pesan ini?')">Hapus</a>
  </div>
</div>

<?= $this->endSection() ?>