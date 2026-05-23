<?php $edit = isset($row); ?>
<div class="mb-4">
    <h5 class="fw-bold mb-0"><?= $edit ? 'Edit' : 'Tambah' ?> Pengguna</h5>
</div>

<div class="row">
    <div class="col-md-5">
        <div class="card">
            <div class="card-body">
                <form method="post" action="<?= current_url() ?>">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Username <span class="text-danger">*</span></label>
                        <input type="text" name="username" class="form-control <?= $edit ? 'bg-light' : '' ?>"
                            <?= $edit ? 'readonly' : 'required' ?>
                            value="<?= $edit ? htmlspecialchars($row->username) : '' ?>"
                            placeholder="Username">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Password <?= $edit ? '' : '<span class="text-danger">*</span>' ?></label>
                        <input type="password" name="password" class="form-control"
                            <?= $edit ? '' : 'required' ?>
                            placeholder="<?= $edit ? 'Kosongkan jika tidak diubah' : 'Password' ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama Lengkap <span class="text-danger">*</span></label>
                        <input type="text" name="nama_lengkap" class="form-control" required
                            value="<?= $edit ? htmlspecialchars($row->nama_lengkap) : '' ?>"
                            placeholder="Nama lengkap">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Email</label>
                        <input type="email" name="email" class="form-control"
                            value="<?= $edit ? htmlspecialchars($row->email) : '' ?>"
                            placeholder="Email">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Level</label>
                        <select name="level" class="form-select">
                            <option value="user" <?= ($edit && $row->level == 'user') ? 'selected' : '' ?>>User</option>
                            <option value="admin" <?= ($edit && $row->level == 'admin') ? 'selected' : '' ?>>Admin</option>
                        </select>
                    </div>
                    <?php if ($edit): ?>
                    <div class="mb-4">
                        <label class="form-label fw-semibold">Status</label>
                        <select name="status" class="form-select">
                            <option value="aktif" <?= $row->status == 'aktif' ? 'selected' : '' ?>>Aktif</option>
                            <option value="nonaktif" <?= $row->status == 'nonaktif' ? 'selected' : '' ?>>Nonaktif</option>
                        </select>
                    </div>
                    <?php endif; ?>
                    <div class="d-flex gap-2">
                        <button type="submit" name="btnsimpan" value="1" class="btn btn-primary">Simpan</button>
                        <a href="users/pengguna" class="btn btn-light">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
