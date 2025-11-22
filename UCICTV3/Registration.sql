-- UC ICT Congress Registration System Database v3
-- Database: Registration_V3
-- Simple registration with student login (no approval system)

CREATE DATABASE IF NOT EXISTS `registration_v3` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `registration_v3`;

-- Registration Table (for student accounts)
CREATE TABLE IF NOT EXISTS `registration` (
  `idNum` VARCHAR(20) NOT NULL PRIMARY KEY,
  `campus` VARCHAR(50) NOT NULL,
  `studFName` VARCHAR(50) NOT NULL,
  `studLName` VARCHAR(50) NOT NULL,
  `amountPaid` DECIMAL(10,2) NOT NULL,
  `attended` VARCHAR(3) DEFAULT 'No',
  `password` VARCHAR(100) DEFAULT NULL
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
INSERT INTO `registration` (`idNum`, `campus`, `studFName`, `studLName`, `amountPaid`, `attended`) VALUES
('1234567', 'LM', 'Paul', 'Ypanto', 425.00, 'No'),
('2345678', 'Banilad', 'Janeth', 'Borja', 400.00, 'No'),
('3456789', 'LM', 'Shela', 'Mendes', 450.00, 'No');
