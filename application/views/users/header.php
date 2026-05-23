<?php
$me    = $user->row();
$level = $me->level;
$nama  = $me->nama_lengkap;
$seg2  = $this->uri->segment(2);
$seg3  = $this->uri->segment(3);

function aktif($seg, $val) {
    return $seg == $val ? 'active' : '';
}
function aktif_multi($seg, $vals) {
    return in_array($seg, $vals) ? 'active' : '';
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $judul_web ?></title>
    <base href="<?= base_url() ?>">
    <link rel="icon" href="foto/default.png">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <style>
        :root {
            --sw: 256px;
            --accent: #6D8BFF;
            --accent-dark: #4C3DB2;
            --success: #32C48D;
            --danger: #FF7D8D;
            --warning: #FFC552;
            --n1: #0D0D14;
            --n2: #1F2233;
            --n3: #6B728E;
            --n4: #ADB5C7;
            --n5: #E5E8FC;
            --n6: #F7F8FC;
            --r: 14px;
            --shadow: 0 4px 24px rgba(13,13,20,0.06);
            --shadow-md: 0 8px 32px rgba(13,13,20,0.10);
        }

        *, *::before, *::after { box-sizing: border-box; }

        body {
            background: var(--n6);
            font-family: 'Inter', 'Segoe UI', sans-serif;
            color: var(--n1);
            min-height: 100vh;
        }

        /* bg blobs */
        body::before {
            content: '';
            position: fixed;
            top: -120px; right: -120px;
            width: 420px; height: 420px;
            background: radial-gradient(circle, rgba(109,139,255,0.08) 0%, transparent 70%);
            pointer-events: none;
            z-index: 0;
        }
        body::after {
            content: '';
            position: fixed;
            bottom: -100px; left: 180px;
            width: 320px; height: 320px;
            background: radial-gradient(circle, rgba(255,125,141,0.06) 0%, transparent 70%);
            pointer-events: none;
            z-index: 0;
        }

        /* ── Sidebar ─────────────────────────── */
        #sidebar {
            width: var(--sw);
            min-height: 100vh;
            background: linear-gradient(180deg, var(--n2) 0%, var(--n1) 100%);
            position: fixed;
            top: 0; left: 0;
            z-index: 200;
            overflow-y: auto;
            transition: transform .3s cubic-bezier(.4,0,.2,1);
            scrollbar-width: none;
        }
        #sidebar::-webkit-scrollbar { display: none; }

        #sidebar .brand {
            padding: 22px 18px 18px;
            border-bottom: 1px solid rgba(255,255,255,0.05);
        }
        #sidebar .brand-logo {
            width: 34px; height: 34px;
            border-radius: 10px;
            background: linear-gradient(135deg, var(--accent), var(--accent-dark));
            display: flex; align-items: center; justify-content: center;
            color: #fff; font-size: 15px;
            flex-shrink: 0;
            box-shadow: 0 4px 12px rgba(109,139,255,0.4);
        }
        #sidebar .brand-name {
            font-size: 15px;
            font-weight: 700;
            color: #fff;
            letter-spacing: .2px;
        }
        #sidebar .brand-sub {
            font-size: 10px;
            color: rgba(255,255,255,0.28);
            margin-top: 1px;
        }

        #sidebar .nav-section {
            padding: 20px 18px 5px;
            font-size: 9.5px;
            font-weight: 600;
            color: rgba(255,255,255,0.2);
            letter-spacing: 1.4px;
            text-transform: uppercase;
        }

        #sidebar .nav-link {
            color: rgba(255,255,255,0.5);
            padding: 9px 12px 9px 14px;
            border-radius: 10px;
            margin: 1px 8px;
            font-size: 13px;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 9px;
            transition: all .18s ease;
            text-decoration: none;
        }
        #sidebar .nav-link:hover {
            color: rgba(255,255,255,0.9);
            background: rgba(255,255,255,0.06);
        }
        #sidebar .nav-link.active {
            background: linear-gradient(135deg, var(--accent), var(--accent-dark));
            color: #fff;
            box-shadow: 0 4px 16px rgba(109,139,255,0.35);
        }
        #sidebar .nav-link i { font-size: 14px; width: 17px; text-align: center; flex-shrink: 0; }

        #sidebar .submenu { list-style: none; padding: 0; margin: 0; }
        #sidebar .submenu .nav-link {
            padding: 8px 12px 8px 40px;
            font-size: 12.5px;
        }

        #sidebar .nav-parent {
            color: rgba(255,255,255,0.5);
            padding: 9px 12px 9px 14px;
            border-radius: 10px;
            margin: 1px 8px;
            font-size: 13px;
            font-weight: 500;
            display: flex; align-items: center; gap: 9px;
            cursor: pointer;
            transition: all .18s ease;
            text-decoration: none;
        }
        #sidebar .nav-parent:hover,
        #sidebar .nav-parent.active {
            color: rgba(255,255,255,0.9);
            background: rgba(255,255,255,0.06);
        }
        #sidebar .nav-parent i.arrow {
            margin-left: auto; font-size: 10px;
            opacity: .4; transition: transform .2s, opacity .2s;
        }
        #sidebar .nav-parent[aria-expanded="true"] i.arrow {
            transform: rotate(90deg); opacity: .8;
        }
        #sidebar .nav-parent i:first-child { font-size: 14px; width: 17px; text-align: center; flex-shrink: 0; }

        #sidebar .logout-link { color: rgba(255,125,141,0.6) !important; }
        #sidebar .logout-link:hover {
            color: var(--danger) !important;
            background: rgba(255,125,141,0.08) !important;
        }

        #sidebar .user-chip {
            margin: 12px 10px 16px;
            padding: 10px 12px;
            background: rgba(255,255,255,0.05);
            border-radius: 10px;
            display: flex; align-items: center; gap: 10px;
        }
        #sidebar .user-chip .avatar {
            width: 28px; height: 28px;
            border-radius: 8px;
            background: linear-gradient(135deg, var(--accent), var(--accent-dark));
            display: flex; align-items: center; justify-content: center;
            color: #fff; font-size: 11px; font-weight: 700;
            flex-shrink: 0;
        }
        #sidebar .user-chip .user-name {
            font-size: 12px; font-weight: 500;
            color: rgba(255,255,255,0.7);
            white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
        }
        #sidebar .user-chip .user-role {
            font-size: 10px;
            color: rgba(255,255,255,0.28);
        }

        /* ── Main ─────────────────────────────── */
        #main {
            margin-left: var(--sw);
            min-height: 100vh;
            display: flex; flex-direction: column;
            position: relative;
        }

        /* keep Bootstrap modal above the backdrop (modal lives inside #main) */
        .modal { z-index: 1060; }
        .modal-backdrop { z-index: 1055; }

        /* ── Topbar ───────────────────────────── */
        #topbar {
            height: 58px;
            background: rgba(247,248,252,0.88);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border-bottom: 1px solid rgba(229,232,252,0.9);
            padding: 0 26px;
            display: flex; align-items: center; justify-content: space-between;
            position: sticky; top: 0; z-index: 99;
        }

        .topbar-left { display: flex; align-items: center; gap: 12px; }
        .topbar-title { font-size: 14px; font-weight: 600; color: var(--n1); }

        .topbar-search { position: relative; }
        .topbar-search input {
            background: var(--n5);
            border: 1.5px solid transparent;
            border-radius: 10px;
            padding: 7px 14px 7px 34px;
            font-size: 12.5px;
            font-family: inherit;
            color: var(--n1);
            width: 210px;
            outline: none;
            transition: all .2s;
        }
        .topbar-search input:focus {
            width: 260px;
            border-color: var(--accent);
            background: #fff;
            box-shadow: 0 0 0 3px rgba(109,139,255,0.12);
        }
        .topbar-search input::placeholder { color: var(--n4); }
        .topbar-search .si {
            position: absolute; left: 10px; top: 50%;
            transform: translateY(-50%);
            color: var(--n4); font-size: 12px; pointer-events: none;
        }

        .topbar-right { display: flex; align-items: center; gap: 8px; }

        .tb-btn {
            width: 34px; height: 34px;
            border-radius: 9px;
            background: var(--n5);
            border: none; cursor: pointer;
            display: flex; align-items: center; justify-content: center;
            color: var(--n3); font-size: 14px;
            transition: all .18s;
            text-decoration: none;
        }
        .tb-btn:hover { background: var(--n2); color: #fff; }

        .topbar-divider {
            width: 1px; height: 22px;
            background: var(--n5);
            margin: 0 2px;
        }

        .topbar-avatar-wrap { display: flex; align-items: center; gap: 8px; cursor: pointer; }
        .topbar-avatar {
            width: 32px; height: 32px;
            border-radius: 9px;
            background: linear-gradient(135deg, var(--accent), var(--accent-dark));
            display: flex; align-items: center; justify-content: center;
            color: #fff; font-size: 12px; font-weight: 700;
            flex-shrink: 0;
        }
        .topbar-name { font-size: 13px; font-weight: 500; color: var(--n2); }

        /* ── Content area ─────────────────────── */
        .content-area { padding: 28px; flex: 1; }

        /* ── Cards ────────────────────────────── */
        .card {
            background: #fff;
            border: 1px solid rgba(229,232,252,0.9);
            border-radius: var(--r);
            box-shadow: var(--shadow);
        }
        .card-header {
            background: transparent;
            border-bottom: 1px solid var(--n5);
            font-weight: 600; font-size: 14px;
            padding: 16px 20px;
            color: var(--n1);
        }
        .card-body { padding: 20px; }

        /* ── Stat cards ───────────────────────── */
        .stat-card {
            border-radius: var(--r);
            padding: 22px 24px;
            color: #fff;
            position: relative;
            overflow: hidden;
            box-shadow: var(--shadow-md);
            transition: transform .2s ease, box-shadow .2s ease;
            cursor: default;
            min-height: 130px;
            display: flex; flex-direction: column; justify-content: space-between;
        }
        .stat-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 16px 48px rgba(13,13,20,0.14);
        }
        .stat-card .bg-icon {
            position: absolute; right: -8px; bottom: -12px;
            font-size: 88px; opacity: .12; line-height: 1; pointer-events: none;
        }
        .stat-card .stat-label {
            font-size: 11px; font-weight: 600;
            opacity: .75; text-transform: uppercase; letter-spacing: .9px;
        }
        .stat-card .stat-number {
            font-size: 40px; font-weight: 700; line-height: 1; margin: 8px 0 6px;
        }
        .stat-card .stat-sub {
            font-size: 11.5px; opacity: .7;
            display: flex; align-items: center; gap: 4px;
        }

        /* ── Table wrapper ────────────────────── */
        .table-wrap {
            background: #fff;
            border-radius: var(--r);
            border: 1px solid rgba(229,232,252,0.9);
            box-shadow: var(--shadow);
            overflow: hidden;
        }
        .table-wrap-header {
            padding: 16px 20px;
            display: flex; align-items: center; justify-content: space-between;
            border-bottom: 1px solid var(--n5);
        }
        .table-wrap-title { font-size: 14px; font-weight: 600; color: var(--n1); }

        .pill-btn {
            background: var(--n5); color: var(--n3);
            border: none; border-radius: 20px;
            padding: 5px 14px; font-size: 12px; font-weight: 500;
            text-decoration: none; font-family: inherit;
            display: inline-flex; align-items: center; gap: 5px;
            transition: all .18s; cursor: pointer;
        }
        .pill-btn:hover { background: var(--accent); color: #fff; }

        /* ── Tables ───────────────────────────── */
        .table thead th {
            background: var(--n6);
            color: var(--n3);
            font-weight: 600; font-size: 11px;
            border: none;
            border-bottom: 1px solid var(--n5);
            text-transform: uppercase;
            letter-spacing: .5px;
            padding: 11px 16px;
        }
        .table td {
            font-size: 13px; vertical-align: middle;
            padding: 11px 16px;
            border-color: var(--n5);
            color: var(--n2);
        }
        .table tbody tr { transition: background .15s; }
        .table tbody tr:hover { background: #f9fafe; }
        .table-hover > tbody > tr:hover > * { background: transparent; }

        /* ── Buttons ──────────────────────────── */
        .btn { border-radius: 9px; font-size: 13px; font-weight: 500; transition: all .18s; font-family: inherit; }
        .btn-sm { font-size: 12px; border-radius: 8px; padding: 5px 12px; }
        .btn-primary { background: linear-gradient(135deg, var(--accent), var(--accent-dark)); border: none; color: #fff; }
        .btn-primary:hover { background: linear-gradient(135deg, #5a77f0, var(--accent-dark)); box-shadow: 0 4px 14px rgba(109,139,255,0.38); color: #fff; }
        .btn-success { background-color: var(--success); border-color: var(--success); color: #fff; }
        .btn-success:hover { background-color: #28a576; border-color: #28a576; color: #fff; }
        .btn-danger { background-color: var(--danger); border-color: var(--danger); color: #fff; }
        .btn-danger:hover { background-color: #e86070; border-color: #e86070; color: #fff; }
        .btn-warning { background-color: var(--warning); border-color: var(--warning); color: var(--n1); }
        .btn-warning:hover { background-color: #e6ae3a; border-color: #e6ae3a; }
        .btn-secondary { background-color: var(--n5); border-color: var(--n5); color: var(--n3); }
        .btn-secondary:hover { background-color: var(--n4); border-color: var(--n4); color: var(--n1); }
        .btn-light { background-color: var(--n5); border-color: var(--n5); color: var(--n3); }
        .btn-light:hover { background-color: var(--n4); border-color: var(--n4); color: var(--n1); }
        .btn-outline-success { color: var(--success); border-color: var(--success); }
        .btn-outline-success:hover { background-color: var(--success); border-color: var(--success); color: #fff; }

        /* ── Badges ───────────────────────────── */
        .badge { border-radius: 6px; font-weight: 500; font-size: 11px; }
        .badge.bg-primary { background: linear-gradient(135deg, var(--accent), var(--accent-dark)) !important; }
        .badge.bg-success { background-color: var(--success) !important; }
        .badge.bg-danger { background-color: var(--danger) !important; }
        .badge.bg-warning { background-color: var(--warning) !important; color: var(--n1) !important; }

        /* ── Alerts ───────────────────────────── */
        .alert { border-radius: 12px; font-size: 13.5px; border: none; }
        .alert-success { background: #edfaf4; color: #1a6647; border-left: 3px solid var(--success); }
        .alert-danger { background: #fff0f2; color: #8b2030; border-left: 3px solid var(--danger); }

        /* ── Form controls ────────────────────── */
        .form-control, .form-select {
            border-radius: 9px;
            border: 1.5px solid var(--n5);
            font-size: 13px; font-family: inherit;
            color: var(--n1);
            transition: border-color .18s, box-shadow .18s;
            background-color: #fff;
        }
        .form-control:focus, .form-select:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(109,139,255,0.12);
        }
        .form-control.bg-light, .form-select.bg-light { background-color: var(--n6) !important; }
        .form-label { font-size: 12.5px; font-weight: 600; color: var(--n2); margin-bottom: 5px; }
        .form-text { font-size: 11.5px; color: var(--n4); }
        .form-control-sm, .form-select-sm { font-size: 12.5px; border-radius: 8px; }

        /* ── Page heading ─────────────────────── */
        .page-head { margin-bottom: 24px; }
        .page-head h5 { font-size: 18px; font-weight: 700; margin: 0; color: var(--n1); }
        .page-head small { font-size: 12.5px; color: var(--n3); }

        /* ── Sidebar toggle (mobile) ──────────── */
        .sidebar-toggle {
            display: none; background: none; border: none;
            font-size: 18px; color: var(--n3);
            padding: 4px; cursor: pointer;
        }

        @media (max-width: 768px) {
            #sidebar { transform: translateX(-100%); }
            #sidebar.show { transform: translateX(0); box-shadow: 4px 0 40px rgba(0,0,0,0.3); }
            #main { margin-left: 0; }
            .sidebar-toggle { display: flex; align-items: center; }
            .topbar-search { display: none; }
            .content-area { padding: 16px; }
            .topbar-name { display: none; }
        }
    </style>
</head>
<body>

<nav id="sidebar">
    <div class="brand d-flex align-items-center gap-2">
        <div class="brand-logo"><i class="bi bi-send-fill"></i></div>
        <div>
            <div class="brand-name">SINOPAL</div>
            <div class="brand-sub">Sistem Nomor Persuratan & Link</div>
        </div>
    </div>

    <div class="mt-1 pb-4">
        <div class="nav-section">Menu</div>

        <a href="users" class="nav-link <?= aktif($seg2, '') ?>">
            <i class="bi bi-house-door"></i> Beranda
        </a>

        <a class="nav-parent <?= aktif_multi($seg2, ['nomor_surat','surat_masuk','surat_keluar']) ?>"
           data-bs-toggle="collapse" href="#menuPersuratan"
           aria-expanded="<?= aktif_multi($seg2, ['nomor_surat','surat_masuk','surat_keluar']) ? 'true' : 'false' ?>">
            <i class="bi bi-envelope"></i> Persuratan
            <i class="bi bi-chevron-right arrow"></i>
        </a>
        <ul class="submenu collapse <?= aktif_multi($seg2, ['nomor_surat','surat_masuk','surat_keluar']) ? 'show' : '' ?>" id="menuPersuratan">
            <li><a href="users/nomor_surat" class="nav-link <?= aktif($seg2,'nomor_surat') ?>">
                <i class="bi bi-hash"></i> Nomor Otomatis
            </a></li>
            <li><a href="users/surat_masuk" class="nav-link <?= aktif($seg2,'surat_masuk') ?>">
                <i class="bi bi-envelope-arrow-down"></i> Surat Masuk
            </a></li>
            <li><a href="users/surat_keluar" class="nav-link <?= aktif($seg2,'surat_keluar') ?>">
                <i class="bi bi-envelope-arrow-up"></i> Surat Keluar
            </a></li>
        </ul>

        <a href="users/klasifikasi" class="nav-link <?= aktif($seg2,'klasifikasi') ?>">
            <i class="bi bi-tag"></i> Klasifikasi Surat
        </a>

        <a href="users/link" class="nav-link <?= aktif($seg2,'link') ?>">
            <i class="bi bi-link-45deg"></i> Pengumpulan Link
        </a>

        <a class="nav-parent <?= aktif_multi($seg2, ['lap_sm','lap_sk','lap_link']) ?>"
           data-bs-toggle="collapse" href="#menuLaporan"
           aria-expanded="<?= aktif_multi($seg2, ['lap_sm','lap_sk','lap_link']) ? 'true' : 'false' ?>">
            <i class="bi bi-printer"></i> Pelaporan
            <i class="bi bi-chevron-right arrow"></i>
        </a>
        <ul class="submenu collapse <?= aktif_multi($seg2, ['lap_sm','lap_sk','lap_link']) ? 'show' : '' ?>" id="menuLaporan">
            <li><a href="users/lap_sm" class="nav-link <?= aktif($seg2,'lap_sm') ?>">
                <i class="bi bi-file-earmark-text"></i> Surat Masuk
            </a></li>
            <li><a href="users/lap_sk" class="nav-link <?= aktif($seg2,'lap_sk') ?>">
                <i class="bi bi-file-earmark-arrow-up"></i> Surat Keluar
            </a></li>
            <li><a href="users/lap_link" class="nav-link <?= aktif($seg2,'lap_link') ?>">
                <i class="bi bi-file-earmark-code"></i> Link
            </a></li>
        </ul>

        <?php if ($level == 'admin'): ?>
        <div class="nav-section">Master Data</div>
        <a href="users/pengguna" class="nav-link <?= aktif($seg2,'pengguna') ?>">
            <i class="bi bi-people"></i> Pengguna
        </a>
        <?php endif; ?>

        <div class="nav-section">Lainnya</div>
        <a href="users/profile" class="nav-link <?= aktif($seg2,'profile') ?>">
            <i class="bi bi-info-circle"></i> Profile
        </a>
        <a href="web/logout" class="nav-link logout-link">
            <i class="bi bi-box-arrow-left"></i> Logout
        </a>
    </div>

    <div class="user-chip">
        <div class="avatar"><?= strtoupper(substr($nama, 0, 1)) ?></div>
        <div style="overflow:hidden;">
            <div class="user-name"><?= htmlspecialchars($nama) ?></div>
            <div class="user-role"><?= ucfirst($level) ?></div>
        </div>
    </div>
</nav>

<div id="main">
    <div id="topbar">
        <div class="topbar-left">
            <button class="sidebar-toggle" onclick="document.getElementById('sidebar').classList.toggle('show')">
                <i class="bi bi-list"></i>
            </button>
            <div class="topbar-search">
                <i class="bi bi-search si"></i>
                <input type="text" placeholder="Cari sesuatu...">
            </div>
        </div>
        <div class="topbar-right">
            <a href="users/lap_sm" class="tb-btn" title="Laporan">
                <i class="bi bi-bar-chart-line"></i>
            </a>
            <a href="users/surat_masuk" class="tb-btn" title="Surat Masuk">
                <i class="bi bi-bell"></i>
            </a>
            <div class="topbar-divider"></div>
            <div class="dropdown">
                <a href="#" class="topbar-avatar-wrap text-decoration-none dropdown-toggle" data-bs-toggle="dropdown">
                    <div class="topbar-avatar"><?= strtoupper(substr($nama, 0, 1)) ?></div>
                    <span class="topbar-name"><?= htmlspecialchars($nama) ?></span>
                </a>
                <ul class="dropdown-menu dropdown-menu-end border-0 shadow" style="border-radius:12px;font-size:13px;min-width:180px;padding:6px;">
                    <li><span class="dropdown-item-text text-muted" style="font-size:11px;padding:6px 12px;"><?= ucfirst($level) ?></span></li>
                    <li><hr class="dropdown-divider my-1"></li>
                    <li><a class="dropdown-item" style="border-radius:8px;" href="users/profile"><i class="bi bi-person me-2"></i>Profile</a></li>
                    <li><a class="dropdown-item text-danger" style="border-radius:8px;" href="web/logout"><i class="bi bi-box-arrow-left me-2"></i>Logout</a></li>
                </ul>
            </div>
        </div>
    </div>

    <div class="content-area">
        <?php
        $msg = $this->session->flashdata('msg');
        if ($msg) {
            echo $msg;
            $this->session->unset_userdata('msg');
        }
        ?>
