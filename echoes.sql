-- phpMyAdmin SQL Dump
-- version 5.1.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 26, 2025 at 06:13 PM
-- Server version: 10.4.21-MariaDB
-- PHP Version: 8.0.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `echoes`
--

-- --------------------------------------------------------

--
-- Table structure for table `albums`
--

CREATE TABLE `albums` (
  `id` int(11) NOT NULL,
  `title` varchar(250) NOT NULL,
  `artist` int(11) NOT NULL,
  `artworkPath` varchar(500) NOT NULL,
  `genre` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `albums`
--

INSERT INTO `albums` (`id`, `title`, `artist`, `artworkPath`, `genre`) VALUES
(1, 'Ghazal', 1, 'assets/images/artwork/ghazal2.jpeg', 1),
(2, 'Folk', 2, 'assets/images/artwork/folk.jpeg', 0),
(3, 'Hollywood', 3, 'assets/images/artwork/hollywood.jpeg', 0),
(4, 'Romantic', 4, 'assets/images/artwork/romantic.jpeg', 0);

-- --------------------------------------------------------

--
-- Table structure for table `artists`
--

CREATE TABLE `artists` (
  `id` int(11) NOT NULL,
  `name` varchar(50) NOT NULL,
  `artistImg` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `artists`
--

INSERT INTO `artists` (`id`, `name`, `artistImg`) VALUES
(1, 'Jagjit Singh', 'assets/images/artists/jagjitSingh.jpeg'),
(2, 'Aditya Gadhvi', 'assets/images/artists/adityaGadhvi.jpeg'),
(3, 'Ed Sheeran', NULL),
(4, 'Javed Ali', 'assets/images/artists/javedAli.jpeg'),
(5, 'Anup Ghosal', NULL),
(6, 'Monali Thakur', 'assets/images/artists/monaliThakur.jpeg'),
(7, 'Shreya Ghosal', ''),
(8, 'Shankar Mahadevan', NULL),
(9, 'Lata Mangeshkar', NULL),
(10, 'AR Rahman', NULL),
(11, 'Piyush Mishra', NULL),
(12, 'Kailash Kher', NULL),
(13, 'Farhan Akhtar', NULL),
(14, 'Arijit Singh', NULL),
(15, 'Badshah', NULL),
(16, 'Neha Kakkar', NULL),
(17, 'KK', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `genres`
--

CREATE TABLE `genres` (
  `id` int(11) NOT NULL,
  `name` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `genres`
--

INSERT INTO `genres` (`id`, `name`) VALUES
(1, 'Classical'),
(2, 'Bhajan'),
(3, 'Folk Fusion'),
(4, 'Rock'),
(5, 'Electro Pop'),
(6, 'Sad'),
(7, 'Ghazals'),
(8, 'Love');

-- --------------------------------------------------------

--
-- Table structure for table `liked_songs`
--

CREATE TABLE `liked_songs` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `song_id` int(11) NOT NULL,
  `date_added` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `playlists`
--

CREATE TABLE `playlists` (
  `id` int(11) NOT NULL,
  `name` varchar(50) NOT NULL,
  `owner` varchar(50) NOT NULL,
  `dateCreated` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `playlists`
--

INSERT INTO `playlists` (`id`, `name`, `owner`, `dateCreated`) VALUES
(1, 'myPlaylist', 'disha', '2025-03-03 00:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `playlistsongs`
--

CREATE TABLE `playlistsongs` (
  `id` int(11) NOT NULL,
  `songId` int(11) NOT NULL,
  `playlistId` int(11) NOT NULL,
  `playlistOrder` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `playlistsongs`
--

INSERT INTO `playlistsongs` (`id`, `songId`, `playlistId`, `playlistOrder`) VALUES
(12, 7, 1, 1),
(23, 2, 1, 2),
(24, 4, 1, 3),
(25, 1, 1, 4),
(26, 1, 1, 5);

-- --------------------------------------------------------

--
-- Table structure for table `songs`
--

CREATE TABLE `songs` (
  `id` int(11) NOT NULL,
  `title` varchar(250) NOT NULL,
  `artist` int(11) NOT NULL,
  `album` int(11) DEFAULT NULL,
  `duration` varchar(8) NOT NULL,
  `path` varchar(500) NOT NULL,
  `plays` int(11) DEFAULT NULL,
  `genre` int(11) DEFAULT NULL,
  `albumOrder` int(11) DEFAULT NULL,
  `songImg` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `songs`
--

INSERT INTO `songs` (`id`, `title`, `artist`, `album`, `duration`, `path`, `plays`, `genre`, `albumOrder`, `songImg`) VALUES
(1, 'Hoshwalon Ko Khabar Kya', 1, 1, '05:02', 'assets/music/HoshwalonKoKhabarKya.mp3', 42, 7, 1, NULL),
(2, 'Nagar Nandji na Laal', 2, 2, '05:15', 'assets/music/NaagarNandjiNaLaal.mp3', 59, 3, 2, NULL),
(3, 'Rang Bhini Radha', 2, 2, '04:16', 'assets/music/RangBhiniRadha.mp3', 62, 3, 3, NULL),
(4, 'Perfect', 3, 3, '04:39', 'assets/music/Perfect.mp3', 36, 8, 8, NULL),
(5, 'Saudebazi', 4, 4, '05:54', 'assets/music/Saudebazi.mp3', 27, 8, 8, NULL),
(6, 'Tujhse Naraz Nahi Zindagi', 5, 5, '04:12', 'assets/music/TujhseNarazNahiZindagi.mp3', 27, 6, 6, 'assets/images/songImg.jpeg'),
(7, 'Sawaar Loon', 6, 0, '04:14', 'assets/music/SawaarLoon.mp3', 93, 8, 0, 'assets/images/songImg.jpeg'),
(8, 'Honthon Se Chhu Lo Tum', 1, 1, '04:59', 'assets/music/HontoSeChhuLoTum.mp3', NULL, 7, NULL, NULL),
(9, 'Tum Itna Jo Muskura Rahe Ho', 1, 1, '05:34', 'assets/music/TumItnaJoMuskuraRaheHo.mp3', NULL, 7, NULL, NULL),
(10, 'Jhuki Jhuki Si Nazar', 1, 1, '03:50', 'assets/music/JhukiJhukiSiNazar.mp3', NULL, 7, NULL, NULL),
(11, 'Guzarish', 4, 4, '05:07', 'assets/music/Guzarish.mp3', NULL, 8, NULL, NULL),
(12, 'Tum Tak', 4, 4, '05:04', 'assets/music/TumTak.mp3', NULL, 8, NULL, NULL),
(13, 'Tu Hi Haqeeqat', 4, 4, '05:06', 'assets/music/TuHiHaqeeqat.mp3', NULL, 8, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(25) NOT NULL,
  `firstName` varchar(50) NOT NULL,
  `lastName` varchar(50) NOT NULL,
  `email` varchar(200) NOT NULL,
  `password` varchar(32) NOT NULL,
  `signUpDate` datetime NOT NULL,
  `profilePic` varchar(500) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `firstName`, `lastName`, `email`, `password`, `signUpDate`, `profilePic`) VALUES
(2, 'Disha', 'Disha', 'Thakkar', 'd@gmail.com', '827ccb0eea8a706c4c34a16891f84e7b', '2025-03-03 00:00:00', 'assets/images/profile-pics/head_emerald.png'),
(4, 'admin', '', '', '', 'admin', '0000-00-00 00:00:00', '');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `albums`
--
ALTER TABLE `albums`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `artists`
--
ALTER TABLE `artists`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `genres`
--
ALTER TABLE `genres`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `liked_songs`
--
ALTER TABLE `liked_songs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `song_id` (`song_id`);

--
-- Indexes for table `playlists`
--
ALTER TABLE `playlists`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `playlistsongs`
--
ALTER TABLE `playlistsongs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `songs`
--
ALTER TABLE `songs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `albums`
--
ALTER TABLE `albums`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `artists`
--
ALTER TABLE `artists`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `genres`
--
ALTER TABLE `genres`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `liked_songs`
--
ALTER TABLE `liked_songs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `playlists`
--
ALTER TABLE `playlists`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `playlistsongs`
--
ALTER TABLE `playlistsongs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `songs`
--
ALTER TABLE `songs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `liked_songs`
--
ALTER TABLE `liked_songs`
  ADD CONSTRAINT `liked_songs_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `liked_songs_ibfk_2` FOREIGN KEY (`song_id`) REFERENCES `songs` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
