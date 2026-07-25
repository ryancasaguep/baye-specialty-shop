-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Jul 10, 2023 at 05:51 AM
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
-- Database: `baye_store`
--

-- --------------------------------------------------------

--
-- Table structure for table `cart`
--

CREATE TABLE `cart` (
  `cartId` int(11) NOT NULL,
  `userId` int(11) NOT NULL,
  `productId` int(11) NOT NULL,
  `userQuantity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `cart`
--

INSERT INTO `cart` (`cartId`, `userId`, `productId`, `userQuantity`) VALUES
(83, 7, 5, 5),
(99, 3, 5, 1);

-- --------------------------------------------------------

--
-- Table structure for table `main_category`
--

CREATE TABLE `main_category` (
  `main_category_id` int(11) NOT NULL,
  `main_category_img` varchar(255) NOT NULL,
  `main_category_name` varchar(255) NOT NULL,
  `subTitle` varchar(255) NOT NULL,
  `timestamp` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `main_category`
--

INSERT INTO `main_category` (`main_category_id`, `main_category_img`, `main_category_name`, `subTitle`, `timestamp`) VALUES
(1, 'skin-care-hero.png', 'Skincare', 'Cleansers, moisturizers, treatments and more.', '2023-07-09 01:25:17'),
(2, 'makeup-hero.png', 'Makeup', 'Beauty products for your face, lips, eyes and body.', '2023-07-09 01:25:57'),
(3, 'bath-body-hero.png', 'Bath & Body', 'Bath, body, sun and self-care.', '2023-07-09 01:26:41'),
(4, 'hair-hero.png', 'Hair', 'Haircare Essentials for Healthy, Beautiful Hair', '2023-07-09 01:28:45'),
(5, 'fragrance-hero.png', 'Fragrance', 'Captivating Scents for Every Occasion', '2023-07-09 01:54:04');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `orderId` int(11) NOT NULL,
  `userId` int(11) NOT NULL,
  `productId` int(11) NOT NULL,
  `orderQty` int(11) NOT NULL,
  `orderPrice` int(11) NOT NULL,
  `timestamp` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `isChecked` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `product`
--

CREATE TABLE `product` (
  `productId` int(11) NOT NULL,
  `productName` varchar(255) NOT NULL,
  `productBrand` varchar(255) NOT NULL,
  `productKeyword` varchar(255) NOT NULL,
  `main_category_id` int(11) NOT NULL,
  `sub_category_id` int(11) NOT NULL,
  `productPrice` int(255) NOT NULL,
  `productQty` int(11) NOT NULL DEFAULT 0,
  `isHide` tinyint(1) NOT NULL DEFAULT 0,
  `productImage` varchar(255) NOT NULL,
  `timestamp` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `product`
--

INSERT INTO `product` (`productId`, `productName`, `productBrand`, `productKeyword`, `main_category_id`, `sub_category_id`, `productPrice`, `productQty`, `isHide`, `productImage`, `timestamp`) VALUES
(1, 'Bija Trouble Facial Foam', 'Innisfree', 'Innisfree, BIja Trouble Facial Foam, Skincare, Facial Washes', 1, 1, 8500, 0, 0, 'Innisfree_Bija_Trouble_Facial_Foam_1.webp', '2023-07-05 14:03:19'),
(2, 'Clear Face Foaming Wash', 'Sebamed', 'Sebamed, Clear Face Foaming Wash', 1, 1, 679, 47, 0, 'Sebamed-Clear-Face-Cleansing-Foam.webp', '2023-07-10 03:43:03'),
(3, 'Moisturizing Cream Normal To Dry Skin', 'Cerave', 'Cerave, Moisturizing Cream Normal To Dry Skin, Skincare, Facial Moisturizing', 1, 2, 899, 0, 0, 'Cerave_Moisturizing_Cream_for_Normal_to_Dry_Skin_(56ml).jpg', '2023-06-27 05:01:45'),
(4, 'Body Oil Argan', 'Agrado', 'Body Oil Argan,  Agrado, Bath & Body, Body Moisturizers & Balms', 3, 20, 450, 0, 0, 'RE_Body-Oil-Argan.jpg', '2023-06-28 00:43:42'),
(5, 'Aqua Moisturizer Whitening Vita', 'IWHITE KOREA', 'Aqua Moisturizer Whitening Vita, Aqua Moisturizer Whitening Vita, Skincare, Facial Mouisturizers', 1, 1, 900, 15, 0, '16.webp', '2023-07-10 03:43:17'),
(7, 'Aloe Hair Treatment ', 'Aloderma', 'HAIR TREATMENTS', 4, 15, 295, 0, 0, 'open-uri20220527-12-bkvgcx.webp', '2023-06-28 00:37:46'),
(8, 'Fundamental Nourishing Eye Butter', 'Dear Klairs', 'Fundamental Nourishing Eye Butter,Dear Klairs', 1, 9, 1230, 0, 0, '1.webp', '2023-06-27 05:01:45'),
(9, 'Madagascar Centella Tone Brightening Cleansing Gel Foam', 'SKIN1004', 'Madagascar Centella Tone Brightening Cleansing Gel Foam, SKIN1004, Facial Washes, Skincare', 1, 8, 595, 0, 0, 'Madagascar_Centella_Tone_Brightening_Cleansing_Gel_Foam.webp', '2023-06-27 05:01:45'),
(10, 'Hydrabio Tonique', 'BIODERMA', 'BIODERMA, Toners', 1, 3, 1388, 0, 0, 'Hydrabio-Toner.webp', '2023-06-27 05:01:45'),
(11, 'Jeju Cherry Blossom Tone-up Cream', 'Innisfree', 'Face, Makeup, ', 2, 11, 1300, 0, 0, 'Innisfree_Jeju_Cherry_Blossom_Tone-up_Cream.webp', '2023-06-25 12:48:38'),
(12, 'Huile Prodigieuse Beauty Dry Oil ', 'NUXE Paris', 'Facial Oil', 1, 10, 1200, 0, 0, 'Nuxe-Paris-Huile-Prodigieuse-100ml-1.webp', '2023-06-27 05:01:45'),
(13, 'NIVEA Sun Protect & Refresh Lotion SPF 50', 'Nivea', 'Sunscreee, Bath & Body, Body Care ', 3, 12, 275, 50, 0, 'NIVEA-Sun-Protect-Refresh-Lotion-SPF50-75ml.webp', '2023-07-09 00:38:10'),
(14, 'Nuud Carefree ', 'Nuud', 'Dedorants', 3, 13, 700, 0, 0, 'Deodorants.webp', '2023-06-26 02:34:19'),
(16, 'Avocado Cleansing Cream', 'BIOAQUA', 'CLEASING OILS', 1, 4, 399, 0, 0, 'bioaqua_avocado_cleansing_cream_1.webp', '2023-06-27 05:01:45'),
(17, 'LUNA Mini 3 Deep Cleansing Device In Fuchsia', 'FOREO', 'LUNA Mini 3 Deep Cleansing Device ', 1, 6, 5990, 0, 0, 'open-uri20220729-11-1cdv9jn.webp', '2023-06-27 05:01:45'),
(18, 'Green Tea Mist', 'Innisfree', 'Innisfree, SKINCARE, Green Tea Mist', 1, 7, 690, 0, 0, 'Innisfree_Green_Tea_Mist_(150ml).webp', '2023-06-27 05:01:45'),
(19, 'Water Sleeping Mask', 'Laneige', 'Laneige, Skincare, Serums & Treatments', 1, 5, 1700, 0, 0, 'Water-Sleeping-Mask-EX-.webp', '2023-06-27 05:01:45'),
(20, 'Celeteque Hydration Facial Wash', 'CELETEQUE DERMOSCIENCE', 'Skincare, Facial Washes', 1, 1, 299, 0, 0, 'Hydration-Facial-Wash-100ml-Front-copy.webp', '2023-06-27 05:01:45'),
(21, 'Essensu Harajuku Mandarin Radiance', 'Essensu ', 'Facial Washes, Essensu ', 1, 1, 350, 0, 0, 'Essensu_Harajuku_Mandarin_Radiance_Facial_Wash_100ML.webp', '2023-06-27 05:01:45'),
(22, 'Polo Eau De Parfum', 'Ralph Lauren', 'Fragrance Men', 5, 17, 25000, 0, 0, '2021288.webp', '2023-06-27 06:43:02'),
(23, 'silk perfume', 'balmain hair couture', 'hair spray', 4, 16, 2800, 0, 0, 'BALMAIN_Silk_Perfume.webp', '2023-06-27 23:55:18'),
(24, 'Uomo Born in Roma Intense Eau de Parfum', 'valentino', 'fragrance men', 5, 17, 25300, 0, 0, '2607926.webp', '2023-06-28 05:44:33'),
(25, 'NIVEA Body White & Repair UV Body Lotion', 'Nivea', 'Nivea, Bath & Body, Body Moisturizers & Balms', 3, 20, 300, 40, 0, 'NIVEA_Body_White___Repair_UV_Body_Lotion_250ml.webp', '2023-07-09 00:34:02'),
(26, 'Aveeno Daily Moisturizing Body Wash ', 'AVEENO', 'AVEENO,BODY CARE', 3, 23, 543, 20, 0, 'RE_1-_-Aveeno-Daily-Moisturizing-Body-Wash-354ml.webp', '2023-07-09 00:32:18'),
(27, 'COCO MADEMOISELLE Eau De Parfum Spray', 'Chanel', 'Women Fragrance', 5, 18, 30000, 0, 0, '2055113.webp', '2023-06-28 05:37:09'),
(28, 'Nature FraÃ®cheur - Lavander', 'Cadentia', 'Cologne', 5, 24, 539, 0, 0, 'RE_Nature-Fracheur---Lavander-(500ml).webp', '2023-06-28 05:43:18'),
(29, 'Eros Eau De Toilette', 'Versace', 'Fragrance Men', 5, 17, 25000, 0, 0, '2265447.webp', '2023-06-28 07:39:24'),
(30, 'Midnight Blue Calming Cream', 'Dear Klairs', 'Dear Klairs, Midnight Blue Calming Cream, Facial Mouisturizers', 1, 2, 1620, 20, 0, '1 (1).webp', '2023-07-04 12:25:17'),
(32, 'Foundation CrÃ©me', 'Bys', 'Face, Makeup, Foundation', 2, 14, 500, 20, 0, 'RE_0604.webp', '2023-07-08 23:43:35');

-- --------------------------------------------------------

--
-- Table structure for table `sub_category`
--

CREATE TABLE `sub_category` (
  `sub_category_id` int(11) NOT NULL,
  `main_category_id` int(11) NOT NULL,
  `sub_category_name` varchar(255) NOT NULL,
  `timestamp` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `sub_category`
--

INSERT INTO `sub_category` (`sub_category_id`, `main_category_id`, `sub_category_name`, `timestamp`) VALUES
(1, 1, 'facial washes', '2023-07-08 12:40:30'),
(2, 1, 'Facial Moisturizers ', '2023-07-08 12:40:30'),
(3, 1, 'cleansers & toners', '2023-07-08 12:40:30'),
(4, 1, 'Cleansing Oils & Balms', '2023-07-08 12:40:30'),
(5, 1, 'Serums & Treatments', '2023-07-08 12:40:30'),
(6, 1, 'Cleansing Tools', '2023-07-08 12:40:30'),
(7, 1, 'Face Mists', '2023-07-08 12:40:30'),
(8, 1, 'Night Creams', '2023-07-08 12:40:30'),
(9, 1, 'Eye Treatments', '2023-07-08 12:40:30'),
(10, 1, 'Facial Oils', '2023-07-08 12:40:30'),
(11, 2, 'Face', '2023-07-08 12:40:30'),
(12, 3, 'Sun Care', '2023-07-08 12:40:30'),
(13, 3, 'Deodorants', '2023-07-08 12:40:30'),
(14, 2, 'Foundation', '2023-07-08 12:40:30'),
(15, 4, 'Hair Treatments', '2023-07-08 12:40:30'),
(16, 4, 'Hair Spray', '2023-07-08 12:40:30'),
(17, 5, 'Men Fragrance', '2023-07-08 12:40:30'),
(18, 5, 'Women Fragrance', '2023-07-08 12:40:30'),
(20, 3, 'Body Moisturizers & Balms', '2023-07-08 12:40:30'),
(21, 3, 'Body Cleansers', '2023-07-08 12:40:30'),
(22, 3, 'Underarm Whitening', '2023-07-08 12:40:30'),
(23, 3, 'Body Care', '2023-07-08 12:40:30'),
(24, 5, 'Cologne', '2023-07-08 12:40:30'),
(25, 1, 'Face Mask', '2023-07-08 23:35:16');

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `userId` int(11) NOT NULL,
  `firstName` varchar(255) NOT NULL,
  `surName` varchar(255) NOT NULL,
  `userEmail` varchar(255) NOT NULL,
  `userPassword` varchar(255) NOT NULL,
  `userAddress` varchar(255) NOT NULL,
  `city` varchar(255) NOT NULL,
  `zipcode` varchar(255) NOT NULL,
  `contact` varchar(50) NOT NULL,
  `timestamp` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`userId`, `firstName`, `surName`, `userEmail`, `userPassword`, `userAddress`, `city`, `zipcode`, `contact`, `timestamp`) VALUES
(1, 'admin', 'admin', 'admin@gmail.com', '0192023a7bbd73250516f069df18b500', '', '', '', '', '2023-07-10 02:47:39'),
(2, 'ye', 'west', 'ye@gmail.com', '00c66f1a036bd8f9cb709cb8d925d3d9', 'blk 31 lot 49 one ynares village', 'baras rizal', '18692', '09353517620', '2023-07-10 03:38:08'),
(3, 'ryan', 'casaguep', 'ryancasaguep17@gmail.com', '731a58830959369de78aac2501c6021a', 'tanginamo minard', 'antips city', '189', '0912312', '2023-06-30 11:07:29'),
(4, 'kendrick', 'lamar', 'kendrick@gmail.com', '129f6fb0661a508384f83f9ca56a2bf1', 'earth ', 'dito', '123', '09353517620', '2023-06-24 04:07:51'),
(5, 'posty', 'malone', 'posty@gmail.com', 'ae061adbd5e09c1e05258db6f8b2e52e', 'Cottonwood Heights', 'utah', '80407', '10911123', '2023-06-24 16:45:13'),
(6, 'ronnie', 'fieg', 'fieg@gmail.com', '96232b77fb974a8d8aff7a8a86f36b71', 'earth', 'uanndssa', '343', '', '2023-06-22 22:37:34'),
(7, 'juice', 'world', 'juicewrld@gmail.com', '57f7e96f370e04546066ee921424c760', '20 Ingram Street. Queens', 'New York City', '11106', '42', '2023-06-24 15:25:43'),
(9, 'drake', 'drizzy', 'drake@gmail.com', '3ac75a6d60271efab41eb1747d172619', '', '', '', '', '2023-07-09 12:57:22');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cart`
--
ALTER TABLE `cart`
  ADD PRIMARY KEY (`cartId`);

--
-- Indexes for table `main_category`
--
ALTER TABLE `main_category`
  ADD PRIMARY KEY (`main_category_id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`orderId`),
  ADD KEY `userId` (`userId`),
  ADD KEY `productId` (`productId`);

--
-- Indexes for table `product`
--
ALTER TABLE `product`
  ADD PRIMARY KEY (`productId`),
  ADD KEY `main_category_id` (`main_category_id`),
  ADD KEY `sub_category_id` (`sub_category_id`);

--
-- Indexes for table `sub_category`
--
ALTER TABLE `sub_category`
  ADD PRIMARY KEY (`sub_category_id`),
  ADD KEY `main_category_id` (`main_category_id`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`userId`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `cart`
--
ALTER TABLE `cart`
  MODIFY `cartId` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=103;

--
-- AUTO_INCREMENT for table `main_category`
--
ALTER TABLE `main_category`
  MODIFY `main_category_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `orderId` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=46;

--
-- AUTO_INCREMENT for table `product`
--
ALTER TABLE `product`
  MODIFY `productId` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- AUTO_INCREMENT for table `sub_category`
--
ALTER TABLE `sub_category`
  MODIFY `sub_category_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `userId` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `product`
--
ALTER TABLE `product`
  ADD CONSTRAINT `product_ibfk_1` FOREIGN KEY (`main_category_id`) REFERENCES `main_category` (`main_category_id`),
  ADD CONSTRAINT `product_ibfk_2` FOREIGN KEY (`sub_category_id`) REFERENCES `sub_category` (`sub_category_id`);

--
-- Constraints for table `sub_category`
--
ALTER TABLE `sub_category`
  ADD CONSTRAINT `sub_category_ibfk_1` FOREIGN KEY (`main_category_id`) REFERENCES `main_category` (`main_category_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
