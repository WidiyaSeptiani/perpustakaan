<div class="">
    <div class="page-title" style="padding: 8px">
        <div class="title_left">
            <h1><i class="fa fa-book"></i> Edit Buku</h1>
        </div>
    </div>
    <div class="clearfix"></div>
    <div class="row">
        <div class="col-md-12">
            <div class="x_panel">
                <div class="x_title">
                    <h2>Perbarui data buku</h2>
                    <div class="clearfix"></div>
                </div>
                <div class="x_content">
                    <?php $announce = $this->session->flashdata('announce'); ?>
                    <?php if(!empty($announce)): ?>
                        <div class="alert alert-<?php echo $announce=='Berhasil menyimpan data'?'success':'danger' ?> alert-dismissible">
                            <button type="button" class="close" data-dismiss="alert">&times;</button>
                            <?php echo $announce ?>
                        </div>
                    <?php endif; ?>

                    <form method="post" action="<?php echo base_url()?>buku/submits" class="form-horizontal form-label-left" enctype="multipart/form-data">
                        <input type="hidden" name="id" value="<?php echo $detail->ID_BUKU ?>">

                        <div class="form-group">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12">Judul Buku</label>
                            <div class="col-md-6 col-sm-6 col-xs-12">
                                <input type="text" name="judul" value="<?php echo $detail->TITLE ?>" class="form-control" required>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12">Penulis</label>
                            <div class="col-md-6 col-sm-6 col-xs-12">
                                <input type="text" name="penulis" value="<?php echo $detail->AUTHOR ?>" class="form-control" required>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12">Penerbit</label>
                            <div class="col-md-6 col-sm-6 col-xs-12">
                                <input type="text" name="penerbit" value="<?php echo $detail->PUBLISHER ?>" class="form-control" required>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12">Tahun</label>
                            <div class="col-md-6 col-sm-6 col-xs-12">
                                <input type="number" name="tahun" value="<?php echo $detail->YEAR ?>" class="form-control" required>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12">Jumlah / Stok</label>
                            <div class="col-md-6 col-sm-6 col-xs-12">
                                <input type="number" name="jumlah" value="<?php echo $detail->QTY ?>" class="form-control" min="1" required>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12">Cover Buku</label>
                            <div class="col-md-6 col-sm-6 col-xs-12">
                                <?php
                                    $cover = isset($detail->COVER) && $detail->COVER ? $detail->COVER : 'no-image.png';
                                ?>
                                <!-- Preview cover saat ini -->
                                <div style="margin-bottom:10px;">
                                    <img id="coverPreview"
                                         src="<?php echo base_url()?>assets/images/upload/buku/<?php echo $cover ?>"
                                         onerror="this.src='<?php echo base_url()?>assets/images/upload/buku/no-image.png'"
                                         style="height:120px; border-radius:6px; border:1px solid #ddd; object-fit:cover;">
                                    <br><small class="text-muted">Cover saat ini</small>
                                </div>
                                <input type="file" name="cover" id="coverInput" class="form-control" accept="image/jpg,image/jpeg,image/png,image/gif">
                                <small class="text-muted">Kosongkan jika tidak ingin mengganti cover. Format: jpg, png, gif. Maks 2MB.</small>
                            </div>
                        </div>
                        <div class="ln_solid"></div>
                        <div class="form-group">
                            <div class="col-md-6 col-sm-6 col-xs-12 col-md-offset-3">
                                <a class="btn btn-default" href="<?php echo base_url()?>buku">Kembali</a>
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
        }
        reader.readAsDataURL(file);
    }
});
</script>
