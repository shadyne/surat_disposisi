<div class="page-head d-flex justify-content-between align-items-center">
    <div>
        <h5>Beranda</h5>
        <small>Selamat datang kembali, <?= htmlspecialchars(explode(' ', $nama ?? 'Pengguna')[0]) ?></small>
    </div>
    <span style="font-size:12px;color:var(--n4);"><?= date('l, d F Y') ?></span>
</div>

<div class="row g-3 mb-4">
    <div class="col-xl-3 col-sm-6">
        <div class="stat-card" style="background: linear-gradient(135deg, #6D8BFF 0%, #4C3DB2 100%);">
            <div>
                <div class="stat-label">Surat Masuk</div>
                <div class="stat-number"><?= $count_sm ?></div>
                <div class="stat-sub"><i class="bi bi-envelope-arrow-down"></i> Total surat diterima</div>
            </div>
            <i class="bi bi-envelope-arrow-down bg-icon"></i>
        </div>
    </div>
    <div class="col-xl-3 col-sm-6">
        <div class="stat-card" style="background: linear-gradient(135deg, #32C48D 0%, #1a9e6e 100%);">
            <div>
                <div class="stat-label">Surat Keluar</div>
                <div class="stat-number"><?= $count_sk ?></div>
                <div class="stat-sub"><i class="bi bi-envelope-arrow-up"></i> Total surat dikirim</div>
            </div>
            <i class="bi bi-envelope-arrow-up bg-icon"></i>
        </div>
    </div>
    <div class="col-xl-3 col-sm-6">
        <div class="stat-card" style="background: linear-gradient(135deg, #FFC552 0%, #e6a828 100%);">
            <div>
                <div class="stat-label">Klasifikasi</div>
                <div class="stat-number"><?= $count_klas ?></div>
                <div class="stat-sub"><i class="bi bi-tag"></i> Jenis klasifikasi surat</div>
            </div>
            <i class="bi bi-tag bg-icon"></i>
        </div>
    </div>
    <div class="col-xl-3 col-sm-6">
        <div class="stat-card" style="background: linear-gradient(135deg, #FF9AAE 0%, #FF7D8D 100%);">
            <div>
                <div class="stat-label">Pengumpulan Link</div>
                <div class="stat-number"><?= $count_link ?></div>
                <div class="stat-sub"><i class="bi bi-link-45deg"></i> Total link dikumpulkan</div>
            </div>
            <i class="bi bi-link-45deg bg-icon"></i>
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-6">
        <div class="table-wrap">
            <div class="table-wrap-header">
                <div class="table-wrap-title">
                    <i class="bi bi-envelope-arrow-down me-2" style="color:var(--accent)"></i>Surat Masuk Terbaru
                </div>
                <a href="users/surat_masuk" class="pill-btn">
                    Lihat Semua <i class="bi bi-arrow-right"></i>
                </a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>No. Surat</th>
                            <th>Tanggal</th>
                            <th>Perihal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($recent_sm)): ?>
                        <tr><td colspan="3" class="text-center py-5" style="color:var(--n4);">
                            <i class="bi bi-inbox" style="font-size:24px;display:block;margin-bottom:6px;"></i>
                            Belum ada data
                        </td></tr>
                        <?php else: foreach (array_slice($recent_sm, 0, 5) as $r): ?>
                        <tr>
                            <td><span class="badge bg-primary"><?= htmlspecialchars($r->no_surat) ?></span></td>
                            <td style="color:var(--n3);"><?= $r->tgl_diterima ? date('d/m/Y', strtotime($r->tgl_diterima)) : '-' ?></td>
                            <td><?= htmlspecialchars($r->perihal) ?></td>
                        </tr>
                        <?php endforeach; endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="table-wrap">
            <div class="table-wrap-header">
                <div class="table-wrap-title">
                    <i class="bi bi-envelope-arrow-up me-2" style="color:var(--success)"></i>Surat Keluar Terbaru
                </div>
                <a href="users/surat_keluar" class="pill-btn">
                    Lihat Semua <i class="bi bi-arrow-right"></i>
                </a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>No. Surat</th>
                            <th>Tanggal</th>
                            <th>Perihal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($recent_sk)): ?>
                        <tr><td colspan="3" class="text-center py-5" style="color:var(--n4);">
                            <i class="bi bi-inbox" style="font-size:24px;display:block;margin-bottom:6px;"></i>
                            Belum ada data
                        </td></tr>
                        <?php else: foreach (array_slice($recent_sk, 0, 5) as $r): ?>
                        <tr>
                            <td><span class="badge bg-success"><?= htmlspecialchars($r->no_surat) ?></span></td>
                            <td style="color:var(--n3);"><?= $r->tgl_pembuatan ? date('d/m/Y', strtotime($r->tgl_pembuatan)) : '-' ?></td>
                            <td><?= htmlspecialchars($r->perihal) ?></td>
                        </tr>
                        <?php endforeach; endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
