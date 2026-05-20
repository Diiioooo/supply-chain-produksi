-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 17 Jun 2025 pada 19.32
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `scjm`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id_pengguna` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `level` enum('Admin','Produksi','Distributor','Pemasok','Retailer') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `users`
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
(17, 'pemasok3', '$2y$10$aa0F/obPQfSpseCxUKdRU.LP33la6ZBYzuaXiLNW1VK89ec1uUgei', 'Pemasok'),
(18, 'produksi5', '$2y$10$j9lU1ehNlKWFIBA.8N7PHedOvFEiZUXry20PsRCL2a3Zf6xO.BiEa', 'Produksi'),
(19, 'distributor', '$2y$10$AF2RNz5gx3scYpiFXa2WLe0Zb2TNkqlugH69Jd/qiPxyikpR8E3Wm', 'Distributor'),
(20, 'distri1', '$2y$10$lxNFFA2c1ark0NRH33dxTu3GqcHA9R4IOy8EXb6KuEdAInE98zOBS', 'Distributor');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id_pengguna`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id_pengguna` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
