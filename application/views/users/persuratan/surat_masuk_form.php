<?php $edit = isset($row); ?>
<div class="mb-4">
    <h5 class="fw-bold mb-0"><?= $edit ? 'Edit' : 'Tambah' ?> Surat Masuk</h5>
</div>

<div class="row">
    <div class="col-md-7">
        <div class="card">
            <div class="card-body">
                <form method="post" action="<?= current_url() ?>">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nomor Surat <span class="text-danger">*</span></label>
                        <input type="text" name="no_surat" class="form-control" required
                            placeholder="001/ABC/2026"
                            value="<?= $edit ? htmlspecialchars($row->no_surat) : '' ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Tanggal Diterima <span class="text-danger">*</span></label>
                        <input type="date" name="tgl_diterima" class="form-control" required
                            value="<?= $edit ? $row->tgl_diterima : date('Y-m-d') ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Perihal <span class="text-danger">*</span></label>
                        <input type="text" name="perihal" class="form-control" required
                            placeholder="Perihal surat"
                            value="<?= $edit ? htmlspecialchars($row->perihal) : '' ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Pengirim <span class="text-danger">*</span></label>
                        <input type="text" name="pengirim" class="form-control" required
                            placeholder="Nama instansi / pengirim"
                            value="<?= $edit ? htmlspecialchars($row->pengirim) : '' ?>">
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-semibold">Keterangan</label>
                        <textarea name="keterangan" class="form-control" rows="3"
                            placeholder="Keterangan (opsional)"><?= $edit ? htmlspecialchars($row->keterangan) : '' ?></textarea>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" name="btnsimpan" value="1" class="btn btn-primary">Simpan</button>
                        <a href="users/surat_masuk" class="btn btn-light">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
