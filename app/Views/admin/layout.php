<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>ABP.DEV — Admin <?= $this->renderSection('title') ?></title>
<link href="https://fonts.googleapis.com/css2?family=Space+Mono:wght@400;700&family=DM+Sans:wght@300;400;500&family=Bebas+Neue&display=swap" rel="stylesheet">
<style>
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0;}
:root{
  --bg:#08080F;--bg2:#0D0D1A;--bg3:#12122A;
  --border:rgba(0,240,255,0.1);--border-h:rgba(0,240,255,0.4);
  --text:#E8F0FF;--muted:#7A8AAA;
  --accent:#00F0FF;--accent-dim:rgba(0,240,255,0.08);
  --red:#FF2D55;--green:#00FF9F;--gold:#F5C518;
  --mono:'Space Mono',monospace;--body:'DM Sans',sans-serif;
  --sidebar:240px;
}
html,body{height:100%;background:var(--bg);color:var(--text);font-family:var(--body);font-size:15px;line-height:1.6;}
a{text-decoration:none;color:inherit;}

/* LAYOUT */
.admin-wrap{display:flex;min-height:100vh;}

/* SIDEBAR */
.sidebar{
  width:var(--sidebar);flex-shrink:0;
  background:var(--bg2);border-right:1px solid var(--border);
  display:flex;flex-direction:column;
  position:fixed;top:0;left:0;bottom:0;z-index:50;
}
.sidebar-logo{
  padding:24px 20px;
  font-family:'Bebas Neue',sans-serif;font-size:22px;
  color:var(--accent);letter-spacing:0.06em;
  border-bottom:1px solid var(--border);
}
.sidebar-logo span{color:var(--text);opacity:0.4;font-size:11px;font-family:var(--mono);display:block;letter-spacing:0.1em;margin-top:2px;}
.sidebar-nav{flex:1;padding:16px 0;overflow-y:auto;}
.nav-section{font-family:var(--mono);font-size:9px;letter-spacing:0.2em;color:var(--muted);text-transform:uppercase;padding:12px 20px 6px;}
.nav-item{
  display:flex;align-items:center;gap:10px;
  padding:10px 20px;
  font-size:13px;color:var(--muted);
  transition:color 0.2s,background 0.2s;
  position:relative;
}
.nav-item:hover,.nav-item.active{color:var(--text);background:var(--accent-dim);}
.nav-item.active::before{content:'';position:absolute;left:0;top:0;bottom:0;width:2px;background:var(--accent);}
.nav-item svg{width:16px;height:16px;stroke:currentColor;fill:none;stroke-width:1.5;flex-shrink:0;}
.nav-badge{margin-left:auto;background:var(--red);color:#fff;font-family:var(--mono);font-size:9px;padding:2px 7px;border-radius:10px;}
.sidebar-footer{padding:16px 20px;border-top:1px solid var(--border);}
.sidebar-user{font-size:12px;color:var(--muted);}
.sidebar-user strong{display:block;color:var(--text);margin-bottom:2px;}
.btn-logout{display:inline-flex;align-items:center;gap:6px;margin-top:10px;font-family:var(--mono);font-size:11px;color:var(--red);opacity:0.7;transition:opacity 0.2s;}
.btn-logout:hover{opacity:1;}

/* MAIN */
.main{margin-left:var(--sidebar);flex:1;display:flex;flex-direction:column;}
.topbar{
  height:60px;display:flex;align-items:center;justify-content:space-between;
  padding:0 32px;
  background:rgba(8,8,15,0.8);backdrop-filter:blur(12px);
  border-bottom:1px solid var(--border);
  position:sticky;top:0;z-index:40;
}
.topbar-title{font-family:'Bebas Neue',sans-serif;font-size:20px;letter-spacing:0.05em;}
.page-content{padding:32px;flex:1;}

/* CARDS */
.stat-cards{display:grid;grid-template-columns:repeat(4,1fr);gap:16px;margin-bottom:32px;}
.stat-card{
  background:var(--bg2);border:1px solid var(--border);border-radius:12px;
  padding:20px 24px;transition:border-color 0.3s;
}
.stat-card:hover{border-color:var(--border-h);}
.stat-num{font-family:'Bebas Neue',sans-serif;font-size:40px;color:var(--accent);line-height:1;}
.stat-label{font-family:var(--mono);font-size:10px;letter-spacing:0.12em;color:var(--muted);text-transform:uppercase;margin-top:4px;}

/* TABLE */
.table-wrap{background:var(--bg2);border:1px solid var(--border);border-radius:12px;overflow:hidden;}
.table-head{display:flex;align-items:center;justify-content:space-between;padding:18px 24px;border-bottom:1px solid var(--border);}
.table-head h3{font-family:'Bebas Neue',sans-serif;font-size:18px;letter-spacing:0.05em;}
table{width:100%;border-collapse:collapse;}
thead tr{background:rgba(0,240,255,0.03);}
th{font-family:var(--mono);font-size:10px;letter-spacing:0.12em;color:var(--muted);text-transform:uppercase;padding:12px 20px;text-align:left;}
td{padding:14px 20px;border-top:1px solid var(--border);font-size:13px;vertical-align:middle;}
tr:hover td{background:var(--accent-dim);}
.td-img{width:56px;height:40px;border-radius:6px;object-fit:cover;background:var(--bg3);}
.badge{display:inline-block;font-family:var(--mono);font-size:10px;padding:3px 10px;border-radius:20px;letter-spacing:0.04em;}
.badge-cyan{background:var(--accent-dim);color:var(--accent);border:1px solid var(--border);}
.badge-red{background:rgba(255,45,85,0.1);color:var(--red);border:1px solid rgba(255,45,85,0.2);}
.badge-green{background:rgba(0,255,159,0.08);color:var(--green);border:1px solid rgba(0,255,159,0.2);}

/* BUTTONS */
.btn{display:inline-flex;align-items:center;gap:8px;padding:9px 18px;border-radius:6px;font-family:var(--mono);font-size:11px;letter-spacing:0.06em;cursor:pointer;border:none;transition:all 0.2s;}
.btn-primary{background:var(--accent);color:#08080F;font-weight:700;}
.btn-primary:hover{filter:brightness(1.1);}
.btn-danger{background:rgba(255,45,85,0.12);color:var(--red);border:1px solid rgba(255,45,85,0.25);}
.btn-danger:hover{background:var(--red);color:#fff;}
.btn-ghost{background:transparent;color:var(--muted);border:1px solid var(--border);}
.btn-ghost:hover{color:var(--text);border-color:var(--border-h);}
.btn-sm{padding:5px 12px;font-size:10px;}

/* FORM */
.form-card{background:var(--bg2);border:1px solid var(--border);border-radius:12px;padding:28px;max-width:680px;}
.form-row{display:grid;grid-template-columns:1fr 1fr;gap:16px;}
.form-group{margin-bottom:18px;}
.form-group label{display:block;font-family:var(--mono);font-size:10px;letter-spacing:0.1em;color:var(--muted);text-transform:uppercase;margin-bottom:8px;}
.form-group input,
.form-group textarea,
.form-group select{
  width:100%;background:rgba(0,240,255,0.03);
  border:1px solid var(--border);border-radius:6px;
  padding:11px 14px;font-family:var(--body);font-size:14px;
  color:var(--text);outline:none;
  transition:border-color 0.2s,box-shadow 0.2s;
}
.form-group input:focus,
.form-group textarea:focus,
.form-group select:focus{border-color:var(--accent);box-shadow:0 0 0 1px rgba(0,240,255,0.15);}
.form-group textarea{min-height:100px;resize:vertical;}
.form-group select option{background:var(--bg2);}
.form-hint{font-size:11px;color:var(--muted);margin-top:5px;}
.form-actions{display:flex;gap:12px;margin-top:24px;}

/* ALERT */
.alert{padding:12px 16px;border-radius:8px;font-size:13px;margin-bottom:20px;font-family:var(--mono);}
.alert-success{background:rgba(0,255,159,0.08);border:1px solid rgba(0,255,159,0.25);color:var(--green);}
.alert-error{background:rgba(255,45,85,0.08);border:1px solid rgba(255,45,85,0.25);color:var(--red);}

/* EMPTY */
.empty-state{text-align:center;padding:60px 20px;color:var(--muted);}
.empty-state svg{width:48px;height:48px;stroke:currentColor;fill:none;stroke-width:1;margin-bottom:16px;opacity:0.4;}

/* MESSAGE CARD */
.msg-card{background:var(--bg2);border:1px solid var(--border);border-radius:12px;padding:24px;margin-bottom:16px;transition:border-color 0.2s;}
.msg-card.unread{border-color:rgba(0,240,255,0.25);}
.msg-card:hover{border-color:var(--border-h);}
.msg-header{display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:10px;}
.msg-from{font-size:14px;font-weight:500;}
.msg-from span{font-family:var(--mono);font-size:11px;color:var(--accent);margin-left:8px;}
.msg-date{font-family:var(--mono);font-size:10px;color:var(--muted);}
.msg-subject{font-size:15px;font-weight:500;margin-bottom:6px;}
.msg-preview{font-size:13px;color:var(--muted);display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;}

@media(max-width:900px){
  .sidebar{transform:translateX(-100%);}
  .main{margin-left:0;}
  .stat-cards{grid-template-columns:1fr 1fr;}
}
@media(max-width:560px){
  .stat-cards{grid-template-columns:1fr;}
  .form-row{grid-template-columns:1fr;}
}
</style>
</head>
<body>
<div class="admin-wrap">

  <!-- SIDEBAR -->
  <aside class="sidebar">
    <div class="sidebar-logo">
      ABP.DEV
      <span>// ADMIN PANEL</span>
    </div>

    <nav class="sidebar-nav">
      <div class="nav-section">Menu</div>

      <a href="/admin/dashboard" class="nav-item <?= (uri_string() === 'admin/dashboard') ? 'active' : '' ?>">
        <svg viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/></svg>
        Dashboard
      </a>

      <div class="nav-section">Konten</div>

      <a href="/admin/services" class="nav-item <?= (strpos(uri_string(),'admin/services') !== false) ? 'active' : '' ?>">
        <svg viewBox="0 0 24 24"><polyline points="16 18 22 12 16 6"/><polyline points="8 6 2 12 8 18"/></svg>
        Layanan
      </a>

      <a href="/admin/works" class="nav-item <?= (strpos(uri_string(),'admin/works') !== false) ? 'active' : '' ?>">
        <svg viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="2"/><path d="M3 9h18M9 21V9"/></svg>
        Portfolio
      </a>

      <a href="/admin/experiences" class="nav-item <?= (strpos(uri_string(),'admin/experiences') !== false) ? 'active' : '' ?>">
        <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
        Pengalaman
      </a>

      <div class="nav-section">Komunikasi</div>

      <a href="/admin/messages" class="nav-item <?= (strpos(uri_string(),'admin/messages') !== false) ? 'active' : '' ?>">
        <svg viewBox="0 0 24 24"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
        Pesan Masuk
        <?php
        $msgModel = new \App\Models\MessageModel();
        $unread = $msgModel->getUnreadCount();
        if ($unread > 0): ?>
          <span class="nav-badge"><?= $unread ?></span>
        <?php endif; ?>
      </a>
    </nav>

    <div class="sidebar-footer">
      <div class="sidebar-user">
        <strong><?= session()->get('admin_name') ?></strong>
        Administrator
      </div>
      <a href="/admin/logout" class="btn-logout">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
        Logout
      </a>
    </div>
  </aside>

  <!-- MAIN -->
  <main class="main">
    <div class="topbar">
      <div class="topbar-title"><?= $this->renderSection('title') ?></div>
      <div style="font-family:var(--mono);font-size:11px;color:var(--muted);"><?= date('d M Y') ?></div>
    </div>
    <div class="page-content">
      <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
      <?php endif; ?>
      <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-error"><?= session()->getFlashdata('error') ?></div>
      <?php endif; ?>
      <?= $this->renderSection('content') ?>
    </div>
  </main>

</div>
</body>
</html>