<?php 
session_start();
require_once '../config/functions.php';

if (!isset($_SESSION["login"]) || $_SESSION["role"] != "admin") {
    header("Location: ../login.php");
    exit;
}

// Ambil ID dari URL
$id = $_GET["id"];

// Ambil data paket berdasarkan ID
$p = query("SELECT * FROM paket_wifi WHERE id_paket = $id")[0];

if(isset($_POST["submit"])) {
    if(editPaket($_POST) > 0) {
        echo "<script>
                alert('Data berhasil diubah!');
                document.location.href = 'paket_wifi.php';
              </script>";
    } else {
        echo "<script>alert('Tidak ada data yang diubah atau gagal!');</script>";
    }
}

include '../includes/header.php'; 
?>

<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Edit Paket WiFi</h1>

    <div class="card shadow mb-4 col-lg-8">
        <div class="card-body">
            <form action="" method="post">
                <input type="hidden" name="id_paket" value="<?= $p['id_paket']; ?>">

                <div class="form-group">
                    <label>Nama Paket</label>
                    <input type="text" name="nama_paket" class="form-control" value="<?= $p['nama_paket']; ?>" required>
                </div>
                <div class="form-group">
                    <label>Kecepatan (Mbps)</label>
                    <input type="text" name="kecepatan" class="form-control" value="<?= $p['kecepatan']; ?>" required>
                </div>
                
                <div class="form-group">
                    <label>Deskripsi Paket</label>
                    <textarea name="deskripsi" class="form-control" rows="3" required><?= $p['deskripsi']; ?></textarea>
                </div>
              
                <div class="form-group">
                    <label>Harga (Rp)</label>
                    <input type="number" name="harga" class="form-control" value="<?= $p['harga']; ?>" required>
                </div>
                <div class="form-group">
                    <label>Stok Perangkat</label>
                    <input type="number" name="stok_perangkat" class="form-control" value="<?= $p['stok_perangkat']; ?>" required>
                </div>
                <button type="submit" name="submit" class="btn btn-warning">Simpan Perubahan</button>
                <a href="paket_wifi.php" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
