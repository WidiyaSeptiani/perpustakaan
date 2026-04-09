<div class="row">
    <div class="col-md-12">
        <div class="panel-card">
            <div class="d-flex justify-content-between align-items-start" style="margin-bottom: 24px;">
                <div>
                    <h3>Profil Saya</h3>
                    <p class="text-muted">Lihat dan perbarui data profil admin Anda.</p>
                </div>
                <a href="<?php echo base_url('profile/edit?change_key='.$detail->ID_ADMIN.'&signup=0') ?>" class="btn btn-primary">
                    <i class="fa fa-edit"></i> Edit Profil
                </a>
            </div>

            <div class="row">
                <div class="col-md-4">
                    <?php if(!empty($detail->PHOTO)): ?>
                        <img src="<?php echo base_url('assets/images/upload/profile/'.$detail->PHOTO) ?>" alt="Foto Profil" class="img-responsive img-thumbnail" style="width:100%; max-height:320px; object-fit:cover;" />
                    <?php else: ?>
                        <div class="text-center" style="background:#f1f1f1; padding: 48px 16px; border-radius: 8px;">
                            <i class="fa fa-user" style="font-size:72px; color:#bbb;"></i>
                            <p class="text-muted" style="margin-top:16px;">Belum ada foto</p>
                        </div>
                    <?php endif; ?>
                </div>
                <div class="col-md-8">
                    <div style="margin-bottom: 14px;">
                        <strong>Nama Lengkap</strong>
                        <p><?php echo $detail->FULLNAME ?></p>
                    </div>
                    <div style="margin-bottom: 14px;">
                        <strong>Username</strong>
                        <p><?php echo $detail->USERNAME ?></p>
                    </div>
                    <div style="margin-bottom: 14px;">
                        <strong>Jenis Kelamin</strong>
                        <p><?php echo !empty($detail->JENKEL) ? $detail->JENKEL : '<i>Belum diisi</i>' ?></p>
                    </div>
                    <div style="margin-bottom: 14px;">
                        <strong>No. Telepon</strong>
                        <p><?php echo !empty($detail->NO_TELP) ? $detail->NO_TELP : '<i>Belum diisi</i>' ?></p>
                    </div>
                    <div style="margin-bottom: 14px;">
                        <strong>Alamat</strong>
                        <p><?php echo !empty($detail->ALAMAT) ? $detail->ALAMAT : '<i>Belum diisi</i>' ?></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
