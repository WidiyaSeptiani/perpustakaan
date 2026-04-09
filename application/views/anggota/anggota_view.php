<div class="">
    <div class="page-title" style="padding: 8px">
        <div class="title_left">
            <h1><i class="fa fa-users"></i> Kelola Anggota</h1>
        </div>
    </div>
    <div class="clearfix"></div>
    <div class="row">
        <div class="col-md-12">
            <div class="x_panel">
                <div class="x_title">
                    <h2>Data Anggota</h2>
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
                    <table id="datatable" class="table table-striped table-bordered">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Kode</th>
                                <th>Nama</th>
                                <th>Email</th>
                                <th>Tgl Daftar</th>
                                <th>Sumber</th>
                                <?php if($this->session->userdata('role')=='superadmin'): ?>
                                <th>Aksi</th>
                                <?php endif; ?>
                            </tr>
                        </thead>
                        <tbody>
                        <?php if(empty($list)): ?>
                            <tr><td colspan="7" class="text-center text-muted">Belum ada data anggota</td></tr>
                        <?php else: ?>
                        <?php $no = 1; foreach($list as $row): ?>
                            <tr>
                                <td><?php echo $no++ ?></td>
                                <td><?php echo $row->ID_ANGGOTA ?></td>
                                <td><a href="<?php echo base_url() ?>anggota/detail?idtf=<?php echo $row->ID_ANGGOTA ?>"><?php echo $row->FULL_NAME ?></a></td>
                                <td><?php echo isset($row->EMAIL) && $row->EMAIL ? $row->EMAIL : '<span style="color:#bbb;">-</span>' ?></td>
                                <td><?php echo $row->D_CREATED ? date('d/m/Y', strtotime($row->D_CREATED)) : '-' ?></td>
                                <td>
                                    <?php if(isset($row->EMAIL) && $row->EMAIL): ?>
                                        <span style="background:#e8f5e9;color:#2e7d32;padding:2px 8px;border-radius:20px;font-size:11px;font-weight:600;">Register</span>
                                    <?php else: ?>
                                        <span style="background:#e3f2fd;color:#1565c0;padding:2px 8px;border-radius:20px;font-size:11px;font-weight:600;">Admin</span>
                                    <?php endif; ?>
                                </td>
                                <?php if($this->session->userdata('role')=='superadmin'): ?>
                                <td>
                                    <a href="<?php echo base_url() ?>anggota/detail?idtf=<?php echo $row->ID_ANGGOTA ?>" class="btn btn-info btn-xs">
                                        <i class="fa fa-eye"></i> Detail
                                    </a>
                                    <button onclick="hapusAnggota('<?php echo $row->ID_ANGGOTA ?>')" class="btn btn-danger btn-xs">
                                        <i class="fa fa-trash"></i> Hapus
                                    </button>
                                </td>
                                <?php endif; ?>
                            </tr>
                        <?php endforeach; ?>
                        <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
function hapusAnggota(id) {
    swal({
        title: "Hapus anggota ini?",
        text: "Data tidak bisa dikembalikan",
        type: "warning",
        showCancelButton: true,
        confirmButtonColor: "#DD6B55",
        confirmButtonText: "Hapus",
        cancelButtonText: "Batal",
        closeOnConfirm: false
    }, function(){
        window.location.href = "<?php echo base_url() ?>anggota/delete?rcgn=" + id;
    });
}
</script>
