-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Waktu pembuatan: 12 Jan 2026 pada 09.19
-- Versi server: 8.0.30
-- Versi PHP: 8.1.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `animelist`
--
CREATE DATABASE IF NOT EXISTS `animelist` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci;
USE `animelist`;

-- --------------------------------------------------------

--
-- Struktur dari tabel `admin`
--

CREATE TABLE `admin` (
  `id` int NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data untuk tabel `admin`
--

INSERT INTO `admin` (`id`, `username`, `password`) VALUES
(1, 'admin', '0192023a7bbd73250516f069df18b500');

-- --------------------------------------------------------

--
-- Struktur dari tabel `anime`
--

CREATE TABLE `anime` (
  `id` int NOT NULL,
  `judul` varchar(100) NOT NULL,
  `genre` varchar(100) NOT NULL,
  `episode` int NOT NULL,
  `tanggal_rilis` date DEFAULT NULL,
  `deskripsi` text NOT NULL,
  `gambar` varchar(255) NOT NULL,
  `rating` float(3,1) DEFAULT '0.0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data untuk tabel `anime`
--

INSERT INTO `anime` (`id`, `judul`, `genre`, `episode`, `tanggal_rilis`, `deskripsi`, `gambar`, `rating`) VALUES
(5, 'Naruto', 'seinen, action', 700, '2002-10-03', 'Naruto adalah anime tentang seorang ninja muda bernama Naruto Uzumaki yang menyimpan siluman rubah ekor sembilan di dalam tubuhnya. Ia berjuang untuk mendapatkan pengakuan dari warga desa dan bercita-cita menjadi Hokage, pemimpin terkuat di desanya. Naruto lulus dari akademi ninja bersama rivalnya, Sasuke Uchiha, dan sahabat mereka, Sakura Haruno, dan mereka bertarung menghadapi berbagai musuh, termasuk ancaman dari organisasi Akatsuki dan misi untuk menghentikan Sasuke yang ingin membalas dendam. ', '1764856607_MV5BZTNjOWI0ZTAtOGY1OS00ZGU0LWEyOWYtMjhkYjdlYmVjMDk2XkEyXkFqcGc@._V1_FMjpg_UX1000_.jpg', 10.0),
(9, 'Orb: On the Movements of the Earth', 'historical, drama, mystery, and seinen', 24, '2022-03-10', '\"Orb: On the Movements of the Earth\" adalah sebuah anime yang berlatar di Polandia pada abad ke-15, di mana tokoh utamanya, Rafal, seorang anak ajaib, tertarik pada astronomi meskipun teori pergerakan bumi dianggap sesat dan berbahaya pada masanya. Kisahnya mengikuti perjalanan Rafal dan orang-orang lainnya dari berbagai generasi yang terus berusaha mengungkap kebenaran ilmiah tentang alam semesta, yang sering kali harus dihadapi dengan penolakan dan penganiayaan dari pihak gereja dan masyarakat yang terikat dogma', '1764856062_MV5BNjRmMThlN2EtYTM0Ni00MjBjLWFmZmMtOGYxZWI1MzUzNzJhXkEyXkFqcGc@._V1_FMjpg_UX1000_.jpg', 10.0),
(10, 'Akame Ga Kill', 'action, dark fantasy, and shōnen genres', 24, '2020-09-23', 'Akame ga Kill! adalah serial anime tentang Tatsumi, seorang pemuda yang bergabung dengan kelompok pembunuh bayaran bernama Night Raid untuk menggulingkan kekaisaran yang korup dan menyelamatkan desanya yang miskin. Setelah melihat korupsi yang merajalela di ibu kota, ia bergabung dengan Night Raid, yang menugaskannya untuk melakukan misi-misi berbahaya melawan para pejabat korup yang membuat rakyat sengsara. Serial ini dikenal karena pertempuran brutal dan seringnya kematian karakter.', '1764856275_sinopsisakamegakill.webp', 10.0),
(11, 'Sousou no Frieren', 'Fantasi, Petualangan, dan Drama', 24, '2021-10-23', 'Sousou no Frieren bercerita tentang Frieren, seorang penyihir elf yang telah hidup berabad-abad, yang bersama teman-teman pahlawannya (Himmel, Eisen, dan Heiter) berhasil mengalahkan Raja Iblis. Setelah 10 tahun bertualang, mereka bubar, namun karena Frieren hidup lebih lama, ia harus menghadapi kenyataan bahwa teman-temannya akan mati lebih dulu', '1764856413_F-D0aqLa0AAESVr.jpg', 10.0),
(12, 'JJK MOVIE', 'action', 1, '2022-06-21', 'Film kompilasi ini menyatukan klimaks dari Insiden Shibuya dan awal dari Culling Game, sebuah permainan mematikan yang mengubah Jepang menjadi koloni kutukan. Di tengah kekacauan dan penjara Prison Realm Satoru Gojo, Yuta Okkotsu (senior Yuji) mendapat tugas dari otoritas untuk mengeksekusi Yuji Itadori.', '1764941625_JJK_Execution_KV_RGB_GKIDS_A02.webp', 8.0),
(13, 'Nanatsu No Taizai', 'action,shonen,adventure', 12, '2025-12-08', 'Nanatsu no Taizai (The Seven Deadly Sins) bercerita tentang sekelompok ksatria legendaris di Kerajaan Britannia yang difitnah melakukan pengkhianatan, lalu bubar. Cerita dimulai saat Putri Elizabeth Liones mencari pemimpin mereka, Meliodas, pemilik bar \"The Boar Hat,\" untuk meminta bantuan mengembalikan kerajaannya yang direbut oleh Ksatria Suci. Bersama, mereka memulai perjalanan untuk mengumpulkan kembali Tujuh Dosa Mematikan lainnya demi mengalahkan Ksatria Suci tirani dan memulihkan kedamaian Britannia.', '1765024444_MV5BYTU5NzY1N2ItODhhOS00M2Y2LWJiYzItNjAzYzVjMzE0NmM1XkEyXkFqcGc@._V1_.jpg', 6.0);

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `anime`
--
ALTER TABLE `anime`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `anime`
--
ALTER TABLE `anime`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
