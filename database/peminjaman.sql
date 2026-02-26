-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Feb 26, 2026 at 09:53 PM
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
-- Database: `peminjaman`
--

-- --------------------------------------------------------

--
-- Table structure for table `buku`
--

CREATE TABLE `buku` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `judul` varchar(255) NOT NULL,
  `pengarang` varchar(255) NOT NULL,
  `penerbit` varchar(255) NOT NULL,
  `isbn` varchar(255) NOT NULL,
  `tahun_terbit` year(4) NOT NULL,
  `kategori_id` bigint(20) UNSIGNED NOT NULL,
  `stok` int(11) NOT NULL DEFAULT 0,
  `deskripsi` text DEFAULT NULL,
  `cover` varchar(255) DEFAULT NULL,
  `rak` varchar(255) DEFAULT NULL COMMENT 'Lokasi rak perpustakaan',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `buku`
--

INSERT INTO `buku` (`id`, `judul`, `pengarang`, `penerbit`, `isbn`, `tahun_terbit`, `kategori_id`, `stok`, `deskripsi`, `cover`, `rak`, `created_at`, `updated_at`, `deleted_at`) VALUES
(292, 'Matematika Kelas 7', 'Tim Kemdikbud', 'Erlangga', '9786020010011', '2021', 1, 10, 'Buku Matematika kelas 7 SMP', 'mtk7.jpg', 'Rak A1', '2026-02-26 17:23:00', '2026-02-26 17:23:00', NULL),
(293, 'Matematika Kelas 8', 'Tim Kemdikbud', 'Erlangga', '9786020010012', '2021', 1, 10, 'Buku Matematika kelas 8 SMP', 'mtk8.jpg', 'Rak A1', '2026-02-26 17:23:00', '2026-02-26 17:23:00', NULL),
(294, 'Matematika Kelas 9', 'Tim Kemdikbud', 'Erlangga', '9786020010013', '2021', 1, 10, 'Buku Matematika kelas 9 SMP', 'mtk9.jpg', 'Rak A1', '2026-02-26 17:23:00', '2026-02-26 17:23:00', NULL),
(295, 'Bahasa Indonesia 7', 'Tim Kemdikbud', 'Yudhistira', '9786020010021', '2021', 1, 7, 'Bahasa Indonesia kelas 7', 'bindo7.jpg', 'Rak A2', '2026-02-26 17:23:00', '2026-02-26 13:04:53', NULL),
(296, 'Bahasa Indonesia 8', 'Tim Kemdikbud', 'Yudhistira', '9786020010022', '2021', 1, 8, 'Bahasa Indonesia kelas 8', 'bindo8.jpg', 'Rak A2', '2026-02-26 17:23:00', '2026-02-26 17:23:00', NULL),
(297, 'Bahasa Indonesia 9', 'Tim Kemdikbud', 'Yudhistira', '9786020010023', '2021', 1, 8, 'Bahasa Indonesia kelas 9', 'bindo9.jpg', 'Rak A2', '2026-02-26 17:23:00', '2026-02-26 17:23:00', NULL),
(298, 'IPA Kelas 7', 'Tim Kemdikbud', 'Intan Pariwara', '9786020010031', '2020', 6, 7, 'IPA kelas 7 SMP', 'ipa7.jpg', 'Rak A3', '2026-02-26 17:23:00', '2026-02-26 17:23:00', NULL),
(299, 'IPA Kelas 8', 'Tim Kemdikbud', 'Intan Pariwara', '9786020010032', '2020', 6, 7, 'IPA kelas 8 SMP', 'ipa8.jpg', 'Rak A3', '2026-02-26 17:23:00', '2026-02-26 17:23:00', NULL),
(300, 'IPA Kelas 9', 'Tim Kemdikbud', 'Intan Pariwara', '9786020010033', '2020', 6, 7, 'IPA kelas 9 SMP', 'ipa9.jpg', 'Rak A3', '2026-02-26 17:23:00', '2026-02-26 17:23:00', NULL),
(301, 'IPS Kelas 7', 'Tim Kemdikbud', 'Bumi Aksara', '9786020010041', '2020', 1, 6, 'IPS kelas 7 SMP', 'ips7.jpg', 'Rak A4', '2026-02-26 17:23:00', '2026-02-26 17:23:00', NULL),
(302, 'IPS Kelas 8', 'Tim Kemdikbud', 'Bumi Aksara', '9786020010042', '2020', 1, 6, 'IPS kelas 8 SMP', 'ips8.jpg', 'Rak A4', '2026-02-26 17:23:00', '2026-02-26 17:23:00', NULL),
(303, 'IPS Kelas 9', 'Tim Kemdikbud', 'Bumi Aksara', '9786020010043', '2020', 1, 6, 'IPS kelas 9 SMP', 'ips9.jpg', 'Rak A4', '2026-02-26 17:23:00', '2026-02-26 17:23:00', NULL),
(304, 'Laskar Pelangi', 'Andrea Hirata', 'Bentang', '9786020010101', '2018', 2, 5, 'Novel inspiratif pelajar', 'lp.jpg', 'Rak B1', '2026-02-26 17:23:00', '2026-02-26 17:23:00', NULL),
(305, 'Sang Pemimpi', 'Andrea Hirata', 'Bentang', '9786020010102', '2018', 2, 5, 'Kelanjutan Laskar Pelangi', 'sp.jpg', 'Rak B1', '2026-02-26 17:23:00', '2026-02-26 17:23:00', NULL),
(306, 'Negeri 5 Menara', 'Ahmad Fuadi', 'Gramedia', '9786020010103', '2017', 2, 5, 'Novel pendidikan', 'n5m.jpg', 'Rak B1', '2026-02-26 17:23:00', '2026-02-26 17:23:00', NULL),
(307, 'Buku SMP 1', 'Penulis A', 'Penerbit A', '9786020090001', '2019', 3, 4, 'Buku pengetahuan umum SMP', 'buku1.jpg', 'Rak C1', '2026-02-26 17:23:00', '2026-02-26 17:23:00', NULL),
(308, 'Buku SMP 2', 'Penulis B', 'Penerbit B', '9786020090002', '2019', 3, 4, 'Buku pengetahuan umum SMP', 'buku2.jpg', 'Rak C1', '2026-02-26 17:23:00', '2026-02-26 17:23:00', NULL),
(309, 'Buku SMP 3', 'Penulis C', 'Penerbit C', '9786020090003', '2019', 4, 4, 'Buku agama SMP', 'buku3.jpg', 'Rak C2', '2026-02-26 17:23:00', '2026-02-26 17:23:00', NULL),
(310, 'Buku SMP 4', 'Penulis D', 'Penerbit D', '9786020090004', '2019', 5, 4, 'Buku sejarah SMP', 'buku4.jpg', 'Rak C2', '2026-02-26 17:23:00', '2026-02-26 17:23:00', NULL),
(311, 'Buku SMP 5', 'Penulis E', 'Penerbit E', '9786020090005', '2019', 7, 4, 'Buku bahasa SMP', 'buku5.jpg', 'Rak C3', '2026-02-26 17:23:00', '2026-02-26 17:23:00', NULL),
(312, 'Matematika Kelas 9', 'adlh pokokny', 'gt', '3143353545', '2025', 1, 10, 'DWDWDWQFEF', 'covers/OdInQ7130u7L7dqVJjzumGf58rjkUlHTH5otnw4C.png', NULL, '2026-02-26 13:20:41', '2026-02-26 13:20:41', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL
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
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) UNSIGNED NOT NULL,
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
-- Table structure for table `kategori`
--

CREATE TABLE `kategori` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama` varchar(255) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `kategori`
--

INSERT INTO `kategori` (`id`, `nama`, `deskripsi`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'Pelajaran', 'Buku mata pelajaran SMP', '2026-02-26 17:22:37', '2026-02-26 17:22:37', NULL),
(2, 'Cerita', 'Buku cerita dan novel SMP', '2026-02-26 17:22:37', '2026-02-26 17:22:37', NULL),
(3, 'Pengetahuan Umum', 'Buku wawasan umum', '2026-02-26 17:22:37', '2026-02-26 17:22:37', NULL),
(4, 'Agama', 'Buku pendidikan agama', '2026-02-26 17:22:37', '2026-02-26 17:22:37', NULL),
(5, 'Sejarah', 'Buku sejarah Indonesia dan dunia', '2026-02-26 17:22:37', '2026-02-26 17:22:37', NULL),
(6, 'Sains', 'Buku sains dan teknologi', '2026-02-26 17:22:37', '2026-02-26 17:22:37', NULL),
(7, 'Bahasa', 'Buku bahasa asing & daerah', '2026-02-26 17:22:37', '2026-02-26 17:22:37', NULL),
(8, 'Biografi', 'Buku kisah tokoh', '2026-02-26 17:22:37', '2026-02-26 17:22:37', NULL),
(9, 'Kamus', 'Buku kamus dan istilah', '2026-02-26 17:22:37', '2026-02-26 17:22:37', NULL),
(10, 'Majalah', 'Majalah edukasi siswa', '2026-02-26 17:22:37', '2026-02-26 17:22:37', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `log_aktivitas`
--

CREATE TABLE `log_aktivitas` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `aksi` varchar(255) NOT NULL COMMENT 'Aksi: create, read, update, delete, login, logout',
  `table_name` varchar(255) NOT NULL COMMENT 'Nama tabel yang diakses',
  `record_id` varchar(255) DEFAULT NULL COMMENT 'ID record yang diakses',
  `deskripsi` longtext DEFAULT NULL COMMENT 'Deskripsi detail aksi',
  `ip_address` varchar(255) DEFAULT NULL COMMENT 'IP address user',
  `user_agent` varchar(255) DEFAULT NULL COMMENT 'User agent browser',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `log_aktivitas`
--

INSERT INTO `log_aktivitas` (`id`, `user_id`, `aksi`, `table_name`, `record_id`, `deskripsi`, `ip_address`, `user_agent`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, NULL, 'logout', 'users', '1', 'User logout dari sistem', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-02-24 21:49:33', '2026-02-24 21:49:33', NULL),
(2, NULL, 'borrow_book', 'transaksi', '3', 'Siswa Siswa Contoh meminjam buku \"The Lord of the Rings\"', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-02-24 23:16:36', '2026-02-24 23:16:36', NULL),
(3, NULL, 'logout', 'users', '3', 'User logout dari sistem', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-02-24 23:23:26', '2026-02-24 23:23:26', NULL),
(4, NULL, 'return_book', 'transaksi', '3', 'Buku \"The Lord of the Rings\" dikembalikan oleh Siswa Contoh', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-02-24 23:23:54', '2026-02-24 23:23:54', NULL),
(5, NULL, 'logout', 'users', '1', 'User logout dari sistem', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-02-24 23:33:35', '2026-02-24 23:33:35', NULL),
(6, NULL, 'return_request', 'transaksi', '2', 'Siswa Siswa Contoh mengajukan permintaan pengembalian buku \"Sapiens\"', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-02-24 23:33:53', '2026-02-24 23:33:53', NULL),
(7, NULL, 'logout', 'users', '3', 'User logout dari sistem', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-02-24 23:33:55', '2026-02-24 23:33:55', NULL),
(8, NULL, 'return_request', 'transaksi', '1', 'Siswa Siswa Contoh mengajukan permintaan pengembalian buku \"Harry Potter and the Philosopher\'s Stone\"', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0', '2026-02-24 23:35:29', '2026-02-24 23:35:29', NULL),
(9, NULL, 'return_book', 'transaksi', '2', 'Buku \"Sapiens\" dikembalikan oleh Siswa Contoh', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-02-24 23:52:54', '2026-02-24 23:52:54', NULL),
(10, NULL, 'return_book', 'transaksi', '1', 'Buku \"Harry Potter and the Philosopher\'s Stone\" dikembalikan oleh Siswa Contoh', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-02-24 23:52:57', '2026-02-24 23:52:57', NULL),
(11, NULL, 'logout', 'users', '1', 'User logout dari sistem', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-02-25 00:06:16', '2026-02-25 00:06:16', NULL),
(12, NULL, 'logout', 'users', '4', 'User logout dari sistem', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-02-25 00:39:29', '2026-02-25 00:39:29', NULL),
(13, NULL, 'logout', 'users', '1', 'User logout dari sistem', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-02-25 00:43:29', '2026-02-25 00:43:29', NULL),
(14, NULL, 'logout', 'users', '1', 'User logout dari sistem', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-02-25 18:09:14', '2026-02-25 18:09:14', NULL),
(15, NULL, 'logout', 'users', '4', 'User logout dari sistem', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-02-26 01:40:22', '2026-02-26 01:40:22', NULL),
(16, NULL, 'logout', 'users', '1', 'User logout dari sistem', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-02-26 02:48:02', '2026-02-26 02:48:02', NULL),
(17, NULL, 'logout', 'users', '3', 'User logout dari sistem', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-02-26 02:59:09', '2026-02-26 02:59:09', NULL),
(18, NULL, 'logout', 'users', '1', 'User logout dari sistem', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-02-26 02:59:57', '2026-02-26 02:59:57', NULL),
(19, NULL, 'logout', 'users', '3', 'User logout dari sistem', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-02-26 03:00:26', '2026-02-26 03:00:26', NULL),
(20, NULL, 'logout', 'users', '1', 'User logout dari sistem', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-02-26 03:05:08', '2026-02-26 03:05:08', NULL),
(21, NULL, 'logout', 'users', '4', 'User logout dari sistem', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-02-26 03:10:23', '2026-02-26 03:10:23', NULL),
(22, NULL, 'logout', 'users', '3', 'User logout dari sistem', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-02-26 03:22:08', '2026-02-26 03:22:08', NULL),
(23, NULL, 'logout', 'users', '1', 'User logout dari sistem', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-02-26 04:43:43', '2026-02-26 04:43:43', NULL),
(24, NULL, 'logout', 'users', '3', 'User logout dari sistem', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-02-26 04:46:44', '2026-02-26 04:46:44', NULL),
(25, NULL, 'logout', 'users', '1', 'User logout dari sistem', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-02-26 05:00:08', '2026-02-26 05:00:08', NULL),
(26, NULL, 'logout', 'users', '4', 'User logout dari sistem', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-02-26 05:09:52', '2026-02-26 05:09:52', NULL),
(27, NULL, 'logout', 'users', '2', 'User logout dari sistem', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-02-26 05:10:22', '2026-02-26 05:10:22', NULL),
(28, NULL, 'logout', 'users', '4', 'User logout dari sistem', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-02-26 05:17:10', '2026-02-26 05:17:10', NULL),
(29, NULL, 'logout', 'users', '1', 'User logout dari sistem', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-02-26 05:20:26', '2026-02-26 05:20:26', NULL),
(30, NULL, 'borrow_book', 'transaksi', '1142', 'Siswa joni meminjam buku \"Petualangan Kancil\"', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-02-26 05:26:27', '2026-02-26 05:26:27', NULL),
(31, NULL, 'borrow_book', 'transaksi', '1143', 'Siswa joni meminjam buku \"Si Pitung Anak Betawi\"', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-02-26 05:26:59', '2026-02-26 05:26:59', NULL),
(32, 107, 'logout', 'users', '107', 'User logout dari sistem', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-02-26 10:04:07', '2026-02-26 10:04:07', NULL),
(33, NULL, 'register', 'users', '108', 'User baru mendaftar dengan email: catur@gmail.com', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-02-26 10:05:37', '2026-02-26 10:05:37', NULL),
(34, 108, 'logout', 'users', '108', 'User logout dari sistem', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-02-26 12:05:19', '2026-02-26 12:05:19', NULL),
(35, 107, 'logout', 'users', '107', 'User logout dari sistem', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-02-26 12:06:43', '2026-02-26 12:06:43', NULL),
(36, 107, 'logout', 'users', '107', 'User logout dari sistem', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-02-26 12:29:38', '2026-02-26 12:29:38', NULL),
(37, 108, 'borrow_book', 'transaksi', '1144', 'Siswa Catur meminjam buku \"Bahasa Indonesia 7\"', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-02-26 13:04:53', '2026-02-26 13:04:53', NULL),
(38, 108, 'logout', 'users', '108', 'User logout dari sistem', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', '2026-02-26 13:17:19', '2026-02-26 13:17:19', NULL);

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
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_02_25_022923_kategori', 1),
(5, '2026_02_25_022924_buku', 1),
(6, '2026_02_25_022925_transaksi', 1),
(7, '2026_02_25_030001_tambah_kolom_users', 1),
(8, '2026_02_25_030002_tambah_kolom_buku', 1),
(9, '2026_02_25_030003_tambah_kolom_transaksi', 1),
(10, '2026_02_25_030004_buat_tabel_pengaturan', 1),
(11, '2026_02_25_030005_buat_tabel_log_aktivitas', 1),
(12, '2026_02_25_030006_tambah_softdeletes_dan_superadmin', 1),
(13, '2026_02_25_030007_tambah_status_menunggu_persetujuan', 2),
(14, '2026_02_25_030008_tambah_soft_deletes', 2);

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
-- Table structure for table `pengaturan`
--

CREATE TABLE `pengaturan` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `kunci` varchar(255) NOT NULL COMMENT 'Kunci pengaturan (contoh: denda_per_hari)',
  `nilai` text NOT NULL COMMENT 'Nilai pengaturan',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pengaturan`
--

INSERT INTO `pengaturan` (`id`, `kunci`, `nilai`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'denda_per_hari', '5000', '2026-02-24 21:32:49', '2026-02-24 21:32:49', NULL),
(2, 'durasi_peminjaman_default_hari', '7', '2026-02-24 21:32:49', '2026-02-24 21:32:49', NULL),
(3, 'judul_perpustakaan', 'Perpustakaan Sekolah', '2026-02-24 21:32:49', '2026-02-24 21:32:49', NULL),
(4, 'alamat_perpustakaan', 'Jalan Pendidikan No. 123, Jakarta', '2026-02-24 21:32:49', '2026-02-24 21:32:49', NULL),
(5, 'jam_buka', '07:00', '2026-02-24 21:32:49', '2026-02-24 21:32:49', NULL),
(6, 'jam_tutup', '16:00', '2026-02-24 21:32:49', '2026-02-24 21:32:49', NULL),
(7, 'max_peminjaman_per_siswa', '3', '2026-02-24 21:32:49', '2026-02-24 21:32:49', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('kjL6mIIqbdAPkMz2OOOvUkLd1csOgeEwhhSwxCGC', 107, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiM0trdEx0cU5ucTdHNFJHclJiaXZKV2pINkJ5ckZjU243VmFZVnRQQyI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJuZXciO2E6MDp7fXM6Mzoib2xkIjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjY6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC91c2VyIjtzOjU6InJvdXRlIjtzOjExOiJ1c2VyLmRhZnRhciI7fXM6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjEwNzt9', 1772137656);

-- --------------------------------------------------------

--
-- Table structure for table `transaksi`
--

CREATE TABLE `transaksi` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `buku_id` bigint(20) UNSIGNED NOT NULL,
  `tanggal_pinjam` date NOT NULL,
  `tanggal_kembali_rencanakan` date NOT NULL,
  `tanggal_kembali_aktual` date DEFAULT NULL,
  `status` enum('dipinjam','dikembalikan','hilang','menunggu_persetujuan') NOT NULL DEFAULT 'dipinjam',
  `denda` int(11) NOT NULL DEFAULT 0,
  `catatan` text DEFAULT NULL,
  `durasi_peminjaman_hari` int(11) DEFAULT NULL COMMENT 'Durasi peminjaman dalam hari',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `transaksi`
--

INSERT INTO `transaksi` (`id`, `user_id`, `buku_id`, `tanggal_pinjam`, `tanggal_kembali_rencanakan`, `tanggal_kembali_aktual`, `status`, `denda`, `catatan`, `durasi_peminjaman_hari`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1144, 108, 295, '2026-02-26', '2026-03-05', NULL, 'dipinjam', 0, NULL, 7, '2026-02-26 13:04:53', '2026-02-26 13:04:53', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `no_induk` varchar(255) DEFAULT NULL,
  `kelas` varchar(255) DEFAULT NULL COMMENT 'Kelas untuk siswa (contoh: 6A, 5B)',
  `alamat` varchar(255) DEFAULT NULL COMMENT 'Alamat rumah',
  `no_telepon` varchar(255) DEFAULT NULL COMMENT 'Nomor telepon',
  `foto_profil` varchar(255) DEFAULT NULL COMMENT 'Path foto profil',
  `role` enum('superadmin','admin','petugas','siswa') NOT NULL DEFAULT 'siswa',
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `no_induk`, `kelas`, `alamat`, `no_telepon`, `foto_profil`, `role`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`, `deleted_at`) VALUES
(107, 'Mei', 'mei@gmail.com', 'SIS458', NULL, NULL, NULL, NULL, 'admin', NULL, '$2y$12$7xFosQzMqO3qkXYOSZd2T.z0YxoiB/qfLbdM8YtCm2dMfm1WR3xAO', NULL, '2026-02-26 09:57:06', '2026-02-26 09:57:06', NULL),
(108, 'Catur', 'catur@gmail.com', 'ADM010', NULL, NULL, NULL, NULL, 'siswa', NULL, '$2y$12$8wgZN8QJznWXEAlytl3Z5O9ATBsfIhpf689jK41JrvKRC19uEtcx2', NULL, '2026-02-26 10:05:37', '2026-02-26 10:05:37', NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `buku`
--
ALTER TABLE `buku`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `buku_isbn_unique` (`isbn`),
  ADD KEY `buku_kategori_id_foreign` (`kategori_id`),
  ADD KEY `judul` (`judul`),
  ADD KEY `pengarang` (`pengarang`),
  ADD KEY `penerbit` (`penerbit`),
  ADD KEY `tahun_terbit` (`tahun_terbit`);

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
-- Indexes for table `kategori`
--
ALTER TABLE `kategori`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `kategori_nama_unique` (`nama`),
  ADD KEY `nama` (`nama`);

--
-- Indexes for table `log_aktivitas`
--
ALTER TABLE `log_aktivitas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `log_aktivitas_user_id_foreign` (`user_id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `pengaturan`
--
ALTER TABLE `pengaturan`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `pengaturan_kunci_unique` (`kunci`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `transaksi`
--
ALTER TABLE `transaksi`
  ADD PRIMARY KEY (`id`),
  ADD KEY `transaksi_user_id_foreign` (`user_id`),
  ADD KEY `transaksi_buku_id_foreign` (`buku_id`),
  ADD KEY `status` (`status`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`),
  ADD UNIQUE KEY `users_no_induk_unique` (`no_induk`),
  ADD KEY `name` (`name`),
  ADD KEY `kelas` (`kelas`),
  ADD KEY `role` (`role`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `buku`
--
ALTER TABLE `buku`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=313;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `kategori`
--
ALTER TABLE `kategori`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `log_aktivitas`
--
ALTER TABLE `log_aktivitas`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=39;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `pengaturan`
--
ALTER TABLE `pengaturan`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `transaksi`
--
ALTER TABLE `transaksi`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1145;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=109;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `buku`
--
ALTER TABLE `buku`
  ADD CONSTRAINT `buku_kategori_id_foreign` FOREIGN KEY (`kategori_id`) REFERENCES `kategori` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `log_aktivitas`
--
ALTER TABLE `log_aktivitas`
  ADD CONSTRAINT `log_aktivitas_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `transaksi`
--
ALTER TABLE `transaksi`
  ADD CONSTRAINT `transaksi_buku_id_foreign` FOREIGN KEY (`buku_id`) REFERENCES `buku` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `transaksi_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
