<?php $edit = isset($row); ?>
<div class="mb-4">
    <h5 class="fw-bold mb-0"><?= $edit ? 'Edit' : 'Tambah' ?> Surat Keluar</h5>
</div>

<div class="row">
    <div class="col-md-9">
        <div class="card">
            <div class="card-body">
                <form method="post">
                    <div class="row g-3 mb-3">
                        <div class="col-md-7">
                            <label class="form-label fw-semibold">Klasifikasi Surat <span class="text-danger">*</span></label>
                            <select name="id_klasifikasi" class="form-select" required id="selKlas" onchange="updatePreview()">
                                <option value="">-- Pilih Klasifikasi --</option>
                                <?php foreach ($klasifikasi as $k): ?>
                                <option value="<?= $k->id_klasifikasi ?>" data-kode="<?= htmlspecialchars($k->kode) ?>"
                                    <?= ($edit && $row->id_klasifikasi == $k->id_klasifikasi) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($k->kode . ' – ' . $k->keterangan) ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-5">
                            <label class="form-label fw-semibold">Kode Pengolah Penandatangan</label>
                            <input type="text" class="form-control bg-light" value="F.XVIII.15.2" readonly>
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-2">
                            <label class="form-label fw-semibold">No. Urut <span class="text-danger">*</span></label>
                            <input type="number" name="no_agenda" id="inpAgenda" class="form-control" required min="1"
                                placeholder="52" onkeyup="updatePreview()"
                                value="<?= $edit ? htmlspecialchars($row->no_agenda) : '' ?>">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-semibold">Tanggal <span class="text-danger">*</span></label>
                            <input type="date" name="tgl_pembuatan" id="inpTgl" class="form-control" required
                                onchange="updatePreview()"
                                value="<?= $edit ? $row->tgl_pembuatan : date('Y-m-d') ?>">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label fw-semibold">Lam</label>
                            <input type="text" name="lampiran" class="form-control"
                                placeholder="-"
                                value="<?= $edit ? htmlspecialchars($row->lampiran) : '-' ?>">
                            <div class="form-text">Jumlah lampiran</div>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label fw-semibold">Jml No. Dipakai</label>
                            <input type="number" name="jumlah_no_dipakai" class="form-control" min="1"
                                value="<?= $edit ? $row->jumlah_no_dipakai : 1 ?>">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-semibold">Jenis Naskah <span class="text-danger">*</span></label>
                            <select name="jenis_naskah" class="form-select" required>
                                <?php
                                $jenis = ['Surat Keputusan','Surat Edaran','Surat Perintah','Surat Undangan','Nota Dinas','Surat Keterangan','Surat Tugas','Pengumuman','Lainnya'];
                                foreach ($jenis as $j):
                                    $sel = ($edit && $row->jenis_naskah == $j) ? 'selected' : '';
                                ?>
                                <option value="<?= $j ?>" <?= $sel ?>><?= $j ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Preview Nomor Surat</label>
                        <input type="text" id="previewNomor" class="form-control bg-light fw-bold text-primary" readonly
                            placeholder="Terisi otomatis"
                            value="<?= $edit ? htmlspecialchars($row->no_surat) : '' ?>">
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Tujuan <span class="text-danger">*</span></label>
                        <input type="text" name="tujuan" class="form-control" required
                            placeholder="Nama instansi / penerima"
                            value="<?= $edit ? htmlspecialchars($row->tujuan) : '' ?>">
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-semibold">Isi Ringkas / Hal <span class="text-danger">*</span></label>
                        <input type="text" name="perihal" class="form-control" required
                            placeholder="Isi ringkas perihal surat"
                            value="<?= $edit ? htmlspecialchars($row->perihal) : '' ?>">
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" name="btnsimpan" class="btn btn-success">Simpan</button>
                        <a href="users/surat_keluar" class="btn btn-light">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function updatePreview() {
    var sel = document.getElementById('selKlas');
    var kode = sel.options[sel.selectedIndex]?.getAttribute('data-kode') || '';
    var agenda = document.getElementById('inpAgenda').value;
    var tgl = document.getElementById('inpTgl').value;
    var tahun = tgl ? tgl.substring(0,4) : '<?= date('Y') ?>';
    var agStr = agenda ? String(parseInt(agenda)).padStart(3,'0') : '___';
    document.getElementById('previewNomor').value = kode && agenda && tgl
        ? kode + '/F.XVIII.15.2/' + agStr + '/' + tahun : '';
}
updatePreview();
</script>
