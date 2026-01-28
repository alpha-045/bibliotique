-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 17, 2025 at 10:58 PM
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
-- Database: `library`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `loginemail` varchar(80) DEFAULT NULL,
  `pw` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`loginemail`, `pw`) VALUES
('ynsel44@gmail.com', '11111');

-- --------------------------------------------------------

--
-- Table structure for table `etudiant`
--

CREATE TABLE `etudiant` (
  `NumEtd` int(11) NOT NULL,
  `NomEtd` varchar(50) DEFAULT NULL,
  `PrenomEtd` varchar(50) DEFAULT NULL,
  `AdresseEtd` varchar(80) DEFAULT NULL,
  `loginemail` varchar(80) DEFAULT NULL,
  `pw` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `etudiant`
--

INSERT INTO `etudiant` (`NumEtd`, `NomEtd`, `PrenomEtd`, `AdresseEtd`, `loginemail`, `pw`) VALUES
(5, 'younesse', 'elmoudene', 'jhsdhsdjh', 'nbnbb@gmail.com', '7777777'),
(7, 'yns', 'el', 'agadir', 'ynsel44@gmail.com', '11111'),
(8, 'younesse', 'elmoudene', 'tagadirt', 'hussa@gmail.com', '99999999'),
(9, 'aicha', 'kkkk', 'agadir', 'aicha@gmail.com', 'aicha123'),
(10, 'faska', 'wasiki', 'agadir', 'faska11@gmail.com', '111111'),
(13, 'fatma', 'kkk', 'agadir', 'fatma44@gmail.com', 'datsa'),
(14, 'mohamed', 'aitidir', 'fase', 'mohamed4@gmail.com', 'ostad_js'),
(16, 'ilyase', 'aytsalh', 'darbayda', 'ilyasayt@gmail.com', 'widadi'),
(17, 'khadija', 'aityousf', 'taza', 'khadija5544@gmail.com', 'widadiya'),
(18, 'yns', 'el', 'marakesh', 'ynselM1233@gmail.com', '789456'),
(19, 'chandila', 'el', 'tagadirt', 'fff@gmail.com', '123456'),
(20, 'ahmed', 'zero', 'face', 'ahmed47@gmail.com', '112233');

-- --------------------------------------------------------

--
-- Table structure for table `livre`
--

CREATE TABLE `livre` (
  `NumLivre` int(11) NOT NULL,
  `titrelivre` varchar(50) DEFAULT NULL,
  `numtheme` int(11) DEFAULT NULL,
  `anneedition` date DEFAULT NULL,
  `photo` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `livre`
--

INSERT INTO `livre` (`NumLivre`, `titrelivre`, `numtheme`, `anneedition`, `photo`) VALUES
(17, 'PHP', 1, '2025-06-13', 'Screenshot 2025-06-10 011232.png'),
(18, 'PHP & MYSQL', 1, '2025-06-20', '1200x630wz.png'),
(19, 'PYTHON', 1, '2025-05-28', 'thumbnail.png'),
(20, 'JAVASCRIPT ', 1, '2025-06-15', 'Eloquent JavaScript.png'),
(21, 'JAVASCIPT', 1, '2025-06-07', '9781493225835_800.png'),
(22, 'Riche dad & Poor Dad', 3, '2025-06-14', '61M1eEsuSML._AC_UF1000,1000_QL80_.jpg'),
(23, 'riche', 3, '2025-06-15', 'rich-dad-poor-dad-cover.png'),
(24, 'laravel', 1, '2025-06-20', 'Screenshot 2025-06-02 214043.png');

-- --------------------------------------------------------

--
-- Table structure for table `reserver`
--

CREATE TABLE `reserver` (
  `NumEtd` int(11) DEFAULT NULL,
  `NumLivre` int(11) DEFAULT NULL,
  `DatePret` date DEFAULT NULL,
  `DateRetour` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `reserver`
--

INSERT INTO `reserver` (`NumEtd`, `NumLivre`, `DatePret`, `DateRetour`) VALUES
(16, 20, '2026-07-02', '2026-07-08');

-- --------------------------------------------------------

--
-- Table structure for table `theme`
--

CREATE TABLE `theme` (
  `NumTheme` int(11) NOT NULL,
  `intituleTheme` varchar(80) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `theme`
--

INSERT INTO `theme` (`NumTheme`, `intituleTheme`) VALUES
(1, 'tabrmajit'),
(2, 'science'),
(3, 'history'),
(4, 'echnology');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `etudiant`
--
ALTER TABLE `etudiant`
  ADD PRIMARY KEY (`NumEtd`);

--
-- Indexes for table `livre`
--
ALTER TABLE `livre`
  ADD PRIMARY KEY (`NumLivre`),
  ADD KEY `numtheme` (`numtheme`);

--
-- Indexes for table `reserver`
--
ALTER TABLE `reserver`
  ADD KEY `NumEtd` (`NumEtd`),
  ADD KEY `NumLivre` (`NumLivre`);

--
-- Indexes for table `theme`
--
ALTER TABLE `theme`
  ADD PRIMARY KEY (`NumTheme`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `etudiant`
--
ALTER TABLE `etudiant`
  MODIFY `NumEtd` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `livre`
--
ALTER TABLE `livre`
  MODIFY `NumLivre` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT for table `theme`
--
ALTER TABLE `theme`
  MODIFY `NumTheme` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `livre`
--
ALTER TABLE `livre`
  ADD CONSTRAINT `livre_ibfk_1` FOREIGN KEY (`numtheme`) REFERENCES `theme` (`NumTheme`);

--
-- Constraints for table `reserver`
--
ALTER TABLE `reserver`
  ADD CONSTRAINT `reserver_ibfk_1` FOREIGN KEY (`NumEtd`) REFERENCES `etudiant` (`NumEtd`),
  ADD CONSTRAINT `reserver_ibfk_2` FOREIGN KEY (`NumLivre`) REFERENCES `livre` (`NumLivre`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
