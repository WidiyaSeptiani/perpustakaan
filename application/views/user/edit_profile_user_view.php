<div class="panel-card">
    <div class="d-flex justify-content-between align-items-start" style="margin-bottom: 24px;">
        <div>
            <h5>Edit Profil</h5>
            <p class="text-muted">Perbarui data akun anggota Anda.</p>
        </div>
        <a href="<?php echo base_url('user/profile') ?>" class="btn btn-default">
            <i class="fa fa-arrow-left"></i> Kembali
        </a>
    </div>

    <?php if($announce = $this->session->flashdata('announce')): ?>
        <div class="alert alert-info"><?php echo $announce ?></div>
    <?php endif; ?>

    <form method="post" action="<?php echo base_url('user/saveProfile') ?>" enctype="multipart/form-data">
        <div class="row">
            <div class="col-md-6">
                <div class="form-group">
                    <label>Nama Lengkap</label>
                    <input type="text" name="fullname" class="form-control" value="<?php echo $detail->FULL_NAME ?>" required>
                </div>
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" class="form-control" value="<?php echo $detail->EMAIL ?>" required>
                </div>
                <div class="form-group">
                    <label>No. Telepon</label>
                    <input type="text" name="telp" class="form-control" value="<?php echo $detail->TELP ?>" required>
                </div>
                <div class="form-group">
                    <label>Alamat</label>
                    <textarea name="alamat" class="form-control" rows="3" required><?php echo $detail->ALAMAT ?></textarea>
                </div>
            </div>

            <div class="col-md-6">
                <div class="form-group">
                    <label>Foto Profil</label>
                    <input type="file" name="foto" class="form-control">
                    <small class="text-muted">Biarkan kosong jika tidak ingin mengganti foto.</small>
                </div>
                <?php if(!empty($detail->FOTO) && $detail->FOTO !== 'default.png'): ?>
                    <div class="form-group">
                        <label>Foto Saat Ini</label>
                        <img src="<?php echo base_url('assets/images/upload/anggota/'.$detail->FOTO) ?>" class="img-responsive img-thumbnail" style="max-width: 100%;">
                    </div>
                <?php endif; ?>
            </div>
        </div>
        <button type="submit" name="submit" class="btn btn-success"><i class="fa fa-save"></i> Simpan Perubahan</button>
    </form>
</div>
