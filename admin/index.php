<?php 
// 1. Jalankan session untuk keamanan
session_start();

// 2. Cek apakah yang login benar-benar admin
if($_SESSION['role'] != "admin"){
    header("location:../login.php");
    exit;
}

// 3. Panggil koneksi dan fungsi untuk ambil data
require '../config/functions.php';

// Ambil data paket untuk dihitung jumlahnya
$paket = query("SELECT * FROM paket_wifi");
$jumlah_paket = count($paket);

// Ambil data transaksi (pesanan masuk)
$transaksi = query("SELECT * FROM transaksi");
$jumlah_pesanan = count($transaksi);

// 4. Panggil Header Bootstrap yang sudah dipotong tadi
include '../includes/header.php'; 
?>

<div class="container-fluid">

    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Dashboard Admin SkyBeam</h1>
    </div>

    <div class="row">

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Total Paket WiFi</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $jumlah_paket; ?> Paket</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-box fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                Pesanan Masuk</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $jumlah_pesanan; ?> Antrian</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-shopping-cart fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Status Sistem SkyBeam</h6>
        </div>
        <div class="card-body">
            <p>Selamat datang <strong><?= $_SESSION['nama']; ?></strong>. Anda masuk sebagai Administrator. Gunakan menu di samping untuk mengelola data pemasangan WiFi (CRUD Paket & Transaksi).</p>
        </div>
    </div>

</div>
<?php 
// 5. Panggil Footer Bootstrap
include '../includes/footer.php'; 
?>
