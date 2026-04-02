<div class="">
    <div class="page-title" style="padding: 8px">
        <div class="title_left">
            <h1><i class="fa fa-book"></i> Tambah Buku</h1>
        </div>
    </div>
    <div class="clearfix"></div>
    <div class="row">
        <div class="col-md-12 col-sm-12 col-xs-12">
            <div class="x_panel">
                <div class="x_title">
                    <h2>Masukkan data buku</h2>
                    <div class="clearfix"></div>
                </div>
                <div class="x_content">
                    <?php $announce = $this->session->flashdata('announce'); ?>
                    <?php if(!empty($announce)): ?>
                        <div class="alert alert-<?php echo $announce=='Berhasil menyimpan data' ? 'success':'danger' ?> alert-dismissible">
                            <button type="button" class="close" data-dismiss="alert">&times;</button>
                            <?php echo $announce; ?>
                        </div>
                    <?php endif; ?>

                    <form method="post" action="<?php echo base_url() ?>buku/submit" class="form-horizontal form-label-left" enctype="multipart/form-data">
                        <div class="form-group">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12">Judul Buku <span class="text-danger">*</span></label>
                            <div class="col-md-6 col-sm-6 col-xs-12">
                                <input type="text" name="judul" class="form-control" required>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12">Penulis <span class="text-danger">*</span></label>
                            <div class="col-md-6 col-sm-6 col-xs-12">
                                <input type="text" name="penulis" class="form-control" required>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12">Penerbit <span class="text-danger">*</span></label>
                            <div class="col-md-6 col-sm-6 col-xs-12">
                                <input type="text" name="penerbit" class="form-control" required>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12">Tahun <span class="text-danger">*</span></label>
                            <div class="col-md-6 col-sm-6 col-xs-12">
                                <input type="number" name="tahun" class="form-control" required>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12">Jumlah / Stok <span class="text-danger">*</span></label>
                            <div class="col-md-6 col-sm-6 col-xs-12">
                                <input type="number" name="jumlah" class="form-control" min="1" required>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12">Cover Buku</label>
                            <div class="col-md-6 col-sm-6 col-xs-12">
                                <input type="file" name="cover" id="coverInput" class="form-control" accept="image/jpg,image/jpeg,image/png,image/gif">
                                <small class="text-muted">Opsional. Format: jpg, png, gif. Maks 2MB.</small>
                                <div id="previewBox" style="display:none; margin-top:10px;">
                                    <img id="coverPreview" src="#" style="height:120px; border-radius:6px; border:1px solid #ddd;">
                                </div>
                            </div>
                        </div>
                        <div class="ln_solid"></div>
                        <div class="form-group">
                            <div class="col-md-6 col-sm-6 col-xs-12 col-md-offset-3">
                                <a class="btn btn-default" href="<?php echo base_url() ?>buku">Kembali</a>
                                <button type="reset" class="btn btn-warning" onclick="resetPreview()">Reset</button>
                                <input type="submit" class="btn btn-success" name="submit" value="Simpan">
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('coverInput').addEventListener('change', function(){
    var file = this.files[0];
    if(file){
        var reader = new FileReader();
        reader.onload = function(e){
            document.getElementById('coverPreview').src = e.target.result;
            document.getElementById('previewBox').style.display = 'block';
        }
        reader.readAsDataURL(file);
    }
});
function resetPreview(){
    document.getElementById('previewBox').style.display = 'none';
    document.getElementById('coverPreview').src = '#';
}
</script>
