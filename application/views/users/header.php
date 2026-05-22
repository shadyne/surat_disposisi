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
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <style>
        :root {
            --sidebar-width: 240px;
            --sidebar-bg: #1a2332;
            --sidebar-hover: #243045;
            --accent: #3b82f6;
        }

        body {
            background: #f1f5f9;
            font-family: 'Segoe UI', sans-serif;
        }

        /* Sidebar */
        #sidebar {
            width: var(--sidebar-width);
            min-height: 100vh;
            background: var(--sidebar-bg);
            position: fixed;
            top: 0; left: 0;
            z-index: 100;
            overflow-y: auto;
            transition: .3s;
        }

        #sidebar .brand {
            padding: 20px 20px 16px;
            border-bottom: 1px solid #2d3f5a;
        }

        #sidebar .brand span {
            font-size: 20px;
            font-weight: 700;
            color: #fff;
            letter-spacing: .5px;
        }

        #sidebar .brand small {
            display: block;
            font-size: 10px;
            color: #8ca0bc;
            margin-top: 2px;
        }

        #sidebar .nav-section {
            padding: 16px 12px 4px;
            font-size: 10px;
            font-weight: 600;
            color: #4a6080;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        #sidebar .nav-link {
            color: #a8bcd4;
            padding: 9px 16px;
            border-radius: 8px;
            margin: 1px 8px;
            font-size: 13.5px;
            display: flex;
            align-items: center;
            gap: 10px;
            transition: .15s;
        }

        #sidebar .nav-link:hover {
            background: var(--sidebar-hover);
            color: #fff;
        }

        #sidebar .nav-link.active {
            background: var(--accent);
            color: #fff;
        }

        #sidebar .nav-link i {
            font-size: 15px;
            width: 18px;
            text-align: center;
        }

        /* Submenu */
        #sidebar .submenu {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        #sidebar .submenu .nav-link {
            padding: 8px 16px 8px 44px;
            font-size: 13px;
        }

        #sidebar .nav-parent {
            color: #a8bcd4;
            padding: 9px 16px;
            border-radius: 8px;
            margin: 1px 8px;
            font-size: 13.5px;
            display: flex;
            align-items: center;
            gap: 10px;
            cursor: pointer;
            transition: .15s;
            text-decoration: none;
        }

        #sidebar .nav-parent:hover,
        #sidebar .nav-parent.active {
            background: var(--sidebar-hover);
            color: #fff;
        }

        #sidebar .nav-parent i.arrow {
            margin-left: auto;
            font-size: 12px;
            transition: .2s;
        }

        #sidebar .nav-parent[aria-expanded="true"] i.arrow {
            transform: rotate(90deg);
        }

        /* Main content */
        #main {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* Topbar */
        #topbar {
            background: #fff;
            border-bottom: 1px solid #e2e8f0;
            padding: 12px 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 99;
        }

        #topbar .page-title {
            font-size: 15px;
            font-weight: 600;
            color: #1e293b;
        }

        .content-area {
            padding: 24px;
            flex: 1;
        }

        /* Cards */
        .card {
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            box-shadow: 0 1px 3px rgba(0,0,0,.06);
        }

        .card-header {
            background: #fff;
            border-bottom: 1px solid #e2e8f0;
            font-weight: 600;
            padding: 14px 18px;
        }

        /* Stat cards */
        .stat-card {
            border-radius: 10px;
            padding: 20px;
            color: #fff;
        }

        .stat-card .number {
            font-size: 32px;
            font-weight: 700;
            line-height: 1;
        }

        .stat-card .label {
            font-size: 13px;
            opacity: .85;
            margin-top: 4px;
        }

        /* Tables */
        .table thead th {
            background: #1a2332;
            color: #fff;
            font-weight: 500;
            font-size: 13px;
            border: none;
        }

        .table td {
            font-size: 13.5px;
            vertical-align: middle;
        }

        /* Buttons */
        .btn-sm { font-size: 12px; }

        /* Alerts */
        .alert { border-radius: 8px; font-size: 14px; }

        /* Mobile sidebar toggle */
        .sidebar-toggle {
            display: none;
            background: none;
            border: none;
            font-size: 20px;
            color: #475569;
        }

        @media (max-width: 768px) {
            #sidebar { transform: translateX(-100%); }
            #sidebar.show { transform: translateX(0); }
            #main { margin-left: 0; }
            .sidebar-toggle { display: block; }
        }

        /* Badge */
        .nav-badge {
            margin-left: auto;
            font-size: 10px;
            background: var(--accent);
            color: #fff;
            padding: 1px 6px;
            border-radius: 10px;
        }
    </style>
</head>
<body>

<!-- Sidebar -->
<nav id="sidebar">
    <div class="brand">
        <span><i class="bi bi-send-fill me-2" style="color:#3b82f6"></i>SINOPAL</span>
        <small>Sistem Nomor Persuratan dan Link</small>
    </div>

    <div class="mt-2 pb-3">
        <div class="nav-section">Menu</div>

        <a href="users" class="nav-link <?= aktif($seg2, '') ?>">
            <i class="bi bi-house-door"></i> Beranda
        </a>

        <!-- Persuratan -->
        <a class="nav-parent <?= aktif_multi($seg2, ['nomor_surat','surat_masuk','surat_keluar']) ?>"
           data-bs-toggle="collapse" href="#menuPersuratan" aria-expanded="<?= aktif_multi($seg2, ['nomor_surat','surat_masuk','surat_keluar']) ? 'true' : 'false' ?>">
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

        <!-- Pelaporan -->
        <a class="nav-parent <?= aktif_multi($seg2, ['lap_sm','lap_sk','lap_link']) ?>"
           data-bs-toggle="collapse" href="#menuLaporan" aria-expanded="<?= aktif_multi($seg2, ['lap_sm','lap_sk','lap_link']) ? 'true' : 'false' ?>">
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
        <a href="web/logout" class="nav-link text-danger">
            <i class="bi bi-box-arrow-left"></i> Logout
        </a>
    </div>
</nav>

<!-- Main -->
<div id="main">
    <!-- Topbar -->
    <div id="topbar">
        <div class="d-flex align-items-center gap-3">
            <button class="sidebar-toggle" onclick="document.getElementById('sidebar').classList.toggle('show')">
                <i class="bi bi-list"></i>
            </button>
            <span class="page-title"><?= $judul_web ?></span>
        </div>
        <div class="dropdown">
            <a href="#" class="d-flex align-items-center gap-2 text-decoration-none dropdown-toggle" data-bs-toggle="dropdown">
                <div style="width:32px;height:32px;border-radius:50%;background:#3b82f6;display:flex;align-items:center;justify-content:center;color:#fff;font-size:13px;font-weight:600;">
                    <?= strtoupper(substr($nama, 0, 1)) ?>
                </div>
                <span style="font-size:13.5px;font-weight:500;color:#1e293b;"><?= htmlspecialchars($nama) ?></span>
            </a>
            <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0" style="font-size:13.5px;">
                <li><span class="dropdown-item-text text-muted" style="font-size:12px;"><?= ucfirst($level) ?></span></li>
                <li><hr class="dropdown-divider my-1"></li>
                <li><a class="dropdown-item" href="users/profile"><i class="bi bi-person me-2"></i>Profile</a></li>
                <li><a class="dropdown-item text-danger" href="web/logout"><i class="bi bi-box-arrow-left me-2"></i>Logout</a></li>
            </ul>
        </div>
    </div>

    <!-- Content -->
    <div class="content-area">
        <?= $this->session->flashdata('msg') ?>
