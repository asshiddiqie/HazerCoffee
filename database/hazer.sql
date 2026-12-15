-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Waktu pembuatan: 15 Des 2026 pada 04.55
-- Versi server: 8.0.30
-- Versi PHP: 8.5.11

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Basis data: `hazer`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `kasir`
--

CREATE TABLE `kasir` (
  `id_kasir` int NOT NULL,
  `id_toko` int NOT NULL,
  `username` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_kasir` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` enum('admin','kasir') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'kasir'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `kasir`
--

INSERT INTO `kasir` (`id_kasir`, `id_toko`, `username`, `password`, `nama_kasir`, `role`) VALUES
(1, 1, 'rizki', '$2y$12$Mo4Bqs3PWsqxxhy.MDsA7ukSPRJzBgA892wntmKvvECULRyipLzK6', 'Administrator', 'admin'),
(2, 1, 'zaki', '$2y$12$XUEeMjMlOZlDq2aKJcCxGuukyxuIYKF5mKdWTYnQHcayU/QmO2Jom', 'Kasir Satu', 'kasir'),
(3, 1, 'budi', '$2y$12$mcxpLZyqrCxvVHmJ/b4yseI/8yDrYyEzCSdSLso1uymgF6YOW1Qba', 'bubudi santoso', 'kasir');

-- --------------------------------------------------------

--
-- Struktur dari tabel `penjualan`
--

CREATE TABLE `penjualan` (
  `kode_jual` varchar(15) COLLATE utf8mb4_unicode_ci NOT NULL,
  `id_kasir` int NOT NULL,
  `id_toko` int NOT NULL,
  `tgl_jual` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `total` decimal(12,2) NOT NULL DEFAULT '0.00',
  `uang_bayar` decimal(12,2) NOT NULL DEFAULT '0.00',
  `kembalian` decimal(12,2) NOT NULL DEFAULT '0.00',
  `metode_bayar` enum('tunai','qris') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'tunai',
  `ref_pembayaran` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` enum('selesai','dibatalkan') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'selesai'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `penjualan`
--

INSERT INTO `penjualan` (`kode_jual`, `id_kasir`, `id_toko`, `tgl_jual`, `total`, `uang_bayar`, `kembalian`, `metode_bayar`, `ref_pembayaran`, `status`) VALUES
('HZ2611140001', 2, 1, '2026-11-14 02:56:36', 44000.00, 50000.00, 6000.00, 'tunai', NULL, 'selesai'),
('HZ2611140002', 2, 1, '2026-11-14 07:27:50', 102000.00, 102000.00, 0.00, 'tunai', NULL, 'selesai'),
('HZ2611180001', 2, 1, '2026-11-18 01:11:34', 40000.00, 40000.00, 0.00, 'tunai', NULL, 'selesai'),
('HZ2611180002', 2, 1, '2026-11-18 01:22:54', 58000.00, 60000.00, 2000.00, 'tunai', NULL, 'selesai'),
('HZ2612140001', 2, 1, '2026-12-14 15:29:36', 22000.00, 22000.00, 0.00, 'qris', NULL, 'selesai'),
('HZ2612140002', 2, 1, '2026-12-14 15:30:29', 18000.00, 18000.00, 0.00, 'qris', 'ABC-123', 'selesai'),
('HZ2612140003', 2, 1, '2026-12-14 15:33:25', 22000.00, 22000.00, 0.00, 'tunai', NULL, 'selesai'),
('HZ2612140004', 2, 1, '2026-12-14 15:33:35', 22000.00, 30000.00, 8000.00, 'tunai', NULL, 'selesai');

-- --------------------------------------------------------

--
-- Struktur dari tabel `penjualan_detail`
--

CREATE TABLE `penjualan_detail` (
  `id_detail` int NOT NULL,
  `kode_jual` varchar(15) COLLATE utf8mb4_unicode_ci NOT NULL,
  `kode_produk` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL,
  `quantity` int NOT NULL,
  `harga_satuan` decimal(12,2) NOT NULL,
  `subtotal` decimal(12,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `penjualan_detail`
--

INSERT INTO `penjualan_detail` (`id_detail`, `kode_jual`, `kode_produk`, `quantity`, `harga_satuan`, `subtotal`) VALUES
(1, 'HZ2611140001', 'KP003', 2, 22000.00, 44000.00),
(2, 'HZ2611140002', 'KP002', 1, 18000.00, 18000.00),
(3, 'HZ2611140002', 'KP003', 2, 22000.00, 44000.00),
(4, 'HZ2611140002', 'KP004', 1, 22000.00, 22000.00),
(5, 'HZ2611140002', 'KP007', 1, 18000.00, 18000.00),
(6, 'HZ2611180001', 'KP002', 1, 18000.00, 18000.00),
(7, 'HZ2611180001', 'KP003', 1, 22000.00, 22000.00),
(8, 'HZ2611180002', 'KP002', 2, 18000.00, 36000.00),
(9, 'HZ2611180002', 'KP004', 1, 22000.00, 22000.00),
(10, 'HZ2612140001', 'KP004', 1, 22000.00, 22000.00),
(11, 'HZ2612140002', 'KP002', 1, 18000.00, 18000.00),
(12, 'HZ2612140003', 'KP004', 1, 22000.00, 22000.00),
(13, 'HZ2612140004', 'KP004', 1, 22000.00, 22000.00);

-- --------------------------------------------------------

--
-- Struktur dari tabel `produk`
--

CREATE TABLE `produk` (
  `kode_produk` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL,
  `id_toko` int NOT NULL,
  `nama_produk` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `kategori` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Lainnya',
  `satuan` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'cup',
  `harga_satuan` decimal(12,2) NOT NULL,
  `stok` int NOT NULL DEFAULT '0',
  `foto` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `produk`
--

INSERT INTO `produk` (`kode_produk`, `id_toko`, `nama_produk`, `kategori`, `satuan`, `harga_satuan`, `stok`, `foto`) VALUES
('KP001', 1, 'Espresso', 'Espresso Bar', 'cup', 16000.00, 30, 'uploads/produk/KP001.jpg'),
('KP002', 1, 'Americano', 'Espresso Bar', 'cup', 18000.00, 45, 'uploads/produk/KP002.jpg'),
('KP003', 1, 'Cafe Latte', 'Espresso Bar', 'cup', 22000.00, 45, 'uploads/produk/KP003.jpg'),
('KP004', 1, 'Cappuccino', 'Espresso Bar', 'cup', 22000.00, 45, 'uploads/produk/KP004.jpg'),
('KP005', 1, 'Kopi Susu Aren', 'Espresso Bar', 'cup', 20000.00, 50, 'uploads/produk/KP005.jpg'),
('KP006', 1, 'Matcha Latte', 'Non-Coffee', 'cup', 24000.00, 40, 'uploads/produk/KP006.jpg'),
('KP007', 1, 'Croissant', 'Pastry & Bakery', 'pcs', 18000.00, 29, 'uploads/produk/KP007.jpg'),
('KP008', 1, 'Croffle', 'Pastry & Bakery', 'cup', 25000.00, 40, 'uploads/produk/PVljehKSchEaloCDvVbQbBBR.jpg');

-- --------------------------------------------------------

--
-- Struktur dari tabel `toko`
--

CREATE TABLE `toko` (
  `id_toko` int NOT NULL,
  `nama_toko` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `alamat` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `telepon` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `toko`
--

INSERT INTO `toko` (`id_toko`, `nama_toko`, `alamat`, `telepon`) VALUES
(1, 'HazerCoffee', 'Purwokerto, Jawa Tengah', '081234567890');

--
-- Indeks untuk tabel yang dibuang
--

--
-- Indeks untuk tabel `kasir`
--
ALTER TABLE `kasir`
  ADD PRIMARY KEY (`id_kasir`),
  ADD UNIQUE KEY `uq_kasir_username` (`username`),
  ADD KEY `id_toko` (`id_toko`);

--
-- Indeks untuk tabel `penjualan`
--
ALTER TABLE `penjualan`
  ADD PRIMARY KEY (`kode_jual`),
  ADD KEY `id_kasir` (`id_kasir`),
  ADD KEY `id_toko` (`id_toko`);

--
-- Indeks untuk tabel `penjualan_detail`
--
ALTER TABLE `penjualan_detail`
  ADD PRIMARY KEY (`id_detail`),
  ADD KEY `kode_jual` (`kode_jual`),
  ADD KEY `kode_produk` (`kode_produk`);

--
-- Indeks untuk tabel `produk`
--
ALTER TABLE `produk`
  ADD PRIMARY KEY (`kode_produk`),
  ADD KEY `id_toko` (`id_toko`);

--
-- Indeks untuk tabel `toko`
--
ALTER TABLE `toko`
  ADD PRIMARY KEY (`id_toko`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `kasir`
--
ALTER TABLE `kasir`
  MODIFY `id_kasir` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `penjualan_detail`
--
ALTER TABLE `penjualan_detail`
  MODIFY `id_detail` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT untuk tabel `toko`
--
ALTER TABLE `toko`
  MODIFY `id_toko` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `kasir`
--
ALTER TABLE `kasir`
  ADD CONSTRAINT `kasir_ibfk_1` FOREIGN KEY (`id_toko`) REFERENCES `toko` (`id_toko`) ON DELETE RESTRICT ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `penjualan`
--
ALTER TABLE `penjualan`
  ADD CONSTRAINT `penjualan_ibfk_1` FOREIGN KEY (`id_kasir`) REFERENCES `kasir` (`id_kasir`) ON DELETE RESTRICT ON UPDATE CASCADE,
  ADD CONSTRAINT `penjualan_ibfk_2` FOREIGN KEY (`id_toko`) REFERENCES `toko` (`id_toko`) ON DELETE RESTRICT ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `penjualan_detail`
--
ALTER TABLE `penjualan_detail`
  ADD CONSTRAINT `penjualan_detail_ibfk_1` FOREIGN KEY (`kode_jual`) REFERENCES `penjualan` (`kode_jual`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `penjualan_detail_ibfk_2` FOREIGN KEY (`kode_produk`) REFERENCES `produk` (`kode_produk`) ON DELETE RESTRICT ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `produk`
--
ALTER TABLE `produk`
  ADD CONSTRAINT `produk_ibfk_1` FOREIGN KEY (`id_toko`) REFERENCES `toko` (`id_toko`) ON DELETE RESTRICT ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
