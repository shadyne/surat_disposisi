<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h5 class="fw-bold mb-0">Manajemen Pengguna</h5>
        <small class="text-muted">Total <?= count($list) ?> pengguna</small>
    </div>
    <a href="users/pengguna_tambah" class="btn btn-primary btn-sm">
        <i class="bi bi-plus-lg me-1"></i> Tambah Pengguna
    </a>
</div>

<div class="card">
    <div class="card-body p-4">
        <table class="table table-hover mb-0 dt-table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Username</th>
                    <th>Nama Lengkap</th>
                    <th>Email</th>
                    <th>Level</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $no = 1; foreach ($list as $r): ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><strong><?= htmlspecialchars($r->username) ?></strong></td>
                    <td><?= htmlspecialchars($r->nama_lengkap) ?></td>
                    <td><?= htmlspecialchars($r->email) ?></td>
                    <td>
                        <span class="badge <?= $r->level == 'admin' ? 'bg-danger' : 'bg-secondary' ?>">
                            <?= ucfirst($r->level) ?>
                        </span>
                    </td>
                    <td>
                        <span class="badge <?= $r->status == 'aktif' ? 'bg-success' : 'bg-secondary' ?>">
                            <?= ucfirst($r->status) ?>
                        </span>
                    </td>
                    <td>
                        <a href="users/pengguna_edit/<?= $r->id_user ?>" class="btn btn-warning btn-sm">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <a href="users/pengguna_hapus/<?= $r->id_user ?>" class="btn btn-danger btn-sm"
                            onclick="return confirm('Hapus pengguna ini?')">
                            <i class="bi bi-trash"></i>
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
