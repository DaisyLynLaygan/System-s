-- Employee Attendance Recording System Database
-- Created for Skills Test

-- Create Database
CREATE DATABASE IF NOT EXISTS Attendance;
USE Attendance;

-- Departments Table
CREATE TABLE IF NOT EXISTS Departments (
    depCode INT PRIMARY KEY,
    depName VARCHAR(100) NOT NULL,
    depHead VARCHAR(100) NOT NULL,
    depTelNo VARCHAR(20) NOT NULL
);

-- Employees Table
CREATE TABLE IF NOT EXISTS Employees (
    empID INT PRIMARY KEY,
    depCode INT NOT NULL,
    empFName VARCHAR(100) NOT NULL,
    empLName VARCHAR(100) NOT NULL,
    empRPH DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (depCode) REFERENCES Departments(depCode)
);

-- Attendance Table
CREATE TABLE IF NOT EXISTS Attendance (
    attRN INT AUTO_INCREMENT PRIMARY KEY,
    empID INT NOT NULL,
    attDate DATE NOT NULL,
    attTimeIn DATETIME NOT NULL,
    attTimeOut DATETIME,
    attStat VARCHAR(20) DEFAULT 'Active',
    FOREIGN KEY (empID) REFERENCES Employees(empID)
);

-- Insert Sample Departments Data
INSERT INTO Departments (depCode, depName, depHead, depTelNo) VALUES
(10, 'Accounting', 'Julius', '2557777'),
(11, 'Warehouse', 'Caesar', '2551111'),
(12, 'HR', 'Gretchen', '2552222'),
(13, 'IT', 'Gilbert', '2553333'),
(14, 'Production', 'Troy', '2554444'),
(15, 'QA', 'Evangeline', '2550000'),
(16, 'Marketing', 'Jessica', '2558888');

-- Insert Sample Employees Data
INSERT INTO Employees (empID, depCode, empFName, empLName, empRPH) VALUES
(234, 10, 'Neil', 'Basabe', 500.00),
(235, 10, 'Heubert', 'Ferolino', 300.00),
(236, 11, 'Denis', 'Durano', 200.00),
(237, 13, 'Jennifer', 'Amores', 500.00),
(238, 15, 'Catherine', 'Carumba', 350.00),
(239, 15, 'Leah', 'Ybanez', 345.00),
(240, 14, 'Leo', 'Bermudez', 290.00);

-- Insert Sample Attendance Data
INSERT INTO Attendance (attRN, empID, attDate, attTimeIn, attTimeOut, attStat) VALUES
(1, 234, '2024-04-15', '2024-04-15 08:20:00', '2024-04-15 17:20:00', 'Active'),
(2, 234, '2024-04-15', '2024-04-15 08:20:00', '2024-04-15 17:20:00', 'Active'),
(3, 234, '2024-04-15', '2024-04-15 08:20:00', '2024-04-15 17:20:00', 'Active'),
(4, 234, '2024-04-15', '2024-04-15 08:20:00', '2024-04-15 17:20:00', 'Active'),
(5, 234, '2024-04-15', '2024-04-15 08:20:00', '2024-04-15 17:20:00', 'Active'),
(6, 234, '2024-04-15', '2024-04-15 08:20:00', '2024-04-15 17:20:00', 'Active');

