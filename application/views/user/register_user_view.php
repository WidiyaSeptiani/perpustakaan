<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Daftar Anggota | Perpustakaan</title>
    <link href="<?php echo base_url() ?>assets/vendors/bootstrap/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?php echo base_url() ?>assets/vendors/font-awesome/css/font-awesome.min.css" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            min-height: 100vh; display: flex;
            background: #f0f4ff;
        }
        .left-panel {
            width: 40%; background: linear-gradient(145deg, #0f4c81 0%, #1a73e8 100%);
            display: flex; flex-direction: column; align-items: center; justify-content: center;
            padding: 40px; color: #fff;
        }
        .left-panel i { font-size: 56px; margin-bottom: 20px; opacity: 0.9; }
        .left-panel h2 { font-size: 26px; font-weight: 700; margin-bottom: 12px; }
        .left-panel ul { list-style: none; padding: 0; }
        .left-panel ul li { font-size: 14px; opacity: 0.85; margin-bottom: 10px; }
        .left-panel ul li i { margin-right: 8px; }
        .right-panel { flex: 1; display: flex; align-items: center; justify-content: center; padding: 30px 40px; overflow-y: auto; }
        .form-box { width: 100%; max-width: 480px; }
        .form-box h3 { font-size: 22px; font-weight: 700; color: #1a1a2e; margin-bottom: 4px; }
        .form-box .sub { font-size: 13px; color: #888; margin-bottom: 22px; }
        .form-group { margin-bottom: 14px; }
        .form-group label { font-size: 13px; font-weight: 600; color: #555; margin-bottom: 5px; display: block; }
        .input-icon { position: relative; }
        .input-icon i { position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: #aaa; font-size: 14px; }
        .input-icon input, .input-icon select { padding-left: 36px; }
        .input-icon textarea { padding-left: 36px; padding-top: 10px; }
        .input-icon i.icon-top { top: 14px; transform: none; }
        .form-control {
            border-radius: 8px; height: 44px; font-size: 14px;
            border: 1px solid #dde1e7; width: 100%; padding: 0 12px;
        }
        .form-control:focus { border-color: #1a73e8; box-shadow: 0 0 0 3px rgba(26,115,232,0.1); outline: none; }
        .btn-submit {
            background: #1a73e8; color: #fff; border: none; border-radius: 8px;
            height: 46px; font-size: 15px; font-weight: 600; width: 100%; cursor: pointer;
        }
        .btn-submit:hover { background: #0f4c81; }
        .link-login { text-align: center; font-size: 13px; color: #888; margin-top: 14px; }
        .link-login a { color: #1a73e8; font-weight: 600; text-decoration: none; }
        .alert { border-radius: 8px; font-size: 13px; padding: 10px 14px; margin-bottom: 16px; }
        .alert-danger { background: #fef2f2; color: #c62828; border: 1px solid #fecaca; }
        .row-form { display: flex; gap: 12px; }
        .row-form .form-group { flex: 1; }
        @media(max-width:768px){ .left-panel { display: none; } .row-form { flex-direction: column; gap: 0; } }
    </style>
</head>
<body>
<div class="left-panel">
    <i class="fa fa-user-plus"></i>
    <h2>Bergabung Sekarang</h2>
    <ul>
        <li><i class="fa fa-check-circle"></i> Akses katalog buku lengkap</li>
        <li><i class="fa fa-check-circle"></i> Pantau status peminjaman</li>
        <li><i class="fa fa-check-circle"></i> Cetak bukti peminjaman</li>
        <li><i class="fa fa-check-circle"></i> Tulis ulasan buku favorit</li>
    </ul>
</div>
<div class="right-panel">
    <div class="form-box">
        <h3>Buat Akun Baru</h3>
        <p class="sub">Isi data diri Anda untuk mendaftar sebagai anggota</p>

        <?php $announce = $this->session->flashdata('announce'); ?>
        <?php if(!empty($announce)): ?>
            <div class="alert alert-danger"><?php echo $announce ?></div>
        <?php endif; ?>

        <form method="post" action="<?php echo base_url()?>user/doRegister">
            <div class="form-group">
                <label>Nama Lengkap</label>
                <div class="input-icon">
                    <i class="fa fa-user-o"></i>
                    <input type="text" name="nama" class="form-control" placeholder="Nama lengkap" required>
                </div>
            </div>

            <div class="form-group">
                <label>Email</label>
                <div class="input-icon">
                    <i class="fa fa-envelope-o"></i>
                    <input type="email" name="email" class="form-control" placeholder="email@contoh.com" required>
                </div>
            </div>

            <div class="row-form">
                <div class="form-group">
                    <label>No. Telepon</label>
                    <div class="input-icon">
                        <i class="fa fa-phone"></i>
                        <input type="number" name="telp" class="form-control" placeholder="08xxxxxxxxxx" required>
                    </div>
                </div>
                <div class="form-group">
                    <label>Jenis Kelamin</label>
                    <div class="input-icon">
                        <i class="fa fa-venus-mars"></i>
                        <select name="gender" class="form-control">
                            <option value="L">Laki-laki</option>
                            <option value="P">Perempuan</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="row-form">
                <div class="form-group">
                    <label>Tempat Lahir</label>
                    <div class="input-icon">
                        <i class="fa fa-map-marker"></i>
                        <input type="text" name="tmp_lahir" class="form-control" placeholder="Kota lahir">
                    </div>
                </div>
                <div class="form-group">
                    <label>Tanggal Lahir</label>
                    <div class="input-icon">
                        <i class="fa fa-calendar"></i>
                        <input type="date" name="tgl_lahir" class="form-control" required>
                    </div>
                </div>
            </div>

            <div class="form-group">
                <label>Alamat</label>
                <div class="input-icon">
                    <i class="fa fa-home icon-top"></i>
                    <textarea name="alamat" class="form-control" placeholder="Alamat lengkap" rows="3" style="height:auto; padding-left:36px; padding-top:10px;"></textarea>
                </div>
            </div>

            <div class="row-form">
                <div class="form-group">
                    <label>Password</label>
                    <div class="input-icon">
                        <i class="fa fa-lock"></i>
                        <input type="password" name="password" class="form-control" placeholder="Min. 6 karakter" required>
                    </div>
                </div>
                <div class="form-group">
                    <label>Konfirmasi Password</label>
                    <div class="input-icon">
                        <i class="fa fa-lock"></i>
                        <input type="password" name="cpassword" class="form-control" placeholder="Ulangi password" required>
                    </div>
                </div>
            </div>

            <div style="margin-top:8px;">
                <button type="submit" name="register" class="btn-submit">
                    <i class="fa fa-user-plus"></i> Daftar Sekarang
                </button>
            </div>
        </form>

        <div class="link-login">
            Sudah punya akun? <a href="<?php echo base_url()?>user/login">Masuk di sini</a>
        </div>
    </div>
</div>
</body>
</html>
