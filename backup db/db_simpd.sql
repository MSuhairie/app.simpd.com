-- phpMyAdmin SQL Dump
-- version 5.1.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 30 Bulan Mei 2025 pada 22.59
-- Versi server: 10.4.19-MariaDB
-- Versi PHP: 7.4.20

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_simpd`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `tb_biayapelayananpasien`
--

CREATE TABLE `tb_biayapelayananpasien` (
  `id_biayapelayananpasien` int(11) NOT NULL,
  `id_pelayananpasien` int(11) NOT NULL,
  `id_user` int(11) NOT NULL,
  `biaya_jasa_dokter` int(11) NOT NULL,
  `harga_obat` int(11) NOT NULL,
  `biaya_tindakan` int(11) NOT NULL,
  `biaya_lain` int(11) NOT NULL,
  `total_biaya` int(11) NOT NULL,
  `statusenabled` enum('t','f') NOT NULL DEFAULT 't',
  `createdAt` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Struktur dari tabel `tb_logaktivitasuser`
--

CREATE TABLE `tb_logaktivitasuser` (
  `id_logaktivitasuser` int(11) NOT NULL,
  `id_user` int(11) NOT NULL,
  `log` text NOT NULL,
  `statusenabled` enum('t','f') NOT NULL DEFAULT 't',
  `createdAt` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Struktur dari tabel `tb_pasien`
--

CREATE TABLE `tb_pasien` (
  `id_pasien` int(11) NOT NULL,
  `norm` varchar(255) NOT NULL,
  `nama_pasien` varchar(255) NOT NULL,
  `nik` varchar(255) NOT NULL,
  `nobpjs` varchar(255) NOT NULL,
  `jenis_kelamin` varchar(255) NOT NULL,
  `agama` varchar(255) NOT NULL,
  `tempat_lahir` varchar(255) NOT NULL,
  `tgl_lahir` date NOT NULL,
  `telp` varchar(255) NOT NULL,
  `alamat` text NOT NULL,
  `statusenabled` enum('t','f') NOT NULL DEFAULT 't',
  `createdAt` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `tb_pasien`
--

INSERT INTO `tb_pasien` (`id_pasien`, `norm`, `nama_pasien`, `nik`, `nobpjs`, `jenis_kelamin`, `agama`, `tempat_lahir`, `tgl_lahir`, `telp`, `alamat`, `statusenabled`, `createdAt`) VALUES
(1, '9872', 'Budi Santoso', '1301042402010004', '1239092102', 'Laki-Laki', 'Islam', 'Dharmasraya', '2001-02-24', '082285439078', 'Sungai Kambut, Pulau Punjung, Dharmasraya, Sumatera Barat', 't', '2025-05-25 16:02:28'),
(2, '9873', 'Mira Setiawan', '3171234567890123', '6374940567', 'Perempuan', 'Islam', 'Jakarta', '1986-02-18', '082345670899', 'Pegadungan, Kalideres', 't', '2025-05-25 16:19:29'),
(3, '9874', 'Hendra Fajar', '1171031504880001', '8392324546', 'Perempuan', 'Kristen', 'Tapaktuan', '1988-04-15', '082278654432', 'Komp Ulee lhele, ', 't', '2025-05-25 16:59:38');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tb_pasiendaftar`
--

CREATE TABLE `tb_pasiendaftar` (
  `id_pasiendaftar` int(11) NOT NULL,
  `id_pasien` int(11) NOT NULL,
  `id_user` int(11) NOT NULL,
  `noregistrasi` varchar(255) NOT NULL,
  `tgl_registrasi` datetime NOT NULL,
  `status_diperiksa` enum('t','f') NOT NULL DEFAULT 'f',
  `status_bayar` enum('t','f') NOT NULL DEFAULT 'f',
  `statusenabled` enum('t','f') NOT NULL DEFAULT 't'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Struktur dari tabel `tb_pelayananpasien`
--

CREATE TABLE `tb_pelayananpasien` (
  `id_pelayananpasien` int(11) NOT NULL,
  `id_pasiendaftar` int(11) NOT NULL,
  `keluhan` text NOT NULL,
  `tindakan` text NOT NULL,
  `diagnosa` varchar(255) NOT NULL,
  `resep_obat` text NOT NULL,
  `statusenabled` enum('t','f') NOT NULL DEFAULT 't',
  `createdAt` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Struktur dari tabel `tb_role`
--

CREATE TABLE `tb_role` (
  `id_role` int(11) NOT NULL,
  `nama_role` varchar(255) NOT NULL,
  `statusenabled` enum('t','f') NOT NULL DEFAULT 't'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `tb_role`
--

INSERT INTO `tb_role` (`id_role`, `nama_role`, `statusenabled`) VALUES
(1, 'Dokter', 't'),
(2, 'Perawat', 't'),
(3, 'Kasir', 't');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tb_user`
--

CREATE TABLE `tb_user` (
  `id_user` int(11) NOT NULL,
  `username` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `nama_lengkap` varchar(255) NOT NULL,
  `id_role` int(11) NOT NULL,
  `statusenabled` enum('t','f') NOT NULL DEFAULT 't'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `tb_user`
--

INSERT INTO `tb_user` (`id_user`, `username`, `password`, `nama_lengkap`, `id_role`, `statusenabled`) VALUES
(1, 'dr.emal', '12345', 'Dr. Emal Suhedi, Sp.PD', 1, 't');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `tb_biayapelayananpasien`
--
ALTER TABLE `tb_biayapelayananpasien`
  ADD PRIMARY KEY (`id_biayapelayananpasien`);

--
-- Indeks untuk tabel `tb_logaktivitasuser`
--
ALTER TABLE `tb_logaktivitasuser`
  ADD PRIMARY KEY (`id_logaktivitasuser`);

--
-- Indeks untuk tabel `tb_pasien`
--
ALTER TABLE `tb_pasien`
  ADD PRIMARY KEY (`id_pasien`);

--
-- Indeks untuk tabel `tb_pasiendaftar`
--
ALTER TABLE `tb_pasiendaftar`
  ADD PRIMARY KEY (`id_pasiendaftar`);

--
-- Indeks untuk tabel `tb_pelayananpasien`
--
ALTER TABLE `tb_pelayananpasien`
  ADD PRIMARY KEY (`id_pelayananpasien`);

--
-- Indeks untuk tabel `tb_role`
--
ALTER TABLE `tb_role`
  ADD PRIMARY KEY (`id_role`);

--
-- Indeks untuk tabel `tb_user`
--
ALTER TABLE `tb_user`
  ADD PRIMARY KEY (`id_user`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `tb_biayapelayananpasien`
--
ALTER TABLE `tb_biayapelayananpasien`
  MODIFY `id_biayapelayananpasien` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `tb_logaktivitasuser`
--
ALTER TABLE `tb_logaktivitasuser`
  MODIFY `id_logaktivitasuser` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `tb_pasien`
--
ALTER TABLE `tb_pasien`
  MODIFY `id_pasien` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `tb_pasiendaftar`
--
ALTER TABLE `tb_pasiendaftar`
  MODIFY `id_pasiendaftar` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `tb_pelayananpasien`
--
ALTER TABLE `tb_pelayananpasien`
  MODIFY `id_pelayananpasien` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `tb_role`
--
ALTER TABLE `tb_role`
  MODIFY `id_role` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `tb_user`
--
ALTER TABLE `tb_user`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
