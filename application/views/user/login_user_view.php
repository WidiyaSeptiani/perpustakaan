<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login & Daftar | Perpustakaan</title>
    <link href="<?php echo base_url() ?>assets/vendors/bootstrap/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?php echo base_url() ?>assets/vendors/font-awesome/css/font-awesome.min.css" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            min-height: 100vh;
            background: linear-gradient(135deg, #0f4c81 0%, #1a73e8 100%);
            display: flex; align-items: center; justify-content: center;
            padding: 20px;
        }
        .card {
            background: #fff; border-radius: 18px;
            width: 100%; max-width: 420px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.2);
        }
        .card-header {
            background: linear-gradient(135deg, #0f4c81, #1a73e8);
            padding: 28px 32px 24px;
            text-align: center; color: #fff;
            border-radius: 18px 18px 0 0;
        }
        .card-header i { font-size: 36px; margin-bottom: 8px; display: block; }
        .card-header h4 { font-size: 20px; font-weight: 700; margin: 0 0 2px; }
        .card-header p { font-size: 13px; opacity: 0.8; margin: 0; }
        .card-body { padding: 28px 32px 32px; }

        .tabs {
            display: flex; background: #f0f4ff;
            border-radius: 10px; padding: 4px; margin-bottom: 24px;
        }
        .tabs button {
            flex: 1; border: none; background: transparent;
            padding: 10px; border-radius: 8px;
            font-size: 14px; font-weight: 600; color: #888;
            cursor: pointer; transition: all 0.2s;
        }
        .tabs button.active {
            background: #fff; color: #1a73e8;
            box-shadow: 0 1px 6px rgba(0,0,0,0.1);
        }

        .form-section { display: none; }
        .form-section.active { display: block; }

        .form-group { margin-bottom: 16px; }
        .form-group label {
            font-size: 13px; font-weight: 600;
            color: #444; display: block; margin-bottom: 6px;
        }
        .form-control {
            width: 100%; height: 46px; border-radius: 10px;
            border: 1.5px solid #e0e4ef; font-size: 14px;
            padding: 0 14px; transition: border-color 0.2s;
            background: #fafbff;
        }
        textarea.form-control {
            height: auto; padding: 12px 14px; resize: vertical;
        }
        .form-control:focus {
            border-color: #1a73e8; outline: none;
            background: #fff; box-shadow: 0 0 0 3px rgba(26,115,232,0.1);
        }
        .btn-submit {
            width: 100%; height: 48px;
            background: linear-gradient(135deg, #0f4c81, #1a73e8);
            color: #fff; border: none; border-radius: 10px;
            font-size: 15px; font-weight: 600; cursor: pointer;
            transition: opacity 0.2s; margin-top: 4px;
        }
        .btn-submit:hover { opacity: 0.9; }

        .alert {
            border-radius: 10px; font-size: 13px;
            padding: 10px 14px; margin-bottom: 16px;
        }
        .alert-danger  { background: #fef2f2; color: #c62828; border: 1px solid #fecaca; }
        .alert-success { background: #f0fdf4; color: #166534; border: 1px solid #bbf7d0; }

        .bottom-link {
            text-align: center; font-size: 12px;
            color: #bbb; margin-top: 18px;
        }
        .bottom-link a { color: #1a73e8; text-decoration: none; font-weight: 600; }
    </style>
</head>
<body>
<div class="card">
    <div class="card-header">
        <i class="fa fa-book"></i>
        <h4>Perpustakaan Digital</h4>
        <p>Portal Anggota</p>
    </div>
    <div class="card-body">

        <?php $announce = $this->session->flashdata('announce'); ?>
        <?php if(!empty($announce)): ?>
            <div class="alert alert-danger"><?php echo $announce ?></div>
        <?php endif; ?>
        <?php $success = $this->session->flashdata('success'); ?>
        <?php if(!empty($success)): ?>
            <div class="alert alert-success"><?php echo $success ?></div>
        <?php endif; ?>

        <!-- Tabs -->
        <div class="tabs">
            <button id="tab-login" class="active" onclick="showTab('login')">
                <i class="fa fa-sign-in"></i> Masuk
            </button>
            <button id="tab-register" onclick="showTab('register')">
                <i class="fa fa-user-plus"></i> Daftar
            </button>
        </div>

        <!-- FORM LOGIN -->
        <div id="form-login" class="form-section active">
            <form method="post" action="<?php echo base_url()?>user/doLogin">
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" class="form-control" placeholder="email@contoh.com" required>
                </div>
                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" class="form-control" placeholder="Password" required>
                </div>
                <button type="submit" name="login" class="btn-submit">Masuk</button>
            </form>
        </div>

        <!-- FORM REGISTER -->
        <div id="form-register" class="form-section">
            <form method="post" action="<?php echo base_url()?>user/doRegister">
                <div class="form-group">
                    <label>Nama Lengkap</label>
                    <input type="text" name="nama" class="form-control" placeholder="Nama lengkap" required>
                </div>
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" class="form-control" placeholder="email@contoh.com" required>
                </div>
                <div class="form-group">
                    <label>Alamat</label>
                    <textarea name="alamat" class="form-control" placeholder="Alamat lengkap" rows="3" required></textarea>
                </div>
                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" class="form-control" placeholder="Min. 6 karakter" required>
                </div>
                <div class="form-group">
                    <label>Konfirmasi Password</label>
                    <input type="password" name="cpassword" class="form-control" placeholder="Ulangi password" required>
                </div>
                <button type="submit" name="register" class="btn-submit">Daftar & Masuk</button>
            </form>
        </div>

        <div class="bottom-link">
            <a href="<?php echo base_url()?>login">Login sebagai Petugas / Admin</a>
        </div>
    </div>
</div>

<script>
    <?php $tab = $this->session->flashdata('tab'); ?>
    <?php if($tab == 'register'): ?>
    window.onload = function(){ showTab('register'); }
    <?php endif; ?>

    function showTab(tab) {
        ['login','register'].forEach(function(t){
            document.getElementById('form-'+t).classList.remove('active');
            document.getElementById('tab-'+t).classList.remove('active');
        });
        document.getElementById('form-'+tab).classList.add('active');
        document.getElementById('tab-'+tab).classList.add('active');
    }
</script>
</body>
</html>
