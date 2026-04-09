<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Bukti <?php echo ($pinjam->STATS=='Sudah Kembali') ? 'Pengembalian' : 'Peminjaman' ?> - <?php echo $pinjam->ID_PINJAM ?></title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 13px; margin: 30px; color: #333; }
        .header { text-align: center; border-bottom: 2px solid #333; padding-bottom: 14px; margin-bottom: 20px; }
        .header h2 { margin: 0 0 4px; font-size: 18px; }
        .header p { margin: 0; font-size: 12px; color: #555; }
        .section-title { font-weight: 700; font-size: 13px; margin: 16px 0 8px; border-bottom: 1px solid #ddd; padding-bottom: 4px; }
        table { width: 100%; border-collapse: collapse; }
        .info-table td { padding: 4px 8px 4px 0; font-size: 13px; }
        .info-table td:first-child { width: 140px; color: #666; }
        .buku-table th { background: #f5f5f5; padding: 7px 10px; text-align: left; font-size: 12px; border: 1px solid #ddd; }
        .buku-table td { padding: 7px 10px; border: 1px solid #ddd; font-size: 12px; }
        .footer { margin-top: 40px; display: flex; justify-content: space-between; }
        .ttd { text-align: center; width: 200px; }
        .ttd .line { border-top: 1px solid #333; margin-top: 60px; padding-top: 4px; font-size: 12px; }
        .badge { display: inline-block; padding: 2px 10px; border-radius: 20px; font-size: 11px; font-weight: 600; }
        .badge-pinjam { background: #e8f5e9; color: #2e7d32; }
        .badge-kembali { background: #e3f2fd; color: #1565c0; }
        @media print { .no-print { display: none; } }
    </style>
</head>
<body>
    <?php $sudahKembali = ($pinjam->STATS == 'Sudah Kembali'); ?>
    <div class="header">
        <h2><?php echo $sudahKembali ? 'BUKTI PENGEMBALIAN BUKU' : 'BUKTI PEMINJAMAN BUKU' ?></h2>
        <p><?php echo $perpus ? $perpus->NAMA_P : 'Perpustakaan' ?></p>
        <?php if($perpus && $perpus->ALAMAT_P): ?>
        <p><?php echo $perpus->ALAMAT_P ?></p>
        <?php endif; ?>
    </div>

    <div class="section-title">Data <?php echo $sudahKembali ? 'Pengembalian' : 'Peminjaman' ?></div>
    <table class="info-table">
        <tr><td>Kode Peminjaman</td><td>: <strong><?php echo $pinjam->ID_PINJAM ?></strong></td></tr>
        <tr><td>Tanggal Pinjam</td><td>: <?php echo date('d M Y', strtotime($pinjam->TGL_PINJAM)) ?></td></tr>
        <tr><td>Batas Kembali</td><td>: <?php echo date('d M Y', strtotime(!empty($pinjam->TGL_BATAS_KEMBALI) ? $pinjam->TGL_BATAS_KEMBALI : date('Y-m-d', strtotime('+7 day', strtotime($pinjam->TGL_PINJAM))))) ?></td></tr>
        <?php if($sudahKembali): ?>
        <?php
            // Ambil tanggal kembali dari buku pertama
            $tglKembali = null;
            foreach($bukuList as $b){ if($b->TGL_KEMBALI){ $tglKembali = $b->TGL_KEMBALI; break; } }
        ?>
        <tr><td>Tanggal Kembali</td><td>: <?php echo $tglKembali ? date('d M Y', strtotime($tglKembali)) : '-' ?></td></tr>
        <?php endif; ?>
        <tr><td>Status</td><td>: <span class="badge <?php echo $sudahKembali?'badge-kembali':'badge-pinjam' ?>"><?php echo $pinjam->STATS ?></span></td></tr>
    </table>

    <div class="section-title">Data Anggota</div>
    <table class="info-table">
        <tr><td>ID Anggota</td><td>: <?php echo $anggota->ID_ANGGOTA ?></td></tr>
        <tr><td>Nama</td><td>: <?php echo $anggota->FULL_NAME ?></td></tr>
        <tr><td>No. Telepon</td><td>: <?php echo $anggota->TELP ?></td></tr>
        <tr><td>Alamat</td><td>: <?php echo $anggota->ALAMAT ?></td></tr>
    </table>

    <div class="section-title">Daftar Buku</div>
    <table class="buku-table">
        <thead>
            <tr>
                <th>No</th>
                <th>Kode Buku</th>
                <th>Judul</th>
                <th>Penulis</th>
                <th>Tgl Kembali</th>
                <th>Denda</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
        <?php $no=1; foreach($bukuList as $b): ?>
            <tr>
                <td><?php echo $no++ ?></td>
                <td><?php echo $b->ID_BUKU ?></td>
                <td><?php echo $b->TITLE ?></td>
                <td><?php echo $b->AUTHOR ?></td>
                <td><?php echo $b->TGL_KEMBALI ? date('d M Y', strtotime($b->TGL_KEMBALI)) : '-' ?></td>
                <td><?php echo $b->DENDA > 0 ? 'Rp '.number_format($b->DENDA,0,',','.') : '-' ?></td>
                <td><?php echo $b->STATUS ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>

    <div class="footer">
        <div class="ttd">
            <div>Anggota,</div>
            <div class="line"><?php echo $anggota->FULL_NAME ?></div>
        </div>
        <div style="font-size:11px; color:#aaa; align-self:flex-end;">
            Dicetak: <?php echo date('d M Y H:i') ?>
        </div>
        <div class="ttd">
            <div>Petugas,</div>
            <div class="line">(...........................)</div>
        </div>
    </div>

    <div class="no-print" style="margin-top:30px; text-align:center;">
        <button onclick="window.print()" style="padding:10px 28px; background:#1a73e8; color:#fff; border:none; border-radius:8px; cursor:pointer; font-size:14px;">
            🖨️ Cetak
        </button>
        <button onclick="window.close()" style="padding:10px 20px; background:#f5f5f5; color:#333; border:1px solid #ddd; border-radius:8px; cursor:pointer; font-size:14px; margin-left:8px;">
            Tutup
        </button>
    </div>
</body>
</html>
