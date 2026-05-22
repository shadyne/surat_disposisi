<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h5 class="fw-bold mb-0">Beranda</h5>
        <small class="text-muted">Selamat datang di SINOPAL</small>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-3 col-sm-6">
        <div class="stat-card" style="background: linear-gradient(135deg, #3b82f6, #2563eb);">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="number"><?= $count_sm ?></div>
                    <div class="label">Surat Masuk</div>
                </div>
                <i class="bi bi-envelope-arrow-down" style="font-size:28px;opacity:.6"></i>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="stat-card" style="background: linear-gradient(135deg, #10b981, #059669);">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="number"><?= $count_sk ?></div>
                    <div class="label">Surat Keluar</div>
                </div>
                <i class="bi bi-envelope-arrow-up" style="font-size:28px;opacity:.6"></i>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="stat-card" style="background: linear-gradient(135deg, #f59e0b, #d97706);">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="number"><?= $count_klas ?></div>
                    <div class="label">Klasifikasi Surat</div>
                </div>
                <i class="bi bi-tag" style="font-size:28px;opacity:.6"></i>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="stat-card" style="background: linear-gradient(135deg, #8b5cf6, #7c3aed);">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="number"><?= $count_link ?></div>
                    <div class="label">Pengumpulan Link</div>
                </div>
                <i class="bi bi-link-45deg" style="font-size:28px;opacity:.6"></i>
            </div>
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-envelope-arrow-down me-2 text-primary"></i>Surat Masuk Terbaru</span>
                <a href="users/surat_masuk" class="btn btn-primary btn-sm">Lihat Semua</a>
            </div>
            <div class="card-body p-0">
                <table class="table table-hover mb-0">
                    <thead><tr><th>No. Surat</th><th>Tgl Diterima</th><th>Perihal</th></tr></thead>
                    <tbody>
                        <?php if (empty($recent_sm)): ?>
                        <tr><td colspan="3" class="text-center text-muted py-4">Belum ada data</td></tr>
                        <?php else: foreach (array_slice($recent_sm, 0, 5) as $r): ?>
                        <tr>
                            <td><?= htmlspecialchars($r->no_surat) ?></td>
                            <td><?= $r->tgl_diterima ? date('d/m/Y', strtotime($r->tgl_diterima)) : '-' ?></td>
                            <td><?= htmlspecialchars($r->perihal) ?></td>
                        </tr>
                        <?php endforeach; endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-envelope-arrow-up me-2 text-success"></i>Surat Keluar Terbaru</span>
                <a href="users/surat_keluar" class="btn btn-success btn-sm">Lihat Semua</a>
            </div>
            <div class="card-body p-0">
                <table class="table table-hover mb-0">
                    <thead><tr><th>No. Surat</th><th>Tgl Buat</th><th>Perihal</th></tr></thead>
                    <tbody>
                        <?php if (empty($recent_sk)): ?>
                        <tr><td colspan="3" class="text-center text-muted py-4">Belum ada data</td></tr>
                        <?php else: foreach (array_slice($recent_sk, 0, 5) as $r): ?>
                        <tr>
                            <td><?= htmlspecialchars($r->no_surat) ?></td>
                            <td><?= $r->tgl_pembuatan ? date('d/m/Y', strtotime($r->tgl_pembuatan)) : '-' ?></td>
                            <td><?= htmlspecialchars($r->perihal) ?></td>
                        </tr>
                        <?php endforeach; endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
