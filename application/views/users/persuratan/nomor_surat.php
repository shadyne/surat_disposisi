<div class="mb-4">
    <h5 class="fw-bold mb-0">Nomor Surat Otomatis</h5>
    <small class="text-muted">Generate nomor surat sesuai format baku</small>
</div>

<div class="row g-3">
    <div class="col-md-7">
        <div class="card">
            <div class="card-header">Form Generate</div>
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label fw-semibold">Klasifikasi Surat</label>
                    <select id="selKlas" class="form-select" onchange="updateNomor()">
                        <option value="" data-kode="">-- Pilih --</option>
                        <?php foreach ($klasifikasi as $k): ?>
                        <option value="<?= $k->id_klasifikasi ?>" data-kode="<?= htmlspecialchars($k->kode) ?>">
                            <?= htmlspecialchars($k->kode . ' – ' . $k->keterangan) ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Kode Pengolah Unit</label>
                    <input type="text" class="form-control bg-light" value="F.XVIII.15.2" readonly>
                </div>
                <div class="row g-2 mb-4">
                    <div class="col">
                        <label class="form-label fw-semibold">Nomor Agenda</label>
                        <input type="number" id="inpAgenda" class="form-control" placeholder="52" min="1" oninput="updateNomor()">
                        <div class="form-text">Akan jadi 3 digit, misal: 052</div>
                    </div>
                    <div class="col">
                        <label class="form-label fw-semibold">Tahun</label>
                        <input type="number" id="inpTahun" class="form-control" value="<?= date('Y') ?>" oninput="updateNomor()">
                    </div>
                </div>

                <div id="hasilBox" class="d-none">
                    <div class="alert alert-success py-3 mb-3">
                        <div class="text-muted mb-1" style="font-size:12px;">Nomor Surat</div>
                        <div id="hasilNomor" class="fw-bold" style="font-size:18px;word-break:break-all;"></div>
                    </div>
                    <button class="btn btn-outline-success btn-sm" onclick="salinNomor()">
                        <i class="bi bi-clipboard me-1"></i> Salin
                    </button>
                    <span id="salinInfo" class="text-success ms-2 d-none" style="font-size:13px;">Disalin!</span>
                </div>

                <div id="placeholder" class="text-muted" style="font-size:13px;">
                    Isi semua field di atas untuk melihat nomor surat.
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-5">
        <div class="card">
            <div class="card-header">Format Nomor Surat</div>
            <div class="card-body">
                <code class="d-block mb-3" style="font-size:13px;">KH.04.02/F.XVIII.15.2/052/2026</code>
                <table class="table table-sm table-borderless mb-0" style="font-size:13px;">
                    <tr><td class="text-muted">KH.04.02</td><td>Kode klasifikasi surat</td></tr>
                    <tr><td class="text-muted">F.XVIII.15.2</td><td>Kode pengolah unit</td></tr>
                    <tr><td class="text-muted">052</td><td>No. urut agenda (3 digit)</td></tr>
                    <tr><td class="text-muted">2026</td><td>Tahun periode</td></tr>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
function updateNomor() {
    var sel = document.getElementById('selKlas');
    var kode = sel.options[sel.selectedIndex].getAttribute('data-kode');
    var agenda = document.getElementById('inpAgenda').value;
    var tahun = document.getElementById('inpTahun').value;

    if (!kode || !agenda || !tahun) {
        document.getElementById('hasilBox').classList.add('d-none');
        document.getElementById('placeholder').classList.remove('d-none');
        return;
    }

    var noUrut = String(parseInt(agenda)).padStart(3, '0');
    var nomor = kode + '/F.XVIII.15.2/' + noUrut + '/' + tahun;

    document.getElementById('hasilNomor').textContent = nomor;
    document.getElementById('hasilBox').classList.remove('d-none');
    document.getElementById('placeholder').classList.add('d-none');
    document.getElementById('salinInfo').classList.add('d-none');
}

function salinNomor() {
    var nomor = document.getElementById('hasilNomor').textContent;
    navigator.clipboard.writeText(nomor).then(function() {
        var info = document.getElementById('salinInfo');
        info.classList.remove('d-none');
        setTimeout(function() { info.classList.add('d-none'); }, 2000);
    });
}
</script>
