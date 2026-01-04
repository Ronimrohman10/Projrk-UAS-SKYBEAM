<?php 
session_start();
require_once'../config/functions.php';

// 1. Proteksi Admin
if (!isset($_SESSION["login"]) || $_SESSION["role"] != "admin") {
    header("Location: ../login.php");
    exit;
}

// 2. Logika Selesaikan Pesanan
if (isset($_GET["konfirmasi_id"])) {
    $id = $_GET["konfirmasi_id"];
    if (konfirmasiPesanan($id) > 0) {
        echo "<script>
                alert('Pesanan berhasil diselesaikan!');
                document.location.href = 'transaksi.php'; 
              </script>";
    }
}

// 3. Logika Hapus Pesanan
if (isset($_GET["hapus_id"])) {
    $id = $_GET["hapus_id"];
    if (hapusTransaksi($id) > 0) {
        echo "<script>
                alert('Pesanan berhasil dihapus!');
                document.location.href = 'transaksi.php'; 
              </script>";
    }
}

$daftar_pesanan = getDaftarTransaksi();
include '../includes/header.php'; 
?>

<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Manajemen Pesanan WiFi</h1>
        <button onclick="window.print()" class="btn btn-sm btn-secondary shadow-sm">
            <i class="fas fa-print fa-sm text-white-50"></i> Cetak Laporan
        </button>
    </div>

    <div class="card shadow mb-4 border-left-primary">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Daftar Transaksi Masuk</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover" width="100%" cellspacing="0">
                    <thead class="bg-primary text-white text-center">
                        <tr>
                            <th>No</th>
                            <th>Waktu Pesan</th> 
                            <th>Pelanggan</th>
                            <th>Paket</th>
                            <th>Lokasi & Metode</th> 
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(empty($daftar_pesanan)) : ?>
                            <tr><td colspan="7" class="text-center">Belum ada pesanan.</td></tr>
                        <?php endif; ?>

                        <?php $i = 1; foreach($daftar_pesanan as $p) : ?>
                        <tr>
                            <td class="text-center align-middle"><?= $i++; ?></td>
                            <td class="align-middle text-center">
                                <div class="small fw-bold text-dark"><?= date('d/m/Y', strtotime($p['tgl_pesan'])); ?></div>
                                <div class="badge badge-light border text-primary"><?= date('H:i', strtotime($p['tgl_pesan'])); ?> WIB</div>
                            </td>
                            <td class="align-middle fw-bold text-gray-800"><?= $p['nama_lengkap']; ?></td> 
                            <td class="text-center align-middle">
                                <span class="badge badge-info px-3 py-2"><?= $p['nama_paket']; ?></span>
                            </td> 
                            <td class="align-middle">
                                <div class="small mb-1"><i class="fas fa-map-marker-alt text-danger"></i> <?= $p['alamat']; ?></div>
                                <div class="small text-muted"><i class="fas fa-credit-card text-success"></i> <?= $p['metode_pembayaran']; ?></div>
                            </td>
                            <td class="text-center align-middle">
                                <?php 
                                $status_db = strtolower(trim($p['status'])); 
                                if($status_db == 'pending') : ?>
                                    <span class="badge badge-warning text-dark shadow-sm">Menunggu</span>
                                <?php else : ?>
                                    <span class="badge badge-success shadow-sm">Selesai</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-center align-middle">
                                <div class="btn-group" role="group">
                                    <?php if($status_db == 'pending') : ?>
                                        <a href="transaksi.php?konfirmasi_id=<?= $p['id_transaksi']; ?>" 
                                           class="btn btn-success btn-sm" 
                                           title="Selesaikan"
                                           onclick="return confirm('Apakah teknisi sudah selesai memasang di lokasi ini?')">
                                            <i class="fas fa-check"></i>
                                        </a>
                                    <?php else : ?>
                                        <button class="btn btn-light btn-sm border" disabled title="Sudah Selesai">
                                            <i class="fas fa-check-double text-success"></i>
                                        </button>
                                    <?php endif; ?>

                                    <a href="transaksi.php?hapus_id=<?= $p['id_transaksi']; ?>" 
                                       class="btn btn-danger btn-sm" 
                                       title="Hapus Pesanan"
                                       onclick="return confirm('Yakin ingin menghapus data ini?')">
                                        <i class="fas fa-trash"></i>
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
