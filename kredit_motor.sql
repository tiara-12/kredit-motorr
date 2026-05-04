-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 04, 2026 at 10:06 AM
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
-- Database: `kredit_motor`
--

-- --------------------------------------------------------

--
-- Table structure for table `angsuran`
--

CREATE TABLE `angsuran` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `id_kredit` bigint(20) UNSIGNED DEFAULT NULL,
  `id_metode_pembayaran` bigint(20) UNSIGNED NOT NULL,
  `tanggal_bayar` date DEFAULT NULL,
  `angsuran_ke` int(11) DEFAULT NULL,
  `total_bayar` double DEFAULT NULL,
  `payment_method` varchar(255) DEFAULT NULL,
  `midtrans_id` varchar(255) DEFAULT NULL,
  `biller_code` varchar(255) DEFAULT NULL,
  `bill_key` varchar(255) DEFAULT NULL,
  `keterangan` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `angsuran`
--

INSERT INTO `angsuran` (`id`, `id_kredit`, `id_metode_pembayaran`, `tanggal_bayar`, `angsuran_ke`, `total_bayar`, `payment_method`, `midtrans_id`, `biller_code`, `bill_key`, `keterangan`, `created_at`, `updated_at`) VALUES
(1, 1, 4, '2026-02-04', 1, 1019895.8333333, NULL, NULL, NULL, NULL, 'Pembayaran angsuran ke-1', '2026-05-04 07:55:23', '2026-05-04 07:55:23'),
(2, 1, 4, '2026-03-04', 2, 1019895.8333333, NULL, NULL, NULL, NULL, 'Pembayaran angsuran ke-2', '2026-05-04 07:55:23', '2026-05-04 07:55:23'),
(3, 1, 4, '2026-04-04', 3, 1019895.8333333, NULL, NULL, NULL, NULL, 'Pembayaran angsuran ke-3', '2026-05-04 07:55:23', '2026-05-04 07:55:23'),
(4, 2, 4, '2025-10-04', 1, 5345000, NULL, NULL, NULL, NULL, 'Pembayaran angsuran ke-1', '2026-05-04 07:55:25', '2026-05-04 07:55:25'),
(5, 2, 4, '2025-11-04', 2, 5345000, NULL, NULL, NULL, NULL, 'Pembayaran angsuran ke-2', '2026-05-04 07:55:25', '2026-05-04 07:55:25'),
(6, 2, 4, '2025-12-04', 3, 5345000, NULL, NULL, NULL, NULL, 'Pembayaran angsuran ke-3', '2026-05-04 07:55:25', '2026-05-04 07:55:25'),
(7, 2, 4, '2026-01-04', 4, 5345000, NULL, NULL, NULL, NULL, 'Pembayaran angsuran ke-4', '2026-05-04 07:55:25', '2026-05-04 07:55:25'),
(8, 2, 4, '2026-02-04', 5, 5345000, NULL, NULL, NULL, NULL, 'Pembayaran angsuran ke-5', '2026-05-04 07:55:26', '2026-05-04 07:55:26'),
(9, 2, 4, '2026-03-04', 6, 5345000, NULL, NULL, NULL, NULL, 'Pembayaran angsuran ke-6', '2026-05-04 07:55:26', '2026-05-04 07:55:26'),
(10, 3, 4, '2026-02-04', 1, 2481250, NULL, NULL, NULL, NULL, 'Pembayaran angsuran ke-1', '2026-05-04 07:55:26', '2026-05-04 07:55:26'),
(11, 3, 4, '2026-03-04', 2, 2481250, NULL, NULL, NULL, NULL, 'Pembayaran angsuran ke-2', '2026-05-04 07:55:26', '2026-05-04 07:55:26');

-- --------------------------------------------------------

--
-- Table structure for table `asuransi`
--

CREATE TABLE `asuransi` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama_perusahaan` varchar(50) DEFAULT NULL,
  `nama_asuransi` varchar(50) DEFAULT NULL,
  `margin_asuransi` decimal(8,2) DEFAULT NULL,
  `no_rekening` varchar(25) DEFAULT NULL,
  `url_logo` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `asuransi`
--

INSERT INTO `asuransi` (`id`, `nama_perusahaan`, `nama_asuransi`, `margin_asuransi`, `no_rekening`, `url_logo`, `created_at`, `updated_at`) VALUES
(1, 'Asuransi Jasindo', 'Asuransi Kendaraan Standar', 1.50, '00123456789', NULL, '2026-05-04 07:55:15', '2026-05-04 07:55:15'),
(2, 'Asuransi Adira', 'Asuransi Motor Komprehensif', 2.00, '09876543210', NULL, '2026-05-04 07:55:16', '2026-05-04 07:55:16'),
(3, 'Asuransi Wahana', 'Asuransi Motor TLO', 0.80, '11223344556', NULL, '2026-05-04 07:55:16', '2026-05-04 07:55:16');

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` bigint(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` bigint(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `jenis_cicilan`
--

CREATE TABLE `jenis_cicilan` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `lama_cicilan` int(11) DEFAULT NULL,
  `margin_kredit` decimal(8,2) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `jenis_cicilan`
--

INSERT INTO `jenis_cicilan` (`id`, `lama_cicilan`, `margin_kredit`, `created_at`, `updated_at`) VALUES
(1, 6, 5.00, '2026-05-04 07:55:15', '2026-05-04 07:55:15'),
(2, 12, 8.50, '2026-05-04 07:55:15', '2026-05-04 07:55:15'),
(3, 18, 10.00, '2026-05-04 07:55:15', '2026-05-04 07:55:15'),
(4, 24, 12.00, '2026-05-04 07:55:15', '2026-05-04 07:55:15'),
(5, 36, 15.00, '2026-05-04 07:55:15', '2026-05-04 07:55:15'),
(6, 48, 18.00, '2026-05-04 07:55:15', '2026-05-04 07:55:15');

-- --------------------------------------------------------

--
-- Table structure for table `jenis_motor`
--

CREATE TABLE `jenis_motor` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `jenis` enum('bebek','skuter','dual_sport','naked_sport','sport_bike','retro','cruiser','sport_touring','dirt_bike','motocross','scrambler','atv','motor_adventure','lainnya') DEFAULT NULL,
  `deskripsi_jenis` varchar(255) DEFAULT NULL,
  `image_url` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `jenis_motor`
--

INSERT INTO `jenis_motor` (`id`, `jenis`, `deskripsi_jenis`, `image_url`, `created_at`, `updated_at`) VALUES
(1, 'bebek', 'Motor bebek matic/manual ekonomis', NULL, '2026-05-04 07:55:14', '2026-05-04 07:55:14'),
(2, 'skuter', 'Skuter praktis untuk harian', NULL, '2026-05-04 07:55:14', '2026-05-04 07:55:14'),
(3, 'naked_sport', 'Motor sport tanpa fairing', NULL, '2026-05-04 07:55:14', '2026-05-04 07:55:14'),
(4, 'sport_bike', 'Motor sport full fairing', NULL, '2026-05-04 07:55:14', '2026-05-04 07:55:14'),
(5, 'cruiser', 'Motor cruiser gaya klasik', NULL, '2026-05-04 07:55:14', '2026-05-04 07:55:14'),
(6, 'sport_touring', 'Motor touring jarak jauh', NULL, '2026-05-04 07:55:14', '2026-05-04 07:55:14');

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` smallint(5) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `kredit`
--

CREATE TABLE `kredit` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `id_pengajuan` bigint(20) UNSIGNED DEFAULT NULL,
  `id_metode_pembayaran` bigint(20) UNSIGNED DEFAULT NULL,
  `tanggal_mulai` date DEFAULT NULL,
  `tanggal_selesai` date DEFAULT NULL,
  `sisa_kredit` double DEFAULT NULL,
  `status_kredit` enum('dicicil','macet','lunas') NOT NULL DEFAULT 'dicicil',
  `keterangan_status` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `kredit`
--

INSERT INTO `kredit` (`id`, `id_pengajuan`, `id_metode_pembayaran`, `tanggal_mulai`, `tanggal_selesai`, `sisa_kredit`, `status_kredit`, `keterangan_status`, `created_at`, `updated_at`) VALUES
(1, 1, 4, '2026-02-04', '2028-02-04', 21070000, 'dicicil', NULL, '2026-05-04 07:55:23', '2026-05-04 07:55:23'),
(2, 4, 4, '2025-10-04', '2026-04-04', 0, 'lunas', NULL, '2026-05-04 07:55:25', '2026-05-04 07:55:25'),
(3, 5, 4, '2026-02-04', '2027-02-04', 24412500, 'dicicil', NULL, '2026-05-04 07:55:26', '2026-05-04 07:55:26');

-- --------------------------------------------------------

--
-- Table structure for table `metode_pembayaran`
--

CREATE TABLE `metode_pembayaran` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `metode_pembayaran` varchar(30) DEFAULT NULL,
  `tempat_bayar` varchar(50) DEFAULT NULL,
  `url_logo` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `metode_pembayaran`
--

INSERT INTO `metode_pembayaran` (`id`, `metode_pembayaran`, `tempat_bayar`, `url_logo`, `created_at`, `updated_at`) VALUES
(1, 'CASH', 'Kantor RidePay', '/images/payments/cash.svg', '2026-05-04 07:55:16', '2026-05-04 07:55:16'),
(2, 'QRIS', 'GoPay/OVO/Dana', '/images/payments/qris.svg', '2026-05-04 07:55:17', '2026-05-04 07:55:17'),
(3, 'GoPay', 'GoPay', '/images/payments/gopay.svg', '2026-05-04 07:55:17', '2026-05-04 07:55:17'),
(4, 'BCA VA', 'Bank BCA', '/images/payments/bca.svg', '2026-05-04 07:55:17', '2026-05-04 07:55:17'),
(5, 'BRI VA', 'Bank BRI', '/images/payments/bri.svg', '2026-05-04 07:55:17', '2026-05-04 07:55:17'),
(6, 'BNI VA', 'Bank BNI', '/images/payments/bni.svg', '2026-05-04 07:55:17', '2026-05-04 07:55:17'),
(7, 'Mandiri', 'Bank Mandiri', '/images/payments/mandiri.svg', '2026-05-04 07:55:17', '2026-05-04 07:55:17');

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000001_create_cache_table', 1),
(2, '0001_01_01_000002_create_jobs_table', 1),
(3, '2026_04_25_053135_create_users_table', 1),
(4, '2026_04_25_053136_create_pelanggan_table', 1),
(5, '2026_04_25_053138_create_jenis_motor_table', 1),
(6, '2026_04_25_053139_create_motor_table', 1),
(7, '2026_04_25_053141_create_metode_pembayaran_table', 1),
(8, '2026_04_25_053144_create_jenis_cicilan_table', 1),
(9, '2026_04_25_053146_create_asuransi_table', 1),
(10, '2026_04_25_053148_create_pengajuan_kredit_table', 1),
(11, '2026_04_25_053149_create_kredit_table', 1),
(12, '2026_04_25_053150_create_angsuran_table', 1),
(13, '2026_04_25_053151_create_pengiriman_table', 1),
(14, '2026_04_25_053158_create_password_reset_tokens_table', 1);

-- --------------------------------------------------------

--
-- Table structure for table `motor`
--

CREATE TABLE `motor` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama_motor` varchar(100) DEFAULT NULL,
  `id_jenis` bigint(20) UNSIGNED DEFAULT NULL,
  `harga_jual` int(11) DEFAULT NULL,
  `deskripsi_motor` text DEFAULT NULL,
  `warna` varchar(50) DEFAULT NULL,
  `kapasitas_mesin` varchar(10) DEFAULT NULL,
  `tahun_produksi` varchar(4) DEFAULT NULL,
  `foto_1` varchar(255) DEFAULT NULL,
  `foto_2` varchar(255) DEFAULT NULL,
  `foto_3` varchar(255) DEFAULT NULL,
  `stok` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `motor`
--

INSERT INTO `motor` (`id`, `nama_motor`, `id_jenis`, `harga_jual`, `deskripsi_motor`, `warna`, `kapasitas_mesin`, `tahun_produksi`, `foto_1`, `foto_2`, `foto_3`, `stok`, `created_at`, `updated_at`) VALUES
(1, 'Honda Vario 160', 2, 26500000, 'Motor skuter matik premium dengan mesin 160cc ESP terbaru. Desain sporty dan fitur lengkap untuk mobilitas harian.', 'Pearl Nightstar Black', '160cc', '2024', 'motor/vario-160.png', 'motor/vario-160-2.png', 'motor/vario-160-3.png', 15, '2026-05-04 07:55:17', '2026-05-04 07:55:17'),
(2, 'Yamaha NMAX 160', 2, 31500000, 'Skuter premium with 160cc Blue Core engine. Pilihan utama untuk commuter premium.', 'Matte Blue', '160cc', '2024', 'motor/nmax-160.png', NULL, NULL, 10, '2026-05-04 07:55:17', '2026-05-04 07:55:17'),
(3, 'Honda BeAT 110', 2, 18500000, 'Skuter terlaris Indonesia. Irit BBM, ringan, dan mudah dikendarai.', 'Candy Jazzy Blue', '110cc', '2024', 'motor/beat.png', NULL, NULL, 25, '2026-05-04 07:55:17', '2026-05-04 07:55:17'),
(4, 'Yamaha Jupiter MX', 1, 21000000, 'Motor bebek sporty dengan performa tinggi dan konsumsi BBM irit.', 'Racing Blue', '150cc', '2023', 'motor/yamaha-jupiter.png', NULL, NULL, 8, '2026-05-04 07:55:17', '2026-05-04 07:55:17'),
(5, 'Honda CB150R', 3, 32000000, 'Naked sport dengan desain agresif and mesin 150cc PGM-FI bertenaga. Sangat gesit untuk jalanan perkotaan.', 'Stallion Black', '150cc', '2024', 'motor/honda-cb150r.png', NULL, NULL, 8, '2026-05-04 07:55:17', '2026-05-04 07:55:17'),
(6, 'Honda CBR150R', 4, 37500000, 'Motor sport full fairing dengan DNA balap. Performa agresif dan handling yang presisi.', 'Victory Red Black', '150cc', '2024', 'motor/honda-cbr150r.png', NULL, NULL, 6, '2026-05-04 07:55:17', '2026-05-04 07:55:17'),
(7, 'Yamaha R15', 4, 38000000, 'Motor sport full fairing dengan teknologi MotoGP. Delta Box frame, VVA technology.', 'Racing Blue', '155cc', '2024', 'motor/yamaha-r15.png', NULL, NULL, 5, '2026-05-04 07:55:17', '2026-05-04 07:55:17');

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `pelanggan`
--

CREATE TABLE `pelanggan` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama_pelanggan` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `no_telp` varchar(15) DEFAULT NULL,
  `alamat_1` varchar(255) DEFAULT NULL,
  `kota_1` varchar(255) DEFAULT NULL,
  `provinsi_1` varchar(255) DEFAULT NULL,
  `kodepos_1` varchar(10) DEFAULT NULL,
  `alamat_2` varchar(255) DEFAULT NULL,
  `kota_2` varchar(255) DEFAULT NULL,
  `provinsi_2` varchar(255) DEFAULT NULL,
  `kodepos_2` varchar(10) DEFAULT NULL,
  `alamat_3` varchar(255) DEFAULT NULL,
  `kota_3` varchar(255) DEFAULT NULL,
  `provinsi_3` varchar(255) DEFAULT NULL,
  `kodepos_3` varchar(10) DEFAULT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pelanggan`
--

INSERT INTO `pelanggan` (`id`, `nama_pelanggan`, `email`, `password`, `no_telp`, `alamat_1`, `kota_1`, `provinsi_1`, `kodepos_1`, `alamat_2`, `kota_2`, `provinsi_2`, `kodepos_2`, `alamat_3`, `kota_3`, `provinsi_3`, `kodepos_3`, `foto`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Andi Susanto', 'andi@gmail.com', '$2y$12$7O1T/EjBfLUcJZlXp6ovOOrJdL53gVFeQM/zeHaGWtF.8IvIccpSO', '081234567890', 'Jl. Sudirman No. 123', 'Jakarta Selatan', 'DKI Jakarta', '12190', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-05-04 07:55:18', '2026-05-04 07:55:18'),
(2, 'Siti Rahayu', 'siti@gmail.com', '$2y$12$7wLowIR4OntoXV/ToqPvzea9vbew4sd4EYsQdYgis4Dr5OKg48xHm', '082345678901', 'Jl. Gatot Subroto No. 45', 'Bandung', 'Jawa Barat', '40262', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-05-04 07:55:19', '2026-05-04 07:55:19'),
(3, 'Budi Hartono', 'budi@gmail.com', '$2y$12$3YCwcKy0pUDeyXCtpeI8iOZOVQSjUoe04gb0IrK/PBsywwgh4vk7.', '083456789012', 'Jl. Pemuda No. 78', 'Surabaya', 'Jawa Timur', '60271', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-05-04 07:55:20', '2026-05-04 07:55:20'),
(4, 'Dewi Anggraini', 'dewi@gmail.com', '$2y$12$rLKFJ1Rk8lejkViiuEi9E.t4n11xqbotAqM74FCnQvgwBw9PZHgKu', '084567890123', 'Jl. Malioboro No. 22', 'Yogyakarta', 'DIY', '55213', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-05-04 07:55:21', '2026-05-04 07:55:21'),
(5, 'Reza Firmansyah', 'reza@gmail.com', '$2y$12$oRRKCshT40lH2NY1GOWVGedPeh4cTNmS2avr.UDxkysjS10fyks46', '085678901234', 'Jl. Imam Bonjol No. 55', 'Semarang', 'Jawa Tengah', '50132', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-05-04 07:55:22', '2026-05-04 07:55:22');

-- --------------------------------------------------------

--
-- Table structure for table `pengajuan_kredit`
--

CREATE TABLE `pengajuan_kredit` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tanggal_pengajuan` date DEFAULT NULL,
  `id_pelanggan` bigint(20) UNSIGNED DEFAULT NULL,
  `id_motor` bigint(20) UNSIGNED DEFAULT NULL,
  `harga_cash` int(11) DEFAULT NULL,
  `dp` int(11) DEFAULT NULL,
  `id_jenis_cicilan` bigint(20) UNSIGNED DEFAULT NULL,
  `harga_kredit` double DEFAULT NULL,
  `id_asuransi` bigint(20) UNSIGNED DEFAULT NULL,
  `biaya_asuransi_per_bulan` double DEFAULT NULL,
  `cicilan_per_bulan` double DEFAULT NULL,
  `url_kk` varchar(255) DEFAULT NULL,
  `url_ktp` varchar(255) DEFAULT NULL,
  `url_npwp` varchar(255) DEFAULT NULL,
  `url_slip_gaji` varchar(255) DEFAULT NULL,
  `url_foto` varchar(255) DEFAULT NULL,
  `status_pengajuan` enum('menunggu_konfirmasi','diproses','dibatalkan_pembeli','dibatalkan_penjual','bermasalah','diterima') NOT NULL DEFAULT 'menunggu_konfirmasi',
  `keterangan_status` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pengajuan_kredit`
--

INSERT INTO `pengajuan_kredit` (`id`, `tanggal_pengajuan`, `id_pelanggan`, `id_motor`, `harga_cash`, `dp`, `id_jenis_cicilan`, `harga_kredit`, `id_asuransi`, `biaya_asuransi_per_bulan`, `cicilan_per_bulan`, `url_kk`, `url_ktp`, `url_npwp`, `url_slip_gaji`, `url_foto`, `status_pengajuan`, `keterangan_status`, `created_at`, `updated_at`) VALUES
(1, '2026-02-04', 1, 1, 26500000, 5000000, 4, 24080000, 1, 16562.5, 1003333.3333333, NULL, NULL, NULL, NULL, NULL, 'diterima', NULL, '2026-05-04 07:55:22', '2026-05-04 07:55:22'),
(2, '2026-05-02', 2, 7, 38000000, 7000000, 5, 35650000, 1, 15833.333333333, 990277.77777778, NULL, NULL, NULL, NULL, NULL, 'diproses', NULL, '2026-05-04 07:55:24', '2026-05-04 08:05:03'),
(3, '2026-04-29', 3, 5, 32000000, 6000000, 3, 28600000, 1, 26666.666666667, 1588888.8888889, NULL, NULL, NULL, NULL, NULL, 'diproses', 'Sedang verifikasi dokumen KTP dan slip gaji.', '2026-05-04 07:55:24', '2026-05-04 07:55:24'),
(4, '2025-10-04', 4, 7, 38000000, 8000000, 1, 31500000, 1, 95000, 5250000, NULL, NULL, NULL, NULL, NULL, 'diterima', NULL, '2026-05-04 07:55:24', '2026-05-04 07:55:24'),
(5, '2026-02-04', 5, 5, 32000000, 5000000, 2, 29295000, 1, 40000, 2441250, NULL, NULL, NULL, NULL, NULL, 'diterima', NULL, '2026-05-04 07:55:26', '2026-05-04 07:55:26');

-- --------------------------------------------------------

--
-- Table structure for table `pengiriman`
--

CREATE TABLE `pengiriman` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `id_kredit` bigint(20) UNSIGNED DEFAULT NULL,
  `id_user_kurir` bigint(20) UNSIGNED DEFAULT NULL,
  `no_invoice` varchar(255) DEFAULT NULL,
  `tanggal_kirim` datetime DEFAULT NULL,
  `tanggal_tiba` datetime DEFAULT NULL,
  `status_kirim` enum('sedang_dikirim','tiba') NOT NULL DEFAULT 'sedang_dikirim',
  `nama_kurir` varchar(30) DEFAULT NULL,
  `telepon_kurir` varchar(15) DEFAULT NULL,
  `bukti_foto` varchar(255) DEFAULT NULL,
  `keterangan` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pengiriman`
--

INSERT INTO `pengiriman` (`id`, `id_kredit`, `id_user_kurir`, `no_invoice`, `tanggal_kirim`, `tanggal_tiba`, `status_kirim`, `nama_kurir`, `telepon_kurir`, `bukti_foto`, `keterangan`, `created_at`, `updated_at`) VALUES
(1, 1, 4, 'INV-20260504-001', '2026-02-06 14:55:24', '2026-02-08 14:55:24', 'tiba', 'Anto Kurir', '08123456780', NULL, 'Motor telah diterima pelanggan dalam kondisi baik.', '2026-05-04 07:55:24', '2026-05-04 07:55:24');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `phone` varchar(15) DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `role` enum('admin','marketing','ceo','kurir') NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `phone`, `remember_token`, `role`, `created_at`, `updated_at`) VALUES
(1, 'Super Admin', 'admin@ridepay.id', NULL, '$2y$12$RD50eMUFKmuYWQ7nmItUmue0.Llq2jBL74kEQv4hACp8wd1wDxdlu', '08123456789', NULL, 'admin', '2026-05-04 07:55:13', '2026-05-04 07:55:13'),
(2, 'Marketing Satu', 'marketing@ridepay.id', NULL, '$2y$12$RD50eMUFKmuYWQ7nmItUmue0.Llq2jBL74kEQv4hACp8wd1wDxdlu', '08123456788', NULL, 'marketing', '2026-05-04 07:55:13', '2026-05-04 07:55:13'),
(3, 'Owner RidePay', 'ceo@ridepay.id', NULL, '$2y$12$RD50eMUFKmuYWQ7nmItUmue0.Llq2jBL74kEQv4hACp8wd1wDxdlu', '08123456787', NULL, 'ceo', '2026-05-04 07:55:13', '2026-05-04 07:55:13'),
(4, 'Anto Kurir', 'kurir@ridepay.id', NULL, '$2y$12$RD50eMUFKmuYWQ7nmItUmue0.Llq2jBL74kEQv4hACp8wd1wDxdlu', '08123456780', NULL, 'kurir', '2026-05-04 07:55:13', '2026-05-04 07:55:13'),
(5, 'Budi Kurir', 'budi@ridepay.id', NULL, '$2y$12$RD50eMUFKmuYWQ7nmItUmue0.Llq2jBL74kEQv4hACp8wd1wDxdlu', '08123456781', NULL, 'kurir', '2026-05-04 07:55:13', '2026-05-04 07:55:13'),
(6, 'Cahyo Kurir', 'cahyo@ridepay.id', NULL, '$2y$12$RD50eMUFKmuYWQ7nmItUmue0.Llq2jBL74kEQv4hACp8wd1wDxdlu', '08123456782', NULL, 'kurir', '2026-05-04 07:55:13', '2026-05-04 07:55:13');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `angsuran`
--
ALTER TABLE `angsuran`
  ADD PRIMARY KEY (`id`),
  ADD KEY `angsuran_id_kredit_foreign` (`id_kredit`),
  ADD KEY `angsuran_id_metode_pembayaran_foreign` (`id_metode_pembayaran`);

--
-- Indexes for table `asuransi`
--
ALTER TABLE `asuransi`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_expiration_index` (`expiration`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_locks_expiration_index` (`expiration`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `jenis_cicilan`
--
ALTER TABLE `jenis_cicilan`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `jenis_motor`
--
ALTER TABLE `jenis_motor`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indexes for table `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `kredit`
--
ALTER TABLE `kredit`
  ADD PRIMARY KEY (`id`),
  ADD KEY `kredit_id_pengajuan_foreign` (`id_pengajuan`),
  ADD KEY `kredit_id_metode_pembayaran_foreign` (`id_metode_pembayaran`);

--
-- Indexes for table `metode_pembayaran`
--
ALTER TABLE `metode_pembayaran`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `motor`
--
ALTER TABLE `motor`
  ADD PRIMARY KEY (`id`),
  ADD KEY `motor_id_jenis_foreign` (`id_jenis`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `pelanggan`
--
ALTER TABLE `pelanggan`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pengajuan_kredit`
--
ALTER TABLE `pengajuan_kredit`
  ADD PRIMARY KEY (`id`),
  ADD KEY `pengajuan_kredit_id_pelanggan_foreign` (`id_pelanggan`),
  ADD KEY `pengajuan_kredit_id_motor_foreign` (`id_motor`),
  ADD KEY `pengajuan_kredit_id_jenis_cicilan_foreign` (`id_jenis_cicilan`),
  ADD KEY `pengajuan_kredit_id_asuransi_foreign` (`id_asuransi`);

--
-- Indexes for table `pengiriman`
--
ALTER TABLE `pengiriman`
  ADD PRIMARY KEY (`id`),
  ADD KEY `pengiriman_id_kredit_foreign` (`id_kredit`),
  ADD KEY `pengiriman_id_user_kurir_foreign` (`id_user_kurir`);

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
-- AUTO_INCREMENT for table `angsuran`
--
ALTER TABLE `angsuran`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `asuransi`
--
ALTER TABLE `asuransi`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jenis_cicilan`
--
ALTER TABLE `jenis_cicilan`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `jenis_motor`
--
ALTER TABLE `jenis_motor`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `kredit`
--
ALTER TABLE `kredit`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `metode_pembayaran`
--
ALTER TABLE `metode_pembayaran`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `motor`
--
ALTER TABLE `motor`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `pelanggan`
--
ALTER TABLE `pelanggan`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `pengajuan_kredit`
--
ALTER TABLE `pengajuan_kredit`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `pengiriman`
--
ALTER TABLE `pengiriman`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `angsuran`
--
ALTER TABLE `angsuran`
  ADD CONSTRAINT `angsuran_id_kredit_foreign` FOREIGN KEY (`id_kredit`) REFERENCES `kredit` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `angsuran_id_metode_pembayaran_foreign` FOREIGN KEY (`id_metode_pembayaran`) REFERENCES `metode_pembayaran` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `kredit`
--
ALTER TABLE `kredit`
  ADD CONSTRAINT `kredit_id_metode_pembayaran_foreign` FOREIGN KEY (`id_metode_pembayaran`) REFERENCES `metode_pembayaran` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `kredit_id_pengajuan_foreign` FOREIGN KEY (`id_pengajuan`) REFERENCES `pengajuan_kredit` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `motor`
--
ALTER TABLE `motor`
  ADD CONSTRAINT `motor_id_jenis_foreign` FOREIGN KEY (`id_jenis`) REFERENCES `jenis_motor` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `pengajuan_kredit`
--
ALTER TABLE `pengajuan_kredit`
  ADD CONSTRAINT `pengajuan_kredit_id_asuransi_foreign` FOREIGN KEY (`id_asuransi`) REFERENCES `asuransi` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `pengajuan_kredit_id_jenis_cicilan_foreign` FOREIGN KEY (`id_jenis_cicilan`) REFERENCES `jenis_cicilan` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `pengajuan_kredit_id_motor_foreign` FOREIGN KEY (`id_motor`) REFERENCES `motor` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `pengajuan_kredit_id_pelanggan_foreign` FOREIGN KEY (`id_pelanggan`) REFERENCES `pelanggan` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `pengiriman`
--
ALTER TABLE `pengiriman`
  ADD CONSTRAINT `pengiriman_id_kredit_foreign` FOREIGN KEY (`id_kredit`) REFERENCES `kredit` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `pengiriman_id_user_kurir_foreign` FOREIGN KEY (`id_user_kurir`) REFERENCES `users` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
