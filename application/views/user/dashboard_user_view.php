<?php $nama = $this->session->userdata("user_name"); ?>
<div style="margin-bottom:24px;">
    <h3 style="font-weight:700; color:#1a1a2e;">Halo, <?php echo $nama ?></h3>
    <p style="color:#888; font-size:14px;">Selamat datang di portal anggota perpustakaan.</p>
</div>
<?php
    $aktif=0; $selesai=0; $menunggu=0;
    foreach($pinjamList as $p){
        if($p->STATUS_DETAIL=='Belum Kembali') $aktif++;
        elseif($p->STATUS_DETAIL=='Sudah Kembali') $selesai++;
        elseif($p->STATUS_DETAIL=='Menunggu Persetujuan') $menunggu++;
    }
?>
<div class="row" style="margin-bottom:20px;">
    <div class="col-md-3 col-sm-6" style="margin-bottom:14px;">
        <div style="background:#fff;border-radius:12px;padding:20px;box-shadow:0 1px 4px rgba(0,0,0,0.07);display:flex;align-items:center;gap:16px;">
            <div style="width:50px;height:50px;border-radius:50%;background:#e8f0fe;display:flex;align-items:center;justify-content:center;font-size:22px;color:#1a73e8;"><i class="fa fa-book"></i></div>
            <div><p style="font-size:12px;color:#888;margin:0;">Total Buku</p><h3 style="font-size:24px;font-weight:700;color:#1a1a2e;margin:0;"><?php echo $totalBuku ?></h3></div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6" style="margin-bottom:14px;">
        <div style="background:#fff;border-radius:12px;padding:20px;box-shadow:0 1px 4px rgba(0,0,0,0.07);display:flex;align-items:center;gap:16px;">
            <div style="width:50px;height:50px;border-radius:50%;background:#fef9e7;display:flex;align-items:center;justify-content:center;font-size:22px;color:#d97706;"><i class="fa fa-clock-o"></i></div>
            <div><p style="font-size:12px;color:#888;margin:0;">Menunggu</p><h3 style="font-size:24px;font-weight:700;color:#1a1a2e;margin:0;"><?php echo $menunggu ?></h3></div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6" style="margin-bottom:14px;">
        <div style="background:#fff;border-radius:12px;padding:20px;box-shadow:0 1px 4px rgba(0,0,0,0.07);display:flex;align-items:center;gap:16px;">
            <div style="width:50px;height:50px;border-radius:50%;background:#e8f5e9;display:flex;align-items:center;justify-content:center;font-size:22px;color:#16a34a;"><i class="fa fa-arrow-up"></i></div>
            <div><p style="font-size:12px;color:#888;margin:0;">Dipinjam</p><h3 style="font-size:24px;font-weight:700;color:#1a1a2e;margin:0;"><?php echo $aktif ?></h3></div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6" style="margin-bottom:14px;">
        <div style="background:#fff;border-radius:12px;padding:20px;box-shadow:0 1px 4px rgba(0,0,0,0.07);display:flex;align-items:center;gap:16px;">
            <div style="width:50px;height:50px;border-radius:50%;background:#e3f2fd;display:flex;align-items:center;justify-content:center;font-size:22px;color:#1565c0;"><i class="fa fa-check-circle"></i></div>
            <div><p style="font-size:12px;color:#888;margin:0;">Dikembalikan</p><h3 style="font-size:24px;font-weight:700;color:#1a1a2e;margin:0;"><?php echo $selesai ?></h3></div>
        </div>
    </div>
</div>
<?php $menungguList = array_filter($pinjamList, function($p){ return $p->STATUS_DETAIL == "Menunggu Persetujuan"; }); ?>
<?php if(!empty($menungguList)): ?>
<div class="panel-card" style="border-left:4px solid #f59e0b;margin-bottom:20px;">
    <h5><i class="fa fa-clock-o" style="color:#f59e0b;"></i> Menunggu Persetujuan Admin</h5>
    <table class="table table-hover" style="margin:0;">
        <thead><tr>
            <th style="font-size:11px;color:#888;border-top:none;">Buku</th>
            <th style="font-size:11px;color:#888;border-top:none;">Tgl Pengajuan</th>
            <th style="font-size:11px;color:#888;border-top:none;">Status</th>
        </tr></thead>
        <tbody>
        <?php foreach($menungguList as $p): ?>
        <tr>
            <td style="font-size:13px;"><?php echo $p->TITLE ?></td>
            <td style="font-size:13px;"><?php echo date("d/m/Y", strtotime($p->TGL_PINJAM)) ?></td>
            <td><span style="background:#fef9e7;color:#d97706;padding:3px 10px;border-radius:20px;font-size:11px;font-weight:600;">Menunggu Persetujuan</span></td>
        </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php endif; ?>
<?php $aktifList = array_filter($pinjamList, function($p){ return $p->STATUS_DETAIL == "Belum Kembali"; }); ?>
<?php if(!empty($aktifList)): ?>
<div class="panel-card">
    <h5>Peminjaman Aktif</h5>
    <table class="table table-hover" style="margin:0;">
        <thead><tr>
            <th style="font-size:11px;color:#888;border-top:none;">Buku</th>
            <th style="font-size:11px;color:#888;border-top:none;">Tgl Pinjam</th>
            <th style="font-size:11px;color:#888;border-top:none;">Batas Kembali</th>
            <th style="font-size:11px;color:#888;border-top:none;">Status</th>
            <th style="font-size:11px;color:#888;border-top:none;">Aksi</th>
        </tr></thead>
        <tbody>
        <?php foreach($aktifList as $p): ?>
        <?php $batas = !empty($p->TGL_BATAS_KEMBALI) ? $p->TGL_BATAS_KEMBALI : date("Y-m-d", strtotime("+7 day", strtotime($p->TGL_PINJAM))); $terlambat = (strtotime(date("Y-m-d")) > strtotime($batas)); ?>
        <tr>
            <td style="font-size:13px;"><?php echo $p->TITLE ?></td>
            <td style="font-size:13px;"><?php echo date("d/m/Y", strtotime($p->TGL_PINJAM)) ?></td>
            <td style="font-size:13px;"><?php echo date("d/m/Y", strtotime($batas)) ?></td>
            <td><?php if($terlambat): ?><span class="badge-terlambat">Terlambat</span><?php else: ?><span class="badge-pinjam">Dipinjam</span><?php endif; ?></td>
            <td><a href="<?php echo base_url()?>user/cetakBukti?id=<?php echo $p->ID_PINJAM ?>" target="_blank" class="btn btn-default btn-xs"><i class="fa fa-print"></i> Cetak</a></td>
        </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php endif; ?>
