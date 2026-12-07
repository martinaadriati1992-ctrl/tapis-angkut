-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 07, 2026 at 09:08 PM
-- Server version: 8.0.30
-- PHP Version: 8.2.35

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `tapis_angkut`
--

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `inspeksis`
--

CREATE TABLE `inspeksis` (
  `id` bigint UNSIGNED NOT NULL,
  `perusahaan_id` int DEFAULT NULL,
  `kendaraan_id` int DEFAULT NULL,
  `temuan` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `temuan_score` decimal(2,1) DEFAULT NULL,
  `inspeksi` smallint UNSIGNED DEFAULT NULL,
  `inspeksi_label` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sanksi` decimal(3,1) DEFAULT NULL,
  `sanksi_label` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `pengemudi_id` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `inspeksis`
--

INSERT INTO `inspeksis` (`id`, `perusahaan_id`, `kendaraan_id`, `temuan`, `temuan_score`, `inspeksi`, `inspeksi_label`, `sanksi`, `sanksi_label`, `created_at`, `updated_at`, `pengemudi_id`) VALUES
(7, 350, 2565, 'Tidak Ada Pelanggaran', '0.0', 0, 'Setiap Keberangkatan/ Kedatangan', '0.0', 'Diizinkan Operasional', '2026-12-07 20:24:24', '2026-12-07 20:24:24', 574);

-- --------------------------------------------------------

--
-- Table structure for table `kecelakaans`
--

CREATE TABLE `kecelakaans` (
  `id` bigint UNSIGNED NOT NULL,
  `perusahaan_id` int DEFAULT NULL,
  `kendaraan_id` int DEFAULT NULL,
  `pengemudi_id` int DEFAULT NULL,
  `lokasi` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `waktu` datetime DEFAULT NULL,
  `peran_dalam_kejadian` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `skor_peran_dalam_kejadian` smallint UNSIGNED DEFAULT NULL,
  `kendaraan_terlibat` decimal(4,2) DEFAULT NULL,
  `status_meninggal_dunia` smallint UNSIGNED DEFAULT NULL,
  `tingkat_kerusakan_kendaraan` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `skor_tingkat_kerusakan_kendaraan` decimal(4,2) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `status_luka_berat` decimal(3,1) DEFAULT NULL,
  `status_luka_ringan` decimal(3,2) DEFAULT NULL,
  `waktu_penyelesaian_kecelakaan` decimal(4,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `kecelakaans`
--

INSERT INTO `kecelakaans` (`id`, `perusahaan_id`, `kendaraan_id`, `pengemudi_id`, `lokasi`, `waktu`, `peran_dalam_kejadian`, `skor_peran_dalam_kejadian`, `kendaraan_terlibat`, `status_meninggal_dunia`, `tingkat_kerusakan_kendaraan`, `skor_tingkat_kerusakan_kendaraan`, `created_at`, `updated_at`, `status_luka_berat`, `status_luka_ringan`, `waktu_penyelesaian_kecelakaan`) VALUES
(7, 350, 2565, 750, 'Way Kanan', '2026-12-02 16:00:00', 'Tidak Ada', 0, '0.00', 0, 'Tidak Ada', '0.00', '2026-12-07 20:51:41', '2026-12-07 20:51:41', '0.0', '0.00', '0.00');

-- --------------------------------------------------------

--
-- Table structure for table `kendaraans`
--

CREATE TABLE `kendaraans` (
  `id` bigint UNSIGNED NOT NULL,
  `perusahaan_id` int DEFAULT NULL,
  `nama_perusahaan` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `alamat_perusahaan` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status_smkpau_perusahaan` smallint UNSIGNED DEFAULT NULL,
  `foto_kendaraan` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `plat_nomor` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `domisili` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `merek_kendaraan` varchar(25) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `no_rangka` varchar(25) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `no_mesin` varchar(25) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `jenis_kendaraan` decimal(2,1) DEFAULT NULL,
  `umur_kendaraan` decimal(2,1) DEFAULT NULL,
  `trayek` decimal(2,1) DEFAULT NULL,
  `tanggal_akhir_kps` date DEFAULT NULL,
  `status_kps` smallint UNSIGNED DEFAULT NULL,
  `status_kps_label` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status_blue` smallint UNSIGNED DEFAULT NULL,
  `status_blue_label` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tanggal_akhir_blue` date DEFAULT NULL,
  `service` decimal(2,1) DEFAULT NULL,
  `jarak_tempuh` decimal(2,1) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `kendaraans`
--

INSERT INTO `kendaraans` (`id`, `perusahaan_id`, `nama_perusahaan`, `alamat_perusahaan`, `status_smkpau_perusahaan`, `foto_kendaraan`, `plat_nomor`, `domisili`, `merek_kendaraan`, `no_rangka`, `no_mesin`, `jenis_kendaraan`, `umur_kendaraan`, `trayek`, `tanggal_akhir_kps`, `status_kps`, `status_kps_label`, `status_blue`, `status_blue_label`, `tanggal_akhir_blue`, `service`, `jarak_tempuh`, `created_at`, `updated_at`) VALUES
(2565, 350, 'PT. PUSPA JAYA TRANSPORT', 'Jl. Soekarno Hatta No. 3, Rajabasa, Bandar Lampung.', 0, NULL, 'BE7212CU', 'Lampung', 'MERCEDES BENZ', 'MFJ831540PJ002947', '400959D0156646', '1.5', '1.5', '2.5', '2026-12-03', 5, '>15 hari keterlambatan', 5, '>15 hari keterlambatan', '2026-12-03', '2.0', '3.5', '2026-12-06 09:14:27', '2026-12-06 09:14:27'),
(2566, 350, 'PT. PUSPA JAYA TRANSPORT', 'Jl. Soekarno Hatta No. 3, Rajabasa, Bandar Lampung.', 0, NULL, 'BE7056AAU', 'Lampung', 'MERCEDES BENZ', 'MFJ831827RJOO4099', '40095D0171939', '1.5', '1.5', '2.5', '2026-12-03', 5, '>15 hari keterlambatan', 5, '>15 hari keterlambatan', '2026-12-03', '2.0', '3.5', '2026-12-06 09:14:27', '2026-12-06 09:14:27'),
(2567, 350, 'PT. PUSPA JAYA TRANSPORT', 'Jl. Soekarno Hatta No. 3, Rajabasa, Bandar Lampung.', 0, NULL, 'BE7060AAU', 'Lampung', 'MERCEDES BENZ', 'MFJ831827RJOO4092', '40095D0171440', '1.5', '1.5', '2.5', '2026-12-03', 5, '>15 hari keterlambatan', 5, '>15 hari keterlambatan', '2026-12-03', '2.0', '3.5', '2026-12-06 09:14:27', '2026-12-06 09:14:27'),
(2568, 350, 'PT. PUSPA JAYA TRANSPORT', 'Jl. Soekarno Hatta No. 3, Rajabasa, Bandar Lampung.', 0, NULL, 'BE7051AAU', 'Lampung', 'MERCEDES BENZ', 'MFJ831827RJ004097', '400959D0171419', '1.5', '1.5', '2.5', '2026-12-03', 5, '>15 hari keterlambatan', 5, '>15 hari keterlambatan', '2026-12-03', '2.0', '3.5', '2026-12-06 09:14:27', '2026-12-06 09:14:27'),
(2569, 350, 'PT. PUSPA JAYA TRANSPORT', 'Jl. Soekarno Hatta No. 3, Rajabasa, Bandar Lampung.', 0, NULL, 'BE7036AAU', 'Lampung', 'MERCEDES BENZ', 'MFJ831827RJ004098', '40095D0171424', '1.5', '1.5', '2.5', '2026-12-03', 5, '>15 hari keterlambatan', 5, '>15 hari keterlambatan', '2026-12-03', '2.0', '3.5', '2026-12-06 09:14:27', '2026-12-06 09:14:27'),
(2570, 350, 'PT. PUSPA JAYA TRANSPORT', 'Jl. Soekarno Hatta No. 3, Rajabasa, Bandar Lampung.', 0, NULL, 'BE7032AAU', 'Lampung', 'MERCEDES BENZ', 'MFJ831827RJ004091', '400959D0171911', '1.5', '1.5', '2.5', '2026-12-03', 5, '>15 hari keterlambatan', 5, '>15 hari keterlambatan', '2026-12-03', '2.0', '3.5', '2026-12-06 09:14:27', '2026-12-06 09:14:27'),
(2571, 350, 'PT. PUSPA JAYA TRANSPORT', 'Jl. Soekarno Hatta No. 3, Rajabasa, Bandar Lampung.', 0, NULL, 'BE7016AAU', 'Lampung', 'MERCEDES BENZ', 'MHL368100EJ000816', '906998U1109784', '1.5', '1.5', '2.5', '2026-12-03', 5, '>15 hari keterlambatan', 5, '>15 hari keterlambatan', '2026-12-03', '2.0', '3.5', '2026-12-06 09:14:27', '2026-12-06 09:14:27'),
(2572, 350, 'PT. PUSPA JAYA TRANSPORT', 'Jl. Soekarno Hatta No. 3, Rajabasa, Bandar Lampung.', 0, NULL, 'BE7040AAU', 'Lampung', 'MERCEDES BENZ', 'MHL368100EJ00815', '906998U1109788', '1.5', '1.5', '2.5', '2026-12-03', 5, '>15 hari keterlambatan', 5, '>15 hari keterlambatan', '2026-12-03', '2.0', '3.5', '2026-12-06 09:14:27', '2026-12-06 09:14:27'),
(2573, 350, 'PT. PUSPA JAYA TRANSPORT', 'Jl. Soekarno Hatta No. 3, Rajabasa, Bandar Lampung.', 0, NULL, 'BE7451AU', 'Lampung', 'MERCEDES BENZ', 'MHL368100KJ001870', '906998U1270438', '1.5', '1.5', '2.5', '2026-12-03', 5, '>15 hari keterlambatan', 5, '>15 hari keterlambatan', '2026-12-03', '2.0', '3.5', '2026-12-06 09:14:27', '2026-12-06 09:14:27'),
(2574, 350, 'PT. PUSPA JAYA TRANSPORT', 'Jl. Soekarno Hatta No. 3, Rajabasa, Bandar Lampung.', 0, NULL, 'BE7111AU', 'Lampung', 'MERCEDES BENZ', 'MFJ831540PJ002946', '400959D0156656', '1.5', '1.5', '2.5', '2026-12-03', 5, '>15 hari keterlambatan', 5, '>15 hari keterlambatan', '2026-12-03', '2.0', '3.5', '2026-12-06 09:14:27', '2026-12-06 09:14:27'),
(2575, 350, 'PT. PUSPA JAYA TRANSPORT', 'Jl. Soekarno Hatta No. 3, Rajabasa, Bandar Lampung.', 0, NULL, 'BE7274AU', 'Lampung', 'MERCEDES BENZ', 'MHL368100KJ001869', '906998U1270661', '1.5', '1.5', '2.5', '2026-12-03', 5, '>15 hari keterlambatan', 5, '>15 hari keterlambatan', '2026-12-03', '2.0', '3.5', '2026-12-06 09:14:27', '2026-12-06 09:14:27'),
(2576, 350, 'PT. PUSPA JAYA TRANSPORT', 'Jl. Soekarno Hatta No. 3, Rajabasa, Bandar Lampung.', 0, NULL, 'BE7776BU', 'Lampung', 'MERCEDES BENZ', 'MFJ831540RJ003620', '400959D0163075', '1.5', '1.5', '2.5', '2026-12-03', 5, '>15 hari keterlambatan', 5, '>15 hari keterlambatan', '2026-12-03', '2.0', '3.5', '2026-12-06 09:14:27', '2026-12-06 09:14:27'),
(2577, 350, 'PT. PUSPA JAYA TRANSPORT', 'Jl. Soekarno Hatta No. 3, Rajabasa, Bandar Lampung.', 0, NULL, 'BE7555BU', 'Lampung', 'MERCEDES BENZ', 'MFJ831540RJ003621', '400959D0163027', '1.5', '1.5', '2.5', '2026-12-03', 5, '>15 hari keterlambatan', 5, '>15 hari keterlambatan', '2026-12-03', '2.0', '3.5', '2026-12-06 09:14:27', '2026-12-06 09:14:27'),
(2578, 350, 'PT. PUSPA JAYA TRANSPORT', 'Jl. Soekarno Hatta No. 3, Rajabasa, Bandar Lampung.', 0, NULL, 'BE7217BU', 'Lampung', 'HINO', 'MJERN8JSKGJS12704', 'J08EVTJ11222', '1.5', '1.5', '2.5', '2026-12-03', 5, '>15 hari keterlambatan', 5, '>15 hari keterlambatan', '2026-12-03', '2.0', '3.5', '2026-12-06 09:14:27', '2026-12-06 09:14:27'),
(2579, 350, 'PT. PUSPA JAYA TRANSPORT', 'Jl. Soekarno Hatta No. 3, Rajabasa, Bandar Lampung.', 0, NULL, 'BE7628BU', 'Lampung', 'HINO', 'MJERN8JSKGJS12700', 'J08EUTJ11218', '1.5', '1.5', '2.5', '2026-12-03', 5, '>15 hari keterlambatan', 5, '>15 hari keterlambatan', '2026-12-03', '2.0', '3.5', '2026-12-06 09:14:27', '2026-12-06 09:14:27'),
(2580, 350, 'PT. PUSPA JAYA TRANSPORT', 'Jl. Soekarno Hatta No. 3, Rajabasa, Bandar Lampung.', 0, NULL, 'BE7014AAU', 'Lampung', 'MERCEDES BENZ', 'MHL368006FJ003252', '906998U1104372', '1.5', '1.5', '2.5', '2026-12-03', 5, '>15 hari keterlambatan', 5, '>15 hari keterlambatan', '2026-12-03', '2.0', '3.5', '2026-12-06 09:14:27', '2026-12-06 09:14:27'),
(2581, 350, 'PT. PUSPA JAYA TRANSPORT', 'Jl. Soekarno Hatta No. 3, Rajabasa, Bandar Lampung.', 0, NULL, 'BE7901AU', 'Lampung', 'MERCEDES BENZ', 'MHL368006GJ003423', '906998U1144815', '1.5', '1.5', '2.5', '2026-12-03', 5, '>15 hari keterlambatan', 5, '>15 hari keterlambatan', '2026-12-03', '2.0', '3.5', '2026-12-06 09:14:27', '2026-12-06 09:14:27'),
(2582, 350, 'PT. PUSPA JAYA TRANSPORT', 'Jl. Soekarno Hatta No. 3, Rajabasa, Bandar Lampung.', 0, NULL, 'BE7892AU', 'Lampung', 'MERCEDES BENZ', 'MHL368006GJ003426', '906998U1144812', '1.5', '1.5', '2.5', '2026-12-03', 5, '>15 hari keterlambatan', 5, '>15 hari keterlambatan', '2026-12-03', '2.0', '3.5', '2026-12-06 09:14:27', '2026-12-06 09:14:27'),
(2583, 350, 'PT. PUSPA JAYA TRANSPORT', 'Jl. Soekarno Hatta No. 3, Rajabasa, Bandar Lampung.', 0, NULL, 'BE7797CU', 'Lampung', 'MERCEDES BENZ', 'MHL368006AJ000696', '924913U0872299', '1.5', '1.5', '2.5', '2026-12-03', 5, '>15 hari keterlambatan', 5, '>15 hari keterlambatan', '2026-12-03', '2.0', '3.5', '2026-12-06 09:14:27', '2026-12-06 09:14:27'),
(2584, 350, 'PT. PUSPA JAYA TRANSPORT', 'Jl. Soekarno Hatta No. 3, Rajabasa, Bandar Lampung.', 0, NULL, 'BE7757CU', 'Lampung', 'MERCEDES BENZ', 'MHL368006AJ000497', '924913U0863834', '1.5', '1.5', '2.5', '2026-12-03', 5, '>15 hari keterlambatan', 5, '>15 hari keterlambatan', '2026-12-03', '2.0', '3.5', '2026-12-06 09:14:27', '2026-12-06 09:14:27'),
(2585, 350, 'PT. PUSPA JAYA TRANSPORT', 'Jl. Soekarno Hatta No. 3, Rajabasa, Bandar Lampung.', 0, NULL, 'BE7042AAU', 'Lampung', 'MERCEDES BENZ', 'MHL368006FJ003253', '906998U1104606', '1.5', '1.5', '2.5', '2026-12-03', 5, '>15 hari keterlambatan', 5, '>15 hari keterlambatan', '2026-12-03', '2.0', '3.5', '2026-12-06 09:14:27', '2026-12-06 09:14:27'),
(2586, 350, 'PT. PUSPA JAYA TRANSPORT', 'Jl. Soekarno Hatta No. 3, Rajabasa, Bandar Lampung.', 0, NULL, 'BE7254CU', 'Lampung', 'MERCEDES BENZ', 'MHL368006AJ000498', '924913U0863849', '1.5', '1.5', '2.5', '2026-12-03', 5, '>15 hari keterlambatan', 5, '>15 hari keterlambatan', '2026-12-03', '2.0', '3.5', '2026-12-06 09:14:27', '2026-12-06 09:14:27'),
(2587, 350, 'PT. PUSPA JAYA TRANSPORT', 'Jl. Soekarno Hatta No. 3, Rajabasa, Bandar Lampung.', 0, NULL, 'BE7280CU', 'Lampung', 'MERCEDES BENZ', 'MHL368006AJ000500', '9249133U0863657', '1.5', '1.5', '2.5', '2026-12-03', 5, '>15 hari keterlambatan', 5, '>15 hari keterlambatan', '2026-12-03', '2.0', '3.5', '2026-12-06 09:14:27', '2026-12-06 09:14:27'),
(2588, 350, 'PT. PUSPA JAYA TRANSPORT', 'Jl. Soekarno Hatta No. 3, Rajabasa, Bandar Lampung.', 0, NULL, 'BE7522CU', 'Lampung', 'MERCEDES BENZ', 'MHL368006BJ001860', '906998UO935528', '1.5', '1.5', '2.5', '2026-12-03', 5, '>15 hari keterlambatan', 5, '>15 hari keterlambatan', '2026-12-03', '2.0', '3.5', '2026-12-06 09:14:27', '2026-12-06 09:14:27'),
(2589, 350, 'PT. PUSPA JAYA TRANSPORT', 'Jl. Soekarno Hatta No. 3, Rajabasa, Bandar Lampung.', 0, NULL, 'BE7400CU', 'Lampung', 'MERCEDES BENZ', 'MHL368006BJ001861', '906998U0936752', '1.5', '1.5', '2.5', '2026-12-03', 5, '>15 hari keterlambatan', 5, '>15 hari keterlambatan', '2026-12-03', '2.0', '3.5', '2026-12-06 09:14:27', '2026-12-06 09:14:27'),
(2590, 350, 'PT. PUSPA JAYA TRANSPORT', 'Jl. Soekarno Hatta No. 3, Rajabasa, Bandar Lampung.', 0, NULL, 'BE7089AAU', 'Lampung', 'MERCEDES BENZ', 'MFJ831540SJ004672', '400959D0191723', '1.5', '1.5', '2.5', '2026-12-03', 5, '>15 hari keterlambatan', 5, '>15 hari keterlambatan', '2026-12-03', '2.0', '3.5', '2026-12-06 09:14:27', '2026-12-06 09:14:27'),
(2591, 350, 'PT. PUSPA JAYA TRANSPORT', 'Jl. Soekarno Hatta No. 3, Rajabasa, Bandar Lampung.', 0, NULL, 'BE7092AAU', 'Lampung', 'MERCEDES BENZ', 'MFJ831540SJ004647', '400959D0191147', '1.5', '1.5', '2.5', '2026-12-03', 5, '>15 hari keterlambatan', 5, '>15 hari keterlambatan', '2026-12-03', '2.0', '3.5', '2026-12-06 09:14:27', '2026-12-06 09:14:27'),
(2592, 350, 'PT. PUSPA JAYA TRANSPORT', 'Jl. Soekarno Hatta No. 3, Rajabasa, Bandar Lampung.', 0, NULL, 'BE7129CU', 'Lampung', 'HINO', 'MJERK8JSKEJN16588', 'J08EUFJ63272', '1.5', '1.5', '2.5', '2026-12-03', 5, '>15 hari keterlambatan', 5, '>15 hari keterlambatan', '2026-12-03', '2.0', '3.5', '2026-12-06 09:14:27', '2026-12-06 09:14:27'),
(2593, 350, 'PT. PUSPA JAYA TRANSPORT', 'Jl. Soekarno Hatta No. 3, Rajabasa, Bandar Lampung.', 0, NULL, 'BE7974BU', 'Lampung', 'HINO', 'MJERK8JSKEJN16800', 'J08EUFJ64492', '1.5', '1.5', '2.5', '2026-12-03', 5, '>15 hari keterlambatan', 5, '>15 hari keterlambatan', '2026-12-03', '2.0', '3.5', '2026-12-06 09:14:27', '2026-12-06 09:14:27'),
(2594, 350, 'PT. PUSPA JAYA TRANSPORT', 'Jl. Soekarno Hatta No. 3, Rajabasa, Bandar Lampung.', 0, NULL, 'BE7069CU', 'Lampung', 'MERCEDES BENZ', 'MHL36800641001120', '90699U0903799', '1.5', '1.5', '2.5', '2026-12-03', 5, '>15 hari keterlambatan', 5, '>15 hari keterlambatan', '2026-12-03', '2.0', '3.5', '2026-12-06 09:14:27', '2026-12-06 09:14:27'),
(2595, 350, 'PT. PUSPA JAYA TRANSPORT', 'Jl. Soekarno Hatta No. 3, Rajabasa, Bandar Lampung.', 0, NULL, 'BE7536CU', 'Lampung', 'MERCEDES BENZ', 'MHL368006BJ001634', '906998U0925782', '1.5', '1.5', '2.5', '2026-12-03', 5, '>15 hari keterlambatan', 5, '>15 hari keterlambatan', '2026-12-03', '2.0', '3.5', '2026-12-06 09:14:27', '2026-12-06 09:14:27'),
(2596, 351, 'PT. KURNIAWAN SIDIQ TRANS', 'Jl. Padat Karya Sinar Harapan Lk Ii Rt/rw.010/ Kel. Rajabasa Jaya Kec. Rajabasa Bandar Lampung.', 4, NULL, 'BE7958BU', 'Lampung', 'MITSUBISHI', 'MHMFE84PBBJOO3421', '4D34TG89646', '1.0', '1.5', '2.5', '2026-12-03', 5, '>15 hari keterlambatan', 5, '>15 hari keterlambatan', '2026-12-03', '0.0', '2.5', '2026-12-06 09:14:27', '2026-12-06 09:14:27'),
(2597, 351, 'PT. KURNIAWAN SIDIQ TRANS', 'Jl. Padat Karya Sinar Harapan Lk Ii Rt/rw.010/ Kel. Rajabasa Jaya Kec. Rajabasa Bandar Lampung.', 4, NULL, 'BE7010AAU', 'Lampung', 'MERCEDES BENZ', 'WFJ831540RJ003783', '400959D0165780', '1.5', '1.5', '2.5', '2026-12-03', 5, '>15 hari keterlambatan', 5, '>15 hari keterlambatan', '2026-12-03', '0.0', '2.5', '2026-12-06 09:14:27', '2026-12-06 09:14:27'),
(2598, 351, 'PT. KURNIAWAN SIDIQ TRANS', 'Jl. Padat Karya Sinar Harapan Lk Ii Rt/rw.010/ Kel. Rajabasa Jaya Kec. Rajabasa Bandar Lampung.', 4, NULL, 'BE7061BU', 'Lampung', 'MERCEDES BENZ', 'MIIL368100KJ001606', '906998U1249445', '1.5', '1.5', '2.5', '2026-12-03', 5, '>15 hari keterlambatan', 5, '>15 hari keterlambatan', '2026-12-03', '0.0', '2.5', '2026-12-06 09:14:27', '2026-12-06 09:14:27'),
(2599, 351, 'PT. KURNIAWAN SIDIQ TRANS', 'Jl. Padat Karya Sinar Harapan Lk Ii Rt/rw.010/ Kel. Rajabasa Jaya Kec. Rajabasa Bandar Lampung.', 4, NULL, 'BE7799CU', 'Lampung', 'MERCEDES BENZ', 'MIIL368006BJ001427', '906998U0917891', '1.5', '1.5', '2.5', '2026-12-03', 5, '>15 hari keterlambatan', 5, '>15 hari keterlambatan', '2026-12-03', '0.0', '2.5', '2026-12-06 09:14:27', '2026-12-06 09:14:27'),
(2600, 351, 'PT. KURNIAWAN SIDIQ TRANS', 'Jl. Padat Karya Sinar Harapan Lk Ii Rt/rw.010/ Kel. Rajabasa Jaya Kec. Rajabasa Bandar Lampung.', 4, NULL, 'BE7444CU', 'Lampung', 'MITSUBISHI', 'MHMFE84PBCJ004348', '4D34TH59670', '1.0', '1.5', '2.5', '2026-12-03', 5, '>15 hari keterlambatan', 5, '>15 hari keterlambatan', '2026-12-03', '0.0', '2.5', '2026-12-06 09:14:27', '2026-12-06 09:14:27'),
(2601, 351, 'PT. KURNIAWAN SIDIQ TRANS', 'Jl. Padat Karya Sinar Harapan Lk Ii Rt/rw.010/ Kel. Rajabasa Jaya Kec. Rajabasa Bandar Lampung.', 4, NULL, 'BE7594AU', 'Lampung', 'HYUNDAI', 'MJTHP1DBR7J500296', 'D4DB7319201', '1.0', '1.5', '2.5', '2026-12-03', 5, '>15 hari keterlambatan', 5, '>15 hari keterlambatan', '2026-12-03', '0.0', '2.5', '2026-12-06 09:14:27', '2026-12-06 09:14:27'),
(2602, 351, 'PT. KURNIAWAN SIDIQ TRANS', 'Jl. Padat Karya Sinar Harapan Lk Ii Rt/rw.010/ Kel. Rajabasa Jaya Kec. Rajabasa Bandar Lampung.', 4, NULL, 'BE7711AU', 'Lampung', 'MITSUBISHI', 'MHMFE84PBAJ002469', '4D34TFX9270', '1.0', '1.5', '2.5', '2026-12-03', 5, '>15 hari keterlambatan', 5, '>15 hari keterlambatan', '2026-12-03', '0.0', '2.5', '2026-12-06 09:14:27', '2026-12-06 09:14:27'),
(2603, 351, 'PT. KURNIAWAN SIDIQ TRANS', 'Jl. Padat Karya Sinar Harapan Lk Ii Rt/rw.010/ Kel. Rajabasa Jaya Kec. Rajabasa Bandar Lampung.', 4, NULL, 'BE7333CU', 'Lampung', 'MERCEDES BENZ', 'MHL3821238J011943', '906918U0782887', '1.5', '1.5', '2.5', '2026-12-03', 5, '>15 hari keterlambatan', 5, '>15 hari keterlambatan', '2026-12-03', '0.0', '2.5', '2026-12-06 09:14:27', '2026-12-06 09:14:27'),
(2604, 351, 'PT. KURNIAWAN SIDIQ TRANS', 'Jl. Padat Karya Sinar Harapan Lk Ii Rt/rw.010/ Kel. Rajabasa Jaya Kec. Rajabasa Bandar Lampung.', 4, NULL, 'BE7733CU', 'Lampung', 'MERCEDES BENZ', 'MHL368006BJ001428', '906998U0918006', '1.5', '1.5', '2.5', '2026-12-03', 5, '>15 hari keterlambatan', 5, '>15 hari keterlambatan', '2026-12-03', '0.0', '2.5', '2026-12-06 09:14:27', '2026-12-06 09:14:27'),
(2605, 355, 'PT. GUMARANG JAYA BERSAMA', 'Jalan Zainal Abidin Pagar Alam No. 99 Rt 003 Lk I Labuhan Ratu Kota Bandar Lampung.', 4, NULL, 'BE7677CU', 'Lampung', 'HINO', 'MJEZCP5F6P9500243', 'N04CWKJ10776', '1.0', '1.5', '1.0', '2026-12-03', 5, '>15 hari keterlambatan', 5, '>15 hari keterlambatan', '2026-12-03', '4.0', '4.0', '2026-12-06 09:14:27', '2026-12-06 09:14:27'),
(2606, 356, 'PT. SINGA RAJA PUTRA INDAH', 'Dusun Banjar Tengah Rt.006 Rw 002 Desa/kel Sakti Buana Kec. Seputih Banyak Kab. Lampung Tengah.', 4, NULL, 'BE7842G', 'Lampung', 'HINO', 'MJERK8JSKIJN22970', 'J08EUFR12625', '1.5', '1.5', '2.5', '2026-12-03', 5, '>15 hari keterlambatan', 5, '>15 hari keterlambatan', '2026-12-03', '0.0', '3.0', '2026-12-06 09:14:27', '2026-12-06 09:14:27'),
(2607, 356, 'PT. SINGA RAJA PUTRA INDAH', 'Dusun Banjar Tengah Rt.006 Rw 002 Desa/kel Sakti Buana Kec. Seputih Banyak Kab. Lampung Tengah.', 4, NULL, 'BE7065IU', 'Lampung', 'HINO', 'MJERK8JSKJJN20699', 'J08EUFJ90177', '1.5', '1.5', '2.5', '2026-12-03', 5, '>15 hari keterlambatan', 5, '>15 hari keterlambatan', '2026-12-03', '0.0', '3.0', '2026-12-06 09:14:27', '2026-12-06 09:14:27'),
(2608, 356, 'PT. SINGA RAJA PUTRA INDAH', 'Dusun Banjar Tengah Rt.006 Rw 002 Desa/kel Sakti Buana Kec. Seputih Banyak Kab. Lampung Tengah.', 4, NULL, 'BE7437G', 'Lampung', 'HINO', 'MJIRK8JSKDJN15945', 'J081UIJ534GI', '1.5', '1.5', '2.5', '2026-12-03', 5, '>15 hari keterlambatan', 5, '>15 hari keterlambatan', '2026-12-03', '0.0', '3.0', '2026-12-06 09:14:27', '2026-12-06 09:14:27'),
(2609, 356, 'PT. SINGA RAJA PUTRA INDAH', 'Dusun Banjar Tengah Rt.006 Rw 002 Desa/kel Sakti Buana Kec. Seputih Banyak Kab. Lampung Tengah.', 4, NULL, 'BE7310G', 'Lampung', 'HINO', 'MJERK8JSKDJN-15294', 'J08EUFJ-50374', '1.5', '1.5', '2.5', '2026-12-03', 5, '>15 hari keterlambatan', 5, '>15 hari keterlambatan', '2026-12-03', '0.0', '3.0', '2026-12-06 09:14:27', '2026-12-06 09:14:27'),
(2610, 356, 'PT. SINGA RAJA PUTRA INDAH', 'Dusun Banjar Tengah Rt.006 Rw 002 Desa/kel Sakti Buana Kec. Seputih Banyak Kab. Lampung Tengah.', 4, NULL, 'BE7262G', 'Lampung', 'HINO', 'MJERK8JSKAJN134641', 'J08EUFJ28714', '1.5', '1.5', '2.5', '2026-12-03', 5, '>15 hari keterlambatan', 5, '>15 hari keterlambatan', '2026-12-03', '0.0', '3.0', '2026-12-06 09:14:27', '2026-12-06 09:14:27'),
(2611, 356, 'PT. SINGA RAJA PUTRA INDAH', 'Dusun Banjar Tengah Rt.006 Rw 002 Desa/kel Sakti Buana Kec. Seputih Banyak Kab. Lampung Tengah.', 4, NULL, 'BE7049IU', 'Lampung', 'HINO', 'MJERK8JSKDJN15761', 'J08EUFJ52725', '1.5', '1.5', '2.5', '2026-12-03', 5, '>15 hari keterlambatan', 5, '>15 hari keterlambatan', '2026-12-03', '0.0', '3.0', '2026-12-06 09:14:27', '2026-12-06 09:14:27'),
(2612, 356, 'PT. SINGA RAJA PUTRA INDAH', 'Dusun Banjar Tengah Rt.006 Rw 002 Desa/kel Sakti Buana Kec. Seputih Banyak Kab. Lampung Tengah.', 4, NULL, 'AB7060ZR', 'Lampung', 'HINO', NULL, NULL, '1.5', '1.5', '2.5', '2026-12-03', 5, '>15 hari keterlambatan', 5, '>15 hari keterlambatan', '2026-12-03', '4.0', '4.0', '2026-12-06 09:14:27', '2026-12-06 09:14:27'),
(2613, 357, 'PERUM DAMRI CABANG BANDAR LAMPUNG', 'Jl Kapt. Abdul Haq No. 28 Kel. Rajabasa Kec. Rajabasa Kota Bandar Lampung.', 4, NULL, 'BE7570BU', 'Lampung', 'MERCEDES BENZ', 'MHL368100KJ001511', '906998U1243321', '1.5', '1.5', '2.5', '2026-12-05', 5, '>15 hari keterlambatan', 5, '>15 hari keterlambatan', '2026-12-05', '0.0', '3.5', '2026-12-06 09:14:27', '2026-12-06 09:14:27'),
(2614, 357, 'PERUM DAMRI CABANG BANDAR LAMPUNG', 'Jl Kapt. Abdul Haq No. 28 Kel. Rajabasa Kec. Rajabasa Kota Bandar Lampung.', 4, NULL, 'BE7093BU', 'Lampung', 'MERCEDES BENZ', 'MHL368100DJ000570', '906998U1035195', '1.5', '1.5', '2.5', '2026-12-05', 5, '>15 hari keterlambatan', 5, '>15 hari keterlambatan', '2026-12-05', '0.0', '3.5', '2026-12-06 09:14:27', '2026-12-06 09:14:27'),
(2615, 357, 'PERUM DAMRI CABANG BANDAR LAMPUNG', 'Jl Kapt. Abdul Haq No. 28 Kel. Rajabasa Kec. Rajabasa Kota Bandar Lampung.', 4, NULL, 'BE7196BU', 'Lampung', 'MERCEDES BENZ', 'MHL368100DJ000572', '906998U1035208', '1.5', '1.5', '2.5', '2026-12-05', 5, '>15 hari keterlambatan', 5, '>15 hari keterlambatan', '2026-12-05', '0.0', '3.5', '2026-12-06 09:14:27', '2026-12-06 09:14:27'),
(2616, 357, 'PERUM DAMRI CABANG BANDAR LAMPUNG', 'Jl Kapt. Abdul Haq No. 28 Kel. Rajabasa Kec. Rajabasa Kota Bandar Lampung.', 4, NULL, 'BE7654CU', 'Lampung', 'MERCEDES BENZ', 'MHL368100EJ000717', '906998U1056181', '1.5', '1.5', '2.5', '2026-12-05', 5, '>15 hari keterlambatan', 5, '>15 hari keterlambatan', '2026-12-05', '0.0', '3.5', '2026-12-06 09:14:27', '2026-12-06 09:14:27'),
(2617, 357, 'PERUM DAMRI CABANG BANDAR LAMPUNG', 'Jl Kapt. Abdul Haq No. 28 Kel. Rajabasa Kec. Rajabasa Kota Bandar Lampung.', 4, NULL, 'BE7062AAU', 'Lampung', 'MERCEDES BENZ', 'MHL368100EJ000719', '906998U1085716', '1.5', '1.5', '2.5', '2026-12-05', 5, '>15 hari keterlambatan', 5, '>15 hari keterlambatan', '2026-12-05', '0.0', '3.5', '2026-12-06 09:14:27', '2026-12-06 09:14:27'),
(2618, 357, 'PERUM DAMRI CABANG BANDAR LAMPUNG', 'Jl Kapt. Abdul Haq No. 28 Kel. Rajabasa Kec. Rajabasa Kota Bandar Lampung.', 4, NULL, 'BE7406CU', 'Lampung', 'MERCEDES BENZ', 'MHL368100EJ000720', '906998U1056658', '1.5', '1.5', '2.5', '2026-12-05', 5, '>15 hari keterlambatan', 5, '>15 hari keterlambatan', '2026-12-05', '0.0', '3.5', '2026-12-06 09:14:27', '2026-12-06 09:14:27'),
(2619, 357, 'PERUM DAMRI CABANG BANDAR LAMPUNG', 'Jl Kapt. Abdul Haq No. 28 Kel. Rajabasa Kec. Rajabasa Kota Bandar Lampung.', 4, NULL, 'BE7766AU', 'Lampung', 'MERCEDES BENZ', 'MJERK8JKEJN16811', 'J08EUFJ64569', '1.5', '1.5', '2.5', '2026-12-05', 5, '>15 hari keterlambatan', 5, '>15 hari keterlambatan', '2026-12-05', '0.0', '3.5', '2026-12-06 09:14:27', '2026-12-06 09:14:27'),
(2620, 357, 'PERUM DAMRI CABANG BANDAR LAMPUNG', 'Jl Kapt. Abdul Haq No. 28 Kel. Rajabasa Kec. Rajabasa Kota Bandar Lampung.', 4, NULL, 'BE7091AU', 'Lampung', 'MERCEDES BENZ', 'MHL368006CJ002075', '906998U0961186', '1.5', '1.5', '2.5', '2026-12-05', 5, '>15 hari keterlambatan', 5, '>15 hari keterlambatan', '2026-12-05', '0.0', '3.5', '2026-12-06 09:14:27', '2026-12-06 09:14:27'),
(2621, 357, 'PERUM DAMRI CABANG BANDAR LAMPUNG', 'Jl Kapt. Abdul Haq No. 28 Kel. Rajabasa Kec. Rajabasa Kota Bandar Lampung.', 4, NULL, 'BE7788CU', 'Lampung', 'HINO', 'MJERK8JKEJN16794', 'J08EUFJ64456', '1.5', '1.5', '2.5', '2026-12-05', 5, '>15 hari keterlambatan', 5, '>15 hari keterlambatan', '2026-12-05', '0.0', '3.5', '2026-12-06 09:14:27', '2026-12-06 09:14:27'),
(2622, 357, 'PERUM DAMRI CABANG BANDAR LAMPUNG', 'Jl Kapt. Abdul Haq No. 28 Kel. Rajabasa Kec. Rajabasa Kota Bandar Lampung.', 4, NULL, 'BE7799BU', 'Lampung', 'HINO', 'MJERK8JKEJN16987', 'J08EUFJ65453', '1.5', '1.5', '2.5', '2026-12-05', 5, '>15 hari keterlambatan', 5, '>15 hari keterlambatan', '2026-12-05', '0.0', '3.5', '2026-12-06 09:14:27', '2026-12-06 09:14:27'),
(2623, 357, 'PERUM DAMRI CABANG BANDAR LAMPUNG', 'Jl Kapt. Abdul Haq No. 28 Kel. Rajabasa Kec. Rajabasa Kota Bandar Lampung.', 4, NULL, 'BE7766BU', 'Lampung', 'HINO', 'MJERK8JKEJN16795', 'J08EUFJ64457', '1.5', '1.5', '2.5', '2026-12-05', 5, '>15 hari keterlambatan', 5, '>15 hari keterlambatan', '2026-12-05', '0.0', '3.5', '2026-12-06 09:14:27', '2026-12-06 09:14:27'),
(2624, 357, 'PERUM DAMRI CABANG BANDAR LAMPUNG', 'Jl Kapt. Abdul Haq No. 28 Kel. Rajabasa Kec. Rajabasa Kota Bandar Lampung.', 4, NULL, 'BE7779AU', 'Lampung', 'HINO', 'MJERK8JKEJN16806', 'J08EUFJ64534', '1.5', '1.5', '2.5', '2026-12-05', 5, '>15 hari keterlambatan', 5, '>15 hari keterlambatan', '2026-12-05', '0.0', '3.5', '2026-12-06 09:14:27', '2026-12-06 09:14:27'),
(2625, 357, 'PERUM DAMRI CABANG BANDAR LAMPUNG', 'Jl Kapt. Abdul Haq No. 28 Kel. Rajabasa Kec. Rajabasa Kota Bandar Lampung.', 4, NULL, 'BE7239CU', 'Lampung', 'MERCEDES BENZ', 'MHL368006CJ002073', '906998U0960590', '1.5', '1.5', '2.5', '2026-12-05', 5, '>15 hari keterlambatan', 5, '>15 hari keterlambatan', '2026-12-05', '0.0', '3.5', '2026-12-06 09:14:27', '2026-12-06 09:14:27'),
(2626, 357, 'PERUM DAMRI CABANG BANDAR LAMPUNG', 'Jl Kapt. Abdul Haq No. 28 Kel. Rajabasa Kec. Rajabasa Kota Bandar Lampung.', 4, NULL, 'BE7832BU', 'Lampung', 'MERCEDES BENZ', 'MHL368006CJ002077', '906998U0960981', '1.5', '1.5', '2.5', '2026-12-05', 5, '>15 hari keterlambatan', 5, '>15 hari keterlambatan', '2026-12-05', '0.0', '3.5', '2026-12-06 09:14:27', '2026-12-06 09:14:27'),
(2627, 357, 'PERUM DAMRI CABANG BANDAR LAMPUNG', 'Jl Kapt. Abdul Haq No. 28 Kel. Rajabasa Kec. Rajabasa Kota Bandar Lampung.', 4, NULL, 'BE7336CU', 'Lampung', 'MERCEDES BENZ', 'MHL368006CJ002107', '906998U0961625', '1.5', '1.5', '2.5', '2026-12-05', 5, '>15 hari keterlambatan', 5, '>15 hari keterlambatan', '2026-12-05', '0.0', '3.5', '2026-12-06 09:14:27', '2026-12-06 09:14:27'),
(2628, 357, 'PERUM DAMRI CABANG BANDAR LAMPUNG', 'Jl Kapt. Abdul Haq No. 28 Kel. Rajabasa Kec. Rajabasa Kota Bandar Lampung.', 4, NULL, 'BE7264AU', 'Lampung', 'MERCEDES BENZ', 'MHL3831236J011445', '906918U0655177', '1.5', '1.5', '2.5', '2026-12-05', 5, '>15 hari keterlambatan', 5, '>15 hari keterlambatan', '2026-12-05', '0.0', '3.5', '2026-12-06 09:14:27', '2026-12-06 09:14:27'),
(2629, 357, 'PERUM DAMRI CABANG BANDAR LAMPUNG', 'Jl Kapt. Abdul Haq No. 28 Kel. Rajabasa Kec. Rajabasa Kota Bandar Lampung.', 4, NULL, 'BE7216BU', 'Lampung', 'MERCEDES BENZ', 'MHL368100EJ000718', '906998U1055850', '1.5', '1.5', '2.5', '2026-12-05', 5, '>15 hari keterlambatan', 5, '>15 hari keterlambatan', '2026-12-05', '0.0', '3.5', '2026-12-06 09:14:27', '2026-12-06 09:14:27'),
(2630, 357, 'PERUM DAMRI CABANG BANDAR LAMPUNG', 'Jl Kapt. Abdul Haq No. 28 Kel. Rajabasa Kec. Rajabasa Kota Bandar Lampung.', 4, NULL, 'BE7160BU', 'Lampung', 'MERCEDES BENZ', 'MHL368100EJ000721', '906998U1054546', '1.5', '1.5', '2.5', '2026-12-05', 5, '>15 hari keterlambatan', 5, '>15 hari keterlambatan', '2026-12-05', '0.0', '3.5', '2026-12-06 09:14:27', '2026-12-06 09:14:27'),
(2631, 357, 'PERUM DAMRI CABANG BANDAR LAMPUNG', 'Jl Kapt. Abdul Haq No. 28 Kel. Rajabasa Kec. Rajabasa Kota Bandar Lampung.', 4, NULL, 'BE7090AAU', 'Lampung', 'MERCEDES BENZ', 'MHL368100EJ000722', '906998U1084547', '1.5', '1.5', '2.5', '2026-12-05', 5, '>15 hari keterlambatan', 5, '>15 hari keterlambatan', '2026-12-05', '0.0', '3.5', '2026-12-06 09:14:27', '2026-12-06 09:14:27'),
(2632, 357, 'PERUM DAMRI CABANG BANDAR LAMPUNG', 'Jl Kapt. Abdul Haq No. 28 Kel. Rajabasa Kec. Rajabasa Kota Bandar Lampung.', 4, NULL, 'BE7352CU', 'Lampung', 'MERCEDES BENZ', 'MHL368100EJ000724', '906998U1054548', '1.5', '1.5', '2.5', '2026-12-05', 5, '>15 hari keterlambatan', 5, '>15 hari keterlambatan', '2026-12-05', '0.0', '3.5', '2026-12-06 09:14:27', '2026-12-06 09:14:27'),
(2633, 357, 'PERUM DAMRI CABANG BANDAR LAMPUNG', 'Jl Kapt. Abdul Haq No. 28 Kel. Rajabasa Kec. Rajabasa Kota Bandar Lampung.', 4, NULL, 'BE7870AU', 'Lampung', 'MERCEDES BENZ', 'MHL3831236J011476', '906918U0661998', '1.5', '1.5', '2.5', '2026-12-05', 5, '>15 hari keterlambatan', 5, '>15 hari keterlambatan', '2026-12-05', '0.0', '3.5', '2026-12-06 09:14:27', '2026-12-06 09:14:27'),
(2634, 357, 'PERUM DAMRI CABANG BANDAR LAMPUNG', 'Jl Kapt. Abdul Haq No. 28 Kel. Rajabasa Kec. Rajabasa Kota Bandar Lampung.', 4, NULL, 'BE7163BU', 'Lampung', 'MERCEDES BENZ', 'MHL368100DJ000569', '906998U1034992', '1.5', '1.5', '2.5', '2026-12-05', 5, '>15 hari keterlambatan', 5, '>15 hari keterlambatan', '2026-12-05', '0.0', '3.5', '2026-12-06 09:14:27', '2026-12-06 09:14:27'),
(2635, 357, 'PERUM DAMRI CABANG BANDAR LAMPUNG', 'Jl Kapt. Abdul Haq No. 28 Kel. Rajabasa Kec. Rajabasa Kota Bandar Lampung.', 4, NULL, 'B7091FGB', 'Lampung', 'HINO', 'MJERM8JSLPJQ10730', 'J08EWDJ32606', '1.5', '1.5', '2.5', '2026-12-05', 5, '>15 hari keterlambatan', 5, '>15 hari keterlambatan', '2026-12-05', '0.0', '3.5', '2026-12-06 09:14:27', '2026-12-06 09:14:27'),
(2636, 357, 'PERUM DAMRI CABANG BANDAR LAMPUNG', 'Jl Kapt. Abdul Haq No. 28 Kel. Rajabasa Kec. Rajabasa Kota Bandar Lampung.', 4, NULL, 'B7074FGB', 'Lampung', 'HINO', 'MJERM8JSLPJQ10591', 'J08EWDJ31567', '1.5', '1.5', '2.5', '2026-12-05', 5, '>15 hari keterlambatan', 5, '>15 hari keterlambatan', '2026-12-05', '0.0', '3.5', '2026-12-06 09:14:27', '2026-12-06 09:14:27'),
(2637, 357, 'PERUM DAMRI CABANG BANDAR LAMPUNG', 'Jl Kapt. Abdul Haq No. 28 Kel. Rajabasa Kec. Rajabasa Kota Bandar Lampung.', 4, NULL, 'B7084FGB', 'Lampung', 'HINO', 'MJERM8JSLPJQ10721', 'J08EWDJ32558', '1.5', '1.5', '2.5', '2026-12-05', 5, '>15 hari keterlambatan', 5, '>15 hari keterlambatan', '2026-12-05', '0.0', '3.5', '2026-12-06 09:14:27', '2026-12-06 09:14:27'),
(2638, 357, 'PERUM DAMRI CABANG BANDAR LAMPUNG', 'Jl Kapt. Abdul Haq No. 28 Kel. Rajabasa Kec. Rajabasa Kota Bandar Lampung.', 4, NULL, 'B7090FGB', 'Lampung', 'HINO', 'MJERM8JSLPJQ10741', 'J08EWDJ32694', '1.5', '1.5', '2.5', '2026-12-05', 5, '>15 hari keterlambatan', 5, '>15 hari keterlambatan', '2026-12-05', '0.0', '3.5', '2026-12-06 09:14:27', '2026-12-06 09:14:27'),
(2639, 357, 'PERUM DAMRI CABANG BANDAR LAMPUNG', 'Jl Kapt. Abdul Haq No. 28 Kel. Rajabasa Kec. Rajabasa Kota Bandar Lampung.', 4, NULL, 'B7088FGB', 'Lampung', 'HINO', 'MJERM8JSLPJQ10724', 'J08EWDJ32600', '1.5', '1.5', '2.5', '2026-12-05', 5, '>15 hari keterlambatan', 5, '>15 hari keterlambatan', '2026-12-05', '0.0', '3.5', '2026-12-06 09:14:27', '2026-12-06 09:14:27'),
(2640, 357, 'PERUM DAMRI CABANG BANDAR LAMPUNG', 'Jl Kapt. Abdul Haq No. 28 Kel. Rajabasa Kec. Rajabasa Kota Bandar Lampung.', 4, NULL, 'B7077FGB', 'Lampung', 'HINO', 'MJERM8JSLPJQ10653', 'J08EWDJ32166', '1.5', '1.5', '2.5', '2026-12-05', 5, '>15 hari keterlambatan', 5, '>15 hari keterlambatan', '2026-12-05', '0.0', '3.5', '2026-12-06 09:14:27', '2026-12-06 09:14:27'),
(2641, 357, 'PERUM DAMRI CABANG BANDAR LAMPUNG', 'Jl Kapt. Abdul Haq No. 28 Kel. Rajabasa Kec. Rajabasa Kota Bandar Lampung.', 4, NULL, 'B7102FGB', 'Lampung', 'HINO', 'MJERM8JSLRJQ10887', 'J08EWDJ33577', '1.5', '1.5', '2.5', '2026-12-05', 5, '>15 hari keterlambatan', 5, '>15 hari keterlambatan', '2026-12-05', '0.0', '3.5', '2026-12-06 09:14:27', '2026-12-06 09:14:27'),
(2642, 357, 'PERUM DAMRI CABANG BANDAR LAMPUNG', 'Jl Kapt. Abdul Haq No. 28 Kel. Rajabasa Kec. Rajabasa Kota Bandar Lampung.', 4, NULL, 'B7093FGB', 'Lampung', 'HINO', 'MJERM8JSLPJQ10727', 'J08EWDJ32603', '1.5', '1.5', '2.5', '2026-12-05', 5, '>15 hari keterlambatan', 5, '>15 hari keterlambatan', '2026-12-05', '0.0', '3.5', '2026-12-06 09:14:27', '2026-12-06 09:14:27'),
(2643, 357, 'PERUM DAMRI CABANG BANDAR LAMPUNG', 'Jl Kapt. Abdul Haq No. 28 Kel. Rajabasa Kec. Rajabasa Kota Bandar Lampung.', 4, NULL, 'B7072FGB', 'Lampung', 'HINO', 'MJERM8JSLPJQ10588', 'J08EWDJ31564', '1.5', '1.5', '2.5', '2026-12-05', 5, '>15 hari keterlambatan', 5, '>15 hari keterlambatan', '2026-12-05', '0.0', '3.5', '2026-12-06 09:14:27', '2026-12-06 09:14:27'),
(2644, 357, 'PERUM DAMRI CABANG BANDAR LAMPUNG', 'Jl Kapt. Abdul Haq No. 28 Kel. Rajabasa Kec. Rajabasa Kota Bandar Lampung.', 4, NULL, 'B7081FGB', 'Lampung', 'HINO', 'MJERM8JSLPJQ10661', 'J08EWDJ32205', '1.5', '1.5', '2.5', '2026-12-05', 5, '>15 hari keterlambatan', 5, '>15 hari keterlambatan', '2026-12-05', '0.0', '3.5', '2026-12-06 09:14:27', '2026-12-06 09:14:27'),
(2645, 357, 'PERUM DAMRI CABANG BANDAR LAMPUNG', 'Jl Kapt. Abdul Haq No. 28 Kel. Rajabasa Kec. Rajabasa Kota Bandar Lampung.', 4, NULL, 'B7082FGB', 'Lampung', 'HINO', 'MJERM8JSLPJQ10646', 'J08EWDJ32127', '1.5', '1.5', '2.5', '2026-12-05', 5, '>15 hari keterlambatan', 5, '>15 hari keterlambatan', '2026-12-05', '0.0', '3.5', '2026-12-06 09:14:27', '2026-12-06 09:14:27'),
(2646, 357, 'PERUM DAMRI CABANG BANDAR LAMPUNG', 'Jl Kapt. Abdul Haq No. 28 Kel. Rajabasa Kec. Rajabasa Kota Bandar Lampung.', 4, NULL, 'B7080FGB', 'Lampung', 'HINO', 'MJERM8JSLPJQ10739', 'J08EWDJ32692', '1.5', '1.5', '2.5', '2026-12-05', 5, '>15 hari keterlambatan', 5, '>15 hari keterlambatan', '2026-12-05', '0.0', '3.5', '2026-12-06 09:14:27', '2026-12-06 09:14:27'),
(2647, 357, 'PERUM DAMRI CABANG BANDAR LAMPUNG', 'Jl Kapt. Abdul Haq No. 28 Kel. Rajabasa Kec. Rajabasa Kota Bandar Lampung.', 4, NULL, 'B7073FGB', 'Lampung', 'HINO', 'MJERM8JSLPJQ10592', 'J08EWDJ31568', '1.5', '1.5', '2.5', '2026-12-05', 5, '>15 hari keterlambatan', 5, '>15 hari keterlambatan', '2026-12-05', '0.0', '3.5', '2026-12-06 09:14:27', '2026-12-06 09:14:27'),
(2648, 357, 'PERUM DAMRI CABANG BANDAR LAMPUNG', 'Jl Kapt. Abdul Haq No. 28 Kel. Rajabasa Kec. Rajabasa Kota Bandar Lampung.', 4, NULL, 'B7085FGB', 'Lampung', 'HINO', 'MJERM8JSLPJQ10722', 'J08EWDJ32598', '1.5', '1.5', '2.5', '2026-12-05', 5, '>15 hari keterlambatan', 5, '>15 hari keterlambatan', '2026-12-05', '0.0', '3.5', '2026-12-06 09:14:27', '2026-12-06 09:14:27'),
(2649, 357, 'PERUM DAMRI CABANG BANDAR LAMPUNG', 'Jl Kapt. Abdul Haq No. 28 Kel. Rajabasa Kec. Rajabasa Kota Bandar Lampung.', 4, NULL, 'B7078FGB', 'Lampung', 'HINO', 'MJERM8JSLPJQ10656', 'J08EWDJ32169', '1.5', '1.5', '2.5', '2026-12-05', 5, '>15 hari keterlambatan', 5, '>15 hari keterlambatan', '2026-12-05', '0.0', '3.5', '2026-12-06 09:14:27', '2026-12-06 09:14:27'),
(2650, 357, 'PERUM DAMRI CABANG BANDAR LAMPUNG', 'Jl Kapt. Abdul Haq No. 28 Kel. Rajabasa Kec. Rajabasa Kota Bandar Lampung.', 4, NULL, 'B7089FGB', 'Lampung', 'HINO', 'MJERM8JSLPJQ10742', 'J08EWDJ32695', '1.5', '1.5', '2.5', '2026-12-05', 5, '>15 hari keterlambatan', 5, '>15 hari keterlambatan', '2026-12-05', '0.0', '3.5', '2026-12-06 09:14:27', '2026-12-06 09:14:27'),
(2651, 357, 'PERUM DAMRI CABANG BANDAR LAMPUNG', 'Jl Kapt. Abdul Haq No. 28 Kel. Rajabasa Kec. Rajabasa Kota Bandar Lampung.', 4, NULL, 'B7087FGB', 'Lampung', 'HINO', 'MJERM8JSLPJQ10725', 'J08EWDJ32601', '1.5', '1.5', '2.5', '2026-12-05', 5, '>15 hari keterlambatan', 5, '>15 hari keterlambatan', '2026-12-05', '0.0', '3.5', '2026-12-06 09:14:27', '2026-12-06 09:14:27'),
(2652, 357, 'PERUM DAMRI CABANG BANDAR LAMPUNG', 'Jl Kapt. Abdul Haq No. 28 Kel. Rajabasa Kec. Rajabasa Kota Bandar Lampung.', 4, NULL, 'B7071FGB', 'Lampung', 'HINO', 'MJERM8JSLPJQ10590', 'J08EWDJ31566', '1.5', '1.5', '2.5', '2026-12-05', 5, '>15 hari keterlambatan', 5, '>15 hari keterlambatan', '2026-12-05', '0.0', '3.5', '2026-12-06 09:14:28', '2026-12-06 09:14:28'),
(2653, 357, 'PERUM DAMRI CABANG BANDAR LAMPUNG', 'Jl Kapt. Abdul Haq No. 28 Kel. Rajabasa Kec. Rajabasa Kota Bandar Lampung.', 4, NULL, 'B7083FGB', 'Lampung', 'HINO', 'MJERM8JSLPJQ10719', 'J08EWDJ32556', '1.5', '1.5', '2.5', '2026-12-05', 5, '>15 hari keterlambatan', 5, '>15 hari keterlambatan', '2026-12-05', '0.0', '3.5', '2026-12-06 09:14:28', '2026-12-06 09:14:28'),
(2654, 357, 'PERUM DAMRI CABANG BANDAR LAMPUNG', 'Jl Kapt. Abdul Haq No. 28 Kel. Rajabasa Kec. Rajabasa Kota Bandar Lampung.', 4, NULL, 'B7094FGB', 'Lampung', 'HINO', 'MJERM8JSLPJQ10728', 'J08EWDJ32604', '1.5', '1.5', '2.5', '2026-12-05', 5, '>15 hari keterlambatan', 5, '>15 hari keterlambatan', '2026-12-05', '0.0', '3.5', '2026-12-06 09:14:28', '2026-12-06 09:14:28'),
(2655, 357, 'PERUM DAMRI CABANG BANDAR LAMPUNG', 'Jl Kapt. Abdul Haq No. 28 Kel. Rajabasa Kec. Rajabasa Kota Bandar Lampung.', 4, NULL, 'B7086FGB', 'Lampung', 'HINO', 'MJERM8JSLPJQ10723', 'J08EWDJ32599', '1.5', '1.5', '2.5', '2026-12-05', 5, '>15 hari keterlambatan', 5, '>15 hari keterlambatan', '2026-12-05', '0.0', '3.5', '2026-12-06 09:14:28', '2026-12-06 09:14:28'),
(2656, 357, 'PERUM DAMRI CABANG BANDAR LAMPUNG', 'Jl Kapt. Abdul Haq No. 28 Kel. Rajabasa Kec. Rajabasa Kota Bandar Lampung.', 4, NULL, 'B7076FGB', 'Lampung', 'HINO', 'MJERM8JSLPJQ10647', 'J08EWDJ32128', '1.5', '1.5', '2.5', '2026-12-05', 5, '>15 hari keterlambatan', 5, '>15 hari keterlambatan', '2026-12-05', '0.0', '3.5', '2026-12-06 09:14:28', '2026-12-06 09:14:28'),
(2657, 357, 'PERUM DAMRI CABANG BANDAR LAMPUNG', 'Jl Kapt. Abdul Haq No. 28 Kel. Rajabasa Kec. Rajabasa Kota Bandar Lampung.', 4, NULL, 'B7075FGB', 'Lampung', 'HINO', 'MJERM8JSLPJQ10740', 'J08EWDJ32693', '1.5', '1.5', '2.5', '2026-12-05', 5, '>15 hari keterlambatan', 5, '>15 hari keterlambatan', '2026-12-05', '0.0', '3.5', '2026-12-06 09:14:28', '2026-12-06 09:14:28'),
(2658, 357, 'PERUM DAMRI CABANG BANDAR LAMPUNG', 'Jl Kapt. Abdul Haq No. 28 Kel. Rajabasa Kec. Rajabasa Kota Bandar Lampung.', 4, NULL, 'B7092FGB', 'Lampung', 'HINO', 'MJERM8JSLPJQ10726', 'J08EWDJ32602', '1.5', '1.5', '2.5', '2026-12-05', 5, '>15 hari keterlambatan', 5, '>15 hari keterlambatan', '2026-12-05', '0.0', '3.5', '2026-12-06 09:14:28', '2026-12-06 09:14:28'),
(2659, 357, 'PERUM DAMRI CABANG BANDAR LAMPUNG', 'Jl Kapt. Abdul Haq No. 28 Kel. Rajabasa Kec. Rajabasa Kota Bandar Lampung.', 4, NULL, 'B7079FGB', 'Lampung', 'HINO', 'MJERM8JSLPJQ10658', 'J08EWDJ32202', '1.5', '1.5', '2.5', '2026-12-05', 5, '>15 hari keterlambatan', 5, '>15 hari keterlambatan', '2026-12-05', '0.0', '3.5', '2026-12-06 09:14:28', '2026-12-06 09:14:28'),
(2660, 357, 'PERUM DAMRI CABANG BANDAR LAMPUNG', 'Jl Kapt. Abdul Haq No. 28 Kel. Rajabasa Kec. Rajabasa Kota Bandar Lampung.', 4, NULL, 'B7103FGB', 'Lampung', 'HINO', 'MJERM8JSLRJQ10886', 'J08EWDJ33571', '1.5', '1.5', '2.5', '2026-12-05', 5, '>15 hari keterlambatan', 5, '>15 hari keterlambatan', '2026-12-05', '0.0', '3.5', '2026-12-06 09:14:28', '2026-12-06 09:14:28'),
(2661, 358, 'PT. SAMI JAYA PUTRA', 'Lingkungan VI, Desa/Kelurahan Bukit Kemuning, Kec. Bukit Kemuning,\nKab. Lampung Utara, Provinsi Lampung.', 4, NULL, 'BE7179JA', 'Lampung', 'MITSUBISHI', NULL, NULL, '1.0', '1.5', '2.5', '2026-12-05', 5, '>15 hari keterlambatan', 5, '>15 hari keterlambatan', '2026-12-05', '0.0', '3.5', '2026-12-06 09:14:28', '2026-12-06 09:14:28'),
(2662, 364, 'PT. ALMUNIR INTI MAKMUR', 'Sukoharjo Iii, Rt/rw 01/01, Kel, Sukoharjo Iii Kec. Sukoharjo Kab. Pringsewu.', 4, NULL, 'BE7634UU', 'Lampung', 'ISUZU', 'MHCN1R71LJJ096286', 'B096286', '1.0', '1.5', '2.5', '2026-12-05', 5, '>15 hari keterlambatan', 5, '>15 hari keterlambatan', '2026-12-05', '4.0', '4.0', '2026-12-06 09:14:28', '2026-12-06 09:14:28'),
(2663, 364, 'PT. ALMUNIR INTI MAKMUR', 'Sukoharjo Iii, Rt/rw 01/01, Kel, Sukoharjo Iii Kec. Sukoharjo Kab. Pringsewu.', 4, NULL, 'BE7372UU', 'Lampung', 'ISUZU', 'MHCN1R71LGJ074520', 'B074520', '1.0', '1.5', '2.5', '2026-12-05', 5, '>15 hari keterlambatan', 5, '>15 hari keterlambatan', '2026-12-05', '4.0', '4.0', '2026-12-06 09:14:28', '2026-12-06 09:14:28'),
(2664, 364, 'PT. ALMUNIR INTI MAKMUR', 'Sukoharjo Iii, Rt/rw 01/01, Kel, Sukoharjo Iii Kec. Sukoharjo Kab. Pringsewu.', 4, NULL, 'BE7028UU', 'Lampung', 'ISUZU', 'MHCN1R71LU089164', 'B089164', '1.0', '1.5', '2.5', '2026-12-05', 5, '>15 hari keterlambatan', 5, '>15 hari keterlambatan', '2026-12-05', '4.0', '4.0', '2026-12-06 09:14:28', '2026-12-06 09:14:28'),
(2665, 364, 'PT. ALMUNIR INTI MAKMUR', 'Sukoharjo Iii, Rt/rw 01/01, Kel, Sukoharjo Iii Kec. Sukoharjo Kab. Pringsewu.', 4, NULL, 'BE7017UU', 'Lampung', 'HINO', 'MJERK8JSLRJP14097', 'J08EWDJ40207', '1.0', '1.5', '2.5', '2026-12-05', 5, '>15 hari keterlambatan', 5, '>15 hari keterlambatan', '2026-12-05', '4.0', '4.0', '2026-12-06 09:14:28', '2026-12-06 09:14:28'),
(2666, 364, 'PT. ALMUNIR INTI MAKMUR', 'Sukoharjo Iii, Rt/rw 01/01, Kel, Sukoharjo Iii Kec. Sukoharjo Kab. Pringsewu.', 4, NULL, 'BE7011UU', 'Lampung', 'ISUZU', 'MHCN1R81LPJ113942', 'G113942', '1.0', '1.5', '2.5', '2026-12-05', 5, '>15 hari keterlambatan', 5, '>15 hari keterlambatan', '2026-12-05', '4.0', '4.0', '2026-12-06 09:14:28', '2026-12-06 09:14:28'),
(2667, 364, 'PT. ALMUNIR INTI MAKMUR', 'Sukoharjo Iii, Rt/rw 01/01, Kel, Sukoharjo Iii Kec. Sukoharjo Kab. Pringsewu.', 4, NULL, 'BE7026UU', 'Lampung', 'ISUZU', 'MHCNJR71LHJ083109', 'D083109', '1.0', '1.5', '2.5', '2026-12-05', 5, '>15 hari keterlambatan', 5, '>15 hari keterlambatan', '2026-12-05', '4.0', '4.0', '2026-12-06 09:14:28', '2026-12-06 09:14:28'),
(2668, 365, 'PT. PENANTIAN UTAMA TRANSPORT', 'Jl. Jenderal Sudirman No 187 RT 30/10 Ganjar Agung Metro Barat Kota Metro.', 4, NULL, 'BE7044F', 'Lampung', 'HINO', 'MJERK8JSKCJN14461', 'J08EUFJ39995', '1.5', '1.5', '2.5', '2026-12-05', 5, '>15 hari keterlambatan', 5, '>15 hari keterlambatan', '2026-12-05', '0.0', '3.0', '2026-12-06 09:14:28', '2026-12-06 09:14:28'),
(2669, 365, 'PT. PENANTIAN UTAMA TRANSPORT', 'Jl. Jenderal Sudirman No 187 RT 30/10 Ganjar Agung Metro Barat Kota Metro.', 4, NULL, 'BE7010F', 'Lampung', 'HINO', 'MJERK8JSKCJN14473', 'J08EUFJ40113', '1.5', '1.5', '2.5', '2026-12-05', 5, '>15 hari keterlambatan', 5, '>15 hari keterlambatan', '2026-12-05', '0.0', '3.0', '2026-12-06 09:14:28', '2026-12-06 09:14:28'),
(2670, 366, 'PT. TRI DARA TRANS', 'Jalan Raya Gunung Batu Campang I Rt/rw. 004/002 Kecamatan Gisting 35378.', 4, NULL, 'BE7002VU', 'Lampung', 'MERCEDES BENZ', NULL, NULL, '1.5', '1.5', '2.5', '2026-12-05', 5, '>15 hari keterlambatan', 5, '>15 hari keterlambatan', '2026-12-05', '2.0', '3.0', '2026-12-06 09:14:28', '2026-12-06 09:14:28'),
(2671, 366, 'PT. TRI DARA TRANS', 'Jalan Raya Gunung Batu Campang I Rt/rw. 004/002 Kecamatan Gisting 35378.', 4, NULL, 'BE7656VU', 'Lampung', 'MERCEDES BENZ', NULL, NULL, '1.5', '1.5', '2.5', '2026-12-05', 5, '>15 hari keterlambatan', 5, '>15 hari keterlambatan', '2026-12-05', '2.0', '3.0', '2026-12-06 09:14:28', '2026-12-06 09:14:28'),
(2672, 368, 'PT. ARMADA PENANTIAN TRANSPORT', 'Dusun I Rt.001 Rw 001 Batang Hari Ogan, Tegineneng, Kab. Pesawaran, Lampung/ Jl. Pangeran Antasari, Kedamaian, Bandar Lampung.', 4, NULL, 'BE7089RU', 'Lampung', 'HINO', 'MJERK8JSKKJN22116', 'J08EUFR05657', '1.5', '1.5', '2.5', '2026-12-05', 5, '>15 hari keterlambatan', 5, '>15 hari keterlambatan', '2026-12-05', '0.0', '3.0', '2026-12-06 09:14:28', '2026-12-06 09:14:28'),
(2673, 368, 'PT. ARMADA PENANTIAN TRANSPORT', 'Dusun I Rt.001 Rw 001 Batang Hari Ogan, Tegineneng, Kab. Pesawaran, Lampung/ Jl. Pangeran Antasari, Kedamaian, Bandar Lampung.', 4, NULL, 'BE7088RU', 'Lampung', 'HINO', 'MJERK8JSKHJN19736', 'JO8EUFJ81084', '1.5', '1.5', '2.5', '2026-12-05', 5, '>15 hari keterlambatan', 5, '>15 hari keterlambatan', '2026-12-05', '0.0', '3.0', '2026-12-06 09:14:28', '2026-12-06 09:14:28'),
(2674, 368, 'PT. ARMADA PENANTIAN TRANSPORT', 'Dusun I Rt.001 Rw 001 Batang Hari Ogan, Tegineneng, Kab. Pesawaran, Lampung/ Jl. Pangeran Antasari, Kedamaian, Bandar Lampung.', 4, NULL, 'BE7077RU', 'Lampung', 'HINO', 'MJERK8JSKHJN19735', 'J08UEFJ81083', '1.5', '1.5', '2.5', '2026-12-05', 5, '>15 hari keterlambatan', 5, '>15 hari keterlambatan', '2026-12-05', '0.0', '3.0', '2026-12-06 09:14:28', '2026-12-06 09:14:28'),
(2675, 368, 'PT. ARMADA PENANTIAN TRANSPORT', 'Dusun I Rt.001 Rw 001 Batang Hari Ogan, Tegineneng, Kab. Pesawaran, Lampung/ Jl. Pangeran Antasari, Kedamaian, Bandar Lampung.', 4, NULL, 'BE7062RU', 'Lampung', 'HINO', 'MJERK8JSKHJN22115', 'J08EUFR05645', '1.5', '1.5', '2.5', '2026-12-05', 5, '>15 hari keterlambatan', 5, '>15 hari keterlambatan', '2026-12-05', '0.0', '3.0', '2026-12-06 09:14:28', '2026-12-06 09:14:28'),
(2676, 368, 'PT. ARMADA PENANTIAN TRANSPORT', 'Dusun I Rt.001 Rw 001 Batang Hari Ogan, Tegineneng, Kab. Pesawaran, Lampung/ Jl. Pangeran Antasari, Kedamaian, Bandar Lampung.', 4, NULL, 'BE7019RU', 'Lampung', 'HINO', 'MJERK8JSKGJN18819', 'J08EUFJ75391', '1.5', '1.5', '2.5', '2026-12-05', 5, '>15 hari keterlambatan', 5, '>15 hari keterlambatan', '2026-12-05', '0.0', '3.0', '2026-12-06 09:14:28', '2026-12-06 09:14:28'),
(2677, 369, 'PT. RASYA MANDIRI TRANZ', 'Jl Ms Batubara Lk Ii No 118 Rt 024 Kupang Teba Teluk Betung Utara Kota Bandar Lampung Lampung 35215.', 4, NULL, 'BE7447CU', 'Lampung', 'TOYOTA', 'JTF2A9CP2P6004682', '1GD9262062', '0.5', '1.5', '2.5', '2026-12-05', 5, '>15 hari keterlambatan', 5, '>15 hari keterlambatan', '2026-12-05', '2.0', '2.0', '2026-12-06 09:14:28', '2026-12-06 09:14:28'),
(2678, 369, 'PT. RASYA MANDIRI TRANZ', 'Jl Ms Batubara Lk Ii No 118 Rt 024 Kupang Teba Teluk Betung Utara Kota Bandar Lampung Lampung 35215.', 4, NULL, 'BE7888CU', 'Lampung', 'TOYOTA', 'JTF2A9CP4P6004215', '1GD9252020', '0.5', '1.5', '2.5', '2026-12-05', 5, '>15 hari keterlambatan', 5, '>15 hari keterlambatan', '2026-12-05', '2.0', '2.0', '2026-12-06 09:14:28', '2026-12-06 09:14:28'),
(2679, 369, 'PT. RASYA MANDIRI TRANZ', 'Jl Ms Batubara Lk Ii No 118 Rt 024 Kupang Teba Teluk Betung Utara Kota Bandar Lampung Lampung 35215.', 4, NULL, 'BE7928CU', 'Lampung', 'TOYOTA', 'JTFHB9CP3M6023163', '1GD8710110', '0.5', '1.5', '2.5', '2026-12-05', 5, '>15 hari keterlambatan', 5, '>15 hari keterlambatan', '2026-12-05', '2.0', '2.0', '2026-12-06 09:14:28', '2026-12-06 09:14:28'),
(2680, 369, 'PT. RASYA MANDIRI TRANZ', 'Jl Ms Batubara Lk Ii No 118 Rt 024 Kupang Teba Teluk Betung Utara Kota Bandar Lampung Lampung 35215.', 4, NULL, 'BE7778BU', 'Lampung', 'TOYOTA', 'JTFHB9CP7L6021074', '1GD8650869', '0.5', '1.5', '2.5', '2026-12-05', 5, '>15 hari keterlambatan', 5, '>15 hari keterlambatan', '2026-12-05', '2.0', '2.0', '2026-12-06 09:14:28', '2026-12-06 09:14:28'),
(2681, 369, 'PT. RASYA MANDIRI TRANZ', 'Jl Ms Batubara Lk Ii No 118 Rt 024 Kupang Teba Teluk Betung Utara Kota Bandar Lampung Lampung 35215.', 4, NULL, 'BE7800CU', 'Lampung', 'TOYOTA', 'JTFHB9CP3M6026306', '1GD8775076', '0.5', '1.5', '2.5', '2026-12-05', 5, '>15 hari keterlambatan', 5, '>15 hari keterlambatan', '2026-12-05', '2.0', '2.0', '2026-12-06 09:14:28', '2026-12-06 09:14:28'),
(2682, 369, 'PT. RASYA MANDIRI TRANZ', 'Jl Ms Batubara Lk Ii No 118 Rt 024 Kupang Teba Teluk Betung Utara Kota Bandar Lampung Lampung 35215.', 4, NULL, 'BE7113AAU', 'Lampung', 'TOYOTA', 'JTFST22P6T0055098', '1KD-B232877', '0.5', '1.5', '2.5', '2026-12-05', 5, '>15 hari keterlambatan', 5, '>15 hari keterlambatan', '2026-12-05', '2.0', '2.0', '2026-12-06 09:14:28', '2026-12-06 09:14:28'),
(2683, 369, 'PT. RASYA MANDIRI TRANZ', 'Jl Ms Batubara Lk Ii No 118 Rt 024 Kupang Teba Teluk Betung Utara Kota Bandar Lampung Lampung 35215.', 4, NULL, 'BE7122AAU', 'Lampung', 'TOYOTA', 'JTFST22P0T0055050', '1KD-B232487', '0.5', '1.5', '2.5', '2026-12-05', 5, '>15 hari keterlambatan', 5, '>15 hari keterlambatan', '2026-12-05', '2.0', '2.0', '2026-12-06 09:14:28', '2026-12-06 09:14:28'),
(2684, 369, 'PT. RASYA MANDIRI TRANZ', 'Jl Ms Batubara Lk Ii No 118 Rt 024 Kupang Teba Teluk Betung Utara Kota Bandar Lampung Lampung 35215.', 4, NULL, 'BE7110AAU', 'Lampung', 'TOYOTA', 'JTFST22P3T0055074', '1KD-B232328', '0.5', '1.5', '2.5', '2026-12-05', 5, '>15 hari keterlambatan', 5, '>15 hari keterlambatan', '2026-12-05', '2.0', '2.0', '2026-12-06 09:14:28', '2026-12-06 09:14:28'),
(2685, 369, 'PT. RASYA MANDIRI TRANZ', 'Jl Ms Batubara Lk Ii No 118 Rt 024 Kupang Teba Teluk Betung Utara Kota Bandar Lampung Lampung 35215.', 4, NULL, 'BE7108AAU', 'Lampung', 'TOYOTA', 'JTFST22P8T0055121', '1KD-B233063', '0.5', '1.5', '2.5', '2026-12-05', 5, '>15 hari keterlambatan', 5, '>15 hari keterlambatan', '2026-12-05', '2.0', '2.0', '2026-12-06 09:14:28', '2026-12-06 09:14:28'),
(2686, 369, 'PT. RASYA MANDIRI TRANZ', 'Jl Ms Batubara Lk Ii No 118 Rt 024 Kupang Teba Teluk Betung Utara Kota Bandar Lampung Lampung 35215.', 4, NULL, 'BE7119AAU', 'Lampung', 'TOYOTA', 'JTFST22PXT0055105', '1KD-B232626', '0.5', '1.5', '2.5', '2026-12-05', 5, '>15 hari keterlambatan', 5, '>15 hari keterlambatan', '2026-12-05', '2.0', '2.0', '2026-12-06 09:14:28', '2026-12-06 09:14:28'),
(2687, 369, 'PT. RASYA MANDIRI TRANZ', 'Jl Ms Batubara Lk Ii No 118 Rt 024 Kupang Teba Teluk Betung Utara Kota Bandar Lampung Lampung 35215.', 4, NULL, 'B7035ZAA', 'Lampung', 'TOYOTA', 'JTFSS22P3K0183204', '2KDA993901', '0.5', '1.5', '2.5', '2026-12-05', 5, '>15 hari keterlambatan', 5, '>15 hari keterlambatan', '2026-12-05', '2.0', '2.0', '2026-12-06 09:14:28', '2026-12-06 09:14:28'),
(2688, 369, 'PT. RASYA MANDIRI TRANZ', 'Jl Ms Batubara Lk Ii No 118 Rt 024 Kupang Teba Teluk Betung Utara Kota Bandar Lampung Lampung 35215.', 4, NULL, 'B7039ZAA', 'Lampung', 'TOYOTA', 'JTFSS22P0K0185203', '2KDA999391', '0.5', '1.5', '2.5', '2026-12-05', 5, '>15 hari keterlambatan', 5, '>15 hari keterlambatan', '2026-12-05', '2.0', '2.0', '2026-12-06 09:14:28', '2026-12-06 09:14:28'),
(2689, 369, 'PT. RASYA MANDIRI TRANZ', 'Jl Ms Batubara Lk Ii No 118 Rt 024 Kupang Teba Teluk Betung Utara Kota Bandar Lampung Lampung 35215.', 4, NULL, 'B7040ZAA', 'Lampung', 'TOYOTA', 'JTFSS22P7K0184680', '2KDA997728', '0.5', '1.5', '2.5', '2026-12-05', 5, '>15 hari keterlambatan', 5, '>15 hari keterlambatan', '2026-12-05', '2.0', '2.0', '2026-12-06 09:14:28', '2026-12-06 09:14:28'),
(2690, 369, 'PT. RASYA MANDIRI TRANZ', 'Jl Ms Batubara Lk Ii No 118 Rt 024 Kupang Teba Teluk Betung Utara Kota Bandar Lampung Lampung 35215.', 4, NULL, 'B7042ZAA', 'Lampung', 'TOYOTA', 'JTFSS22P1K0184240', '2KDA996490', '0.5', '1.5', '2.5', '2026-12-05', 5, '>15 hari keterlambatan', 5, '>15 hari keterlambatan', '2026-12-05', '2.0', '2.0', '2026-12-06 09:14:28', '2026-12-06 09:14:28'),
(2691, 369, 'PT. RASYA MANDIRI TRANZ', 'Jl Ms Batubara Lk Ii No 118 Rt 024 Kupang Teba Teluk Betung Utara Kota Bandar Lampung Lampung 35215.', 4, NULL, 'B7044ZAA', 'Lampung', 'TOYOTA', NULL, NULL, '0.5', '1.5', '2.5', '2026-12-07', 5, '>15 hari keterlambatan', 5, '>15 hari keterlambatan', '2026-12-07', '2.0', '2.0', '2026-12-06 09:14:28', '2026-12-06 09:14:28'),
(2692, 369, 'PT. RASYA MANDIRI TRANZ', 'Jl Ms Batubara Lk Ii No 118 Rt 024 Kupang Teba Teluk Betung Utara Kota Bandar Lampung Lampung 35215.', 4, NULL, 'B7046ZAA', 'Lampung', 'TOYOTA', 'JTFSS22P2K0185946', '2KD B003204', '0.5', '1.5', '2.5', '2026-12-07', 5, '>15 hari keterlambatan', 5, '>15 hari keterlambatan', '2026-12-07', '2.0', '2.0', '2026-12-06 09:14:28', '2026-12-06 09:14:28'),
(2693, 369, 'PT. RASYA MANDIRI TRANZ', 'Jl Ms Batubara Lk Ii No 118 Rt 024 Kupang Teba Teluk Betung Utara Kota Bandar Lampung Lampung 35215.', 4, NULL, 'B7049ZAA', 'Lampung', 'TOYOTA', 'JTF22P0K0185928', '2KDA999236', '0.5', '1.5', '2.5', '2026-12-07', 5, '>15 hari keterlambatan', 5, '>15 hari keterlambatan', '2026-12-07', '2.0', '2.0', '2026-12-06 09:14:28', '2026-12-06 09:14:28'),
(2694, 369, 'PT. RASYA MANDIRI TRANZ', 'Jl Ms Batubara Lk Ii No 118 Rt 024 Kupang Teba Teluk Betung Utara Kota Bandar Lampung Lampung 35215.', 4, NULL, 'B7050ZAA', 'Lampung', 'TOYOTA', 'JTFSS22P9K0186043', '2KDB003809', '0.5', '1.5', '2.5', '2026-12-07', 5, '>15 hari keterlambatan', 5, '>15 hari keterlambatan', '2026-12-07', '2.0', '2.0', '2026-12-06 09:14:28', '2026-12-06 09:14:28'),
(2695, 369, 'PT. RASYA MANDIRI TRANZ', 'Jl Ms Batubara Lk Ii No 118 Rt 024 Kupang Teba Teluk Betung Utara Kota Bandar Lampung Lampung 35215.', 4, NULL, 'B7083ZAA', 'Lampung', 'TOYOTA', 'JTFSS22P9K0186298', '2KDB005470', '0.5', '1.5', '2.5', '2026-12-07', 5, '>15 hari keterlambatan', 5, '>15 hari keterlambatan', '2026-12-07', '2.0', '2.0', '2026-12-06 09:14:28', '2026-12-06 09:14:28'),
(2696, 369, 'PT. RASYA MANDIRI TRANZ', 'Jl Ms Batubara Lk Ii No 118 Rt 024 Kupang Teba Teluk Betung Utara Kota Bandar Lampung Lampung 35215.', 4, NULL, 'B7084ZAA', 'Lampung', 'TOYOTA', 'JTFSS22P0K0186321', '2KDB005619', '0.5', '1.5', '2.5', '2026-12-07', 5, '>15 hari keterlambatan', 5, '>15 hari keterlambatan', '2026-12-07', '2.0', '2.0', '2026-12-06 09:14:28', '2026-12-06 09:14:28'),
(2697, 369, 'PT. RASYA MANDIRI TRANZ', 'Jl Ms Batubara Lk Ii No 118 Rt 024 Kupang Teba Teluk Betung Utara Kota Bandar Lampung Lampung 35215.', 4, NULL, 'B7085ZAA', 'Lampung', 'TOYOTA', 'JTFSS22P5K0186203', '2KDB004759', '0.5', '1.5', '2.5', '2026-12-07', 5, '>15 hari keterlambatan', 5, '>15 hari keterlambatan', '2026-12-07', '2.0', '2.0', '2026-12-06 09:14:28', '2026-12-06 09:14:28');
INSERT INTO `kendaraans` (`id`, `perusahaan_id`, `nama_perusahaan`, `alamat_perusahaan`, `status_smkpau_perusahaan`, `foto_kendaraan`, `plat_nomor`, `domisili`, `merek_kendaraan`, `no_rangka`, `no_mesin`, `jenis_kendaraan`, `umur_kendaraan`, `trayek`, `tanggal_akhir_kps`, `status_kps`, `status_kps_label`, `status_blue`, `status_blue_label`, `tanggal_akhir_blue`, `service`, `jarak_tempuh`, `created_at`, `updated_at`) VALUES
(2698, 369, 'PT. RASYA MANDIRI TRANZ', 'Jl Ms Batubara Lk Ii No 118 Rt 024 Kupang Teba Teluk Betung Utara Kota Bandar Lampung Lampung 35215.', 4, NULL, 'B7086ZAA', 'Lampung', 'TOYOTA', 'JTFSS22P3K0186264', '2KD  B005296', '0.5', '1.5', '2.5', '2026-12-07', 5, '>15 hari keterlambatan', 5, '>15 hari keterlambatan', '2026-12-07', '2.0', '2.0', '2026-12-06 09:14:28', '2026-12-06 09:14:28'),
(2699, 369, 'PT. RASYA MANDIRI TRANZ', 'Jl Ms Batubara Lk Ii No 118 Rt 024 Kupang Teba Teluk Betung Utara Kota Bandar Lampung Lampung 35215.', 4, NULL, 'B7087ZAA', 'Lampung', 'TOYOTA', 'JTFSS22P7K0186283', '2KDB005382', '0.5', '1.5', '2.5', '2026-12-07', 5, '>15 hari keterlambatan', 5, '>15 hari keterlambatan', '2026-12-07', '2.0', '2.0', '2026-12-06 09:14:28', '2026-12-06 09:14:28'),
(2700, 370, 'PT. SUMATERA EXPRESS ERASINDO', 'Jl Sutan Syahrir Tejoagung, Metro Timur, Kota Metro, Lampung.', 4, NULL, 'BE7508FU', 'Lampung', 'HINO', 'MJERK8JSKLJN23306', 'J08EUFR15790', '1.5', '1.5', '4.0', '2026-12-07', 5, '>15 hari keterlambatan', 5, '>15 hari keterlambatan', '2026-12-07', '0.0', '4.0', '2026-12-06 09:14:28', '2026-12-06 09:14:28'),
(2701, 370, 'PT. SUMATERA EXPRESS ERASINDO', 'Jl Sutan Syahrir Tejoagung, Metro Timur, Kota Metro, Lampung.', 4, NULL, 'BE7505FU', 'Lampung', 'ISUZU', 'MJERK8JSKKJN22763', 'J08EUFR11220', '1.5', '1.5', '4.0', '2026-12-07', 5, '>15 hari keterlambatan', 5, '>15 hari keterlambatan', '2026-12-07', '0.0', '4.0', '2026-12-06 09:14:28', '2026-12-06 09:14:28'),
(2702, 370, 'PT. SUMATERA EXPRESS ERASINDO', 'Jl Sutan Syahrir Tejoagung, Metro Timur, Kota Metro, Lampung.', 4, NULL, 'BE7535FU', 'Lampung', 'HINO', 'MJERK8JSKNJN23578', 'J08EUFR22593', '1.5', '1.5', '4.0', '2026-12-07', 5, '>15 hari keterlambatan', 5, '>15 hari keterlambatan', '2026-12-07', '0.0', '4.0', '2026-12-06 09:14:28', '2026-12-06 09:14:28'),
(2703, 370, 'PT. SUMATERA EXPRESS ERASINDO', 'Jl Sutan Syahrir Tejoagung, Metro Timur, Kota Metro, Lampung.', 4, NULL, 'BE7514FU', 'Lampung', 'HINO', 'MJERM8JSLNJQ10064', 'J08EWDJ15230', '1.5', '1.5', '2.5', '2026-12-07', 5, '>15 hari keterlambatan', 5, '>15 hari keterlambatan', '2026-12-07', '4.0', '4.0', '2026-12-06 09:14:28', '2026-12-06 09:14:28'),
(2704, 371, 'PT. VIDO TRANS NUSA', 'Jl. Zainal Abidin Pagar Alam No. 99 B Labuhan Ratu, Kecamatan Kedaton, Kota Bandar Lampung.', 4, NULL, 'BE7600BU', 'Lampung', 'HINO', NULL, NULL, '1.5', '1.5', '4.0', '2026-12-07', 5, '>15 hari keterlambatan', 5, '>15 hari keterlambatan', '2026-12-07', '3.0', '3.0', '2026-12-06 09:14:28', '2026-12-06 09:14:28'),
(2705, 371, 'PT. VIDO TRANS NUSA', 'Jl. Zainal Abidin Pagar Alam No. 99 B Labuhan Ratu, Kecamatan Kedaton, Kota Bandar Lampung.', 4, NULL, 'BE7394BU', 'Lampung', 'HINO', NULL, NULL, '1.5', '1.5', '4.0', '2026-12-07', 5, '>15 hari keterlambatan', 5, '>15 hari keterlambatan', '2026-12-07', '3.0', '3.0', '2026-12-06 09:14:28', '2026-12-06 09:14:28'),
(2706, 371, 'PT. VIDO TRANS NUSA', 'Jl. Zainal Abidin Pagar Alam No. 99 B Labuhan Ratu, Kecamatan Kedaton, Kota Bandar Lampung.', 4, NULL, 'BE7500BU', 'Lampung', 'HINO', NULL, NULL, '1.5', '1.5', '4.0', '2026-12-07', 5, '>15 hari keterlambatan', 5, '>15 hari keterlambatan', '2026-12-07', '3.0', '3.0', '2026-12-06 09:14:28', '2026-12-06 09:14:28'),
(2707, 371, 'PT. VIDO TRANS NUSA', 'Jl. Zainal Abidin Pagar Alam No. 99 B Labuhan Ratu, Kecamatan Kedaton, Kota Bandar Lampung.', 4, NULL, 'BE7500CU', 'Lampung', 'HINO', NULL, NULL, '1.5', '1.5', '4.0', '2026-12-07', 5, '>15 hari keterlambatan', 5, '>15 hari keterlambatan', '2026-12-07', '3.0', '3.0', '2026-12-06 09:14:28', '2026-12-06 09:14:28'),
(2708, 371, 'PT. VIDO TRANS NUSA', 'Jl. Zainal Abidin Pagar Alam No. 99 B Labuhan Ratu, Kecamatan Kedaton, Kota Bandar Lampung.', 4, NULL, 'BE7600CU', 'Lampung', 'HINO', NULL, NULL, '1.5', '1.5', '4.0', '2026-12-07', 5, '>15 hari keterlambatan', 5, '>15 hari keterlambatan', '2026-12-07', '3.0', '3.0', '2026-12-06 09:14:28', '2026-12-06 09:14:28'),
(2709, 371, 'PT. VIDO TRANS NUSA', 'Jl. Zainal Abidin Pagar Alam No. 99 B Labuhan Ratu, Kecamatan Kedaton, Kota Bandar Lampung.', 4, NULL, 'BE7888AU', 'Lampung', 'HINO', NULL, NULL, '1.5', '1.5', '4.0', '2026-12-07', 5, '>15 hari keterlambatan', 5, '>15 hari keterlambatan', '2026-12-07', '3.0', '3.0', '2026-12-06 09:14:28', '2026-12-06 09:14:28'),
(2710, 372, 'PT. MEIKO GEMILANG JAYA', 'DUSUN SUMBER RAHAYU RT 08/04 SELOREJO BATANGHARI LAMPUNG TIMUR.', 4, NULL, 'B7498KGA', 'Lampung', 'HINO', 'MJERK8JSKLJN23259', 'J08EUFR15415', '1.5', '1.5', '2.5', '2026-12-07', 5, '>15 hari keterlambatan', 5, '>15 hari keterlambatan', '2026-12-07', '2.0', '3.0', '2026-12-06 09:14:28', '2026-12-06 09:14:28'),
(2711, 372, 'PT. MEIKO GEMILANG JAYA', 'DUSUN SUMBER RAHAYU RT 08/04 SELOREJO BATANGHARI LAMPUNG TIMUR.', 4, NULL, 'B7545KGA', 'Lampung', 'HINO', 'MJERK8JSKKJN22688', 'J08EUFR10867', '1.5', '1.5', '2.5', '2026-12-07', 5, '>15 hari keterlambatan', 5, '>15 hari keterlambatan', '2026-12-07', '2.0', '3.0', '2026-12-06 09:14:28', '2026-12-06 09:14:28'),
(2712, 372, 'PT. MEIKO GEMILANG JAYA', 'DUSUN SUMBER RAHAYU RT 08/04 SELOREJO BATANGHARI LAMPUNG TIMUR.', 4, NULL, 'BE7194NU', 'Lampung', 'HINO', 'MJERK8JSKMJS23480', 'J08EUFR16781', '1.5', '1.5', '2.5', '2026-12-07', 5, '>15 hari keterlambatan', 5, '>15 hari keterlambatan', '2026-12-07', '2.0', '3.0', '2026-12-06 09:14:28', '2026-12-06 09:14:28'),
(2713, 372, 'PT. MEIKO GEMILANG JAYA', 'DUSUN SUMBER RAHAYU RT 08/04 SELOREJO BATANGHARI LAMPUNG TIMUR.', 4, NULL, 'BE7045NU', 'Lampung', 'MERCEDES BENZ', 'MFJ368006NJ000066', '906998U1288913', '1.5', '1.5', '2.5', '2026-12-07', 5, '>15 hari keterlambatan', 5, '>15 hari keterlambatan', '2026-12-07', '2.0', '3.0', '2026-12-06 09:14:28', '2026-12-06 09:14:28'),
(2714, 372, 'PT. MEIKO GEMILANG JAYA', 'DUSUN SUMBER RAHAYU RT 08/04 SELOREJO BATANGHARI LAMPUNG TIMUR.', 4, NULL, 'BE7195NU', 'Lampung', 'HINO', 'MJERK8JSLNJP13476', 'J08EWDJ15630', '1.5', '1.5', '2.5', '2026-12-07', 5, '>15 hari keterlambatan', 5, '>15 hari keterlambatan', '2026-12-07', '2.0', '3.0', '2026-12-06 09:14:28', '2026-12-06 09:14:28'),
(2715, 372, 'PT. MEIKO GEMILANG JAYA', 'DUSUN SUMBER RAHAYU RT 08/04 SELOREJO BATANGHARI LAMPUNG TIMUR.', 4, NULL, 'BE7203NU', 'Lampung', 'HINO', 'MJERK8JSLPJP13593', 'J08EWDJ24126', '1.5', '1.5', '2.5', '2026-12-07', 5, '>15 hari keterlambatan', 5, '>15 hari keterlambatan', '2026-12-07', '2.0', '3.0', '2026-12-06 09:14:28', '2026-12-06 09:14:28'),
(2716, 372, 'PT. MEIKO GEMILANG JAYA', 'DUSUN SUMBER RAHAYU RT 08/04 SELOREJO BATANGHARI LAMPUNG TIMUR.', 4, NULL, 'BE7196NU', 'Lampung', 'HINO', 'MJERK8JSLPJP13594', 'J08EWDJ24127', '1.5', '1.5', '2.5', '2026-12-07', 5, '>15 hari keterlambatan', 5, '>15 hari keterlambatan', '2026-12-07', '2.0', '3.0', '2026-12-06 09:14:28', '2026-12-06 09:14:28'),
(2717, 372, 'PT. MEIKO GEMILANG JAYA', 'DUSUN SUMBER RAHAYU RT 08/04 SELOREJO BATANGHARI LAMPUNG TIMUR.', 4, NULL, 'BE7198NU', 'Lampung', 'HINO', 'MJERK8JSLPJP14033', 'J08EWDJ32048', '1.5', '1.5', '2.5', '2026-12-07', 5, '>15 hari keterlambatan', 5, '>15 hari keterlambatan', '2026-12-07', '2.0', '3.0', '2026-12-06 09:14:28', '2026-12-06 09:14:28'),
(2718, 372, 'PT. MEIKO GEMILANG JAYA', 'DUSUN SUMBER RAHAYU RT 08/04 SELOREJO BATANGHARI LAMPUNG TIMUR.', 4, NULL, 'BE7201NU', 'Lampung', 'HINO', 'MJERK8JSLPJP14028', 'J08EWDJ32022', '1.5', '1.5', '2.5', '2026-12-07', 5, '>15 hari keterlambatan', 5, '>15 hari keterlambatan', '2026-12-07', '2.0', '3.0', '2026-12-06 09:14:28', '2026-12-06 09:14:28'),
(2719, 372, 'PT. MEIKO GEMILANG JAYA', 'DUSUN SUMBER RAHAYU RT 08/04 SELOREJO BATANGHARI LAMPUNG TIMUR.', 4, NULL, 'BE7206NU', 'Lampung', 'HINO', 'MJERM8JSLRJQ11610', 'J08EWDJ41571', '1.5', '1.5', '2.5', '2026-12-07', 5, '>15 hari keterlambatan', 5, '>15 hari keterlambatan', '2026-12-07', '2.0', '3.0', '2026-12-06 09:14:28', '2026-12-06 09:14:28'),
(2720, 372, 'PT. MEIKO GEMILANG JAYA', 'DUSUN SUMBER RAHAYU RT 08/04 SELOREJO BATANGHARI LAMPUNG TIMUR.', 4, NULL, 'BE7211NU', 'Lampung', 'HINO', 'MJERM8JSLRJQ11607', 'J08EWDJ41568', '1.5', '1.5', '2.5', '2026-12-07', 5, '>15 hari keterlambatan', 5, '>15 hari keterlambatan', '2026-12-07', '2.0', '3.0', '2026-12-06 09:14:28', '2026-12-06 09:14:28'),
(2721, 372, 'PT. MEIKO GEMILANG JAYA', 'DUSUN SUMBER RAHAYU RT 08/04 SELOREJO BATANGHARI LAMPUNG TIMUR.', 4, NULL, 'Z7694NC', 'Lampung', 'HINO', 'MJERK8JSLTJP14311', 'J08EWDJ49734', '1.5', '1.5', '2.5', '2026-12-07', 5, '>15 hari keterlambatan', 5, '>15 hari keterlambatan', '2026-12-07', '2.0', '3.0', '2026-12-06 09:14:28', '2026-12-06 09:14:28'),
(2722, 372, 'PT. MEIKO GEMILANG JAYA', 'DUSUN SUMBER RAHAYU RT 08/04 SELOREJO BATANGHARI LAMPUNG TIMUR.', 4, NULL, 'Z7695NC', 'Lampung', 'HINO', 'MJERK8JSLTJP14312', 'J08EWDJ49735', '1.5', '1.5', '2.5', '2026-12-07', 5, '>15 hari keterlambatan', 5, '>15 hari keterlambatan', '2026-12-07', '2.0', '3.0', '2026-12-06 09:14:28', '2026-12-06 09:14:28'),
(2723, 372, 'PT. MEIKO GEMILANG JAYA', 'DUSUN SUMBER RAHAYU RT 08/04 SELOREJO BATANGHARI LAMPUNG TIMUR.', 4, NULL, 'BE7780NU', 'Lampung', 'ISUZU', 'MHCN1R81LNJ108178', 'G108178', '1.5', '1.5', '2.5', '2026-12-07', 5, '>15 hari keterlambatan', 5, '>15 hari keterlambatan', '2026-12-07', '2.0', '3.0', '2026-12-06 09:14:28', '2026-12-06 09:14:28'),
(2724, 372, 'PT. MEIKO GEMILANG JAYA', 'DUSUN SUMBER RAHAYU RT 08/04 SELOREJO BATANGHARI LAMPUNG TIMUR.', 4, NULL, 'BE7079NU', 'Lampung', 'ISUZU', 'MHCN1R81LNJ108177', 'G108177', '1.5', '1.5', '2.5', '2026-12-07', 5, '>15 hari keterlambatan', 5, '>15 hari keterlambatan', '2026-12-07', '2.0', '3.0', '2026-12-06 09:14:28', '2026-12-06 09:14:28'),
(2725, 374, 'PT. ASTREA MAJU BERSAMA', 'Dusun III Purworejo, Desa/Kelurahan Purworejo, Kec.Kota Gajah.', 4, NULL, 'BE7466G', 'Lampung', 'HINO', 'MJERK8J5KLJN23090', NULL, '1.5', '1.5', '2.5', '2026-12-07', 5, '>15 hari keterlambatan', 5, '>15 hari keterlambatan', '2026-12-07', '0.0', '2.0', '2026-12-06 09:14:28', '2026-12-06 09:14:28'),
(2726, 374, 'PT. ASTREA MAJU BERSAMA', 'Dusun III Purworejo, Desa/Kelurahan Purworejo, Kec.Kota Gajah.', 4, NULL, 'BE7848G', 'Lampung', 'HINO', 'MJERM8J5LRIQ10997', 'J08EWDJ34560', '1.5', '1.5', '2.5', '2026-12-07', 5, '>15 hari keterlambatan', 5, '>15 hari keterlambatan', '2026-12-07', '0.0', '2.0', '2026-12-06 09:14:28', '2026-12-06 09:14:28'),
(2727, 376, 'BGS INDAH TRANS', 'Dusun Yogyakarta I.', 4, NULL, 'BE7378UU', 'Lampung', 'MERCEDES BENZ', NULL, NULL, '1.5', '3.5', '4.0', '2026-12-07', 5, '>15 hari keterlambatan', 5, '>15 hari keterlambatan', '2026-12-07', '4.0', '4.0', '2026-12-06 09:14:28', '2026-12-06 09:14:28'),
(2728, 376, 'BGS INDAH TRANS', 'Dusun Yogyakarta I.', 4, NULL, 'BE7385UU', 'Lampung', 'MERCEDES BENZ', NULL, NULL, '2.5', '3.5', '4.0', '2026-12-07', 5, '>15 hari keterlambatan', 5, '>15 hari keterlambatan', '2026-12-07', '4.0', '4.0', '2026-12-06 09:14:28', '2026-12-06 09:14:28'),
(2729, 376, 'BGS INDAH TRANS', 'Dusun Yogyakarta I.', 4, NULL, 'BE7386UU', 'Lampung', 'MERCEDES BENZ', NULL, NULL, '2.5', '3.5', '4.0', '2026-12-07', 5, '>15 hari keterlambatan', 5, '>15 hari keterlambatan', '2026-12-07', '4.0', '4.0', '2026-12-06 09:14:28', '2026-12-06 09:14:28'),
(2730, 376, 'BGS INDAH TRANS', 'Dusun Yogyakarta I.', 4, NULL, 'BE7388UU', 'Lampung', 'MERCEDES BENZ', NULL, NULL, '2.5', '3.5', '4.0', '2026-12-07', 5, '>15 hari keterlambatan', 5, '>15 hari keterlambatan', '2026-12-07', '4.0', '4.0', '2026-12-06 09:14:28', '2026-12-06 09:14:28'),
(2731, 378, 'RIDAM BAGUS TRANZ', 'WARINGINSARI BARAT.', 4, NULL, 'BE7019UU', 'Lampung', 'MERCEDES BENZ', 'MFJ831540SJ004605', '400959D0190376', '1.5', '1.5', '2.5', '2026-12-07', 5, '>15 hari keterlambatan', 5, '>15 hari keterlambatan', '2026-12-07', '4.0', '4.0', '2026-12-06 09:14:28', '2026-12-06 09:14:28'),
(2732, 378, 'RIDAM BAGUS TRANZ', 'WARINGINSARI BARAT.', 4, NULL, 'K7708OD', 'Lampung', 'HINO', 'MJERK8JSKNJN23634', 'J08EUFR23540', '1.5', '1.5', '2.5', '2026-12-07', 5, '>15 hari keterlambatan', 5, '>15 hari keterlambatan', '2026-12-07', '4.0', '4.0', '2026-12-06 09:14:28', '2026-12-06 09:14:28'),
(2733, 379, 'PT. AMANAH SEJAHTERA ABADI TRANSPORT', 'Rukti Endah, Lampung Tengah (Seputih raman)/ Jalan Pahlawan Purwekerto Seputih Raman Lampung Tengah.', 4, NULL, 'BE7753G', 'Lampung', 'HINO', 'MJERK8JSKNJN23489', 'J08EUFR16813', '1.5', '1.5', '2.5', '2026-12-07', 5, '>15 hari keterlambatan', 5, '>15 hari keterlambatan', '2026-12-07', '3.5', '4.0', '2026-12-06 09:14:28', '2026-12-06 09:14:28'),
(2734, 379, 'PT. AMANAH SEJAHTERA ABADI TRANSPORT', 'Rukti Endah, Lampung Tengah (Seputih raman)/ Jalan Pahlawan Purwekerto Seputih Raman Lampung Tengah.', 4, NULL, 'BE7969G', 'Lampung', 'MITSUBISHI', 'MHMFE84BEJ006632', '4D34TK00044', '1.5', '1.5', '2.5', '2026-12-07', 5, '>15 hari keterlambatan', 5, '>15 hari keterlambatan', '2026-12-07', '3.5', '4.0', '2026-12-06 09:14:28', '2026-12-06 09:14:28'),
(2735, 379, 'PT. AMANAH SEJAHTERA ABADI TRANSPORT', 'Rukti Endah, Lampung Tengah (Seputih raman)/ Jalan Pahlawan Purwekerto Seputih Raman Lampung Tengah.', 4, NULL, 'BE7859G', 'Lampung', 'HINO', 'MJERK8JSKFJN17343', 'J08EUFJ1401', '1.5', '1.5', '2.5', '2026-12-07', 5, '>15 hari keterlambatan', 5, '>15 hari keterlambatan', '2026-12-07', '3.5', '4.0', '2026-12-06 09:14:28', '2026-12-06 09:14:28'),
(2736, 379, 'PT. AMANAH SEJAHTERA ABADI TRANSPORT', 'Rukti Endah, Lampung Tengah (Seputih raman)/ Jalan Pahlawan Purwekerto Seputih Raman Lampung Tengah.', 4, NULL, 'BE7509G', 'Lampung', 'HINO', 'MJERK8JSKHJN19619', 'J08EUFJ78711', '1.5', '1.5', '2.5', '2026-12-07', 5, '>15 hari keterlambatan', 5, '>15 hari keterlambatan', '2026-12-07', '3.5', '4.0', '2026-12-06 09:14:28', '2026-12-06 09:14:28'),
(2737, 379, 'PT. AMANAH SEJAHTERA ABADI TRANSPORT', 'Rukti Endah, Lampung Tengah (Seputih raman)/ Jalan Pahlawan Purwekerto Seputih Raman Lampung Tengah.', 4, NULL, 'BE7105GC', 'Lampung', 'HINO', 'MJERK8JSKJJN20996', 'J08EUFJ91680', '1.5', '1.5', '2.5', '2026-12-07', 5, '>15 hari keterlambatan', 5, '>15 hari keterlambatan', '2026-12-07', '3.5', '4.0', '2026-12-06 09:14:28', '2026-12-06 09:14:28'),
(2738, 380, 'PT. BUAH JAYA MAKMUR', 'Dusun III Lampung Timur.', 4, NULL, 'BE7060NU', 'Lampung', 'HINO', 'MJERK8JSKLJN23224', 'J08EUFR15194', '1.5', '1.5', '2.5', '2026-12-07', 5, '>15 hari keterlambatan', 5, '>15 hari keterlambatan', '2026-12-07', '4.0', '4.0', '2026-12-06 09:14:28', '2026-12-06 09:14:28'),
(2739, 380, 'PT. BUAH JAYA MAKMUR', 'Dusun III Lampung Timur.', 4, NULL, 'BE7085NU', 'Lampung', 'HINO', 'MJERK8JSKLJN2161', 'J08EUFR14929', '1.5', '1.5', '2.5', '2026-12-07', 5, '>15 hari keterlambatan', 5, '>15 hari keterlambatan', '2026-12-07', '4.0', '4.0', '2026-12-06 09:14:28', '2026-12-06 09:14:28'),
(2740, 380, 'PT. BUAH JAYA MAKMUR', 'Dusun III Lampung Timur.', 4, NULL, 'BE7086NU', 'Lampung', 'HINO', 'MJERK8JSKKJN22739', 'J08EUFR11074', '1.5', '1.5', '2.5', '2026-12-07', 5, '>15 hari keterlambatan', 5, '>15 hari keterlambatan', '2026-12-07', '4.0', '4.0', '2026-12-06 09:14:28', '2026-12-06 09:14:28'),
(2741, 380, 'PT. BUAH JAYA MAKMUR', 'Dusun III Lampung Timur.', 4, NULL, 'BE7139NU', 'Lampung', 'HINO', 'MJERK8JSLPJP13766', 'J08EWDJ28150', '1.5', '1.5', '2.5', '2026-12-07', 5, '>15 hari keterlambatan', 5, '>15 hari keterlambatan', '2026-12-07', '4.0', '4.0', '2026-12-06 09:14:28', '2026-12-06 09:14:28'),
(2742, 380, 'PT. BUAH JAYA MAKMUR', 'Dusun III Lampung Timur.', 4, NULL, 'BE7207NU', 'Lampung', 'HIACE COMMUTER', 'JTFST22P7S0051379', '1KDB206253', '0.5', '1.5', '2.5', '2026-12-07', 5, '>15 hari keterlambatan', 5, '>15 hari keterlambatan', '2026-12-07', '4.0', '4.0', '2026-12-06 09:14:28', '2026-12-06 09:14:28'),
(2743, 381, 'EDI PUTRA', NULL, 4, NULL, 'AA7690OD', 'Lampung', 'ISUZU', 'MHCN1R81LPJ117029', 'G117029', '1.0', '1.5', '2.5', '2026-12-07', 5, '>15 hari keterlambatan', 5, '>15 hari keterlambatan', '2026-12-07', '4.0', '4.0', '2026-12-06 09:14:28', '2026-12-06 09:14:28'),
(2744, 381, 'EDI PUTRA', NULL, 4, NULL, 'AA7701OD', 'Lampung', 'HINO', 'MJERK8JSKGJN19422', 'J08EUFJ77998', '1.5', '1.5', '2.5', '2026-12-07', 5, '>15 hari keterlambatan', 5, '>15 hari keterlambatan', '2026-12-07', '4.0', '4.0', '2026-12-06 09:14:28', '2026-12-06 09:14:28'),
(2745, 381, 'EDI PUTRA', NULL, 4, NULL, 'S7626UW', 'Lampung', 'HINO', 'MJERK8JSKLJN23141', 'J08EUFR14711', '1.5', '1.5', '2.5', '2026-12-07', 5, '>15 hari keterlambatan', 5, '>15 hari keterlambatan', '2026-12-07', '4.0', '4.0', '2026-12-06 09:14:28', '2026-12-06 09:14:28'),
(2746, 382, 'PT. ROSALIA INDAH TRANSPORT', NULL, 4, NULL, 'AD7340OA', 'Solo', 'MERCEDES BENZ', 'MFJ368100MJ000157', '906998U1289653', '1.5', '1.5', '2.5', '2026-12-07', 5, '>15 hari keterlambatan', 5, '>15 hari keterlambatan', '2026-12-07', '4.0', '4.0', '2026-12-06 09:14:28', '2026-12-06 09:14:28'),
(2747, 382, 'PT. ROSALIA INDAH TRANSPORT', NULL, 4, NULL, 'AD7353OA', 'Solo', 'MERCEDES BENZ', 'MFJ368100MJ000199', '906998U1290438', '1.5', '1.5', '2.5', '2026-12-07', 5, '>15 hari keterlambatan', 5, '>15 hari keterlambatan', '2026-12-07', '4.0', '4.0', '2026-12-06 09:14:28', '2026-12-06 09:14:28'),
(2748, 382, 'PT. ROSALIA INDAH TRANSPORT', NULL, 4, NULL, 'AD7457OF', 'Solo', 'HINO', 'MJERM8JSLNJQ10050', 'J08EWDJ14428', '1.5', '1.5', '2.5', '2026-12-07', 5, '>15 hari keterlambatan', 5, '>15 hari keterlambatan', '2026-12-07', '4.0', '4.0', '2026-12-06 09:14:28', '2026-12-06 09:14:28'),
(2749, 382, 'PT. ROSALIA INDAH TRANSPORT', NULL, 4, NULL, 'AD7402OH', 'Solo', 'SCANIA', 'KKLK6X23DRK000490', '7421563', '1.5', '1.5', '2.5', '2026-12-07', 5, '>15 hari keterlambatan', 5, '>15 hari keterlambatan', '2026-12-07', '4.0', '4.0', '2026-12-06 09:14:28', '2026-12-06 09:14:28'),
(2750, 382, 'PT. ROSALIA INDAH TRANSPORT', NULL, 4, NULL, 'AD7403OH', 'Solo', 'SCANIA', 'MKLK6X23DRK000499', '7422686', '1.5', '1.5', '2.5', '2026-12-07', 5, '>15 hari keterlambatan', 5, '>15 hari keterlambatan', '2026-12-07', '4.0', '4.0', '2026-12-06 09:14:28', '2026-12-06 09:14:28'),
(2751, 382, 'PT. ROSALIA INDAH TRANSPORT', NULL, 4, NULL, 'AD7730OF', 'Solo', 'MERCEDES BENZ', 'MFJ831540RJ003613', '400959D0162373', '1.5', '1.5', '2.5', '2026-12-07', 5, '>15 hari keterlambatan', 5, '>15 hari keterlambatan', '2026-12-07', '4.0', '4.0', '2026-12-06 09:14:28', '2026-12-06 09:14:28');

-- --------------------------------------------------------

--
-- Table structure for table `kontaks`
--

CREATE TABLE `kontaks` (
  `id` bigint UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int UNSIGNED NOT NULL,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2014_10_12_000000_create_users_table', 1),
(2, '2014_10_12_100000_create_password_resets_table', 1),
(3, '2019_08_19_000000_create_failed_jobs_table', 1),
(4, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(5, '2026_11_04_000000_drop_unique_index_from_users_akses', 1),
(6, '2026_11_05_040420_create_kendaraans_table', 1),
(7, '2026_11_05_104755_create_perusahaans_table', 1),
(8, '2026_11_11_065909_add_foto_kendaraan_to_kendaraans_table', 1),
(9, '2026_11_13_054809_backfill_nama_perusahaan_kendaraan', 1),
(10, '2026_11_20_125345_create_pengemudis_table', 1),
(11, '2026_11_20_125832_create_kecelakaans_table', 1),
(12, '2026_11_20_125851_create_inspeksis_table', 1),
(13, '2026_11_20_125914_create_pemeriksaans_table', 1),
(14, '2026_11_23_212049_create_profils_table', 1),
(15, '2026_11_23_212228_create_kontaks_table', 1),
(16, '2026_11_24_020000_add_pengemudi_and_kecelakaan_ids_to_inspeksis_table', 1),
(17, '2026_11_24_020100_add_relation_ids_to_pemeriksaans_table', 1),
(18, '2026_11_28_001000_change_status_smkpau_values_to_integer', 1),
(19, '2026_11_28_002000_replace_vehicle_documents_with_statuses', 1),
(20, '2026_11_28_003000_add_inspeksi_label_and_score', 1),
(21, '2026_11_28_004000_change_pengemudi_sim_and_training_to_scores', 1),
(22, '2026_11_28_005000_change_kendaraan_terlibat_to_score', 1),
(23, '2026_11_28_006000_change_korban_to_score', 1),
(24, '2026_11_28_007000_change_inspeksi_sanksi_to_score', 1),
(25, '2026_11_28_008000_change_pemeriksaan_koreksi_to_score', 1),
(26, '2026_11_28_009000_change_pemeriksaan_verifikasi_and_status_penutupan_to_scores', 1),
(27, '2026_11_29_210000_swap_status_smkpau_values', 1),
(28, '2026_11_29_210500_swap_status_kps_values', 1),
(29, '2026_11_29_211000_swap_status_blue_values', 1),
(30, '2026_11_29_211500_swap_pengemudi_sim_values', 1),
(31, '2026_11_29_212000_swap_pengemudi_pelatihan_values', 1),
(32, '2026_11_29_212500_reverse_kendaraan_service_values', 1),
(33, '2026_11_29_213000_update_inspeksi_values', 1),
(34, '2026_11_29_213500_reverse_kecelakaan_korban_values', 1),
(35, '2026_11_29_214000_reverse_kecelakaan_vehicle_involvement_values', 1),
(36, '2026_11_29_214500_reverse_inspeksi_sanksi_values', 1),
(37, '2026_11_29_215000_reverse_pemeriksaan_koreksi_values', 1),
(38, '2026_11_29_215500_make_no_izin_penyelenggara_nullable', 1),
(39, '2026_11_29_231600_reclassify_pemeriksaan_status_penutupan_scores', 1),
(40, '2026_11_29_234300_reclassify_kecelakaan_victim_scores', 1),
(41, '2026_11_29_234500_reclassify_kendaraan_terlibat_scores', 1),
(42, '2026_11_29_235100_reclassify_pemeriksaan_koreksi_scores', 1),
(43, '2026_12_02_044000_add_severe_injury_score_to_kecelakaans_table', 2),
(44, '2026_12_02_051000_add_light_injury_score_to_kecelakaans_table', 2),
(45, '2026_12_02_121000_add_vehicle_damage_score_to_kecelakaans_table', 2),
(46, '2026_12_02_194700_make_company_contact_fields_nullable', 3),
(47, '2026_12_05_120000_update_smkpau_status_and_license_values', 4),
(48, '2026_12_05_123500_change_jenis_kendaraan_to_score', 5),
(49, '2026_12_05_124700_add_umur_kendaraan_to_kendaraans_table', 6),
(50, '2026_12_05_130000_drop_jenis_layanan_from_kendaraans_table', 7),
(51, '2026_12_05_130500_update_kendaraan_trayek_scores', 8),
(52, '2026_12_05_131000_change_kendaraan_service_to_score', 9),
(53, '2026_12_05_132000_change_jarak_tempuh_to_score', 10),
(55, '2026_12_05_133000_move_inspeksi_intensity_to_inspeksis_table', 11),
(56, '2026_12_05_134000_add_tanggal_akhir_kps_to_kendaraans_table', 12),
(57, '2026_12_05_134100_add_status_kps_label_to_kendaraans_table', 13),
(58, '2026_12_05_134200_add_tanggal_akhir_blue_to_kendaraans_table', 14),
(59, '2026_12_05_134300_add_status_blue_label_to_kendaraans_table', 15),
(60, '2026_12_05_211800_change_pengemudi_sim_score_to_four', 16),
(61, '2026_12_05_212500_update_pengemudi_education_scores', 17),
(62, '2026_12_05_213500_change_pengemudi_training_frequency_scores', 18),
(63, '2026_12_05_214500_change_pengemudi_health_certificate_to_scores', 19),
(64, '2026_12_05_220700_drop_kecelakaan_id_from_inspeksis_table', 20),
(65, '2026_12_05_223741_add_temuan_score_to_inspeksis_table', 21),
(66, '2026_12_05_224809_update_inspeksi_sanksi_scores', 22),
(67, '2026_12_05_234704_add_peran_dalam_kejadian_to_kecelakaans_table', 23),
(68, '2026_12_06_003803_remove_default_role_values_from_kecelakaans_table', 24),
(69, '2026_12_06_004402_remove_default_status_values_from_kendaraans_table', 25),
(70, '2026_12_06_005257_update_kendaraan_terlibat_scoring_on_kecelakaans_table', 26),
(71, '2026_12_06_005838_drop_accident_victim_and_injury_fields_from_kecelakaans_table', 27),
(72, '2026_12_06_010408_add_status_meninggal_dunia_to_kecelakaans_table', 28),
(73, '2026_12_06_011139_add_status_luka_berat_to_kecelakaans_table', 29),
(74, '2026_12_06_011444_add_status_luka_ringan_to_kecelakaans_table', 30),
(75, '2026_12_06_012042_update_vehicle_damage_scores_on_kecelakaans_table', 31),
(76, '2026_12_06_013157_replace_bts_waktu_with_waktu_penyelesaian_kecelakaan_on_kecelakaans_table', 32),
(77, '2026_12_06_014000_drop_koreksi_and_verifikasi_from_pemeriksaans_table', 33),
(78, '2026_12_06_014500_update_pemeriksaan_status_penutupan_scores', 34),
(79, '2026_12_06_015000_drop_inspeksi_id_from_pemeriksaans_table', 35),
(80, '2026_12_06_164000_make_pengemudi_name_nullable', 36);

-- --------------------------------------------------------

--
-- Table structure for table `password_resets`
--

CREATE TABLE `password_resets` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `pemeriksaans`
--

CREATE TABLE `pemeriksaans` (
  `id` bigint UNSIGNED NOT NULL,
  `perusahaan_id` int DEFAULT NULL,
  `kendaraan_id` int DEFAULT NULL,
  `status_penutupan` decimal(3,1) DEFAULT NULL,
  `catatan` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `pengemudi_id` int DEFAULT NULL,
  `kecelakaan_id` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pemeriksaans`
--

INSERT INTO `pemeriksaans` (`id`, `perusahaan_id`, `kendaraan_id`, `status_penutupan`, `catatan`, `created_at`, `updated_at`, `pengemudi_id`, `kecelakaan_id`) VALUES
(8, 350, 2565, '0.0', NULL, '2026-12-07 21:00:20', '2026-12-07 21:00:20', 750, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `pengemudis`
--

CREATE TABLE `pengemudis` (
  `id` bigint UNSIGNED NOT NULL,
  `kendaraan_id` int DEFAULT NULL,
  `perusahaan_id` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nama_pengemudi` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sim` smallint UNSIGNED DEFAULT NULL,
  `pendidikan` decimal(2,1) DEFAULT NULL,
  `pelatihan` smallint UNSIGNED DEFAULT NULL,
  `sk_jiwa_rohani` decimal(2,1) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `pendidikan_label` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pengemudis`
--

INSERT INTO `pengemudis` (`id`, `kendaraan_id`, `perusahaan_id`, `nama_pengemudi`, `sim`, `pendidikan`, `pelatihan`, `sk_jiwa_rohani`, `created_at`, `updated_at`, `pendidikan_label`) VALUES
(736, 2596, '351', 'SAHRI', 0, '1.0', 0, '0.0', '2026-12-07 20:46:24', '2026-12-07 20:46:24', 'SMA'),
(737, 2599, '351', NULL, 0, '2.0', 3, '3.0', '2026-12-07 20:46:24', '2026-12-07 20:46:24', 'Tidak Ada'),
(738, 2604, '351', 'DEDI IRAWAN', 0, '2.0', 3, '3.0', '2026-12-07 20:46:24', '2026-12-07 20:46:24', 'Tidak Ada'),
(739, 2602, '351', 'ARDI PRADIKA', 0, '2.0', 3, '3.0', '2026-12-07 20:46:24', '2026-12-07 20:46:24', 'Tidak Ada'),
(740, 2601, '351', 'ZAENAL MUTHOLIB', 0, '2.0', 3, '3.0', '2026-12-07 20:46:24', '2026-12-07 20:46:24', 'Tidak Ada'),
(741, 2600, '351', 'SUHENDRA', 0, '2.0', 3, '3.0', '2026-12-07 20:46:24', '2026-12-07 20:46:24', 'Tidak Ada'),
(742, 2603, '351', NULL, 0, '2.0', 3, '3.0', '2026-12-07 20:46:24', '2026-12-07 20:46:24', 'Tidak Ada'),
(743, 2598, '351', 'DEDI MULASA', 0, '2.0', 3, '3.0', '2026-12-07 20:46:24', '2026-12-07 20:46:24', 'Tidak Ada'),
(744, 2597, '351', 'SUHARDI', 0, '2.0', 3, '3.0', '2026-12-07 20:46:24', '2026-12-07 20:46:24', 'Tidak Ada'),
(745, 2566, '350', 'SUBARMO', 0, '1.0', 3, '0.0', '2026-12-07 20:46:24', '2026-12-07 20:46:24', 'SMA'),
(746, 2567, '350', 'SUGIRI', 0, '1.0', 3, '0.0', '2026-12-07 20:46:24', '2026-12-07 20:46:24', 'SMA'),
(747, 2568, '350', 'DWI HENDARTO', 0, '1.0', 0, '0.0', '2026-12-07 20:46:24', '2026-12-07 20:46:24', 'SMA'),
(748, 2569, '350', 'MISDIYONO', 0, '1.0', 3, '0.0', '2026-12-07 20:46:24', '2026-12-07 20:46:24', 'SMA'),
(749, 2570, '350', 'SUYANTO', 0, '1.0', 3, '0.0', '2026-12-07 20:46:24', '2026-12-07 20:46:24', 'SMA'),
(750, 2565, '350', 'M. LAZIM SEMBIRING', 0, '1.0', 3, '0.0', '2026-12-07 20:46:24', '2026-12-07 20:46:24', 'SMA'),
(751, 2571, '350', 'KOMARI', 0, '1.0', 3, '0.0', '2026-12-07 20:46:24', '2026-12-07 20:46:24', 'SMA'),
(752, 2572, '350', 'ROSYID ROCHMADI', 0, '1.0', 3, '0.0', '2026-12-07 20:46:24', '2026-12-07 20:46:24', 'SMA'),
(753, 2573, '350', 'PITOYO', 0, '1.0', 3, '0.0', '2026-12-07 20:46:24', '2026-12-07 20:46:24', 'SMA'),
(754, 2574, '350', 'HENDARTO PUTRO', 0, '1.0', 3, '0.0', '2026-12-07 20:46:24', '2026-12-07 20:46:24', 'SMA'),
(755, 2575, '350', 'NYOMAN', 0, '1.0', 0, '0.0', '2026-12-07 20:46:24', '2026-12-07 20:46:24', 'SMA'),
(756, 2577, '350', 'AGUS MAHARDIKA', 0, '1.0', 3, '0.0', '2026-12-07 20:46:24', '2026-12-07 20:46:24', 'SMA'),
(757, 2578, '350', 'RAHMAN', 0, '1.0', 3, '0.0', '2026-12-07 20:46:24', '2026-12-07 20:46:24', 'SMA'),
(758, 2577, '350', 'LIUNSAH', 0, '1.0', 3, '0.0', '2026-12-07 20:46:24', '2026-12-07 20:46:24', 'SMA'),
(759, 2580, '350', 'RAHMAN', 0, '1.0', 3, '0.0', '2026-12-07 20:46:24', '2026-12-07 20:46:24', 'SMA'),
(760, 2581, '350', 'RAHMAN', 0, '1.0', 3, '0.0', '2026-12-07 20:46:24', '2026-12-07 20:46:24', 'SMA'),
(761, 2582, '350', 'ISKANDAR', 0, '1.0', 3, '0.0', '2026-12-07 20:46:24', '2026-12-07 20:46:24', 'SMA'),
(762, 2583, '350', 'AGUS PRIYANTO', 0, '1.0', 3, '0.0', '2026-12-07 20:46:24', '2026-12-07 20:46:24', 'SMA'),
(763, 2584, '350', 'SUTRIYONO', 0, '1.0', 3, '0.0', '2026-12-07 20:46:24', '2026-12-07 20:46:24', 'SMA'),
(764, 2585, '350', 'REPELITA TARIGAN', 0, '1.0', 3, '0.0', '2026-12-07 20:46:24', '2026-12-07 20:46:24', 'SMA'),
(765, 2586, '350', 'YANTO ASMAWI', 0, '1.0', 3, '0.0', '2026-12-07 20:46:24', '2026-12-07 20:46:24', 'SMA'),
(766, 2587, '350', 'RIYANDI', 0, '1.0', 3, '0.0', '2026-12-07 20:46:24', '2026-12-07 20:46:24', 'SMA'),
(767, 2588, '350', 'ENDRA SETIAWAN', 0, '1.0', 3, '0.0', '2026-12-07 20:46:24', '2026-12-07 20:46:24', 'SMA'),
(768, 2589, '350', 'HERI', 0, '1.0', 3, '0.0', '2026-12-07 20:46:24', '2026-12-07 20:46:24', 'SMA'),
(769, 2590, '350', 'M IMAM', 0, '1.0', 3, '0.0', '2026-12-07 20:46:24', '2026-12-07 20:46:24', 'SMA'),
(770, 2591, '350', 'RAHMAT', 0, '1.0', 3, '0.0', '2026-12-07 20:46:24', '2026-12-07 20:46:24', 'SMA'),
(771, 2592, '350', 'TEGUH SASONGKO', 0, '1.0', 3, '0.0', '2026-12-07 20:46:24', '2026-12-07 20:46:24', 'SMA'),
(772, 2593, '350', 'MUGIYONO', 0, '1.0', 3, '0.0', '2026-12-07 20:46:24', '2026-12-07 20:46:24', 'SMA'),
(773, 2594, '350', 'MUGIYONO', 0, '1.0', 3, '0.0', '2026-12-07 20:46:24', '2026-12-07 20:46:24', 'SMA'),
(774, 2595, '350', 'MUGIYONO', 0, '1.0', 3, '0.0', '2026-12-07 20:46:24', '2026-12-07 20:46:24', 'SMA'),
(775, 2609, '356', 'KOMANG WIDASTRA', 0, '0.5', 0, '0.0', '2026-12-07 20:46:24', '2026-12-07 20:46:24', 'SMP'),
(776, 2607, '356', 'I GEDE MADE SUPARDI', 0, '1.0', 0, '0.0', '2026-12-07 20:46:24', '2026-12-07 20:46:24', 'SMA'),
(777, 2606, '356', 'WAYAN BUDI ARIANTO', 0, '1.0', 0, '0.0', '2026-12-07 20:46:24', '2026-12-07 20:46:24', 'SMA'),
(778, 2608, '356', 'I KADEK GUNAWAN', 0, '0.5', 0, '0.0', '2026-12-07 20:46:24', '2026-12-07 20:46:24', 'SD'),
(779, 2610, '356', NULL, 4, '2.0', 3, '3.0', '2026-12-07 20:46:24', '2026-12-07 20:46:24', 'Tidak Ada'),
(780, 2611, '356', 'WAYAN MANDITA', 0, '0.5', 0, '0.0', '2026-12-07 20:46:24', '2026-12-07 20:46:24', 'SD'),
(781, 2612, '356', 'WIBI YULIANTO', 0, '1.0', 0, '0.0', '2026-12-07 20:46:24', '2026-12-07 20:46:24', 'SMA'),
(782, 2607, '356', NULL, 4, '2.0', 3, '3.0', '2026-12-07 20:46:24', '2026-12-07 20:46:24', 'Tidak Ada'),
(783, 2613, '357', 'ADIT M. IKHSAN', 0, '1.0', 0, '0.0', '2026-12-07 20:46:24', '2026-12-07 20:46:24', 'SMA'),
(784, 2614, '357', 'SOFWAN HARI', 0, '1.0', 0, '0.0', '2026-12-07 20:46:24', '2026-12-07 20:46:24', 'SMA'),
(785, 2615, '357', 'IMAM BASYORI', 0, '1.0', 0, '0.0', '2026-12-07 20:46:24', '2026-12-07 20:46:24', 'SMA'),
(786, 2616, '357', 'STIAWAN YUDHA', 0, '1.0', 0, '0.0', '2026-12-07 20:46:24', '2026-12-07 20:46:24', 'SMA'),
(787, 2617, '357', 'BAMBANG IRAWAN', 0, '1.0', 0, '0.0', '2026-12-07 20:46:24', '2026-12-07 20:46:24', 'SMA'),
(788, 2618, '357', 'AGUNG PRASETYO', 0, '1.0', 0, '0.0', '2026-12-07 20:46:24', '2026-12-07 20:46:24', 'SMA'),
(789, 2619, '357', 'YUDI SETIAWAN', 0, '1.0', 0, '0.0', '2026-12-07 20:46:24', '2026-12-07 20:46:24', 'SMA'),
(790, 2620, '357', 'STIAWAN YOKO DWITAMA', 0, '1.0', 0, '0.0', '2026-12-07 20:46:24', '2026-12-07 20:46:24', 'SMA'),
(791, 2621, '357', 'MARTAYUDA', 0, '1.0', 0, '0.0', '2026-12-07 20:46:24', '2026-12-07 20:46:24', 'SMA'),
(792, 2622, '357', 'RIDWAN', 0, '1.0', 0, '0.0', '2026-12-07 20:46:24', '2026-12-07 20:46:24', 'SMA'),
(793, 2623, '357', 'JUNAIDI', 0, '1.0', 0, '0.0', '2026-12-07 20:46:24', '2026-12-07 20:46:24', 'SMA'),
(794, 2624, '357', 'YANTONI', 0, '1.0', 0, '0.0', '2026-12-07 20:46:24', '2026-12-07 20:46:24', 'SMA'),
(795, 2625, '357', 'RUSMADI', 0, '1.0', 0, '0.0', '2026-12-07 20:46:24', '2026-12-07 20:46:24', 'SMA'),
(796, 2626, '357', 'M. SUPRIADI', 0, '1.0', 0, '0.0', '2026-12-07 20:46:24', '2026-12-07 20:46:24', 'SMA'),
(797, 2627, '357', 'HAIRIL AFANDI', 0, '1.0', 0, '0.0', '2026-12-07 20:46:24', '2026-12-07 20:46:24', 'SMA'),
(798, 2628, '357', 'RUDI YUANDIKA', 0, '1.0', 0, '0.0', '2026-12-07 20:46:24', '2026-12-07 20:46:24', 'SMA'),
(799, 2629, '357', 'EDI KURBA', 0, '1.0', 0, '0.0', '2026-12-07 20:46:24', '2026-12-07 20:46:24', 'SMA'),
(800, 2630, '357', 'ISCHAK', 0, '1.0', 0, '0.0', '2026-12-07 20:46:24', '2026-12-07 20:46:24', 'SMA'),
(801, 2631, '357', 'RINTO WAHYU', 0, '1.0', 0, '0.0', '2026-12-07 20:46:24', '2026-12-07 20:46:24', 'SMA'),
(802, 2632, '357', 'ARIF NURROHMAN', 0, '1.0', 0, '0.0', '2026-12-07 20:46:24', '2026-12-07 20:46:24', 'SMA'),
(803, 2633, '357', 'ARIF NURROHMAN', 0, '1.0', 0, '0.0', '2026-12-07 20:46:24', '2026-12-07 20:46:24', 'SMA'),
(804, 2634, '357', 'HASBULLAH', 0, '1.0', 0, '0.0', '2026-12-07 20:46:24', '2026-12-07 20:46:24', 'SMA'),
(805, 2635, '357', 'SUKMA JAYA', 0, '1.0', 0, '0.0', '2026-12-07 20:46:24', '2026-12-07 20:46:24', 'SMA'),
(806, 2636, '357', 'YAHYA SYARIF', 0, '1.0', 0, '0.0', '2026-12-07 20:46:24', '2026-12-07 20:46:24', 'SMA'),
(807, 2637, '357', 'I GEDE SUDIARTHA', 0, '1.0', 0, '0.0', '2026-12-07 20:46:24', '2026-12-07 20:46:24', 'SMA'),
(808, 2638, '357', 'ALAMSYAH', 0, '1.0', 0, '0.0', '2026-12-07 20:46:24', '2026-12-07 20:46:24', 'SMA'),
(809, 2639, '357', 'ERWIN', 0, '1.0', 0, '0.0', '2026-12-07 20:46:24', '2026-12-07 20:46:24', 'SMA'),
(810, 2640, '357', 'FAHRUDIN', 0, '1.0', 0, '0.0', '2026-12-07 20:46:24', '2026-12-07 20:46:24', 'SMA'),
(811, 2641, '357', 'AGUS SUMITRO', 0, '1.0', 0, '0.0', '2026-12-07 20:46:24', '2026-12-07 20:46:24', 'SMA'),
(812, 2642, '357', 'I MADE ARYA', 0, '1.0', 0, '0.0', '2026-12-07 20:46:24', '2026-12-07 20:46:24', 'SMA'),
(813, 2643, '357', 'H. BUDI ANTONI', 0, '1.0', 0, '0.0', '2026-12-07 20:46:24', '2026-12-07 20:46:24', 'SMA'),
(814, 2644, '357', 'HERRY SAPUTRA', 0, '1.0', 0, '0.0', '2026-12-07 20:46:24', '2026-12-07 20:46:24', 'SMA'),
(815, 2645, '357', 'ERLAN', 0, '1.0', 0, '0.0', '2026-12-07 20:46:24', '2026-12-07 20:46:24', 'SMA'),
(816, 2646, '357', 'ILYANI', 0, '1.0', 0, '0.0', '2026-12-07 20:46:24', '2026-12-07 20:46:24', 'SMA'),
(817, 2647, '357', 'ROBERT DARMAWAN', 0, '1.0', 0, '0.0', '2026-12-07 20:46:24', '2026-12-07 20:46:24', 'SMA'),
(818, 2648, '357', 'HERWAN', 0, '1.0', 0, '0.0', '2026-12-07 20:46:24', '2026-12-07 20:46:24', 'SMA'),
(819, 2649, '357', 'MAHYUDIN', 0, '1.0', 0, '0.0', '2026-12-07 20:46:24', '2026-12-07 20:46:24', 'SMA'),
(820, 2650, '357', 'JAMRES', 0, '1.0', 0, '0.0', '2026-12-07 20:46:24', '2026-12-07 20:46:24', 'SMA'),
(821, 2651, '357', 'I MADE BUDI', 0, '1.0', 0, '0.0', '2026-12-07 20:46:24', '2026-12-07 20:46:24', 'SMA'),
(822, 2652, '357', 'HERMANSYAH A.', 0, '1.0', 0, '0.0', '2026-12-07 20:46:24', '2026-12-07 20:46:24', 'SMA'),
(823, 2653, '357', 'PERAYAAN POHAN', 0, '1.0', 0, '0.0', '2026-12-07 20:46:24', '2026-12-07 20:46:24', 'SMA'),
(824, 2654, '357', 'HERMANSYAH B.', 0, '1.0', 0, '0.0', '2026-12-07 20:46:24', '2026-12-07 20:46:24', 'SMA'),
(825, 2655, '357', 'LUKITO P.', 0, '1.0', 0, '0.0', '2026-12-07 20:46:24', '2026-12-07 20:46:24', 'SMA'),
(826, 2656, '357', 'SUKIMAN', 0, '1.0', 0, '0.0', '2026-12-07 20:46:24', '2026-12-07 20:46:24', 'SMA'),
(827, 2657, '357', 'BUDIONO', 0, '1.0', 0, '0.0', '2026-12-07 20:46:24', '2026-12-07 20:46:24', 'SMA'),
(828, 2658, '357', 'TRIO AGUNG', 0, '1.0', 0, '0.0', '2026-12-07 20:46:24', '2026-12-07 20:46:24', 'SMA'),
(829, 2659, '357', 'SUROSO', 0, '1.0', 0, '0.0', '2026-12-07 20:46:24', '2026-12-07 20:46:24', 'SMA'),
(830, 2660, '357', 'AGUNG BROTO', 0, '1.0', 0, '0.0', '2026-12-07 20:46:24', '2026-12-07 20:46:24', 'SMA'),
(831, 2661, '358', 'SUNARDI', 0, '1.0', 3, '3.0', '2026-12-07 20:46:24', '2026-12-07 20:46:24', 'SMA'),
(832, 2670, '366', 'JAJANG ANGGARA', 0, '1.0', 3, '3.0', '2026-12-07 20:46:24', '2026-12-07 20:46:24', 'SMA'),
(833, 2671, '366', 'ASEP SUPRIADI', 0, '1.0', 0, '0.0', '2026-12-07 20:46:24', '2026-12-07 20:46:24', 'SMA'),
(834, 2676, '368', 'MUJIONO', 0, '1.0', 0, '0.0', '2026-12-07 20:46:24', '2026-12-07 20:46:24', 'SMA'),
(835, 2675, '368', 'RAMDANI', 0, '1.0', 0, '0.0', '2026-12-07 20:46:24', '2026-12-07 20:46:24', 'SMA'),
(836, 2674, '368', 'RIO FERISTIA RANTHOMI', 0, '1.0', 0, '0.0', '2026-12-07 20:46:24', '2026-12-07 20:46:24', 'SMA'),
(837, 2673, '368', 'EDI KURNIAWAN', 0, '1.0', 0, '0.0', '2026-12-07 20:46:24', '2026-12-07 20:46:24', 'SMA'),
(838, 2672, '368', 'MUNASIR', 0, '2.0', 3, '3.0', '2026-12-07 20:46:24', '2026-12-07 20:46:24', 'Tidak Ada'),
(839, 2700, '370', 'SUHARTONO', 0, '1.0', 3, '3.0', '2026-12-07 20:46:24', '2026-12-07 20:46:24', 'SMA'),
(840, 2701, '370', 'RIBUT', 0, '1.0', 3, '3.0', '2026-12-07 20:46:24', '2026-12-07 20:46:24', 'SMA'),
(841, 2702, '370', 'RIBUT', 0, '1.0', 3, '3.0', '2026-12-07 20:46:24', '2026-12-07 20:46:24', 'SMA'),
(842, 2704, '371', NULL, 0, '1.0', 0, '0.0', '2026-12-07 20:46:24', '2026-12-07 20:46:24', 'SMA'),
(843, 2705, '371', NULL, 0, '1.0', 0, '0.0', '2026-12-07 20:46:24', '2026-12-07 20:46:24', 'SMA'),
(844, 2706, '371', NULL, 0, '1.0', 0, '0.0', '2026-12-07 20:46:24', '2026-12-07 20:46:24', 'SMA'),
(845, 2707, '371', NULL, 0, '1.0', 0, '0.0', '2026-12-07 20:46:24', '2026-12-07 20:46:24', 'SMA'),
(846, 2708, '371', NULL, 0, '1.0', 0, '0.0', '2026-12-07 20:46:24', '2026-12-07 20:46:24', 'SMA'),
(847, 2709, '371', NULL, 0, '1.0', 0, '0.0', '2026-12-07 20:46:24', '2026-12-07 20:46:24', 'SMA'),
(848, 2710, '372', 'REKKI RAHMATULLAH', 0, '1.0', 3, '0.0', '2026-12-07 20:46:24', '2026-12-07 20:46:24', 'SMA'),
(849, 2711, '372', 'AHMAD BUIDONO', 0, '1.0', 3, '0.0', '2026-12-07 20:46:24', '2026-12-07 20:46:24', 'SMA'),
(850, 2712, '372', 'ABDUR RAHMAN KHOLIL', 0, '1.0', 3, '0.0', '2026-12-07 20:46:24', '2026-12-07 20:46:24', 'SMA'),
(851, 2713, '372', 'MEI RENDRA', 0, '1.0', 3, '0.0', '2026-12-07 20:46:24', '2026-12-07 20:46:24', 'SMA'),
(852, 2714, '372', 'BAGUS KURNIAWAN', 0, '1.0', 3, '0.0', '2026-12-07 20:46:24', '2026-12-07 20:46:24', 'SMA'),
(853, 2715, '372', 'IRWANTO', 0, '1.0', 3, '0.0', '2026-12-07 20:46:24', '2026-12-07 20:46:24', 'SMA'),
(854, 2716, '372', 'DENI SETIAWAN', 0, '1.0', 3, '0.0', '2026-12-07 20:46:24', '2026-12-07 20:46:24', 'SMA'),
(855, 2717, '372', 'HENDRI SAPUTRA', 0, '1.0', 3, '0.0', '2026-12-07 20:46:24', '2026-12-07 20:46:24', 'SMA'),
(856, 2718, '372', 'YOGI IRAWAN', 0, '1.0', 3, '0.0', '2026-12-07 20:46:24', '2026-12-07 20:46:24', 'SMA'),
(857, 2719, '372', 'AGUS SETIAWAN', 0, '1.0', 3, '0.0', '2026-12-07 20:46:24', '2026-12-07 20:46:24', 'SMA'),
(858, 2720, '372', 'MULYAWAN', 0, '1.0', 3, '0.0', '2026-12-07 20:46:24', '2026-12-07 20:46:24', 'SMA'),
(859, 2721, '372', 'RAMA SNADOPA', 0, '1.0', 3, '0.0', '2026-12-07 20:46:24', '2026-12-07 20:46:24', 'SMA'),
(860, 2722, '372', 'IRWANTO', 0, '1.0', 3, '0.0', '2026-12-07 20:46:24', '2026-12-07 20:46:24', 'SMA'),
(861, 2723, '372', 'BAMBANG HERMANTO', 0, '1.0', 3, '0.0', '2026-12-07 20:46:24', '2026-12-07 20:46:24', 'SMA'),
(862, 2724, '372', 'MUHAMMAD TEGAR SAEFULLOH', 0, '1.0', 3, '0.0', '2026-12-07 20:46:24', '2026-12-07 20:46:24', 'SMA'),
(863, 2727, '376', NULL, 4, '2.0', 3, '3.0', '2026-12-07 20:46:24', '2026-12-07 20:46:24', 'Tidak Ada'),
(864, 2728, '376', NULL, 4, '2.0', 3, '3.0', '2026-12-07 20:46:24', '2026-12-07 20:46:24', 'Tidak Ada'),
(865, 2729, '376', NULL, 4, '2.0', 3, '3.0', '2026-12-07 20:46:24', '2026-12-07 20:46:24', 'Tidak Ada'),
(866, 2730, '376', NULL, 4, '2.0', 3, '3.0', '2026-12-07 20:46:24', '2026-12-07 20:46:24', 'Tidak Ada'),
(867, 2677, '369', 'ENENG SETIANA SALIM', 0, '1.0', 0, '3.0', '2026-12-07 20:46:24', '2026-12-07 20:46:24', 'SMA'),
(868, 2678, '369', NULL, 4, '2.0', 3, '3.0', '2026-12-07 20:46:24', '2026-12-07 20:46:24', 'Tidak Ada'),
(869, 2679, '369', NULL, 4, '2.0', 3, '3.0', '2026-12-07 20:46:24', '2026-12-07 20:46:24', 'Tidak Ada'),
(870, 2680, '369', 'HIDAYAT SAPUTRA', 0, '1.0', 3, '3.0', '2026-12-07 20:46:24', '2026-12-07 20:46:24', 'SMA'),
(871, 2681, '369', 'HIDAYAT SAPUTRA', 0, '1.0', 3, '3.0', '2026-12-07 20:46:24', '2026-12-07 20:46:24', 'SMA'),
(872, 2682, '369', NULL, 4, '2.0', 3, '3.0', '2026-12-07 20:46:24', '2026-12-07 20:46:24', 'Tidak Ada'),
(873, 2683, '369', 'RANI', 4, '1.0', 3, '3.0', '2026-12-07 20:46:24', '2026-12-07 20:46:24', 'SMA'),
(874, 2684, '369', NULL, 4, '2.0', 3, '3.0', '2026-12-07 20:46:24', '2026-12-07 20:46:24', 'Tidak Ada'),
(875, 2685, '369', NULL, 4, '2.0', 3, '3.0', '2026-12-07 20:46:24', '2026-12-07 20:46:24', 'Tidak Ada'),
(876, 2686, '369', NULL, 4, '2.0', 3, '3.0', '2026-12-07 20:46:24', '2026-12-07 20:46:24', 'Tidak Ada'),
(877, 2687, '369', 'FAJAR APRIYANTO', 0, '1.0', 3, '3.0', '2026-12-07 20:46:24', '2026-12-07 20:46:24', 'SMA'),
(878, 2688, '369', 'RICHO INDRAWAN', 0, '1.0', 3, '3.0', '2026-12-07 20:46:24', '2026-12-07 20:46:24', 'SMA'),
(879, 2689, '369', NULL, 4, '2.0', 3, '3.0', '2026-12-07 20:46:24', '2026-12-07 20:46:24', 'Tidak Ada'),
(880, 2690, '369', 'AMRIZAL', 0, '1.0', 3, '3.0', '2026-12-07 20:46:24', '2026-12-07 20:46:24', 'SMA'),
(881, 2690, '369', NULL, 4, '2.0', 3, '3.0', '2026-12-07 20:46:24', '2026-12-07 20:46:24', 'Tidak Ada'),
(882, 2692, '369', 'AGUS WINARTO', 0, '1.0', 3, '3.0', '2026-12-07 20:46:24', '2026-12-07 20:46:24', 'SMA'),
(883, 2693, '369', 'DENI IRAWAN', 0, '1.0', 3, '3.0', '2026-12-07 20:46:24', '2026-12-07 20:46:24', 'SMA'),
(884, 2694, '369', 'MAWAN HIDAYAT', 0, '1.0', 3, '3.0', '2026-12-07 20:46:24', '2026-12-07 20:46:24', 'SMA'),
(885, 2695, '369', 'MAWAN HIDAYAT', 0, '1.0', 3, '3.0', '2026-12-07 20:46:24', '2026-12-07 20:46:24', 'SMA'),
(886, 2696, '369', 'MAWAN HIDAYAT', 0, '1.0', 3, '3.0', '2026-12-07 20:46:24', '2026-12-07 20:46:24', 'SMA'),
(887, 2697, '369', 'MAWAN HIDAYAT', 0, '1.0', 3, '3.0', '2026-12-07 20:46:24', '2026-12-07 20:46:24', 'SMA'),
(888, 2698, '369', 'AFRIZON', 0, '1.0', 3, '3.0', '2026-12-07 20:46:24', '2026-12-07 20:46:24', 'SMA'),
(889, 2699, '369', 'SUPRIYANTO', 0, '1.0', 3, '3.0', '2026-12-07 20:46:24', '2026-12-07 20:46:24', 'SMA'),
(890, 2731, '378', NULL, 4, '2.0', 3, '3.0', '2026-12-07 20:46:24', '2026-12-07 20:46:24', 'Tidak Ada'),
(891, 2732, '378', NULL, 4, '2.0', 3, '3.0', '2026-12-07 20:46:24', '2026-12-07 20:46:24', 'Tidak Ada'),
(892, 2733, '379', 'SUPARNO', 0, '1.0', 0, '0.0', '2026-12-07 20:46:24', '2026-12-07 20:46:24', 'SMA'),
(893, 2734, '379', 'SUKARNO', 0, '1.0', 0, '0.0', '2026-12-07 20:46:24', '2026-12-07 20:46:24', 'SMA'),
(894, 2735, '379', 'FEBRIZAL', 0, '1.0', 0, '0.0', '2026-12-07 20:46:24', '2026-12-07 20:46:24', 'SMA'),
(895, 2736, '379', 'EDY GUNARTO', 0, '1.0', 0, '0.0', '2026-12-07 20:46:24', '2026-12-07 20:46:24', 'SMA'),
(896, 2737, '379', 'SYAIFUL ANWAR', 0, '1.0', 0, '0.0', '2026-12-07 20:46:24', '2026-12-07 20:46:24', 'SMA'),
(897, 2746, '382', 'GUNAWAN', 0, '1.0', 0, '0.0', '2026-12-07 20:46:24', '2026-12-07 20:46:24', 'SMA'),
(898, 2749, '382', 'ALI AFANDI', 0, '1.0', 0, '0.0', '2026-12-07 20:46:24', '2026-12-07 20:46:24', 'SMA'),
(899, 2750, '382', 'MAKSUM', 0, '1.0', 0, '0.0', '2026-12-07 20:46:24', '2026-12-07 20:46:24', 'SMA'),
(900, 2751, '382', 'SUKITO', 0, '1.0', 0, '0.0', '2026-12-07 20:46:24', '2026-12-07 20:46:24', 'SMA'),
(901, 2738, '380', 'RYAN BENTARA', 0, '1.0', 3, '3.0', '2026-12-07 20:46:24', '2026-12-07 20:46:24', 'SMA'),
(902, 2739, '380', 'UJANG THOHARI', 0, '1.0', 3, '3.0', '2026-12-07 20:46:24', '2026-12-07 20:46:24', 'SMA'),
(903, 2740, '380', 'JOKO SUSILO', 0, '1.0', 3, '3.0', '2026-12-07 20:46:24', '2026-12-07 20:46:24', 'SMA'),
(904, 2741, '380', 'ARIS YUSWANTORO', 0, '1.0', 3, '3.0', '2026-12-07 20:46:24', '2026-12-07 20:46:24', 'SMA'),
(905, 2742, '380', 'BUDIONO', 0, '1.0', 3, '3.0', '2026-12-07 20:46:24', '2026-12-07 20:46:24', 'SMA'),
(906, 2743, '381', NULL, 4, '2.0', 3, '3.0', '2026-12-07 20:46:24', '2026-12-07 20:46:24', 'Tidak Ada'),
(907, 2744, '381', NULL, 4, '2.0', 3, '3.0', '2026-12-07 20:46:24', '2026-12-07 20:46:24', 'Tidak Ada'),
(908, 2745, '381', NULL, 4, '2.0', 3, '3.0', '2026-12-07 20:46:24', '2026-12-07 20:46:24', 'Tidak Ada'),
(909, 2725, '374', 'RIKO', 0, '1.0', 3, '3.0', '2026-12-07 20:46:24', '2026-12-07 20:46:24', 'SMA'),
(910, 2726, '374', 'CECEP', 0, '1.0', 3, '3.0', '2026-12-07 20:46:24', '2026-12-07 20:46:24', 'SMA');

-- --------------------------------------------------------

--
-- Table structure for table `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tokenable_id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `abilities` text COLLATE utf8mb4_unicode_ci,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `perusahaans`
--

CREATE TABLE `perusahaans` (
  `id` bigint UNSIGNED NOT NULL,
  `nama_perusahaan` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `alamat_perusahaan` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nama_pemilik_perusahaan` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nohp_perusahaan` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email_perusahaan` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `no_izin_penyelenggara` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status_smkpau_perusahaan` smallint UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `perusahaans`
--

INSERT INTO `perusahaans` (`id`, `nama_perusahaan`, `alamat_perusahaan`, `nama_pemilik_perusahaan`, `nohp_perusahaan`, `email_perusahaan`, `no_izin_penyelenggara`, `status_smkpau_perusahaan`, `created_at`, `updated_at`) VALUES
(350, 'PT. PUSPA JAYA TRANSPORT', 'Jl. Soekarno Hatta No. 3, Rajabasa, Bandar Lampung.', 'Ketut Pasek', '0721783111', 'puspajaya.po@gmail.com', 'NIPO123', 0, '2026-12-06 07:43:49', '2026-12-06 07:43:49'),
(351, 'PT. KURNIAWAN SIDIQ TRANS', 'Jl. Padat Karya Sinar Harapan Lk Ii Rt/rw.010/ Kel. Rajabasa Jaya Kec. Rajabasa Bandar Lampung.', 'Khairobi', '089612631160', NULL, NULL, 4, '2026-12-06 07:43:50', '2026-12-06 07:43:50'),
(352, 'PT. EFISIEN PUTRA MANDIRI', 'Jl. Ethanol Rt 002 Rw 001 Kp Warga Makmur Jaya Kec. Banjar Agung Kab. Tulang Bawang Lampung.', 'I Gusti Putu Rio', '085357549888', NULL, NULL, 4, '2026-12-06 07:43:50', '2026-12-06 07:43:50'),
(353, 'PT. KRUI PUTRA PERDANA', 'Jalan Padat Karya, Rajabasa.', 'Abdullah Mahmud', '089612631160', NULL, NULL, 4, '2026-12-06 07:43:50', '2026-12-06 07:43:50'),
(354, 'PT. PUTRA MINANGA EXPRESS', 'Jln. Gunung Dempo Gg. Omega No.40 Kel. Perumnas Way Halim, Kec. Way Halim. Kota Bandar Lampung. Provinsi Lampung.', 'Reza Dwifitriansyah', '08127354160', NULL, NULL, 4, '2026-12-06 07:43:51', '2026-12-06 07:43:51'),
(355, 'PT. GUMARANG JAYA BERSAMA', 'Jalan Zainal Abidin Pagar Alam No. 99 Rt 003 Lk I Labuhan Ratu Kota Bandar Lampung.', 'Yulianto', '081272022251', NULL, NULL, 4, '2026-12-06 07:43:51', '2026-12-06 07:43:51'),
(356, 'PT. SINGA RAJA PUTRA INDAH', 'Dusun Banjar Tengah Rt.006 Rw 002 Desa/kel Sakti Buana Kec. Seputih Banyak Kab. Lampung Tengah.', 'I Ketut Budi Astawa', '08117370747', NULL, NULL, 4, '2026-12-06 07:43:52', '2026-12-06 07:43:52'),
(357, 'PERUM DAMRI CABANG BANDAR LAMPUNG', 'Jl Kapt. Abdul Haq No. 28 Kel. Rajabasa Kec. Rajabasa Kota Bandar Lampung.', 'Perum DAMRI', '085809826433', NULL, NULL, 4, '2026-12-06 07:43:52', '2026-12-06 07:43:52'),
(358, 'PT. SAMI JAYA PUTRA', 'Lingkungan VI, Desa/Kelurahan Bukit Kemuning, Kec. Bukit Kemuning,\nKab. Lampung Utara, Provinsi Lampung.', 'Husni Priyatna/Husein/Hj. Idrus', '087821000406', NULL, NULL, 4, '2026-12-06 07:43:52', '2026-12-06 07:43:52'),
(359, 'PT. RAJA BASA UTAMA', 'Jl. Panglima Polim No.39.', 'Tb. Heri Susanto', '081293485007', NULL, NULL, 4, '2026-12-06 07:43:53', '2026-12-06 07:43:53'),
(360, 'PT. SINAR KENCANA MAKMUR ABADI', 'Jl. Abdul Kadir No.9 Rajabasa Nunyai Bandar Lampung.', 'Sugiarto', '081379971900', NULL, NULL, 4, '2026-12-06 07:43:53', '2026-12-06 07:43:53'),
(361, 'PT. PUTRA KENANGA TRANS', 'l. Damai 6 Lk I No.39 Rt003 Rw 000, Tanjung Senang.', 'Husni Pramana S.', NULL, NULL, NULL, 4, '2026-12-06 07:43:53', '2026-12-06 07:43:53'),
(362, 'PT. PANINGGAHAN HIDUP BARU', 'Jl. Soekarno Hatta (by Pass) Lk II RT. 002 Kampung Baru, Labuhan Ratu Kota Bandar Lampung.', 'Arief Fani', '0721-707611', NULL, NULL, 4, '2026-12-06 07:43:54', '2026-12-06 07:43:54'),
(363, 'PT. DARMA DUTA WISATA', 'Jln. Mawar Indah, No. 40, Kel. Labuhan Dalam, Kec. Tanjung Senang, Bandar Lampung.', 'I Gede Astawa', '081369377174', NULL, NULL, 4, '2026-12-06 07:43:54', '2026-12-06 07:43:54'),
(364, 'PT. ALMUNIR INTI MAKMUR', 'Sukoharjo Iii, Rt/rw 01/01, Kel, Sukoharjo Iii Kec. Sukoharjo Kab. Pringsewu.', 'Muhlisatus Saimah', '081379045786', NULL, NULL, 4, '2026-12-06 07:43:55', '2026-12-06 07:43:55'),
(365, 'PT. PENANTIAN UTAMA TRANSPORT', 'Jl. Jenderal Sudirman No 187 RT 30/10 Ganjar Agung Metro Barat Kota Metro.', 'Tati', '081260145080', NULL, NULL, 4, '2026-12-06 07:43:55', '2026-12-06 07:43:55'),
(366, 'PT. TRI DARA TRANS', 'Jalan Raya Gunung Batu Campang I Rt/rw. 004/002 Kecamatan Gisting 35378.', 'Suwinto', '085367890230', NULL, NULL, 4, '2026-12-06 07:43:55', '2026-12-06 07:43:55'),
(367, 'PT. TAMPIA STAR LIFE', 'Jl. Yos Sudarso Rt 017 Rw 004 Kelurahan Mulyojati, Kecamatan Metro Barat Kota Metro.', 'Arif Priyono', '08121581412', NULL, NULL, 4, '2026-12-06 07:43:56', '2026-12-06 07:43:56'),
(368, 'PT. ARMADA PENANTIAN TRANSPORT', 'Dusun I Rt.001 Rw 001 Batang Hari Ogan, Tegineneng, Kab. Pesawaran, Lampung/ Jl. Pangeran Antasari, Kedamaian, Bandar Lampung.', 'Dini Yulistiani', '081260145080', NULL, NULL, 4, '2026-12-06 07:43:56', '2026-12-06 07:43:56'),
(369, 'PT. RASYA MANDIRI TRANZ', 'Jl Ms Batubara Lk Ii No 118 Rt 024 Kupang Teba Teluk Betung Utara Kota Bandar Lampung Lampung 35215.', 'Ferdiansyah H.', '081283047340', NULL, NULL, 4, '2026-12-06 07:43:56', '2026-12-06 07:43:56'),
(370, 'PT. SUMATERA EXPRESS ERASINDO', 'Jl Sutan Syahrir Tejoagung, Metro Timur, Kota Metro, Lampung.', 'Yudi Astoto', '082114444494', NULL, NULL, 4, '2026-12-06 07:43:57', '2026-12-06 07:51:01'),
(371, 'PT. VIDO TRANS NUSA', 'Jl. Zainal Abidin Pagar Alam No. 99 B Labuhan Ratu, Kecamatan Kedaton, Kota Bandar Lampung.', 'Nuraini', '082280797527', NULL, NULL, 4, '2026-12-06 07:43:57', '2026-12-06 07:43:57'),
(372, 'PT. MEIKO GEMILANG JAYA', 'DUSUN SUMBER RAHAYU RT 08/04 SELOREJO BATANGHARI LAMPUNG TIMUR.', 'Andi Triyo P.', '083875764360', NULL, NULL, 4, '2026-12-06 07:43:58', '2026-12-06 07:43:58'),
(373, 'PT. SUMEX SEMBILAN TUJUH', 'JALAN SUTAN SYAHRIR METRO.', 'Prasetya Anjas P.', '082136018963', NULL, NULL, 4, '2026-12-06 07:43:58', '2026-12-06 07:43:58'),
(374, 'PT. ASTREA MAJU BERSAMA', 'Dusun III Purworejo, Desa/Kelurahan Purworejo, Kec.Kota Gajah.', 'Kelvin Dwi C.', '082282090875', NULL, NULL, 4, '2026-12-06 07:43:58', '2026-12-06 09:01:01'),
(375, 'PURNAMA JAYA UNTUNG LESTARI', 'Jl. Kapten Abdul Haq no 32 (sebelah alfamart), Rajabasa, Kec. Rajabasa, Kota Bandar Lampung, Lampung 35142.', 'M. Ali Imron', '081274278811', NULL, NULL, 4, '2026-12-06 07:43:59', '2026-12-06 07:43:59'),
(376, 'BGS INDAH TRANS', 'Dusun Yogyakarta I.', 'Nanang Setiawan', '0812-7237-088', NULL, NULL, 4, '2026-12-06 07:43:59', '2026-12-06 07:43:59'),
(377, 'PT. ANUGERAH TRAVELINDO EXPRESS', 'Jl. Alamsyah R Perwira Negara Gg. Selat Malaka Komplek Yuka Rt. 002 Karang Maritim Panjang, Kota Bandar Lampung, Lampung.', 'Briama Raja Gukguk', NULL, NULL, NULL, 4, '2026-12-06 07:43:59', '2026-12-06 07:43:59'),
(378, 'RIDAM BAGUS TRANZ', 'WARINGINSARI BARAT.', 'Maryanto', '0812-7958-543', NULL, NULL, 4, '2026-12-06 07:44:00', '2026-12-06 07:44:00'),
(379, 'PT. AMANAH SEJAHTERA ABADI TRANSPORT', 'Rukti Endah, Lampung Tengah (Seputih raman)/ Jalan Pahlawan Purwekerto Seputih Raman Lampung Tengah.', 'Suyatni', '08127918643', NULL, NULL, 4, '2026-12-06 07:44:00', '2026-12-06 09:00:33'),
(380, 'PT. BUAH JAYA MAKMUR', 'Dusun III Lampung Timur.', 'Suyitno', '081379737586', NULL, NULL, 4, '2026-12-06 07:44:01', '2026-12-06 08:59:59'),
(381, 'EDI PUTRA', NULL, 'Edy Susanto', '0852-7924-7917', NULL, NULL, 4, '2026-12-06 07:44:01', '2026-12-06 07:44:01'),
(382, 'PT. ROSALIA INDAH TRANSPORT', NULL, NULL, NULL, NULL, NULL, 4, '2026-12-06 07:44:01', '2026-12-06 08:59:21'),
(383, 'AURA KASIH', 'Metro.', 'Nanik', '082280772247', NULL, NULL, 4, '2026-12-06 07:44:02', '2026-12-06 07:44:02');

-- --------------------------------------------------------

--
-- Table structure for table `profils`
--

CREATE TABLE `profils` (
  `id` bigint UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint UNSIGNED NOT NULL,
  `akses` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nohp` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nohp_verified_at` datetime DEFAULT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `akses`, `nohp`, `nohp_verified_at`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'admin', '089506933251', '2026-12-02 05:03:22', 'admin', 'admin_tapis_angkut@gmail.com', NULL, '$2y$10$qPdNSZobyEDbMsBclS65d.aCV1G7LuA6mxQZ3uTkQSymJmz3EDhzW', NULL, '2026-12-01 22:02:47', '2026-12-01 22:10:31'),
(5, 'operator', '082119199059', NULL, 'penguji_1', 'penguji_1@gmail.com', NULL, '$2y$10$39U4hRCprI86V5scIHy3NOzL.bPu4e0i8gX2/V4a2p4j/oq8PXj.6', NULL, '2026-12-07 18:05:38', '2026-12-07 18:08:07'),
(6, 'operator', '082119199058', NULL, 'penguji_2', 'penguji_2@gmail.com', NULL, '$2y$10$YFaaR2ijlHGbGTzvifmoe.hPmpcKe/XUp2Ffy7L7pUQJD89WvreMq', NULL, '2026-12-07 18:10:28', '2026-12-07 18:10:28');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `inspeksis`
--
ALTER TABLE `inspeksis`
  ADD PRIMARY KEY (`id`),
  ADD KEY `inspeksis_perusahaan_id_index` (`perusahaan_id`),
  ADD KEY `inspeksis_kendaraan_id_index` (`kendaraan_id`),
  ADD KEY `inspeksis_pengemudi_id_index` (`pengemudi_id`);

--
-- Indexes for table `kecelakaans`
--
ALTER TABLE `kecelakaans`
  ADD PRIMARY KEY (`id`),
  ADD KEY `kecelakaans_perusahaan_id_index` (`perusahaan_id`),
  ADD KEY `kecelakaans_kendaraan_id_index` (`kendaraan_id`),
  ADD KEY `kecelakaans_pengemudi_id_index` (`pengemudi_id`);

--
-- Indexes for table `kendaraans`
--
ALTER TABLE `kendaraans`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `kendaraans_plat_nomor_unique` (`plat_nomor`),
  ADD UNIQUE KEY `kendaraans_no_rangka_unique` (`no_rangka`),
  ADD UNIQUE KEY `kendaraans_no_mesin_unique` (`no_mesin`),
  ADD KEY `kendaraans_perusahaan_id_index` (`perusahaan_id`),
  ADD KEY `kendaraans_nama_perusahaan_index` (`nama_perusahaan`);

--
-- Indexes for table `kontaks`
--
ALTER TABLE `kontaks`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_resets`
--
ALTER TABLE `password_resets`
  ADD KEY `password_resets_email_index` (`email`);

--
-- Indexes for table `pemeriksaans`
--
ALTER TABLE `pemeriksaans`
  ADD PRIMARY KEY (`id`),
  ADD KEY `pemeriksaans_perusahaan_id_index` (`perusahaan_id`),
  ADD KEY `pemeriksaans_kendaraan_id_index` (`kendaraan_id`),
  ADD KEY `pemeriksaans_pengemudi_id_index` (`pengemudi_id`),
  ADD KEY `pemeriksaans_kecelakaan_id_index` (`kecelakaan_id`);

--
-- Indexes for table `pengemudis`
--
ALTER TABLE `pengemudis`
  ADD PRIMARY KEY (`id`),
  ADD KEY `pengemudis_kendaraan_id_index` (`kendaraan_id`),
  ADD KEY `pengemudis_perusahaan_id_index` (`perusahaan_id`);

--
-- Indexes for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Indexes for table `perusahaans`
--
ALTER TABLE `perusahaans`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `perusahaans_nama_perusahaan_unique` (`nama_perusahaan`);

--
-- Indexes for table `profils`
--
ALTER TABLE `profils`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `inspeksis`
--
ALTER TABLE `inspeksis`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `kecelakaans`
--
ALTER TABLE `kecelakaans`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `kendaraans`
--
ALTER TABLE `kendaraans`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2752;

--
-- AUTO_INCREMENT for table `kontaks`
--
ALTER TABLE `kontaks`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=81;

--
-- AUTO_INCREMENT for table `pemeriksaans`
--
ALTER TABLE `pemeriksaans`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `pengemudis`
--
ALTER TABLE `pengemudis`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=911;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `perusahaans`
--
ALTER TABLE `perusahaans`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=384;

--
-- AUTO_INCREMENT for table `profils`
--
ALTER TABLE `profils`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
