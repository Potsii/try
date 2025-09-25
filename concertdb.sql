-- MovieMax Seat Reservation System Database Schema
-- Updated for seat reservation functionality

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

-- Database: `moviedb`
CREATE DATABASE IF NOT EXISTS `moviedb` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `moviedb`;

-- Table structure for table `admin`
CREATE TABLE `admin` (
  `adminID` int NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `username` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for table `admin`
INSERT INTO `admin` (`adminID`, `email`, `username`, `password`) VALUES
(1, 'admin123', 'admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');

-- Table structure for table `customer`
CREATE TABLE `customer` (
  `customerID` int NOT NULL,
  `customerName` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `username` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for table `customer`
INSERT INTO `customer` (`customerID`, `customerName`, `email`, `username`, `password`) VALUES
(1, 'John Doe', 'john@example.com', 'johndoe', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'),
(2, 'Jane Smith', 'jane@example.com', 'janesmith', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');

-- Table structure for table `genre`
CREATE TABLE `genre` (
  `genreID` int NOT NULL,
  `genreName` varchar(255) COLLATE utf8mb4_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for table `genre`
INSERT INTO `genre` (`genreID`, `genreName`) VALUES
(1, 'Action'),
(2, 'Adventure'),
(3, 'Comedy'),
(4, 'Drama'),
(5, 'Horror'),
(6, 'Romance'),
(7, 'Sci-Fi'),
(8, 'Thriller'),
(9, 'Animation'),
(10, 'Documentary'),
(11, 'Fantasy'),
(12, 'Mystery');

-- Table structure for table `cinema`
CREATE TABLE `cinema` (
  `cinemaID` int NOT NULL,
  `cinemaName` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `location` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `address` varchar(500) COLLATE utf8mb4_general_ci NOT NULL,
  `capacity` int NOT NULL DEFAULT 100,
  `layoutConfig` text COLLATE utf8mb4_general_ci COMMENT 'JSON configuration for seat layout'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for table `cinema`
INSERT INTO `cinema` (`cinemaID`, `cinemaName`, `location`, `address`, `capacity`, `layoutConfig`) VALUES
(1, 'AMC Empire 25', 'New York', '234 W 42nd St, New York, NY 10036', 150, '{"rows": 10, "seatsPerRow": 15, "premiumRows": [8,9,10], "vipRows": [9,10]}'),
(2, 'Regal Cinemas', 'Los Angeles', '1000 W Olympic Blvd, Los Angeles, CA 90015', 120, '{"rows": 8, "seatsPerRow": 15, "premiumRows": [7,8], "vipRows": [8]}'),
(3, 'Cinemark', 'Chicago', '322 E Illinois St, Chicago, IL 60611', 100, '{"rows": 8, "seatsPerRow": 12, "premiumRows": [7,8], "vipRows": [8]}'),
(4, 'Alamo Drafthouse', 'Austin', '1120 S Lamar Blvd, Austin, TX 78704', 80, '{"rows": 6, "seatsPerRow": 13, "premiumRows": [5,6], "vipRows": [6]}'),
(5, 'Landmark Theatres', 'San Francisco', '429 Castro St, San Francisco, CA 94114', 90, '{"rows": 7, "seatsPerRow": 13, "premiumRows": [6,7], "vipRows": [7]}'),
(6, 'ArcLight Cinemas', 'Hollywood', '6360 W Sunset Blvd, Los Angeles, CA 90028', 110, '{"rows": 8, "seatsPerRow": 14, "premiumRows": [7,8], "vipRows": [8]}'),
(7, 'IFC Center', 'New York', '323 6th Ave, New York, NY 10014', 60, '{"rows": 5, "seatsPerRow": 12, "premiumRows": [4,5], "vipRows": [5]}');

-- Table structure for table `movie`
CREATE TABLE `movie` (
  `movieID` int NOT NULL,
  `movieName` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `releaseDate` date NOT NULL,
  `cinemaID` int NOT NULL,
  `description` varchar(300) COLLATE utf8mb4_general_ci NOT NULL,
  `movieImg` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `duration` int NOT NULL,
  `rating` varchar(10) COLLATE utf8mb4_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for table `movie`
INSERT INTO `movie` (`movieID`, `movieName`, `releaseDate`, `cinemaID`, `description`, `movieImg`, `duration`, `rating`) VALUES
(1, 'Avengers: Endgame', '2019-04-26', 1, 'The Avengers must reunite and assemble again to reverse Thanos actions and restore balance to the universe.', 'avengers.jpg', 181, 'PG-13'),
(2, 'Spider-Man: No Way Home', '2021-12-17', 2, 'With Spider-Man identity now revealed, Peter asks Doctor Strange for help. When a spell goes wrong, dangerous foes from other worlds start to appear.', 'spiderman.jpg', 148, 'PG-13'),
(3, 'The Batman', '2022-03-04', 3, 'In his second year of fighting crime, Batman uncovers corruption in Gotham City that connects to his own family while facing a serial killer known as the Riddler.', 'batman.jpg', 176, 'PG-13'),
(4, 'Black Panther: Wakanda Forever', '2022-11-11', 4, 'The people of Wakanda fight to protect their home from intervening world powers as they mourn the death of King TChalla.', 'blackpanther.jpg', 161, 'PG-13'),
(5, 'Top Gun: Maverick', '2022-05-27', 5, 'After thirty years, Maverick is still pushing the envelope as a top naval aviator, but must confront ghosts of his past when he leads TOP GUNs elite graduates on a mission.', 'topgun.jpg', 130, 'PG-13'),
(6, 'Jurassic World: Dominion', '2022-06-10', 6, 'Four years after Isla Nublar was destroyed, dinosaurs now live and hunt alongside humans all over the world.', 'jurassic.jpg', 146, 'PG-13'),
(7, 'Minions: The Rise of Gru', '2022-07-01', 7, 'The untold story of one twelve-year-olds dream to become the worlds greatest supervillain.', 'minions.jpg', 87, 'PG'),
(8, 'Lightyear', '2022-06-17', 1, 'While spending years attempting to return home, marooned Space Ranger Buzz Lightyear encounters an army of ruthless robots commanded by Zurg who are attempting to steal his fuel source.', 'lightyear.jpg', 105, 'PG'),
(9, 'Doctor Strange: Multiverse of Madness', '2022-05-06', 2, 'Doctor Strange teams up with a mysterious teenage girl from his dreams who can travel across multiverses, to battle multiple threats.', 'doctorstrange.jpg', 126, 'PG-13'),
(10, 'Thor: Love and Thunder', '2022-07-08', 3, 'Thor enlists the help of Valkyrie, Korg and ex-girlfriend Jane Foster to fight Gorr the God Butcher, who intends to make the gods extinct.', 'thor.jpg', 119, 'PG-13'),
(11, 'Black Adam', '2022-10-21', 4, 'Nearly 5,000 years after he was bestowed with the almighty powers of the Egyptian gods and imprisoned just as quickly Black Adam is freed from his earthly tomb.', 'blackadam.jpg', 125, 'PG-13'),
(12, 'Avatar: The Way of Water', '2022-12-16', 5, 'Jake Sully lives with his newfound family formed on the extrasolar moon Pandora. Once a familiar threat returns to finish what was previously started.', 'avatar.jpg', 192, 'PG-13');

-- Table structure for table `showtimes`
CREATE TABLE `showtimes` (
  `showtimeID` int NOT NULL,
  `movieID` int NOT NULL,
  `cinemaID` int NOT NULL,
  `showtimeDate` date NOT NULL,
  `showtimeTime` time NOT NULL,
  `ticketPriceRegular` decimal(10,2) NOT NULL DEFAULT 12.00,
  `ticketPricePremium` decimal(10,2) NOT NULL DEFAULT 18.00,
  `ticketPriceVIP` decimal(10,2) NOT NULL DEFAULT 25.00,
  `status` enum('Active','Inactive') NOT NULL DEFAULT 'Active'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for table `showtimes`
INSERT INTO `showtimes` (`showtimeID`, `movieID`, `cinemaID`, `showtimeDate`, `showtimeTime`, `ticketPriceRegular`, `ticketPricePremium`, `ticketPriceVIP`, `status`) VALUES
(1, 1, 1, '2024-01-15', '10:00:00', 12.00, 18.00, 25.00, 'Active'),
(2, 1, 1, '2024-01-15', '13:30:00', 12.00, 18.00, 25.00, 'Active'),
(3, 1, 1, '2024-01-15', '17:00:00', 12.00, 18.00, 25.00, 'Active'),
(4, 2, 2, '2024-01-15', '11:00:00', 12.00, 18.00, 25.00, 'Active'),
(5, 2, 2, '2024-01-15', '14:30:00', 12.00, 18.00, 25.00, 'Active'),
(6, 3, 3, '2024-01-15', '12:00:00', 12.00, 18.00, 25.00, 'Active'),
(7, 3, 3, '2024-01-15', '15:30:00', 12.00, 18.00, 25.00, 'Active'),
(8, 4, 4, '2024-01-15', '13:00:00', 12.00, 18.00, 25.00, 'Active'),
(9, 5, 5, '2024-01-15', '14:00:00', 12.00, 18.00, 25.00, 'Active'),
(10, 6, 6, '2024-01-15', '16:00:00', 12.00, 18.00, 25.00, 'Active');

-- Table structure for table `seats`
CREATE TABLE `seats` (
  `seatID` int NOT NULL,
  `cinemaID` int NOT NULL,
  `seatRow` varchar(5) COLLATE utf8mb4_general_ci NOT NULL,
  `seatNumber` int NOT NULL,
  `seatType` enum('Regular','Premium','VIP') NOT NULL DEFAULT 'Regular'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for table `seats` (Sample for Cinema 1 - 150 seats)
INSERT INTO `seats` (`seatID`, `cinemaID`, `seatRow`, `seatNumber`, `seatType`) VALUES
-- Cinema 1 - Rows A-G (Regular seats)
(1, 1, 'A', 1, 'Regular'), (2, 1, 'A', 2, 'Regular'), (3, 1, 'A', 3, 'Regular'), (4, 1, 'A', 4, 'Regular'), (5, 1, 'A', 5, 'Regular'),
(6, 1, 'A', 6, 'Regular'), (7, 1, 'A', 7, 'Regular'), (8, 1, 'A', 8, 'Regular'), (9, 1, 'A', 9, 'Regular'), (10, 1, 'A', 10, 'Regular'),
(11, 1, 'A', 11, 'Regular'), (12, 1, 'A', 12, 'Regular'), (13, 1, 'A', 13, 'Regular'), (14, 1, 'A', 14, 'Regular'), (15, 1, 'A', 15, 'Regular'),
(16, 1, 'B', 1, 'Regular'), (17, 1, 'B', 2, 'Regular'), (18, 1, 'B', 3, 'Regular'), (19, 1, 'B', 4, 'Regular'), (20, 1, 'B', 5, 'Regular'),
(21, 1, 'B', 6, 'Regular'), (22, 1, 'B', 7, 'Regular'), (23, 1, 'B', 8, 'Regular'), (24, 1, 'B', 9, 'Regular'), (25, 1, 'B', 10, 'Regular'),
(26, 1, 'B', 11, 'Regular'), (27, 1, 'B', 12, 'Regular'), (28, 1, 'B', 13, 'Regular'), (29, 1, 'B', 14, 'Regular'), (30, 1, 'B', 15, 'Regular'),
-- Continue with more rows...
(105, 1, 'G', 15, 'Regular'),
-- Cinema 1 - Rows H-J (Premium seats)
(106, 1, 'H', 1, 'Premium'), (107, 1, 'H', 2, 'Premium'), (108, 1, 'H', 3, 'Premium'), (109, 1, 'H', 4, 'Premium'), (110, 1, 'H', 5, 'Premium'),
(111, 1, 'H', 6, 'Premium'), (112, 1, 'H', 7, 'Premium'), (113, 1, 'H', 8, 'Premium'), (114, 1, 'H', 9, 'Premium'), (115, 1, 'H', 10, 'Premium'),
(116, 1, 'H', 11, 'Premium'), (117, 1, 'H', 12, 'Premium'), (118, 1, 'H', 13, 'Premium'), (119, 1, 'H', 14, 'Premium'), (120, 1, 'H', 15, 'Premium'),
(121, 1, 'I', 1, 'Premium'), (122, 1, 'I', 2, 'Premium'), (123, 1, 'I', 3, 'Premium'), (124, 1, 'I', 4, 'Premium'), (125, 1, 'I', 5, 'Premium'),
(126, 1, 'I', 6, 'Premium'), (127, 1, 'I', 7, 'Premium'), (128, 1, 'I', 8, 'Premium'), (129, 1, 'I', 9, 'Premium'), (130, 1, 'I', 10, 'Premium'),
(131, 1, 'I', 11, 'Premium'), (132, 1, 'I', 12, 'Premium'), (133, 1, 'I', 13, 'Premium'), (134, 1, 'I', 14, 'Premium'), (135, 1, 'I', 15, 'Premium'),
-- Cinema 1 - Row J (VIP seats)
(136, 1, 'J', 1, 'VIP'), (137, 1, 'J', 2, 'VIP'), (138, 1, 'J', 3, 'VIP'), (139, 1, 'J', 4, 'VIP'), (140, 1, 'J', 5, 'VIP'),
(141, 1, 'J', 6, 'VIP'), (142, 1, 'J', 7, 'VIP'), (143, 1, 'J', 8, 'VIP'), (144, 1, 'J', 9, 'VIP'), (145, 1, 'J', 10, 'VIP'),
(146, 1, 'J', 11, 'VIP'), (147, 1, 'J', 12, 'VIP'), (148, 1, 'J', 13, 'VIP'), (149, 1, 'J', 14, 'VIP'), (150, 1, 'J', 15, 'VIP');

-- Table structure for table `reservations`
CREATE TABLE `reservations` (
  `reservationID` int NOT NULL,
  `customerID` int NOT NULL,
  `showtimeID` int NOT NULL,
  `seatID` int NOT NULL,
  `reservationTime` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `status` enum('Pending','Confirmed','Cancelled') NOT NULL DEFAULT 'Pending',
  `pricePaid` decimal(10,2) NOT NULL,
  `orderID` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Table structure for table `customer_order`
CREATE TABLE `customer_order` (
  `orderID` int NOT NULL,
  `customerID` int NOT NULL,
  `showtimeID` int NOT NULL,
  `totalAmount` decimal(10,2) NOT NULL,
  `deliveryAddress` varchar(500) COLLATE utf8mb4_general_ci NOT NULL,
  `DeliveryEmailAddress` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `ordertime` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Table structure for table `blogs`
CREATE TABLE `blogs` (
  `blogID` int NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `content` text COLLATE utf8mb4_general_ci NOT NULL,
  `author` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `date` date NOT NULL,
  `category` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `image` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for table `blogs`
INSERT INTO `blogs` (`blogID`, `title`, `content`, `author`, `date`, `category`, `image`) VALUES
(1, 'The Future of Cinema', 'Exploring how technology is changing the movie-going experience...', 'MovieMax Admin', '2024-01-10', 'Technology', 'cinema-future.jpg'),
(2, 'Best Movies of 2024', 'A comprehensive review of the most anticipated films...', 'MovieMax Admin', '2024-01-12', 'Reviews', 'best-movies-2024.jpg');

-- Table structure for table `comments`
CREATE TABLE `comments` (
  `commentID` int NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `subject` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `message` text COLLATE utf8mb4_general_ci NOT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Indexes for dumped tables
ALTER TABLE `admin`
  ADD PRIMARY KEY (`adminID`);

ALTER TABLE `customer`
  ADD PRIMARY KEY (`customerID`);

ALTER TABLE `genre`
  ADD PRIMARY KEY (`genreID`);

ALTER TABLE `cinema`
  ADD PRIMARY KEY (`cinemaID`);

ALTER TABLE `movie`
  ADD PRIMARY KEY (`movieID`),
  ADD KEY `cinemaID` (`cinemaID`);

ALTER TABLE `showtimes`
  ADD PRIMARY KEY (`showtimeID`),
  ADD KEY `movieID` (`movieID`),
  ADD KEY `cinemaID` (`cinemaID`);

ALTER TABLE `seats`
  ADD PRIMARY KEY (`seatID`),
  ADD KEY `cinemaID` (`cinemaID`);

ALTER TABLE `reservations`
  ADD PRIMARY KEY (`reservationID`),
  ADD KEY `customerID` (`customerID`),
  ADD KEY `showtimeID` (`showtimeID`),
  ADD KEY `seatID` (`seatID`),
  ADD KEY `orderID` (`orderID`);

ALTER TABLE `customer_order`
  ADD PRIMARY KEY (`orderID`),
  ADD KEY `customerID` (`customerID`),
  ADD KEY `showtimeID` (`showtimeID`);

ALTER TABLE `blogs`
  ADD PRIMARY KEY (`blogID`);

ALTER TABLE `comments`
  ADD PRIMARY KEY (`commentID`);

-- AUTO_INCREMENT for dumped tables
ALTER TABLE `admin`
  MODIFY `adminID` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

ALTER TABLE `customer`
  MODIFY `customerID` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

ALTER TABLE `genre`
  MODIFY `genreID` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

ALTER TABLE `cinema`
  MODIFY `cinemaID` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

ALTER TABLE `movie`
  MODIFY `movieID` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

ALTER TABLE `showtimes`
  MODIFY `showtimeID` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

ALTER TABLE `seats`
  MODIFY `seatID` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=151;

ALTER TABLE `reservations`
  MODIFY `reservationID` int NOT NULL AUTO_INCREMENT;

ALTER TABLE `customer_order`
  MODIFY `orderID` int NOT NULL AUTO_INCREMENT;

ALTER TABLE `blogs`
  MODIFY `blogID` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

ALTER TABLE `comments`
  MODIFY `commentID` int NOT NULL AUTO_INCREMENT;

-- Constraints for dumped tables
ALTER TABLE `movie`
  ADD CONSTRAINT `movie_ibfk_1` FOREIGN KEY (`cinemaID`) REFERENCES `cinema` (`cinemaID`);

ALTER TABLE `showtimes`
  ADD CONSTRAINT `showtimes_ibfk_1` FOREIGN KEY (`movieID`) REFERENCES `movie` (`movieID`),
  ADD CONSTRAINT `showtimes_ibfk_2` FOREIGN KEY (`cinemaID`) REFERENCES `cinema` (`cinemaID`);

ALTER TABLE `seats`
  ADD CONSTRAINT `seats_ibfk_1` FOREIGN KEY (`cinemaID`) REFERENCES `cinema` (`cinemaID`);

ALTER TABLE `reservations`
  ADD CONSTRAINT `reservations_ibfk_1` FOREIGN KEY (`customerID`) REFERENCES `customer` (`customerID`),
  ADD CONSTRAINT `reservations_ibfk_2` FOREIGN KEY (`showtimeID`) REFERENCES `showtimes` (`showtimeID`),
  ADD CONSTRAINT `reservations_ibfk_3` FOREIGN KEY (`seatID`) REFERENCES `seats` (`seatID`),
  ADD CONSTRAINT `reservations_ibfk_4` FOREIGN KEY (`orderID`) REFERENCES `customer_order` (`orderID`);

ALTER TABLE `customer_order`
  ADD CONSTRAINT `customer_order_ibfk_1` FOREIGN KEY (`customerID`) REFERENCES `customer` (`customerID`),
  ADD CONSTRAINT `customer_order_ibfk_2` FOREIGN KEY (`showtimeID`) REFERENCES `showtimes` (`showtimeID`);

COMMIT;
