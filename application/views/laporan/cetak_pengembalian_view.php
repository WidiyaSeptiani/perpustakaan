<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Pengembalian</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; margin: 20px; }
        h2 { text-align: center; margin-bottom: 4px; }
        .sub { text-align: center; margin-bottom: 16px; color: #555; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th { background: #27ae60; color: #fff; padding: 6px 8px; text-align: left; }
        td { padding: 5px 8px; border-bottom: 1px solid #ddd; }
        tr:nth-child(even) td { background: #f0faf4; }
        .footer { margin-top: 20px; text-align: right; font-size: 11px; color: #888; }
        @media print { .no-print { display: none; } }
    </style>
</head>
<body>
    <h2>LAPORAN DATA PENGEMBALIAN</h2>
    <p class="sub">
        Perpustakaan &mdash; Periode: 
        <?php echo $tgl_awal ? date('d M Y', strtotime($tgl_awal)) : 'Semua' ?>
        s/d
        <?php echo $tgl_akhir ? date('d M Y', strtotime($tgl_akhir)) : 'Semua' ?>
        &mdash; Dicetak: <?php echo date('d M Y H:i') ?>
    </p>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Kode Pinjam</th>
                <th>Nama Anggota</th>
                <th>Petugas</th>
                <th>Tgl Pinjam</th>
                <th>Jml Buku</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
        <?php $no = 1; foreach($list as $row): ?>
            <tr>
                <td><?php echo $no++ ?></td>
                <td><?php echo $row->ID_PINJAM ?></td>
                <td><?php echo $row->FULL_NAME ?></td>
                <td><?php echo $row->FULLNAME ?></td>
                <td><?php echo date('d M Y', strtotime($row->TGL_PINJAM)) ?></td>
                <td><?php echo $row->JML_BUKU ?></td>
                <td><?php echo $row->STATS ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    <p class="footer">Total: <?php echo count($list) ?> transaksi pengembalian</p>
    <div class="no-print" style="margin-top:20px; text-align:center">
        <button onclick="window.print()" style="padding:8px 24px;background:#27ae60;color:#fff;border:none;cursor:pointer;border-radius:4px;">
            &#128438; Cetak
        </button>
    </div>
</body>
</html>
