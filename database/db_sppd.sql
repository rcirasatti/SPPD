-- phpMyAdmin SQL Dump
-- version 5.0.2
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 14 Mar 2022 pada 01.25
-- Versi server: 10.4.11-MariaDB
-- Versi PHP: 7.4.6

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_sppd`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `jabatan`
--

CREATE TABLE `jabatan` (
  `IDJABATAN` int(11) NOT NULL,
  `JABATAN` varchar(20) NOT NULL,
  `IDLEVEL` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `jabatan`
--

INSERT INTO `jabatan` (`IDJABATAN`, `JABATAN`, `IDLEVEL`) VALUES
(1, 'ADMINISTRATOR', 1),
(2, 'APPROVER', 2),
(3, 'ANGGOTA', 3);

-- --------------------------------------------------------

--
-- Struktur dari tabel `level`
--

CREATE TABLE `level` (
  `IDLEVEL` int(11) NOT NULL,
  `LEVEL` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `level`
--

INSERT INTO `level` (`IDLEVEL`, `LEVEL`) VALUES
(1, 'ADMIN'),
(2, 'PETUGAS'),
(3, 'PEMOHON');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tb_lapdinas`
--

CREATE TABLE `tb_lapdinas` (
  `IDLAPDINAS` varchar(15) NOT NULL,
  `LAPORAN` varchar(50) NOT NULL,
  `DESKRIPSI` varchar(225) NOT NULL,
  `IDPELAPOR` int(11) NOT NULL,
  `INSERT_AT` date NOT NULL,
  `IDPERINTAH` varchar(15) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `tb_lapdinas`
--

INSERT INTO `tb_lapdinas` (`IDLAPDINAS`, `LAPORAN`, `DESKRIPSI`, `IDPELAPOR`, `INSERT_AT`, `IDPERINTAH`) VALUES
('LD-2203000032', 'Inventaris_-_Rucirasatti5.pdf', 'HAJD XY QEW QUEPQEWYR XQWERDXQ', 3, '2022-03-03', 'PM-2202000004'),
('LD-2203000033', 'BUKU_PAKET_SASTRI_BASA.pdf', 'setelah pulang rosan menjadi tampan dan handsome', 4, '2022-03-07', 'PM-2203000022'),
('LD-2203000034', 'Inventaris_-_Rucirasatti6.pdf', 'Lorem ipsum dolor sit amet, consectetur adipisicin', 5, '2022-03-07', 'PM-2203000023'),
('LD-2203000035', 'kontrakdocx10.pdf', 'pernah ada raa cinta antara kita kini tinggal kena', 3, '2022-03-07', 'PM-2202000008'),
('LD-2203000036', 'Inventaris_-_Rucirasatti8.pdf', 'Evaluasi dan percepatan pelaksanaan APBD tahun ang', 6, '2022-03-07', 'PM-2203000025');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tb_pengguna`
--

CREATE TABLE `tb_pengguna` (
  `IDPENGGUNA` int(11) NOT NULL,
  `NIP` int(30) NOT NULL,
  `NAMALENGKAP` varchar(20) NOT NULL,
  `ALAMAT` varchar(30) NOT NULL,
  `NOHP` int(50) NOT NULL,
  `GMAIL` varchar(50) NOT NULL,
  `KETERANGAN` text NOT NULL,
  `IDJABATAN` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `tb_pengguna`
--

INSERT INTO `tb_pengguna` (`IDPENGGUNA`, `NIP`, `NAMALENGKAP`, `ALAMAT`, `NOHP`, `GMAIL`, `KETERANGAN`, `IDJABATAN`) VALUES
(1, 100001, 'RUCIRASATTI', 'ALAMAT', 812000001, 'user1@example.com', 'admin1', 1),
(2, 100002, 'REINALDY', 'ALAMAT', 812000002, 'user2@example.com', 'petugas1', 2),
(3, 100003, 'SEZHA YULIFA', 'ALAMAT', 812000003, 'user3@example.com', '-', 3),
(4, 100004, 'ROSAN ADITIA', 'ALAMAT', 812000004, 'user4@example.com', '-', 3),
(5, 100005, 'ILHAM MAULANA', 'ALAMAT', 812000005, 'user5@example.com', '-', 3),
(6, 100006, 'LAILY', 'ALAMAT', 812000006, 'user6@example.com', '-', 3);

-- --------------------------------------------------------

--
-- Struktur dari tabel `tb_perintahjalan`
--

CREATE TABLE `tb_perintahjalan` (
  `IDPERINTAH` varchar(15) NOT NULL,
  `NOMORSURAT` varchar(30) NOT NULL,
  `IDDANA` int(11) NOT NULL,
  `JUMLAH` varchar(30) NOT NULL,
  `INSERT_PADA` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `tb_perintahjalan`
--

INSERT INTO `tb_perintahjalan` (`IDPERINTAH`, `NOMORSURAT`, `IDDANA`, `JUMLAH`, `INSERT_PADA`) VALUES
('PM-2202000004', '101/SMKN1JENANGAN/2022', 3, 'Rp. 500.000', '2022-03-05'),
('PM-2202000008', '105/SMKN1JENANGAN/2022', 2, 'Rp. 350.000', '2022-03-05'),
('PM-2203000012', '104/SMKN1JENANGAN/2022', 2, 'Rp. 200.000', '2022-03-05'),
('PM-2203000021', '203/SMKN1JENANGAN/2022', 4, 'Rp. 100.000', '2022-03-07'),
('PM-2203000022', '202/SMKN1JENANGAN/2022', 3, 'Rp. 50.000', '2022-03-07'),
('PM-2203000023', '202/SMKN1JENANGAN/2022', 2, 'Rp. 150.000', '2022-03-07'),
('PM-2203000025', '094/015/101.6.19.20/2022', 3, 'Rp. 600.000', '2022-03-07'),
('PM-2203000026', '105/smkn1jenangan/2022', 2, 'Rp. 100.000', '2022-03-09');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tb_permohonan`
--

CREATE TABLE `tb_permohonan` (
  `IDPERMOHONAN` varchar(15) NOT NULL,
  `JUDUL` varchar(225) NOT NULL,
  `IDPEMOHON` int(11) NOT NULL,
  `TUJUAN` varchar(50) NOT NULL,
  `TGL_BERANGKAT` date NOT NULL,
  `TGL_KEMBALI` date NOT NULL,
  `PESERTA_1` varchar(11) NOT NULL,
  `PESERTA_2` varchar(11) NOT NULL,
  `FILE` varchar(200) NOT NULL,
  `STATUS` varchar(20) NOT NULL COMMENT 'Diajukan, disetujui, ditolak',
  `DITINDAKLANJUT_OLEH` int(11) NOT NULL,
  `DITINDAKLANJUT_PADA` date NOT NULL,
  `INSERTED_AT` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `tb_permohonan`
--

INSERT INTO `tb_permohonan` (`IDPERMOHONAN`, `JUDUL`, `IDPEMOHON`, `TUJUAN`, `TGL_BERANGKAT`, `TGL_KEMBALI`, `PESERTA_1`, `PESERTA_2`, `FILE`, `STATUS`, `DITINDAKLANJUT_OLEH`, `DITINDAKLANJUT_PADA`, `INSERTED_AT`) VALUES
('PM-2202000004', 'WORKSHOP tari 23', 3, 'ISI SURAKARTA', '2022-03-02', '2022-03-04', '3', '4', 'Inventaris_-_Rucirasatti1.pdf', 'Selesai', 1, '2022-03-04', '2022-02-22'),
('PM-2202000007', 'DIKLAT PENDIDIKAN', 3, 'UI', '2022-03-15', '2022-03-18', '0', '0', 'kontrakdocx2.pdf', 'Ditolak', 2, '2022-03-05', '2022-02-23'),
('PM-2202000008', 'WORKSHOP MALANG', 3, 'KAMPUS UM', '2022-03-04', '2022-03-07', '5', '-', 'TUGAS_SETTER_GETTER.pdf', 'Selesai', 2, '2022-03-04', '2022-02-23'),
('PM-2203000012', 'study banding', 4, 'YOGYAKARTA', '2022-03-07', '2022-03-10', '-', '-', 'PROJEK_PKK_C7.pdf', 'Dilaksanakan', 1, '2022-03-04', '2022-03-01'),
('PM-2203000017', 'STUDI BANDING', 4, 'KAMPUS UI JAKARTA', '2022-03-03', '2022-03-06', '', '', 'PROJEK_PKK_C5.pdf', 'Ditolak', 2, '2022-03-07', '2022-03-03'),
('PM-2203000018', 'workshop pendidikan', 4, 'JAKARTA', '2022-03-05', '2022-03-06', '', '', 'INSTRUMEN_SOAL_UKK_202214.pdf', 'Disetujui', 2, '2022-03-05', '2022-03-03'),
('PM-2203000020', 'DIKLAT MATEMATIKA', 5, 'KAMPUS UNESA', '2022-03-05', '2022-03-05', '', '', 'kontrakdocx9.pdf', 'Diajukan', 0, '0000-00-00', '2022-03-05'),
('PM-2203000021', 'DIKLAT BAHASA', 5, 'KAMPUS UI JAKARTA', '2022-03-05', '2022-03-10', '-', '-', 'PROJEK_PKK_C9.pdf', 'Dilaksanakan', 2, '2022-03-07', '2022-03-04'),
('PM-2203000022', 'rosan ganteng', 4, 'mars', '2022-03-07', '2022-03-18', '3', '-', 'aplikasi_tambah.pdf', 'Selesai', 2, '2022-03-07', '2022-03-07'),
('PM-2203000023', 'pelatihan desain', 5, 'malang', '2022-03-07', '2022-03-10', '3', '4', 'INSTRUMEN_SOAL_UKK_202215.pdf', 'Selesai', 2, '2022-03-07', '2022-03-07'),
('PM-2203000024', 'pelatihan web', 3, 'UNMUH PONOROGO', '2022-03-07', '2022-03-11', '', '', 'INSTRUMEN_SOAL_UKK_202216.pdf', 'Diajukan', 0, '0000-00-00', '2022-03-07'),
('PM-2203000025', 'EVALUASI DAN PERCEPA', 6, 'SURABAYA', '2022-03-09', '2022-03-09', '4', '-', 'Inventaris_-_Rucirasatti7.pdf', 'Selesai', 2, '2022-03-07', '2022-03-07'),
('PM-2203000026', 'PELATIHAN BIG', 3, 'SURABAYA', '2022-03-11', '2022-03-17', '4', '-', 'TUGAS_SETTER_GETTER1.pdf', 'Dilaksanakan', 2, '2022-03-09', '2022-03-09');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tb_sumberdana`
--

CREATE TABLE `tb_sumberdana` (
  `IDDANA` int(11) NOT NULL,
  `SUMBERDANA` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `tb_sumberdana`
--

INSERT INTO `tb_sumberdana` (`IDDANA`, `SUMBERDANA`) VALUES
(1, 'BOS'),
(2, 'BPOPP'),
(3, 'BLUD'),
(4, 'KOMITE');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tb_urut`
--

CREATE TABLE `tb_urut` (
  `idurut` int(11) NOT NULL,
  `namaForm` text NOT NULL,
  `noUrut` varchar(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `tb_urut`
--

INSERT INTO `tb_urut` (`idurut`, `namaForm`, `noUrut`) VALUES
(1, 'PM', '26'),
(2, 'US', '4'),
(3, 'LD', '36');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `IDUSER` int(11) NOT NULL,
  `USERNAME` varchar(20) NOT NULL,
  `PASSWORD` varchar(255) NOT NULL,
  `IDPENGGUNA` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`IDUSER`, `USERNAME`, `PASSWORD`, `IDPENGGUNA`) VALUES
(1, 'admin', '$2y$10$0yzYCqENPhMbkiKRt.4Dk.tNvTSeMtEvEYdxmC0VzAjiymmoMvZ/K', 1),
(2, 'petugas', '$2y$10$VHdUANZmG8WrBqc5q0FCjOhIRhgYSc0sIRqxxDdHF5.2fGc7vUOiy', 2),
(3, 'pemohon', '$2y$10$uusrHVLHCxWoztoONSFm4ei6upH8SsEaxEMPWeK9b3i/z9U6E3Yam', 3),
(4, 'rosan', '$2y$10$6SbBaAjOccNF3DQ3d26.Fe0VfzpzjkiOZ42korrBK3P4PymO1ynAu', 4),
(5, 'maul', '$2y$10$zpUghbt1IQvjNXAb57WOoOkwxzO.tT7Q6TyG5Ir8kNsRfnrA6RtGG', 5),
(6, 'laily', '$2y$10$Zxo7dPy3udcalSwtaHT3iekreyUF3RvMnGMNnw5ryFsYMAt.vRdP6', 6);

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `jabatan`
--
ALTER TABLE `jabatan`
  ADD PRIMARY KEY (`IDJABATAN`),
  ADD KEY `IDLEVEL` (`IDLEVEL`);

--
-- Indeks untuk tabel `level`
--
ALTER TABLE `level`
  ADD PRIMARY KEY (`IDLEVEL`);

--
-- Indeks untuk tabel `tb_lapdinas`
--
ALTER TABLE `tb_lapdinas`
  ADD PRIMARY KEY (`IDLAPDINAS`),
  ADD KEY `IDPERINTAH` (`IDPERINTAH`),
  ADD KEY `IDPELAPOR` (`IDPELAPOR`);

--
-- Indeks untuk tabel `tb_pengguna`
--
ALTER TABLE `tb_pengguna`
  ADD PRIMARY KEY (`IDPENGGUNA`),
  ADD KEY `IDJABATAN` (`IDJABATAN`);

--
-- Indeks untuk tabel `tb_perintahjalan`
--
ALTER TABLE `tb_perintahjalan`
  ADD PRIMARY KEY (`IDPERINTAH`);

--
-- Indeks untuk tabel `tb_permohonan`
--
ALTER TABLE `tb_permohonan`
  ADD PRIMARY KEY (`IDPERMOHONAN`),
  ADD KEY `IDPEMOHON` (`IDPEMOHON`),
  ADD KEY `DITINDAKLANJUT_OLEH` (`DITINDAKLANJUT_OLEH`);

--
-- Indeks untuk tabel `tb_sumberdana`
--
ALTER TABLE `tb_sumberdana`
  ADD PRIMARY KEY (`IDDANA`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`IDUSER`),
  ADD KEY `IDPENGGUNA` (`IDPENGGUNA`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `jabatan`
--
ALTER TABLE `jabatan`
  MODIFY `IDJABATAN` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `level`
--
ALTER TABLE `level`
  MODIFY `IDLEVEL` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `tb_pengguna`
--
ALTER TABLE `tb_pengguna`
  MODIFY `IDPENGGUNA` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT untuk tabel `tb_sumberdana`
--
ALTER TABLE `tb_sumberdana`
  MODIFY `IDDANA` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `IDUSER` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
