-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 30 Bulan Mei 2026 pada 02.51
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
-- Database: `kelulusan`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `pengaturan`
--

CREATE TABLE `pengaturan` (
  `status` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `pengaturan`
--

INSERT INTO `pengaturan` (`status`) VALUES
(1);

-- --------------------------------------------------------

--
-- Struktur dari tabel `pengumuman`
--

CREATE TABLE `pengumuman` (
  `id` int(11) NOT NULL,
  `judul` varchar(30) NOT NULL,
  `isi` text CHARACTER SET utf8 COLLATE utf8_swedish_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `pengumuman`
--

INSERT INTO `pengumuman` (`id`, `judul`, `isi`) VALUES
(1, 'INFORMASI KELULUSAN SISWA', 'Bagi yang membutuhkan Surat Keterangan Lulus, Surat Kelakuan Baik dan Kartu NISN, silakan menghubungi bapak guru wali kelas ');

-- --------------------------------------------------------

--
-- Struktur dari tabel `profil_sekolah`
--

CREATE TABLE `profil_sekolah` (
  `nama_sekolah` varchar(255) NOT NULL,
  `judul_web` varchar(255) NOT NULL,
  `status` int(11) NOT NULL,
  `wa` varchar(30) NOT NULL,
  `gambar` varchar(60) NOT NULL,
  `url_web_utama` varchar(255) NOT NULL DEFAULT '#'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `profil_sekolah`
--

INSERT INTO `profil_sekolah` (`nama_sekolah`, `judul_web`, `status`, `wa`, `gambar`, `url_web_utama`) VALUES
('SDN BAMBU APUS 04 ', 'Info Kelulusan Siswa ', 1, '81291858580', 'logodki.png', '#');

-- --------------------------------------------------------

--
-- Struktur dari tabel `siswa`
--

CREATE TABLE `siswa` (
  `id` int(11) NOT NULL,
  `nisn` varchar(30) NOT NULL,
  `nama_siswa` varchar(255) NOT NULL,
  `kelas` varchar(10) NOT NULL,
  `keterangan` varchar(20) NOT NULL,
  `status` int(2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `siswa`
--

INSERT INTO `siswa` (`id`, `nisn`, `nama_siswa`, `kelas`, `keterangan`, `status`) VALUES
(192, '3128227113', 'ACHMAD KHAIRUN NISZAM', 'VI A', '1', 1),
(193, '3121483783', 'AIENIE PUTRI', 'VI A', '1', 0),
(194, '3125953096', 'AL-FATHAN ADHA SULAIMAN', 'VI A', '1', 0),
(195, '3123530355', 'ALLIA CARISSA WINAHYO', 'VI A', '1', 0),
(196, '3125417844', 'ANDRA FERDIYANSYAH', 'VI A', '1', 0),
(197, '3133246033', 'ARNINDYA REGINA HAFIZAH', 'VI A', '1', 0),
(198, '0123506467', 'AZKA SATRIA PRATAMA', 'VI A', '1', 0),
(199, '3125625662', 'BARA ULIAN', 'VI A', '1', 0),
(200, '3125618750', 'DZAKY MISBAHUL ZHAFAR', 'VI A', '1', 0),
(201, '3133540503', 'FAIZ MIRZA HAZIQ', 'VI A', '1', 0),
(202, '3135476137', 'FANI CINTYA PUTRI', 'VI A', '1', 0),
(203, '3136193431', 'FAREL FEBRIANSYAH', 'VI A', '1', 0),
(204, '0122638341', 'FARHAN SIDIK DWI SAPUTRA', 'VI A', '1', 0),
(205, '0124181211', 'FITRIA NURISKI', 'VI A', '1', 0),
(206, '3139729892', 'Inkha Meadlia putri', 'VI A', '1', 0),
(207, '0131608344', 'JIHAN NURHASANAH', 'VI A', '1', 0),
(208, '3132334713', 'MARSYA RAZITA', 'VI A', '1', 0),
(209, '3129676998', 'MUHAMMAD FATIR HAMFARA', 'VI A', '1', 0),
(210, '0132697857', 'MUHAMMAD KENDRA FEBRIAN', 'VI A', '1', 0),
(211, '3120633524', 'NABILA CALLYSTA PUTRI', 'VI A', '1', 0),
(212, '3133284535', 'NABILA TRIANDITA', 'VI A', '1', 1),
(213, '3126125484', 'NASYWA RAFIDA HAMDUNA', 'VI A', '1', 0),
(214, '3129266668', 'OKTARINI TSANIYATI ASEGAF', 'VI A', '1', 0),
(215, '0124010832', 'PINGKAN ISHABELLA PUTRI', 'VI A', '1', 0),
(216, '3133926023', 'RAFA VINO BASTIAN', 'VI A', '1', 0),
(217, '3131467439', 'REFHANDRI APRILLIAN WIJAYA', 'VI A', '1', 0),
(218, '3138366673', 'RIFKI MAULANA SYAHIR', 'VI A', '1', 0),
(219, '3124466004', 'SABRINA OLIVIA', 'VI A', '1', 0),
(220, '3134911363', 'SALWA AZKA AZQIA', 'VI A', '1', 0),
(221, '3137185848', 'SANTI DWI ASTUTI', 'VI A', '1', 0),
(222, '3132363104', 'SYAQIRA FAIQAH RANJANI', 'VI A', '1', 0),
(223, '3129248601', 'TEUKU AWIS ISMU HAYKAL', 'VI A', '1', 0),
(224, '3139206862', 'AKHTAR DAIYAN FAEYZA', 'VI B', '1', 0),
(225, '3123679376', 'ALIKA SYAMSIAH KHUMAIRA', 'VI B', '1', 0),
(226, '3137475601', 'ANINDYA CIPTA KINASIH', 'VI B', '1', 0),
(227, '3135808165', 'AUFFARIZA AHLAN GEMILANG', 'VI B', '1', 0),
(228, '0128466627', 'AZKA FAIZI FEBRIAN', 'VI B', '1', 0),
(229, '3121683403', 'DESSY NURHASANAH', 'VI B', '1', 0),
(230, '3120061442', 'DIFFA AFFANDI WAHYU PRATAMA', 'VI B', '1', 0),
(231, '3131895369', 'DZAKA SATYA PANDITA', 'VI B', '1', 0),
(232, '3126419069', 'FADHILLAH ALYAA  RAHMA', 'VI B', '1', 0),
(233, '0139111859', 'Faiqa Hafeeza', 'VI B', '1', 0),
(234, '3136921099', 'FHIKA DIANA DAMWYK', 'VI B', '1', 0),
(235, '0139849442', 'Firly Aulia', 'VI B', '1', 0),
(236, '0124826059', 'HANA HANIFA SYAKIRA', 'VI B', '1', 0),
(237, '3128261850', 'HELWA NUR AINNY OCTY', 'VI B', '1', 0),
(238, '0125824802', 'Kayla Zahratussyifa', 'VI B', '1', 0),
(239, '3133167586', 'KEISHA ANUGRAH PUTRA PRATAMA', 'VI B', '1', 0),
(240, '3135273475', 'KEZIA ALMIRA SURAHMAN', 'VI B', '1', 0),
(241, '3124653593', 'KHOIRUL FIQRI', 'VI B', '1', 0),
(242, '0133473635', 'MUHAMAD AKBAR FEBRIYANSAH', 'VI B', '1', 0),
(243, '3139199348', 'MUHAMMAD FADILLAH', 'VI B', '1', 0),
(244, '3132934015', 'MUHAMMAD FATHIR ABDULLAH', 'VI B', '1', 0),
(245, '3124353563', 'MUHAMMAD ZAIDAN FAZLI', 'VI B', '1', 0),
(246, '3133316598', 'NABIL RIYAD ATTAMIMI', 'VI B', '1', 0),
(247, '3121456479', 'NOUVAL STIAWAN', 'VI B', '1', 0),
(248, '0126471108', 'Rafli Adyakara Adnan', 'VI B', '1', 0),
(249, '3137140875', 'RAIHAN ARRAHMAN', 'VI B', '1', 0),
(250, '3122777315', 'SALSABILA RAHMADANI', 'VI B', '1', 0),
(251, '3136904339', 'SYAKIRA KAYLA NAYARA', 'VI B', '1', 0),
(252, '3138029223', 'TIARA AYU LESTARI', 'VI B', '1', 0),
(253, '0139070644', 'ZAHIRA FATIN MADANI', 'VI B', '1', 0),
(254, '0147746624', 'ZHAFIRA AISYAH AQILAH PUTRI', 'VI B', '1', 1);

-- --------------------------------------------------------

--
-- Struktur dari tabel `user`
--

CREATE TABLE `user` (
  `id` int(11) NOT NULL,
  `nama` varchar(25) NOT NULL,
  `username` varchar(35) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `user`
--

INSERT INTO `user` (`id`, `nama`, `username`, `password`) VALUES
(1, 'waw', 'admin', '$2y$10$T5nbEQR7vQaJD6AGh0JLy.qZjDnicf4DaKTPTb.UHcZ3eOkRJXdeq');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `pengumuman`
--
ALTER TABLE `pengumuman`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `siswa`
--
ALTER TABLE `siswa`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `pengumuman`
--
ALTER TABLE `pengumuman`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `siswa`
--
ALTER TABLE `siswa`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=255;

--
-- AUTO_INCREMENT untuk tabel `user`
--
ALTER TABLE `user`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
