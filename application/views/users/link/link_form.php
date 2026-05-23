<?php $edit = isset($row); ?>
<div class="mb-4">
    <h5 class="fw-bold mb-0"><?= $edit ? 'Edit' : 'Tambah' ?> Link</h5>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-body">
                <form method="post" action="<?= current_url() ?>">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">URL Link <span class="text-danger">*</span></label>
                        <input type="url" name="url" class="form-control" required
                            placeholder="https://contoh.com/link"
                            value="<?= $edit ? htmlspecialchars($row->url) : '' ?>">
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-semibold">Keterangan</label>
                        <textarea name="keterangan" class="form-control" rows="3"
                            placeholder="Keterangan link (opsional)"><?= $edit ? htmlspecialchars($row->keterangan) : '' ?></textarea>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" name="btnsimpan" value="1" class="btn btn-primary">Simpan</button>
                        <a href="users/link" class="btn btn-light">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
