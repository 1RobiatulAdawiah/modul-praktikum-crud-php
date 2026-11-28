-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Sep 06, 2026 at 06:59 AM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.0.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `siakad_uinbanten`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id_admin` int(10) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(50) NOT NULL,
  `status` varchar(20) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `admin`
--
INSERT INTO `admin` (`id_admin`, `username`, `password`, `status`) VALUES
(1, 'admin', 'admin123', 'Aktif');



-- --------------------------------------------------------

--
-- Table structure for table `dosen`
--

CREATE TABLE `dosen` (
  `kode_dosen` varchar(20) NOT NULL,
  `nama_dosen` varchar(75) NOT NULL,
  `gelar` varchar(25) NOT NULL,
  `no_hp` varchar(15) NOT NULL,
  `email` varchar(50) NOT NULL,
  `alamat` varchar(80) NOT NULL,
  `kode_prodi` varchar(25) NOT NULL,
  `status` varchar(25) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `dosen`
--

INSERT INTO `dosen` (`kode_dosen`, `nama_dosen`, `gelar`, `no_hp`, `email`, `alamat`, `kode_prodi`, `status`) VALUES
('DOS_014', 'Wawan Setiawan', 'M.Kom.', '08123456789', 'wawan@uinbanten.ac.id', 'Balaraja, Tangerang - Banten', 'INF', 'Aktif'),
('(NIM Anda)', '(Nama Anda)', 'M.Kom.', '(No.Hp Anda)', '(Email Anda)', '(Alamat Anda)', 'INF', 'Cuti');

-- --------------------------------------------------------

--
-- Table structure for table `mahasiswa`
--

CREATE TABLE `mahasiswa` (
  `nim` int(9) NOT NULL,
  `nama_mahasiswa` varchar(75) NOT NULL,
  `jenis_kelamin` varchar(10) NOT NULL,
  `kode_prodi` varchar(10) NOT NULL,
  `alamat` text NOT NULL,
  `email` varchar(30) NOT NULL,
  `no_hp` varchar(13) NOT NULL,
  `status` varchar(10) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `mahasiswa`
--

INSERT INTO `mahasiswa` (`nim`, `nama_mahasiswa`, `jenis_kelamin`, `kode_prodi`, `alamat`, `email`, `no_hp`, `status`) VALUES
(241730018, 'Arhan Pratama', 'Laki-Laki', 'INF', 'Jl. Raya Kemerdekaan, Tangerang - Banten', 'arhan_azizah@gmail.com', '08123456789', 'Aktif'),
(12345678, '(Nama Anda)', '(JK Anda)', 'INF', '(Alamat Anda)', '(Email Anda)', '(No.HP Anda)', 'Cuti');

-- --------------------------------------------------------

--
-- Table structure for table `matakuliah`
--

CREATE TABLE `matakuliah` (
  `kode_matkul` varchar(10) NOT NULL,
  `nama_matkul` varchar(35) NOT NULL,
  `sks` varchar(10) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `matakuliah`
--

INSERT INTO `matakuliah` (`kode_matkul`, `nama_matkul`, `sks`) VALUES
('A01', 'Computers Programing 2', '3'),
('A02', 'AIKA 2', '2'),
('A03', 'Computers Sciences', '3'),
('A04', 'Computers Programing 1', '2'),
('A05', 'Inggrish', '2'),
('A06', 'Akuntansi', '3'),
('A07', 'Cyber Security', '2'),
('A08', 'Agile Method', '3'),
('A90', 'Byerg', '3'),
('A10', 'bugis', '2'),
('A11', 'Data Analyst', '3');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id_admin`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id_admin` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
