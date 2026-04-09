<?php if(!$detail): ?>
<p class="text-danger text-center">Data peminjaman tidak ditemukan.</p>
<?php return; endif; ?>

<div style="background:#f0fdf4; border-radius:8px; padding:12px 16px; margin-bottom:14px;">
    <p style="margin:0; font-size:14px;"><strong>Kode:</strong> <?php echo $detail->ID_PINJAM ?>
    &nbsp;|&nbsp; <strong>Peminjam:</strong> <?php echo $detail->FULL_NAME ?>
    &nbsp;|&nbsp; <strong>Tgl Pinjam:</strong> <?php echo date('d M Y', strtotime($detail->TGL_PINJAM)) ?>
    &nbsp;|&nbsp; <strong>Petugas:</strong> <?php echo $detail->FULLNAME ?>
    </p>
</div>

<p style="font-size:13px; color:#888; margin-bottom:10px;">
    Sudah kembali: <strong><?php echo $status ?></strong> dari <strong><?php echo $count ?></strong> buku
</p>

<table class="table table-striped table-bordered" style="font-size:13px;">
    <thead>
        <tr>
            <th>No</th>
            <th>Judul Buku</th>
            <th>Info</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
    <?php $no = 1; foreach($buku as $bk): ?>
        <?php
            $dl    = strtotime(!empty($detail->TGL_BATAS_KEMBALI) ? $detail->TGL_BATAS_KEMBALI : date('Y-m-d', strtotime('+7 day', strtotime($detail->TGL_PINJAM))));
            $now   = time();
            $denda = 0;
            $info  = '';

            if($bk->STATUS == 'Sudah Kembali'){
                $info = '<span style="color:#16a34a; font-weight:600;"><i class="fa fa-check"></i> Sudah kembali ('
                      . ($bk->TGL_KEMBALI ? date('d M Y', strtotime($bk->TGL_KEMBALI)) : '-')
                      . ')</span>';
            } elseif($bk->STATUS == 'Belum Kembali' || $bk->STATUS == 'Menunggu Persetujuan'){
                if(strtotime(date('Y-m-d')) > $dl){
                    $diff  = $now - $dl;
                    $denda = floor($diff / 86400) * 500;
                    $info  = '<span style="color:#dc2626; font-weight:600;">Terlambat — Denda Rp.'.number_format($denda,0,',','.').'</span>';
                } elseif(strtotime(date('Y-m-d')) < $dl){
                    $diff = $dl - $now;
                    $info = '<span style="color:#16a34a;">'.( floor($diff/86400)+1 ).' hari lagi</span>';
                } else {
                    $info = '<span style="color:#d97706; font-weight:600;">Hari terakhir</span>';
                }
            } else {
                $info = '<span style="color:#888;">'.$bk->STATUS.'</span>';
            }
        ?>
        <tr>
            <td><?php echo $no++ ?></td>
            <td><?php echo $bk->TITLE ?></td>
            <td><?php echo $info ?></td>
            <td>
                <?php if($bk->STATUS == 'Belum Kembali' || $bk->STATUS == 'Menunggu Persetujuan'): ?>
                    <a href="<?php echo base_url()?>pengembalian/kembali?id=<?php echo $bk->ID_DIPINJAM ?>&pnj=<?php echo $detail->ID_PINJAM ?>&denda=<?php echo $denda ?>&status=<?php echo $status ?>&count=<?php echo $count ?>&book=<?php echo $bk->ID_BUKU ?>"
                       class="btn btn-success btn-xs"
                       onclick="return confirm('Konfirmasi buku ini sudah dikembalikan?')">
                        <i class="fa fa-check"></i> Sudah Kembali
                    </a>
                <?php else: ?>
                    <span class="label label-default">Selesai</span>
                <?php endif; ?>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
