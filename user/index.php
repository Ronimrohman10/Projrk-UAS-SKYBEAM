<?php
session_start();
require_once '../config/functions.php';

// Proteksi halaman: Jika tidak ada session login atau bukan role user, tendang ke login
if (!isset($_SESSION["login"]) || $_SESSION["role"] !== 'user') {
    header("Location: ../login.php");
    exit;
}

// Ambil semua data paket wifi dari database
$paket = query("SELECT * FROM paket_wifi");
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <title>SkyBeam WiFi - Dashboard User</title>
        <link rel="icon" type="image/x-icon" href="assets/favicon.ico" />
        <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.5.0/font/bootstrap-icons.css" rel="stylesheet" type="text/css" />
        <link href="https://fonts.googleapis.com/css?family=Lato:300,400,700,300italic,400italic,700italic" rel="stylesheet" type="text/css" />
        <link href="css/styles.css" rel="stylesheet" />
        <style>
            .features-icons-item {
                max-width: 350px;
                margin-left: auto;
                margin-right: auto;
                transition: transform 0.3s ease;
            }
            .features-icons-item:hover {
                transform: translateY(-5px);
            }
            .badge-speed {
                display: inline-block;
                width: auto;
                min-width: 80px;
            }
            .nav-link-custom {
                color: #0d6efd;
                font-weight: 600;
                text-decoration: none;
                transition: 0.3s;
            }
            .nav-link-custom:hover {
                color: #0043a8;
            }
            @media (max-width: 576px) {
                .masthead { padding-top: 5rem !important; padding-bottom: 5rem !important; }
                .masthead h1 { font-size: 2rem !important; }
            }
        </style>
    </head>
    <body>
        <nav class="navbar navbar-light bg-white static-top shadow-sm py-2">
            <div class="container d-flex justify-content-between align-items-center">
                <a class="navbar-brand fw-bold" href="index.php">
                    <i class="bi-wifi text-primary"></i> SkyBeam
                </a>
                
                <div class="d-flex align-items-center">
                    <a href="riwayat.php" class="nav-link-custom me-3 small">
                        <i class="bi bi-clock-history me-1"></i> Riwayat
                    </a>
                    
                    <span class="small me-2 text-muted d-none d-sm-inline">
                        Halo, <strong><?= explode(' ', $_SESSION['nama'])[0]; ?></strong>
                    </span>
                    
                    <a class="btn btn-danger btn-sm px-3 rounded-pill" href="../logout.php">Logout</a>
                </div>
            </div>
        </nav>
        
        <header class="masthead text-center text-white" style="background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), url('https://images.unsplash.com/photo-1544197150-b99a580bb7a8?auto=format&fit=crop&w=1350&q=80'); background-size: cover; padding: 8rem 0;">
            <div class="container position-relative">
                <div class="row justify-content-center">
                    <div class="col-xl-8">
                        <h1 class="mb-3 fw-bold">Internet Cepat & Stabil</h1>
                        <p class="lead mb-0 px-2 opacity-75">Solusi WiFi terbaik untuk kebutuhan digital kamu di rumah.</p>
                    </div>
                </div>
            </div>
        </header>

        <section class="features-icons bg-light text-center py-5">
            <div class="container">
                <h2 class="mb-5 text-dark fw-bold border-bottom d-inline-block pb-2">Pilih Paket Kamu</h2>
                <div class="row justify-content-center mt-4">
                    
                    <?php foreach($paket as $p) : ?>
                    <div class="col-lg-4 col-md-6 mb-5">
                        <div class="features-icons-item bg-white shadow-sm rounded-4 p-4 h-100 d-flex flex-column border-0">
                            <div class="text-primary mb-3">
                                <i class="bi-speedometer2 fs-1"></i>
                            </div>
                            <h3 class="fw-bold h4 mb-2"><?= $p['nama_paket']; ?></h3>
                            <div class="mb-3">
                                <span class="badge bg-primary badge-speed rounded-pill px-4 py-2 fs-6">
                                    <?= $p['kecepatan']; ?> Mbps
                                </span>
                            </div>
                            <p class="text-muted small mb-4"><?= $p['deskripsi']; ?></p>
                            <div class="mt-auto">
                                <hr class="opacity-10">
                                <h5 class="fw-bold mb-3 text-dark">
                                    Rp <?= number_format($p['harga'], 0, ',', '.'); ?>
                                </h5>
                                <a href="pesan.php?id=<?= $p['id_paket']; ?>" class="btn btn-primary w-100 rounded-pill py-2 fw-bold shadow-sm">
                                    <i class="bi-cart-plus me-1"></i> Pesan Sekarang
                                </a>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>

                </div>
            </div>
        </section>

        <footer class="footer bg-white border-top py-4">
            <div class="container text-center text-muted">
                <p class="small mb-0">&copy; SkyBeam WiFi 2025. All Rights Reserved.</p>
            </div>
        </footer>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
    </body>
</html>
