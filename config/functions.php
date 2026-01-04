<?php

date_default_timezone_set('Asia/Jakarta');


// Panggil koneksi database
include 'koneksi.php';

/**
 * 1. FUNGSI READ (Ambil Data)
 */
function query($query) {
    global $koneksi;
    $result = mysqli_query($koneksi, $query);
    $rows = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $rows[] = $row;
    }
    return $rows;
}

/**
 * 2. FUNGSI CREATE (Tambah Paket)
 */
function tambahPaket($data) {
    global $koneksi;

    $nama  = htmlspecialchars($data["nama_paket"]);
    $speed = htmlspecialchars($data["kecepatan"]);
    $desk  = htmlspecialchars($data["deskripsi"]);
    $harga = htmlspecialchars($data["harga"]);
    $stok  = htmlspecialchars($data["stok_perangkat"]);

    $query = "INSERT INTO paket_wifi (nama_paket, kecepatan, deskripsi, harga, stok_perangkat) 
              VALUES ('$nama', '$speed', '$desk', '$harga', '$stok')";
    
    mysqli_query($koneksi, $query);
    return mysqli_affected_rows($koneksi);
}

/**
 * 3. FUNGSI UPDATE (Edit Paket)
 */
function editPaket($data) {
    global $koneksi;

    $id    = $data["id_paket"];
    $nama  = htmlspecialchars($data["nama_paket"]);
    $speed = htmlspecialchars($data["kecepatan"]);
    $desk  = htmlspecialchars($data["deskripsi"] ?? ''); 
    $harga = htmlspecialchars($data["harga"]);
    $stok  = htmlspecialchars($data["stok_perangkat"]);

    $query = "UPDATE paket_wifi SET 
                nama_paket = '$nama', 
                kecepatan = '$speed', 
                deskripsi = '$desk', 
                harga = '$harga', 
                stok_perangkat = '$stok' 
              WHERE id_paket = $id";
    
    mysqli_query($koneksi, $query);

    return mysqli_affected_rows($koneksi);
}

/**
 * 4. FUNGSI DELETE (Hapus Paket)
 */
function hapusPaket($id) {
    global $koneksi;
    
    mysqli_query($koneksi, "DELETE FROM paket_wifi WHERE id_paket = $id");
    
    return mysqli_affected_rows($koneksi);
}

/**
  * 5. Daftar transaksi
  */

function getDaftarTransaksi() {
    global $koneksi;
    // Tambahkan alamat dan metode_pembayaran di dalam SELECT-nya
    $query = "SELECT transaksi.*, users.nama_lengkap, paket_wifi.nama_paket 
              FROM transaksi 
              JOIN users ON transaksi.id_user = users.id_user 
              JOIN paket_wifi ON transaksi.id_paket = paket_wifi.id_paket 
              ORDER BY tgl_pesan DESC";
              
    return query($query);
}




/**
 * 6. FUNGSI REGISTRASI 
 */
function registrasi($data) {
    global $koneksi;

    $username = strtolower(stripslashes($data["username"]));
    $nama_lengkap = htmlspecialchars($data["nama_lengkap"]);
    $password = mysqli_real_escape_string($koneksi, $data["password"]);
    $role = $data["role"]; // 'admin' atau 'user'

    // Cek username sudah ada atau belum
    $result = mysqli_query($koneksi, "SELECT username FROM users WHERE username = '$username'");
    if (mysqli_fetch_assoc($result)) {
        echo "<script>alert('Username sudah terdaftar!');</script>";
        return false;
    }

    
    $password_aman = password_hash($password, PASSWORD_DEFAULT);

    $query = "INSERT INTO users (username, password, nama_lengkap, role) 
              VALUES ('$username', '$password_aman', '$nama_lengkap', '$role')";
    
    mysqli_query($koneksi, $query);
    return mysqli_affected_rows($koneksi);
}

/**
 * 7. FUNGSI LOGIN
 */
function login($data) {
    global $koneksi;
    $username = $data["username"];
    $password = $data["password"];

    $result = mysqli_query($koneksi, "SELECT * FROM users WHERE username = '$username'");

    if (mysqli_num_rows($result) === 1) {
        $row = mysqli_fetch_assoc($result);
        
        // Gunakan password_verify karena kita pakai password_hash di registrasi
        if (password_verify($password, $row["password"])) {
            
            // Set Session
            $_SESSION["login"] = true;
            $_SESSION["id_user"] = $row["id_user"];
            $_SESSION["username"] = $row["username"];
            $_SESSION["role"] = $row["role"]; // <-- Ini harus ada
            $_SESSION["nama"] = $row["nama_lengkap"];

            return $row["role"]; // <-- Ini yang ditangkap oleh $role di login.php
        }
    }
    return false;
}

/**
 * 7. Fungsi pemesanan USER
 */
 
function pesan($data) {
    global $koneksi;

    $id_user = $data["id_user"];
    $id_paket = $data["id_paket"];
    $alamat = mysqli_real_escape_string($koneksi, $data["alamat"]);
    $metode = $data["metode"];
    
    // Gunakan format H:i:s agar jam:menit:detik ikut tersimpan
    $tgl_pesan = date("Y-m-d H:i:s"); 
    $status = "Pending";

    $query = "INSERT INTO transaksi (id_user, id_paket, alamat, metode_pembayaran, tgl_pesan, status) 
              VALUES ('$id_user', '$id_paket', '$alamat', '$metode', '$tgl_pesan', '$status')";
    
    mysqli_query($koneksi, $query);
    return mysqli_affected_rows($koneksi);
}


/**
 * 8. Fungsi konfirmasi pemesanan 
 */
 
function konfirmasiPesanan($id) {
    global $koneksi;
    mysqli_query($koneksi, "UPDATE transaksi SET status = 'Selesai' WHERE id_transaksi = $id");
    return mysqli_affected_rows($koneksi);
}


/**
 * 9. Fungsi notifikasi 
 */

function hitungPesananPending() {
    global $koneksi;
    $result = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM transaksi WHERE status = 'Pending'");
    $data = mysqli_fetch_assoc($result);
    return $data['total'];
}

/**
 * 10. Fungsi Hapus Transaksi (Admin)
 */
function hapusTransaksi($id) {
    global $koneksi;
    mysqli_query($koneksi, "DELETE FROM transaksi WHERE id_transaksi = $id");
    return mysqli_affected_rows($koneksi);
}

?>
