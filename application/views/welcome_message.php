<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Perpustakaan Digital</title>
    <link href="<?php echo base_url()?>assets/vendors/font-awesome/css/font-awesome.min.css" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            min-height: 100vh;
            background: linear-gradient(135deg, #0f4c81 0%, #1a73e8 60%, #7c3aed 100%);
            display: flex; align-items: center; justify-content: center;
        }
        .box { text-align: center; color: #fff; padding: 20px; }
        .box i { font-size: 56px; margin-bottom: 18px; display: block; opacity: .9; }
        .box h1 { font-size: 30px; font-weight: 700; margin-bottom: 8px; }
        .box p { font-size: 14px; opacity: .75; margin-bottom: 36px; }
        .btn-row { display: flex; gap: 14px; justify-content: center; flex-wrap: wrap; }
        .btn {
            display: inline-block; padding: 13px 36px;
            border-radius: 10px; font-size: 15px; font-weight: 600;
            text-decoration: none; transition: all .2s; cursor: pointer;
        }
        .btn-masuk {
            background: #fff; color: #1a73e8;
        }
        .btn-masuk:hover { background: #e8f0fe; color: #0f4c81; }
        .btn-daftar {
            background: rgba(255,255,255,0.15);
            color: #fff; border: 2px solid rgba(255,255,255,0.5);
        }
        .btn-daftar:hover { background: rgba(255,255,255,0.25); color: #fff; }
        .footer { margin-top: 40px; font-size: 12px; opacity: .4; }
    </style>
</head>
<body>
<div class="box">
    <i class="fa fa-book"></i>
    <h1>Perpustakaan Digital</h1>
    <p>Selamat datang di sistem perpustakaan digital</p>
    <div class="btn-row">
        <a href="<?php echo base_url()?>login" class="btn btn-masuk">
            <i class="fa fa-sign-in"></i> Masuk
        </a>
        <a href="<?php echo base_url()?>login#register" class="btn btn-daftar" onclick="sessionStorage.setItem('tab','register')">
            <i class="fa fa-user-plus"></i> Daftar
        </a>
    </div>
    <p class="footer">Perpustakaan &copy; <?php echo date('Y') ?></p>
</div>

<script>
// Kalau dari tombol Daftar, buka tab register di halaman login
if(sessionStorage.getItem('tab') === 'register'){
    sessionStorage.removeItem('tab');
}
</script>
</body>
</html>
