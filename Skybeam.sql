-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 04 Jan 2026 pada 13.50
-- Versi server: 10.4.6-MariaDB
-- Versi PHP: 8.3.8

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `Skybeam`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `paket_wifi`
--

CREATE TABLE `paket_wifi` (
  `id_paket` int(11) NOT NULL,
  `nama_paket` varchar(50) DEFAULT NULL,
  `kecepatan` varchar(20) DEFAULT NULL,
  `harga` int(11) DEFAULT NULL,
  `deskripsi` text DEFAULT NULL,
  `stok_perangkat` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data untuk tabel `paket_wifi`
--

INSERT INTO `paket_wifi` (`id_paket`, `nama_paket`, `kecepatan`, `harga`, `deskripsi`, `stok_perangkat`) VALUES
(1, 'Basic', '20', 200000, 'Internet Praktis, Pas di Kantong.\r\nTetap terhubung dengan dunia tanpa harus bayar mahal. Paket Basic adalah pilihan cerdas untuk kebutuhan internet harian seperti chatting, browsing berita, hingga akses media sosial. Hemat biayanya, tetap lancar koneksinya.', 999),
(5, 'Paket Gamer', '100', 650000, 'Nikmati pengalaman gaming kompetitif tanpa hambatan dengan Paket Ultimate Gamer. Dirancang khusus dengan jalur routing prioritas untuk memastikan latency yang super rendah dan koneksi yang stabil bahkan di jam sibuk. Tidak ada lagi lag saat clutch, hanya kemenangan murni.', 100),
(6, 'Family Net', '50', 500000, 'Satu Koneksi untuk Seluruh Keceriaan Rumah.\r\nPaket Keluarga dirancang agar semua orang di rumah bisa bebas beraktivitas tanpa rebutan bandwidth. Ayah bisa meeting lancar, Ibu bisa streaming drakor kualitas HD, dan anak-anak bisa belajar online atau main game di saat yang bersamaan.', 20);

-- --------------------------------------------------------

--
-- Struktur dari tabel `transaksi`
--

CREATE TABLE `transaksi` (
  `id_transaksi` int(11) NOT NULL,
  `id_user` int(11) DEFAULT NULL,
  `id_paket` int(11) DEFAULT NULL,
  `alamat` text DEFAULT NULL,
  `metode_pembayaran` varchar(50) DEFAULT NULL,
  `tgl_pesan` datetime DEFAULT NULL,
  `status` enum('pending','proses','selesai') DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data untuk tabel `transaksi`
--

INSERT INTO `transaksi` (`id_transaksi`, `id_user`, `id_paket`, `alamat`, `metode_pembayaran`, `tgl_pesan`, `status`) VALUES
(5, 2, 6, 'munjul', 'E-Wallet (DANA - 08123456789)', '2025-12-22 17:41:37', 'selesai');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id_user` int(11) NOT NULL,
  `username` varchar(50) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `nama_lengkap` varchar(100) DEFAULT NULL,
  `role` enum('admin','user') DEFAULT 'user'
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id_user`, `username`, `password`, `nama_lengkap`, `role`) VALUES
(2, 'roni', '$2y$10$ht4vEjvzXsi.tqjA/SxDt.7lJjD8PaBzJqQvdcrKmXvbzeUwn3bXK', 'Roni Muhamad Rohman ', 'user'),
(5, 'admin', '$2y$10$4eGMd4BZ9rVyWFftRBCu7eqB5Q3D7tHQ8kQUNBxl6iph8m/kFagVO', 'admin Sky', 'admin');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `paket_wifi`
--
ALTER TABLE `paket_wifi`
  ADD PRIMARY KEY (`id_paket`);

--
-- Indeks untuk tabel `transaksi`
--
ALTER TABLE `transaksi`
  ADD PRIMARY KEY (`id_transaksi`),
  ADD KEY `id_user` (`id_user`),
  ADD KEY `id_paket` (`id_paket`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id_user`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `paket_wifi`
--
ALTER TABLE `paket_wifi`
  MODIFY `id_paket` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT untuk tabel `transaksi`
--
ALTER TABLE `transaksi`
  MODIFY `id_transaksi` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `transaksi`
--
ALTER TABLE `transaksi`
  ADD CONSTRAINT `transaksi_ibfk_1` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`),
  ADD CONSTRAINT `transaksi_ibfk_2` FOREIGN KEY (`id_paket`) REFERENCES `paket_wifi` (`id_paket`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
