<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h5 class="fw-bold mb-0">Pengumpulan Link</h5>
        <small class="text-muted">Total <?= count($list) ?> link</small>
    </div>
    <a href="users/link_tambah" class="btn btn-primary btn-sm">
        <i class="bi bi-plus-lg me-1"></i> Tambah Link
    </a>
</div>

<div class="card mb-3">
    <div class="card-body py-2">
        <form method="get" class="d-flex gap-2">
            <input type="text" name="search" class="form-control form-control-sm" style="max-width:300px"
                placeholder="Cari URL / keterangan"
                value="<?= htmlspecialchars($filter['search']) ?>">
            <button class="btn btn-secondary btn-sm" type="submit"><i class="bi bi-search"></i></button>
            <a href="users/link" class="btn btn-light btn-sm">Reset</a>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body p-4">
        <table class="table table-hover mb-0 dt-table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>URL Link</th>
                    <th>Keterangan</th>
                    <th>Ditambahkan</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $no = 1; foreach ($list as $r): ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td>
                        <a href="<?= htmlspecialchars($r->url) ?>" target="_blank" rel="noopener" class="text-truncate d-block" style="max-width:300px">
                            <?= htmlspecialchars($r->url) ?>
                        </a>
                    </td>
                    <td><?= htmlspecialchars($r->keterangan) ?: '-' ?></td>
                    <td><?= $r->created_at ? date('d/m/Y', strtotime($r->created_at)) : '-' ?></td>
                    <td>
                        <a href="<?= htmlspecialchars($r->url) ?>" target="_blank" class="btn btn-info btn-sm">
                            <i class="bi bi-box-arrow-up-right"></i>
                        </a>
                        <a href="users/link_edit/<?= $r->id ?>" class="btn btn-warning btn-sm">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <a href="users/link_hapus/<?= $r->id ?>" class="btn btn-danger btn-sm"
                            onclick="return confirm('Hapus link ini?')">
                            <i class="bi bi-trash"></i>
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
