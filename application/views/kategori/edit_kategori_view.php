<div class="">
    <div class="page-title" style="padding: 8px">
        <div class="title_left">
            <h1><i class="fa fa-tags"></i> Edit Kategori</h1>
        </div>
    </div>
    <div class="clearfix"></div>
    <div class="row">
        <div class="col-md-12 col-sm-12 col-xs-12">
            <div class="x_panel">
                <div class="x_title">
                    <h2>Edit data kategori</h2>
                    <div class="clearfix"></div>
                </div>
                <div class="x_content">
                    <?php $announce = $this->session->flashdata('announce'); ?>
                    <?php if(!empty($announce)): ?>
                        <div class="alert alert-<?php echo $announce=='Berhasil menyimpan data' ? 'success' : 'danger' ?>"><?php echo $announce; ?></div>
                    <?php endif; ?>
                    <form method="post" action="<?php echo base_url() ?>kategori/submitEdit" class="form-horizontal form-label-left">
                        <input type="hidden" name="id" value="<?php echo $detail->ID_KATEGORI ?>">
                        <div class="form-group">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12">Kode</label>
                            <div class="col-md-6 col-sm-6 col-xs-12">
                                <input type="text" class="form-control" value="<?php echo $detail->ID_KATEGORI ?>" readonly>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12">Nama Kategori</label>
                            <div class="col-md-6 col-sm-6 col-xs-12">
                                <input type="text" name="nama_kategori" class="form-control" value="<?php echo $detail->NAMA_KATEGORI ?>" required>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12">Keterangan</label>
                            <div class="col-md-6 col-sm-6 col-xs-12">
                                <textarea name="keterangan" class="form-control" rows="3"><?php echo $detail->KETERANGAN ?></textarea>
                            </div>
                        </div>
                        <div class="ln_solid"></div>
                        <div class="form-group">
                            <div class="col-md-6 col-sm-6 col-xs-12 col-md-offset-3">
                                <a class="btn btn-default" href="<?php echo base_url() ?>kategori">Kembali</a>
                                <input type="submit" name="submit" class="btn btn-success" value="Simpan">
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
