SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";
--
-- Table structure for table `buku`
--

CREATE TABLE `buku` (
  `ISBN` varchar(50) NOT NULL,
  `JUDUL` varchar(255) NOT NULL,
  `PENULIS` varchar(255) NOT NULL,
  `PENERBIT` varchar(255) NOT NULL,
  `GENRE` varchar(255) NOT NULL,
  `stock` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `buku`
--

INSERT INTO `buku` (`ISBN`, `JUDUL`, `PENULIS`, `PENERBIT`, `GENRE`, `stock`) VALUES
('182-945-139', 'Ahmad Si Reboisasi', 'Ahmad Priandok', 'Cv Rinjani', 'Menegangkan ', 10),
('198-452-367', 'Rahasia Cepat Kaya', 'Warren Buffet', 'Fortune favors The Bold', 'finance & Marketing', 1),
('345-786-102', 'Pelangi Dibulan Ramadhan', 'Zaqi Celeng', 'Cv Putra Jaya', 'Negeri Dongeng', 2),
('437-198-347', 'Management Keuangan Untuk Gen - Z ', 'Fitra Nur Cahya', 'Cv Pustaka Persada', 'Management Keuangan', 3),
('763-128-187', 'Hujan Bulan Januari', 'Refannn', 'CV Media Jaya', 'Patah Hati', 4),
('876-234-987', 'Rahasia Memanjangkan Tytyd ', 'Virdan', 'Cv Sarumas', '18+', 5);

-- --------------------------------------------------------

--
-- Table structure for table `pegawai`
--

CREATE TABLE `pegawai` (
  `ID_Pegawai` int NOT NULL,
  `NIP` varchar(20) NOT NULL,
  `Nama` varchar(100) NOT NULL,
  `Alamat` varchar(255) NOT NULL,
  `Gender` enum('Laki laki','Perempuan','') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `pegawai`
--

INSERT INTO `pegawai` (`ID_Pegawai`, `NIP`, `Nama`, `Alamat`, `Gender`) VALUES
(29003, '2340', 'Harianto', 'Canden RT 004, Jetis, Bantul', 'Laki laki'),
(29004, '2341', 'Fradika', 'Bawuran RT 04, Pleret, Bantul', 'Laki laki'),
(29005, '2343', 'Puqimasin', 'Jetis, Bantul, Yoogyakarta', 'Perempuan'),
(29006, '2344', 'Zaqi Alfian', 'Imogiri, Bantul, Yogyakarta', 'Laki laki');

-- --------------------------------------------------------

--
-- Table structure for table `peminjaman`
--

CREATE TABLE `peminjaman` (
  `ID_Peminjaman` int NOT NULL,
  `ID_Pengunjung` int UNSIGNED NOT NULL,
  `ISBN` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `Tanggal_pinjam` date NOT NULL,
  `Tanggal_kembali` date NOT NULL,
  `status` enum('Dipinjam','Dikembalikan') DEFAULT NULL,
  `peminjam` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `peminjaman`
--

INSERT INTO `peminjaman` (`ID_Peminjaman`, `ID_Pengunjung`, `ISBN`, `Tanggal_pinjam`, `Tanggal_kembali`, `status`, `peminjam`) VALUES
(1, 1, '182-945-139', '2026-04-01', '2026-04-04', 'Dipinjam', '-'),
(2, 2, '198-452-367', '2026-04-01', '2026-04-01', 'Dikembalikan', '-'),
(3, 3, '345-786-102', '2026-04-01', '2026-04-10', 'Dipinjam', '-');

-- --------------------------------------------------------

--
-- Table structure for table `pengunjung`
--

CREATE TABLE `pengunjung` (
  `ID_Anggota` int UNSIGNED NOT NULL,
  `Nama` varchar(100) NOT NULL,
  `Kelas` varchar(20) NOT NULL,
  `Gender` varchar(15) NOT NULL,
  `Alamat` text NOT NULL,
  `No.Telf` varchar(20) NOT NULL,
  `Informasi_waktu` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `pengunjung`
--

INSERT INTO `pengunjung` (`ID_Anggota`, `Nama`, `Kelas`, `Gender`, `Alamat`, `No.Telf`, `Informasi_waktu`) VALUES
(1, 'Zaqi Alfiansyah', 'XI RPL 2', 'Perempuan', 'Bawuran RT 04, Pleret, Bantul', '0816277361524', '2026-04-01 13:09:00'),
(2, 'Ahmad', 'XI RPL 1', 'Laki Laki', 'Galur, Kolonprogo, Yogyakarta', '085126353436', '2026-04-01 13:15:00'),
(3, 'Hanifa', 'XI AKL 3', 'Perempuan', 'Sewon, bantul, yogyakarta', '086123451625', '2026-04-01 14:14:00');

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `ID_User` int NOT NULL,
  `Nama` varchar(255) NOT NULL,
  `Username` varchar(255) NOT NULL,
  `Password` varchar(9) NOT NULL,
  `Level` enum('Admin','Peminjam','Petugas') CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`ID_User`, `Nama`, `Username`, `Password`, `Level`) VALUES
(1, 'Admin', 'admin', 'admin1234', 'Admin'),
(2, 'Petugas', 'petugas', 'petugas12', 'Petugas'),
(3, 'Peminjam', 'peminjam', 'peminjam1', 'Peminjam');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `buku`
--
ALTER TABLE `buku`
  ADD PRIMARY KEY (`ISBN`);

--
-- Indexes for table `pegawai`
--
ALTER TABLE `pegawai`
  ADD PRIMARY KEY (`ID_Pegawai`);

--
-- Indexes for table `peminjaman`
--
ALTER TABLE `peminjaman`
  ADD PRIMARY KEY (`ID_Peminjaman`);

--
-- Indexes for table `pengunjung`
--
ALTER TABLE `pengunjung`
  ADD PRIMARY KEY (`ID_Anggota`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`ID_User`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `pegawai`
--
ALTER TABLE `pegawai`
  MODIFY `ID_Pegawai` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=345457;

--
-- AUTO_INCREMENT for table `peminjaman`
--
ALTER TABLE `peminjaman`
  MODIFY `ID_Peminjaman` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1234568;

--
-- AUTO_INCREMENT for table `pengunjung`
--
ALTER TABLE `pengunjung`
  MODIFY `ID_Anggota` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1783691;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `ID_User` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
COMMIT;