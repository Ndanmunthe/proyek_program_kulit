-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 06 Jul 2025 pada 06.20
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
-- Database: `kulit`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `cf_user`
--

CREATE TABLE `cf_user` (
  `id_cfuser` int(11) NOT NULL,
  `kode_gejala` varchar(20) NOT NULL,
  `jawaban_user` text NOT NULL,
  `cf_user` float NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `cf_user`
--

INSERT INTO `cf_user` (`id_cfuser`, `kode_gejala`, `jawaban_user`, `cf_user`) VALUES
(1, 'G1', 'tidak', 0),
(2, 'G1', 'mungkin tidak', 0.25),
(3, 'G1', 'tidak tahu', 0.5),
(4, 'G1', 'mungkin iya', 0.75),
(5, 'G1', 'iya', 1),
(6, 'G2', 'tidak', 0),
(7, 'G2', 'mungkin tidak', 0.25),
(8, 'G2', 'tidak tahu', 0.5),
(9, 'G2', 'mungkin iya', 0.75),
(10, 'G2', 'iya', 1),
(11, 'G3', 'tidak', 0),
(12, 'G3', 'mungkin tidak', 0.25),
(13, 'G3', 'tidak tahu', 0.5),
(14, 'G3', 'mungkin iya', 0.75),
(15, 'G3', 'iya', 1),
(16, 'G4', 'tidak', 0),
(17, 'G4', 'mungkin tidak', 0.25),
(18, 'G4', 'tidak tahu', 0.5),
(19, 'G4', 'mungkin iya', 0.75),
(20, 'G4', 'iya', 1),
(21, 'G5', 'tidak', 0),
(22, 'G5', 'mungkin tidak', 0.25),
(23, 'G5', 'tidak tahu', 0.5),
(24, 'G5', 'mungkin iya', 0.75),
(25, 'G5', 'iya', 1),
(26, 'G6', 'tidak', 0),
(27, 'G6', 'mungkin tidak', 0.25),
(28, 'G6', 'tidak tahu', 0.5),
(29, 'G6', 'mungkin iya', 0.75),
(30, 'G6', 'iya', 1),
(31, 'G7', 'tidak', 0),
(32, 'G7', 'mungkin tidak', 0.25),
(33, 'G7', 'tidak tahu', 0.5),
(34, 'G7', 'mungkin iya', 0.75),
(35, 'G7', 'iya', 1),
(36, 'G8', 'tidak', 0),
(37, 'G8', 'mungkin tidak', 0.25),
(38, 'G8', 'tidak tahu', 0.5),
(39, 'G8', 'mungkin iya', 0.75),
(40, 'G8', 'iya', 1),
(41, 'G9', 'tidak', 0),
(42, 'G9', 'mungkin tidak', 0.25),
(43, 'G9', 'tidak tahu', 0.5),
(44, 'G9', 'mungkin iya', 0.75),
(45, 'G9', 'iya', 1),
(46, 'G10', 'tidak', 0),
(47, 'G10', 'mungkin tidak', 0.25),
(48, 'G10', 'tidak tahu', 0.5),
(49, 'G10', 'mungkin iya', 0.75),
(50, 'G10', 'iya', 1);

-- --------------------------------------------------------

--
-- Struktur dari tabel `detail_rekam_medis`
--

CREATE TABLE `detail_rekam_medis` (
  `id_detail` int(11) NOT NULL,
  `id_akun` int(11) NOT NULL,
  `kode_penyakit` text NOT NULL,
  `nilai_cf` text NOT NULL,
  `kode_gejala` text NOT NULL,
  `solusi` text NOT NULL,
  `tanggal_konsultasi` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `detail_rekam_medis`
--

INSERT INTO `detail_rekam_medis` (`id_detail`, `id_akun`, `kode_penyakit`, `nilai_cf`, `kode_gejala`, `solusi`, `tanggal_konsultasi`) VALUES
(9, 5, 'P01, P02, P03, P04, P06, P07', '81.25, 97.00, 97.00, 80.06, 27.89, 29.92', 'G01, G02, G03, G04, G05, G06, G07, G08, G09, G10', 'Konsumsi antihistamin, Gunakan pelembab hipoalergenik, Gunakan krim kortikosteroid; Konsumsi antihistamin, Gunakan pelembab hipoalergenik, Hindari makanan atau bahan alergen, Gunakan sabun lembut tanpa pewangi; Gunakan krim benzoil peroksida, antibiotik topikal atau isotretinoin, Gunakan produk bebas minyak dan non-komedogenik; Antibiotik oral, Gunakan pelembap lembut dan tabir surya, Gunakan produk skincare yang tidak mengiritasi kulit; Antibiotik oral, Gunakan krim antijamur seperti ketoconazole atau clotrimazole; Antibiotik oral, Gunakan salep mupirocin.', '2025-07-06'),
(10, 5, 'P02, P03, P04, P05, P06, P07', '88.00, 61.50, 80.06, 12.50, 27.89, 74.30', 'G01, G02, G03, G04, G05, G06, G07, G08, G09, G10', 'Konsumsi antihistamin, Gunakan pelembab hipoalergenik, Hindari makanan atau bahan alergen, Gunakan sabun lembut tanpa pewangi; Gunakan krim benzoil peroksida, antibiotik topikal atau isotretinoin, Gunakan produk bebas minyak dan non-komedogenik; Antibiotik oral, Gunakan pelembap lembut dan tabir surya, Gunakan produk skincare yang tidak mengiritasi kulit; Gunakan krim kortikosteroid, Hindari makanan pemicu inflamasi seperti alkohol dan junk food; Antibiotik oral, Gunakan krim antijamur seperti ketoconazole atau clotrimazole; Antibiotik oral, Gunakan salep mupirocin.', '2025-07-06');

-- --------------------------------------------------------

--
-- Struktur dari tabel `gejala`
--

CREATE TABLE `gejala` (
  `id_gejala` int(11) NOT NULL,
  `kode_gejala` varchar(20) NOT NULL,
  `nama_gejala` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `gejala`
--

INSERT INTO `gejala` (`id_gejala`, `kode_gejala`, `nama_gejala`) VALUES
(1, 'G01', 'Kulit kemerahan'),
(2, 'G02', 'Gatal pada wajah'),
(3, 'G03', 'Muncul bintik atau ruam'),
(4, 'G04', 'Kulit terasa kering atau bersisik'),
(5, 'G05', 'Ada jerawat atau pustula'),
(6, 'G06', 'Kulit berminyak berlebihan'),
(7, 'G07', 'Kulit terasa perih atau terbakar'),
(8, 'G08', 'Pembengkakan di area wajah'),
(9, 'G09', 'Muncul komedo hitam atau putih'),
(10, 'G10', 'Luka atau bercak berkerak');

-- --------------------------------------------------------

--
-- Struktur dari tabel `penyakit`
--

CREATE TABLE `penyakit` (
  `id_penyakit` int(11) NOT NULL,
  `kode_penyakit` varchar(20) NOT NULL,
  `nama_penyakit` varchar(50) NOT NULL,
  `solusi` text NOT NULL,
  `deskripsi` text NOT NULL,
  `gambar` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `penyakit`
--

INSERT INTO `penyakit` (`id_penyakit`, `kode_penyakit`, `nama_penyakit`, `solusi`, `deskripsi`, `gambar`) VALUES
(1, 'P01', 'Dermatitis Kontak', 'Konsumsi antihistamin, Gunakan pelembab hipoalergenik, Gunakan krim kortikosteroid', 'Dermatitis kontak adalah peradangan pada kulit yang disebabkan oleh kontak langsung dengan zat tertentu, baik itu alergen (pemicu alergi atau iritan (zat yang menyebabkan iritasi). Kondisi ini ditandai dengan ruam merah, gatal, dan terkadang terasa perih atau terbakar', '../assets/gambar/1751678466_Dermatitis Kontak.jpg'),
(3, 'P02', 'Eksim (Dermatitis Atopik)', 'Konsumsi antihistamin, Gunakan pelembab hipoalergenik, Hindari makanan atau bahan alergen, Gunakan sabun lembut tanpa pewangi', 'Eksim, atau yang juga dikenal sebagai dermatitis atopik, adalah penyakit kulit kronis yang menyebabkan peradangan, kemerahan, gatal, dan kulit kering. Kondisi ini seringkali muncul pada bayi dan anak-anak, tetapi juga bisa terjadi pada orang dewasa. Dermatitis atopik tidak menular dan memiliki gejala yang bisa memburuk (flare) dan membaik (remisi', '../assets/gambar/1751678640_EKSIM.jpeg'),
(4, 'P03', 'Jerawat (Acne Vulgaris)', 'Gunakan krim benzoil peroksida, antibiotik topikal atau isotretinoin, Gunakan produk bebas minyak dan non-komedogenik', 'Jerawat (Acne Vulgaris) adalah penyakit kulit umum yang ditandai dengan peradangan pada unit folikel pilosebasea (kombinasi antara folikel rambut dan kelenjar minyak). Jerawat ditandai dengan munculnya komedo, papula, pustula, nodul, dan/atau kista. Umumnya, jerawat muncul pada masa remaja dan disebabkan oleh kombinasi beberapa faktor, termasuk produksi sebum berlebih, penyumbatan pori-pori, pertumbuhan bakteri (seperti Cutibacterium acnes), dan peradangan. ', '../assets/gambar/1751678712_jerawat.jpeg'),
(5, 'P04', 'Rosacea', 'antibiotik oral, Gunakan pelembap lembut dan tabir surya, Gunakan produk skincare yang tidak mengiritasi kulit', 'Rosacea adalah penyakit kulit kronis yang umumnya menyerang wajah, ditandai dengan kemerahan, pembuluh darah halus yang terlihat, benjolan seperti jerawat, dan terkadang sensasi terbakar atau perih. Kondisi ini seringkali memburuk seiring waktu jika tidak ditangani. ', '../assets/gambar/1751678787_rosacea.jpg'),
(6, 'P05', 'Psoriasis', 'Gunakan krim kortikosteroid, Hindari makanan pemicu inflamasi seperti alkohol dan junk food', 'Psoriasis adalah penyakit kulit kronis yang ditandai dengan bercak merah, gatal, dan bersisik. Penyakit ini disebabkan oleh gangguan sistem kekebalan tubuh yang membuat sel-sel kulit tumbuh terlalu cepat. Meskipun tidak menular, psoriasis dapat memengaruhi kualitas hidup penderitanya. ', '../assets/gambar/1751678865_psoriasis.jpg'),
(7, 'P06', 'Infeksi Jamur (Tinea Faciei)', 'antibiotik oral, Gunakan krim antijamur seperti ketoconazole atau clotrimazole', 'inea faciei, atau yang lebih dikenal dengan kurap wajah, adalah infeksi jamur pada kulit wajah yang disebabkan oleh dermatofita. Infeksi ini dapat muncul di area wajah mana pun, termasuk dahi, pipi, dagu, dan sekitar mata. Tanda-tandanya bisa berupa bercak merah, gatal, bersisik, dan terkadang terasa perih atau terbakar. Infeksi ini bisa menular melalui kontak langsung dengan penderita, hewan, atau benda yang terkontaminasi jamur. ', '../assets/gambar/1751678948_infeksi jamur.jpg'),
(8, 'P07', 'Impetigo', 'antibiotik oral, Gunakan salep mupirocin', 'Impetigo adalah infeksi kulit yang umum terjadi, terutama pada bayi dan anak-anak. Penyakit ini ditandai dengan munculnya bercak merah, lepuh, atau luka bernanah yang mudah menyebar, umumnya di sekitar mulut, hidung, tangan, dan kaki. Impetigo disebabkan oleh bakteri, seperti Staphylococcus aureus atau Streptococcus pyogenes, yang masuk melalui kulit yang rusaK', '../assets/gambar/1751679019_impetigo.jpg');

-- --------------------------------------------------------

--
-- Struktur dari tabel `rekam_medis`
--

CREATE TABLE `rekam_medis` (
  `id_medis` int(11) NOT NULL,
  `id_akun` int(11) NOT NULL,
  `kode_penyakit` text NOT NULL,
  `kode_gejala` text NOT NULL,
  `tanggal_konsultasi` date NOT NULL,
  `solusi` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `rekam_medis`
--

INSERT INTO `rekam_medis` (`id_medis`, `id_akun`, `kode_penyakit`, `kode_gejala`, `tanggal_konsultasi`, `solusi`) VALUES
(1, 5, 'P02', 'G01, G02, G04, G06, G07, G08, G03', '2025-07-05', 'Silakan konsultasikan hasil ini dengan dokter.');

-- --------------------------------------------------------

--
-- Struktur dari tabel `relasi`
--

CREATE TABLE `relasi` (
  `id_relasi` int(11) NOT NULL,
  `kode_penyakit` text NOT NULL,
  `kode_gejala` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `relasi`
--

INSERT INTO `relasi` (`id_relasi`, `kode_penyakit`, `kode_gejala`) VALUES
(1, 'P1', 'G1'),
(2, 'P1', 'G2'),
(3, 'P1', 'G3'),
(4, 'P1', 'G4'),
(5, 'P1', 'G5'),
(6, 'P1', 'G6'),
(7, 'P1', 'G7'),
(8, 'P1', 'G8'),
(9, 'P1', 'G9'),
(10, 'P2', 'G10'),
(11, 'P2', 'G11'),
(12, 'P2', 'G12'),
(13, 'P2', 'G13'),
(14, 'P2', 'G14'),
(15, 'P2', 'G15'),
(16, 'P3', 'G16'),
(17, 'P3', 'G17'),
(18, 'P3', 'G18'),
(19, 'P3', 'G19'),
(20, 'P3', 'G20'),
(21, 'P3', 'G21'),
(22, 'P01', 'G01'),
(23, 'P01', 'G02'),
(24, 'P01', 'G03'),
(25, 'P02', 'G01'),
(26, 'P02', 'G04'),
(27, 'P02', 'G07'),
(28, 'P03', 'G05'),
(29, 'P03', 'G06'),
(30, 'P03', 'G09'),
(31, 'P04', 'G01'),
(32, 'P04', 'G07'),
(33, 'P04', 'G08'),
(34, 'P05', 'G04'),
(35, 'P05', 'G10'),
(36, 'P06', 'G03'),
(37, 'P06', 'G04'),
(38, 'P06', 'G07'),
(39, 'P07', 'G03'),
(40, 'P07', 'G08'),
(41, 'P07', 'G10');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tabel_akun`
--

CREATE TABLE `tabel_akun` (
  `id_akun` int(11) NOT NULL,
  `role` enum('admin','pasien') NOT NULL,
  `nama_lengkap` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `jenis_kelamin` char(2) NOT NULL,
  `tanggal_lahir` date NOT NULL,
  `dibuat_pada` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `tabel_akun`
--

INSERT INTO `tabel_akun` (`id_akun`, `role`, `nama_lengkap`, `username`, `email`, `password`, `jenis_kelamin`, `tanggal_lahir`, `dibuat_pada`) VALUES
(1, 'admin', 'admin', 'admin', 'admi@gmail.com', 'admin', 'P', '2015-07-07', '2025-07-05 18:04:54'),
(5, 'pasien', 'pasien', 'pasien', 'pasien@gmail.com', '$2y$10$5qEAJrsFGDAAOZ4QeKEPm.vNzRK.sZrB.Owp6AWTnAsttjZx2IwBO', 'P', '2025-06-30', '2025-07-05 00:58:23');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `cf_user`
--
ALTER TABLE `cf_user`
  ADD PRIMARY KEY (`id_cfuser`);

--
-- Indeks untuk tabel `detail_rekam_medis`
--
ALTER TABLE `detail_rekam_medis`
  ADD PRIMARY KEY (`id_detail`);

--
-- Indeks untuk tabel `gejala`
--
ALTER TABLE `gejala`
  ADD PRIMARY KEY (`id_gejala`);

--
-- Indeks untuk tabel `penyakit`
--
ALTER TABLE `penyakit`
  ADD PRIMARY KEY (`id_penyakit`);

--
-- Indeks untuk tabel `rekam_medis`
--
ALTER TABLE `rekam_medis`
  ADD PRIMARY KEY (`id_medis`);

--
-- Indeks untuk tabel `relasi`
--
ALTER TABLE `relasi`
  ADD PRIMARY KEY (`id_relasi`);

--
-- Indeks untuk tabel `tabel_akun`
--
ALTER TABLE `tabel_akun`
  ADD PRIMARY KEY (`id_akun`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `cf_user`
--
ALTER TABLE `cf_user`
  MODIFY `id_cfuser` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=51;

--
-- AUTO_INCREMENT untuk tabel `detail_rekam_medis`
--
ALTER TABLE `detail_rekam_medis`
  MODIFY `id_detail` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT untuk tabel `gejala`
--
ALTER TABLE `gejala`
  MODIFY `id_gejala` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT untuk tabel `penyakit`
--
ALTER TABLE `penyakit`
  MODIFY `id_penyakit` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT untuk tabel `rekam_medis`
--
ALTER TABLE `rekam_medis`
  MODIFY `id_medis` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `relasi`
--
ALTER TABLE `relasi`
  MODIFY `id_relasi` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=42;

--
-- AUTO_INCREMENT untuk tabel `tabel_akun`
--
ALTER TABLE `tabel_akun`
  MODIFY `id_akun` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
