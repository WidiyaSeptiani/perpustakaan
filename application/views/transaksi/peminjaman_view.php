<div class="">
    <div class="page-title" style="padding: 8px">
        <div class="title_left">
            <h1><i class="fa fa-arrow-up"></i> Kelola Peminjaman</h1>
        </div>
    </div>
    <div class="clearfix"></div>

    <!-- NOTIF -->
    <?php $announce = $this->session->flashdata('announce'); ?>
    <?php if(!empty($announce)): ?>
    <div class="alert alert-<?php echo strpos($announce,'Berhasil')!==false||strpos($announce,'berhasil')!==false?'success':'danger' ?> alert-dismissible">
        <button type="button" class="close" data-dismiss="alert">&times;</button>
        <?php echo $announce ?>
    </div>
    <?php endif; ?>

    <!-- 1. MENUNGGU PERSETUJUAN -->
    <?php if(!empty($menungguList)): ?>
    <div class="row">
        <div class="col-md-12">
            <div class="x_panel" style="border-left:4px solid #f59e0b;">
                <div class="x_title">
                    <h2><i class="fa fa-clock-o" style="color:#f59e0b;"></i> Permintaan Peminjaman
                        <span class="badge" style="background:#f59e0b;color:#fff;"><?php echo count($menungguList) ?></span>
                    </h2>
                    <div class="clearfix"></div>
                </div>
                <div class="x_content">
                    <table class="table table-striped table-bordered">
                        <thead>
                            <tr>
                                <th>No</th><th>Kode</th><th>Nama Anggota</th>
                                <th>Tgl Pengajuan</th><th>Jml Buku</th><th>Aksi</th>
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
                                    <a href="<?php echo base_url()?>peminjaman/approve?id=<?php echo $m->ID_PINJAM ?>"
                                       class="btn btn-success btn-xs"
                                       onclick="return confirm('Setujui peminjaman ini?')">
                                        <i class="fa fa-check"></i> Setujui
                                    </a>
                                    <a href="<?php echo base_url()?>peminjaman/tolak?id=<?php echo $m->ID_PINJAM ?>"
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

    <!-- 2. MENUNGGU KONFIRMASI KEMBALI -->
    <?php if(!empty($menungguKembaliList)): ?>
    <div class="row">
        <div class="col-md-12">
            <div class="x_panel" style="border-left:4px solid #e65100;">
                <div class="x_title">
                    <h2><i class="fa fa-hourglass-half" style="color:#e65100;"></i> Permintaan Pengembalian
                        <span class="badge" style="background:#e65100;color:#fff;"><?php echo count($menungguKembaliList) ?></span>
                    </h2>
                    <div class="clearfix"></div>
                </div>
                <div class="x_content">
                    <table class="table table-striped table-bordered">
                        <thead>
                            <tr>
                                <th>No</th><th>Kode</th><th>Nama Anggota</th>
                                <th>Tgl Pinjam</th><th>Jml Buku</th><th>Aksi</th>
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
                                    <a href="<?php echo base_url()?>peminjaman/konfirmasiKembali?id=<?php echo $m->ID_PINJAM ?>"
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

    <!-- 3. PEMINJAMAN AKTIF + TOMBOL KEMBALIKAN -->
    <?php if(!empty($aktifList)): ?>
    <div class="row">
        <div class="col-md-12">
            <div class="x_panel" style="border-left:4px solid #16a34a;">
                <div class="x_title">
                    <h2><i class="fa fa-book" style="color:#16a34a;"></i> Peminjaman Aktif
                        <span class="badge" style="background:#16a34a;color:#fff;"><?php echo count($aktifList) ?></span>
                    </h2>
                    <div class="clearfix"></div>
                </div>
                <div class="x_content">
                    <table class="table table-striped table-bordered">
                        <thead>
                            <tr>
                                <th>No</th><th>Kode</th><th>Nama Anggota</th>
                                <th>Tgl Pinjam</th><th>Batas Kembali</th><th>Jml</th><th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php $no=1; foreach($aktifList as $a): ?>
                            <?php $batas = !empty($a->TGL_BATAS_KEMBALI) ? $a->TGL_BATAS_KEMBALI : date('Y-m-d', strtotime('+7 day', strtotime($a->TGL_PINJAM))); ?>
                            <?php $terlambat = strtotime(date('Y-m-d')) > strtotime($batas); ?>
                            <tr>
                                <td><?php echo $no++ ?></td>
                                <td><?php echo $a->ID_PINJAM ?></td>
                                <td><?php echo $a->FULL_NAME ?></td>
                                <td><?php echo date('d M Y', strtotime($a->TGL_PINJAM)) ?></td>
                                <td style="color:<?php echo $terlambat?'#dc2626':'#16a34a' ?>;font-weight:600;">
                                    <?php echo date('d M Y', strtotime($batas)) ?>
                                    <?php if($terlambat) echo '<small> (Terlambat)</small>'; ?>
                                </td>
                                <td><?php echo $a->JML_BUKU ?></td>
                                <td>
                                    <button class="btn btn-warning btn-xs btn-kembalikan" data-id="<?php echo $a->ID_PINJAM ?>">
                                        <i class="fa fa-arrow-down"></i> Kembalikan
                                    </button>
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

    <!-- 3. FORM TAMBAH PEMINJAMAN MANUAL -->
    <div class="row">
        <div class="col-md-12">
            <div class="x_panel">
                <div class="x_title">
                    <h2>Tambah Peminjaman Manual</h2>
                    <div class="clearfix"></div>
                </div>
                <div class="x_content">
                    <form method="post" action="<?php echo base_url()?>peminjaman/submit" role="form" enctype="multipart/form-data">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Kode Peminjaman</label>
                                    <input type="text" name="tbBrwCode" class="form-control" value="<?php echo $kode ?>" readonly>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>ID Anggota</label>
                                    <select class="form-control" id="slcAgta" name="slcAgta">
                                        <option value="">Pilih ID Anggota</option>
                                        <?php foreach($anggota as $agt): ?>
                                        <option><?php echo $agt->ID_ANGGOTA ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Tanggal Pinjam</label>
                                    <input type="date" name="tbDateStart" class="form-control" value="<?php echo date('Y-m-d') ?>">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Batas Kembali</label>
                                    <input type="date" name="tbDateEnd" class="form-control" value="<?php echo date('Y-m-d', strtotime('+7 day')) ?>">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Nama Peminjam</label>
                                    <input type="text" name="tbNama" id="tbNama" class="form-control" placeholder="Pilih ID Anggota" readonly>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Nama Petugas</label>
                                    <input readonly name="tbPetugas" class="form-control" value="<?php echo $petugas ?>">
                                </div>
                            </div>
                        </div>
                        <hr>
                        <!-- Buku 1 -->
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Kode Buku</label>
                                    <select class="form-control" name="slcBookCode1" id="slcBookCode1">
                                        <option value="">Pilih Kode Buku</option>
                                        <?php foreach($buku as $kb): ?>
                                        <option><?php echo $kb->ID_BUKU ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Judul</label>
                                    <input type="text" name="tbJudul" id="tbJudul1" class="form-control" placeholder="Judul Buku" readonly>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Penulis</label>
                                    <input type="text" name="tbPenulis" id="tbPenulis1" class="form-control" placeholder="Penulis" readonly>
                                </div>
                            </div>
                        </div>
                        <!-- Buku 2 -->
                        <div class="row" id="row2" style="display:none">
                            <div class="col-md-4">
                                <select class="form-control" name="slcBookCode2" id="slcBookCode2">
                                    <option value="">Pilih Kode Buku</option>
                                    <?php foreach($buku as $kb): ?>
                                    <option><?php echo $kb->ID_BUKU ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <input type="text" name="tbJudul" id="tbJudul2" class="form-control" placeholder="Judul Buku" readonly>
                            </div>
                            <div class="col-md-4">
                                <input type="text" name="tbPenulis" id="tbPenulis2" class="form-control" placeholder="Penulis" readonly>
                            </div>
                        </div>
                        <!-- Buku 3 -->
                        <div class="row" id="row3" style="display:none">
                            <div class="col-md-4">
                                <select class="form-control" name="slcBookCode3" id="slcBookCode3">
                                    <option value="">Pilih Kode Buku</option>
                                    <?php foreach($buku as $kb): ?>
                                    <option><?php echo $kb->ID_BUKU ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <input type="text" name="tbJudul" id="tbJudul3" class="form-control" placeholder="Judul Buku" readonly>
                            </div>
                            <div class="col-md-4">
                                <input type="text" name="tbPenulis" id="tbPenulis3" class="form-control" placeholder="Penulis" readonly>
                            </div>
                        </div>
                        <hr>
                        <input type="submit" name="submit" class="btn btn-primary" value="Simpan Peminjaman">
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Kembalikan -->
<div id="modalKembali" class="modal fade" role="dialog">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title"><i class="fa fa-arrow-down"></i> Proses Pengembalian</h4>
            </div>
            <div class="modal-body" id="isiModalKembali">
                <p class="text-center"><i class="fa fa-spinner fa-spin"></i> Memuat...</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<script>
$(document).ready(function(){

    // Cari anggota
    $("#slcAgta").change(function(){
        $.post("<?php echo base_url()?>peminjaman/searchAgtName", {id: $(this).val()}, function(d){ $("#tbNama").val(d); });
    });

    // Buku 1
    $("#slcBookCode1").change(function(){
        var v = $(this).val();
        if(v){ $('#row2').show(); $.post("<?php echo base_url()?>peminjaman/searchBookTitle",{id:v},function(d){$("#tbJudul1").val(d)}); $.post("<?php echo base_url()?>peminjaman/searchBookAuthor",{id:v},function(d){$("#tbPenulis1").val(d)}); }
        else { $('#tbJudul1,#tbPenulis1').val(''); $('#row2').hide(); $('#slcBookCode2').prop('selectedIndex',0); $('#tbJudul2,#tbPenulis2').val(''); $('#row3').hide(); $('#slcBookCode3').prop('selectedIndex',0); $('#tbJudul3,#tbPenulis3').val(''); }
    });

    // Buku 2
    $("#slcBookCode2").change(function(){
        var v = $(this).val();
        if(v){ $('#row3').show(); $.post("<?php echo base_url()?>peminjaman/searchBookTitle",{id:v},function(d){$("#tbJudul2").val(d)}); $.post("<?php echo base_url()?>peminjaman/searchBookAuthor",{id:v},function(d){$("#tbPenulis2").val(d)}); }
        else { $('#tbJudul2,#tbPenulis2').val(''); $('#row3').hide(); $('#slcBookCode3').prop('selectedIndex',0); $('#tbJudul3,#tbPenulis3').val(''); }
    });

    // Buku 3
    $("#slcBookCode3").change(function(){
        var v = $(this).val();
        if(v){ $.post("<?php echo base_url()?>peminjaman/searchBookTitle",{id:v},function(d){$("#tbJudul3").val(d)}); $.post("<?php echo base_url()?>peminjaman/searchBookAuthor",{id:v},function(d){$("#tbPenulis3").val(d)}); }
        else { $('#tbJudul3,#tbPenulis3').val(''); }
    });

    // Tombol Kembalikan
    $(document).on('click', '.btn-kembalikan', function(){
        var id = $(this).data('id');
        $('#isiModalKembali').html('<p class="text-center"><i class="fa fa-spinner fa-spin"></i> Memuat...</p>');
        $('#modalKembali').modal('show');
        $.ajax({
            url: "<?php echo base_url()?>pengembalian/det",
            type: "POST",
            data: {id: id},
            success: function(data){ $('#isiModalKembali').html(data); },
            error:   function(){ $('#isiModalKembali').html('<p class="text-danger text-center">Gagal memuat data.</p>'); }
        });
    });

});
</script>
