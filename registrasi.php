<?php
// Panggil functions.php agar bisa menggunakan fungsi registrasi()
require_once 'config/functions.php';

if (isset($_POST["register"])) {
    // Jalankan fungsi registrasi dan cek apakah berhasil
    if (registrasi($_POST) > 0) {
        echo "<script>
                alert('Berhasil Daftar! Silahkan Login.');
                document.location.href = 'login.php';
              </script>";
    } else {
        // Jika gagal, error biasanya muncul dari fungsi registrasi di functions.php
        echo "<script>alert('Gagal Daftar! Silahkan cek kembali data anda.');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar - SkyBeam WiFi</title>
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
        .register-card {
            border: none;
            border-radius: 1rem;
            box-shadow: 0 0.5rem 1rem 0 rgba(0, 0, 0, 0.1);
        }
    </style>
</head>
<body>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card register-card p-4">
                <div class="card-body">
                    <div class="text-center mb-4">
                        <i class="fas fa-user-plus fa-3x text-primary mb-3"></i>
                        <h3 class="font-weight-bold">Daftar Akun</h3>
                        <p class="text-muted">Buat akun SkyBeam WiFi baru</p>
                    </div>

                    <form action="" method="post">
                        <div class="form-group">
                            <label><i class="fas fa-id-card"></i> Nama Lengkap</label>
                            <input type="text" name="nama_lengkap" class="form-control" placeholder="Nama asli anda" required>
                        </div>
                        <div class="form-group">
                            <label><i class="fas fa-user"></i> Username</label>
                            <input type="text" name="username" class="form-control" placeholder="Buat username" required>
                        </div>
                        <div class="form-group">
                            <label><i class="fas fa-lock"></i> Password</label>
                            <input type="password" name="password" class="form-control" placeholder="Buat password" required>
                        </div>
                        
                        <input type="hidden" name="role" value="user">

                        <button type="submit" name="register" class="btn btn-success btn-block btn-lg shadow-sm">
                            Daftar Sekarang
                        </button>
                    </form>
                    
                    <div class="text-center mt-3">
                        <p class="small">Sudah punya akun? <a href="login.php" class="text-primary font-weight-bold">Login di sini</a></p>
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
