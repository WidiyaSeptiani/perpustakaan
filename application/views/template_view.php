<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo $title ?> | Perpustakaan</title>
    <link href="<?php echo base_url() ?>assets/vendors/bootstrap/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?php echo base_url() ?>assets/vendors/font-awesome/css/font-awesome.min.css" rel="stylesheet">
    <link href="<?php echo base_url() ?>assets/vendors/datatables.net-bs/css/dataTables.bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo base_url() ?>assets/vendors/swal/sweetalert.css">
    <!-- jQuery dimuat di head agar tersedia untuk semua script di view -->
    <script src="<?php echo base_url() ?>assets/vendors/jquery/dist/jquery.min.js"></script>
    <script src="<?php echo base_url() ?>assets/vendors/bootstrap/dist/js/bootstrap.min.js"></script>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Segoe UI', Arial, sans-serif; background: #f4f6f9; display: flex; min-height: 100vh; }

        /* Sidebar */
        .sidebar {
            width: 210px;
            min-height: 100vh;
            background: linear-gradient(160deg, #4f46e5 0%, #7c3aed 100%);
            display: flex;
            flex-direction: column;
            position: fixed;
            top: 0; left: 0; bottom: 0;
            z-index: 100;
        }
        .sidebar-brand {
            padding: 22px 20px 18px;
            border-bottom: 1px solid rgba(255,255,255,0.15);
        }
        .sidebar-brand .brand-icon {
            width: 38px; height: 38px;
            background: rgba(255,255,255,0.2);
            border-radius: 8px;
            display: inline-flex; align-items: center; justify-content: center;
            margin-bottom: 6px;
        }
        .sidebar-brand .brand-icon i { color: #fff; font-size: 18px; }
        .sidebar-brand h4 { color: #fff; font-size: 15px; font-weight: 700; margin: 0; }
        .sidebar-brand small { color: rgba(255,255,255,0.7); font-size: 11px; }
        .sidebar-nav { padding: 16px 0; flex: 1; }
        .sidebar-nav a {
            display: flex; align-items: center; gap: 10px;
            padding: 11px 20px;
            color: rgba(255,255,255,0.75);
            text-decoration: none;
            font-size: 14px;
            transition: all 0.2s;
            border-left: 3px solid transparent;
        }
        .sidebar-nav a:hover, .sidebar-nav a.active {
            background: rgba(255,255,255,0.15);
            color: #fff;
            border-left-color: #fff;
        }
        .sidebar-nav a i { width: 18px; text-align: center; font-size: 15px; }

        /* Main */
        .main-wrapper { margin-left: 210px; flex: 1; display: flex; flex-direction: column; min-height: 100vh; }

        /* Topbar */
        .topbar {
            background: #fff;
            padding: 0 28px;
            height: 56px;
            display: flex; align-items: center; justify-content: flex-end;
            border-bottom: 1px solid #e8eaf0;
            position: sticky; top: 0; z-index: 99;
        }
        .topbar .user-info {
            display: flex; align-items: center; gap: 10px;
            cursor: pointer; position: relative;
        }
        .topbar .user-avatar {
            width: 34px; height: 34px; border-radius: 50%;
            background: #4f46e5; color: #fff;
            display: flex; align-items: center; justify-content: center;
            font-weight: 700; font-size: 14px;
        }
        .topbar .user-name { font-size: 14px; font-weight: 600; color: #333; }
        .topbar .dropdown-menu { min-width: 160px; }

        /* Content */
        .content-area { padding: 28px; flex: 1; }

        /* Cards */
        .stat-card {
            background: #fff;
            border-radius: 12px;
            padding: 20px 22px;
            display: flex; align-items: center; gap: 16px;
            box-shadow: 0 1px 4px rgba(0,0,0,0.07);
            margin-bottom: 0;
        }
        .stat-icon {
            width: 52px; height: 52px; border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-size: 22px; flex-shrink: 0;
        }
        .stat-icon.blue   { background: #e8f0fe; color: #4f46e5; }
        .stat-icon.green  { background: #e6f9f0; color: #16a34a; }
        .stat-icon.yellow { background: #fef9e7; color: #d97706; }
        .stat-icon.red    { background: #fef2f2; color: #dc2626; }
        .stat-info p { font-size: 12px; color: #888; margin: 0 0 2px; }
        .stat-info h3 { font-size: 26px; font-weight: 700; color: #1a1a2e; margin: 0; }

        /* Table panel */
        .panel-card {
            background: #fff;
            border-radius: 12px;
            padding: 24px;
            box-shadow: 0 1px 4px rgba(0,0,0,0.07);
            margin-top: 24px;
        }
        .panel-card h5 { font-size: 17px; font-weight: 700; color: #1a1a2e; margin-bottom: 18px; }
        .table th { font-size: 11px; text-transform: uppercase; color: #888; font-weight: 600; border-top: none; }
        .table td { font-size: 13px; color: #444; vertical-align: middle; }
        .badge-status {
            padding: 4px 10px; border-radius: 20px; font-size: 11px; font-weight: 600;
        }
        .badge-pinjam    { background: #e8f5e9; color: #2e7d32; }
        .badge-kembali   { background: #e3f2fd; color: #1565c0; }
        .badge-terlambat { background: #fce4ec; color: #c62828; }

        footer { text-align: center; padding: 14px; font-size: 12px; color: #aaa; background: #fff; border-top: 1px solid #eee; }
    </style>
</head>
<body>

<!-- Sidebar -->
<div class="sidebar">
    <div class="sidebar-brand">
        <div class="brand-icon"><i class="fa fa-book"></i></div>
        <?php if($this->session->userdata('role')=='superadmin'): ?>
        <h4>Admin Panel</h4>
        <?php else: ?>
        <h4>Petugas Panel</h4>
        <?php endif; ?>
        <small>Perpustakaan Digital</small>
    </div>
    <nav class="sidebar-nav">
        <a href="<?php echo base_url()?>dashboard" class="<?php echo ($title=='Dashboard')?'active':'' ?>">
            <i class="fa fa-dashboard"></i> Dashboard
        </a>
        <a href="<?php echo base_url()?>buku" class="<?php echo (strpos($title,'Buku')!==false)?'active':'' ?>">
            <i class="fa fa-book"></i> Kelola Buku
        </a>
        <a href="<?php echo base_url()?>kategori" class="<?php echo (strpos($title,'Kategori')!==false)?'active':'' ?>">
            <i class="fa fa-tags"></i> Kategori
        </a>
        <a href="<?php echo base_url()?>peminjaman" class="<?php echo ($title=='Peminjaman')?'active':'' ?>">
            <i class="fa fa-arrow-circle-up"></i> Peminjaman
        </a>
        <a href="<?php echo base_url()?>pengembalian" class="<?php echo ($title=='Pengembalian')?'active':'' ?>">
            <i class="fa fa-arrow-circle-down"></i> Pengembalian
        </a>
        <a href="<?php echo base_url()?>anggota" class="<?php echo ($title=='Anggota')?'active':'' ?>">
            <i class="fa fa-users"></i> Kelola User
        </a>
        <a href="<?php echo base_url()?>laporan" class="<?php echo ($title=='Laporan')?'active':'' ?>">
            <i class="fa fa-print"></i> Cetak Laporan
        </a>
        <?php if($this->session->userdata('role')=='superadmin'): ?>
        <a href="<?php echo base_url()?>petugas" class="<?php echo ($title=='Petugas')?'active':'' ?>">
            <i class="fa fa-user-circle"></i> Kelola Petugas
        </a>
        <?php endif; ?>
    </nav>
</div>

<!-- Main -->
<div class="main-wrapper">
    <!-- Topbar -->
    <div class="topbar">
        <div class="user-info dropdown">
            <div class="user-avatar dropdown-toggle" data-toggle="dropdown">
                <?php echo strtoupper(substr($this->session->userdata('username'),0,1)) ?>
            </div>
            <span class="user-name dropdown-toggle" data-toggle="dropdown">
                <?php echo $this->db->where('USERNAME',$this->session->userdata('username'))->get('admin')->row('FULLNAME') ?>
                <i class="fa fa-angle-down"></i>
            </span>
            <ul class="dropdown-menu dropdown-menu-right">
                <li><a href="<?php echo base_url()?>dashboard/logout"><i class="fa fa-sign-out"></i> Logout</a></li>
            </ul>
        </div>
    </div>

    <!-- Content -->
    <div class="content-area">
        <?php $this->load->view($primary_view); ?>
    </div>

    <footer>Perpustakaan &copy; <?php echo date('Y') ?></footer>
</div>

<!-- Modal Profile -->
<div id="profileModal" class="modal fade" role="dialog">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title">Profil</h4>
            </div>
            <div class="modal-body"><div id="contents"></div></div>
        </div>
    </div>
</div>

<script src="<?php echo base_url() ?>assets/vendors/datatables.net/js/jquery.dataTables.min.js"></script>
<script src="<?php echo base_url() ?>assets/vendors/datatables.net-bs/js/dataTables.bootstrap.min.js"></script>
<script src="<?php echo base_url() ?>assets/vendors/swal/sweetalert-dev.js"></script>
</body>
</html>
