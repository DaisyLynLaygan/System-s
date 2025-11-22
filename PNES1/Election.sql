-- Philippine National Election System Database
-- Compatible with MySQL/MariaDB
-- Created for Skills Test

-- Create database if it doesn't exist
CREATE DATABASE IF NOT EXISTS election_db;
USE election_db;

-- Drop tables if they exist (for fresh start)
DROP TABLE IF EXISTS votes;
DROP TABLE IF EXISTS candidates;
DROP TABLE IF EXISTS voters;
DROP TABLE IF EXISTS positions;
DROP TABLE IF EXISTS admins;

-- Positions Table
CREATE TABLE positions (
    posID INT AUTO_INCREMENT PRIMARY KEY,
    posName VARCHAR(100) NOT NULL,
    numOfPositions INT NOT NULL DEFAULT 1,
    posStat VARCHAR(10) DEFAULT 'Active' COMMENT 'Active or Inactive'
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- Voters Table
CREATE TABLE voters (
    voterID VARCHAR(50) PRIMARY KEY,
    voterPass VARCHAR(100) NOT NULL,
    voterFName VARCHAR(50) NOT NULL,
    voterMName VARCHAR(50),
    voterLName VARCHAR(50) NOT NULL,
    voterStat VARCHAR(10) DEFAULT 'Active' COMMENT 'Active or Inactive',
    voted VARCHAR(10) DEFAULT 'No' COMMENT 'Yes or No'
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- Candidates Table
CREATE TABLE candidates (
    candID INT AUTO_INCREMENT PRIMARY KEY,
    candName VARCHAR(50) NOT NULL,
    candMName VARCHAR(50),
    candLName VARCHAR(50) NOT NULL,
    posID INT NOT NULL,
    candStat VARCHAR(10) DEFAULT 'Active' COMMENT 'Active or Inactive',
    FOREIGN KEY (posID) REFERENCES positions(posID) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- Votes Table
CREATE TABLE votes (
    posID INT NOT NULL,
    voterID VARCHAR(50) NOT NULL,
    candID INT NOT NULL,
    PRIMARY KEY (posID, voterID, candID),
    FOREIGN KEY (posID) REFERENCES positions(posID) ON DELETE CASCADE,
    FOREIGN KEY (voterID) REFERENCES voters(voterID) ON DELETE CASCADE,
    FOREIGN KEY (candID) REFERENCES candidates(candID) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- Admins Table (for admin accounts)
CREATE TABLE admins (
    adminID INT AUTO_INCREMENT PRIMARY KEY,
    adminUsername VARCHAR(50) UNIQUE NOT NULL,
    adminPassword VARCHAR(100) NOT NULL,
    adminName VARCHAR(100),
    createdAt TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- Insert Sample Data for Testing

-- Sample Positions
INSERT INTO positions (posName, numOfPositions, posStat) VALUES
('President', 1, 'Active'),
('Vice President', 1, 'Active'),
('Senator', 12, 'Active'),
('Governor', 1, 'Active');

-- Sample Voters
INSERT INTO voters (voterID, voterPass, voterFName, voterMName, voterLName, voterStat, voted) VALUES
('V001', 'pass123', 'Juan', 'Dela', 'Cruz', 'Active', 'No'),
('V002', 'pass123', 'Maria', 'Santos', 'Garcia', 'Active', 'No'),
('V003', 'pass123', 'Jose', 'Rizal', 'Bonifacio', 'Active', 'No'),
('admin', 'admin123', 'Admin', '', 'User', 'Active', 'No');

-- Sample Candidates
INSERT INTO candidates (candName, candMName, candLName, posID, candStat) VALUES
-- President
('Candidate', 'A', 'President1', 1, 'Active'),
('Candidate', 'B', 'President2', 1, 'Active'),
-- Vice President
('Candidate', 'A', 'Vice1', 2, 'Active'),
('Candidate', 'B', 'Vice2', 2, 'Active'),
-- Senators
('Candidate', 'A', 'Senator1', 3, 'Active'),
('Candidate', 'B', 'Senator2', 3, 'Active'),
('Candidate', 'C', 'Senator3', 3, 'Active'),
('Candidate', 'D', 'Senator4', 3, 'Active');

