<?php
session_start();
if (!isset($_SESSION['id_user'])) {
    header("Location: login.php");
    exit;
}

require_once 'koneksi.php';
require_once 'tugas.php';
date_default_timezone_set('Asia/Jakarta');

$id_user = $_SESSION['id_user'];

// ── ACTIONS ────────────────────────────────────────────────
if (isset($_GET['action'], $_GET['id'])) {
    $id  = (int) $_GET['id'];
    $res = mysqli_query($conn, "SELECT * FROM tugas_user WHERE id_tugas=$id AND id_user=$id_user");
    $row = mysqli_fetch_assoc($res);
    if ($row) {
        $obj = new Tugas($row['id_tugas'], $row['nama_tugas'], $row['status'], $row['deskripsi'], $row['deadline']);
        if ($_GET['action'] === 'toggle') $obj->toggleStatus($conn);
        if ($_GET['action'] === 'hapus')  $obj->hapusTugas($conn);
    }
    header("Location: dashboard.php");
    exit;
}

// ── TAMBAH TUGAS ───────────────────────────────────────────
if (isset($_POST['btn_simpan'])) {
    $nama      = trim($_POST['nama_tugas'] ?? '');
    $deskripsi = trim($_POST['deskripsi'] ?? '');
    $deadline  = $_POST['deadline'] ?? '';
    if (!empty($nama)) {
        Tugas::tambahTugas($conn, $id_user, $nama, $deskripsi, $deadline);
    }
    header("Location: dashboard.php");
    exit;
}

// ── AMBIL DATA ─────────────────────────────────────────────
$daftarTugas = [];
$result = mysqli_query($conn, "SELECT * FROM tugas_user WHERE id_user=$id_user ORDER BY id_tugas DESC");
while ($row = mysqli_fetch_assoc($result)) {
    $daftarTugas[] = new Tugas($row['id_tugas'], $row['nama_tugas'], $row['status'], $row['deskripsi'], $row['deadline']);
}

$total    = count($daftarTugas);
$selesai  = count(array_filter($daftarTugas, fn($t) => $t->status === 'selesai'));
$belum    = $total - $selesai;
$overdue  = count(array_filter($daftarTugas, fn($t) =>
    !empty($t->deadline) && strtotime($t->deadline) < strtotime(date('Y-m-d')) && $t->status !== 'selesai'
));
$persen   = $total > 0 ? round(($selesai / $total) * 100) : 0;

// ── FILTER ────────────────────────────────────────────────
$filter = $_GET['filter'] ?? 'semua';
$tampil = match($filter) {
    'belum'   => array_filter($daftarTugas, fn($t) => $t->status === 'belum'),
    'selesai' => array_filter($daftarTugas, fn($t) => $t->status === 'selesai'),
    default   => $daftarTugas,
};
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard — Manajemen Tugas</title>
    <link href="https://fonts.googleapis.com/css2?family=Sora:wght@300;400;600;700;800&family=DM+Sans:wght@400;500&display=swap" rel="stylesheet">
    <style>
        :root {
            --blue:      #2563eb;
            --blue-lt:   #3b82f6;
            --navy:      #475b88;
            --slate:     #1e293b;
            --card:      #141e2e;
            --border:    rgba(255,255,255,0.07);
            --muted:     #64748b;
            --text:      #e2e8f0;
            --gold:      #f59e0b;
            --green:     #22c55e;
            --red:       #ef4444;
        }
        * { margin:0; padding:0; box-sizing:border-box; }
        body { font-family:'DM Sans',sans-serif; background:var(--navy); color:var(--text); min-height:100vh; }

        /* ── SIDEBAR ── */
        .sidebar {
            position:fixed; top:0; left:0; bottom:0; width:260px;
            background:var(--slate);
            border-right:1px solid var(--border);
            display:flex; flex-direction:column;
            z-index:100;
        }
        .sidebar-logo {
            padding:28px 24px 20px;
            border-bottom:1px solid var(--border);
            display:flex; align-items:center; gap:12px;
        }
        .logo-icon {
            width:42px; height:42px; border-radius:12px;
            background:linear-gradient(135deg,var(--blue),var(--gold));
            display:flex; align-items:center; justify-content:center;
            font-size:20px; flex-shrink:0;
        }
        .logo-info strong { display:block; font-family:'Sora',sans-serif; font-size:.9rem; font-weight:700; color:white; }
        .logo-info small { font-size:.72rem; color:var(--muted); }

        .sidebar-user {
            padding:20px 24px;
            border-bottom:1px solid var(--border);
        }
        .user-avatar {
            width:40px; height:40px; border-radius:50%;
            background:linear-gradient(135deg,var(--blue-lt),var(--gold));
            display:flex; align-items:center; justify-content:center;
            font-family:'Sora',sans-serif; font-weight:700; font-size:1rem; color:white;
            flex-shrink:0;
        }
        .user-info { display:flex; align-items:center; gap:12px; }
        .user-info strong { display:block; font-size:.9rem; color:white; font-weight:600; }
        .user-info span { font-size:.75rem; color:var(--muted); }

        .sidebar-nav { padding:20px 16px; flex:1; }
        .nav-label { font-size:.68rem; font-weight:600; text-transform:uppercase; letter-spacing:.8px; color:var(--muted); padding:0 8px; margin-bottom:8px; }
        .nav-item {
            display:flex; align-items:center; gap:10px;
            padding:10px 14px; border-radius:10px;
            color:#94a3b8; font-size:.88rem; font-weight:500;
            text-decoration:none; margin-bottom:2px;
            transition:background .15s, color .15s;
            cursor:pointer;
        }
        .nav-item:hover { background:rgba(255,255,255,.05); color:white; }
        .nav-item.active { background:rgba(37,99,235,.2); color:var(--blue-lt); }
        .nav-icon { font-size:1rem; width:20px; text-align:center; }

        .sidebar-footer { padding:16px; border-top:1px solid var(--border); }
        .btn-logout {
            display:flex; align-items:center; justify-content:center; gap:8px;
            width:100%; padding:10px;
            background:rgba(239,68,68,.1); border:1px solid rgba(239,68,68,.2);
            border-radius:10px; color:#fca5a5; font-size:.85rem; font-weight:500;
            text-decoration:none; transition:background .2s;
        }
        .btn-logout:hover { background:rgba(239,68,68,.2); }

        /* ── MAIN ── */
        .main { margin-left:260px; padding:32px; min-height:100vh; }

        .page-header { margin-bottom:28px; }
        .page-header h1 { font-family:'Sora',sans-serif; font-size:1.75rem; font-weight:800; color:white; }
        .page-header p { color:var(--muted); font-size:.9rem; margin-top:4px; }

        /* ── STATS ── */
        .stats-grid { display:grid; grid-template-columns:repeat(4,1fr); gap:16px; margin-bottom:28px; }
        .stat-card {
            background:var(--card); border:1px solid var(--border);
            border-radius:16px; padding:20px;
            position:relative; overflow:hidden;
        }
        .stat-card::before {
            content:''; position:absolute; top:0; left:0; right:0; height:3px;
            border-radius:16px 16px 0 0;
        }
        .stat-card.blue::before  { background:var(--blue); }
        .stat-card.green::before { background:var(--green); }
        .stat-card.gold::before  { background:var(--gold); }
        .stat-card.red::before   { background:var(--red); }
        .stat-num { font-family:'Sora',sans-serif; font-size:2rem; font-weight:800; color:white; }
        .stat-label { font-size:.8rem; color:var(--muted); margin-top:4px; }
        .stat-icon { position:absolute; top:16px; right:16px; font-size:1.5rem; opacity:.25; }

        /* ── PROGRESS ── */
        .progress-wrap { background:var(--card); border:1px solid var(--border); border-radius:16px; padding:22px; margin-bottom:28px; }
        .progress-top { display:flex; justify-content:space-between; align-items:center; margin-bottom:12px; }
        .progress-top span { font-size:.9rem; color:var(--muted); }
        .progress-top strong { font-family:'Sora',sans-serif; color:white; }
        .progress-bar-bg { height:10px; background:rgba(255,255,255,.07); border-radius:8px; overflow:hidden; }
        .progress-bar-fill {
            height:100%; border-radius:8px;
            background:linear-gradient(90deg,var(--blue),var(--blue-lt));
            transition:width .6s cubic-bezier(.22,1,.36,1);
        }

        /* ── FORM TAMBAH ── */
        .form-card { background:var(--card); border:1px solid var(--border); border-radius:16px; padding:24px; margin-bottom:28px; }
        .form-card h2 { font-family:'Sora',sans-serif; font-size:1.05rem; font-weight:700; color:white; margin-bottom:18px; }
        .form-row { display:grid; grid-template-columns:1fr 1fr 180px auto; gap:12px; align-items:end; }
        .form-group label { display:block; font-size:.75rem; font-weight:500; color:var(--muted); text-transform:uppercase; letter-spacing:.3px; margin-bottom:6px; }
        .form-group input, .form-group textarea {
            width:100%; background:rgba(255,255,255,.05);
            border:1px solid rgba(255,255,255,.1); border-radius:10px;
            padding:10px 14px; color:white;
            font-family:inherit; font-size:.88rem; outline:none;
            transition:border-color .2s;
        }
        .form-group input:focus, .form-group textarea:focus { border-color:var(--blue-lt); }
        .form-group input::placeholder { color:#475569; }
        .btn-add {
            padding:10px 20px; background:linear-gradient(135deg,var(--blue),var(--blue-lt));
            border:none; border-radius:10px; color:white;
            font-family:'Sora',sans-serif; font-size:.88rem; font-weight:600;
            cursor:pointer; white-space:nowrap;
            transition:transform .2s, box-shadow .2s;
            box-shadow:0 4px 16px rgba(37,99,235,.3);
        }
        .btn-add:hover { transform:translateY(-1px); box-shadow:0 6px 20px rgba(37,99,235,.45); }

        /* ── FILTER TABS ── */
        .filter-tabs { display:flex; gap:8px; margin-bottom:16px; }
        .tab {
            padding:7px 18px; border-radius:8px;
            font-size:.82rem; font-weight:600; cursor:pointer;
            text-decoration:none; color:var(--muted);
            background:var(--card); border:1px solid var(--border);
            transition:background .15s, color .15s, border-color .15s;
        }
        .tab:hover { background:rgba(255,255,255,.07); color:white; }
        .tab.active { background:rgba(37,99,235,.2); color:var(--blue-lt); border-color:rgba(37,99,235,.4); }

        /* ── TASK LIST ── */
        .task-list { display:flex; flex-direction:column; gap:10px; }
        .task-item {
            background:var(--card); border:1px solid var(--border);
            border-radius:14px; padding:16px 20px;
            display:flex; align-items:center; gap:16px;
            transition:border-color .2s, transform .15s;
            animation:slideIn .3s ease both;
        }
        @keyframes slideIn { from{opacity:0;transform:translateX(-10px)} to{opacity:1;transform:translateX(0)} }
        .task-item:hover { border-color:rgba(59,130,246,.3); transform:translateX(2px); }
        .task-item.selesai { opacity:.6; }

        .check-btn {
            width:28px; height:28px; border-radius:50%; flex-shrink:0;
            border:2px solid rgba(255,255,255,.2); background:none;
            cursor:pointer; display:flex; align-items:center; justify-content:center;
            font-size:.8rem; transition:all .2s;
        }
        .check-btn:hover { border-color:var(--blue-lt); background:rgba(59,130,246,.15); }
        .check-btn.done { background:var(--green); border-color:var(--green); }

        .task-body { flex:1; min-width:0; }
        .task-name {
            font-weight:600; color:white; font-size:.95rem;
            white-space:nowrap; overflow:hidden; text-overflow:ellipsis;
        }
        .task-item.selesai .task-name { text-decoration:line-through; color:var(--muted); }
        .task-desc { font-size:.8rem; color:var(--muted); margin-top:2px; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; }

        .task-meta { display:flex; align-items:center; gap:10px; flex-shrink:0; }
        .badge {
            padding:4px 10px; border-radius:6px; font-size:.72rem; font-weight:600;
        }
        .badge-belum   { background:rgba(245,158,11,.15); color:#fde68a; border:1px solid rgba(245,158,11,.25); }
        .badge-selesai { background:rgba(34,197,94,.15); color:#86efac; border:1px solid rgba(34,197,94,.25); }
        .badge-late    { background:rgba(239,68,68,.15); color:#fca5a5; border:1px solid rgba(239,68,68,.25); }

        .deadline-text { font-size:.78rem; color:var(--muted); }
        .deadline-text.late { color:#fca5a5; font-weight:600; }

        .btn-hapus {
            padding:6px 12px; background:rgba(239,68,68,.1); border:1px solid rgba(239,68,68,.2);
            border-radius:8px; color:#fca5a5; font-size:.78rem; font-weight:500;
            text-decoration:none; transition:background .2s;
            white-space:nowrap;
        }
        .btn-hapus:hover { background:rgba(239,68,68,.25); }

        .empty-state { text-align:center; padding:60px 20px; color:var(--muted); }
        .empty-state .icon { font-size:3rem; display:block; margin-bottom:12px; opacity:.4; }
        .empty-state p { font-size:.9rem; }

        /* ── TOPBAR (mobile) ── */
        .topbar {
            display:none;
            position:sticky; top:0; z-index:200;
            background:var(--slate);
            border-bottom:1px solid var(--border);
            padding:14px 20px;
            align-items:center; justify-content:space-between;
        }
        .topbar-brand { display:flex; align-items:center; gap:10px; }
        .topbar-brand span { font-family:'Sora',sans-serif; font-weight:700; color:white; font-size:.95rem; }
        .topbar-logout {
            display:flex; align-items:center; gap:6px;
            padding:8px 14px; border-radius:9px;
            background:rgba(239,68,68,.15); border:1px solid rgba(239,68,68,.3);
            color:#fca5a5; font-size:.82rem; font-weight:600;
            cursor:pointer; text-decoration:none;
            transition:background .2s;
        }
        .topbar-logout:hover { background:rgba(239,68,68,.28); }

        /* ── LOGOUT MODAL ── */
        .modal-overlay {
            display:none; position:fixed; inset:0; z-index:999;
            background:rgba(0,0,0,.65); backdrop-filter:blur(6px);
            align-items:center; justify-content:center;
        }
        .modal-overlay.show { display:flex; animation:fadeIn .2s ease; }
        @keyframes fadeIn { from{opacity:0} to{opacity:1} }
        .modal-box {
            background:#1e293b; border:1px solid rgba(255,255,255,.1);
            border-radius:20px; padding:36px 32px;
            width:100%; max-width:360px; text-align:center;
            box-shadow:0 30px 60px rgba(0,0,0,.5);
            animation:popIn .25s cubic-bezier(.22,1,.36,1);
        }
        @keyframes popIn { from{transform:scale(.9);opacity:0} to{transform:scale(1);opacity:1} }
        .modal-icon { font-size:2.8rem; margin-bottom:14px; }
        .modal-box h3 { font-family:'Sora',sans-serif; font-size:1.2rem; color:white; margin-bottom:8px; }
        .modal-box p { color:#64748b; font-size:.88rem; margin-bottom:24px; }
        .modal-btns { display:flex; gap:10px; }
        .modal-cancel {
            flex:1; padding:11px; border-radius:10px;
            background:rgba(255,255,255,.06); border:1px solid rgba(255,255,255,.1);
            color:#94a3b8; font-size:.88rem; font-weight:600; cursor:pointer;
            transition:background .2s;
        }
        .modal-cancel:hover { background:rgba(255,255,255,.1); }
        .modal-confirm {
            flex:1; padding:11px; border-radius:10px;
            background:linear-gradient(135deg,#ef4444,#dc2626);
            border:none; color:white;
            font-size:.88rem; font-weight:600; cursor:pointer;
            box-shadow:0 4px 14px rgba(239,68,68,.35);
            transition:transform .2s, box-shadow .2s;
        }
        .modal-confirm:hover { transform:translateY(-1px); box-shadow:0 6px 20px rgba(239,68,68,.5); }

        /* ── RESPONSIVE ── */
        @media(max-width:900px) {
            .sidebar { display:none; }
            .topbar  { display:flex; }
            .main { margin-left:0; padding:20px; }
            .stats-grid { grid-template-columns:1fr 1fr; }
            .form-row { grid-template-columns:1fr; }
        }
    </style>
</head>
<body>

<!-- SIDEBAR -->
<aside class="sidebar">
    <div class="sidebar-logo">
        <div class="logo-icon">📚</div>
        <div class="logo-info">
            <strong>SMK Wikrama</strong>
            <small>Garut — Sistem Tugas</small>
        </div>
    </div>

    <div class="sidebar-user">
        <div class="user-info">
            <div class="user-avatar"><?= strtoupper(substr($_SESSION['nama'],0,1)) ?></div>
            <div>
                <strong><?= htmlspecialchars($_SESSION['nama']) ?></strong>
                <span><?= htmlspecialchars($_SESSION['role'] ?? 'Siswa') ?></span>
            </div>
        </div>
    </div>

    <nav class="sidebar-nav">
        <div class="nav-label">Menu</div>
        <a href="dashboard.php" class="nav-item active">
            <span class="nav-icon">🏠</span> Dashboard
        </a>
        <a href="dashboard.php?filter=belum" class="nav-item">
            <span class="nav-icon">⏳</span> Tugas Belum Selesai
        </a>
        <a href="dashboard.php?filter=selesai" class="nav-item">
            <span class="nav-icon">✅</span> Tugas Selesai
        </a>
    </nav>

    <div class="sidebar-footer">
        <button class="btn-logout" onclick="showLogout()">
            🚪 Keluar
        </button>
    </div>
</aside>

<!-- TOPBAR (mobile) -->
<div class="topbar">
    <div class="topbar-brand">
        <span>📚 SMK Wikrama</span>
    </div>
    <button class="topbar-logout" onclick="showLogout()">🚪 Keluar</button>
</div>

<!-- LOGOUT MODAL -->
<div class="modal-overlay" id="logoutModal">
    <div class="modal-box">
        <div class="modal-icon">👋</div>
        <h3>Yakin ingin keluar?</h3>
        <p>Sesi kamu akan diakhiri dan kamu akan diarahkan ke halaman login.</p>
        <div class="modal-btns">
            <button class="modal-cancel" onclick="hideLogout()">Batal</button>
            <a href="logout.php" class="modal-confirm" style="text-decoration:none;display:flex;align-items:center;justify-content:center;">
                Ya, Keluar
            </a>
        </div>
    </div>
</div>

<!-- MAIN CONTENT -->
<main class="main">
    <div class="page-header" style="display:flex;align-items:flex-start;justify-content:space-between;flex-wrap:wrap;gap:12px;">
        <div>
            <h1>Manajemen Tugas</h1>
            <p><?= date('l, d F Y') ?> • Halo, <?= htmlspecialchars($_SESSION['nama']) ?>! 👋</p>
        </div>
        <button onclick="showLogout()" style="
            display:flex;align-items:center;gap:8px;
            padding:10px 18px; border-radius:10px;
            background:rgba(239,68,68,.12); border:1px solid rgba(239,68,68,.25);
            color:#fca5a5; font-family:inherit; font-size:.85rem; font-weight:600;
            cursor:pointer; transition:background .2s; flex-shrink:0;
        " onmouseover="this.style.background='rgba(239,68,68,.25)'"
           onmouseout="this.style.background='rgba(239,68,68,.12)'">
            🚪 Keluar
        </button>
    </div>

    <!-- STATS -->
    <div class="stats-grid">
        <div class="stat-card blue">
            <div class="stat-icon">📋</div>
            <div class="stat-num"><?= $total ?></div>
            <div class="stat-label">Total Tugas</div>
        </div>
        <div class="stat-card green">
            <div class="stat-icon">✅</div>
            <div class="stat-num"><?= $selesai ?></div>
            <div class="stat-label">Selesai</div>
        </div>
        <div class="stat-card gold">
            <div class="stat-icon">⏳</div>
            <div class="stat-num"><?= $belum ?></div>
            <div class="stat-label">Belum Selesai</div>
        </div>
        <div class="stat-card red">
            <div class="stat-icon">⚠️</div>
            <div class="stat-num"><?= $overdue ?></div>
            <div class="stat-label">Terlambat</div>
        </div>
    </div>

    <!-- PROGRESS -->
    <div class="progress-wrap">
        <div class="progress-top">
            <span>Progres Penyelesaian</span>
            <strong><?= $persen ?>% — <?= $selesai ?> dari <?= $total ?> Tugas Selesai</strong>
        </div>
        <div class="progress-bar-bg">
            <div class="progress-bar-fill" style="width:<?= $persen ?>%"></div>
        </div>
    </div>

    <!-- FORM TAMBAH TUGAS -->
    <div class="form-card">
        <h2>➕ Tambah Tugas Baru</h2>
        <form method="POST" action="">
            <div class="form-row">
                <div class="form-group">
                    <label>Nama Tugas</label>
                    <input type="text" name="nama_tugas" placeholder="Nama tugas..." required>
                </div>
                <div class="form-group">
                    <label>Deskripsi</label>
                    <input type="text" name="deskripsi" placeholder="Deskripsi singkat (opsional)">
                </div>
                <div class="form-group">
                    <label>Deadline</label>
                    <input type="date" name="deadline">
                </div>
                <div class="form-group">
                    <label>&nbsp;</label>
                    <button type="submit" name="btn_simpan" class="btn-add">+ Simpan</button>
                </div>
            </div>
        </form>
    </div>

    <!-- FILTER -->
    <div class="filter-tabs">
        <a href="?filter=semua"   class="tab <?= $filter==='semua'   ? 'active':'' ?>">Semua (<?= $total ?>)</a>
        <a href="?filter=belum"   class="tab <?= $filter==='belum'   ? 'active':'' ?>">Belum (<?= $belum ?>)</a>
        <a href="?filter=selesai" class="tab <?= $filter==='selesai' ? 'active':'' ?>">Selesai (<?= $selesai ?>)</a>
    </div>

    <!-- TASK LIST -->
    <div class="task-list">
        <?php if (empty($tampil)): ?>
        <div class="empty-state">
            <span class="icon">📭</span>
            <p>Tidak ada tugas di kategori ini.</p>
        </div>
        <?php else: ?>
            <?php foreach ($tampil as $i => $t):
                $done    = $t->status === 'selesai';
                $late    = !empty($t->deadline) && strtotime($t->deadline) < strtotime(date('Y-m-d')) && !$done;
            ?>
            <div class="task-item <?= $done ? 'selesai':'' ?>" style="animation-delay:<?= $i*0.04 ?>s">
                <!-- Toggle button -->
                <a href="?action=toggle&id=<?= $t->id ?>&filter=<?= $filter ?>" style="text-decoration:none;">
                    <button class="check-btn <?= $done ? 'done':'' ?>"><?= $done ? '✓':'' ?></button>
                </a>

                <!-- Body -->
                <div class="task-body">
                    <div class="task-name"><?= htmlspecialchars($t->nama_tugas) ?></div>
                    <?php if (!empty($t->deskripsi)): ?>
                    <div class="task-desc"><?= htmlspecialchars($t->deskripsi) ?></div>
                    <?php endif; ?>
                </div>

                <!-- Meta -->
                <div class="task-meta">
                    <?php if ($late): ?>
                        <span class="badge badge-late">TERLAMBAT</span>
                    <?php else: ?>
                        <span class="badge <?= $done ? 'badge-selesai':'badge-belum' ?>">
                            <?= strtoupper($t->status) ?>
                        </span>
                    <?php endif; ?>

                    <?php if (!empty($t->deadline)): ?>
                    <span class="deadline-text <?= $late ? 'late':'' ?>">
                        📅 <?= date('d/m/Y', strtotime($t->deadline)) ?>
                    </span>
                    <?php endif; ?>

                    <a href="?action=hapus&id=<?= $t->id ?>&filter=<?= $filter ?>"
                       class="btn-hapus"
                       onclick="return confirm('Hapus tugas ini?')">🗑 Hapus</a>
                </div>
            </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</main>

<script>
function showLogout() {
    document.getElementById('logoutModal').classList.add('show');
}
function hideLogout() {
    document.getElementById('logoutModal').classList.remove('show');
}
// Close modal when clicking outside the box
document.getElementById('logoutModal').addEventListener('click', function(e) {
    if (e.target === this) hideLogout();
});
// Close modal with Escape key
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') hideLogout();
});
</script>
</body>
</html>
