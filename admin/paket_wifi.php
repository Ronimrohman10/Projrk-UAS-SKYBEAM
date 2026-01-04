<?php 
session_start();

if($_SESSION['role'] != "admin"){
    header("location:../login.php");
    exit;
}

if (!isset($_SESSION["login"]) || $_SESSION["role"] != "admin") {
    header("Location: ../login.php");
    exit;
}

require_once '../config/functions.php';
// Ambil data terbaru dari database
$paket = query("SELECT * FROM paket_wifi");
include '../includes/header.php'; 
?>

<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Manajemen Paket WiFi SkyBeam</h1>
    
    <a href="tambah_paket.php" class="btn btn-primary btn-icon-split mb-3">
        <span class="icon text-white-50"><i class="fas fa-plus"></i></span>
        <span class="text">Tambah Paket Baru</span>
    </a>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Daftar Paket aktif</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" width="100%" cellspacing="0">
                    <thead class="bg-primary text-white">
                        <tr>
                            <th>No</th>
                            <th>Nama Paket</th>
                            <th>Speed</th>
                            <th>Deskripsi</th> <th>Harga</th>
                            <th>Stok</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $i = 1; foreach($paket as $p) : ?>
                        <tr>
                            <td><?= $i++; ?></td>
                            <td><strong><?= $p['nama_paket']; ?></strong></td>
                            <td><?= $p['kecepatan']; ?> Mbps</td>
                            <td><?= $p['deskripsi']; ?></td> 
                            <td>Rp <?= number_format($p['harga'], 0, ',', '.'); ?></td>
                            <td><?= $p['stok_perangkat']; ?> Unit</td>
                            <td>
                                <div class="btn-group" role="group">
                                    <a href="edit_paket.php?id=<?= $p['id_paket']; ?>" class="btn btn-warning btn-sm">
                                        <i class="fas fa-edit"></i> Edit
                                    </a>
                                    <a href="hapus_paket.php?id=<?= $p['id_paket']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus paket ini?')">
                                        <i class="fas fa-trash"></i> Hapus
                                    </a>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
