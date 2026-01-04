<?php
session_start();
require_once '../config/functions.php';

if (!isset($_SESSION["login"]) || $_SESSION["role"] !== 'user') {
    header("Location: ../login.php");
    exit;
}

global $koneksi; 

if (!isset($_GET["id"])) {
    header("Location: index.php");
    exit;
}

$id_paket = $_GET["id"];
// Mengambil detail paket yang diklik
$paket_pilihan = query("SELECT * FROM paket_wifi WHERE id_paket = $id_paket")[0];

if (isset($_POST["konfirmasi"])) {
    // Logika penggabungan metode utama dan detailnya
    $metode_final = $_POST["metode"];
    if (isset($_POST["detail_metode"]) && $_POST["metode"] !== 'COD') {
        $metode_final .= " (" . $_POST["detail_metode"] . ")";
    }

    $data_pesanan = [
        "id_user" => $_SESSION["id_user"],
        "id_paket" => $id_paket,
        "alamat" => $_POST["alamat"],
        "metode" => $metode_final
    ];

    if (pesan($data_pesanan) > 0) {
        echo "<script>
                alert('Pesanan Berhasil! Teknisi SkyBeam akan segera menghubungi Anda.');
                document.location.href = 'index.php';
              </script>";
    } else {
        echo "<script>alert('Gagal membuat pesanan!');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - SkyBeam WiFi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.5.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        .method-card { cursor: pointer; border: 2px solid #f1f1f1; transition: 0.3s; }
        .method-card:hover { border-color: #0d6efd; }
        input[type="radio"]:checked + .method-card { border-color: #0d6efd; background-color: #f8fbff; }
        .detail-box { display: none; margin-top: 10px; }
        .summary-box { background: linear-gradient(135deg, #0d6efd, #0043a8); color: white; border-radius: 15px; }
    </style>
</head>
<body class="bg-light">
    <div class="container py-4">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                    
                    <div class="summary-box p-4 text-center">
                        <div class="mb-2">
                            <i class="bi bi-wifi fs-1"></i>
                        </div>
                        <h4 class="fw-bold mb-1"><?= $paket_pilihan['nama_paket']; ?></h4>
                        <div class="badge bg-white text-primary rounded-pill px-3 mb-3"><?= $paket_pilihan['kecepatan']; ?> Mbps</div>
                        <h3 class="fw-bold mb-0">Rp <?= number_format($paket_pilihan['harga'], 0, ',', '.'); ?></h3>
                    </div>

                    <div class="card-body p-4">
                        <form action="" method="post">
                            
                            <div class="mb-4">
                                <label class="form-label fw-bold"><i class="bi bi-geo-alt me-1 text-primary"></i> Alamat Pemasangan</label>
                                <textarea name="alamat" class="form-control" rows="3" placeholder="Jl. Raya No... RT/RW... Kelurahan..." required></textarea>
                            </div>

                            <label class="form-label fw-bold mb-3"><i class="bi bi-credit-card me-1 text-primary"></i> Metode Pembayaran</label>
                            
                            <div class="mb-2">
                                <input type="radio" name="metode" value="COD" id="cod" class="btn-check" onclick="showDetail('none')" required>
                                <label class="card p-3 method-card rounded-3 w-100" for="cod">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <span><i class="bi bi-cash-stack me-2"></i> Bayar di Tempat (COD)</span>
                                        <i class="bi bi-check-circle-fill text-primary"></i>
                                    </div>
                                </label>
                            </div>

                            <div class="mb-2">
                                <input type="radio" name="metode" value="Transfer Bank" id="tf" class="btn-check" onclick="showDetail('bank')">
                                <label class="card p-3 method-card rounded-3 w-100" for="tf">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <span><i class="bi bi-bank me-2"></i> Transfer Bank</span>
                                        <i class="bi bi-check-circle-fill text-primary"></i>
                                    </div>
                                    <div id="bank-detail" class="detail-box">
                                        <p class="small text-muted mb-1 mt-2">Pilih Bank Tujuan:</p>
                                        <select name="detail_metode" class="form-select">
                                            <option value="BCA - 12345678 a/n SkyBeam">BCA - 12345678 a/n SkyBeam</option>
                                            <option value="Mandiri - 87654321 a/n SkyBeam">Mandiri - 87654321 a/n SkyBeam</option>
                                        </select>
                                    </div>
                                </label>
                            </div>

                            <div class="mb-4">
                                <input type="radio" name="metode" value="E-Wallet" id="ew" class="btn-check" onclick="showDetail('wallet')">
                                <label class="card p-3 method-card rounded-3 w-100" for="ew">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <span><i class="bi bi-wallet2 me-2"></i> E-Wallet</span>
                                        <i class="bi bi-check-circle-fill text-primary"></i>
                                    </div>
                                    <div id="wallet-detail" class="detail-box">
                                        <p class="small text-muted mb-1 mt-2">Pilih E-Wallet:</p>
                                        <select name="detail_metode" class="form-select">
                                            <option value="DANA - 08123456789">DANA - 08123456789</option>
                                            <option value="OVO - 08123456789">OVO - 08123456789</option>
                                        </select>
                                    </div>
                                </label>
                            </div>

                            <button type="submit" name="konfirmasi" class="btn btn-primary w-100 py-3 rounded-pill fw-bold shadow">
                                Konfirmasi & Pesan Sekarang
                            </button>
                            <a href="index.php" class="btn btn-link w-100 mt-2 text-decoration-none text-muted small">Kembali ke Dashboard</a>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function showDetail(type) {
            document.getElementById('bank-detail').style.display = 'none';
            document.getElementById('wallet-detail').style.display = 'none';
            
            if(type === 'bank') {
                document.getElementById('bank-detail').style.display = 'block';
            } else if(type === 'wallet') {
                document.getElementById('wallet-detail').style.display = 'block';
            }
        }
    </script>
</body>
</html>
