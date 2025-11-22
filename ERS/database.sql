-- Events Registration System Database
-- Created for Capstone Project 2 Skills Test

CREATE DATABASE IF NOT EXISTS events_registration_system;
USE events_registration_system;

-- Events Table
CREATE TABLE IF NOT EXISTS events (
    evCode INT PRIMARY KEY AUTO_INCREMENT,
    evName TEXT NOT NULL,
    evDate DATE NOT NULL,
    evVenue TEXT NOT NULL,
    evRFee DECIMAL(10, 2) NOT NULL
);

-- Participants Table
CREATE TABLE IF NOT EXISTS participants (
    partID INT PRIMARY KEY AUTO_INCREMENT,
    evCode INT,
    partFName TEXT NOT NULL,
    partLName TEXT NOT NULL,
    partDRate DECIMAL(5, 2) DEFAULT 0.00,
    FOREIGN KEY (evCode) REFERENCES events(evCode) ON DELETE SET NULL
);

-- Registration Table
CREATE TABLE IF NOT EXISTS registration (
    regCode INT PRIMARY KEY AUTO_INCREMENT,
    partID INT NOT NULL,
    regDate DATE NOT NULL,
    regFPaid DECIMAL(10, 2) NOT NULL,
    regPMode TEXT NOT NULL,
    FOREIGN KEY (partID) REFERENCES participants(partID) ON DELETE CASCADE
);

-- Insert sample data for testing
INSERT INTO events (evName, evDate, evVenue, evRFee) VALUES
('Tech Conference 2024', '2024-12-15', 'Convention Center', 500.00),
('Web Development Workshop', '2024-12-20', 'Computer Lab', 300.00),
('Database Management Seminar', '2024-12-25', 'Main Hall', 400.00);

INSERT INTO participants (evCode, partFName, partLName, partDRate) VALUES
(1, 'John', 'Doe', 10.00),
(1, 'Jane', 'Smith', 5.00),
(2, 'Bob', 'Johnson', 15.00);

INSERT INTO registration (partID, regDate, regFPaid, regPMode) VALUES
(1, '2024-11-01', 450.00, 'Card'),
(2, '2024-11-02', 475.00, 'Cash'),
(3, '2024-11-03', 255.00, 'Card');

