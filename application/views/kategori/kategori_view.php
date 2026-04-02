<div class="">
    <div class="page-title" style="padding: 8px">
        <div class="title_left">
            <h1><i class="fa fa-tags"></i> Kategori Buku</h1>
        </div>
    </div>
    <a href="<?php echo base_url() ?>kategori/add" class="btn btn-primary pull-right"><i class="fa fa-plus"></i> Tambah Kategori</a>
    <div class="clearfix"></div>
    <div class="row">
        <div class="col-md-12 col-sm-12 col-xs-12">
            <div class="x_panel">
                <div class="x_title">
                    <h2>Data Kategori</h2>
                    <div class="clearfix"></div>
                </div>
                <div class="x_content">
                    <?php $announce = $this->session->flashdata('announce'); ?>
                    <?php if(!empty($announce)): ?>
                        <div class="alert alert-<?php echo strpos($announce,'Berhasil')!==false ? 'success':'danger' ?> alert-dismissible">
                            <button type="button" class="close" data-dismiss="alert">&times;</button>
                            <?php echo $announce; ?>
                        </div>
                    <?php endif; ?>
                    <?php if($total == 0): ?>
                        <div class="alert alert-info">Belum ada kategori. <a href="<?php echo base_url()?>kategori/add">Tambah sekarang</a></div>
                    <?php else: ?>
                    <table id="datatable" class="table table-striped table-bordered">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Kode</th>
                                <th>Nama Kategori</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php $no = 1; foreach($list as $row): ?>
                            <tr>
                                <td><?php echo $no++ ?></td>
                                <td><?php echo $row->ID_KATEGORI ?></td>
                                <td><?php echo $row->NAMA_KATEGORI ?></td>
                                <td>
                                    <button class="btn btn-danger btn-xs" onclick="deleteKat('<?php echo $row->ID_KATEGORI ?>')"><i class="fa fa-trash"></i> Hapus</button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
function deleteKat(id) {
    swal({
        title: "Hapus kategori ini?",
        text: "Data tidak bisa dikembalikan",
        type: "warning",
        showCancelButton: true,
        confirmButtonColor: "#DD6B55",
        confirmButtonText: "Hapus",
        cancelButtonText: "Batal",
        closeOnConfirm: false
    }, function(){
        window.location.href = "<?php echo base_url() ?>kategori/delete?id=" + id;
    });
}
</script>
