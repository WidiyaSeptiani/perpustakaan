<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo $title ?> | Perpustakaan</title>
    <link href="<?php echo base_url() ?>assets/vendors/bootstrap/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?php echo base_url() ?>assets/vendors/font-awesome/css/font-awesome.min.css" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Segoe UI', Arial, sans-serif; background: #f4f6f9; display: flex; min-height: 100vh; }

        .sidebar {
            width: 220px; min-height: 100vh;
            background: linear-gradient(160deg, #0f4c81 0%, #1a73e8 100%);
            position: fixed; top: 0; left: 0; bottom: 0;
            display: flex; flex-direction: column; z-index: 100;
        }
        .sidebar-brand { padding: 22px 20px 18px; border-bottom: 1px solid rgba(255,255,255,0.15); }
        .sidebar-brand .brand-icon {
            width: 40px; height: 40px; background: rgba(255,255,255,0.2);
            border-radius: 10px; display: inline-flex; align-items: center;
            justify-content: center; margin-bottom: 8px;
        }
        .sidebar-brand .brand-icon i { color: #fff; font-size: 20px; }
        .sidebar-brand h4 { color: #fff; font-size: 15px; font-weight: 700; margin: 0; }
        .sidebar-brand small { color: rgba(255,255,255,0.65); font-size: 11px; }
        .sidebar-nav { padding: 14px 0; flex: 1; }
        .sidebar-nav a {
            display: flex; align-items: center; gap: 10px;
            padding: 11px 20px; color: rgba(255,255,255,0.75);
            text-decoration: none; font-size: 14px;
            border-left: 3px solid transparent; transition: all 0.2s;
        }
        .sidebar-nav a:hover, .sidebar-nav a.active {
            background: rgba(255,255,255,0.15); color: #fff; border-left-color: #fff;
        }
        .sidebar-nav a i { width: 18px; text-align: center; }
        .sidebar-user {
            padding: 16px 20px; border-top: 1px solid rgba(255,255,255,0.15);
            display: flex; align-items: center; gap: 10px;
        }
        .sidebar-user .avatar {
            width: 36px; height: 36px; border-radius: 50%;
            background: rgba(255,255,255,0.25); color: #fff;
            display: flex; align-items: center; justify-content: center;
            font-weight: 700; font-size: 15px; flex-shrink: 0;
        }
        .sidebar-user .uname { color: #fff; font-size: 13px; font-weight: 600; }
        .sidebar-user .urole { color: rgba(255,255,255,0.6); font-size: 11px; }

        .main-wrapper { margin-left: 220px; flex: 1; display: flex; flex-direction: column; }
        .topbar {
            background: #fff; height: 56px; padding: 0 28px;
            display: flex; align-items: center; justify-content: space-between;
            border-bottom: 1px solid #e8eaf0; position: sticky; top: 0; z-index: 99;
        }
        .topbar h6 { font-size: 15px; font-weight: 600; color: #333; margin: 0; }
        .topbar a { font-size: 13px; color: #e53e3e; text-decoration: none; }
        .content-area { padding: 28px; flex: 1; }

        .book-card {
            background: #fff; border-radius: 12px; overflow: hidden;
            box-shadow: 0 1px 4px rgba(0,0,0,0.08); transition: transform 0.2s, box-shadow 0.2s;
            height: 100%; display: flex; flex-direction: column;
        }
        .book-card:hover { transform: translateY(-3px); box-shadow: 0 4px 16px rgba(0,0,0,0.12); }
        .book-card img { width: 100%; height: 200px; object-fit: cover; background: #f0f4ff; }
        .book-card .card-body { padding: 14px; flex: 1; display: flex; flex-direction: column; }
        .book-card .card-title { font-size: 14px; font-weight: 600; color: #1a1a2e; margin-bottom: 4px; }
        .book-card .card-author { font-size: 12px; color: #888; margin-bottom: 8px; }
        .book-card .badge-kat { font-size: 10px; background: #e8f0fe; color: #4f46e5; padding: 2px 8px; border-radius: 20px; }
        .book-card .stok { font-size: 12px; margin-top: auto; padding-top: 8px; }

        .panel-card { background: #fff; border-radius: 12px; padding: 24px; box-shadow: 0 1px 4px rgba(0,0,0,0.07); margin-bottom: 20px; }
        .panel-card h5 { font-size: 16px; font-weight: 700; color: #1a1a2e; margin-bottom: 16px; }
        .badge-pinjam  { background: #e8f5e9; color: #2e7d32; padding: 3px 10px; border-radius: 20px; font-size: 11px; font-weight: 600; }
        .badge-kembali { background: #e3f2fd; color: #1565c0; padding: 3px 10px; border-radius: 20px; font-size: 11px; font-weight: 600; }
        .badge-terlambat { background: #fce4ec; color: #c62828; padding: 3px 10px; border-radius: 20px; font-size: 11px; font-weight: 600; }

        .star { color: #f59e0b; }
        footer { text-align: center; padding: 14px; font-size: 12px; color: #aaa; background: #fff; border-top: 1px solid #eee; }
    </style>
</head>
<body>
<div class="sidebar">
    <div class="sidebar-brand">
        <div class="brand-icon"><i class="fa fa-book"></i></div>
        <h4>Perpustakaan</h4>
        <small>Portal Anggota</small>
    </div>
    <nav class="sidebar-nav">
        <a href="<?php echo base_url()?>user/dashboard" class="<?php echo $title=='Dashboard'?'active':'' ?>">
            <i class="fa fa-home"></i> Dashboard
        </a>
        <a href="<?php echo base_url()?>user/profile" class="<?php echo $title=='Profil Saya' || $title=='Edit Profil' ?'active':'' ?>">
            <i class="fa fa-user"></i> Profil Saya
        </a>
        <a href="<?php echo base_url()?>user/katalog" class="<?php echo $title=='Katalog Buku'?'active':'' ?>">
            <i class="fa fa-th-large"></i> Katalog Buku
        </a>
        <a href="<?php echo base_url()?>user/peminjaman" class="<?php echo $title=='Riwayat Peminjaman'?'active':'' ?>">
            <i class="fa fa-history"></i> Peminjaman Saya
        </a>
    </nav>
    <div class="sidebar-user">
        <div class="avatar"><?php echo strtoupper(substr($this->session->userdata('user_name'),0,1)) ?></div>
        <div>
            <div class="uname"><?php echo $this->session->userdata('user_name') ?></div>
            <div class="urole"><?php echo $this->session->userdata('user_id') ?></div>
        </div>
    </div>
</div>

<div class="main-wrapper">
    <div class="topbar">
        <h6><?php echo $title ?></h6>
        <a href="<?php echo base_url()?>user/logout"><i class="fa fa-sign-out"></i> Logout</a>
    </div>
    <div class="content-area">
        <?php $this->load->view($content_view); ?>
    </div>
    <footer>Perpustakaan &copy; <?php echo date('Y') ?></footer>
</div>

<script src="<?php echo base_url() ?>assets/vendors/jquery/dist/jquery.min.js"></script>
<script src="<?php echo base_url() ?>assets/vendors/bootstrap/dist/js/bootstrap.min.js"></script>
</body>
</html>
