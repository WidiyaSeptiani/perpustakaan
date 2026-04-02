<div class="">
    <div class="page-title" style="padding: 8px">
        <div class="title_left">
            <h1><i class="fa fa-book"></i> Kelola Buku</h1>
        </div>
    </div>
    <a href="<?php echo base_url() ?>buku/add" class="btn btn-primary pull-right"><i class="fa fa-plus"></i> Tambah Buku</a>
    <div class="clearfix"></div>
    <div class="row">
        <div class="col-md-12">
            <div class="x_panel">
                <div class="x_title">
                    <h2>Data Buku</h2>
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
                        <div class="alert alert-info">Belum ada data buku.</div>
                    <?php else: ?>
                    <table id="datatable" class="table table-striped table-bordered">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Cover</th>
                                <th>Kode</th>
                                <th>Judul Buku</th>
                                <th>Penulis</th>
                                <th>Penerbit</th>
                                <th>Tahun</th>
                                <th>Stok Total</th>
                                <th>Dipinjam</th>
                                <th>Stok Tersedia</th>
                                <?php if($this->session->userdata('role')=='superadmin'): ?>
                                <th>Aksi</th>
                                <?php endif; ?>
                            </tr>
                        </thead>
                        <tbody>
                        <?php $no = 1; foreach($list as $bk): ?>
                            <tr>
                                <td><?php echo $no++ ?></td>
                                <td>
                                    <?php $cover = isset($bk->COVER) && $bk->COVER ? $bk->COVER : 'no-image.png'; ?>
                                    <img src="<?php echo base_url()?>assets/images/upload/buku/<?php echo $cover ?>"
                                         onerror="this.src='<?php echo base_url()?>assets/images/upload/buku/no-image.png'"
                                         style="width:40px; height:54px; object-fit:cover; border-radius:3px; border:1px solid #eee;">
                                </td>
                                <td><?php echo $bk->ID_BUKU ?></td>
                                <td><?php echo $bk->TITLE ?></td>
                                <td><?php echo $bk->AUTHOR ?></td>
                                <td><?php echo $bk->PUBLISHER ?></td>
                                <td><?php echo $bk->YEAR ?></td>
                                <td><?php echo $bk->QTY ?></td>
                                <td><?php echo $bk->KELUAR ?></td>
                                <td>
                                    <?php $tersedia = $bk->QTY - $bk->KELUAR; ?>
                                    <span style="color:<?php echo $tersedia > 0 ? '#16a34a' : '#dc2626' ?>; font-weight:600;">
                                        <?php echo $tersedia ?>
                                    </span>
                                </td>
                                <?php if($this->session->userdata('role')=='superadmin'): ?>
                                <td>
                                    <a href="<?php echo base_url() ?>buku/edit?idtf=<?php echo $bk->ID_BUKU ?>" class="btn btn-info btn-xs"><i class="fa fa-edit"></i> Edit</a>
                                    <a href="<?php echo base_url() ?>buku/delete?rcgn=<?php echo $bk->ID_BUKU ?>" 
                                       class="btn btn-danger btn-xs"
                                       onclick="return confirm('Hapus buku ini? Data tidak bisa dikembalikan.')">
                                        <i class="fa fa-trash"></i> Hapus
                                    </a>
                                </td>
                                <?php endif; ?>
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

