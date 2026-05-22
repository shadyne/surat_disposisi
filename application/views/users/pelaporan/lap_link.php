<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h5 class="fw-bold mb-0">Laporan Pengumpulan Link</h5>
        <small class="text-muted">Total <?= count($list) ?> data</small>
    </div>
    <a href="users/export_link?<?= http_build_query($filter) ?>" class="btn btn-success btn-sm">
        <i class="bi bi-file-earmark-excel me-1"></i> Export Excel
    </a>
</div>

<div class="card mb-3">
    <div class="card-body py-2">
        <form method="get" class="d-flex gap-2">
            <input type="text" name="search" class="form-control form-control-sm" style="max-width:300px"
                placeholder="Cari URL / keterangan"
                value="<?= htmlspecialchars($filter['search']) ?>">
            <button class="btn btn-secondary btn-sm" type="submit"><i class="bi bi-search"></i></button>
            <a href="users/lap_link" class="btn btn-light btn-sm">Reset</a>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body p-0">
        <table class="table table-hover mb-0 dt-table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>URL Link</th>
                    <th>Keterangan</th>
                    <th>Ditambahkan</th>
                </tr>
            </thead>
            <tbody>
                <?php $no = 1; foreach ($list as $r): ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><a href="<?= htmlspecialchars($r->url) ?>" target="_blank"><?= htmlspecialchars($r->url) ?></a></td>
                    <td><?= htmlspecialchars($r->keterangan) ?: '-' ?></td>
                    <td><?= $r->created_at ? date('d/m/Y', strtotime($r->created_at)) : '-' ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
