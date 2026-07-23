-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 22, 2026 at 03:08 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `papua_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id_admin` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id_admin`, `nama`, `username`, `password`) VALUES
(1, 'Administrator', 'admin', '0192023a7bbd73250516f069df18b500');

-- --------------------------------------------------------

--
-- Table structure for table `budaya`
--

CREATE TABLE `budaya` (
  `id_budaya` int(11) NOT NULL,
  `nama_budaya` varchar(100) NOT NULL,
  `kategori` varchar(50) NOT NULL,
  `daerah_asal` varchar(100) NOT NULL,
  `deskripsi` text NOT NULL,
  `gambar` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `budaya`
--

INSERT INTO `budaya` (`id_budaya`, `nama_budaya`, `kategori`, `daerah_asal`, `deskripsi`, `gambar`, `created_at`) VALUES
(3, 'Honai', 'Rumah Adat', 'Papua', 'Rumah adat tradisional masyarakat Papua Pegunungan.', 'unduhan (1).webp', '2026-06-26 06:45:08'),
(4, 'Koteka', 'Pakaian Adat', 'Papua', 'Pakaian adat khas pria Papua yang terbuat dari labu air.', 'OIP.webp', '2026-06-26 06:48:08'),
(5, 'tifa', 'Alat Musik', 'papua', 'Alat musik tradisional Papua yang dimainkan dengan dipukul.', 'unduhan (2).webp', '2026-06-26 06:48:37'),
(6, 'Tari Musyoh', 'Tarian', 'Papua Selatan', 'Tari Musyoh adalah tarian tradisional masyarakat Papua yang digunakan dalam upacara adat tertentu.', 'Tari.musyoh.jpg', '2026-06-26 15:38:39'),
(7, 'Ebei', 'Rumah Adat', 'Pegunungan tengah papua', 'Ebei adalah rumah khusus perempuan dalam masyarakat suku Dani. Bangunannya mirip Honai namun digunakan oleh ibu dan anak perempuan.', '1782555299_rumah ebai.jpg', '2026-06-27 10:14:59'),
(8, 'Tari Yospan', 'Tarian', 'biak', 'Tari Yospan merupakan gabungan Tari Yosim dan Tari Pancar yang menggambarkan persahabatan, semangat, dan kegembiraan masyarakat Papua.', '1782555432_yospan.jpg', '2026-06-27 10:17:12'),
(9, 'Kapak Batu', 'Senjata Tradisional', 'Pegunungan Papua', 'Kapak batu merupakan senjata tradisional sekaligus simbol status sosial pada beberapa suku di Papua.', '1782555528_kapak batu.jpg', '2026-06-27 10:18:48'),
(10, 'Bakar Batu', 'Upacara Adat', 'Pegunungan Papua', 'Bakar Batu adalah tradisi memasak bersama menggunakan batu panas sebagai simbol kebersamaan, syukur, dan persaudaraan masyarakat Papua.', '1782555600_bakar batu.jpg', '2026-06-27 10:20:00'),
(11, 'Ulat Sagu', 'Makanan Tradisional', 'Papua Barat', 'Ulat sagu merupakan makanan tradisional yang kaya protein dan menjadi salah satu pangan khas masyarakat Papua.', '1782555674_ulat sagu.jpg', '2026-06-27 10:21:14'),
(12, 'Papeda', 'Makanan Tradisional', 'papua', 'Papeda adalah makanan khas Papua yang terbuat dari sagu dan biasanya disajikan bersama ikan kuah kuning.', '1782555799_papeda.jpg', '2026-06-27 10:23:19'),
(13, 'Pikon', 'Alat Musik', 'Pegunungan Papua', 'Pikon adalah alat musik tiup tradisional berukuran kecil yang dimainkan oleh masyarakat pegunungan Papua.', '1782555978_pikon.jpg', '2026-06-27 10:26:18'),
(15, 'kue lontar', 'Makanan Tradisional', 'Papua', 'Kue Lontar merupakan salah satu makanan tradisional khas Papua yang sangat populer, terutama di wilayah Papua Barat seperti Manokwari, Sorong, dan sekitarnya. Kue ini memiliki bentuk bulat pipih dengan kulit pastry yang renyah serta isian berupa adonan susu, telur, gula, dan vanili yang menghasilkan cita rasa manis dan tekstur lembut. Kue Lontar sering disajikan pada berbagai acara penting, seperti perayaan Natal, Tahun Baru, pesta keluarga, maupun acara adat. Meskipun mendapat pengaruh dari kuliner Belanda, Kue Lontar telah menjadi bagian dari identitas kuliner masyarakat Papua dan diwariskan secara turun-temurun', '1783737379_kue lontar.jpg', '2026-07-11 02:36:19'),
(16, 'Mahkota Bulu Kasuari', 'Pakaian Adat', 'Papua', 'Mahkota bulu kasuari merupakan salah satu pelengkap pakaian adat Papua yang dibuat dari bulu burung kasuari atau burung khas Papua lainnya. Mahkota ini biasanya dikenakan saat upacara adat, tarian tradisional, maupun penyambutan tamu kehormatan. Selain berfungsi sebagai hiasan kepala, mahkota bulu kasuari melambangkan keberanian, kehormatan, dan kebanggaan masyarakat Papua terhadap warisan budayanya.', '1783999873_mahkota bulu kasuari.jpg', '2026-07-14 03:31:13'),
(17, 'Suling Tambur', 'Alat Musik', 'Papua Barat ', 'Suling Tambur merupakan alat musik tradisional yang dimainkan dengan cara ditiup. Alat musik ini sering digunakan sebagai pengiring berbagai pertunjukan seni dan upacara adat di beberapa wilayah Papua Barat. Suara yang dihasilkan memiliki karakter yang lembut sehingga sering dipadukan dengan alat musik tradisional lainnya dalam pertunjukan budaya masyarakat Papua.', '1783999953_suling tambur.webp', '2026-07-14 03:32:33'),
(18, 'Tari Wor', 'Tarian', 'Biak,papua', ' Tarian adat yang digunakan dalam upacara penyambutan tamu, pernikahan, dan ritual adat.', '1784079939_WhatsApp Image 2026-07-14 at 12.54.43.jpeg', '2026-07-15 01:45:39'),
(19, ' Noken', 'Kerajinan', 'Pegunungan Papua dan papua tengah', 'Tas tradisional yang dibuat dari serat kulit kayu atau anggrek hutan. Digunakan untuk membawa hasil kebun, bayi, dan kebutuhan sehari-hari.', '1784080020_WhatsApp Image 2026-07-14 at 12.54.58.jpeg', '2026-07-15 01:47:00'),
(20, 'Rumah Kariwari', 'Rumah Adat', 'sentani,papua', 'Rumah adat berbentuk segi delapan yang digunakan sebagai tempat pendidikan adat bagi anak laki-laki.', '1784080098_WhatsApp Image 2026-07-14 at 12.56.01.jpeg', '2026-07-15 01:48:18'),
(21, ' Busur dan Panah', 'Senjata Tradisional', 'papua', 'Digunakan untuk berburu serta sebagai perlengkapan upacara adat.', '1784080208_WhatsApp Image 2026-07-14 at 12.57.34.jpeg', '2026-07-15 01:50:08'),
(22, 'Sagu Lempeng', 'Makanan Tradisional', 'papua barat', 'Makanan berbahan dasar sagu yang dipanggang hingga keras dan tahan disimpan.', '1784080337_WhatsApp Image 2026-07-14 at 13.00.55.jpeg', '2026-07-15 01:52:17'),
(23, 'Aunu Senebre', 'Makanan Tradisional', 'papua', 'Hidangan khas berupa ikan teri yang dicampur daun talas dan kelapa parut.', '1784080389_WhatsApp Image 2026-07-14 at 13.01.37.jpeg', '2026-07-15 01:53:09'),
(24, 'Tari Det Pok Mbui', 'Tarian', 'Biak', 'Tari penyambutan tamu yang menggambarkan rasa hormat dan persaudaraan masyarakat Biak.', '1784188890_OIP (1).webp', '2026-07-16 08:01:30'),
(25, 'Perisai Salawaku Papua', 'Senjata Tradisional', 'Papua selatan', 'Perisai kayu yang dihiasi motif khas Papua dan digunakan sebagai pelindung dalam peperangan adat maupun pertunjukan budaya.', '1784189023_OIP (2).webp', '2026-07-16 08:03:43'),
(26, 'Kalung Gigi Babi', 'Kerajinan', 'Papua pegunungan tengah', 'Perhiasan tradisional dari taring babi yang melambangkan keberanian dan status sosial.', '1784189168_unduhan (3).webp', '2026-07-16 08:06:08'),
(27, 'Tas Anyaman Rotan', 'Kerajinan', 'maybrat', 'Tas tradisional dari rotan yang digunakan untuk membawa hasil kebun dan berburu.', '1784189346_OIP (3).webp', '2026-07-16 08:09:06'),
(28, 'Rumah Kaki Seribu', 'Rumah Adat', 'Arfak', 'Rumah adat yang memiliki banyak tiang penyangga sehingga dikenal sebagai rumah kaki seribu.', '1784189429_OIP (4).webp', '2026-07-16 08:10:29');

-- --------------------------------------------------------

--
-- Table structure for table `galeri`
--

CREATE TABLE `galeri` (
  `id_galeri` int(11) NOT NULL,
  `judul` varchar(100) NOT NULL,
  `gambar` varchar(255) NOT NULL,
  `keterangan` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id_admin`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `budaya`
--
ALTER TABLE `budaya`
  ADD PRIMARY KEY (`id_budaya`);

--
-- Indexes for table `galeri`
--
ALTER TABLE `galeri`
  ADD PRIMARY KEY (`id_galeri`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id_admin` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `budaya`
--
ALTER TABLE `budaya`
  MODIFY `id_budaya` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT for table `galeri`
--
ALTER TABLE `galeri`
  MODIFY `id_galeri` int(11) NOT NULL AUTO_INCREMENT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
