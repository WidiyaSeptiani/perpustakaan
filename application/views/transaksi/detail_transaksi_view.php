<?php if($detail): ?>
<table class="table table-bordered table-condensed">
    <tr><th>Kode Pinjam</th><td><?php echo $detail->ID_PINJAM ?></td></tr>
    <tr><th>Nama Anggota</th><td><?php echo $detail->FULL_NAME ?></td></tr>
    <tr><th>Petugas</th><td><?php echo $detail->FULLNAME ?></td></tr>
    <tr><th>Tgl Pinjam</th><td><?php echo date('d M Y', strtotime($detail->TGL_PINJAM)) ?></td></tr>
    <tr><th>Jumlah Buku</th><td><?php echo $detail->JML_BUKU ?></td></tr>
    <tr><th>Status</th><td><span class="label label-<?php echo $detail->STATS=='Sudah Kembali'?'success':'warning' ?>"><?php echo $detail->STATS ?></span></td></tr>
</table>
<h5>Daftar Buku:</h5>
<table class="table table-striped table-condensed">
    <thead><tr><th>Kode</th><th>Judul</th><th>Status</th><th>Tgl Kembali</th><th>Denda</th></tr></thead>
    <tbody>
    <?php foreach($buku as $b): ?>
    <tr>
        <td><?php echo $b->ID_BUKU ?></td>
        <td><?php echo $b->TITLE ?></td>
        <td><span class="label label-<?php echo $b->STATUS=='Sudah Kembali'?'success':'warning' ?>"><?php echo $b->STATUS ?></span></td>
        <td><?php echo $b->TGL_KEMBALI ? date('d M Y', strtotime($b->TGL_KEMBALI)) : '-' ?></td>
        <td>Rp <?php echo number_format($b->DENDA,0,',','.') ?></td>
    </tr>
    <?php endforeach; ?>
    </tbody>
</table>
<?php else: ?>
<p class="text-danger">Data tidak ditemukan.</p>
<?php endif; ?>
