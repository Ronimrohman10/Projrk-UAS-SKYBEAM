<?php 
session_start();
// Proteksi: Hanya admin yang boleh tambah data
if($_SESSION['role'] != "admin"){
    header("location:../login.php");
    exit;
}

    if (!isset($_SESSION["login"]) || $_SESSION["role"] != "admin") {
    header("Location: ../login.php");
    exit;
}

require_once '../config/functions.php';

// Cek apakah tombol submit sudah ditekan
if(isset($_POST["submit"])) {
    // Jalankan fungsi tambahPaket dan cek hasilnya
    if(tambahPaket($_POST) > 0) {
        echo "<script>
                alert('Data Paket Berhasil Ditambah!');
                document.location.href = 'paket_wifi.php';
              </script>";
    } else {
        echo "<script>alert('Gagal menambah data! Periksa koneksi database.');</script>";
    }
}

include '../includes/header.php'; 
?>

<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Tambah Paket WiFi Baru</h1>

    <div class="card shadow mb-4 col-lg-8">
        <div class="card-body">
            <form action="" method="post">
                <div class="form-group">
                    <label>Nama Paket</label>
                    <input type="text" name="nama_paket" class="form-control" placeholder="Contoh: Sky-Home Ultra" required>
                </div>
                
                <div class="form-group">
                    <label>Kecepatan (Mbps)</label>
                    <input type="text" name="kecepatan" class="form-control" placeholder="Contoh: 50" required>
                </div>

                <div class="form-group">
                    <label>Deskripsi Paket</label>
                    <textarea name="deskripsi" class="form-control" rows="4" placeholder="Jelaskan keunggulan paket ini (misal: Gratis pasang, cocok untuk 10 user...)" required></textarea>
                </div>

                <div class="form-group">
                    <label>Harga (Rp)</label>
                    <input type="number" name="harga" class="form-control" placeholder="Contoh: 350000" required>
                </div>

                <div class="form-group">
                    <label>Stok Perangkat (Unit)</label>
                    <input type="number" name="stok_perangkat" class="form-control" placeholder="Contoh: 20" required>
                </div>

                <hr>
                <button type="submit" name="submit" class="btn btn-primary btn-block">
                    <i class="fas fa-save"></i> Simpan Paket Ke Database
                </button>
                <a href="paket_wifi.php" class="btn btn-secondary btn-block">Batal</a>
            </form>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
