-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 02, 2025 at 02:33 AM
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
-- Database: `jwp`
--

-- --------------------------------------------------------

--
-- Table structure for table `register`
--

CREATE TABLE `register` (
  `register_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `full_name` varchar(100) DEFAULT NULL,
  `gender` enum('male','female') DEFAULT NULL,
  `date_of_birth` date DEFAULT NULL,
  `place_of_birth` varchar(100) DEFAULT NULL,
  `address` varchar(100) DEFAULT NULL,
  `time_stamp` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` enum('pending','accepted','declined','alternative') DEFAULT 'pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `register`
--

INSERT INTO `register` (`register_id`, `user_id`, `full_name`, `gender`, `date_of_birth`, `place_of_birth`, `address`, `time_stamp`, `status`) VALUES
(39, 15, 'Andi Pratama', 'male', '1999-05-12', 'Jakarta', 'Jl. Merdeka No.1 Jakarta', '2025-11-30 01:10:00', 'pending'),
(40, 16, 'Budi Santoso', 'male', '1998-03-10', 'Bandung', 'Jl. Asia Afrika Bandung', '2025-11-30 01:11:00', 'pending'),
(41, 17, 'Citra Lestari', 'female', '2000-01-21', 'Bogor', 'Jl. Raya Bogor', '2025-11-30 01:12:00', 'pending'),
(42, 18, 'Doni Saputra', 'male', '1997-07-15', 'Depok', 'Jl. Margonda', '2025-11-30 01:13:00', 'pending'),
(43, 19, 'Eka Putri', 'female', '2001-11-30', 'Bekasi', 'Jl. Ahmad Yani Bekasi', '2025-11-30 01:14:00', 'pending'),
(44, 20, 'Fajar Nugroho', 'male', '1996-09-18', 'Yogyakarta', 'Jl. Malioboro', '2025-11-30 01:15:00', 'pending'),
(45, 21, 'Gita Permata', 'female', '1999-12-09', 'Semarang', 'Jl. Pandanaran', '2025-11-30 01:16:00', 'pending'),
(46, 22, 'Hadi Wibowo', 'male', '1995-06-22', 'Solo', 'Jl. Slamet Riyadi', '2025-11-30 01:17:00', 'pending'),
(47, 23, 'Indra Kurniawan', 'male', '1998-04-11', 'Malang', 'Jl. Ijen', '2025-11-30 01:18:00', 'pending'),
(48, 24, 'Joko Susilo', 'male', '1997-02-05', 'Surabaya', 'Jl. Tunjungan', '2025-11-30 01:19:00', 'pending'),
(49, 25, 'Kiki Amelia', 'female', '2000-08-16', 'Denpasar', 'Jl. Sunset Road', '2025-11-30 01:20:00', 'pending'),
(50, 26, 'Lukman Hakim', 'male', '1996-10-09', 'Aceh', 'Jl. Teuku Umar', '2025-11-30 01:21:00', 'alternative'),
(51, 27, 'Maya Sari', 'female', '2001-04-27', 'Pekanbaru', 'Jl. Sudirman', '2025-11-30 01:22:00', 'declined'),
(52, 28, 'Nanda Putra', 'male', '1995-12-31', 'Padang', 'Jl. Imam Bonjol', '2025-11-30 01:23:00', 'pending'),
(53, 29, 'Oki Ramadhan', 'male', '1999-09-19', 'Cirebon', 'Jl. Siliwangi', '2025-11-30 01:24:00', 'pending'),
(54, 30, 'Putri Ayu', 'female', '2000-06-05', 'Tangerang', 'Jl. BSD Raya', '2025-11-30 01:25:00', 'pending'),
(55, 31, 'Rian Prakoso', 'male', '1997-03-14', 'Kudus', 'Jl. Sunan Muria', '2025-11-30 01:26:00', 'pending'),
(56, 32, 'Sinta Dewi', 'female', '1998-07-23', 'Purwokerto', 'Jl. Jenderal Soedirman', '2025-11-30 01:27:00', 'pending'),
(57, 33, 'Taufik Hidayat', 'male', '1996-01-02', 'Tasikmalaya', 'Jl. HZ Mustofa', '2025-11-30 01:28:00', 'pending'),
(58, 34, 'Umar Faruq', 'male', '1999-11-11', 'Serang', 'Jl. Veteran', '2025-11-30 01:29:00', 'pending'),
(59, 35, 'Vina Oktaviani', 'female', '2001-02-22', 'Karawang', 'Jl. Tuparev', '2025-11-30 01:30:00', 'pending'),
(60, 36, 'Wahyu Setiawan', 'male', '1995-05-05', 'Cilacap', 'Jl. Gatot Subroto', '2025-11-30 01:31:00', 'pending'),
(61, 37, 'Yoga Prasetyo', 'male', '1998-08-18', 'Purwakarta', 'Jl. Veteran', '2025-11-30 01:32:00', 'pending'),
(62, 38, 'Zara Aulia', 'female', '2000-03-03', 'Garut', 'Jl. Cimanuk', '2025-11-30 01:33:00', 'pending'),
(63, 39, 'Rizky Maulana', 'male', '1996-06-06', 'Subang', 'Jl. Otto Iskandar', '2025-11-30 01:34:00', 'pending'),
(64, 40, 'Andi Pratama', 'male', '2000-05-12', 'Bandung', 'Jl. Merdeka No. 12', '2025-01-05 03:15:00', 'accepted'),
(65, 41, 'Siti Aisyah', 'female', '1999-03-21', 'Jakarta', 'Jl. Kenanga No. 5', '2025-01-06 04:20:00', 'accepted'),
(66, 42, 'Budi Santoso', 'male', '2001-08-10', 'Surabaya', 'Jl. Melati No. 22', '2025-01-07 02:40:00', 'declined'),
(67, 43, 'Rina Kurnia', 'female', '1998-11-29', 'Bogor', 'Jl. Mawar No. 7', '2025-01-07 03:30:00', 'accepted'),
(68, 44, 'Dedi Saputra', 'male', '2000-02-14', 'Depok', 'Jl. Anggrek No. 1', '2025-01-08 01:15:00', 'alternative'),
(69, 45, 'Putri Maharani', 'female', '2002-01-09', 'Semarang', 'Jl. Cemara No. 3', '2025-01-09 07:20:00', 'accepted'),
(70, 46, 'Rizky Ramadhan', 'male', '1999-07-17', 'Bekasi', 'Jl. Flamboyan No. 19', '2025-01-10 06:10:00', 'accepted'),
(71, 47, 'Nina Oktaviani', 'female', '2001-09-25', 'Cimahi', 'Jl. Cendana No. 11', '2025-01-11 08:45:00', 'declined'),
(72, 48, 'Agus Setiawan', 'male', '1997-04-06', 'Solo', 'Jl. Rajawali No. 8', '2025-01-12 09:10:00', 'accepted'),
(73, 49, 'Lina Permata', 'female', '2000-12-18', 'Klaten', 'Jl. Elang No. 10', '2025-01-13 04:55:00', 'alternative'),
(74, 50, 'Yusuf Hidayat', 'male', '1998-06-23', 'Tasikmalaya', 'Jl. Garuda No. 2', '2025-01-14 02:00:00', 'accepted'),
(75, 51, 'Maya Anggraini', 'female', '2001-02-02', 'Ciamis', 'Jl. Pahlawan No. 4', '2025-01-15 03:10:00', 'declined'),
(76, 52, 'Fajar Nugroho', 'male', '1999-03-15', 'Purwokerto', 'Jl. Nusa Indah No. 6', '2025-01-16 06:30:00', 'accepted'),
(77, 53, 'Sarah Amelia', 'female', '2002-08-08', 'Magelang', 'Jl. Soka No. 13', '2025-01-17 07:00:00', 'accepted'),
(78, 54, 'Ivan Prakoso', 'male', '1998-10-19', 'Salatiga', 'Jl. Teratai No. 18', '2025-01-18 08:45:00', 'alternative'),
(79, 55, 'Tia Rahma', 'female', '2001-04-30', 'Tegal', 'Jl. Wijaya No. 14', '2025-01-19 09:30:00', 'accepted'),
(80, 56, 'Heri Nugraha', 'male', '1997-09-07', 'Majalengka', 'Jl. Siliwangi No. 9', '2025-01-20 03:00:00', 'declined'),
(81, 57, 'Wulan Sari', 'female', '2000-01-11', 'Sumedang', 'Jl. Veteran No. 16', '2025-01-21 04:15:00', 'accepted'),
(82, 58, 'Bayu Kurniawan', 'male', '1999-05-26', 'Indramayu', 'Jl. Sunan No. 20', '2025-01-22 02:45:00', 'accepted'),
(83, 59, 'Aulia Zahra', 'female', '2002-11-03', 'Subang', 'Jl. Sukajadi No. 17', '2025-01-23 06:20:00', 'alternative'),
(84, 60, 'Dimas Putra', 'male', '2000-06-12', 'Cirebon', 'Jl. Kesambi No. 15', '2025-01-24 01:40:00', 'accepted'),
(85, 61, 'Novi Amelia', 'female', '1998-08-09', 'Kuningan', 'Jl. Veteran No. 21', '2025-01-25 03:30:00', 'declined'),
(86, 62, 'Akbar Maulana', 'male', '1999-02-18', 'Garut', 'Jl. Cipanas No. 23', '2025-01-26 07:10:00', 'accepted'),
(87, 63, 'Intan Pertiwi', 'female', '2001-07-27', 'Banjar', 'Jl. Pataruman No. 7', '2025-01-27 08:00:00', 'accepted'),
(88, 64, 'Randy Wijaya', 'male', '1998-12-05', 'Sukabumi', 'Jl. Pelabuhan No. 18', '2025-01-28 09:25:00', 'alternative'),
(89, 1, 'safaraz<br>', 'male', '2025-10-28', 'af', 'safarazaddress<br>', '2025-11-30 16:11:28', 'pending'),
(90, 65, 'safarazz', 'male', '2025-12-02', 'bandung', 'bandung ', '2025-12-02 01:19:46', 'accepted');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `password` varchar(100) DEFAULT NULL,
  `level` enum('admin','registrant') NOT NULL DEFAULT 'registrant',
  `token` varchar(64) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `name`, `email`, `password`, `level`, `token`) VALUES
(1, 'safa<br>', 'safa@gmail.com', '$2y$10$56unXoRA7ny5gu8nbfdXQ.ovrLHJveTrcmoKIK5NLJ/V4Lhs/KSJq', 'admin', '0ccfa4c5f07fb34e0de06ad53df74b3b3d34e0d76a33df4c45b0d2e7616a9abb'),
(11, 'safaa', 'ffadhilsafarazakma@gmail.com', '$2y$10$Ml2RZ9kjpsr95mrbXnzBveflYqFhnW9zZyzldz5qtzPzkkBrbCaDa', 'registrant', '054a14cf71bcf9eb52c8dab66b04fd36bce4987f08a3d19060cbdf80658b2531'),
(12, 'a', 'indrajati2018@gmail.com', '$2y$10$pjZZQJYxE7hJKAZGCCZz3uWuxrdVg4KVi1pSZXouG96Fvib6tZyy6', 'registrant', '524bf9308e64791e44b47c8ebdeab0fe32b4b53500f91d6ae485432565213acb'),
(15, 'Andi Pratama', 'andi1@gmail.com', '$2y$10$OqU9i4m5q6r7s8t9u0v1weRTYUIOPLKJHGFDSAZXCVBNMQ', 'registrant', 'a1f4c9d8b2e6f3a5c7d9e0b1a2c3d4e5'),
(16, 'Budi Santoso', 'budi2@gmail.com', '$2y$10$KQeYcZc8q4E2c0F4z6jHNeY5M8LrQf3BRsLxgEADpUmPe', 'registrant', 'b2e9a5d1c8f0a7e4d6b3c2f5a9e1d4b8'),
(17, 'Citra Lestari', 'citra3@gmail.com', '$2y$10$wBzN23x9CRqYAZJ6p5cdKnk6r3U45HpgfBeAdx8m0Oa', 'registrant', 'c4f1b0a5d7e8c9f3a2b6e1d4c9f7a8e'),
(18, 'Doni Saputra', 'doni4@gmail.com', '$2y$10$8fJh6y0pxk7F6TwdOVB0De6bZzD5E22/K9cz5GdKLa6', 'registrant', 'd7a5f1e9b4c2a6d8e3b0f5c9d7a8e1'),
(19, 'Eka Putri', 'eka5@gmail.com', '$2y$10$B4ZmkQynTq8x7AOP03HjYND2NTttQ3Z/J7HYzU0UnTq', 'registrant', 'e5d9a2c0b1f3e8d4a6c9b7f0a2e5d3'),
(20, 'Fajar Nugroho', 'fajar6@gmail.com', '$2y$10$QKj6m1Yd8L6SaaF94FwLVe0aZ8BYHWW9hdhTK6juScC', 'registrant', 'f9a0d3c2b7e8a6d1c4e5b9f0a2d3e1'),
(21, 'Gita Permata', 'gita7@gmail.com', '$2y$10$lLcO8Bg1snEku8cc80jH/Ob0tPCL95zK3/An1wvI4d6', 'registrant', 'a3c7e2f5b0a8d4c1e6b9d3f1a5c8e0'),
(22, 'Hadi Wibowo', 'hadi8@gmail.com', '$2y$10$Ff6XZCEbqO4acR1ZSEYknuEVZOTHRs5Cv81RNe3acnm', 'registrant', 'b4e8a9d1c6a7f0e3d5b2c1e9f8a0d4'),
(23, 'Indra Kurniawan', 'indra9@gmail.com', '$2y$10$f8LAtWvJAHmeDXn24BdSVeP6DQgNwRr48G9A44Ld9ry', 'registrant', 'c9d1b2f7a4e8d5c0e3b6a9f8d2a0e'),
(24, 'Joko Susilo', 'joko10@gmail.com', '$2y$10$aiZbwWRe1yxz5abMxU7pHeOMj8or4BSdxqko1iKJZPm', 'registrant', 'd1a8f4b6e0d5c3b7a9f2e8d1a6c5b'),
(25, 'Kiki Amelia', 'kiki11@gmail.com', '$2y$10$ynqglilbAAhDnpdB3Ui0TOMxz3YtKnLM2fZd6riq10m', 'registrant', 'e8b4a0d6f1c5b9e7d2a3c8e5f0d1'),
(26, 'Lukman Hakim', 'lukman12@gmail.com', '$2y$10$CEBYMNZTHC2bdnF68gvMleaLweUYnErUvQZ6DwnayPe', 'registrant', 'a7e9c1d6b3f0a8e2c5b9d4a1f6e8'),
(27, 'Maya Sari', 'maya13@gmail.com', '$2y$10$0qvfzzI4afGuRf0IdqoJfOAJvcmI4vXv9C1hfsBlOoO', 'registrant', 'b8c3e5f1a2e9d7a4b6d0e1f9a8'),
(28, 'Nanda Putra', 'nanda14@gmail.com', '$2y$10$ZgDK44pVjUV/NtqS1Y5kLORXZ8E0qCPrmTrh7GBrEO2', 'registrant', 'c5a8b9d1f0e3b2a6d4c9f7e5a1'),
(29, 'Oki Ramadhan', 'oki15@gmail.com', '$2y$10$72R8tTjkU3qx4.Yh0Csk1eTbNybnkQJUX0WSTg9EfTa', 'registrant', 'd3f0b2c9a6e1f7a8d5b4e9c1a6'),
(30, 'Putri Ayu', 'putri16@gmail.com', '$2y$10$pxklD42EFGEEH7Lt9nawiOgxJg5JILvGXN5rgoH6PFm', 'registrant', 'e4a1d6b3c8f7e0b9d5a2c6e1f4a8'),
(31, 'Rian Prakoso', 'rian17@gmail.com', '$2y$10$vBdJNtGu0Ez/xzq04q8WoOeCNsbodiygyz0tK9sXo5m', 'registrant', 'a1c7d4e5b9f6a2c8d3e0f7b4a6'),
(32, 'Sinta Dewi', 'sinta18@gmail.com', '$2y$10$YWW9k7v0SGG7Ibsvk3l9HOiBdH4eFwv1eZ5Jdv3Uyn6', 'registrant', 'b4c0f2e5a9d3b7e6f8c1d5a4b9'),
(33, 'Taufik Hidayat', 'taufik19@gmail.com', '$2y$10$CiGFfEDqlGzj.95wNmltpOvSEq5HCd1nXBQo36f4y5S', 'registrant', 'c1b9a6e8d5f3c4b0d2a9e1f7a5'),
(34, 'Umar Faruq', 'umar20@gmail.com', '$2y$10$5BaH0rKsGzYtNyoVoInH4OzZXMv0pF1S2cTXP8Onb.y', 'registrant', 'd6f5e3a4b0d8f1e9b7a2c9d5a1'),
(35, 'Vina Oktaviani', 'vina21@gmail.com', '$2y$10$Err1iiXwRkLWvLOK4yRek.xFywcPYwNRXtcM6fhCjBy', 'registrant', 'e9b1a2c8d0f5e6d9a4b7f2a3c1'),
(36, 'Wahyu Setiawan', 'wahyu22@gmail.com', '$2y$10$Kx0yHzb6bRtQYzDROvEyheucO.ayKu2toMHQ4yX2.RW', 'registrant', 'a9f4b1c0e7a3b5d6e8f9c1d4a2'),
(37, 'Yoga Prasetyo', 'yoga23@gmail.com', '$2y$10$3r9ZhN7v0sUI66HNFV7q7u9c6Do1VPOm5p.In2GiYeS', 'registrant', 'b3c9a7e8d6c2b4a1d5e0f6a3c9'),
(38, 'Zara Aulia', 'zara24@gmail.com', '$2y$10$9D7xP3GYSxqXhzBWtJ3LGOA4F7A1vAbHo8KQzqHjLFi', 'registrant', 'c8e0b5a9f2d3c1a6e7d4b8f5a9'),
(39, 'Rizky Maulana', 'rizky25@gmail.com', '$2y$10$J7SJPwAEHxéqXXY8HNO4gu1nt3yHgOqHzkXxM4VR36e', 'registrant', 'd0a1f7c5b3e8d2c4a9e6b5f1a8'),
(40, 'Andi Pratama', 'andi40@gmail.com', '$2y$10$Oq3ZpCkQ0zWJrA4m9uW21ePufD.a7w.J8FZkYSj5HkQ4mZrzm9lGO', 'registrant', 'a8f3c1bbd349e12f0c2a44d98ad71c21'),
(41, 'Siti Aisyah', 'aisyah41@gmail.com', '$2y$10$Oq3ZpCkQ0zWJrA4m9uW21ePufD.a7w.J8FZkYSj5HkQ4mZrzm9lGO', 'registrant', '91cb13fe6d8f24a14ea45621aa77df01'),
(42, 'Budi Santoso', 'budi42@gmail.com', '$2y$10$5J8bVrAkc5RGMbOqOD.NX.8PRPnCDAp28I3Arw0gr5oE7wV39g6Ea', 'registrant', 'd4c9213eaa44b722ff8392029e1b471c'),
(43, 'Rina Kurnia', 'rina43@gmail.com', '$2y$10$5J8bVrAkc5RGMbOqOD.NX.8PRPnCDAp28I3Arw0gr5oE7wV39g6Ea', 'registrant', 'be711efac92c64aa33ec2bcb6f120ad1'),
(44, 'Dedi Saputra', 'dedi44@gmail.com', '$2y$10$fVH8e28OQRj9tqiDXs1e1uEVHNX5zbebP1gpLp7gHDnq7zN9y7b9m', 'registrant', '9e3a110ccdf911c312a43dd024eb9182'),
(45, 'Putri Maharani', 'putri45@gmail.com', '$2y$10$fVH8e28OQRj9tqiDXs1e1uEVHNX5zbebP1gpLp7gHDnq7zN9y7b9m', 'registrant', 'f73491ba912f438d6e55e63122ad9834'),
(46, 'Rizky Ramadhan', 'rizky46@gmail.com', '$2y$10$eImiTXuWVxfM37uY4JANjQ==', 'registrant', 'bc22bb2991ffae238aa11771cc99de75'),
(47, 'Nina Oktaviani', 'nina47@gmail.com', '$2y$10$eImiTXuWVxfM37uY4JANjQ==', 'registrant', '74c3aa0ab311d9efc041cbe8ddbb2378'),
(48, 'Agus Setiawan', 'agus48@gmail.com', '$2y$10$KM7z.XVt4Rt7c19d8VUlAO', 'registrant', '285f1ee9fbbc09d822d168d7c145d261'),
(49, 'Lina Permata', 'lina49@gmail.com', '$2y$10$KM7z.XVt4Rt7c19d8VUlAO', 'registrant', '5aeb03ab7d2f8a2111833b8c6efb1df3'),
(50, 'Yusuf Hidayat', 'yusuf50@gmail.com', '$2y$10$XMf93gdFbE8v6YvxYy3YVu', 'registrant', 'c38dfcf07f9a88211b35d581df8df90f'),
(51, 'Maya Anggraini', 'maya51@gmail.com', '$2y$10$XMf93gdFbE8v6YvxYy3YVu', 'registrant', '7d1adce181b0cc9b3fc3caa71ab91fc2'),
(52, 'Fajar Nugroho', 'fajar52@gmail.com', '$2y$10$vI8aWBnW3fIDZ0B6d4FObO', 'registrant', 'fa911be2cf3ca3821df07acbc21827ac'),
(53, 'Sarah Amelia', 'sarah53@gmail.com', '$2y$10$vI8aWBnW3fIDZ0B6d4FObO', 'registrant', '9b13db5eab8291fca2ed00363ad542a1'),
(54, 'Ivan Prakoso', 'ivan54@gmail.com', '$2y$10$yPzN0kkQtQzAdrR7RbFgMu', 'registrant', '2ec5af9c08c345f92233bb12df116fe4'),
(55, 'Tia Rahma', 'tia55@gmail.com', '$2y$10$yPzN0kkQtQzAdrR7RbFgMu', 'registrant', 'e1bd7a129a58eab2216cf9fdada9fd32'),
(56, 'Heri Nugraha', 'heri56@gmail.com', '$2y$10$5RJ2g4M7awsj3ckW3DrHCu', 'registrant', '0d7b6cae33cbf7211b2828a133d6b198'),
(57, 'Wulan Sari', 'wulan57@gmail.com', '$2y$10$5RJ2g4M7awsj3ckW3DrHCu', 'registrant', '6b2fa6a43dfd1191d4b82ee6b8a0b22f'),
(58, 'Bayu Kurniawan', 'bayu58@gmail.com', '$2y$10$GsdUKYz4lwgcJMjaNn8KW.', 'registrant', 'ef1b8ccf9b22de9cd81346b063f0071a'),
(59, 'Aulia Zahra', 'aulia59@gmail.com', '$2y$10$GsdUKYz4lwgcJMjaNn8KW.', 'registrant', '93d7a1cbf2a91dd2f64c9dfb80b3199b'),
(60, 'Dimas Putra', 'dimas60@gmail.com', '$2y$10$Fcd3z73J45hKfUQz5vXB6O', 'registrant', 'a100e8ae2fbb647013ca49fe75e416bb'),
(61, 'Novi Amelia', 'novi61@gmail.com', '$2y$10$Fcd3z73J45hKfUQz5vXB6O', 'registrant', '12bdb431921fc29077cb8ebdd228b0f9'),
(62, 'Akbar Maulana', 'akbar62@gmail.com', '$2y$10$S2B8nKxGzTvbX6jOiUhGHu', 'registrant', 'bd7b371728bdadbf8d584b4bfbad9a11'),
(63, 'Intan Pertiwi', 'intan63@gmail.com', '$2y$10$S2B8nKxGzTvbX6jOiUhGHu', 'registrant', '210d2114cfd02ec6914b9f7928cb15f2'),
(64, 'Randy Wijaya', 'randy64@gmail.com', '$2y$10$nOUIs5kJ7naTuTFkBy1ve.', 'registrant', '31cf19fa1823b703701178424a004f7b'),
(65, 'safarazz', 'fadhilsafarazakma@gmail.com', '$2y$10$TxlT02c.ch5siRmcaG2fj.zf9yq/ms1Gy8fRfZJqnf.EO1MRN54yG', 'registrant', '879f92195ad09dca1d83bf1aa6ad892a18bb4e57b46bfba5346d4b16e0d0a945');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `register`
--
ALTER TABLE `register`
  ADD PRIMARY KEY (`register_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `register`
--
ALTER TABLE `register`
  MODIFY `register_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=91;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=66;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
