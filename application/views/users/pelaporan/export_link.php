<html><head><meta charset="UTF-8"></head><body>
<table border="1">
    <tr>
        <th colspan="4" style="text-align:center;font-size:14pt;"><b>LAPORAN PENGUMPULAN LINK - SINOPAL</b></th>
    </tr>
    <tr>
        <th colspan="4">Tanggal Cetak: <?php echo date('d/m/Y H:i'); ?></th>
    </tr>
    <tr>
        <th style="background:#275555;color:#fff;">No</th>
        <th style="background:#275555;color:#fff;">URL Link</th>
        <th style="background:#275555;color:#fff;">Keterangan</th>
        <th style="background:#275555;color:#fff;">Ditambahkan</th>
    </tr>
    <?php $no = 1; foreach ($list as $r) : ?>
    <tr>
        <td><?php echo $no++; ?></td>
        <td><?php echo $r->url; ?></td>
        <td><?php echo $r->keterangan; ?></td>
        <td><?php echo $r->created_at ? date('d/m/Y', strtotime($r->created_at)) : '-'; ?></td>
    </tr>
    <?php endforeach; ?>
</table>
</body></html>
