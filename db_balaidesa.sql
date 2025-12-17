-- phpMyAdmin SQL Dump
-- version 5.0.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 04 Sep 2024 pada 10.32
-- Versi server: 10.4.11-MariaDB
-- Versi PHP: 7.4.1

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_balaidesa`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `identitas`
--

CREATE TABLE `identitas` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `foto_ktp` text NOT NULL,
  `nama_lengkap` varchar(100) NOT NULL,
  `nik` varchar(16) NOT NULL,
  `no_kk` varchar(16) NOT NULL,
  `tempat_lahir` varchar(100) NOT NULL,
  `tanggal_lahir` varchar(100) NOT NULL,
  `agama` varchar(100) NOT NULL,
  `jenis_kelamin` varchar(100) NOT NULL,
  `rt` int(10) NOT NULL,
  `rw` int(10) NOT NULL,
  `kelurahan` varchar(100) NOT NULL,
  `kecamatan` varchar(100) NOT NULL,
  `alamat` text NOT NULL,
  `status_kawin` varchar(100) NOT NULL,
  `golongan_darah` varchar(3) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `identitas`
--

INSERT INTO `identitas` (`id`, `user_id`, `foto_ktp`, `nama_lengkap`, `nik`, `no_kk`, `tempat_lahir`, `tanggal_lahir`, `agama`, `jenis_kelamin`, `rt`, `rw`, `kelurahan`, `kecamatan`, `alamat`, `status_kawin`, `golongan_darah`) VALUES
(7, 7, '', 'Kupret', '3323456789098765', '3321567890987654', 'Tegal', '1985-01-01', 'Islam', 'Perempuan', 4, 9, 'Tegal', 'Tegal', 'Tegal koh ya', 'Kawin', 'A'),
(8, 8, '', 'John', '1234567890', '1234567890', 'Tegal', '2024-08-28', 'Islam', 'Laki-laki', 1, 1, 'jskajskja', 'kajskajs', 'akjskajs', 'Kawin', 'A');

-- --------------------------------------------------------

--
-- Struktur dari tabel `otp`
--

CREATE TABLE `otp` (
  `id` int(11) NOT NULL,
  `idUser` int(11) NOT NULL,
  `otp` varchar(6) NOT NULL,
  `expired` datetime NOT NULL,
  `status` int(1) NOT NULL DEFAULT 0,
  `createdAt` timestamp NOT NULL DEFAULT current_timestamp(),
  `updatedAt` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Struktur dari tabel `permohonan`
--

CREATE TABLE `permohonan` (
  `id` int(11) NOT NULL,
  `idSurat` int(11) NOT NULL,
  `nomor` varchar(50) DEFAULT NULL,
  `kawin` varchar(50) DEFAULT NULL,
  `pekerjaan` varchar(150) DEFAULT NULL,
  `keterangan` text DEFAULT NULL,
  `keperluan` text DEFAULT NULL,
  `no_kis` varchar(50) DEFAULT NULL,
  `status` int(11) NOT NULL DEFAULT 0,
  `createdBy` int(11) NOT NULL,
  `createdAt` timestamp NOT NULL DEFAULT current_timestamp(),
  `updatedAt` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `permohonan`
--

INSERT INTO `permohonan` (`id`, `idSurat`, `nomor`, `kawin`, `pekerjaan`, `keterangan`, `keperluan`, `no_kis`, `status`, `createdBy`, `createdAt`, `updatedAt`) VALUES
(5, 8, '134/2005/VII/2020', 'Cerai mati', 'Buruh harian lepas', 'Bahwa nama tersebut di atas  bertempat tinggal atau berdomisili di desa kertaharja RT 01 RW 02 Kec. Kramat Kab. Tegal', 'Untuk membuat KIS ( Kartu Indonesia Sehat )', NULL, 1, 7, '2024-07-18 13:12:39', '2024-07-18 13:58:19'),
(6, 9, '134/2005/VII/2020', 'Kawin', 'Mengurus rumah tangga', 'Benar bahwa nama tersebut warga dan berdomisili tetap di Desa Kertaharja RT 05/02 Kec. Kramat Kab. Tegal dan masih satu Orang yang sama', 'Bahwa yang bersangkutan mempunyai perbedaan data nama diKTP, KK dengan Buku Nikah. Dimana nama yang tertera diKTP dan KK adalah PRATININGSIH sedangkan di buku nikah RATININGSIH . Data yang digunakan adalah di KTP dan KK.', NULL, 1, 7, '2024-07-18 13:19:06', '2024-07-18 13:58:08'),
(8, 10, '23 / XI / 2024', 'Kawin', 'Mengurus rumah tangga', NULL, NULL, '0000628857246', 1, 7, '2024-07-18 13:24:09', '2024-07-18 14:14:23');

-- --------------------------------------------------------

--
-- Struktur dari tabel `setting`
--

CREATE TABLE `setting` (
  `id` int(11) NOT NULL,
  `namaLurah` varchar(100) NOT NULL,
  `jabatan` varchar(100) NOT NULL,
  `alamat` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `setting`
--

INSERT INTO `setting` (`id`, `namaLurah`, `jabatan`, `alamat`) VALUES
(1, 'DARISMAN ARIWIBOWO ', 'Kepala Desa Kertaharja', 'Kertaharja Rt. 004 Rw. 0003 Kecamatan Kramat Kabupaten Tegal Kode Pos 52181');

-- --------------------------------------------------------

--
-- Struktur dari tabel `surat`
--

CREATE TABLE `surat` (
  `id` int(11) NOT NULL,
  `perihal` varchar(255) NOT NULL,
  `kode` varchar(10) NOT NULL,
  `createdAt` timestamp NOT NULL DEFAULT current_timestamp(),
  `updatedAt` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `surat`
--

INSERT INTO `surat` (`id`, `perihal`, `kode`, `createdAt`, `updatedAt`) VALUES
(1, 'Surat Keterangan', 'SUKET', '2024-05-18 06:59:53', '2024-07-02 05:41:50'),
(8, 'Surat Keterangan Domisili', 'DOMISILI', '2024-05-18 06:59:53', '2024-07-02 05:41:50'),
(9, 'Surat Keterangan Tugas', 'TUGAS', '2024-05-18 06:59:53', '2024-07-02 05:41:50'),
(10, 'Surat Keterangan Aktif KIS', 'KIS', '2024-05-18 06:59:53', '2024-07-02 05:41:50');

-- --------------------------------------------------------

--
-- Struktur dari tabel `user`
--

CREATE TABLE `user` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(100) NOT NULL,
  `image` varchar(100) NOT NULL DEFAULT 'default.jpg',
  `role` int(1) NOT NULL,
  `is_active` int(1) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `user`
--

INSERT INTO `user` (`id`, `name`, `email`, `password`, `image`, `role`, `is_active`, `created_at`) VALUES
(1, 'superadmin', 'fajrixsidiq@gmail.com', '$2y$10$7pyTCt1Y3lkAo4duy7Y8YekrA2.lkYPVVfNMgsEv7HQ3DEMyyiyde', 'default.jpg', 1, 1, '2023-03-07 04:17:36'),
(7, 'Kupret', 'kupret@gmail.com', '$2y$10$7pyTCt1Y3lkAo4duy7Y8YekrA2.lkYPVVfNMgsEv7HQ3DEMyyiyde', '10fefe057477cde76cdedd497fb9f084.png', 2, 1, '2023-03-07 04:17:36'),
(8, 'john', 'john@gmail.com', '$2y$10$7pyTCt1Y3lkAo4duy7Y8YekrA2.lkYPVVfNMgsEv7HQ3DEMyyiyde', '10fefe057477cde76cdedd497fb9f084.png', 2, 1, '2023-03-07 04:17:36');

-- --------------------------------------------------------

--
-- Struktur dari tabel `user_token`
--

CREATE TABLE `user_token` (
  `id` int(11) NOT NULL,
  `email` varchar(128) NOT NULL,
  `token` varchar(128) NOT NULL,
  `date_created` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `identitas`
--
ALTER TABLE `identitas`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `otp`
--
ALTER TABLE `otp`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `permohonan`
--
ALTER TABLE `permohonan`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `setting`
--
ALTER TABLE `setting`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `surat`
--
ALTER TABLE `surat`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `user_token`
--
ALTER TABLE `user_token`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `identitas`
--
ALTER TABLE `identitas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT untuk tabel `otp`
--
ALTER TABLE `otp`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `permohonan`
--
ALTER TABLE `permohonan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT untuk tabel `setting`
--
ALTER TABLE `setting`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `surat`
--
ALTER TABLE `surat`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT untuk tabel `user`
--
ALTER TABLE `user`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT untuk tabel `user_token`
--
ALTER TABLE `user_token`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
