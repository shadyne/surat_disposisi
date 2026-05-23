<html>
<head><meta charset="UTF-8"></head>
<body>
<table border="1" style="border-collapse:collapse;font-family:Arial;font-size:11pt;">
    <tr>
        <td colspan="14" style="text-align:center;font-size:14pt;font-weight:bold;padding:8px;">
            AGENDA SURAT KELUAR <?= date('Y') ?> PRODI D3 RMIK CIREBON
        </td>
    </tr>
    <tr>
        <td colspan="14" style="padding:4px 8px;font-size:10pt;">
            Tanggal cetak: <?= date('d/m/Y H:i') ?>
        </td>
    </tr>
    <tr>
        <th style="background:#1F2233;color:#fff;padding:6px 8px;">Nomor</th>
        <th style="background:#1F2233;color:#fff;padding:6px 8px;">Kode Klasifikasi</th>
        <th style="background:#1F2233;color:#fff;padding:6px 8px;">Kode Pengolah Penandatangan</th>
        <th style="background:#1F2233;color:#fff;padding:6px 8px;">No. Urut</th>
        <th style="background:#1F2233;color:#fff;padding:6px 8px;">Tanggal</th>
        <th style="background:#1F2233;color:#fff;padding:6px 8px;">Tujuan</th>
        <th style="background:#1F2233;color:#fff;padding:6px 8px;">Isi Ringkas / Hal</th>
        <th style="background:#1F2233;color:#fff;padding:6px 8px;">Lam</th>
        <th style="background:#1F2233;color:#fff;padding:6px 8px;">Tembusan</th>
        <th style="background:#1F2233;color:#fff;padding:6px 8px;">Jumlah No. Dipakai</th>
        <th style="background:#1F2233;color:#fff;padding:6px 8px;">Catatan / Keterangan</th>
        <th style="background:#1F2233;color:#fff;padding:6px 8px;">Tanggal Pelaksanaan</th>
        <th style="background:#1F2233;color:#fff;padding:6px 8px;">Unit Pengolah / Pembuat Surat</th>
        <th style="background:#1F2233;color:#fff;padding:6px 8px;">Jenis Naskah Dinas</th>
    </tr>
    <?php foreach ($list as $r): ?>
    <tr>
        <td style="padding:5px 8px;"><?= $r->no_surat ?></td>
        <td style="padding:5px 8px;"><?= $r->kode ?></td>
        <td style="padding:5px 8px;"><?= $r->kode_pengolah ?></td>
        <td style="padding:5px 8px;text-align:center;"><?= str_pad($r->no_agenda, 3, '0', STR_PAD_LEFT) ?></td>
        <td style="padding:5px 8px;"><?= $r->tgl_pembuatan ? date('d/m/Y', strtotime($r->tgl_pembuatan)) : '-' ?></td>
        <td style="padding:5px 8px;"><?= $r->tujuan ?></td>
        <td style="padding:5px 8px;"><?= $r->perihal ?></td>
        <td style="padding:5px 8px;text-align:center;"><?= $r->lampiran ?></td>
        <td style="padding:5px 8px;"><?= $r->tembusan ?></td>
        <td style="padding:5px 8px;text-align:center;"><?= $r->jumlah_no_dipakai ?></td>
        <td style="padding:5px 8px;"><?= $r->catatan ?></td>
        <td style="padding:5px 8px;"><?= $r->tgl_pelaksanaan ? date('d/m/Y', strtotime($r->tgl_pelaksanaan)) : '-' ?></td>
        <td style="padding:5px 8px;"><?= $r->unit_pengolah ?></td>
        <td style="padding:5px 8px;"><?= $r->jenis_naskah ?></td>
    </tr>
    <?php endforeach; ?>
</table>
</body>
</html>
