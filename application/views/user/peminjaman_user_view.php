<?php if(empty($pinjamList)): ?>
    <div class="panel-card" style="text-align:center; color:#aaa; padding:40px;">
        <i class="fa fa-history" style="font-size:40px; margin-bottom:12px; display:block;"></i>
        Belum ada riwayat peminjaman.
        <br><br>
        <a href="<?php echo base_url()?>user/katalog" class="btn btn-primary">Lihat Katalog Buku</a>
    </div>
<?php else: ?>

<?php
$grouped = array();
foreach($pinjamList as $p){ $grouped[$p->ID_PINJAM][] = $p; }

function badgeStatus($status){
    switch($status){
        case 'Menunggu Persetujuan':
            return '<span style="background:#fef9e7;color:#d97706;padding:3px 10px;border-radius:20px;font-size:11px;font-weight:600;"><i class="fa fa-clock-o"></i> Menunggu Persetujuan</span>';
        case 'Belum Kembali':
            return '<span style="background:#e8f5e9;color:#2e7d32;padding:3px 10px;border-radius:20px;font-size:11px;font-weight:600;"><i class="fa fa-arrow-up"></i> Dipinjam</span>';
        case 'Menunggu Konfirmasi Kembali':
            return '<span style="background:#fff3e0;color:#e65100;padding:3px 10px;border-radius:20px;font-size:11px;font-weight:600;"><i class="fa fa-hourglass-half"></i> Menunggu Konfirmasi Kembali</span>';
        case 'Sudah Kembali':
            return '<span style="background:#e3f2fd;color:#1565c0;padding:3px 10px;border-radius:20px;font-size:11px;font-weight:600;"><i class="fa fa-check"></i> Dikembalikan</span>';
        case 'Ditolak':
            return '<span style="background:#fef2f2;color:#dc2626;padding:3px 10px;border-radius:20px;font-size:11px;font-weight:600;"><i class="fa fa-times"></i> Ditolak</span>';
        case 'Terlambat':
            return '<span style="background:#fce4ec;color:#c62828;padding:3px 10px;border-radius:20px;font-size:11px;font-weight:600;"><i class="fa fa-exclamation-triangle"></i> Terlambat</span>';
        default:
            return '<span style="background:#f5f5f5;color:#888;padding:3px 10px;border-radius:20px;font-size:11px;">'.$status.'</span>';
    }
}
?>

<?php foreach($grouped as $id_pinjam => $items): ?>
<?php $first = $items[0]; ?>
<div class="panel-card" style="margin-bottom:16px; <?php echo $first->STATS=='Menunggu Persetujuan' ? 'border-left:4px solid #f59e0b;' : ($first->STATS=='Ditolak' ? 'border-left:4px solid #dc2626;' : '') ?>">

    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:14px; flex-wrap:wrap; gap:8px;">
        <div>
            <span style="font-size:12px; color:#888;">Kode Peminjaman:</span>
            <strong style="font-size:14px; color:#1a1a2e;"> <?php echo $id_pinjam ?></strong>
            <span style="margin-left:8px; font-size:12px; color:#aaa;"><?php echo date('d M Y', strtotime($first->TGL_PINJAM)) ?></span>
        </div>
        <div style="display:flex; gap:8px; align-items:center; flex-wrap:wrap;">
            <?php echo badgeStatus($first->STATS) ?>
            <?php if($first->STATS == 'Belum Kembali'): ?>
            <a href="<?php echo base_url()?>user/ajukanKembali?id=<?php echo $id_pinjam ?>"
               class="btn btn-warning btn-xs"
               onclick="return confirm('Ajukan pengembalian buku ini?')">
                <i class="fa fa-arrow-down"></i> Ajukan Pengembalian
            </a>
            <?php endif; ?>
            <?php if($first->STATS == 'Belum Kembali' || $first->STATS == 'Sudah Kembali'): ?>
            <a href="<?php echo base_url()?>user/cetakBukti?id=<?php echo $id_pinjam ?>" target="_blank" class="btn btn-default btn-xs">
                <i class="fa fa-print"></i> Cetak Bukti
            </a>
            <?php endif; ?>
        </div>
    </div>

    <?php if($first->STATS == 'Menunggu Persetujuan'): ?>
    <div style="background:#fef9e7; border-radius:8px; padding:10px 14px; margin-bottom:12px; font-size:13px; color:#92400e;">
        <i class="fa fa-info-circle"></i> Permintaan peminjaman Anda sedang menunggu persetujuan dari petugas perpustakaan.
    </div>
    <?php elseif($first->STATS == 'Menunggu Konfirmasi Kembali'): ?>
    <div style="background:#fff3e0; border-radius:8px; padding:10px 14px; margin-bottom:12px; font-size:13px; color:#e65100;">
        <i class="fa fa-hourglass-half"></i> Pengajuan pengembalian Anda sedang menunggu konfirmasi dari petugas perpustakaan.
    </div>
    <?php elseif($first->STATS == 'Ditolak'): ?>
    <div style="background:#fef2f2; border-radius:8px; padding:10px 14px; margin-bottom:12px; font-size:13px; color:#991b1b;">
        <i class="fa fa-times-circle"></i> Permintaan peminjaman ini ditolak oleh petugas.
    </div>
    <?php endif; ?>

    <table class="table table-hover" style="margin:0; font-size:13px;">
        <thead>
            <tr>
                <th style="font-size:11px;color:#888;text-transform:uppercase;border-top:none;">Buku</th>
                <th style="font-size:11px;color:#888;text-transform:uppercase;border-top:none;">Tgl Kembali</th>
                <th style="font-size:11px;color:#888;text-transform:uppercase;border-top:none;">Denda</th>
                <th style="font-size:11px;color:#888;text-transform:uppercase;border-top:none;">Status</th>
                <?php if($first->STATS == 'Sudah Kembali'): ?>
                <th style="font-size:11px;color:#888;text-transform:uppercase;border-top:none;">Ulasan</th>
                <?php endif; ?>
            </tr>
        </thead>
        <tbody>
        <?php foreach($items as $item): ?>
            <?php
                $batas     = !empty($item->TGL_BATAS_KEMBALI) ? $item->TGL_BATAS_KEMBALI : date('Y-m-d', strtotime('+7 day', strtotime($item->TGL_PINJAM)));
                $terlambat = ($item->STATUS_DETAIL == 'Belum Kembali' && strtotime(date('Y-m-d')) > strtotime($batas));
            ?>
            <tr>
                <td><?php echo $item->TITLE ?></td>
                <td><?php echo $item->TGL_KEMBALI ? date('d/m/Y', strtotime($item->TGL_KEMBALI)) : '<span style="color:#aaa;">-</span>' ?></td>
                <td><?php echo $item->DENDA > 0 ? 'Rp '.number_format($item->DENDA,0,',','.') : '-' ?></td>
                <td><?php echo badgeStatus($terlambat ? 'Terlambat' : $item->STATUS_DETAIL) ?></td>
                <?php if($first->STATS == 'Sudah Kembali'): ?>
                <td>
                    <?php if($item->ID_BUKU): ?>
                    <a href="<?php echo base_url()?>user/ulasanBuku?id=<?php echo $item->ID_BUKU ?>" class="btn btn-info btn-xs">
                        <i class="fa fa-star"></i> Tulis Ulasan
                    </a>
                    <?php else: ?>
                    <span style="color:#aaa; font-size:12px;">-</span>
                    <?php endif; ?>
                </td>
                <?php endif; ?>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php endforeach; ?>
<?php endif; ?>
