-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 28, 2026 at 10:27 AM
-- Server version: 10.4.27-MariaDB
-- PHP Version: 7.4.33

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_technical_test`
--

-- --------------------------------------------------------

--
-- Table structure for table `beans`
--

CREATE TABLE `beans` (
  `bean_id` int(11) NOT NULL,
  `bean_name` varchar(100) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `price` float DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `beans`
--

INSERT INTO `beans` (`bean_id`, `bean_name`, `description`, `price`) VALUES
(1, 'Cubita', 'Cubita Coffee is sun dried and hand sorted. It originates from an elevation of over 2000 meters in the Andes Mountains of Ecuador, which is located closest to the sun on the Equator. Superb aroma and rich Flavor.', 12),
(2, 'Colombia Supermo', 'This smooth, full-flavored coffee from Colombia boasts a sweet delicate aroma and a rich, balanced flavor. A classic coffee appropriate for any occasion.', 13.5),
(3, 'Pure Kona Fancy', 'Grown on the Big Island of Hawaii, this coffee is known for its tantalizing aroma. This medium bodied brew offers a rich flavor with subtle winery tones.', 15.9),
(4, 'Kenyan', 'The complex coffee from the highlands of East Africa features a winey, full flavor coupled with an intriguing aroma. A delightfully delicate selection for coffee lovers.', 24),
(5, 'Costa Rican', 'Arabicas normally set aside for the demanding Northern European market produce this lively, well-balanced coffee distinguished by its snappy, clean taste.', 12.3),
(6, 'Kona Peaberry', 'Occasionally coffee fruit produces a single, rather than a double, bean. These \"peaberries\" provide all the flavor and aroma of their larger, regular cousins, but in a smaller package.', 10),
(7, 'Sumatra', 'The wonderful cocoa-like finish of this smooth, full-bodied coffee is reminiscent of rich, dark chocolate. Its unique characteristics can only be captured from the rich soils of this isle of Indonesia.', 9.5),
(8, 'Kona Blend', '25% Kona, 25% Sumatra and 50% Colombian. This combination unites the fragrant aroma of Kona with the full body of Sumatra and the dry snap of Colombian.', 12.15),
(9, 'Kona Espresso', 'Some like it dark roasted to give it the smokey, bittersweet tan that espresso drinkers crave.', 13),
(11, 'Italian Roast', 'Roasted in the Southern Italian tradition, this boldly flavored dark roast is a perfect choice for either a hearty cup of drip coffee or a shot of espresso.', 11.9);

-- --------------------------------------------------------

--
-- Table structure for table `daily_bean`
--

CREATE TABLE `daily_bean` (
  `daily_bean_id` int(10) NOT NULL,
  `bean_id` int(10) NOT NULL,
  `sale_price` float DEFAULT 0,
  `promo_date` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `daily_bean`
--

INSERT INTO `daily_bean` (`daily_bean_id`, `bean_id`, `sale_price`, `promo_date`) VALUES
(1, 1, 11, '2026-04-28');

-- --------------------------------------------------------

--
-- Table structure for table `distributor`
--

CREATE TABLE `distributor` (
  `distributor_id` int(10) NOT NULL,
  `distributor_name` varchar(100) DEFAULT NULL,
  `city` varchar(64) DEFAULT NULL,
  `state` varchar(64) DEFAULT NULL,
  `country` varchar(64) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `distributor`
--

INSERT INTO `distributor` (`distributor_id`, `distributor_name`, `city`, `state`, `country`, `phone`, `email`) VALUES
(3, 'Ind Beans', 'South Tangerang', 'Banten', 'Indonesia', '+628558298241', 'indraaadytia@gmail.com'),
(14, 'Beans R Us', 'Brisbane', 'Queensland', 'Australia', '+61712345678', 'contact@beansrus.com'),
(15, 'The Buzz', 'Munich', 'Bavaria', 'Germany', '+498912345678', 'info@thebuzz.de'),
(16, 'Coffee Galore', 'Capelle aan den IJssel', 'South Holland', 'The Netherlands', '+31104587148', 'sslooten@coffeegalore.com'),
(17, 'Perk Plus', 'Salem', 'Oregon', 'United States', '+15031234567', 'hello@perkplus.com'),
(18, 'Café Colombian', 'Hawthorne', 'California', 'United States', '+13105557890', 'contact@cafecolombian.com'),
(19, 'Jumpin Java', 'Sydney', 'New South Wales', 'Australia', '+61298765432', 'support@jumpinjava.com'),
(20, 'Coffee 2000', 'Munich', 'Bavaria', 'Germany', '+498987654321', 'sales@coffee2000.de'),
(21, 'The Whole Bean', 'Alton', 'Hampshire', 'United Kingdom', '+441420123456', 'info@wholebean.co.uk'),
(22, 'Roast Resellers', 'Vancouver', 'British Columbia', 'Canada', '+16045551234', 'contact@roastresellers.ca');

-- --------------------------------------------------------

--
-- Table structure for table `order_list`
--

CREATE TABLE `order_list` (
  `order_id` int(10) NOT NULL,
  `distributor_id` int(10) NOT NULL,
  `bean_id` int(10) NOT NULL,
  `order_date` date NOT NULL,
  `quantity` int(10) NOT NULL,
  `price_at_order` float NOT NULL,
  `total_price` float NOT NULL,
  `notes` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_list`
--

INSERT INTO `order_list` (`order_id`, `distributor_id`, `bean_id`, `order_date`, `quantity`, `price_at_order`, `total_price`, `notes`) VALUES
(1, 16, 2, '2026-04-07', 1, 13.5, 13.5, 'Promo Bean of the Day'),
(2, 14, 3, '2026-04-12', 5, 15.9, 79.5, 'Normal Price'),
(3, 15, 1, '2026-04-20', 50, 11, 550, 'Promo Bean of the Day'),
(4, 16, 3, '2026-04-28', 2, 15.9, 31.8, 'Normal Price'),
(5, 3, 1, '2026-04-28', 11, 11, 121, 'Promo Bean of the Day');

-- --------------------------------------------------------

--
-- Table structure for table `upload`
--

CREATE TABLE `upload` (
  `upload_id` int(10) NOT NULL,
  `title` varchar(100) DEFAULT NULL,
  `file_name` text DEFAULT NULL,
  `author` varchar(100) DEFAULT NULL,
  `upload_time` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `upload`
--

INSERT INTO `upload` (`upload_id`, `title`, `file_name`, `author`, `upload_time`) VALUES
(2, 'Test File', '388db700ffbe899d0787e74a90cf7b44.pdf', 'Indra Adytia', '2026-04-28 08:40:38');

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `user_id` int(10) NOT NULL,
  `username` varchar(10) NOT NULL,
  `name` varchar(100) NOT NULL,
  `password` varchar(128) NOT NULL,
  `level` int(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`user_id`, `username`, `name`, `password`, `level`) VALUES
(1, 'admin', 'Indra Adytia', '$2y$10$VsINSwOUXfRVym4NQ2r7uuC6zlcW5hZOMjXg5e7/zSNKlZ/lQalDe', 1);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `beans`
--
ALTER TABLE `beans`
  ADD PRIMARY KEY (`bean_id`);

--
-- Indexes for table `daily_bean`
--
ALTER TABLE `daily_bean`
  ADD PRIMARY KEY (`daily_bean_id`),
  ADD KEY `fk_bean_id` (`bean_id`);

--
-- Indexes for table `distributor`
--
ALTER TABLE `distributor`
  ADD PRIMARY KEY (`distributor_id`);

--
-- Indexes for table `order_list`
--
ALTER TABLE `order_list`
  ADD PRIMARY KEY (`order_id`),
  ADD KEY `fk_order_distributor` (`distributor_id`),
  ADD KEY `fk_order_bean` (`bean_id`);

--
-- Indexes for table `upload`
--
ALTER TABLE `upload`
  ADD PRIMARY KEY (`upload_id`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`user_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `beans`
--
ALTER TABLE `beans`
  MODIFY `bean_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `daily_bean`
--
ALTER TABLE `daily_bean`
  MODIFY `daily_bean_id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `distributor`
--
ALTER TABLE `distributor`
  MODIFY `distributor_id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `order_list`
--
ALTER TABLE `order_list`
  MODIFY `order_id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `upload`
--
ALTER TABLE `upload`
  MODIFY `upload_id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `user_id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `daily_bean`
--
ALTER TABLE `daily_bean`
  ADD CONSTRAINT `fk_bean_id` FOREIGN KEY (`bean_id`) REFERENCES `beans` (`bean_id`) ON DELETE CASCADE;

--
-- Constraints for table `order_list`
--
ALTER TABLE `order_list`
  ADD CONSTRAINT `fk_order_bean` FOREIGN KEY (`bean_id`) REFERENCES `beans` (`bean_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_order_distributor` FOREIGN KEY (`distributor_id`) REFERENCES `distributor` (`distributor_id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
