<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Buku</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; margin: 20px; }
        h2 { text-align: center; margin-bottom: 4px; }
        .sub { text-align: center; margin-bottom: 16px; color: #555; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th { background: #2c3e50; color: #fff; padding: 6px 8px; text-align: left; }
        td { padding: 5px 8px; border-bottom: 1px solid #ddd; }
        tr:nth-child(even) td { background: #f5f5f5; }
        .footer { margin-top: 20px; text-align: right; font-size: 11px; color: #888; }
        @media print { .no-print { display: none; } }
    </style>
</head>
<body>
    <h2>LAPORAN DATA BUKU</h2>
    <p class="sub">Perpustakaan &mdash; Dicetak: <?php echo date('d M Y H:i') ?></p>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Kode Buku</th>
                <th>Judul</th>
                <th>Penulis</th>
                <th>Penerbit</th>
                <th>Tahun</th>
                <th>Stok</th>
                <th>Dipinjam</th>
            </tr>
        </thead>
        <tbody>
        <?php $no = 1; foreach($list as $row): ?>
            <tr>
                <td><?php echo $no++ ?></td>
                <td><?php echo $row->ID_BUKU ?></td>
                <td><?php echo $row->TITLE ?></td>
                <td><?php echo $row->AUTHOR ?></td>
                <td><?php echo $row->PUBLISHER ?></td>
                <td><?php echo $row->YEAR ?></td>
                <td><?php echo $row->QTY ?></td>
                <td><?php echo $row->KELUAR ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    <p class="footer">Total: <?php echo count($list) ?> buku</p>
    <div class="no-print" style="margin-top:20px; text-align:center">
        <button onclick="window.print()" style="padding:8px 24px;background:#2c3e50;color:#fff;border:none;cursor:pointer;border-radius:4px;">
            &#128438; Cetak
        </button>
    </div>
</body>
</html>
