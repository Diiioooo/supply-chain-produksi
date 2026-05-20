-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 17, 2025 at 03:24 PM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `jamuuu`
--

-- --------------------------------------------------------

--
-- Table structure for table `bahan_baku_jamu`
--

CREATE TABLE `bahan_baku_jamu` (
  `id_b_k` int(11) NOT NULL,
  `nama_bahan_baku` varchar(255) NOT NULL,
  `satuan` varchar(50) DEFAULT NULL,
  `sisa_bahan_baku` int(11) NOT NULL,
  `id_d_b_k` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bahan_baku_jamu`
--

INSERT INTO `bahan_baku_jamu` (`id_b_k`, `nama_bahan_baku`, `satuan`, `sisa_bahan_baku`, `id_d_b_k`) VALUES
(1, 'jahe', NULL, 2, 1);

-- --------------------------------------------------------

--
-- Table structure for table `catatan_hasil_produksi`
--

CREATE TABLE `catatan_hasil_produksi` (
  `id_catatan` int(11) NOT NULL,
  `id_produksi` int(11) NOT NULL,
  `tanggal_aktual` date NOT NULL,
  `jumlah_hasil` int(11) NOT NULL,
  `kualitas` varchar(100) NOT NULL,
  `tanggal_kadaluarsa` date DEFAULT NULL,
  `catatan` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `deskripsi_jamu`
--

CREATE TABLE `deskripsi_jamu` (
  `id_d_jamu` int(11) NOT NULL,
  `nama_jamu` varchar(255) NOT NULL,
  `keterangan_jamu` text NOT NULL,
  `satuan_produksi` varchar(50) DEFAULT NULL,
  `harga_jamu` decimal(10,2) NOT NULL,
  `id_pengguna` int(11) NOT NULL,
  `stok_jamu` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `deskripsi_jamu`
--

INSERT INTO `deskripsi_jamu` (`id_d_jamu`, `nama_jamu`, `keterangan_jamu`, `satuan_produksi`, `harga_jamu`, `id_pengguna`, `stok_jamu`) VALUES
(1, 'jamu kesehatan', 'jamu ini jamu kesehatan', NULL, 50000.00, 15, 96);

-- --------------------------------------------------------

--
-- Table structure for table `detail_bahan_baku_jamu`
--

CREATE TABLE `detail_bahan_baku_jamu` (
  `id_d_b_k` int(11) NOT NULL,
  `tgl_kadaluarsa` date NOT NULL,
  `harga_bahan_baku` decimal(10,2) NOT NULL,
  `id_sp` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `detail_bahan_baku_jamu`
--

INSERT INTO `detail_bahan_baku_jamu` (`id_d_b_k`, `tgl_kadaluarsa`, `harga_bahan_baku`, `id_sp`) VALUES
(1, '2025-06-23', 10000.00, 1);

-- --------------------------------------------------------

--
-- Table structure for table `detail_transaksi`
--

CREATE TABLE `detail_transaksi` (
  `id_d_t` int(11) NOT NULL,
  `id_pl` int(11) NOT NULL,
  `id_sp` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `detail_transaksi`
--

INSERT INTO `detail_transaksi` (`id_d_t`, `id_pl`, `id_sp`) VALUES
(1, 1, 1);

-- --------------------------------------------------------

--
-- Table structure for table `ekspedisi`
--

CREATE TABLE `ekspedisi` (
  `id_ekspedisi` int(11) NOT NULL,
  `tujuan` varchar(255) NOT NULL,
  `alamat` text NOT NULL,
  `status` enum('selesai','perjalanan','diproses','dibatalkan') NOT NULL,
  `id_pengguna` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `ekspedisi`
--

INSERT INTO `ekspedisi` (`id_ekspedisi`, `tujuan`, `alamat`, `status`, `id_pengguna`) VALUES
(1, 'toko jamu hebat', 'kamal gang 2', 'perjalanan', 7);

-- --------------------------------------------------------

--
-- Table structure for table `jadwal_produksi`
--

CREATE TABLE `jadwal_produksi` (
  `id_produksi` int(11) NOT NULL,
  `tanggal_produksi` date NOT NULL,
  `jumlah_produksi` int(11) NOT NULL,
  `tanggal_selesai` date NOT NULL,
  `id_d_jamu` int(11) NOT NULL,
  `status_produksi` varchar(50) NOT NULL DEFAULT 'Dijadwalkan'
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `jadwal_produksi`
--

INSERT INTO `jadwal_produksi` (`id_produksi`, `tanggal_produksi`, `jumlah_produksi`, `tanggal_selesai`, `id_d_jamu`, `status_produksi`) VALUES
(1, '2025-06-16', 100, '2025-06-22', 1, 'Dijadwalkan');

-- --------------------------------------------------------

--
-- Table structure for table `permintaan_jamu`
--

CREATE TABLE `permintaan_jamu` (
  `id_permintaan` int(11) NOT NULL,
  `id_pengguna` int(11) NOT NULL,
  `nama_jamu` varchar(255) NOT NULL,
  `jumlah` int(11) NOT NULL,
  `keterangan` text DEFAULT NULL,
  `status` enum('ditunggu','dikirim','diterima') DEFAULT 'ditunggu',
  `tanggal_permintaan` date DEFAULT curdate(),
  `harga_satuan` int(11) NOT NULL DEFAULT 0,
  `total_harga` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `permintaan_jamu`
--

INSERT INTO `permintaan_jamu` (`id_permintaan`, `id_pengguna`, `nama_jamu`, `jumlah`, `keterangan`, `status`, `tanggal_permintaan`, `harga_satuan`, `total_harga`) VALUES
(1, 15, 'jamu kesehatan', 4, '', 'diterima', '2025-06-17', 50000, 200000);

-- --------------------------------------------------------

--
-- Table structure for table `resep_bahan`
--

CREATE TABLE `resep_bahan` (
  `id_resep_bahan` int(11) NOT NULL,
  `id_d_jamu` int(11) NOT NULL,
  `id_b_k` int(11) NOT NULL,
  `jumlah_dibutuhkan` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `transaksi_penjualan`
--

CREATE TABLE `transaksi_penjualan` (
  `id_pl` int(11) NOT NULL,
  `id_d_jamu` int(11) DEFAULT NULL,
  `nama_jamu` varchar(255) NOT NULL,
  `tgl_penjualan` date NOT NULL,
  `alamat` text NOT NULL,
  `jumlah_penjualan` int(11) NOT NULL,
  `tgl_kadaluarsa` date NOT NULL,
  `id_a` int(11) NOT NULL,
  `id_pengguna` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `transaksi_penjualan`
--

INSERT INTO `transaksi_penjualan` (`id_pl`, `id_d_jamu`, `nama_jamu`, `tgl_penjualan`, `alamat`, `jumlah_penjualan`, `tgl_kadaluarsa`, `id_a`, `id_pengguna`) VALUES
(1, 1, 'jamu manjur', '2025-06-17', 'kamal gang 2', 5, '2025-06-30', 1, 15);

-- --------------------------------------------------------

--
-- Table structure for table `transaksi_supplier`
--

CREATE TABLE `transaksi_supplier` (
  `id_sp` int(11) NOT NULL,
  `nama_bahan_baku` varchar(255) NOT NULL,
  `tgl_penbelian` date NOT NULL,
  `alamat` text NOT NULL,
  `jumlah_pembelian` int(11) NOT NULL,
  `id_pengguna` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `transaksi_supplier`
--

INSERT INTO `transaksi_supplier` (`id_sp`, `nama_bahan_baku`, `tgl_penbelian`, `alamat`, `jumlah_pembelian`, `id_pengguna`) VALUES
(1, 'jamu', '2025-06-16', 'tempuran', 10, 12);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id_pengguna` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `level` enum('Admin','Produksi','Distributor','Pemasok','Retailer') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id_pengguna`, `username`, `password`, `level`) VALUES
(1, 'angga', '$2y$10$ELqIoLqVpPWffkAFZn0IUeaEQjwPXK.gTD1/0jzIL21RCNzoJ5sDm', 'Admin'),
(3, 'produksi', '$2y$10$oIxsEtaJHHrX1grrmrZcKOnmq.lCXsIz9QvEKvYht8zJxbV3quQki', 'Produksi'),
(4, 'pemasok', '$2y$10$/4pNFuMy6z/AfezK83R45.uRhSzxzzEyJEkA5Wub0XHe8m4gJNz9e', 'Pemasok'),
(5, 'admin', '$2y$10$w6W0y/MLcA5mhNyo9HyK4OWTBUSvaTKf13inEX918tTYUhJZyY/Qq', 'Admin'),
(6, 'user1', '$2y$10$np91NbhncLMlM4Ew2QySHuhPr3sIda.NoMgaHdP4k72P4JEaLnq6q', 'Produksi'),
(7, 'admin2', '$2y$10$vqV.ctp3R6Kq820aUrJ9euiQUVAHRn9HEcKSbr/W3mIbZObe4d3iK', 'Admin'),
(12, 'pemasok2', '$2y$10$s2OU8YtOWIXXZfynTzlVMO3mzAaJUKSElZEH3WhSX9nM5PX.XLkw6', 'Pemasok'),
(14, 'pemasok4', '$2y$10$ei7v/4amOYrUa4RDmH0mCu0FSnGJVZJKc4OC/5pYzEmAP8t7B6wj.', 'Pemasok'),
(15, 'retailer1', '$2y$10$ei0cxIDVh4zws6aAGIQx5.g.vQXiWYcLLKZTV13I9X3oLWYKw1QPe', 'Retailer'),
(16, 'produksi1', '$2y$10$3tIiuVcb/dQeQS5yvVi6kerpad782M8T3gE03bGja09TTaXXtwi9.', 'Produksi'),
(17, 'pemasok3', '$2y$10$aa0F/obPQfSpseCxUKdRU.LP33la6ZBYzuaXiLNW1VK89ec1uUgei', 'Pemasok');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `bahan_baku_jamu`
--
ALTER TABLE `bahan_baku_jamu`
  ADD PRIMARY KEY (`id_b_k`),
  ADD KEY `id_d_b_k` (`id_d_b_k`);

--
-- Indexes for table `catatan_hasil_produksi`
--
ALTER TABLE `catatan_hasil_produksi`
  ADD PRIMARY KEY (`id_catatan`),
  ADD KEY `fk_hasil_ke_jadwal` (`id_produksi`);

--
-- Indexes for table `deskripsi_jamu`
--
ALTER TABLE `deskripsi_jamu`
  ADD PRIMARY KEY (`id_d_jamu`),
  ADD UNIQUE KEY `id_pengguna` (`id_pengguna`);

--
-- Indexes for table `detail_bahan_baku_jamu`
--
ALTER TABLE `detail_bahan_baku_jamu`
  ADD PRIMARY KEY (`id_d_b_k`),
  ADD KEY `id_sp` (`id_sp`);

--
-- Indexes for table `detail_transaksi`
--
ALTER TABLE `detail_transaksi`
  ADD PRIMARY KEY (`id_d_t`),
  ADD KEY `id_pl` (`id_pl`),
  ADD KEY `id_sp` (`id_sp`);

--
-- Indexes for table `ekspedisi`
--
ALTER TABLE `ekspedisi`
  ADD PRIMARY KEY (`id_ekspedisi`),
  ADD UNIQUE KEY `id_pengguna` (`id_pengguna`);

--
-- Indexes for table `jadwal_produksi`
--
ALTER TABLE `jadwal_produksi`
  ADD PRIMARY KEY (`id_produksi`),
  ADD KEY `id_deskripsi_jamu` (`id_d_jamu`);

--
-- Indexes for table `permintaan_jamu`
--
ALTER TABLE `permintaan_jamu`
  ADD PRIMARY KEY (`id_permintaan`),
  ADD KEY `id_pengguna` (`id_pengguna`);

--
-- Indexes for table `resep_bahan`
--
ALTER TABLE `resep_bahan`
  ADD PRIMARY KEY (`id_resep_bahan`),
  ADD KEY `fk_resep` (`id_d_jamu`),
  ADD KEY `fk_bahan_baku` (`id_b_k`);

--
-- Indexes for table `transaksi_penjualan`
--
ALTER TABLE `transaksi_penjualan`
  ADD PRIMARY KEY (`id_pl`),
  ADD UNIQUE KEY `id_pengguna` (`id_pengguna`),
  ADD KEY `fk_trans_jamu` (`id_d_jamu`);

--
-- Indexes for table `transaksi_supplier`
--
ALTER TABLE `transaksi_supplier`
  ADD PRIMARY KEY (`id_sp`),
  ADD UNIQUE KEY `id_pengguna` (`id_pengguna`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id_pengguna`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `bahan_baku_jamu`
--
ALTER TABLE `bahan_baku_jamu`
  MODIFY `id_b_k` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `catatan_hasil_produksi`
--
ALTER TABLE `catatan_hasil_produksi`
  MODIFY `id_catatan` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `deskripsi_jamu`
--
ALTER TABLE `deskripsi_jamu`
  MODIFY `id_d_jamu` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `detail_transaksi`
--
ALTER TABLE `detail_transaksi`
  MODIFY `id_d_t` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `ekspedisi`
--
ALTER TABLE `ekspedisi`
  MODIFY `id_ekspedisi` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `jadwal_produksi`
--
ALTER TABLE `jadwal_produksi`
  MODIFY `id_produksi` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `permintaan_jamu`
--
ALTER TABLE `permintaan_jamu`
  MODIFY `id_permintaan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `resep_bahan`
--
ALTER TABLE `resep_bahan`
  MODIFY `id_resep_bahan` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `transaksi_penjualan`
--
ALTER TABLE `transaksi_penjualan`
  MODIFY `id_pl` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `transaksi_supplier`
--
ALTER TABLE `transaksi_supplier`
  MODIFY `id_sp` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id_pengguna` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `bahan_baku_jamu`
--
ALTER TABLE `bahan_baku_jamu`
  ADD CONSTRAINT `bahan_baku_jamu_ibfk_1` FOREIGN KEY (`id_d_b_k`) REFERENCES `detail_bahan_baku_jamu` (`id_d_b_k`);

--
-- Constraints for table `catatan_hasil_produksi`
--
ALTER TABLE `catatan_hasil_produksi`
  ADD CONSTRAINT `fk_hasil_ke_jadwal` FOREIGN KEY (`id_produksi`) REFERENCES `jadwal_produksi` (`id_produksi`) ON DELETE CASCADE;

--
-- Constraints for table `deskripsi_jamu`
--
ALTER TABLE `deskripsi_jamu`
  ADD CONSTRAINT `deskripsi_jamu_ibfk_2` FOREIGN KEY (`id_pengguna`) REFERENCES `users` (`id_pengguna`);

--
-- Constraints for table `detail_bahan_baku_jamu`
--
ALTER TABLE `detail_bahan_baku_jamu`
  ADD CONSTRAINT `detail_bahan_baku_jamu_ibfk_1` FOREIGN KEY (`id_sp`) REFERENCES `transaksi_supplier` (`id_sp`);

--
-- Constraints for table `detail_transaksi`
--
ALTER TABLE `detail_transaksi`
  ADD CONSTRAINT `detail_transaksi_ibfk_1` FOREIGN KEY (`id_sp`) REFERENCES `transaksi_supplier` (`id_sp`);

--
-- Constraints for table `ekspedisi`
--
ALTER TABLE `ekspedisi`
  ADD CONSTRAINT `ekspedisi_ibfk_1` FOREIGN KEY (`id_pengguna`) REFERENCES `users` (`id_pengguna`);

--
-- Constraints for table `jadwal_produksi`
--
ALTER TABLE `jadwal_produksi`
  ADD CONSTRAINT `fk_jamu` FOREIGN KEY (`id_d_jamu`) REFERENCES `deskripsi_jamu` (`id_d_jamu`);

--
-- Constraints for table `permintaan_jamu`
--
ALTER TABLE `permintaan_jamu`
  ADD CONSTRAINT `permintaan_jamu_ibfk_1` FOREIGN KEY (`id_pengguna`) REFERENCES `users` (`id_pengguna`);

--
-- Constraints for table `resep_bahan`
--
ALTER TABLE `resep_bahan`
  ADD CONSTRAINT `fk_bahan_baku` FOREIGN KEY (`id_b_k`) REFERENCES `bahan_baku_jamu` (`id_b_k`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_resep` FOREIGN KEY (`id_d_jamu`) REFERENCES `deskripsi_jamu` (`id_d_jamu`) ON DELETE CASCADE;

--
-- Constraints for table `transaksi_penjualan`
--
ALTER TABLE `transaksi_penjualan`
  ADD CONSTRAINT `detail_transaksi` FOREIGN KEY (`id_pl`) REFERENCES `detail_transaksi` (`id_pl`),
  ADD CONSTRAINT `fk_trans_jamu` FOREIGN KEY (`id_d_jamu`) REFERENCES `deskripsi_jamu` (`id_d_jamu`),
  ADD CONSTRAINT `transaksi_penjualan_ibfk_1` FOREIGN KEY (`id_pengguna`) REFERENCES `users` (`id_pengguna`);

--
-- Constraints for table `transaksi_supplier`
--
ALTER TABLE `transaksi_supplier`
  ADD CONSTRAINT `transaksi_supplier_ibfk_1` FOREIGN KEY (`id_pengguna`) REFERENCES `users` (`id_pengguna`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
