<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>ABP.DEV — Login Admin</title>
<link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Space+Mono:wght@400;700&family=DM+Sans:wght@400;500&display=swap" rel="stylesheet">
<style>
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0;}
:root{--bg:#08080F;--bg2:#0D0D1A;--border:rgba(0,240,255,0.1);--accent:#00F0FF;--text:#E8F0FF;--muted:#7A8AAA;--red:#FF2D55;--mono:'Space Mono',monospace;--body:'DM Sans',sans-serif;}
body{background:var(--bg);color:var(--text);font-family:var(--body);min-height:100vh;display:flex;align-items:center;justify-content:center;
  background-image:radial-gradient(ellipse 600px 600px at 0% 0%,rgba(0,240,255,0.04) 0%,transparent 60%),radial-gradient(ellipse 400px 400px at 100% 100%,rgba(255,45,85,0.03) 0%,transparent 60%);}
.login-box{width:100%;max-width:400px;padding:0 20px;}
.login-logo{font-family:'Bebas Neue',sans-serif;font-size:32px;color:var(--accent);letter-spacing:0.06em;margin-bottom:4px;}
.login-sub{font-family:var(--mono);font-size:11px;color:var(--muted);letter-spacing:0.12em;margin-bottom:36px;}
.login-card{background:var(--bg2);border:1px solid var(--border);border-radius:14px;padding:32px;}
.form-group{margin-bottom:18px;}
.form-group label{display:block;font-family:var(--mono);font-size:10px;letter-spacing:0.12em;color:var(--muted);text-transform:uppercase;margin-bottom:8px;}
.form-group input{width:100%;background:rgba(0,240,255,0.03);border:1px solid var(--border);border-radius:6px;padding:12px 14px;font-family:var(--body);font-size:14px;color:var(--text);outline:none;transition:border-color 0.2s,box-shadow 0.2s;}
.form-group input:focus{border-color:var(--accent);box-shadow:0 0 0 1px rgba(0,240,255,0.15);}
.btn-login{width:100%;background:var(--accent);color:#08080F;font-family:var(--mono);font-size:12px;font-weight:700;letter-spacing:0.1em;padding:13px;border:none;border-radius:6px;cursor:pointer;transition:filter 0.2s;margin-top:8px;}
.btn-login:hover{filter:brightness(1.1);}
.alert-error{background:rgba(255,45,85,0.08);border:1px solid rgba(255,45,85,0.25);color:var(--red);padding:10px 14px;border-radius:6px;font-size:13px;margin-bottom:18px;font-family:var(--mono);}
</style>
</head>
<body>
<div class="login-box">
  <div class="login-logo">ABP.DEV</div>
  <div class="login-sub">// ADMIN PANEL</div>

  <div class="login-card">
    <?php if (session()->getFlashdata('error')): ?>
      <div class="alert-error"><?= session()->getFlashdata('error') ?></div>
    <?php endif; ?>

    <form action="/admin/login" method="POST">
      <?= csrf_field() ?>
      <div class="form-group">
        <label>Email</label>
        <input type="email" name="email" placeholder="admin@abp.dev" required autofocus>
      </div>
      <div class="form-group">
        <label>Password</label>
        <input type="password" name="password" placeholder="••••••••" required>
      </div>
      <button type="submit" class="btn-login">MASUK →</button>
    </form>
  </div>
</div>
</body>
</html>