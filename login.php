<?php
session_start();
ob_start(); 
require_once 'config/functions.php'; 

// Cek jika sudah login, langsung lempar ke halaman sesuai role
if (isset($_SESSION['login'])) {
    if ($_SESSION['role'] == 'admin') {
        header("Location: admin/index.php");
    } else {
        header("Location: user/index.php");
    }
    exit;
}

if(isset($_POST['login'])){
    $role = login($_POST); 
    
    if($role === 'admin'){
        header("Location: admin/index.php");
        exit;
    } elseif($role === 'user') {
        header("Location: user/index.php");
        exit;
    } else {
        $error = true; 
    }
}
?> <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - SkyBeam WiFi</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #4e73df 0%, #224abe 100%);
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .login-card {
            border: none;
            border-radius: 1rem;
            box-shadow: 0 0.5rem 1rem 0 rgba(0, 0, 0, 0.1);
        }
        .btn-primary {
            background-color: #4e73df;
            border: none;
        }
        .btn-primary:hover {
            background-color: #224abe;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card login-card p-4">
                <div class="card-body">
                    <div class="text-center mb-4">
                        <i class="fas fa-wifi fa-3x text-primary mb-3"></i>
                        <h3 class="font-weight-bold">SkyBeam WiFi</h3>
                        <p class="text-muted">Silahkan masuk ke akun anda</p>
                    </div>

                    <?php if(isset($error)) : ?>
                        <div class="alert alert-danger text-center" role="alert">
                            <small>Username atau Password Salah!</small>
                        </div>
                    <?php endif; ?>

                    <form action="" method="post">
                        <div class="form-group">
                            <label><i class="fas fa-user"></i> Username</label>
                            <input type="text" name="username" class="form-control" placeholder="Masukkan username" required>
                        </div>
                        <div class="form-group">
                            <label><i class="fas fa-lock"></i> Password</label>
                            <input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
                        </div>
                        <button type="submit" name="login" class="btn btn-primary btn-block btn-lg shadow-sm">
                            Login Sekarang
                        </button>
                    </form>
                    
                    <div class="text-center mt-3">
                        <p class="small">Belum punya akun? <a href="registrasi.php" class="text-primary font-weight-bold">Daftar di sini</a></p>
                    </div>

                    <hr>
                    <div class="text-center">
                        <small class="text-muted">SkyBeam &copy; 2024</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>
