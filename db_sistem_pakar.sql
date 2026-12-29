-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 09, 2026 at 04:10 AM
-- Server version: 8.0.30
-- PHP Version: 8.4.11

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_sistem_pakar`
--

-- --------------------------------------------------------

--
-- Table structure for table `aturan`
--

CREATE TABLE `aturan` (
  `id` bigint UNSIGNED NOT NULL,
  `kode` varchar(5) COLLATE utf8mb4_unicode_ci NOT NULL,
  `penyakit_id` bigint UNSIGNED NOT NULL,
  `keterangan` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `aturan`
--

INSERT INTO `aturan` (`id`, `kode`, `penyakit_id`, `keterangan`, `created_at`, `updated_at`) VALUES
(1, 'R01', 1, NULL, '2026-12-09 01:42:18', '2026-12-09 01:42:18'),
(2, 'R02', 1, NULL, '2026-12-09 01:42:18', '2026-12-09 01:42:18'),
(3, 'R03', 2, NULL, '2026-12-09 01:42:18', '2026-12-09 01:42:18'),
(4, 'R04', 2, NULL, '2026-12-09 01:42:18', '2026-12-09 01:42:18'),
(5, 'R05', 3, NULL, '2026-12-09 01:42:18', '2026-12-09 01:42:18'),
(6, 'R06', 3, NULL, '2026-12-09 01:42:18', '2026-12-09 01:42:18'),
(7, 'R07', 4, NULL, '2026-12-09 01:42:18', '2026-12-09 01:42:18'),
(8, 'R08', 5, NULL, '2026-12-09 01:42:18', '2026-12-09 01:42:18'),
(9, 'R09', 6, NULL, '2026-12-09 01:42:18', '2026-12-09 01:42:18'),
(10, 'R10', 7, NULL, '2026-12-09 01:42:18', '2026-12-09 01:42:18'),
(11, 'R11', 8, NULL, '2026-12-09 01:42:18', '2026-12-09 01:42:18'),
(12, 'R12', 9, NULL, '2026-12-09 01:42:18', '2026-12-09 01:42:18'),
(13, 'R13', 10, NULL, '2026-12-09 01:42:18', '2026-12-09 01:42:18');

-- --------------------------------------------------------

--
-- Table structure for table `aturan_gejala`
--

CREATE TABLE `aturan_gejala` (
  `id` bigint UNSIGNED NOT NULL,
  `aturan_id` bigint UNSIGNED NOT NULL,
  `gejala_id` bigint UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `aturan_gejala`
--

INSERT INTO `aturan_gejala` (`id`, `aturan_id`, `gejala_id`) VALUES
(1, 1, 1),
(2, 1, 2),
(3, 1, 4),
(4, 2, 1),
(5, 2, 3),
(6, 2, 4),
(7, 3, 5),
(8, 3, 6),
(9, 3, 7),
(10, 4, 7),
(11, 4, 8),
(12, 4, 24),
(13, 5, 9),
(14, 5, 10),
(15, 6, 8),
(16, 6, 9),
(17, 7, 11),
(18, 7, 12),
(19, 8, 13),
(20, 8, 14),
(21, 8, 15),
(22, 9, 16),
(23, 9, 17),
(24, 10, 18),
(25, 10, 19),
(26, 11, 19),
(27, 11, 20),
(28, 12, 21),
(29, 12, 22),
(30, 13, 23),
(31, 13, 24);

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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
-- Table structure for table `gejala`
--

CREATE TABLE `gejala` (
  `id` bigint UNSIGNED NOT NULL,
  `kode` varchar(5) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `pertanyaan` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `gejala`
--

INSERT INTO `gejala` (`id`, `kode`, `nama`, `pertanyaan`, `created_at`, `updated_at`) VALUES
(1, 'G01', 'Terdapat bercak bulat berwarna coklat pada daun', 'Apakah ada bercak bulat\nberwarna coklat pada daun?', '2026-12-09 01:42:18', '2026-12-09 01:42:18'),
(2, 'G02', 'Tengah bercak pucat keputihan dengan tepi coklat tua (mata kodok)', 'Apakah\nbagian tengah bercak berwarna pucat keputihan dengan pinggiran coklat tua (seperti mata\nkodok)?', '2026-12-09 01:42:18', '2026-12-09 01:42:18'),
(3, 'G03', 'Bercak yang sudah tua mengering dan berlubang', 'Apakah bercak yang sudah\nlama mengering lalu berlubang?', '2026-12-09 01:42:18', '2026-12-09 01:42:18'),
(4, 'G04', 'Daun menguning lalu rontok', 'Apakah daun yang sakit menguning lalu\nrontok?', '2026-12-09 01:42:18', '2026-12-09 01:42:18'),
(5, 'G05', 'Tulang daun pucuk tampak menguning', 'Apakah tulang (urat) daun di bagian\npucuk tampak menguning?', '2026-12-09 01:42:18', '2026-12-09 01:42:18'),
(6, 'G06', 'Daun cekung menggulung ke atas dan tulang daun menebal', 'Apakah daun cekung\natau menggulung ke atas dan tulang daunnya menebal?', '2026-12-09 01:42:18', '2026-12-09 01:42:18'),
(7, 'G07', 'Daun mengecil dan berwarna kuning terang', 'Apakah daun mengecil dan\nberwarna kuning terang?', '2026-12-09 01:42:18', '2026-12-09 01:42:18'),
(8, 'G08', 'Tanaman kerdil dan pertumbuhan terhambat', 'Apakah tanaman kerdil atau\npertumbuhannya terhambat?', '2026-12-09 01:42:18', '2026-12-09 01:42:18'),
(9, 'G09', 'Daun belang hijau muda dan hijau tua (mosaik)', 'Apakah daun belang-belang\nhijau muda dan hijau tua (mosaik)?', '2026-12-09 01:42:18', '2026-12-09 01:42:18'),
(10, 'G10', 'Helai daun menyempit, melepuh, atau berbentuk mangkuk', 'Apakah helai daun\nmenyempit, melepuh, atau berbentuk seperti mangkuk?', '2026-12-09 01:42:18', '2026-12-09 01:42:18'),
(11, 'G11', 'Lapisan seperti tepung putih di permukaan bawah daun', 'Apakah ada lapisan\nseperti tepung putih di permukaan bawah daun?', '2026-12-09 01:42:18', '2026-12-09 01:42:18'),
(12, 'G12', 'Bercak kuning kecoklatan di permukaan atas daun', 'Apakah ada bercak kuning\nkecoklatan di permukaan atas daun?', '2026-12-09 01:42:18', '2026-12-09 01:42:18'),
(13, 'G13', 'Daun layu mulai dari bagian bawah lalu menjalar ke atas', 'Apakah daun layu\nmulai dari bagian bawah lalu menjalar ke atas?', '2026-12-09 01:42:18', '2026-12-09 01:42:18'),
(14, 'G14', 'Daun menguning sebelum layu', 'Apakah daun menguning sebelum layu?', '2026-12-09 01:42:18', '2026-12-09 01:42:18'),
(15, 'G15', 'Jaringan dalam batang atau akar berwarna coklat', 'Jika batang atau akar\ndibelah, apakah bagian dalamnya berwarna coklat?', '2026-12-09 01:42:18', '2026-12-09 01:42:18'),
(16, 'G16', 'Tanaman layu mendadak tetapi daun tetap hijau', 'Apakah tanaman layu\nmendadak padahal daunnya masih hijau?', '2026-12-09 01:42:18', '2026-12-09 01:42:18'),
(17, 'G17', 'Potongan batang mengeluarkan cairan keruh seperti susu', 'Jika potongan\nbatang dicelupkan ke air bening, apakah keluar cairan keruh seperti susu?', '2026-12-09 01:42:18', '2026-12-09 01:42:18'),
(18, 'G18', 'Bercak keperakan di permukaan bawah daun', 'Apakah ada bercak berwarna\nkeperakan di permukaan bawah daun?', '2026-12-09 01:42:18', '2026-12-09 01:42:18'),
(19, 'G19', 'Daun berwarna coklat tembaga dan mengeriting', 'Apakah daun berubah menjadi\ncoklat tembaga dan mengeriting?', '2026-12-09 01:42:18', '2026-12-09 01:42:18'),
(20, 'G20', 'Daun menebal, kaku, dan melengkung ke bawah', 'Apakah daun menebal, kaku,\ndan melengkung ke bawah?', '2026-12-09 01:42:18', '2026-12-09 01:42:18'),
(21, 'G21', 'Daun muda atau pucuk mengkerut, keriting, dan melingkar', 'Apakah daun muda\natau pucuk mengkerut, keriting, dan melingkar?', '2026-12-09 01:42:18', '2026-12-09 01:42:18'),
(22, 'G22', 'Ada kutu kecil bergerombol di bawah daun muda atau pucuk', 'Apakah ada kutu\nkecil (hijau/hitam) bergerombol di bawah daun muda atau pucuk?', '2026-12-09 01:42:18', '2026-12-09 01:42:18'),
(23, 'G23', 'Permukaan daun tertutup lapisan hitam seperti jelaga', 'Apakah permukaan\ndaun tertutup lapisan hitam seperti jelaga?', '2026-12-09 01:42:18', '2026-12-09 01:42:18'),
(24, 'G24', 'Ada serangga kecil putih beterbangan saat tanaman digoyang', 'Apakah ada\nserangga kecil berwarna putih yang beterbangan saat tanaman digoyang?', '2026-12-09 01:42:18', '2026-12-09 01:42:18');

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` tinyint UNSIGNED NOT NULL,
  `reserved_at` int UNSIGNED DEFAULT NULL,
  `available_at` int UNSIGNED NOT NULL,
  `created_at` int UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `konsultasi`
--

CREATE TABLE `konsultasi` (
  `id` bigint UNSIGNED NOT NULL,
  `nama_petani` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `lokasi` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `penyakit_id` bigint UNSIGNED DEFAULT NULL,
  `aturan_id` bigint UNSIGNED DEFAULT NULL,
  `status` enum('terdiagnosa','tidak_ditemukan') COLLATE utf8mb4_unicode_ci NOT NULL,
  `jumlah_pertanyaan` int UNSIGNED NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `konsultasi`
--

INSERT INTO `konsultasi` (`id`, `nama_petani`, `lokasi`, `penyakit_id`, `aturan_id`, `status`, `jumlah_pertanyaan`, `created_at`, `updated_at`) VALUES
(1, NULL, NULL, 1, 1, 'terdiagnosa', 3, '2026-12-09 02:19:23', '2026-12-09 02:19:23'),
(2, NULL, NULL, NULL, NULL, 'tidak_ditemukan', 11, '2026-12-09 02:20:38', '2026-12-09 02:20:38'),
(3, 'Pak Budi', 'Desa Sukabumi', 1, 1, 'terdiagnosa', 3, '2026-12-09 02:43:57', '2026-12-09 02:43:57');

-- --------------------------------------------------------

--
-- Table structure for table `konsultasi_jawaban`
--

CREATE TABLE `konsultasi_jawaban` (
  `id` bigint UNSIGNED NOT NULL,
  `konsultasi_id` bigint UNSIGNED NOT NULL,
  `gejala_id` bigint UNSIGNED NOT NULL,
  `jawaban` tinyint(1) NOT NULL,
  `urutan` smallint UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `konsultasi_jawaban`
--

INSERT INTO `konsultasi_jawaban` (`id`, `konsultasi_id`, `gejala_id`, `jawaban`, `urutan`) VALUES
(1, 1, 1, 1, 1),
(2, 1, 2, 1, 2),
(3, 1, 4, 1, 3),
(4, 2, 1, 0, 1),
(5, 2, 5, 0, 2),
(6, 2, 7, 0, 3),
(7, 2, 9, 0, 4),
(8, 2, 11, 0, 5),
(9, 2, 13, 0, 6),
(10, 2, 16, 0, 7),
(11, 2, 18, 0, 8),
(12, 2, 19, 0, 9),
(13, 2, 21, 0, 10),
(14, 2, 23, 0, 11),
(15, 3, 1, 1, 1),
(16, 3, 2, 1, 2),
(17, 3, 4, 1, 3);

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
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_12_08_230032_create_permission_tables', 1),
(5, '2026_12_08_230424_create_penyakits_table', 1),
(6, '2026_12_08_230450_create_gejalas_table', 1),
(7, '2026_12_08_230500_create_aturans_table', 1),
(8, '2026_12_08_230508_create_konsultasis_table', 1),
(9, '2026_12_08_230516_create_aturan_gejala_table', 1),
(10, '2026_12_08_230524_create_konsultasi_jawabans_table', 1);

-- --------------------------------------------------------

--
-- Table structure for table `model_has_permissions`
--

CREATE TABLE `model_has_permissions` (
  `permission_id` bigint UNSIGNED NOT NULL,
  `model_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `model_id` bigint UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `model_has_roles`
--

CREATE TABLE `model_has_roles` (
  `role_id` bigint UNSIGNED NOT NULL,
  `model_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `model_id` bigint UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `model_has_roles`
--

INSERT INTO `model_has_roles` (`role_id`, `model_type`, `model_id`) VALUES
(1, 'App\\Models\\User', 1);

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `penyakit`
--

CREATE TABLE `penyakit` (
  `id` bigint UNSIGNED NOT NULL,
  `kode` varchar(5) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `penyebab` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `jenis` enum('penyakit','hama') COLLATE utf8mb4_unicode_ci NOT NULL,
  `deskripsi` text COLLATE utf8mb4_unicode_ci,
  `pengendalian` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `penyakit`
--

INSERT INTO `penyakit` (`id`, `kode`, `nama`, `penyebab`, `jenis`, `deskripsi`, `pengendalian`, `created_at`, `updated_at`) VALUES
(1, 'P01', 'Bercak Daun Cercospora', 'Jamur Cercospora capsici', 'penyakit', 'Bercak bulat coklat pada daun dengan bagian tengah pucat keputihan dan tepi\ncoklat tua (bercak mata kodok). Bercak tua berlubang, daun menguning lalu rontok.', 'Buang dan musnahkan daun sakit, gunakan bibit sehat, perbaiki drainase dan jarak\ntanam, rotasi dengan tanaman bukan terong-terongan, gunakan fungisida sesuai anjuran bila\nserangan berat.', '2026-12-09 01:42:18', '2026-12-09 01:42:18'),
(2, 'P02', 'Virus Kuning (Gemini Virus)', 'Begomovirus, ditularkan oleh kutu kebul', 'penyakit', 'Tulang daun pucuk menguning (vein clearing), daun cekung dan menggulung ke atas,\nlalu mengecil dan berwarna kuning terang. Tanaman kerdil dan tidak berbuah.', 'Kendalikan kutu kebul (perangkap kuning, mulsa perak), cabut dan musnahkan\ntanaman sakit, bersihkan gulma inang, gunakan varietas tahan dan pemupukan berimbang.', '2026-12-09 01:42:18', '2026-12-09 01:42:18'),
(3, 'P03', 'Mosaik Virus (CMV / ChiVMV)', 'Cucumber mosaic virus / Chilli veinal mottle\nvirus, ditularkan kutu daun', 'penyakit', 'Daun belang hijau muda dan hijau tua (mosaik), helai daun menyempit, melepuh\natau berbentuk mangkuk. Tanaman dapat kerdil.', 'Gunakan benih sehat, cabut tanaman sakit, kendalikan kutu daun, cuci tangan dan\nalat setelah menyentuh tanaman sakit, lakukan rotasi tanaman.', '2026-12-09 01:42:18', '2026-12-09 01:42:18'),
(4, 'P04', 'Embun Tepung', 'Jamur Leveillula taurica (Oidiopsis)', 'penyakit', 'Lapisan seperti tepung putih di permukaan bawah daun dan bercak kuning\nkecoklatan di permukaan atas. Daun tua terserang lebih dulu lalu gugur.', 'Buang daun sakit, bersihkan gulma, atur jarak tanam agar sirkulasi udara baik,\nsemprot fungisida sesuai anjuran sejak gejala awal dan rotasi bahan aktif.', '2026-12-09 01:42:18', '2026-12-09 01:42:18'),
(5, 'P05', 'Layu Fusarium', 'Jamur Fusarium oxysporum', 'penyakit', 'Daun layu dan menguning mulai dari bagian bawah lalu menjalar ke atas. Jaringan\npembuluh batang dan akar berwarna coklat.', 'Cabut dan musnahkan tanaman sakit, berikan agen hayati Trichoderma atau\nGliocladium, perbaiki drainase, lakukan rotasi tanaman. Fungisida sebagai pilihan terakhir.', '2026-12-09 01:42:18', '2026-12-09 01:42:18'),
(6, 'P06', 'Layu Bakteri', 'Bakteri Ralstonia solanacearum', 'penyakit', 'Tanaman layu mendadak dan permanen walaupun daun masih hijau. Batang yang\ndipotong mengeluarkan cairan keruh seperti susu.', 'Cabut dan musnahkan tanaman sakit, rotasi dengan tanaman bukan terong-terongan,\ngunakan benih sehat, sanitasi alat. Bakterisida sebagai pilihan terakhir.', '2026-12-09 01:42:18', '2026-12-09 01:42:18'),
(7, 'P07', 'Hama Thrips', 'Thrips parvispinus', 'hama', 'Bercak keperakan di bawah daun, daun berubah coklat tembaga, mengeriting, lalu\nmati.', 'Gunakan mulsa perak, perangkap warna, tanaman perangkap, sanitasi dan musuh\nalami. Insektisida digunakan bila serangan mencapai 15% tanaman contoh.', '2026-12-09 01:42:18', '2026-12-09 01:42:18'),
(8, 'P08', 'Hama Tungau', 'Polyphagotarsonemus latus dan Tetranychus sp.', 'hama', 'Daun muda menebal, berwarna tembaga/kecoklatan, kaku, melengkung ke bawah dan\nkeriting.', 'Petik dan musnahkan pucuk terserang, manfaatkan predator Amblyseius sp., gunakan\nakarisida terdaftar bila populasi tinggi.', '2026-12-09 01:42:18', '2026-12-09 01:42:18'),
(9, 'P09', 'Hama Kutu Daun', 'Aphididae (Myzus persicae, Aphis gossypii)', 'hama', 'Kutu bergerombol di bawah daun muda/pucuk. Daun mengkerut, keriting, melingkar;\ntanaman kerdil.', 'Manfaatkan musuh alami (kumbang macan, laba-laba), sanitasi, insektisida bila\npopulasi lebih dari 50 ekor per tanaman.', '2026-12-09 01:42:18', '2026-12-09 01:42:18'),
(10, 'P10', 'Hama Kutu Kebul', 'Bemisia tabaci', 'hama', 'Serangga kecil putih beterbangan saat tanaman digoyang. Embun madu memicu\nlapisan hitam jelaga pada daun.', 'Pasang perangkap kuning, tumpangsari dengan Tagetes (kenikir), manfaatkan musuh\nalami, rotasi tanaman. Pestisida selektif sebagai pilihan terakhir.', '2026-12-09 01:42:18', '2026-12-09 01:42:18');

-- --------------------------------------------------------

--
-- Table structure for table `permissions`
--

CREATE TABLE `permissions` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `guard_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `guard_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES
(1, 'admin', 'web', '2026-12-09 01:42:17', '2026-12-09 01:42:17');

-- --------------------------------------------------------

--
-- Table structure for table `role_has_permissions`
--

CREATE TABLE `role_has_permissions` (
  `permission_id` bigint UNSIGNED NOT NULL,
  `role_id` bigint UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('FZnctY3MBnRnPbk88XA0Yjk5Im86PDaUYDu65Kci', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 OPR/141.0.0.0', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiTWMxZnk3ODh5SnRYUGtLTDFrZE5mZGNnVlluZllBVGdCZm9VZkw0ViI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJuZXciO2E6MDp7fXM6Mzoib2xkIjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9sb2dpbiI7czo1OiJyb3V0ZSI7czo1OiJsb2dpbiI7fX0=', 1796788650),
('xszeT9O4fCqa1dQ1mykyrttjHNC6p8qwZ6ycu1Pm', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', 'YTo3OntzOjY6Il90b2tlbiI7czo0MDoidDRCejU0aGU0MUdyRTVVSm56MmRVZlpTeDZaMHJPenJvT3NtU3pPUyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mzc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9hZG1pbi9kYXNoYm9hcmQiO3M6NToicm91dGUiO3M6MTU6ImFkbWluLmRhc2hib2FyZCI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fXM6NToia2lvc2siO2E6MDp7fXM6MzoidXJsIjthOjA6e31zOjUwOiJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aToxO3M6MTc6InBhc3N3b3JkX2hhc2hfd2ViIjtzOjY0OiJlMWUyMjBjYWE5NjNiYzZkM2JlYWYzZTU0MDg5Nzk2YTQwYzk4OWM5YTBhMTE2ZDE1YzQwODI2MWJhOTNiMjE0Ijt9', 1796788663);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint UNSIGNED NOT NULL,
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

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Administrator', 'admin@pakar.test', NULL, '$2y$12$scMgvsNREIkdFEkisxo9b.ibd8qftJMErRSHTaWtrqAfaS.ZKXOyW', NULL, '2026-12-09 01:42:17', '2026-12-09 01:42:17'),
(2, 'Tamu', 'tamu@pakar.test', NULL, '$2y$12$pC00fbaRGwdYKgS1kWuNtOjQk1tBUEyiFLCq4eYnfrrkXErqTL4hq', NULL, '2026-12-09 01:42:18', '2026-12-09 01:42:18');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `aturan`
--
ALTER TABLE `aturan`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `aturan_kode_unique` (`kode`),
  ADD KEY `aturan_penyakit_id_foreign` (`penyakit_id`);

--
-- Indexes for table `aturan_gejala`
--
ALTER TABLE `aturan_gejala`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `aturan_gejala_aturan_id_gejala_id_unique` (`aturan_id`,`gejala_id`),
  ADD KEY `aturan_gejala_gejala_id_foreign` (`gejala_id`);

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
-- Indexes for table `gejala`
--
ALTER TABLE `gejala`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `gejala_kode_unique` (`kode`);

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
-- Indexes for table `konsultasi`
--
ALTER TABLE `konsultasi`
  ADD PRIMARY KEY (`id`),
  ADD KEY `konsultasi_penyakit_id_foreign` (`penyakit_id`),
  ADD KEY `konsultasi_aturan_id_foreign` (`aturan_id`);

--
-- Indexes for table `konsultasi_jawaban`
--
ALTER TABLE `konsultasi_jawaban`
  ADD PRIMARY KEY (`id`),
  ADD KEY `konsultasi_jawaban_konsultasi_id_foreign` (`konsultasi_id`),
  ADD KEY `konsultasi_jawaban_gejala_id_foreign` (`gejala_id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `model_has_permissions`
--
ALTER TABLE `model_has_permissions`
  ADD PRIMARY KEY (`permission_id`,`model_id`,`model_type`),
  ADD KEY `model_has_permissions_model_id_model_type_index` (`model_id`,`model_type`);

--
-- Indexes for table `model_has_roles`
--
ALTER TABLE `model_has_roles`
  ADD PRIMARY KEY (`role_id`,`model_id`,`model_type`),
  ADD KEY `model_has_roles_model_id_model_type_index` (`model_id`,`model_type`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `penyakit`
--
ALTER TABLE `penyakit`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `penyakit_kode_unique` (`kode`);

--
-- Indexes for table `permissions`
--
ALTER TABLE `permissions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `permissions_name_guard_name_unique` (`name`,`guard_name`);

--
-- Indexes for table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `roles_name_guard_name_unique` (`name`,`guard_name`);

--
-- Indexes for table `role_has_permissions`
--
ALTER TABLE `role_has_permissions`
  ADD PRIMARY KEY (`permission_id`,`role_id`),
  ADD KEY `role_has_permissions_role_id_foreign` (`role_id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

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
-- AUTO_INCREMENT for table `aturan`
--
ALTER TABLE `aturan`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `aturan_gejala`
--
ALTER TABLE `aturan_gejala`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `gejala`
--
ALTER TABLE `gejala`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `konsultasi`
--
ALTER TABLE `konsultasi`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `konsultasi_jawaban`
--
ALTER TABLE `konsultasi_jawaban`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `penyakit`
--
ALTER TABLE `penyakit`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `permissions`
--
ALTER TABLE `permissions`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `aturan`
--
ALTER TABLE `aturan`
  ADD CONSTRAINT `aturan_penyakit_id_foreign` FOREIGN KEY (`penyakit_id`) REFERENCES `penyakit` (`id`) ON DELETE RESTRICT;

--
-- Constraints for table `aturan_gejala`
--
ALTER TABLE `aturan_gejala`
  ADD CONSTRAINT `aturan_gejala_aturan_id_foreign` FOREIGN KEY (`aturan_id`) REFERENCES `aturan` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `aturan_gejala_gejala_id_foreign` FOREIGN KEY (`gejala_id`) REFERENCES `gejala` (`id`) ON DELETE RESTRICT;

--
-- Constraints for table `konsultasi`
--
ALTER TABLE `konsultasi`
  ADD CONSTRAINT `konsultasi_aturan_id_foreign` FOREIGN KEY (`aturan_id`) REFERENCES `aturan` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `konsultasi_penyakit_id_foreign` FOREIGN KEY (`penyakit_id`) REFERENCES `penyakit` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `konsultasi_jawaban`
--
ALTER TABLE `konsultasi_jawaban`
  ADD CONSTRAINT `konsultasi_jawaban_gejala_id_foreign` FOREIGN KEY (`gejala_id`) REFERENCES `gejala` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `konsultasi_jawaban_konsultasi_id_foreign` FOREIGN KEY (`konsultasi_id`) REFERENCES `konsultasi` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `model_has_permissions`
--
ALTER TABLE `model_has_permissions`
  ADD CONSTRAINT `model_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `model_has_roles`
--
ALTER TABLE `model_has_roles`
  ADD CONSTRAINT `model_has_roles_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `role_has_permissions`
--
ALTER TABLE `role_has_permissions`
  ADD CONSTRAINT `role_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `role_has_permissions_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
