<div class="">
    <div class="page-title" style="padding: 8px">
        <div class="title_left">
            <h1><i class="fa fa-print"></i> Laporan</h1>
        </div>
    </div>
    <div class="clearfix"></div>
    <div class="row">
        <!-- Laporan Buku -->
        <div class="col-md-4 col-sm-6 col-xs-12">
            <div class="x_panel">
                <div class="x_title">
                    <h2><i class="fa fa-book"></i> Laporan Data Buku</h2>
                    <div class="clearfix"></div>
                </div>
                <div class="x_content">
                    <p>Cetak laporan seluruh data buku yang tersedia di perpustakaan.</p>
                    <a href="<?php echo base_url() ?>laporan/cetakBuku" target="_blank" class="btn btn-primary btn-block"><i class="fa fa-print"></i> Cetak Laporan Buku</a>
                </div>
            </div>
        </div>
        <!-- Laporan Peminjaman -->
        <div class="col-md-4 col-sm-6 col-xs-12">
            <div class="x_panel">
                <div class="x_title">
                    <h2><i class="fa fa-arrow-up"></i> Laporan Peminjaman</h2>
                    <div class="clearfix"></div>
                </div>
                <div class="x_content">
                    <form method="get" action="<?php echo base_url() ?>laporan/cetakPeminjaman" target="_blank">
                        <div class="form-group">
                            <label>Tanggal Awal</label>
                            <input type="date" name="tgl_awal" class="form-control" value="<?php echo date('Y-m-01') ?>">
                        </div>
                        <div class="form-group">
                            <label>Tanggal Akhir</label>
                            <input type="date" name="tgl_akhir" class="form-control" value="<?php echo date('Y-m-d') ?>">
                        </div>
                        <button type="submit" class="btn btn-warning btn-block"><i class="fa fa-print"></i> Cetak Laporan Peminjaman</button>
                    </form>
                </div>
            </div>
        </div>
        <!-- Laporan Pengembalian -->
        <div class="col-md-4 col-sm-6 col-xs-12">
            <div class="x_panel">
                <div class="x_title">
                    <h2><i class="fa fa-arrow-down"></i> Laporan Pengembalian</h2>
                    <div class="clearfix"></div>
                </div>
                <div class="x_content">
                    <form method="get" action="<?php echo base_url() ?>laporan/cetakPengembalian" target="_blank">
                        <div class="form-group">
                            <label>Tanggal Awal</label>
                            <input type="date" name="tgl_awal" class="form-control" value="<?php echo date('Y-m-01') ?>">
                        </div>
                        <div class="form-group">
                            <label>Tanggal Akhir</label>
                            <input type="date" name="tgl_akhir" class="form-control" value="<?php echo date('Y-m-d') ?>">
                        </div>
                        <button type="submit" class="btn btn-success btn-block"><i class="fa fa-print"></i> Cetak Laporan Pengembalian</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
