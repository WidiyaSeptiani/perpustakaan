<div class="">
    <div class="page-title" style="padding: 8px">
        <div class="title_left">
            <h1><i class="fa fa-line-chart"></i> Riwayat Transaksi</h1>
        </div>
    </div>
    <div class="clearfix"></div>

    <?php $announce = $this->session->flashdata('announce'); ?>
    <?php if(!empty($announce)): ?>
        <div class="alert alert-<?php echo strpos($announce,'berhasil')!==false||strpos($announce,'Berhasil')!==false?'success':'danger' ?> alert-dismissible fade in">
            <button type="button" class="close" data-dismiss="alert">&times;</button>
            <?php echo $announce ?>
        </div>
    <?php endif; ?>

    <!-- MENUNGGU PERSETUJUAN -->
    <?php if(!empty($menungguList)): ?>
    <div class="row">
        <div class="col-md-12">
            <div class="x_panel" style="border-left: 4px solid #f59e0b;">
                <div class="x_title">
                    <h2><i class="fa fa-clock-o" style="color:#f59e0b;"></i> Menunggu Persetujuan
                        <span class="badge" style="background:#f59e0b;"><?php echo count($menungguList) ?></span>
                    </h2>
                    <div class="clearfix"></div>
                </div>
                <div class="x_content">
                    <table class="table table-striped table-bordered">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Kode</th>
                                <th>Nama Peminjam</th>
                                <th>Tgl Pinjam</th>
                                <th>Jml Buku</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php $no=1; foreach($menungguList as $m): ?>
                            <tr>
                                <td><?php echo $no++ ?></td>
                                <td><?php echo $m->ID_PINJAM ?></td>
                                <td><?php echo $m->FULL_NAME ?></td>
                                <td><?php echo date('d M Y', strtotime($m->TGL_PINJAM)) ?></td>
                                <td><?php echo $m->JML_BUKU ?></td>
                                <td>
                                    <a href="<?php echo base_url()?>transaksi/approve?id=<?php echo $m->ID_PINJAM ?>"
                                       class="btn btn-success btn-xs"
                                       onclick="return confirm('Setujui peminjaman ini?')">
                                        <i class="fa fa-check"></i> Setujui
                                    </a>
                                    <a href="<?php echo base_url()?>transaksi/tolak?id=<?php echo $m->ID_PINJAM ?>"
                                       class="btn btn-danger btn-xs"
                                       onclick="return confirm('Tolak peminjaman ini?')">
                                        <i class="fa fa-times"></i> Tolak
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <!-- PEMINJAMAN AKTIF -->
    <div class="row">
        <div class="col-md-12">
            <div class="x_panel">
                <div class="x_title">
                    <h2>Peminjaman Aktif <small>Belum Kembali</small></h2>
                    <div class="clearfix"></div>
                </div>
                <div class="x_content">
                <?php if(empty($pmnList)): ?>
                    <div class="alert alert-info">Tidak ada peminjaman aktif.</div>
                <?php else: ?>
                    <table id="datatable" class="table table-striped table-bordered">
                        <thead>
                            <tr>
                                <th>No</th><th>Kode</th><th>Nama</th><th>Tgl Pinjam</th><th>Petugas</th><th>Jml</th><th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php $no=1; foreach($pmnList as $pmn): ?>
                            <tr>
                                <td><?php echo $no++ ?></td>
                                <td><?php echo $pmn->ID_PINJAM ?></td>
                                <td><?php echo $pmn->FULL_NAME ?></td>
                                <td><?php echo date('d M Y', strtotime($pmn->TGL_PINJAM)) ?></td>
                                <td><?php echo $pmn->FULLNAME ?></td>
                                <td><?php echo $pmn->JML_BUKU ?></td>
                                <td>
                                    <button class="btn btn-info btn-xs btn-detail" data-id="<?php echo $pmn->ID_PINJAM ?>">
                                        <i class="fa fa-list-alt"></i> Detail
                                    </button>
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

    <!-- SUDAH KEMBALI -->
    <div class="row">
        <div class="col-md-12">
            <div class="x_panel">
                <div class="x_title">
                    <h2>Pengembalian <small>Sudah Kembali</small></h2>
                    <div class="clearfix"></div>
                </div>
                <div class="x_content">
                <?php if(empty($pmbList)): ?>
                    <div class="alert alert-info">Belum ada data pengembalian.</div>
                <?php else: ?>
                    <table id="datatables" class="table table-striped table-bordered">
                        <thead>
                            <tr>
                                <th>No</th><th>Kode</th><th>Nama</th><th>Tgl Pinjam</th><th>Jml</th><th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php $no=1; foreach($pmbList as $pmb): ?>
                            <tr>
                                <td><?php echo $no++ ?></td>
                                <td><?php echo $pmb->ID_PINJAM ?></td>
                                <td><?php echo $pmb->FULL_NAME ?></td>
                                <td><?php echo date('d M Y', strtotime($pmb->TGL_PINJAM)) ?></td>
                                <td><?php echo $pmb->JML_BUKU ?></td>
                                <td>
                                    <button class="btn btn-info btn-xs btn-detail" data-id="<?php echo $pmb->ID_PINJAM ?>">
                                        <i class="fa fa-list-alt"></i> Detail
                                    </button>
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

<!-- Modal Detail -->
<div id="detailModal" class="modal fade" role="dialog">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title"><i class="fa fa-list-alt"></i> Detail Transaksi</h4>
            </div>
            <div class="modal-body" id="modalContents"></div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>
<script>
$(document).ready(function(){
    $('#datatables').DataTable();
    $('.btn-detail').click(function(){
        var id = $(this).data('id');
        $.ajax({
            url: "<?php echo base_url()?>transaksi/detail",
            type: "POST",
            data: {id: id},
            success: function(data){
                $('#modalContents').html(data);
                $('#detailModal').modal('show');
            }
        });
    });
});
</script>
