<?php $edit = isset($row); ?>
<div class="mb-4">
    <h5 class="fw-bold mb-0"><?= $edit ? 'Edit' : 'Tambah' ?> Klasifikasi Surat</h5>
</div>

<div class="row">
    <div class="col-md-5">
        <div class="card">
            <div class="card-body">
                <form method="post" action="<?= current_url() ?>">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Kode <span class="text-danger">*</span></label>
                        <input type="text" name="kode" class="form-control text-uppercase" required
                            placeholder="Contoh: KH.04.02"
                            value="<?= $edit ? htmlspecialchars($row->kode) : '' ?>">
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-semibold">Keterangan <span class="text-danger">*</span></label>
                        <input type="text" name="keterangan" class="form-control" required
                            placeholder="Keterangan klasifikasi"
                            value="<?= $edit ? htmlspecialchars($row->keterangan) : '' ?>">
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" name="btnsimpan" value="1" class="btn btn-primary">Simpan</button>
                        <a href="users/klasifikasi" class="btn btn-light">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
