-- UC ICT Congress Registration System Database
-- Database: Registration

CREATE DATABASE IF NOT EXISTS `Registration` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `Registration`;

-- Registration Table
CREATE TABLE IF NOT EXISTS `registration` (
  `idNum` VARCHAR(20) NOT NULL PRIMARY KEY,
  `campus` VARCHAR(50) NOT NULL,
  `studFName` VARCHAR(50) NOT NULL,
  `studLName` VARCHAR(50) NOT NULL,
  `amountPaid` DECIMAL(10,2) NOT NULL,
  `attended` VARCHAR(3) DEFAULT 'No'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insert sample data
INSERT INTO `registration` (`idNum`, `campus`, `studFName`, `studLName`, `amountPaid`, `attended`) VALUES
('1234567', 'LM', 'Paul', 'Ypanto', 425.00, 'No'),
('2345678', 'Banilad', 'Janeth', 'Borja', 400.00, 'No'),
('3456789', 'LM', 'Shela', 'Mendes', 450.00, 'No'),
('7654321', 'Main', 'Ruth', 'Sombrana', 425.00, 'No'),
('8765432', 'Main', 'John', 'Tesorio', 400.00, 'No'),
('9876543', 'Banilad', 'Rey', 'Argate', 400.00, 'No'),
('4567890', 'Banilad', 'Joseph', 'Saing', 450.00, 'No');

