-- Clinic Consultations Logging System Database
-- Database: Clinic
-- Created for Skills Test - Capstone Project 1

CREATE DATABASE IF NOT EXISTS `Clinic` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `Clinic`;

-- Doctor Table
CREATE TABLE IF NOT EXISTS `Doctor` (
  `docID` INT PRIMARY KEY,
  `docFName` TEXT NOT NULL,
  `docLName` TEXT NOT NULL,
  `docAddress` TEXT,
  `docSpecial` TEXT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Patient Table
CREATE TABLE IF NOT EXISTS `Patient` (
  `patID` INT PRIMARY KEY,
  `patFName` TEXT NOT NULL,
  `patLName` TEXT NOT NULL,
  `patDate` DATE,
  `patTelNo` TEXT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Consultation Table
CREATE TABLE IF NOT EXISTS `Consultation` (
  `consID` INT PRIMARY KEY AUTO_INCREMENT,
  `patID` INT NOT NULL,
  `docID` INT NOT NULL,
  `consDate` DATETIME NOT NULL,
  `diagnosis` TEXT,
  `prescription` TEXT,
  FOREIGN KEY (`patID`) REFERENCES `Patient`(`patID`) ON DELETE CASCADE,
  FOREIGN KEY (`docID`) REFERENCES `Doctor`(`docID`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Sample Data for Doctors
INSERT INTO `Doctor` (`docID`, `docFName`, `docLName`, `docAddress`, `docSpecial`) VALUES
(1001, 'Maria', 'Santos', '123 Main Street, Cebu City', 'Cardiology'),
(1002, 'Juan', 'Cruz', '456 Oak Avenue, Mandaue City', 'Pediatrics'),
(1003, 'Ana', 'Reyes', '789 Pine Road, Lapu-Lapu City', 'Dermatology'),
(1004, 'Carlos', 'Garcia', '321 Elm Street, Talisay City', 'Orthopedics'),
(1005, 'Liza', 'Torres', '654 Maple Drive, Cebu City', 'Cardiology');

-- Sample Data for Patients
INSERT INTO `Patient` (`patID`, `patFName`, `patLName`, `patDate`, `patTelNo`) VALUES
(2001, 'John', 'Dela Cruz', '1990-05-15', '09171234567'),
(2002, 'Mary', 'Villanueva', '1985-08-22', '09281234567'),
(2003, 'Robert', 'Fernandez', '1995-03-10', '09391234567'),
(2004, 'Lisa', 'Gonzales', '1988-11-30', '09401234567'),
(2005, 'Michael', 'Ramos', '1992-07-18', '09511234567'),
(2006, 'Sarah', 'Lopez', '1998-01-25', '09621234567');

-- Sample Data for Consultations
INSERT INTO `Consultation` (`patID`, `docID`, `consDate`, `diagnosis`, `prescription`) VALUES
(2001, 1001, '2024-10-15 09:00:00', 'High blood pressure', 'Lisinopril 10mg once daily'),
(2002, 1002, '2024-10-16 10:30:00', 'Common cold', 'Paracetamol 500mg every 6 hours'),
(2003, 1003, '2024-10-17 14:00:00', 'Skin rash', 'Hydrocortisone cream apply twice daily'),
(2004, 1001, '2024-10-18 09:30:00', 'Chest pain', 'ECG scheduled, Aspirin 81mg daily'),
(2005, 1004, '2024-10-19 11:00:00', 'Knee pain', 'Ibuprofen 400mg three times daily'),
(2006, 1002, '2024-10-20 15:00:00', 'Fever', 'Paracetamol 500mg every 4 hours'),
(2001, 1001, '2024-10-25 10:00:00', 'Follow-up: Blood pressure normal', 'Continue medication'),
(2002, 1005, '2024-10-26 13:30:00', 'Heart palpitations', 'Beta-blocker prescribed');

