<?php $announce = $this->session->flashdata('announce_success'); ?>
<?php $announce_error = $this->session->flashdata('announce_error'); ?>
<?php if(!empty($announce)): ?>
    <div class="alert alert-success alert-dismissible" style="border-radius:8px;">
        <button type="button" class="close" data-dismiss="alert">&times;</button>
        <?php echo $announce ?>
    </div>
<?php endif; ?>
<?php if(!empty($announce_error)): ?>
    <div class="alert alert-danger alert-dismissible" style="border-radius:8px;">
        <button type="button" class="close" data-dismiss="alert">&times;</button>
        <?php echo $announce_error ?>
    </div>
<?php endif; ?>

<div class="panel-card">
    <div class="row">
        <div class="col-md-3 col-sm-4" style="margin-bottom:16px;">
            <?php $cover = isset($buku->COVER) && $buku->COVER ? $buku->COVER : 'no-image.png'; ?>
            <img src="<?php echo base_url()?>assets/images/upload/buku/<?php echo $cover ?>"
                 onerror="this.src='<?php echo base_url()?>assets/images/upload/buku/no-image.png'"
                 style="width:100%; border-radius:10px; box-shadow:0 2px 12px rgba(0,0,0,0.12);">
        </div>
        <div class="col-md-9 col-sm-8">
            <h3 style="font-weight:700; color:#1a1a2e; margin-bottom:10px;"><?php echo $buku->TITLE ?></h3>
            <table style="font-size:14px; color:#555; margin-bottom:16px;">
                <tr><td style="padding:4px 16px 4px 0; color:#888; white-space:nowrap;">Penulis</td><td><?php echo $buku->AUTHOR ?></td></tr>
                <tr><td style="padding:4px 16px 4px 0; color:#888;">Penerbit</td><td><?php echo $buku->PUBLISHER ?></td></tr>
                <tr><td style="padding:4px 16px 4px 0; color:#888;">Tahun</td><td><?php echo $buku->YEAR ?></td></tr>
                <?php if(isset($buku->KATEGORI) && $buku->KATEGORI): ?>
                <tr><td style="padding:4px 16px 4px 0; color:#888;">Kategori</td>
                    <td><span style="background:#e8f0fe;color:#4f46e5;padding:2px 10px;border-radius:20px;font-size:12px;"><?php echo $buku->KATEGORI ?></span></td></tr>
                <?php endif; ?>
                <tr>
                    <td style="padding:4px 16px 4px 0; color:#888;">Stok</td>
                    <td>
                        <?php $tersedia = $buku->QTY - $buku->KELUAR; ?>
                        <?php if($tersedia > 0): ?>
                            <span style="color:#16a34a; font-weight:600;"><?php echo $tersedia ?> tersedia</span>
                        <?php else: ?>
                            <span style="color:#dc2626; font-weight:600;">Tidak tersedia</span>
                        <?php endif; ?>
                    </td>
                </tr>
            </table>

            <!-- Tombol Aksi -->
            <div style="display:flex; gap:10px; flex-wrap:wrap; align-items:center;">
                <a href="<?php echo base_url()?>user/katalog" class="btn btn-default btn-sm">
                    <i class="fa fa-arrow-left"></i> Kembali
                </a>

                <?php if($menunggu == 'Menunggu Persetujuan'): ?>
                    <span class="btn btn-sm" style="background:#fef9e7;color:#d97706;border:1px solid #fde68a;cursor:default;">
                        <i class="fa fa-clock-o"></i> Peminjaman Anda sedang menunggu persetujuan
                    </span>
                <?php elseif($menunggu == 'Belum Kembali'): ?>
                    <span class="btn btn-warning btn-sm" style="cursor:default;">
                        <i class="fa fa-book"></i> Buku ini sedang Anda pinjam
                    </span>
                <?php elseif($tersedia > 0): ?>
                    <form method="post" action="<?php echo base_url()?>user/pinjam" style="display:inline;">
                        <input type="hidden" name="id_buku" value="<?php echo $buku->ID_BUKU ?>">
                        <button type="submit" class="btn btn-success btn-sm"
                                onclick="return confirm('Pinjam buku ini?')">
                            <i class="fa fa-hand-o-up"></i> Pinjam Buku
                        </button>
                    </form>
                <?php else: ?>
                    <span class="btn btn-danger btn-sm" style="cursor:default;">
                        <i class="fa fa-times"></i> Stok Habis
                    </span>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Ulasan -->
<div class="panel-card" id="ulasan">
    <h5>Ulasan Pembaca</h5>

    <?php if($sudahPinjam): ?>
    <div style="background:#f8f9fa; border-radius:10px; padding:18px; margin-bottom:20px;">
        <p style="font-size:13px; font-weight:600; color:#555; margin-bottom:12px;">Tulis Ulasan Anda</p>
        <form method="post" action="<?php echo base_url()?>user/ulasan">
            <input type="hidden" name="id_buku" value="<?php echo $buku->ID_BUKU ?>">
            <div class="form-group">
                <label style="font-size:13px;">Rating</label>
                <select name="rating" class="form-control" style="width:130px; height:38px; border-radius:8px;">
                    <option value="5">⭐⭐⭐⭐⭐</option>
                    <option value="4">⭐⭐⭐⭐</option>
                    <option value="3">⭐⭐⭐</option>
                    <option value="2">⭐⭐</option>
                    <option value="1">⭐</option>
                </select>
            </div>
            <div class="form-group">
                <textarea name="ulasan" class="form-control" rows="3"
                    placeholder="Tulis ulasan Anda..." required
                    style="border-radius:8px;"></textarea>
            </div>
            <button type="submit" name="kirim_ulasan" value="1" class="btn btn-primary btn-sm">
                <i class="fa fa-paper-plane"></i> Kirim Ulasan
            </button>
        </form>
    </div>
    <?php endif; ?>

    <?php if(empty($ulasanList)): ?>
        <p style="color:#aaa; font-size:13px; text-align:center; padding:20px 0;">
            Belum ada ulasan untuk buku ini.
        </p>
    <?php else: ?>
        <?php foreach($ulasanList as $u): ?>
        <div style="border-bottom:1px solid #f0f0f0; padding:14px 0;">
            <div style="display:flex; justify-content:space-between; margin-bottom:4px;">
                <span style="font-weight:600; font-size:14px; color:#333;"><?php echo $u->FULL_NAME ?></span>
                <span style="font-size:12px; color:#aaa;"><?php echo date('d M Y', strtotime($u->TGL_ULASAN)) ?></span>
            </div>
            <div style="color:#f59e0b; margin-bottom:6px; font-size:16px;">
                <?php for($i=1;$i<=5;$i++) echo $i<=$u->RATING ? '★' : '☆'; ?>
            </div>
            <p style="font-size:13px; color:#555; margin:0;"><?php echo htmlspecialchars($u->ULASAN) ?></p>
        </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<script>
if(window.location.hash === '#ulasan'){
    setTimeout(function(){
        var el = document.getElementById('ulasan');
        if(el) el.scrollIntoView({behavior:'smooth', block:'start'});
    }, 300);
}
</script>
