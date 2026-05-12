-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 07 Bulan Mei 2026 pada 14.30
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
-- Database: `clear_o`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `cctv`
--

CREATE TABLE `cctv` (
  `id` int(11) NOT NULL,
  `kode` varchar(20) DEFAULT NULL,
  `nama` varchar(100) DEFAULT NULL,
  `lokasi` varchar(100) DEFAULT NULL,
  `alamat` varchar(150) DEFAULT NULL,
  `status` enum('aktif','offline') DEFAULT 'aktif',
  `thumbnail` varchar(255) DEFAULT NULL,
  `stream_url` varchar(255) DEFAULT NULL,
  `lat` decimal(10,7) DEFAULT -6.2088000,
  `lng` decimal(10,7) DEFAULT 106.8456000
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `cctv`
--

INSERT INTO `cctv` (`id`, `kode`, `nama`, `lokasi`, `alamat`, `status`, `thumbnail`, `stream_url`, `lat`, `lng`) VALUES
(1, 'CCTV-01', 'Sudirman Utara', 'Jl. Sudirman', 'Jl. Sudirman No.1', 'aktif', NULL, NULL, -6.2088000, 106.8200000),
(2, 'CCTV-02', 'Thamrin Pusat', 'Jl. Thamrin', 'Jl. Thamrin No.5', 'aktif', NULL, NULL, -6.1944000, 106.8229000),
(3, 'CCTV-03', 'Gatsu Barat', 'Jl. Gatot Subroto', 'Jl. Gatot Subroto No.3', 'aktif', NULL, NULL, -6.2297000, 106.8271000),
(4, 'CCTV-04', 'Rasuna Said', 'Jl. Rasuna Said', 'Jl. Rasuna Said No.2', 'offline', NULL, NULL, -6.2181000, 106.8317000),
(5, 'CCTV-05', 'Kuningan', 'Jl. Kuningan', 'Jl. Kuningan No.7', 'offline', NULL, NULL, -6.2246000, 106.8302000),
(6, 'cctv-0', 'jekartah', 'Jl. tamrinku', 'lalala', 'aktif', NULL, NULL, -6.2088000, 106.8456000);

-- --------------------------------------------------------

--
-- Struktur dari tabel `pelanggaran`
--

CREATE TABLE `pelanggaran` (
  `id` int(11) NOT NULL,
  `kode` varchar(20) DEFAULT NULL,
  `nomor_plat` varchar(20) DEFAULT NULL,
  `lokasi` varchar(100) DEFAULT NULL,
  `jenis` varchar(50) DEFAULT NULL,
  `status` enum('belum_diproses','dikonfirmasi','disanksi','selesai') DEFAULT 'belum_diproses',
  `foto` varchar(255) DEFAULT NULL,
  `waktu` datetime DEFAULT current_timestamp(),
  `cctv_id` int(11) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `denda` decimal(12,0) DEFAULT 0,
  `deskripsi` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `pelanggaran`
--

INSERT INTO `pelanggaran` (`id`, `kode`, `nomor_plat`, `lokasi`, `jenis`, `status`, `foto`, `waktu`, `cctv_id`, `user_id`, `denda`, `deskripsi`) VALUES
(1, 'TRF-2026-0012', 'B 1234 ABC', 'Jl. Sudirman No. 45', 'Melanggar Lampu Merah', 'belum_diproses', NULL, '2026-01-15 14:30:00', 1, 2, 500000, 'Kendaraan berhenti melewati lampu merah'),
(2, 'TRF-2025-1287', 'B 1234 ABC', 'Jl. Gatot Subroto', 'Parkir Sembarangan', 'selesai', NULL, '2025-12-28 09:15:00', 3, 2, 250000, 'Kendaraan parkir di zona larangan'),
(3, 'TRF-2025-0945', 'B 1234 ABC', 'Jl. Thamrin', 'Tidak Pakai Helm', 'selesai', NULL, '2025-11-10 16:45:00', 2, 2, 250000, 'Pengendara tidak pakai helm'),
(4, 'TRF-2026-0013', 'D 5678 XYZ', 'Jl. Rasuna Said', 'Parkir Sembarangan', 'belum_diproses', NULL, '2026-05-06 08:00:00', 4, NULL, 250000, 'Terdeteksi CCTV-04'),
(5, 'TRF-2026-0014', 'F 9999 DEF', 'Jl. Thamrin', 'Parkir Sembarangan', 'dikonfirmasi', NULL, '2026-05-06 09:30:00', 2, NULL, 250000, 'Terdeteksi CCTV-02'),
(6, 'TRF-2026-0015', 'B 7777 GHI', 'Jl. Gatot Subroto', 'Parkir Sembarangan', 'disanksi', NULL, '2026-05-05 14:00:00', 3, NULL, 250000, 'Terdeteksi CCTV-03'),
(7, 'TRF-2026-7506', 'B 1234 ABC', 'lalala', 'Melanggar Rambu', 'belum_diproses', NULL, '2026-05-07 14:17:00', 6, 2, 300000, 'hayooo');

-- --------------------------------------------------------

--
-- Struktur dari tabel `settings`
--

CREATE TABLE `settings` (
  `k` varchar(100) NOT NULL,
  `v` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `settings`
--

INSERT INTO `settings` (`k`, `v`) VALUES
('denda_berulang', '500000'),
('denda_dasar', '250000'),
('durasi_min', '30'),
('grace_period', '10');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('petugas','warga','admin') NOT NULL DEFAULT 'warga',
  `nama` varchar(100) DEFAULT NULL,
  `email` varchar(150) DEFAULT NULL,
  `nomor_hp` varchar(20) DEFAULT NULL,
  `nomor_ktp` varchar(20) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `nomor_plat` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `role`, `nama`, `email`, `nomor_hp`, `nomor_ktp`, `created_at`, `nomor_plat`) VALUES
(1, 'petugas', '$2y$10$3gTJeoj/FtwxfRJE8IahMONq613N2oQ9QE4x4jCzM.dGg3tk6q0Hu', 'petugas', 'Petugas Lalu Lintas', NULL, NULL, NULL, '2026-04-26 10:33:50', NULL),
(2, 'warga', '$2y$10$16jTCPdQEhwVrhgeKfP1E.GK7JTSkjUNH.j6SVCy2ouHMCD/lCHTm', 'warga', 'Warga Umum', NULL, '', '', '2026-04-26 10:33:50', 'B 1234 ABC');

-- --------------------------------------------------------

--
-- Struktur dari tabel `zona_larangan`
--

CREATE TABLE `zona_larangan` (
  `id` int(11) NOT NULL,
  `nama` varchar(150) NOT NULL,
  `waktu` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `zona_larangan`
--

INSERT INTO `zona_larangan` (`id`, `nama`, `waktu`, `created_at`) VALUES
(1, 'Jl. Sudirman (0 - 500m)', '24 jam', '2026-04-26 10:33:50'),
(2, 'Jl. Thamrin (100 - 800m)', '06:00 - 22:00', '2026-04-26 10:33:50'),
(3, 'Jl. Gatot Subroto (200 - 700m)', '24 jam', '2026-04-26 10:33:50'),
(4, 'Jl. Rasuna Said (0 - 400m)', '07:00 - 20:00', '2026-04-26 10:33:50'),
(6, 'Jl. kendedess', '24 jam', '2026-05-07 11:26:03');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `cctv`
--
ALTER TABLE `cctv`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `kode` (`kode`);

--
-- Indeks untuk tabel `pelanggaran`
--
ALTER TABLE `pelanggaran`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `kode` (`kode`);

--
-- Indeks untuk tabel `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`k`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indeks untuk tabel `zona_larangan`
--
ALTER TABLE `zona_larangan`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `cctv`
--
ALTER TABLE `cctv`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT untuk tabel `pelanggaran`
--
ALTER TABLE `pelanggaran`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `zona_larangan`
--
ALTER TABLE `zona_larangan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
