<div class="">
    <div class="page-title" style="padding: 8px">
        <div class="title_left">
            <h1><i class="fa fa-arrow-down"></i> Pengembalian</h1>
        </div>
    </div>
    <div class="clearfix"></div>

    <?php $announce = $this->session->flashdata('announce'); ?>
    <?php if(!empty($announce)): ?>
        <div class="alert alert-<?php echo strpos($announce,'Berhasil')!==false?'success':'danger' ?> alert-dismissible">
            <button type="button" class="close" data-dismiss="alert">&times;</button>
            <?php echo $announce ?>
        </div>
    <?php endif; ?>

    <!-- PERMINTAAN KONFIRMASI KEMBALI DARI USER -->
    <?php if(!empty($menungguKembaliList)): ?>
    <div class="row">
        <div class="col-md-12">
            <div class="x_panel" style="border-left:4px solid #e65100;">
                <div class="x_title">
                    <h2>
                        <i class="fa fa-hourglass-half" style="color:#e65100;"></i>
                        Permintaan Pengembalian dari User
                        <span class="badge" style="background:#e65100;color:#fff;"><?php echo count($menungguKembaliList) ?></span>
                    </h2>
                    <div class="clearfix"></div>
                </div>
                <div class="x_content">
                    <table class="table table-striped table-bordered">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Kode Pinjam</th>
                                <th>Nama Anggota</th>
                                <th>Tgl Pinjam</th>
                                <th>Jml Buku</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php $no=1; foreach($menungguKembaliList as $m): ?>
                            <tr>
                                <td><?php echo $no++ ?></td>
                                <td><?php echo $m->ID_PINJAM ?></td>
                                <td><?php echo $m->FULL_NAME ?></td>
                                <td><?php echo date('d M Y', strtotime($m->TGL_PINJAM)) ?></td>
                                <td><?php echo $m->JML_BUKU ?></td>
                                <td>
                                    <a href="<?php echo base_url()?>pengembalian/konfirmasiKembali?id=<?php echo $m->ID_PINJAM ?>"
                                       class="btn btn-success btn-xs"
                                       onclick="return confirm('Konfirmasi pengembalian buku ini?')">
                                        <i class="fa fa-check"></i> Konfirmasi Kembali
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

    <!-- RIWAYAT SUDAH KEMBALI -->
    <div class="row">
        <div class="col-md-12">
            <div class="x_panel">
                <div class="x_title">
                    <h2>Buku yang Sudah Dikembalikan</h2>
                    <div class="clearfix"></div>
                </div>
                <div class="x_content">
                    <?php if(empty($datas)): ?>
                        <div class="alert alert-info">Belum ada data pengembalian.</div>
                    <?php else: ?>
                    <table id="datatable" class="table table-striped table-bordered">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Kode Pinjam</th>
                                <th>Nama Anggota</th>
                                <th>Tgl Pinjam</th>
                                <th>Jml Buku</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php $no = 1; foreach($datas as $d): ?>
                            <tr>
                                <td><?php echo $no++ ?></td>
                                <td><?php echo $d->ID_PINJAM ?></td>
                                <td><?php echo $d->FULL_NAME ?></td>
                                <td><?php echo date('d M Y', strtotime($d->TGL_PINJAM)) ?></td>
                                <td><?php echo $d->JML_BUKU ?></td>
                                <td><span style="background:#e3f2fd;color:#1565c0;padding:3px 10px;border-radius:20px;font-size:11px;font-weight:600;"><i class="fa fa-check"></i> Sudah Kembali</span></td>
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
