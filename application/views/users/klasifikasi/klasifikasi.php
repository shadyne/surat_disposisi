<?php $isAdmin = ($user->row()->level == 'admin'); ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h5 class="fw-bold mb-0">Daftar Klasifikasi Surat</h5>
        <small class="text-muted">Total <?= count($list) ?> klasifikasi</small>
    </div>
    <?php if ($isAdmin): ?>
    <div class="d-flex gap-2">
        <a href="users/klasifikasi_tambah" class="btn btn-primary btn-sm">
            <i class="bi bi-plus-lg me-1"></i> Tambah
        </a>
        <button class="btn btn-outline-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalImport">
            <i class="bi bi-upload me-1"></i> Import CSV
        </button>
    </div>
    <?php endif; ?>
</div>

<div class="card mb-3">
    <div class="card-body py-2">
        <form method="get" class="d-flex gap-2">
            <input type="text" name="search" class="form-control form-control-sm" style="max-width:300px"
                placeholder="Cari kode / keterangan"
                value="<?= htmlspecialchars($filter['search']) ?>">
            <button class="btn btn-secondary btn-sm" type="submit"><i class="bi bi-search"></i></button>
            <a href="users/klasifikasi" class="btn btn-light btn-sm">Reset</a>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body p-4">
        <table class="table table-hover mb-0 dt-table">
            <thead>
                <tr>
                    <th width="50">No</th>
                    <th>Kode</th>
                    <th>Keterangan</th>
                    <?php if ($isAdmin): ?><th width="100">Aksi</th><?php endif; ?>
                </tr>
            </thead>
            <tbody>
                <?php $no = 1; foreach ($list as $r): ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><span class="badge bg-primary"><?= htmlspecialchars($r->kode) ?></span></td>
                    <td><?= htmlspecialchars($r->keterangan) ?></td>
                    <?php if ($isAdmin): ?>
                    <td>
                        <a href="users/klasifikasi_edit/<?= $r->id_klasifikasi ?>" class="btn btn-warning btn-sm"><i class="bi bi-pencil"></i></a>
                        <a href="users/klasifikasi_hapus/<?= $r->id_klasifikasi ?>" class="btn btn-danger btn-sm"
                            onclick="return confirm('Hapus klasifikasi ini?')"><i class="bi bi-trash"></i></a>
                    </td>
                    <?php endif; ?>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php if ($isAdmin): ?>
<div class="modal fade" id="modalImport" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Import Klasifikasi dari CSV</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="<?= site_url('users/klasifikasi_import') ?>" method="post" enctype="multipart/form-data">
                <div class="modal-body">
                    <div class="alert alert-info">
                        Format CSV: kolom 1 = Kode, kolom 2 = Keterangan. Baris pertama diabaikan (header).
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Pilih File CSV</label>
                        <input type="file" name="file_csv" accept=".csv" required class="form-control">
                    </div>
                    <pre class="bg-light p-2 rounded" style="font-size:12px;">Kode,Keterangan
KH.04.02,Keuangan Administrasi
PD.00.01,Pendidikan</pre>
                </div>
                <div class="modal-footer">
                    <button type="submit" name="btnimport" value="1" class="btn btn-primary">Import</button>
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php endif; ?>
