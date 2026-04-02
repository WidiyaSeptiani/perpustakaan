<!-- Filter -->
<div class="panel-card" style="padding:16px 24px; margin-bottom:20px;">
    <form method="get" action="<?php echo base_url()?>user/katalog" style="display:flex; gap:10px; flex-wrap:wrap; align-items:flex-end;">
        <div style="flex:1; min-width:200px;">
            <label style="font-size:12px; color:#888; font-weight:600;">Cari Buku</label>
            <input type="text" name="search" class="form-control" placeholder="Judul atau penulis..." value="<?php echo htmlspecialchars($search) ?>">
        </div>
        <div style="min-width:160px;">
            <label style="font-size:12px; color:#888; font-weight:600;">Kategori</label>
            <select name="kategori" class="form-control">
                <option value="">Semua Kategori</option>
                <?php foreach($kategoriList as $kat): ?>
                <option value="<?php echo $kat->NAMA_KATEGORI ?>" <?php echo $kategori==$kat->NAMA_KATEGORI?'selected':'' ?>><?php echo $kat->NAMA_KATEGORI ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div>
            <button type="submit" class="btn btn-primary"><i class="fa fa-search"></i> Cari</button>
            <a href="<?php echo base_url()?>user/katalog" class="btn btn-default">Reset</a>
        </div>
    </form>
</div>

<!-- Grid Buku -->
<?php if(empty($list)): ?>
    <div class="panel-card" style="text-align:center; color:#aaa; padding:40px;">
        <i class="fa fa-book" style="font-size:40px; margin-bottom:12px; display:block;"></i>
        Tidak ada buku ditemukan.
    </div>
<?php else: ?>
<div class="row">
    <?php foreach($list as $bk): ?>
    <div class="col-md-3 col-sm-4 col-xs-6" style="margin-bottom:20px;">
        <div class="book-card">
            <?php $cover = isset($bk->COVER) && $bk->COVER ? $bk->COVER : 'no-image.png'; ?>
            <img src="<?php echo base_url()?>assets/images/upload/buku/<?php echo $cover ?>"
                 onerror="this.src='<?php echo base_url()?>assets/images/upload/buku/no-image.png'"
                 alt="<?php echo $bk->TITLE ?>">
            <div class="card-body">
                <div class="card-title"><?php echo $bk->TITLE ?></div>
                <div class="card-author"><i class="fa fa-user-o"></i> <?php echo $bk->AUTHOR ?></div>
                <?php if(isset($bk->KATEGORI) && $bk->KATEGORI): ?>
                <span class="badge-kat"><?php echo $bk->KATEGORI ?></span>
                <?php endif; ?>
                <div class="stok">
                    <?php $tersedia = $bk->QTY - $bk->KELUAR; ?>
                    <?php if($tersedia > 0): ?>
                        <span style="color:#16a34a; font-weight:600;"><i class="fa fa-check-circle"></i> Tersedia (<?php echo $tersedia ?>)</span>
                    <?php else: ?>
                        <span style="color:#dc2626; font-weight:600;"><i class="fa fa-times-circle"></i> Tidak Tersedia</span>
                    <?php endif; ?>
                </div>
                <a href="<?php echo base_url()?>user/detailBuku?id=<?php echo $bk->ID_BUKU ?>" class="btn btn-primary btn-xs btn-block" style="margin-top:10px;">Lihat Detail</a>
                <?php if($tersedia > 0): ?>
                <form method="post" action="<?php echo base_url()?>user/pinjam" style="margin-top:6px;">
                    <input type="hidden" name="id_buku" value="<?php echo $bk->ID_BUKU ?>">
                    <button type="submit" class="btn btn-success btn-xs btn-block"
                            onclick="return confirm('Pinjam buku ini?')">
                        <i class="fa fa-hand-o-up"></i> Pinjam
                    </button>
                </form>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>
<?php endif; ?>
