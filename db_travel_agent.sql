-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 21, 2026 at 09:17 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_travel_agent`
--

-- --------------------------------------------------------

--
-- Table structure for table `master_layanan`
--

CREATE TABLE `master_layanan` (
  `id_layanan` int(11) NOT NULL,
  `id_kendaraan` int(11) DEFAULT NULL,
  `nama_layanan` varchar(100) DEFAULT NULL,
  `rute_asal` varchar(50) DEFAULT NULL,
  `rute_tujuan` varchar(50) DEFAULT NULL,
  `harga` decimal(10,2) DEFAULT NULL,
  `waktu_berangkat` datetime DEFAULT NULL,
  `stok_kursi_tersedia` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `master_layanan`
--

INSERT INTO `master_layanan` (`id_layanan`, `id_kendaraan`, `nama_layanan`, `rute_asal`, `rute_tujuan`, `harga`, `waktu_berangkat`, `stok_kursi_tersedia`) VALUES
(2, 2, 'EKONOMI', 'JAKARTA', 'SULAWESI', 1000000.00, '2026-01-22 09:33:00', 80),
(3, 4, 'EKSEKUTIF', 'JAKARTA', 'SEMARANG', 200000.00, '2026-01-03 11:06:00', 3),
(4, 5, 'EKONOMI', 'PEMALANG', 'SEMARANG', 50000.00, '2026-01-24 15:10:00', 13);

-- --------------------------------------------------------

--
-- Table structure for table `master_user`
--

CREATE TABLE `master_user` (
  `id_user` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `nama_lengkap` varchar(100) DEFAULT NULL,
  `role` enum('admin','kasir','pelanggan') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `master_user`
--

INSERT INTO `master_user` (`id_user`, `username`, `password`, `nama_lengkap`, `role`) VALUES
(1, 'admin', 'admin123', 'Administrator Utama', 'admin'),
(2, 'budi', 'budi123', 'Budi Santoso', 'pelanggan'),
(3, 'siti', 'siti123', 'Siti Kasir', 'kasir'),
(4, 'rayhan', 'rayhan123', 'muhammad rayhan', 'pelanggan'),
(5, 'iqra', 'iqra123', 'iqra manaqibal atqiya', 'pelanggan');

-- --------------------------------------------------------

--
-- Table structure for table `tb_kendaraan`
--

CREATE TABLE `tb_kendaraan` (
  `id_kendaraan` int(11) NOT NULL,
  `jenis_kendaraan` varchar(50) DEFAULT NULL,
  `kapasitas_kursi` int(11) DEFAULT NULL,
  `jumlah_unit` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tb_kendaraan`
--

INSERT INTO `tb_kendaraan` (`id_kendaraan`, `jenis_kendaraan`, `kapasitas_kursi`, `jumlah_unit`) VALUES
(2, 'Minibus/Elf', 100, 5),
(3, 'Bus Besar', 10, 20),
(4, 'Mobil Pribadi', 7, 3),
(5, 'Bus Besar', 50, 10);

-- --------------------------------------------------------

--
-- Table structure for table `tb_pemesanan`
--

CREATE TABLE `tb_pemesanan` (
  `id_pemesanan` int(11) NOT NULL,
  `kode_booking` varchar(20) DEFAULT NULL,
  `id_user` int(11) DEFAULT NULL,
  `nama_penumpang` varchar(100) NOT NULL,
  `nomor_telepon` varchar(20) DEFAULT NULL,
  `nomor_telp` varchar(20) NOT NULL,
  `id_layanan` int(11) DEFAULT NULL,
  `tanggal_pemesanan` datetime DEFAULT current_timestamp(),
  `jumlah_tiket` int(11) DEFAULT NULL,
  `total_harga_awal` decimal(10,2) DEFAULT NULL,
  `status_pemesanan` enum('pending','dibayar','batal') DEFAULT 'pending',
  `metode_pembayaran` varchar(50) DEFAULT 'kasir',
  `bukti_pembayaran` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tb_pemesanan`
--

INSERT INTO `tb_pemesanan` (`id_pemesanan`, `kode_booking`, `id_user`, `nama_penumpang`, `nomor_telepon`, `nomor_telp`, `id_layanan`, `tanggal_pemesanan`, `jumlah_tiket`, `total_harga_awal`, `status_pemesanan`, `metode_pembayaran`, `bukti_pembayaran`) VALUES
(1, 'BK-1768963061', 2, '', NULL, '', 2, '2026-01-21 09:37:41', 2, 2000000.00, 'dibayar', 'kasir', NULL),
(2, 'BK-1768965997', 2, '', NULL, '', 2, '2026-01-21 10:26:37', 10, 10000000.00, 'dibayar', 'kasir', NULL),
(3, 'BK-1768967636', 2, 'budi ahmad', NULL, '08555555', 2, '2026-01-21 10:53:56', 1, 1000000.00, 'dibayar', 'kasir', NULL),
(4, 'BK-1768978282', 5, 'iqra manaqibal atqiya', NULL, '089559959595', 2, '2026-01-21 13:51:22', 2, 2000000.00, 'dibayar', 'kasir', NULL),
(5, 'BK-921969', 2, 'budi ahmad1234', '08556566556', '', 2, '2026-01-21 13:58:58', 1, 1000000.00, 'dibayar', 'transfer_bri', 'BK-921969.png'),
(6, 'BK-829127', 2, 'habibi', '08858', '', 4, '2026-01-21 14:12:07', 2, 100000.00, 'dibayar', 'ewallet_dana', 'BK-829127.jpg'),
(7, 'BK-132984', 2, 'rayhan habibi', '052629592', '', 2, '2026-01-21 14:15:02', 1, 1000000.00, 'dibayar', 'kasir', ''),
(8, 'BK-567172', 2, 'muhammad ezar', '08656599559', '', 2, '2026-01-21 14:30:53', 2, 2000000.00, 'dibayar', 'ewallet_dana', 'BK-567172.png'),
(9, 'BK-370398', 2, 'habibi ainun', '0822985588', '', 4, '2026-01-21 14:32:42', 5, 250000.00, 'dibayar', 'kasir', ''),
(10, 'BK-791797', 2, 'aaniiuu', '0813855', '', 2, '2026-01-21 14:40:20', 1, 1000000.00, 'dibayar', 'kasir', ''),
(11, 'BK-413284', 2, 'naruto', '081326485', '', 2, '2026-01-21 15:01:21', 2, 2000000.00, '', 'transfer_bca', 'BK-413284.png'),
(12, 'BK-921027', 2, 'exar ruo', '08569325', '', 2, '2026-01-21 15:08:22', 2, 2000000.00, '', 'transfer_bca', 'BK-921027.png');

-- --------------------------------------------------------

--
-- Table structure for table `tb_transaksi`
--

CREATE TABLE `tb_transaksi` (
  `id_transaksi` int(11) NOT NULL,
  `id_pemesanan` int(11) DEFAULT NULL,
  `id_kasir` int(11) DEFAULT NULL,
  `tanggal_bayar` datetime DEFAULT current_timestamp(),
  `total_bayar` decimal(10,2) DEFAULT NULL,
  `metode_pembayaran` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tb_transaksi`
--

INSERT INTO `tb_transaksi` (`id_transaksi`, `id_pemesanan`, `id_kasir`, `tanggal_bayar`, `total_bayar`, `metode_pembayaran`) VALUES
(1, 1, 3, '2026-01-21 09:44:48', 2000000.00, 'cash'),
(2, 2, 3, '2026-01-21 10:34:44', 99999999.99, 'cash'),
(3, 3, 3, '2026-01-21 11:13:06', 1000000.00, 'cash'),
(4, 4, 3, '2026-01-21 13:51:55', 2000000.00, 'cash');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `master_layanan`
--
ALTER TABLE `master_layanan`
  ADD PRIMARY KEY (`id_layanan`),
  ADD KEY `id_kendaraan` (`id_kendaraan`);

--
-- Indexes for table `master_user`
--
ALTER TABLE `master_user`
  ADD PRIMARY KEY (`id_user`);

--
-- Indexes for table `tb_kendaraan`
--
ALTER TABLE `tb_kendaraan`
  ADD PRIMARY KEY (`id_kendaraan`);

--
-- Indexes for table `tb_pemesanan`
--
ALTER TABLE `tb_pemesanan`
  ADD PRIMARY KEY (`id_pemesanan`),
  ADD UNIQUE KEY `kode_booking` (`kode_booking`),
  ADD KEY `id_user` (`id_user`),
  ADD KEY `id_layanan` (`id_layanan`);

--
-- Indexes for table `tb_transaksi`
--
ALTER TABLE `tb_transaksi`
  ADD PRIMARY KEY (`id_transaksi`),
  ADD KEY `id_pemesanan` (`id_pemesanan`),
  ADD KEY `id_kasir` (`id_kasir`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `master_layanan`
--
ALTER TABLE `master_layanan`
  MODIFY `id_layanan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `master_user`
--
ALTER TABLE `master_user`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `tb_kendaraan`
--
ALTER TABLE `tb_kendaraan`
  MODIFY `id_kendaraan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `tb_pemesanan`
--
ALTER TABLE `tb_pemesanan`
  MODIFY `id_pemesanan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `tb_transaksi`
--
ALTER TABLE `tb_transaksi`
  MODIFY `id_transaksi` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `master_layanan`
--
ALTER TABLE `master_layanan`
  ADD CONSTRAINT `master_layanan_ibfk_1` FOREIGN KEY (`id_kendaraan`) REFERENCES `tb_kendaraan` (`id_kendaraan`);

--
-- Constraints for table `tb_pemesanan`
--
ALTER TABLE `tb_pemesanan`
  ADD CONSTRAINT `tb_pemesanan_ibfk_1` FOREIGN KEY (`id_user`) REFERENCES `master_user` (`id_user`),
  ADD CONSTRAINT `tb_pemesanan_ibfk_2` FOREIGN KEY (`id_layanan`) REFERENCES `master_layanan` (`id_layanan`);

--
-- Constraints for table `tb_transaksi`
--
ALTER TABLE `tb_transaksi`
  ADD CONSTRAINT `tb_transaksi_ibfk_1` FOREIGN KEY (`id_pemesanan`) REFERENCES `tb_pemesanan` (`id_pemesanan`),
  ADD CONSTRAINT `tb_transaksi_ibfk_2` FOREIGN KEY (`id_kasir`) REFERENCES `master_user` (`id_user`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
