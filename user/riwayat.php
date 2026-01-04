<?php 
session_start();
require_once '../config/functions.php';

if (!isset($_SESSION["login"]) || $_SESSION["role"] !== 'user') {
    header("Location: ../login.php");
    exit;
}

$id_user = $_SESSION["id_user"];
// Mengambil riwayat transaksi dengan join paket_wifi
$riwayat = query("SELECT transaksi.*, paket_wifi.nama_paket, paket_wifi.harga 
                  FROM transaksi 
                  JOIN paket_wifi ON transaksi.id_paket = paket_wifi.id_paket 
                  WHERE transaksi.id_user = $id_user 
                  ORDER BY tgl_pesan DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Pesanan - SkyBeam</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.5.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        .card-riwayat { transition: 0.3s; border: 1px solid #eee !important; }
        .card-riwayat:hover { box-shadow: 0 10px 20px rgba(0,0,0,0.05) !important; }
        .status-badge { font-size: 0.75rem; padding: 6px 12px; }
    </style>
</head>
<body class="bg-light">
    <nav class="navbar navbar-dark bg-primary shadow-sm mb-4">
        <div class="container">
            <a class="navbar-brand fw-bold" href="index.php">
                <i class="bi bi-chevron-left me-1"></i> Kembali
            </a>
            <span class="navbar-text text-white fw-bold">Riwayat Pesanan</span>
        </div>
    </nav>

    <div class="container pb-5">
        <?php if (empty($riwayat)) : ?>
            <div class="text-center py-5">
                <i class="bi bi-cart-x display-1 text-muted"></i>
                <p class="lead mt-3">Belum ada riwayat pemesanan.</p>
                <a href="index.php" class="btn btn-primary rounded-pill px-4">Pesan Sekarang</a>
            </div>
        <?php else : ?>
            <?php foreach ($riwayat as $r) : ?>
                <div class="card card-riwayat border-0 shadow-sm rounded-4 mb-3">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div>
                                <h5 class="fw-bold mb-0 text-dark"><?= $r['nama_paket']; ?></h5>
                                <small class="text-muted">
                                    <i class="bi bi-clock me-1"></i> 
                                    <?= date('d M Y | H:i', strtotime($r['tgl_pesan'])); ?> WIB
                                </small>
                            </div>
                            
                            <?php 
                            $status_clean = strtolower(trim($r['status'])); 
                            ?>

                            <?php if ($status_clean == 'pending') : ?>
                                <span class="badge bg-warning text-dark rounded-pill status-badge">
                                    <i class="bi bi-hourglass-split me-1"></i> Menunggu
                                </span>
                            <?php else : ?>
                                <span class="badge bg-success rounded-pill status-badge">
                                    <i class="bi bi-check-all me-1"></i> Selesai
                                </span>
                            <?php endif; ?>
                        </div>
                        
                        <div class="bg-light p-3 rounded-3 mb-3">
                            <p class="small mb-1 text-muted fw-bold text-uppercase" style="letter-spacing: 1px;">Alamat Pemasangan:</p>
                            <p class="small mb-0 text-dark"><?= $r['alamat']; ?></p>
                        </div>

                        <div class="d-flex justify-content-between align-items-center">
                            <div class="text-muted small">
                                <i class="bi bi-credit-card me-1"></i> <?= $r['metode_pembayaran']; ?>
                            </div>
                            <div class="fw-bold text-primary fs-5">
                                Rp <?= number_format($r['harga'], 0, ',', '.'); ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</body>
</html>
