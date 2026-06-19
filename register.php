<?php
session_start();
if (isset($_SESSION['id_user'])) {
    header("Location: dashboard.php");
    exit;
}

require_once 'koneksi.php';
require_once 'user.php';

$error = $success = '';
if (isset($_POST['register'])) {
    $nama     = trim($_POST['nama'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($nama) || empty($username) || empty($password)) {
        $error = "Semua kolom wajib diisi!";
    } elseif (strlen($password) < 6) {
        $error = "Password minimal 6 karakter!";
    } else {
        $userObj = new User($conn);
        $hasil   = $userObj->register($nama, $username, $password);
        if ($hasil === true) {
            $success = "Akun berhasil dibuat! Silakan login.";
        } else {
            $error = $hasil;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar — Manajemen Tugas</title>
    <link href="https://fonts.googleapis.com/css2?family=Sora:wght@300;400;600;700&family=DM+Sans:wght@400;500&display=swap" rel="stylesheet">
    <style>
        :root {
            --blue:    #2563eb;
            --blue-lt: #3b82f6;
            --navy:    #354873;
            --muted:   #64748b;
            --border:  rgba(255,255,255,0.08);
            --glass:   rgba(255,255,255,0.04);
            --gold:    #f59e0b;
        }
        * { margin:0; padding:0; box-sizing:border-box; }
        body {
            font-family:'DM Sans',sans-serif;
            background: var(--navy);
            min-height:100vh;
            display:flex; align-items:center; justify-content:center;
            overflow:hidden;
        }
        .mesh {
            position:fixed; inset:0; z-index:0;
            background:
                radial-gradient(ellipse 70% 55% at 80% 10%, rgba(245,158,11,0.15) 0%, transparent 60%),
                radial-gradient(ellipse 60% 50% at 20% 80%, rgba(37,99,235,0.22) 0%, transparent 55%);
            animation: shift 10s ease-in-out infinite alternate;
        }
        @keyframes shift { from{transform:scale(1)} to{transform:scale(1.06) rotate(-1.5deg)} }
        .card {
            position:relative; z-index:1;
            background:var(--glass);
            border:1px solid var(--border);
            backdrop-filter:blur(24px);
            border-radius:24px;
            padding:48px 40px;
            width:100%; max-width:420px;
            box-shadow:0 40px 80px rgba(0,0,0,0.5), inset 0 1px 0 rgba(255,255,255,0.07);
            animation:fadeUp .6s cubic-bezier(.22,1,.36,1) both;
        }
        @keyframes fadeUp { from{opacity:0;transform:translateY(30px)} to{opacity:1;transform:translateY(0)} }
        .logo-wrap { display:flex; align-items:center; gap:14px; margin-bottom:32px; }
        .logo-circle {
            width:48px; height:48px; border-radius:14px;
            background:linear-gradient(135deg,var(--gold),var(--blue));
            display:flex; align-items:center; justify-content:center;
            font-size:22px; flex-shrink:0;
            box-shadow:0 4px 16px rgba(245,158,11,0.3);
        }
        .logo-text strong { display:block; font-family:'Sora',sans-serif; font-size:1rem; font-weight:700; color:white; }
        .logo-text span { font-size:.78rem; color:var(--muted); }
        h1 { font-family:'Sora',sans-serif; font-size:1.6rem; font-weight:700; color:white; margin-bottom:6px; }
        .subtitle { color:var(--muted); font-size:.88rem; margin-bottom:28px; }
        .alert-error {
            background:rgba(239,68,68,.12); border:1px solid rgba(239,68,68,.3);
            color:#fca5a5; border-radius:10px; padding:12px 16px;
            font-size:.85rem; margin-bottom:18px;
        }
        .alert-success {
            background:rgba(34,197,94,.12); border:1px solid rgba(34,197,94,.3);
            color:#86efac; border-radius:10px; padding:12px 16px;
            font-size:.85rem; margin-bottom:18px;
        }
        .field { margin-bottom:16px; }
        label { display:block; font-size:.82rem; font-weight:500; color:#94a3b8; margin-bottom:8px; letter-spacing:.3px; text-transform:uppercase; }
        .input-wrap { position:relative; }
        input[type=text], input[type=password] {
            width:100%; background:rgba(255,255,255,.05);
            border:1px solid rgba(255,255,255,.1); border-radius:12px;
            padding:13px 16px; color:white;
            font-family:inherit; font-size:.95rem; outline:none;
            transition:border-color .2s, background .2s;
        }
        input:focus { border-color:var(--blue-lt); background:rgba(59,130,246,.08); }
        input::placeholder { color:#475569; }
        .eye-btn { position:absolute; right:14px; top:50%; transform:translateY(-50%); background:none; border:none; cursor:pointer; color:#475569; font-size:1rem; transition:color .2s; }
        .eye-btn:hover { color:#94a3b8; }
        .strength-bar { height:3px; border-radius:2px; margin-top:6px; transition:all .3s; background:#1e293b; }
        .strength-text { font-size:.75rem; margin-top:4px; }
        .btn-register {
            width:100%; padding:14px;
            background:linear-gradient(135deg,var(--gold) 0%,#f97316 100%);
            border:none; border-radius:12px;
            color:white; font-family:'Sora',sans-serif; font-size:.95rem; font-weight:600;
            cursor:pointer; margin-top:8px;
            transition:transform .2s, box-shadow .2s;
            box-shadow:0 4px 20px rgba(245,158,11,.35);
        }
        .btn-register:hover { transform:translateY(-2px); box-shadow:0 8px 28px rgba(245,158,11,.45); }
        .footer-link { text-align:center; margin-top:24px; font-size:.85rem; color:var(--muted); }
        .footer-link a { color:var(--blue-lt); text-decoration:none; font-weight:600; }
        .footer-link a:hover { text-decoration:underline; }
    </style>
</head>
<body>
<div class="mesh"></div>

<div class="card">
    <div class="logo-wrap">
        <div class="logo-circle">✏️</div>
        <div class="logo-text">
            <strong>SMK Wikrama</strong>
            <span>Garut — Sistem Tugas</span>
        </div>
    </div>

    <h1>Buat Akun Baru</h1>
    <p class="subtitle">Daftar dan mulai kelola tugasmu</p>

    <?php if ($error): ?>
    <div class="alert-error">⚠️ <?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <?php if ($success): ?>
    <div class="alert-success">✅ <?= htmlspecialchars($success) ?> <a href="login.php" style="color:#4ade80;">Login →</a></div>
    <?php endif; ?>

    <form method="POST" autocomplete="off">
        <div class="field">
            <label>Nama Lengkap</label>
            <input type="text" name="nama" placeholder="Nama lengkap kamu..." required
                   value="<?= htmlspecialchars($_POST['nama'] ?? '') ?>">
        </div>
        <div class="field">
            <label>Username</label>
            <input type="text" name="username" placeholder="Pilih username unik..." required
                   value="<?= htmlspecialchars($_POST['username'] ?? '') ?>">
        </div>
        <div class="field">
            <label>Password</label>
            <div class="input-wrap">
                <input type="password" id="pass" name="password" placeholder="Min. 6 karakter..." required
                       oninput="checkStrength(this.value)">
                <button type="button" class="eye-btn" onclick="togglePass()">👁️</button>
            </div>
            <div class="strength-bar" id="sbar"></div>
            <div class="strength-text" id="stext"></div>
        </div>
        <button type="submit" name="register" class="btn-register">Daftar Sekarang →</button>
    </form>

    <p class="footer-link">Sudah punya akun? <a href="login.php">Masuk di sini</a></p>
</div>

<script>
function togglePass() {
    const p = document.getElementById('pass');
    p.type = p.type === 'password' ? 'text' : 'password';
}
function checkStrength(v) {
    const bar = document.getElementById('sbar');
    const txt = document.getElementById('stext');
    if (!v) { bar.style.width='0'; txt.innerText=''; return; }
    if (v.length < 6)       { bar.style.background='#ef4444'; bar.style.width='33%'; txt.style.color='#fca5a5'; txt.innerText='Lemah ❌'; }
    else if (v.length < 10) { bar.style.background='#f59e0b'; bar.style.width='66%'; txt.style.color='#fde68a'; txt.innerText='Sedang ⚠️'; }
    else                    { bar.style.background='#22c55e'; bar.style.width='100%'; txt.style.color='#86efac'; txt.innerText='Kuat ✅'; }
}
</script>
</body>
</html>
