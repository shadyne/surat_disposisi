<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h5 class="fw-bold mb-0">Surat Masuk</h5>
        <small class="text-muted">Total <?= count($list) ?> surat</small>
    </div>
    <a href="users/surat_masuk_tambah" class="btn btn-primary btn-sm">
        <i class="bi bi-plus-lg me-1"></i> Tambah
    </a>
</div>

<div class="card mb-3">
    <div class="card-body py-2">
        <form method="get" class="row g-2 align-items-end">
            <div class="col-md-4">
                <input type="text" name="search" class="form-control form-control-sm"
                    placeholder="Cari no. surat / perihal / pengirim"
                    value="<?= htmlspecialchars($filter['search']) ?>">
            </div>
            <div class="col-auto">
                <input type="date" name="tgl_dari" class="form-control form-control-sm" value="<?= $filter['tgl_dari'] ?>">
            </div>
            <div class="col-auto">
                <input type="date" name="tgl_sampai" class="form-control form-control-sm" value="<?= $filter['tgl_sampai'] ?>">
            </div>
            <div class="col-auto">
                <button class="btn btn-secondary btn-sm" type="submit"><i class="bi bi-search"></i></button>
                <a href="users/surat_masuk" class="btn btn-light btn-sm">Reset</a>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body p-4">
        <div class="table-responsive">
            <table class="table table-hover mb-0 dt-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nomor Surat</th>
                        <th>Tgl Diterima</th>
                        <th>Perihal</th>
                        <th>Pengirim</th>
                        <th>Keterangan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1; foreach ($list as $r): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= htmlspecialchars($r->no_surat) ?></td>
                        <td><?= $r->tgl_diterima ? date('d/m/Y', strtotime($r->tgl_diterima)) : '-' ?></td>
                        <td><?= htmlspecialchars($r->perihal) ?></td>
                        <td><?= htmlspecialchars($r->pengirim) ?></td>
                        <td><?= htmlspecialchars($r->keterangan) ?: '-' ?></td>
                        <td>
                            <a href="users/surat_masuk_edit/<?= $r->id ?>" class="btn btn-warning btn-sm">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <a href="users/surat_masuk_hapus/<?= $r->id ?>" class="btn btn-danger btn-sm"
                                onclick="return confirm('Hapus surat masuk ini?')">
                                <i class="bi bi-trash"></i>
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
