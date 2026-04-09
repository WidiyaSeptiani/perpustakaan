<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login | Perpustakaan</title>
    <link href="<?php echo base_url()?>assets/vendors/bootstrap/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?php echo base_url()?>assets/vendors/font-awesome/css/font-awesome.min.css" rel="stylesheet">
    <style>
        *{box-sizing:border-box;margin:0;padding:0;}
        body{font-family:'Segoe UI',Arial,sans-serif;min-height:100vh;background:linear-gradient(135deg,#0f4c81 0%,#1a73e8 100%);display:flex;align-items:center;justify-content:center;padding:20px;}
        .card{background:#fff;border-radius:18px;width:100%;max-width:420px;box-shadow:0 20px 60px rgba(0,0,0,0.2);overflow:hidden;}
        .card-header{background:linear-gradient(135deg,#0f4c81,#1a73e8);padding:28px 32px 22px;text-align:center;color:#fff;}
        .card-header i{font-size:36px;margin-bottom:8px;display:block;}
        .card-header h4{font-size:20px;font-weight:700;margin:0 0 2px;}
        .card-header p{font-size:13px;opacity:.8;margin:0;}
        .card-body{padding:26px 32px 30px;}
        .tabs{display:flex;background:#f0f4ff;border-radius:10px;padding:4px;margin-bottom:22px;}
        .tabs button{flex:1;border:none;background:transparent;padding:9px;border-radius:8px;font-size:14px;font-weight:600;color:#888;cursor:pointer;transition:all .2s;}
        .tabs button.active{background:#fff;color:#1a73e8;box-shadow:0 1px 6px rgba(0,0,0,.1);}
        .form-section{display:none;}
        .form-section.active{display:block;}
        .form-group{margin-bottom:14px;}
        .form-group label{font-size:13px;font-weight:600;color:#444;display:block;margin-bottom:5px;}
        .form-control{width:100%;height:44px;border-radius:8px;border:1.5px solid #e0e4ef;font-size:14px;padding:0 12px;transition:border-color .2s;background:#fafbff;}
        .form-control:focus{border-color:#1a73e8;outline:none;background:#fff;box-shadow:0 0 0 3px rgba(26,115,232,.1);}
        .btn-submit{width:100%;height:46px;background:linear-gradient(135deg,#0f4c81,#1a73e8);color:#fff;border:none;border-radius:8px;font-size:15px;font-weight:600;cursor:pointer;margin-top:4px;}
        .btn-submit:hover{opacity:.9;}
        .alert{border-radius:8px;font-size:13px;padding:10px 14px;margin-bottom:14px;}
        .alert-danger{background:#fef2f2;color:#c62828;border:1px solid #fecaca;}
        .alert-success{background:#f0fdf4;color:#166534;border:1px solid #bbf7d0;}
        .hint{font-size:11px;color:#aaa;text-align:center;margin-top:12px;}
    </style>
</head>
<body>
<div class="card">
    <div class="card-header">
        <i class="fa fa-book"></i>
        <h4>Perpustakaan Digital</h4>
        <p>Masuk atau daftar sebagai anggota</p>
    </div>
    <div class="card-body">

        <?php $announce = $this->session->flashdata('announce'); ?>
        <?php if(!empty($announce)): ?>
        <div class="alert alert-<?php echo strpos($announce,'berhasil')!==false||strpos($announce,'Berhasil')!==false ? 'success':'danger' ?>">
            <?php echo $announce ?>
        </div>
        <?php endif; ?>

        <?php $success = $this->session->flashdata('success'); ?>
        <?php if(!empty($success)): ?>
        <div class="alert alert-success"><?php echo $success ?></div>
        <?php endif; ?>

        <div class="tabs">
            <button id="tab-login" class="active" onclick="showTab('login')">
                <i class="fa fa-sign-in"></i> Masuk
            </button>
            <button id="tab-register" onclick="showTab('register')">
                <i class="fa fa-user-plus"></i> Daftar
            </button>
        </div>

        <!-- LOGIN -->
        <div id="form-login" class="form-section active">
            <form method="post" action="<?php echo base_url()?>login/dologin">
                <div class="form-group">
                    <label>Email / Username</label>
                    <input type="text" name="username" class="form-control" placeholder="Email (anggota) atau username (admin)" required>
                </div>
                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" class="form-control" placeholder="Password" required>
                </div>
                <button type="submit" name="login" value="1" class="btn-submit">Masuk</button>
            </form>
            <p class="hint">Anggota: gunakan email. Admin &amp; petugas: gunakan username.</p>
        </div>

        <!-- REGISTER (hanya anggota) -->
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
                    <textarea name="alamat" class="form-control" placeholder="Alamat lengkap" rows="3" style="height:auto;padding:10px 12px;" required></textarea>
                </div>
                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" class="form-control" placeholder="Min. 6 karakter" required>
                </div>
                <div class="form-group">
                    <label>Konfirmasi Password</label>
                    <input type="password" name="cpassword" class="form-control" placeholder="Ulangi password" required>
                </div>
                <button type="submit" name="register" class="btn-submit"><i class="fa fa-user-plus"></i> Daftar &amp; Masuk</button>
            </form>
            <p class="hint">Pendaftaran hanya untuk anggota. Admin &amp; petugas didaftarkan oleh administrator.</p>
        </div>

    </div>
</div>

<script>
<?php $tab = $this->session->flashdata('tab'); ?>
<?php if($tab == 'register'): ?>
window.onload = function(){ showTab('register'); };
<?php endif; ?>
function showTab(tab){
    ['login','register'].forEach(function(t){
        document.getElementById('form-'+t).classList.remove('active');
        document.getElementById('tab-'+t).classList.remove('active');
    });
    document.getElementById('form-'+tab).classList.add('active');
    document.getElementById('tab-'+tab).classList.add('active');
}
// Buka tab register kalau dari landing page
if(window.location.hash === '#register'){
    showTab('register');
    history.replaceState(null, '', window.location.pathname);
}
</script>
</body>
</html>
