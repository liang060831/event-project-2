-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 19, 2026 at 07:12 PM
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
-- Database: `event_project`
--

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `category_id` int(11) NOT NULL,
  `category_name` varchar(100) NOT NULL,
  `slug` varchar(150) NOT NULL,
  `category_image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`category_id`, `category_name`, `slug`, `category_image`, `created_at`) VALUES
(1, 'Wedding', 'wedding', 'Uploads/1778391096_bassmead-manor-barns-confetti-francelli-photography.webp', '2026-05-10 05:31:36'),
(2, 'Team Building', 'team-building', 'Uploads/1778391268_20170804-IMG_1682_-_cropped_9rtJes8.jpg', '2026-05-10 05:34:28'),
(3, 'Concert', 'concert', 'Uploads/1778391370_0x0.webp', '2026-05-10 05:36:10'),
(5, 'Dance', 'dance', 'Uploads/1778567025_joffrey-ballet.jpg', '2026-05-12 06:23:45');

-- --------------------------------------------------------

--
-- Table structure for table `clients`
--

CREATE TABLE `clients` (
  `client_id` int(11) NOT NULL,
  `event_id` int(11) NOT NULL,
  `client_name` varchar(255) NOT NULL,
  `client_logo` varchar(255) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `rating` tinyint(1) DEFAULT 5,
  `review` text DEFAULT NULL,
  `status` enum('active','disabled') DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `clients`
--

INSERT INTO `clients` (`client_id`, `event_id`, `client_name`, `client_logo`, `address`, `rating`, `review`, `status`, `created_at`, `updated_at`) VALUES
(1, 1, 'panasonic malaysia', 'client_6a0367f1efa51.webp', '', 5, '', 'disabled', '2026-05-12 17:48:33', '2026-05-12 17:48:41'),
(2, 2, '100 PLUS', 'client_6a0368076edd3.png', '', 5, '', 'active', '2026-05-12 17:48:55', '2026-05-12 17:48:55'),
(3, 2, 'MILO', 'client_6a0368143c49f.jpg', '', 5, '', 'active', '2026-05-12 17:49:08', '2026-05-12 17:49:08'),
(4, 2, 'MSI MALAYSIA', 'client_6a036827305e5.png', '', 2, '', 'active', '2026-05-12 17:49:27', '2026-05-12 17:49:27'),
(5, 2, 'tealive malaysia', 'client_6a03683b307e8.svg', '', 5, '', 'active', '2026-05-12 17:49:47', '2026-05-12 17:49:47'),
(6, 2, 'coca cola malaysia', 'client_6a03684d3ff8b.png', '', 5, '', 'active', '2026-05-12 17:50:05', '2026-05-12 17:50:11'),
(7, 2, 'Samsung Malaysia', 'client_6a036864c278c.avif', '', 5, '', 'active', '2026-05-12 17:50:28', '2026-05-12 17:50:28'),
(8, 2, 'Republic of Gamers', 'client_6a0368cda8ecb.png', '', 5, '', 'active', '2026-05-12 17:52:13', '2026-05-12 17:52:13'),
(9, 1, 'Vivo', 'client_6a03690c218ea.svg', '', 4, '', 'active', '2026-05-12 17:53:16', '2026-05-12 17:53:16'),
(10, 2, 'Vivo', 'client_6a03691499b10.svg', '', 5, '', 'active', '2026-05-12 17:53:24', '2026-05-12 17:58:23'),
(11, 2, 'Oppo', 'client_6a036953121e6.png', '', 5, '', 'active', '2026-05-12 17:54:10', '2026-05-12 17:54:27'),
(12, 2, 'Toppen', 'client_6a036988b08ea.png', '', 1, '', 'active', '2026-05-12 17:55:20', '2026-05-12 17:55:20'),
(13, 2, 'mid valley southkey', 'client_6a0369a9b1e48.png', '', 5, '', 'active', '2026-05-12 17:55:53', '2026-05-12 17:55:53'),
(14, 2, 'Aeon terbau', 'client_6a0369cb7e0ae.jpg', '', 3, '', 'active', '2026-05-12 17:56:27', '2026-05-12 17:56:27'),
(15, 2, 'Popular bookstore', 'client_6a0369f477f10.png', '', 3, '', 'active', '2026-05-12 17:57:08', '2026-05-12 17:57:08'),
(16, 2, 'Sutera mall', 'client_6a036a2e6fcf2.jpg', '', 4, '', 'active', '2026-05-12 17:58:06', '2026-05-12 17:58:06');

-- --------------------------------------------------------

--
-- Table structure for table `contacts`
--

CREATE TABLE `contacts` (
  `contact_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `platform_name` varchar(100) NOT NULL,
  `icon_image` varchar(255) DEFAULT NULL,
  `link_url` text NOT NULL,
  `status` enum('active','disabled') DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `contacts`
--

INSERT INTO `contacts` (`contact_id`, `user_id`, `platform_name`, `icon_image`, `link_url`, `status`, `created_at`, `updated_at`) VALUES
(1, 4, 'WhatsApp', 'icon_6a04145ef37f3.webp', '0146114319', 'active', '2026-05-13 06:04:14', '2026-05-16 14:46:41'),
(2, 4, 'Google Maps', 'icon_6a04149ce4640.png', '<iframe src=\"https://www.google.com/maps/embed?pb=!4v1779208772894!6m8!1m7!1sCAoSF0NJSE0wb2dLRUlDQWdJQ2M2NnZBaFFF!2m2!1d1.550560031619483!2d103.7852935730678!3f6.278136208188446!4f-9.722002894737543!5f0.7820865974627469\" width=\"600\" height=\"450\" style=\"border:0;\" allowfullscreen=\"\" loading=\"lazy\" referrerpolicy=\"no-referrer-when-downgrade\"></iframe>', 'active', '2026-05-13 06:05:16', '2026-05-19 16:39:45'),
(3, 4, 'WhatsApp', 'icon_6a0414b117bbd.webp', '014-325 6882', 'active', '2026-05-13 06:05:37', '2026-05-19 16:39:05'),
(4, 4, 'Instagram', 'icon_6a041541357e6.png', 'https://www.instagram.com/?utm_source=pwa_homescreen&__pwa=1', 'active', '2026-05-13 06:08:01', '2026-05-13 06:08:03'),
(5, 4, 'Facebook', 'icon_6a04159c504d5.png', 'https://www.facebook.com/sweetieentertainmentmy/', 'active', '2026-05-13 06:09:32', '2026-05-16 14:48:11');

-- --------------------------------------------------------

--
-- Table structure for table `enquiries`
--

CREATE TABLE `enquiries` (
  `enquiry_id` int(11) NOT NULL,
  `event_id` int(11) DEFAULT NULL,
  `customer_name` varchar(255) NOT NULL,
  `customer_phone` varchar(50) NOT NULL,
  `customer_email` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `status` enum('unread','read') DEFAULT 'unread',
  `read_by` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `enquiries`
--

INSERT INTO `enquiries` (`enquiry_id`, `event_id`, `customer_name`, `customer_phone`, `customer_email`, `message`, `status`, `read_by`, `created_at`, `updated_at`) VALUES
(1, NULL, 'ng hongliang', '01137721966', 'hongliang9649@gmail.com', 'held event', 'unread', NULL, '2026-05-13 06:33:04', '2026-05-13 06:33:04');

-- --------------------------------------------------------

--
-- Table structure for table `events`
--

CREATE TABLE `events` (
  `event_id` int(11) NOT NULL,
  `category_id` int(11) DEFAULT NULL,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `short_description` text DEFAULT NULL,
  `full_description` longtext DEFAULT NULL,
  `location` varchar(255) DEFAULT NULL,
  `price` varchar(100) DEFAULT NULL,
  `cover_image` varchar(255) DEFAULT NULL,
  `whatsapp_number` varchar(20) DEFAULT NULL,
  `status` enum('active','inactive') DEFAULT 'active',
  `featured` enum('yes','no') DEFAULT 'no',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `events`
--

INSERT INTO `events` (`event_id`, `category_id`, `title`, `slug`, `short_description`, `full_description`, `location`, `price`, `cover_image`, `whatsapp_number`, `status`, `featured`, `created_at`, `updated_at`) VALUES
(1, 3, 'ONE OK ROCK - DETOX Asia Tour', 'one-ok-rock---detox-asia-tour', 'ONE OK ROCK will return to Malaysia in 2026 with their signature high-energy rock performance and hit songs.', 'From their beginnings in Tokyo’s indie scene to headlining global stadiums, ONE OK ROCK has become a defining name in Japan’s modern rock. Known for electrifying performances and hits like Kanzen Kankaku Dreamer and Heartache, the band combines English and Japanese lyrics with heartfelt storytelling, promising Malaysian fans another high-octane show in 2026.', 'Kuala Lumpur show held at Axiata Arena (renamed Unifi Arena)', 'RM398 to RM798', 'event_6a0171a9cbb02.webp', '01137721966', 'active', 'no', '2026-05-11 06:05:29', '2026-05-11 06:05:42'),
(2, 3, 'Rain Rave Water Music Festival 2026', 'rain-rave-water-music-festival-2026', 'Where rain becomes rhythm.', 'A vibrant three-day urban festival held on the Labour Day long weekend, blending high-energy music with immersive water-themed experiences to transform the city into a dynamic open-air party in celebration of Visit Malaysia 2026.\r\n\r\nFeaturing a mix of international and local DJs, live performances, and multi-sensory ‘rain-inspired’ zones, the festival offers a unique fusion of entertainment, culture, and lifestyle. Visitors can also explore curated food markets, arts and cultural showcases, and interactive experiences that highlight Malaysia’s creative identity.\r\n\r\nPositioned as a major tourism highlight, the event aims to attract both domestic and international visitors while energising Kuala Lumpur’s retail, hospitality, and cultural scene.', 'Kuala Lumpur show held at Axiata Arena (renamed Unifi Arena)', 'FREE', 'event_6a0171e238612.webp', '01137721966', 'active', 'no', '2026-05-11 06:06:26', '2026-05-11 06:06:26'),
(3, 3, 'Star Wars: A New Hope In Concert', 'star-wars-a-new-hope-in-concert', 'Luke Skywalker begins his journey as a hero when he joins allies to rescue Princess Leia and battle the Galactic Empire’s Death Star.', 'Set decades after earlier events in the saga, Star Wars: A New Hope returns to Tatooine, where young Luke Skywalker begins to uncover his destiny after being rescued by the reclusive Jedi Obi-Wan Kenobi while searching for a missing droid. As a galactic civil war intensifies, Luke teams up with Obi-Wan, daring pilot Han Solo, and the droids R2-D2 and C-3PO to save Princess Leia and deliver stolen plans that could defeat the Galactic Empire. Their journey leads to a decisive assault on the Death Star, culminating in a dramatic showdown with the feared Darth Vader.', 'Bukit Bintang, Kuala Lumpur', 'FREE', 'event_6a0172142938b.webp', '01137721966', 'active', 'no', '2026-05-11 06:07:16', '2026-05-19 15:18:30');

-- --------------------------------------------------------

--
-- Table structure for table `services`
--

CREATE TABLE `services` (
  `service_id` int(11) NOT NULL,
  `category_id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `cover_image` varchar(255) DEFAULT NULL,
  `image_1` varchar(255) DEFAULT NULL,
  `image_2` varchar(255) DEFAULT NULL,
  `image_3` varchar(255) DEFAULT NULL,
  `status` enum('active','disabled') DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `services`
--

INSERT INTO `services` (`service_id`, `category_id`, `title`, `description`, `cover_image`, `image_1`, `image_2`, `image_3`, `status`, `created_at`, `updated_at`) VALUES
(1, 5, 'Jazz', 'Jazz dance incorporates ragtime moves such as, Charleston, Lindy hop, and Mambo. It has had a foundational influence on many other dance styles such as hip hop, contemporary, and modern dance. But most of all, Jazz dance is energetic, chessey, and super fun.', 'svc_6a02c8817938b.webp', 'svc_6a02c8817976b.jpeg', 'svc_6a02c88179a4a.jpg', 'svc_6a02c88179da3.webp', 'active', '2026-05-12 06:28:17', '2026-05-12 06:28:17'),
(2, 5, 'Ballet', 'One of Russia’s leading ballet companies, The Russian State Ballet of Siberia is well-known for delivering beautiful and outstanding performances. Providing unique depth and quality, their performances have breath-taking physical ability. Both the corps de ballet and the soloists in these Russian ballet wonders are sure to enchant the entire family.', 'svc_6a02c9abc51a3.jpeg', 'svc_6a02c9c9cdd88.jpeg', 'svc_6a02c9abc54c3.jpeg', 'svc_6a02c9abc573a.jpeg', 'active', '2026-05-12 06:33:15', '2026-05-12 06:54:40');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `role` varchar(50) DEFAULT 'user',
  `gmail` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` varchar(20) DEFAULT 'active'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `role`, `gmail`, `password`, `created_at`, `status`) VALUES
(1, 'boss', 'boss@gmail.com', '$2y$10$qLsRqR9FPxQkwA6Z8PIAE.kXY0.JuR7A3fu5E.fQdeFffnnxvTz.K', '2026-05-08 11:48:49', 'active'),
(2, 'admin', 'hongliang9649@gmail.com', '$2y$10$4BBRorFUHAT9cQ.dlzCIX.DzFaUkqnRURPrxm5.9CS/ARGwKeW8hu', '2026-05-08 13:47:27', 'disabled'),
(4, 'admin', 'VIGARAN@gmail.com', '$2y$10$qLsRqR9FPxQkwA6Z8PIAE.kXY0.JuR7A3fu5E.fQdeFffnnxvTz.K', '2026-05-08 16:10:25', 'active');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`category_id`),
  ADD UNIQUE KEY `category_name` (`category_name`),
  ADD UNIQUE KEY `slug` (`slug`);

--
-- Indexes for table `clients`
--
ALTER TABLE `clients`
  ADD PRIMARY KEY (`client_id`),
  ADD KEY `event_id` (`event_id`);

--
-- Indexes for table `contacts`
--
ALTER TABLE `contacts`
  ADD PRIMARY KEY (`contact_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `enquiries`
--
ALTER TABLE `enquiries`
  ADD PRIMARY KEY (`enquiry_id`),
  ADD KEY `read_by` (`read_by`),
  ADD KEY `event_id` (`event_id`);

--
-- Indexes for table `events`
--
ALTER TABLE `events`
  ADD PRIMARY KEY (`event_id`),
  ADD UNIQUE KEY `slug` (`slug`),
  ADD KEY `category_id` (`category_id`);

--
-- Indexes for table `services`
--
ALTER TABLE `services`
  ADD PRIMARY KEY (`service_id`),
  ADD UNIQUE KEY `unique_title` (`title`),
  ADD KEY `category_id` (`category_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `gmail` (`gmail`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `category_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `clients`
--
ALTER TABLE `clients`
  MODIFY `client_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `contacts`
--
ALTER TABLE `contacts`
  MODIFY `contact_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `enquiries`
--
ALTER TABLE `enquiries`
  MODIFY `enquiry_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `events`
--
ALTER TABLE `events`
  MODIFY `event_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `services`
--
ALTER TABLE `services`
  MODIFY `service_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `clients`
--
ALTER TABLE `clients`
  ADD CONSTRAINT `clients_ibfk_1` FOREIGN KEY (`event_id`) REFERENCES `events` (`event_id`) ON DELETE CASCADE;

--
-- Constraints for table `contacts`
--
ALTER TABLE `contacts`
  ADD CONSTRAINT `contacts_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `enquiries`
--
ALTER TABLE `enquiries`
  ADD CONSTRAINT `enquiries_ibfk_1` FOREIGN KEY (`read_by`) REFERENCES `users` (`user_id`) ON DELETE SET NULL,
  ADD CONSTRAINT `enquiries_ibfk_2` FOREIGN KEY (`event_id`) REFERENCES `events` (`event_id`) ON DELETE SET NULL;

--
-- Constraints for table `events`
--
ALTER TABLE `events`
  ADD CONSTRAINT `events_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`category_id`) ON DELETE SET NULL;

--
-- Constraints for table `services`
--
ALTER TABLE `services`
  ADD CONSTRAINT `services_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`category_id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
