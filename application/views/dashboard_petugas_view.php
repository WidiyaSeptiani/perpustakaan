<div style="display:flex; justify-content:space-between; align-items:flex-start; margin-bottom:24px;">
    <div>
        <h2 style="font-size:26px; font-weight:700; color:#1a1a2e; margin:0;">Dashboard Petugas</h2>
        <p style="color:#888; font-size:13px; margin:4px 0 0;">Selamat datang, <?php echo $this->db->where('USERNAME',$this->session->userdata('username'))->get('admin')->row('FULLNAME') ?></p>
    </div>
    <a href="<?php echo base_url()?>dashboard/logout" style="font-size:13px; color:#e53e3e; text-decoration:none; margin-top:6px;">Logout</a>
</div>

<!-- Stat Cards -->
<div class="row" style="margin-bottom:0;">
    <div class="col-md-3 col-sm-6" style="margin-bottom:16px;">
        <div class="stat-card">
            <div class="stat-icon blue"><i class="fa fa-book"></i></div>
            <div class="stat-info">
                <p>Total Buku</p>
                <h3><?php echo $bkCount ?></h3>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6" style="margin-bottom:16px;">
        <div class="stat-card">
            <div class="stat-icon green"><i class="fa fa-users"></i></div>
            <div class="stat-info">
                <p>Total Anggota</p>
                <h3><?php echo $agtCount ?></h3>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6" style="margin-bottom:16px;">
        <div class="stat-card">
            <div class="stat-icon yellow"><i class="fa fa-clock-o"></i></div>
            <div class="stat-info">
                <p>Peminjaman Aktif</p>
                <h3><?php echo $pnjCount ?></h3>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6" style="margin-bottom:16px;">
        <div class="stat-card">
            <div class="stat-icon red"><i class="fa fa-exclamation-triangle"></i></div>
            <div class="stat-info">
                <p>Terlambat</p>
                <h3><?php echo $terlambat ?></h3>
            </div>
        </div>
    </div>
</div>

<!-- Akses Cepat -->
<div class="row">
    <div class="col-md-12">
        <div class="panel-card" style="margin-top:8px; padding:18px 24px;">
            <div style="display:flex; gap:10px; flex-wrap:wrap;">
                <a href="<?php echo base_url()?>buku/add" class="btn btn-default"><i class="fa fa-plus"></i> Tambah Buku</a>
                <a href="<?php echo base_url()?>peminjaman" class="btn btn-default"><i class="fa fa-arrow-up"></i> Catat Peminjaman</a>
                <a href="<?php echo base_url()?>pengembalian" class="btn btn-default"><i class="fa fa-arrow-down"></i> Proses Pengembalian</a>
                <a href="<?php echo base_url()?>laporan" class="btn btn-primary"><i class="fa fa-print"></i> Cetak Laporan</a>
            </div>
        </div>
    </div>
</div>

<!-- Tabel Peminjaman Terbaru -->
<div class="panel-card">
    <h5>Peminjaman Terbaru</h5>
    <table class="table table-hover" style="margin-bottom:0;">
        <thead>
            <tr>
                <th>Anggota</th>
                <th>Buku</th>
                <th>Tgl Pinjam</th>
                <th>Tgl Kembali</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
        <?php if(empty($recentPinjam)): ?>
            <tr><td colspan="6" style="text-align:center; color:#aaa; padding:24px;">Belum ada data peminjaman</td></tr>
        <?php else: ?>
            <?php foreach($recentPinjam as $r): ?>
            <tr>
                <td><?php echo $r->FULL_NAME ?></td>
                <td><?php echo $r->TITLE ?></td>
                <td><?php echo date('d/m/Y', strtotime($r->TGL_PINJAM)) ?></td>
                <td><?php echo $r->TGL_KEMBALI ? date('d/m/Y', strtotime($r->TGL_KEMBALI)) : '-' ?></td>
                <td>
                    <?php if($r->STATUS == 'Sudah Kembali'): ?>
                        <span class="badge-status badge-kembali">Dikembalikan</span>
                    <?php elseif($r->TGL_KEMBALI && $r->TGL_KEMBALI < date('Y-m-d') && $r->STATUS == 'Belum Kembali'): ?>
                        <span class="badge-status badge-terlambat">Terlambat</span>
                    <?php else: ?>
                        <span class="badge-status badge-pinjam">Dipinjam</span>
                    <?php endif; ?>
                </td>
                <td>
                    <?php if($r->STATUS == 'Belum Kembali'): ?>
                    <a href="<?php echo base_url()?>pengembalian" class="btn btn-success btn-xs"><i class="fa fa-check"></i> Konfirmasi</a>
                    <?php else: ?>
                    <span style="color:#aaa; font-size:12px;">Selesai</span>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>
        <?php endif; ?>
        </tbody>
    </table>
</div>
