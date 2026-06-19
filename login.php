<?php
session_start();
if (isset($_SESSION['id_user'])) {
    header("Location: dashboard.php");
    exit;
}

require_once 'koneksi.php';
require_once 'user.php';

$error = '';
if (isset($_POST['login'])) {
    $userObj = new User($conn);
    $hasil   = $userObj->login($_POST['username'], $_POST['password']);
    if ($hasil === true) {
        header("Location: dashboard.php");
        exit;
    } else {
        $error = $hasil;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — Manajemen Tugas</title>
    <link href="https://fonts.googleapis.com/css2?family=Sora:wght@300;400;600;700&family=DM+Sans:wght@400;500&display=swap" rel="stylesheet">
    <style>
        :root {
            --blue:    #2563eb;
            --blue-lt: #3b82f6;
            --navy:    #3d507b;
            --slate:   #1e293b;
            --muted:   #64748b;
            --border:  rgba(255,255,255,0.08);
            --glass:   rgba(255,255,255,0.04);
            --gold:    #f59e0b;
        }
        * { margin:0; padding:0; box-sizing:border-box; }
        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--navy);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }

        /* animated bg mesh */
        .mesh {
            position: fixed; inset: 0; z-index: 0;
            background:
                radial-gradient(ellipse 80% 60% at 20% 10%, rgba(37,99,235,0.25) 0%, transparent 60%),
                radial-gradient(ellipse 60% 50% at 80% 80%, rgba(245,158,11,0.12) 0%, transparent 55%),
                radial-gradient(ellipse 50% 40% at 60% 20%, rgba(59,130,246,0.15) 0%, transparent 50%);
            animation: shift 10s ease-in-out infinite alternate;
        }
        @keyframes shift {
            from { transform: scale(1) rotate(0deg); }
            to   { transform: scale(1.08) rotate(2deg); }
        }

        .card {
            position: relative; z-index: 1;
            background: var(--glass);
            border: 1px solid var(--border);
            backdrop-filter: blur(24px);
            border-radius: 24px;
            padding: 48px 40px;
            width: 100%; max-width: 420px;
            box-shadow: 0 40px 80px rgba(0,0,0,0.5), inset 0 1px 0 rgba(255,255,255,0.07);
            animation: fadeUp 0.6s cubic-bezier(.22,1,.36,1) both;
        }
        @keyframes fadeUp {
            from { opacity:0; transform:translateY(30px); }
            to   { opacity:1; transform:translateY(0); }
        }

        .logo-wrap {
            display: flex; align-items: center; gap: 14px;
            margin-bottom: 32px;
        }
        .logo-circle {
            width: 48px; height: 48px; border-radius: 14px;
            background: linear-gradient(135deg, var(--blue), var(--gold));
            display: flex; align-items: center; justify-content: center;
            font-size: 22px; flex-shrink: 0;
            box-shadow: 0 4px 16px rgba(37,99,235,0.4);
        }
        .logo-text { color: white; }
        .logo-text strong { display:block; font-family:'Sora',sans-serif; font-size:1rem; font-weight:700; }
        .logo-text span { font-size:0.78rem; color: var(--muted); }

        h1 { font-family:'Sora',sans-serif; font-size:1.6rem; font-weight:700; color:white; margin-bottom:6px; }
        .subtitle { color: var(--muted); font-size:0.88rem; margin-bottom:32px; }

        .alert-error {
            background: rgba(239,68,68,0.12);
            border: 1px solid rgba(239,68,68,0.3);
            color: #fca5a5;
            border-radius: 10px;
            padding: 12px 16px;
            font-size: 0.85rem;
            margin-bottom: 20px;
            display: flex; align-items: center; gap: 8px;
        }

        .field { margin-bottom: 18px; }
        label { display:block; font-size:0.82rem; font-weight:500; color:black; margin-bottom:8px; letter-spacing:.3px; text-transform:uppercase; }
        .input-wrap { position: relative; }
        input[type=text], input[type=password] {
            width: 100%;
            background: rgba(255,255,255,0.05);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 12px;
            padding: 13px 16px;
            color: black;
            font-family: inherit; font-size: 0.95rem;
            outline: none;
            transition: border-color .2s, background .2s;
        }
        input:focus {
            border-color: var(--blue-lt);
            background: rgba(59,130,246,0.08);
        }
        input::placeholder { color: #475569; }
        .eye-btn {
            position: absolute; right: 14px; top: 50%; transform: translateY(-50%);
            background: none; border: none; cursor: pointer; color: #475569;
            font-size: 1rem; transition: color .2s;
        }
        .eye-btn:hover { color: #94a3b8; }

        .btn-login {
            width: 100%; padding: 14px;
            background: linear-gradient(135deg, var(--blue) 0%, var(--blue-lt) 100%);
            border: none; border-radius: 12px;
            color: white; font-family:'Sora',sans-serif; font-size:0.95rem; font-weight:600;
            cursor: pointer; margin-top: 8px;
            transition: transform .2s, box-shadow .2s;
            box-shadow: 0 4px 20px rgba(37,99,235,0.35);
        }
        .btn-login:hover { transform: translateY(-2px); box-shadow: 0 8px 28px rgba(37,99,235,0.5); }
        .btn-login:active { transform: translateY(0); }

        .footer-link { text-align:center; margin-top:24px; font-size:0.85rem; color:var(--muted); }
        .footer-link a { color: var(--blue-lt); text-decoration:none; font-weight:600; }
        .footer-link a:hover { text-decoration: underline; }
    </style>
</head>
<body>
<div class="mesh"></div>

<div class="card">
    <div class="logo-wrap">
        <div class="logo-circle">📚</div>
        <div class="logo-text">
            <strong>SMK Wikrama</strong>
            <span>Garut — Sistem Tugas</span>
        </div>
    </div>

    <h1>Selamat Datang</h1>
    <p class="subtitle">Masuk untuk mengelola tugas kamu</p>

    <?php if ($error): ?>
    <div class="alert-error">⚠️ <?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST" autocomplete="off">
        <div class="field">
            <label>Username</label>
            <input type="text" name="username" placeholder="Masukkan username..." required autofocus
                   value="<?= htmlspecialchars($_POST['username'] ?? '') ?>">
        </div>
        <div class="field">
            <label>Password</label>
            <div class="input-wrap">
                <input type="password" id="pass" name="password" placeholder="Masukkan password..." required>
                <button type="button" class="eye-btn" onclick="togglePass()">👁️</button>
            </div>
        </div>
        <button type="submit" name="login" class="btn-login">Masuk Sekarang →</button>
    </form>

    <p class="footer-link">Belum punya akun? <a href="register.php">Daftar di sini</a></p>
</div>

<script>
function togglePass() {
    const p = document.getElementById('pass');
    p.type = p.type === 'password' ? 'text' : 'password';
}
</script>
</body>
</html>
