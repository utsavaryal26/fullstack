-- phpMyAdmin SQL Dump
-- version 5.2.3deb1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 19, 2026 at 12:02 PM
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
-- Database: `np03cy5a260001`
--

-- --------------------------------------------------------

--
-- Table structure for table `Course`
--

CREATE TABLE `Course` (
  `CourseID` int(11) NOT NULL,
  `CourseName` varchar(100) NOT NULL,
  `DepartmentID` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `Course`
--

INSERT INTO `Course` (`CourseID`, `CourseName`, `DepartmentID`) VALUES
(1, 'Web Development', 1),
(2, 'Database Systems', 1),
(3, 'Programming with PHP', 1),
(4, 'Business Fundamentals', 4),
(5, 'UI/UX Design', 3),
(6, 'Cloud Computing', 1);

-- --------------------------------------------------------

--
-- Stand-in structure for view `course_resources`
-- (See below for the actual view)
--
CREATE TABLE `course_resources` (
`DepartmentName` varchar(50)
,`CourseName` varchar(100)
,`Title` varchar(50)
,`URL` varchar(100)
);

-- --------------------------------------------------------

--
-- Table structure for table `Department`
--

CREATE TABLE `Department` (
  `DepartmentID` int(11) NOT NULL,
  `DepartmentName` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `Department`
--

INSERT INTO `Department` (`DepartmentID`, `DepartmentName`) VALUES
(1, 'Computing'),
(2, 'Cyber Security'),
(3, 'Data Analysis'),
(4, 'Business Administration');

-- --------------------------------------------------------

--
-- Table structure for table `Resource`
--

CREATE TABLE `Resource` (
  `ResourceID` int(11) NOT NULL,
  `Title` varchar(50) NOT NULL,
  `URL` varchar(100) NOT NULL,
  `CourseID` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `Resource`
--

INSERT INTO `Resource` (`ResourceID`, `Title`, `URL`, `CourseID`) VALUES
(1, 'HTML Basics', 'https://example.com/html', 1),
(2, 'CSS Flexbox Layouts', 'https://example.com/flexbox', 1),
(3, 'Web Dev Week 1 Notes', 'https://example.com/wd1.pdf', 1),
(4, 'Intro to SQL', 'https://example.com/sql', 2),
(5, 'Normalization Explained', 'https://example.com/norm.pdf', 2),
(6, 'JOINs Practice Quiz', 'https://example.com/joinquiz', 2),
(7, 'SQL Lecture Slides', 'https://example.com/slides', 2),
(8, 'PHP Variables and Loops', 'https://example.com/php1', 3),
(9, 'Connecting PHP to MySQL', 'https://example.com/pdo', 3),
(10, 'Marketing Basics', 'https://example.com/mkt.pdf', 4),
(11, 'Design Thinking Intro', 'https://example.com/dt', 5);

-- --------------------------------------------------------

--
-- Table structure for table `Student`
--

CREATE TABLE `Student` (
  `StudentID` int(11) NOT NULL,
  `FirstName` varchar(20) DEFAULT NULL,
  `LastName` varchar(20) DEFAULT NULL,
  `Email` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `Student`
--

INSERT INTO `Student` (`StudentID`, `FirstName`, `LastName`, `Email`) VALUES
(1, 'Aarav', 'Shrestha', 'aarav@student.edu'),
(2, 'Priya', 'Rai', 'priya@student.edu'),
(3, 'Bikash', 'Tamang', 'bikash@student.edu'),
(4, 'Anisha', 'Magar', 'anisha@student.edu'),
(5, 'Rohan', 'Adhikari', 'rohan@student.edu');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `Course`
--
ALTER TABLE `Course`
  ADD PRIMARY KEY (`CourseID`),
  ADD KEY `DepartmentID` (`DepartmentID`);

--
-- Indexes for table `Department`
--
ALTER TABLE `Department`
  ADD PRIMARY KEY (`DepartmentID`);

--
-- Indexes for table `Resource`
--
ALTER TABLE `Resource`
  ADD PRIMARY KEY (`ResourceID`),
  ADD KEY `CourseID` (`CourseID`);

--
-- Indexes for table `Student`
--
ALTER TABLE `Student`
  ADD PRIMARY KEY (`StudentID`);

-- --------------------------------------------------------

--
-- Structure for view `course_resources`
--
DROP TABLE IF EXISTS `course_resources`;

CREATE ALGORITHM=UNDEFINED DEFINER=`np03cy5a260001`@`localhost` SQL SECURITY DEFINER VIEW `course_resources`  AS SELECT `d`.`DepartmentName` AS `DepartmentName`, `c`.`CourseName` AS `CourseName`, `r`.`Title` AS `Title`, `r`.`URL` AS `URL` FROM ((`Course` `c` join `Department` `d` on(`c`.`DepartmentID` = `d`.`DepartmentID`)) join `Resource` `r` on(`c`.`CourseID` = `r`.`CourseID`)) ;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `Course`
--
ALTER TABLE `Course`
  ADD CONSTRAINT `Course_ibfk_1` FOREIGN KEY (`DepartmentID`) REFERENCES `Department` (`DepartmentID`);

--
-- Constraints for table `Resource`
--
ALTER TABLE `Resource`
  ADD CONSTRAINT `Resource_ibfk_1` FOREIGN KEY (`CourseID`) REFERENCES `Course` (`CourseID`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
