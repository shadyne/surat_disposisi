<html><head><meta charset="UTF-8"></head><body>
<table border="1">
    <tr>
        <th colspan="6" style="text-align:center;font-size:14pt;"><b>LAPORAN SURAT MASUK - SINOPAL</b></th>
    </tr>
    <tr>
        <th colspan="6">Tanggal Cetak: <?php echo date('d/m/Y H:i'); ?></th>
    </tr>
    <tr>
        <th style="background:#275555;color:#fff;">No</th>
        <th style="background:#275555;color:#fff;">Nomor Surat</th>
        <th style="background:#275555;color:#fff;">Tgl Diterima</th>
        <th style="background:#275555;color:#fff;">Perihal</th>
        <th style="background:#275555;color:#fff;">Pengirim</th>
        <th style="background:#275555;color:#fff;">Keterangan</th>
    </tr>
    <?php $no = 1; foreach ($list as $r) : ?>
    <tr>
        <td><?php echo $no++; ?></td>
        <td><?php echo $r->no_surat; ?></td>
        <td><?php echo $r->tgl_diterima ? date('d/m/Y', strtotime($r->tgl_diterima)) : '-'; ?></td>
        <td><?php echo $r->perihal; ?></td>
        <td><?php echo $r->pengirim; ?></td>
        <td><?php echo $r->keterangan; ?></td>
    </tr>
    <?php endforeach; ?>
</table>
</body></html>
