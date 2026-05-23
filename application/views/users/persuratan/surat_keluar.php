<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h5 class="fw-bold mb-0">Surat Keluar</h5>
        <small class="text-muted">Total <?= count($list) ?> surat</small>
    </div>
    <a href="users/surat_keluar_tambah" class="btn btn-success btn-sm">
        <i class="bi bi-plus-lg me-1"></i> Tambah
    </a>
</div>

<div class="card mb-3">
    <div class="card-body py-2">
        <form method="get" class="row g-2 align-items-end">
            <div class="col-md-3">
                <input type="text" name="search" class="form-control form-control-sm"
                    placeholder="Cari nomor / perihal / tujuan"
                    value="<?= htmlspecialchars($filter['search']) ?>">
            </div>
            <div class="col-md-2">
                <select name="id_klasifikasi" class="form-select form-select-sm">
                    <option value="">Semua klasifikasi</option>
                    <?php foreach ($klasifikasi as $k): ?>
                    <option value="<?= $k->id_klasifikasi ?>" <?= $filter['id_klasifikasi'] == $k->id_klasifikasi ? 'selected' : '' ?>>
                        <?= htmlspecialchars($k->kode) ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-auto">
                <input type="date" name="tgl_dari" class="form-control form-control-sm" value="<?= $filter['tgl_dari'] ?>">
            </div>
            <div class="col-auto">
                <input type="date" name="tgl_sampai" class="form-control form-control-sm" value="<?= $filter['tgl_sampai'] ?>">
            </div>
            <div class="col-auto">
                <button class="btn btn-secondary btn-sm" type="submit"><i class="bi bi-search"></i></button>
                <a href="users/surat_keluar" class="btn btn-light btn-sm">Reset</a>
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
                        <th>Nomor</th>
                        <th>Kode Klasifikasi</th>
                        <th>Kode Pengolah Penandatangan</th>
                        <th>No. Urut</th>
                        <th>Tanggal</th>
                        <th>Tujuan</th>
                        <th>Isi Ringkas / Hal</th>
                        <th>Lam</th>
                        <th>Tembusan</th>
                        <th>Jml No. Dipakai</th>
                        <th>Catatan / Keterangan</th>
                        <th>Tgl Pelaksanaan</th>
                        <th>Unit Pengolah / Pembuat</th>
                        <th>Jenis Naskah Dinas</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($list as $r): ?>
                    <tr>
                        <td><small><?= htmlspecialchars($r->no_surat) ?></small></td>
                        <td><span class="badge bg-primary"><?= htmlspecialchars($r->kode) ?></span></td>
                        <td><small><?= htmlspecialchars($r->kode_pengolah) ?></small></td>
                        <td class="text-center"><strong><?= str_pad($r->no_agenda, 3, '0', STR_PAD_LEFT) ?></strong></td>
                        <td><?= $r->tgl_pembuatan ? date('d/m/Y', strtotime($r->tgl_pembuatan)) : '-' ?></td>
                        <td><?= htmlspecialchars($r->tujuan) ?></td>
                        <td><?= htmlspecialchars($r->perihal) ?></td>
                        <td class="text-center"><?= htmlspecialchars($r->lampiran) ?></td>
                        <td><?= htmlspecialchars($r->tembusan) ?></td>
                        <td class="text-center"><?= $r->jumlah_no_dipakai ?></td>
                        <td><?= htmlspecialchars($r->catatan) ?></td>
                        <td><?= $r->tgl_pelaksanaan ? date('d/m/Y', strtotime($r->tgl_pelaksanaan)) : '-' ?></td>
                        <td><?= htmlspecialchars($r->unit_pengolah) ?></td>
                        <td><?= htmlspecialchars($r->jenis_naskah) ?></td>
                        <td>
                            <a href="users/surat_keluar_edit/<?= $r->id ?>" class="btn btn-warning btn-sm">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <a href="users/surat_keluar_hapus/<?= $r->id ?>" class="btn btn-danger btn-sm"
                                onclick="return confirm('Hapus surat keluar ini?')">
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
