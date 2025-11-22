-- UC ICT Congress Registration System Database
-- Database: Registration

CREATE DATABASE IF NOT EXISTS `registration_v2` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `registration_v2`;

-- Registration Table (for student accounts)
CREATE TABLE IF NOT EXISTS `registration` (
  `idNum` VARCHAR(20) NOT NULL PRIMARY KEY,
  `campus` VARCHAR(50) NOT NULL,
  `studFName` VARCHAR(50) NOT NULL,
  `studLName` VARCHAR(50) NOT NULL,
  `attended` VARCHAR(3) DEFAULT 'No',
  `password` VARCHAR(100) DEFAULT NULL,
`approvalStatus` VARCHAR(20) DEFAULT 'Pending',
  `amountPaid` DECIMAL(10,2) DEFAULT NULL,
  `paymentDate` DATETIME DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Admins Table (for admin accounts)
CREATE TABLE IF NOT EXISTS `admins` (
  `adminID` INT AUTO_INCREMENT PRIMARY KEY,
  `adminUsername` VARCHAR(50) UNIQUE NOT NULL,
  `adminPassword` VARCHAR(100) NOT NULL,
  `adminName` VARCHAR(100),
  `createdAt` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;


-- Insert sample data
INSERT INTO `registration` (`idNum`, `campus`, `studFName`, `studLName`, `attended`, `approvalStatus`) VALUES
('2261740', 'LM', 'Zelito', 'Cayaban', 'No', 'Pending'),
('2261741', 'LM', 'Diana', 'Cayaban', 'No', 'Pending'),
('2261742', 'LM', 'Rey', 'Cayaban', 'No', 'Pending');
