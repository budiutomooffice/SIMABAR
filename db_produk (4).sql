-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 24, 2026 at 12:11 PM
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
-- Database: `db_produk`
--

-- --------------------------------------------------------

--
-- Table structure for table `distribusi`
--

CREATE TABLE `distribusi` (
  `id_distribusi` int(11) NOT NULL,
  `no_distribusi` varchar(30) NOT NULL,
  `tanggal` date NOT NULL,
  `jenis_distribusi` enum('stok_bebas_ke_lokasi','lokasi_ke_lokasi') NOT NULL,
  `id_lokasi_asal` int(11) DEFAULT NULL,
  `id_lokasi_tujuan` int(11) NOT NULL,
  `keterangan` text DEFAULT NULL,
  `foto_serah_terima` varchar(255) DEFAULT NULL,
  `status` varchar(20) DEFAULT 'selesai',
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `distribusi`
--

INSERT INTO `distribusi` (`id_distribusi`, `no_distribusi`, `tanggal`, `jenis_distribusi`, `id_lokasi_asal`, `id_lokasi_tujuan`, `keterangan`, `foto_serah_terima`, `status`, `created_at`, `updated_at`) VALUES
(1, 'DIS', '2026-04-02', 'stok_bebas_ke_lokasi', 1, 3, 'Pindah ruangan karena dibutuhkan di loket pustu', '27f12a280495a3868228b2b4796c1bfc.jpg', 'selesai', '2026-04-02 15:57:34', NULL),
(2, 'DIS2', '2026-04-02', 'stok_bebas_ke_lokasi', 1, 3, 'ok', NULL, 'selesai', '2026-04-02 15:58:52', NULL),
(3, 'DIS', '2026-04-16', 'stok_bebas_ke_lokasi', NULL, 3, 'Selesai', '9bef86ccfcb21b3c255070189267cbbe.png', 'selesai', '2026-04-16 10:31:28', '2026-04-16 10:31:28'),
(4, 'DIS5', '2026-04-20', 'stok_bebas_ke_lokasi', 0, 1, 'OK', '85785b782e1b4da601401123181bfa72.jpg', 'selesai', '2026-04-20 06:59:22', '2026-04-20 06:59:22'),
(5, 'DIS7', '2026-04-20', 'stok_bebas_ke_lokasi', 0, 1, 'ok', NULL, 'selesai', '2026-04-20 07:00:38', '2026-04-20 07:00:38'),
(6, 'DIS8', '2026-04-20', 'lokasi_ke_lokasi', 1, 3, 'sudah tidak digunakan', NULL, 'selesai', '2026-04-20 07:01:31', '2026-04-20 07:01:31'),
(7, 'DIS9', '2026-04-20', 'stok_bebas_ke_lokasi', 0, 3, 'ok', 'f9aa31464d27d41190c060d2bf108fc2.png', 'selesai', '2026-04-20 07:15:00', '2026-04-20 07:15:00'),
(8, 'DIS9', '2026-04-21', 'lokasi_ke_lokasi', 3, 1, 'ok', NULL, 'selesai', '2026-04-20 07:17:29', '2026-04-20 07:17:29'),
(9, 'DIS9', '2026-04-20', 'stok_bebas_ke_lokasi', 0, 3, 'ok', NULL, 'selesai', '2026-04-20 08:24:55', '2026-04-20 08:24:55'),
(10, 'DIS10', '2026-04-20', 'lokasi_ke_lokasi', 3, 1, '', NULL, 'selesai', '2026-04-20 08:25:36', '2026-04-20 08:25:36'),
(11, 'DIS-20260420-100838', '2026-04-20', 'stok_bebas_ke_lokasi', 0, 1, 'ok', NULL, 'selesai', '2026-04-20 10:10:12', '2026-04-20 10:10:12'),
(12, 'DIS-20260423-060244', '2026-04-23', 'stok_bebas_ke_lokasi', 0, 1, 'Selesai', NULL, 'selesai', '2026-04-23 06:03:28', '2026-04-23 06:03:28'),
(13, 'DIS-20260423-060342', '2026-04-23', 'lokasi_ke_lokasi', 1, 3, 'Selesai', NULL, 'selesai', '2026-04-23 06:04:09', '2026-04-23 06:04:09'),
(14, 'DIS-20260423-134323', '2026-04-23', 'stok_bebas_ke_lokasi', 0, 1, 'adasd', '059e7a69af64ad51e419a15d32beb614.png', 'selesai', '2026-04-23 13:43:42', '2026-04-23 13:43:42'),
(15, 'DIS-20260423-134355', '2026-04-23', 'lokasi_ke_lokasi', 1, 3, 'ok', NULL, 'selesai', '2026-04-23 13:44:24', '2026-04-23 13:44:24'),
(16, 'DIS-20260423-112416', '2026-04-23', 'lokasi_ke_lokasi', 1, 3, 'ok', 'b27e744c7d8fbdcf66305f5b07c75bdf.jpg', 'selesai', '2026-04-23 11:25:13', '2026-04-23 11:25:13'),
(17, 'DIS-20260423-113242', '2026-04-23', 'lokasi_ke_lokasi', 3, 1, 'Selesai', '988a65edb50b7dc3500b710692e59a15.jpg', 'selesai', '2026-04-23 11:36:04', '2026-04-23 11:36:04');

-- --------------------------------------------------------

--
-- Table structure for table `distribusi_detail`
--

CREATE TABLE `distribusi_detail` (
  `id_detail` int(11) NOT NULL,
  `id_distribusi` int(11) NOT NULL,
  `id_barang` int(11) NOT NULL,
  `qty` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `distribusi_detail`
--

INSERT INTO `distribusi_detail` (`id_detail`, `id_distribusi`, `id_barang`, `qty`) VALUES
(1, 1, 1, 20),
(2, 2, 1, 30),
(3, 3, 14, 10),
(4, 4, 3, 2),
(5, 5, 9, 500),
(6, 6, 9, 500),
(7, 7, 15, 1),
(8, 8, 15, 1),
(9, 9, 14, 1),
(10, 10, 14, 5),
(11, 11, 9, 200),
(12, 12, 18, 2),
(13, 13, 18, 1),
(14, 14, 16, 1),
(15, 15, 16, 1),
(16, 16, 18, 1),
(17, 17, 14, 2);

-- --------------------------------------------------------

--
-- Table structure for table `histori_barang`
--

CREATE TABLE `histori_barang` (
  `id_histori` int(11) NOT NULL,
  `tanggal` datetime NOT NULL,
  `id_barang` int(11) NOT NULL,
  `id_lokasi_asal` int(11) DEFAULT NULL,
  `id_lokasi_tujuan` int(11) DEFAULT NULL,
  `qty` int(11) NOT NULL DEFAULT 0,
  `jenis_transaksi` enum('distribusi','mutasi','kerusakan','perbaikan','pemusnahan') NOT NULL,
  `referensi_tabel` varchar(50) DEFAULT NULL,
  `referensi_id` int(11) DEFAULT NULL,
  `keterangan` text DEFAULT NULL,
  `created_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `histori_barang`
--

INSERT INTO `histori_barang` (`id_histori`, `tanggal`, `id_barang`, `id_lokasi_asal`, `id_lokasi_tujuan`, `qty`, `jenis_transaksi`, `referensi_tabel`, `referensi_id`, `keterangan`, `created_at`) VALUES
(1, '2026-04-16 10:31:28', 14, NULL, 3, 10, 'distribusi', 'distribusi', 3, 'Selesai', '2026-04-16 10:31:28'),
(2, '2026-04-20 06:59:22', 3, 0, 1, 2, 'distribusi', 'distribusi', 4, 'OK', '2026-04-20 06:59:22'),
(3, '2026-04-20 07:00:38', 9, 0, 1, 500, 'distribusi', 'distribusi', 5, 'ok', '2026-04-20 07:00:38'),
(4, '2026-04-20 07:01:31', 9, 1, 3, 500, 'mutasi', 'distribusi', 6, 'sudah tidak digunakan', '2026-04-20 07:01:31'),
(5, '2026-04-20 07:15:00', 15, 0, 3, 1, 'distribusi', 'distribusi', 7, 'ok', '2026-04-20 07:15:00'),
(6, '2026-04-20 07:17:29', 15, 3, 1, 1, 'mutasi', 'distribusi', 8, 'ok', '2026-04-20 07:17:29'),
(7, '2026-04-20 08:24:55', 14, 0, 3, 1, 'distribusi', 'distribusi', 9, 'ok', '2026-04-20 08:24:55'),
(8, '2026-04-20 08:25:36', 14, 3, 1, 5, 'mutasi', 'distribusi', 10, '', '2026-04-20 08:25:36'),
(9, '2026-04-20 10:10:12', 9, 0, 1, 200, 'distribusi', 'distribusi', 11, 'ok', '2026-04-20 10:10:12'),
(10, '2026-04-23 06:03:28', 18, 0, 1, 2, 'distribusi', 'distribusi', 12, 'Selesai', '2026-04-23 06:03:28'),
(11, '2026-04-23 06:04:09', 18, 1, 3, 1, 'mutasi', 'distribusi', 13, 'Selesai', '2026-04-23 06:04:09'),
(12, '2026-04-23 13:43:42', 16, 0, 1, 1, 'distribusi', 'distribusi', 14, 'adasd', '2026-04-23 13:43:42'),
(13, '2026-04-23 13:44:24', 16, 1, 3, 1, 'mutasi', 'distribusi', 15, 'ok', '2026-04-23 13:44:24'),
(14, '2026-04-23 11:25:13', 18, 1, 3, 1, 'mutasi', 'distribusi', 16, 'ok', '2026-04-23 11:25:13'),
(15, '2026-04-23 11:36:04', 14, 3, 1, 2, 'mutasi', 'distribusi', 17, 'Selesai', '2026-04-23 11:36:04');

-- --------------------------------------------------------

--
-- Table structure for table `laporan_kerusakan`
--

CREATE TABLE `laporan_kerusakan` (
  `id_laporan` int(11) NOT NULL,
  `no_laporan` varchar(30) NOT NULL,
  `tanggal_lapor` datetime NOT NULL,
  `id_barang` int(11) NOT NULL,
  `id_lokasi` int(11) NOT NULL,
  `nama_pelapor` varchar(100) NOT NULL,
  `no_hp_pelapor` varchar(20) NOT NULL,
  `keluhan` text NOT NULL,
  `foto_kerusakan` varchar(255) DEFAULT NULL,
  `status` enum('dilaporkan','diproses','selesai','tidak_dapat_diperbaiki') NOT NULL DEFAULT 'dilaporkan',
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `lokasi`
--

CREATE TABLE `lokasi` (
  `id_lokasi` int(11) NOT NULL,
  `id_unit` int(11) NOT NULL,
  `nama_lokasi` varchar(100) NOT NULL,
  `jenis_lokasi` varchar(20) NOT NULL,
  `lantai` varchar(20) DEFAULT NULL,
  `status` int(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `lokasi`
--

INSERT INTO `lokasi` (`id_lokasi`, `id_unit`, `nama_lokasi`, `jenis_lokasi`, `lantai`, `status`) VALUES
(1, 1, 'Ruang Datin', 'ruang', '3', 1),
(2, 1, 'Ruang tes', 'ruang', NULL, 0),
(3, 2, 'Loket', 'ruang', '2', 1);

-- --------------------------------------------------------

--
-- Table structure for table `pemusnahan`
--

CREATE TABLE `pemusnahan` (
  `id_pemusnahan` int(11) NOT NULL,
  `no_pemusnahan` varchar(30) NOT NULL,
  `tanggal` date NOT NULL,
  `id_lokasi_asal` int(11) NOT NULL,
  `penanggung_jawab` varchar(100) NOT NULL,
  `alasan` text NOT NULL,
  `keterangan` text DEFAULT NULL,
  `foto_bukti` varchar(255) DEFAULT NULL,
  `status` enum('draft','disetujui','selesai') NOT NULL DEFAULT 'selesai',
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `pemusnahan_detail`
--

CREATE TABLE `pemusnahan_detail` (
  `id_detail` int(11) NOT NULL,
  `id_pemusnahan` int(11) NOT NULL,
  `id_barang` int(11) NOT NULL,
  `qty` int(11) NOT NULL,
  `kondisi_barang` enum('baik','kurang_baik','rusak') DEFAULT 'rusak',
  `catatan` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `progress_perbaikan`
--

CREATE TABLE `progress_perbaikan` (
  `id_progress` int(11) NOT NULL,
  `id_laporan` int(11) NOT NULL,
  `tanggal_progress` datetime NOT NULL,
  `status_progress` enum('dilaporkan','diproses','selesai','tidak_dapat_diperbaiki') NOT NULL,
  `nama_teknisi` varchar(100) DEFAULT NULL,
  `keterangan` text DEFAULT NULL,
  `created_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `stok_lokasi`
--

CREATE TABLE `stok_lokasi` (
  `id_stok` int(11) NOT NULL,
  `id_barang` int(11) NOT NULL,
  `id_lokasi` int(11) NOT NULL,
  `qty` int(11) DEFAULT 0,
  `kondisi_barang` enum('baik','kurang_baik','rusak') NOT NULL DEFAULT 'baik',
  `catatan` text DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `stok_lokasi`
--

INSERT INTO `stok_lokasi` (`id_stok`, `id_barang`, `id_lokasi`, `qty`, `kondisi_barang`, `catatan`, `created_at`, `updated_at`) VALUES
(1, 1, 3, 50, 'baik', NULL, NULL, '2026-04-02 15:58:52'),
(2, 14, 3, 4, 'baik', NULL, '2026-04-16 10:31:28', '2026-04-23 11:36:04'),
(3, 3, 1, 2, 'baik', NULL, '2026-04-20 06:59:22', '2026-04-20 06:59:22'),
(4, 9, 1, 200, 'baik', NULL, '2026-04-20 07:00:38', '2026-04-20 10:10:12'),
(5, 9, 3, 500, 'baik', NULL, '2026-04-20 07:01:31', '2026-04-20 07:01:31'),
(6, 15, 3, 0, 'baik', NULL, '2026-04-20 07:15:00', '2026-04-20 07:17:29'),
(7, 15, 1, 1, 'baik', NULL, '2026-04-20 07:17:29', '2026-04-20 07:17:29'),
(8, 14, 1, 7, 'baik', NULL, '2026-04-20 08:25:36', '2026-04-23 11:36:04'),
(9, 18, 1, 0, 'baik', NULL, '2026-04-23 06:03:28', '2026-04-23 11:25:13'),
(10, 18, 3, 2, 'baik', NULL, '2026-04-23 06:04:09', '2026-04-23 11:25:13'),
(11, 16, 1, 0, 'baik', NULL, '2026-04-23 13:43:42', '2026-04-23 13:44:24'),
(12, 16, 3, 1, 'baik', NULL, '2026-04-23 13:44:24', '2026-04-23 13:44:24');

-- --------------------------------------------------------

--
-- Table structure for table `tb_produk`
--

CREATE TABLE `tb_produk` (
  `id` int(11) NOT NULL,
  `kodebarang` varchar(10) NOT NULL,
  `namabarang` varchar(100) NOT NULL,
  `merkbarang` varchar(50) NOT NULL,
  `spesifikasi` text NOT NULL,
  `no_seri` varchar(100) DEFAULT NULL,
  `ukuran` varchar(100) DEFAULT NULL,
  `bahan` varchar(100) DEFAULT NULL,
  `tahun_pengadaan` year(4) DEFAULT NULL,
  `tanggal_pembelian` date DEFAULT NULL,
  `kondisi_default` enum('baik','kurang_baik','rusak') NOT NULL DEFAULT 'baik',
  `catatan` text DEFAULT NULL,
  `satuan` varchar(20) NOT NULL,
  `harga` int(12) NOT NULL,
  `stok` int(11) NOT NULL,
  `fotobarang` varchar(255) DEFAULT NULL,
  `barcode_file` varchar(255) DEFAULT NULL,
  `statusbarang` int(1) NOT NULL DEFAULT 1,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tb_produk`
--

INSERT INTO `tb_produk` (`id`, `kodebarang`, `namabarang`, `merkbarang`, `spesifikasi`, `no_seri`, `ukuran`, `bahan`, `tahun_pengadaan`, `tanggal_pembelian`, `kondisi_default`, `catatan`, `satuan`, `harga`, `stok`, `fotobarang`, `barcode_file`, `statusbarang`, `created_at`, `updated_at`) VALUES
(1, '2025TUD296', 'pulpen', 'standar', 'warna hitam', '', '', '', NULL, NULL, 'baik', '', 'pcs', 20000, 0, '71716a47339db05a0e2a97845658bd32.jpeg', 'qrcode-2025TUD296.png', 1, NULL, '2026-04-23 13:26:46'),
(2, '', 'buku', 'sidu', 'buku ukuran a4', NULL, NULL, NULL, NULL, NULL, 'baik', NULL, 'pcs', 5000, 60, '', NULL, 0, NULL, NULL),
(3, 'qwerw5', 'tas', 'nike', 'ransel', '', '', '', '2021', '2026-04-21', 'baik', '', 'pcs', 150000, 3, '', 'qrcode-qwerw5.png', 1, NULL, '2026-04-23 13:26:34'),
(9, '2025PAL06', 'Masker', 'unik', 'bedah', '785675', '28x29', 'Besi', '2010', '2026-04-14', 'baik', '', 'box', 17000, 300, 'WhatsApp_Image_2026-03-06_at_16_10_58.jpeg', 'qrcode-2025PAL06.png', 1, NULL, '2026-04-23 15:32:25'),
(10, '2026', 'Kursi Roda', 'Unik2', 'stainles', NULL, NULL, NULL, NULL, NULL, 'baik', NULL, 'pcs', 700000, 5, 'WhatsApp_Image_2026-03-06_at_15_06_42_(1).jpeg', NULL, 0, NULL, NULL),
(11, '2026PAL234', 'jam', 'axio', 'warna hitam', NULL, NULL, NULL, NULL, NULL, 'baik', NULL, 'pcs', 80000, 45, 'befc28687ba15078c23b0ae131b92c10.jpg', NULL, 0, NULL, NULL),
(13, '2026PAL200', 'barang 2', 'bagus', 'warna kuning ', NULL, NULL, NULL, NULL, NULL, 'baik', NULL, 'pcs', 90000, 9000, 'e2247494b09c3835fa453e0186387899.jpeg', NULL, 0, NULL, NULL),
(14, '12334', 'bola', 'adidas', 'bulat warna kuning', '', '', '', NULL, NULL, 'baik', '', 'pcs', 90000, 1, '64a8d9f9299293df3c08ba19aa1116b4.jpeg', 'qrcode-12334.png', 1, NULL, '2026-04-23 13:26:16'),
(15, '2026KUR011', 'Kursi Roda', 'YAMAHA', 'roda 2 warna silver busa kursi', '', '', '', NULL, NULL, 'baik', '', 'unit', 8000000, 2, 'c08e27ffa883b84172937d8deff2379f.png', 'qrcode-2026KUR011.png', 1, NULL, '2026-04-23 13:26:10'),
(16, '2026KOMP03', 'KOMPUTER', 'DELL', 'Core i3 Ram 4GB HDD 1TB Dell', '123342342', '28x29', 'Besi', '2026', '2026-04-14', 'baik', 'Barang baru', 'Unit', 10000000, 0, '88d2dac5556041bddc7ce124cf78ef78.png', 'qrcode-2026KOMP03.png', 1, '2026-04-21 11:37:39', '2026-04-23 13:43:42'),
(17, '2026KOMP03', 'KOMPUTER', 'DELL', 'Core i3 Ram 4GB HDD 1TB Dell', '123342343', '28x29', 'Besi', '2026', '2026-04-22', 'baik', 'Bagus', 'Unit', 10000000, 6, '2504b0ebe5fa52b1caf3e6e60e010d17.png', 'qrcode-2026KOMP03.png', 1, '2026-04-23 02:21:17', '2026-04-23 12:55:52'),
(18, '2026KOMP02', 'KOMPUTER', 'ACER', 'COre i5', '1231234', '28x29', 'BESI MUDA', '2026', '2026-04-23', 'baik', '-', 'UNIT', 12000000, 8, '16533af9557eb1da437994b35b64d569.PNG', 'qrcode-2026KOMP02.png', 1, '2026-04-23 02:54:56', '2026-04-23 12:52:00'),
(19, '2026KOMP06', 'KOMPUTER', 'HP', 'core i5', '76543', '28x29', 'Besi', '2026', '2026-04-23', 'baik', 'airmus', 'Unit', 11000000, 3, '28af4a875731f79556ec8c04a94f0f25.jpg', 'qrcode-2026KOMP06.png', 1, '2026-04-23 05:15:09', '2026-04-24 14:24:59');

-- --------------------------------------------------------

--
-- Table structure for table `unit_layanan`
--

CREATE TABLE `unit_layanan` (
  `id_unit` int(11) NOT NULL,
  `nama_unit` varchar(100) NOT NULL,
  `jenis_unit` varchar(20) NOT NULL,
  `status` int(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `unit_layanan`
--

INSERT INTO `unit_layanan` (`id_unit`, `nama_unit`, `jenis_unit`, `status`) VALUES
(1, 'Puskesmas Kebayoran Baru', 'induk', 1),
(2, 'Pustu Gandaria Utara 1', 'pembantu', 1),
(3, 'Pustu Gandaria Utara 2', 'pembantu', 1),
(4, 'tes data', 'pembantu', 0),
(5, 'Pustu Selong', 'pembantu', 1),
(6, 'Pustu Rawa Barat', 'pembantu', 1),
(7, 'Pustu Kramat Pela', 'pembantu', 1),
(8, 'Pustu Cipete Utara', 'pembantu', 1),
(9, 'Pustu Pulo', 'pembantu', 1),
(10, 'Pustu Gunung', 'pembantu', 1),
(11, 'Pustu Petogogan', 'pembantu', 1),
(12, 'Rumah Bersalin', 'pembantu', 1);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id_user` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','petugas') NOT NULL DEFAULT 'petugas',
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id_user`, `nama`, `username`, `password`, `role`, `status`, `created_at`) VALUES
(1, 'Administrator', 'admin', '$2y$10$FhCWDsGXQOI6cgDLsoU1I.M6bWgUHHjxlHKYW.5472m8rtOZEtywy', 'admin', 1, '2026-04-24 15:56:29');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `distribusi`
--
ALTER TABLE `distribusi`
  ADD PRIMARY KEY (`id_distribusi`);

--
-- Indexes for table `distribusi_detail`
--
ALTER TABLE `distribusi_detail`
  ADD PRIMARY KEY (`id_detail`);

--
-- Indexes for table `histori_barang`
--
ALTER TABLE `histori_barang`
  ADD PRIMARY KEY (`id_histori`);

--
-- Indexes for table `laporan_kerusakan`
--
ALTER TABLE `laporan_kerusakan`
  ADD PRIMARY KEY (`id_laporan`);

--
-- Indexes for table `lokasi`
--
ALTER TABLE `lokasi`
  ADD PRIMARY KEY (`id_lokasi`);

--
-- Indexes for table `pemusnahan`
--
ALTER TABLE `pemusnahan`
  ADD PRIMARY KEY (`id_pemusnahan`);

--
-- Indexes for table `pemusnahan_detail`
--
ALTER TABLE `pemusnahan_detail`
  ADD PRIMARY KEY (`id_detail`);

--
-- Indexes for table `progress_perbaikan`
--
ALTER TABLE `progress_perbaikan`
  ADD PRIMARY KEY (`id_progress`);

--
-- Indexes for table `stok_lokasi`
--
ALTER TABLE `stok_lokasi`
  ADD PRIMARY KEY (`id_stok`);

--
-- Indexes for table `tb_produk`
--
ALTER TABLE `tb_produk`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `unit_layanan`
--
ALTER TABLE `unit_layanan`
  ADD PRIMARY KEY (`id_unit`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id_user`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `distribusi`
--
ALTER TABLE `distribusi`
  MODIFY `id_distribusi` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `distribusi_detail`
--
ALTER TABLE `distribusi_detail`
  MODIFY `id_detail` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `histori_barang`
--
ALTER TABLE `histori_barang`
  MODIFY `id_histori` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `laporan_kerusakan`
--
ALTER TABLE `laporan_kerusakan`
  MODIFY `id_laporan` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `lokasi`
--
ALTER TABLE `lokasi`
  MODIFY `id_lokasi` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `pemusnahan`
--
ALTER TABLE `pemusnahan`
  MODIFY `id_pemusnahan` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `pemusnahan_detail`
--
ALTER TABLE `pemusnahan_detail`
  MODIFY `id_detail` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `progress_perbaikan`
--
ALTER TABLE `progress_perbaikan`
  MODIFY `id_progress` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `stok_lokasi`
--
ALTER TABLE `stok_lokasi`
  MODIFY `id_stok` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `tb_produk`
--
ALTER TABLE `tb_produk`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `unit_layanan`
--
ALTER TABLE `unit_layanan`
  MODIFY `id_unit` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
