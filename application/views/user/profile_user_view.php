<div class="panel-card">
    <div class="d-flex justify-content-between align-items-start" style="margin-bottom: 24px;">
        <div>
            <h5>Profil Saya</h5>
            <p class="text-muted">Informasi akun anggota Anda.</p>
        </div>
        <a href="<?php echo base_url('user/editProfile') ?>" class="btn btn-primary">
            <i class="fa fa-edit"></i> Edit Profil
        </a>
    </div>

    <div class="row">
        <div class="col-md-4">
            <?php if(!empty($detail->FOTO) && $detail->FOTO !== 'default.png'): ?>
                <img src="<?php echo base_url('assets/images/upload/anggota/'.$detail->FOTO) ?>" alt="Foto Profil" class="img-responsive img-thumbnail" style="width:100%; max-height:320px; object-fit:cover;" />
            <?php else: ?>
                <div class="text-center" style="background:#f1f1f1; padding: 48px 16px; border-radius: 8px;">
                    <i class="fa fa-user" style="font-size:72px; color:#bbb;"></i>
                    <p class="text-muted" style="margin-top:16px;">Belum ada foto</p>
                </div>
            <?php endif; ?>
        </div>

        <div class="col-md-8">
            <div style="margin-bottom: 16px;">
                <strong>Nama Lengkap</strong>
                <p><?php echo $detail->FULL_NAME ?></p>
            </div>
            <div style="margin-bottom: 16px;">
                <strong>Email</strong>
                <p><?php echo !empty($detail->EMAIL) ? $detail->EMAIL : '<i>Belum diisi</i>' ?></p>
            </div>
            <div style="margin-bottom: 16px;">
                <strong>No. Telepon</strong>
                <p><?php echo !empty($detail->TELP) ? $detail->TELP : '<i>Belum diisi</i>' ?></p>
            </div>
            <div style="margin-bottom: 16px;">
                <strong>Alamat</strong>
                <p><?php echo !empty($detail->ALAMAT) ? $detail->ALAMAT : '<i>Belum diisi</i>' ?></p>
            </div>
            <div style="margin-bottom: 16px;">
                <strong>Jenis Kelamin</strong>
                <p><?php echo !empty($detail->GENDER) ? ($detail->GENDER == 'L' ? 'Laki-laki' : 'Perempuan') : '<i>Belum diisi</i>' ?></p>
            </div>
        </div>
    </div>
</div>
