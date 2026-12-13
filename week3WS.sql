-- phpMyAdmin SQL Dump
-- version 5.2.3deb1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 13, 2026 at 01:45 AM
-- Server version: 11.8.6-MariaDB-5ubuntu0.1 from Ubuntu
-- PHP Version: 8.5.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `np03cs4a250053`
--

-- --------------------------------------------------------

--
-- Stand-in structure for view `course_resources`
-- (See below for the actual view)
--
CREATE TABLE `course_resources` (
`CourseName` varchar(100)
,`ResourceTitle` varchar(100)
,`ResourceType` varchar(30)
,`FilePath` varchar(255)
);

-- --------------------------------------------------------

--
-- Table structure for table `CustomerPhones`
--

CREATE TABLE `CustomerPhones` (
  `CustomerID` varchar(10) NOT NULL,
  `Phone` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `CustomerPhones`
--

INSERT INTO `CustomerPhones` (`CustomerID`, `Phone`) VALUES
('C01', '9822494085'),
('C01', '9876711717'),
('C02', '9876543210'),
('C03', '1234567890');

-- --------------------------------------------------------

--
-- Table structure for table `Customers`
--

CREATE TABLE `Customers` (
  `CustomerID` varchar(10) NOT NULL,
  `CustomerName` varchar(100) NOT NULL,
  `CustomerCity` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `Customers`
--

INSERT INTO `Customers` (`CustomerID`, `CustomerName`, `CustomerCity`) VALUES
('C01', 'Ayush Kulung', 'Kathmandu'),
('C02', 'Pema Choe', 'Pokhara'),
('C03', 'Prakriti Giri', 'Lalitpur');

-- --------------------------------------------------------

--
-- Stand-in structure for view `KathmanduOrders`
-- (See below for the actual view)
--
CREATE TABLE `KathmanduOrders` (
`CustomerName` varchar(100)
,`CustomerCity` varchar(50)
,`OrderID` int(11)
,`ProductName` varchar(100)
,`Price` decimal(10,2)
);

-- --------------------------------------------------------

--
-- Table structure for table `Orders`
--

CREATE TABLE `Orders` (
  `OrderID` int(11) NOT NULL,
  `CustomerID` varchar(10) NOT NULL,
  `ProductID` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `Orders`
--

INSERT INTO `Orders` (`OrderID`, `CustomerID`, `ProductID`) VALUES
(101, 'C01', 'P01'),
(102, 'C01', 'P02'),
(103, 'C02', 'P01');

-- --------------------------------------------------------

--
-- Table structure for table `Products`
--

CREATE TABLE `Products` (
  `ProductID` varchar(10) NOT NULL,
  `ProductName` varchar(100) NOT NULL,
  `Price` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `Products`
--

INSERT INTO `Products` (`ProductID`, `ProductName`, `Price`) VALUES
('P01', 'Wireless MOUSE', 1150.00),
('P02', 'Cable', 360.00);

-- --------------------------------------------------------

--
-- Table structure for table `WorkshopW3_Course`
--

CREATE TABLE `WorkshopW3_Course` (
  `CourseID` int(11) NOT NULL,
  `Title` varchar(100) NOT NULL,
  `Description` text DEFAULT NULL,
  `Image` varchar(255) DEFAULT NULL,
  `Alt` varchar(255) DEFAULT NULL,
  `DurationWeeks` int(11) NOT NULL,
  `LevelID` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `WorkshopW3_Course`
--

INSERT INTO `WorkshopW3_Course` (`CourseID`, `Title`, `Description`, `Image`, `Alt`, `DurationWeeks`, `LevelID`) VALUES
(1, 'Piano for beginners', 'Find your way around the keys and read simple sheet music.', 'musicNvdo/piano.jpg', 'Piano keyboard', 6, 1),
(2, 'Guitar basics', 'Learn chords, strumming patterns and your first songs.', 'musicNvdo/guitar.jpg', 'Guitar', 4, 1),
(3, 'Vocal training', 'Build breath control, pitch accuracy and confidence.', 'musicNvdo/vocals.jpg', 'Singer practising vocal techniques', 5, 2),
(4, 'Music theory', 'Understand scales, rhythm and how songs fit together.', 'musicNvdo/musicsheet.jpg', 'Musical notes written on sheet music', 3, 1),
(5, 'Drums', 'Learn the fundamentals of drumming and develop your timing and coordination.', 'musicNvdo/drums.jpg', 'Drum set', 7, 2),
(6, 'Synth', 'Explore electronic music by learning synthesizer basics.', 'musicNvdo/synth.jpg', 'Electronic synthesizer keyboard', 8, 3);

-- --------------------------------------------------------

--
-- Table structure for table `WorkshopW3_CourseLevel`
--

CREATE TABLE `WorkshopW3_CourseLevel` (
  `LevelID` int(11) NOT NULL,
  `LevelName` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `WorkshopW3_CourseLevel`
--

INSERT INTO `WorkshopW3_CourseLevel` (`LevelID`, `LevelName`) VALUES
(3, 'Advanced'),
(1, 'Beginner'),
(2, 'Intermediate');

-- --------------------------------------------------------

--
-- Table structure for table `WorkshopW3_Resource`
--

CREATE TABLE `WorkshopW3_Resource` (
  `ResourceID` int(11) NOT NULL,
  `CourseID` int(11) NOT NULL,
  `ResourceTitle` varchar(100) NOT NULL,
  `ResourceType` varchar(30) DEFAULT NULL,
  `FilePath` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `WorkshopW3_Resource`
--

INSERT INTO `WorkshopW3_Resource` (`ResourceID`, `CourseID`, `ResourceTitle`, `ResourceType`, `FilePath`) VALUES
(1, 1, 'Piano sample audio', 'Audio', 'musicNvdo/piano.mp3'),
(2, 2, 'Guitar tutorial audio', 'Audio', 'musicNvdo/guitarTut.mp3');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `CustomerPhones`
--
ALTER TABLE `CustomerPhones`
  ADD PRIMARY KEY (`CustomerID`,`Phone`);

--
-- Indexes for table `Customers`
--
ALTER TABLE `Customers`
  ADD PRIMARY KEY (`CustomerID`);

--
-- Indexes for table `Orders`
--
ALTER TABLE `Orders`
  ADD PRIMARY KEY (`OrderID`),
  ADD KEY `CustomerID` (`CustomerID`),
  ADD KEY `ProductID` (`ProductID`);

--
-- Indexes for table `Products`
--
ALTER TABLE `Products`
  ADD PRIMARY KEY (`ProductID`);

--
-- Indexes for table `WorkshopW3_Course`
--
ALTER TABLE `WorkshopW3_Course`
  ADD PRIMARY KEY (`CourseID`),
  ADD KEY `LevelID` (`LevelID`);

--
-- Indexes for table `WorkshopW3_CourseLevel`
--
ALTER TABLE `WorkshopW3_CourseLevel`
  ADD PRIMARY KEY (`LevelID`),
  ADD UNIQUE KEY `LevelName` (`LevelName`);

--
-- Indexes for table `WorkshopW3_Resource`
--
ALTER TABLE `WorkshopW3_Resource`
  ADD PRIMARY KEY (`ResourceID`),
  ADD KEY `CourseID` (`CourseID`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `WorkshopW3_Course`
--
ALTER TABLE `WorkshopW3_Course`
  MODIFY `CourseID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `WorkshopW3_CourseLevel`
--
ALTER TABLE `WorkshopW3_CourseLevel`
  MODIFY `LevelID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `WorkshopW3_Resource`
--
ALTER TABLE `WorkshopW3_Resource`
  MODIFY `ResourceID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

-- --------------------------------------------------------

--
-- Structure for view `course_resources`
--
DROP TABLE IF EXISTS `course_resources`;

CREATE ALGORITHM=UNDEFINED DEFINER=`np03cs4a250053`@`localhost` SQL SECURITY DEFINER VIEW `course_resources`  AS SELECT `WorkshopW3_Course`.`Title` AS `CourseName`, `WorkshopW3_Resource`.`ResourceTitle` AS `ResourceTitle`, `WorkshopW3_Resource`.`ResourceType` AS `ResourceType`, `WorkshopW3_Resource`.`FilePath` AS `FilePath` FROM (`WorkshopW3_Course` join `WorkshopW3_Resource` on(`WorkshopW3_Course`.`CourseID` = `WorkshopW3_Resource`.`CourseID`)) ;

-- --------------------------------------------------------

--
-- Structure for view `KathmanduOrders`
--
DROP TABLE IF EXISTS `KathmanduOrders`;

CREATE ALGORITHM=UNDEFINED DEFINER=`np03cs4a250053`@`localhost` SQL SECURITY DEFINER VIEW `KathmanduOrders`  AS SELECT `c`.`CustomerName` AS `CustomerName`, `c`.`CustomerCity` AS `CustomerCity`, `o`.`OrderID` AS `OrderID`, `p`.`ProductName` AS `ProductName`, `p`.`Price` AS `Price` FROM ((`Customers` `c` join `Orders` `o` on(`o`.`CustomerID` = `c`.`CustomerID`)) join `Products` `p` on(`p`.`ProductID` = `o`.`ProductID`)) WHERE `c`.`CustomerCity` = 'Kathmandu' ;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `CustomerPhones`
--
ALTER TABLE `CustomerPhones`
  ADD CONSTRAINT `CustomerPhones_ibfk_1` FOREIGN KEY (`CustomerID`) REFERENCES `Customers` (`CustomerID`);

--
-- Constraints for table `Orders`
--
ALTER TABLE `Orders`
  ADD CONSTRAINT `Orders_ibfk_1` FOREIGN KEY (`CustomerID`) REFERENCES `Customers` (`CustomerID`),
  ADD CONSTRAINT `Orders_ibfk_2` FOREIGN KEY (`ProductID`) REFERENCES `Products` (`ProductID`);

--
-- Constraints for table `WorkshopW3_Course`
--
ALTER TABLE `WorkshopW3_Course`
  ADD CONSTRAINT `WorkshopW3_Course_ibfk_1` FOREIGN KEY (`LevelID`) REFERENCES `WorkshopW3_CourseLevel` (`LevelID`);

--
-- Constraints for table `WorkshopW3_Resource`
--
ALTER TABLE `WorkshopW3_Resource`
  ADD CONSTRAINT `WorkshopW3_Resource_ibfk_1` FOREIGN KEY (`CourseID`) REFERENCES `WorkshopW3_Course` (`CourseID`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
