-- ============================================
-- UC MAIN INTRAMURALS SYSTEM - DATABASE SCHEMA
-- ============================================
-- This file creates all the tables needed for the system
-- Run this in phpMyAdmin or MySQL command line

-- Create the database
CREATE DATABASE IF NOT EXISTS uc_intramurals;
USE uc_intramurals;

-- ============================================
-- TABLE 1: Registration Table
-- ============================================
-- Stores login information for all users
CREATE TABLE IF NOT EXISTS registration (
    userName VARCHAR(50) PRIMARY KEY COMMENT 'Student/Employee ID Number',
    password VARCHAR(255) NOT NULL COMMENT 'Encrypted password',
    confirmPassword VARCHAR(255) NOT NULL COMMENT 'Password confirmation',
    role ENUM('admin', 'athlete', 'tournament manager', 'coach', 'dean') NOT NULL COMMENT 'User role'
);

-- ============================================
-- TABLE 2: Department Table
-- ============================================
-- Stores college/department information
CREATE TABLE IF NOT EXISTS department (
    deptID INT AUTO_INCREMENT PRIMARY KEY COMMENT 'Department ID',
    deptName VARCHAR(100) NOT NULL COMMENT 'Department Name'
);

-- ============================================
-- TABLE 3: TournamentManager Table
-- ============================================
-- Stores tournament manager information
CREATE TABLE IF NOT EXISTS tournamentmanager (
    userName VARCHAR(50) PRIMARY KEY COMMENT 'Employee ID Number',
    fName VARCHAR(50) NOT NULL COMMENT 'First Name',
    lName VARCHAR(50) NOT NULL COMMENT 'Last Name',
    mobile VARCHAR(20) NOT NULL COMMENT 'Mobile Number',
    deptID INT NOT NULL COMMENT 'Department ID',
    FOREIGN KEY (userName) REFERENCES registration(userName) ON DELETE CASCADE,
    FOREIGN KEY (deptID) REFERENCES department(deptID) ON DELETE CASCADE
);

-- ============================================
-- TABLE 4: Event Table
-- ============================================
-- Stores event/tournament information
CREATE TABLE IF NOT EXISTS event (
    eventID INT AUTO_INCREMENT PRIMARY KEY COMMENT 'Event ID Number',
    category ENUM('Athletic', 'Cultural', 'Academic') NOT NULL COMMENT 'Event Category',
    eventName VARCHAR(100) NOT NULL COMMENT 'Event Name (e.g., Volleyball Men)',
    noOfParticipant INT NOT NULL COMMENT 'Number of Participants',
    noOfMen INT DEFAULT 0 COMMENT 'Number of Male Participants',
    noOfWomen INT DEFAULT 0 COMMENT 'Number of Female Participants',
    tournamentManager VARCHAR(50) NOT NULL COMMENT 'Tournament Manager ID',
    FOREIGN KEY (tournamentManager) REFERENCES tournamentmanager(userName) ON DELETE CASCADE
);

-- ============================================
-- TABLE 5: Coach Table
-- ============================================
-- Stores coach information
CREATE TABLE IF NOT EXISTS coach (
    userName VARCHAR(50) PRIMARY KEY COMMENT 'Employee ID Number',
    fName VARCHAR(50) NOT NULL COMMENT 'First Name',
    lName VARCHAR(50) NOT NULL COMMENT 'Last Name',
    mobile VARCHAR(20) NOT NULL COMMENT 'Mobile Number',
    deptID INT NOT NULL COMMENT 'Department ID',
    FOREIGN KEY (userName) REFERENCES registration(userName) ON DELETE CASCADE,
    FOREIGN KEY (deptID) REFERENCES department(deptID) ON DELETE CASCADE
);

-- ============================================
-- TABLE 6: Dean Table
-- ============================================
-- Stores dean information
CREATE TABLE IF NOT EXISTS dean (
    userName VARCHAR(50) PRIMARY KEY COMMENT 'Employee ID Number',
    fName VARCHAR(50) NOT NULL COMMENT 'First Name',
    lName VARCHAR(50) NOT NULL COMMENT 'Last Name',
    mobile VARCHAR(20) NOT NULL COMMENT 'Mobile Number',
    deptID INT NOT NULL COMMENT 'Department ID',
    FOREIGN KEY (userName) REFERENCES registration(userName) ON DELETE CASCADE,
    FOREIGN KEY (deptID) REFERENCES department(deptID) ON DELETE CASCADE
);

-- ============================================
-- TABLE 7: AthletesProfile Table
-- ============================================
-- Stores athlete profile information
CREATE TABLE IF NOT EXISTS athletesprofile (
    idNum VARCHAR(50) PRIMARY KEY COMMENT 'Student/Employee ID Number',
    eventID INT NOT NULL COMMENT 'Event ID',
    deptID INT NOT NULL COMMENT 'Department ID',
    lastName VARCHAR(50) NOT NULL COMMENT 'Last Name',
    firstName VARCHAR(50) NOT NULL COMMENT 'First Name',
    middleInit VARCHAR(5) COMMENT 'Middle Initial',
    course VARCHAR(100) NOT NULL COMMENT 'Course',
    year INT NOT NULL COMMENT 'Year Level',
    civilStatus ENUM('Single', 'Married', 'Widowed', 'Divorced') NOT NULL COMMENT 'Civil Status',
    gender ENUM('Male', 'Female', 'Other') NOT NULL COMMENT 'Gender',
    birthdate DATE NOT NULL COMMENT 'Birthdate',
    contactNo VARCHAR(20) NOT NULL COMMENT 'Contact Number',
    address VARCHAR(255) NOT NULL COMMENT 'Address',
    coachID VARCHAR(50) NOT NULL COMMENT 'Coach ID',
    deanID VARCHAR(50) NOT NULL COMMENT 'Dean ID',
    coachApproved ENUM('Pending', 'Approved', 'Disapproved') DEFAULT 'Pending' COMMENT 'Coach Approval Status',
    coachApprovalDate DATETIME NULL COMMENT 'Date and time of coach approval/disapproval',
    deanApproved ENUM('Pending', 'Approved', 'Disapproved') DEFAULT 'Pending' COMMENT 'Dean Approval Status',
    deanApprovalDate DATETIME NULL COMMENT 'Date and time of dean approval/disapproval',
    adminApproved ENUM('Pending', 'Approved', 'Disapproved') DEFAULT 'Pending' COMMENT 'Admin Approval Status',
    adminApprovalDate DATETIME NULL COMMENT 'Date and time of admin approval/disapproval',
    FOREIGN KEY (idNum) REFERENCES registration(userName) ON DELETE CASCADE,
    FOREIGN KEY (eventID) REFERENCES event(eventID) ON DELETE CASCADE,
    FOREIGN KEY (deptID) REFERENCES department(deptID) ON DELETE CASCADE,
    FOREIGN KEY (coachID) REFERENCES coach(userName) ON DELETE CASCADE,
    FOREIGN KEY (deanID) REFERENCES dean(userName) ON DELETE CASCADE
);

-- ============================================
-- TABLE 8: Schedule Table
-- ============================================
-- Stores schedule information for events
CREATE TABLE IF NOT EXISTS schedule (
    scheduleID INT AUTO_INCREMENT PRIMARY KEY COMMENT 'Schedule ID',
    eventID INT NOT NULL COMMENT 'Event ID',
    scheduleDate DATE NOT NULL COMMENT 'Schedule Date',
    scheduleTime TIME NOT NULL COMMENT 'Schedule Time',
    inCharge VARCHAR(100) NOT NULL COMMENT 'Person in Charge',
    sbnUccp VARCHAR(100) COMMENT 'SBN/UCCP Information',
    FOREIGN KEY (eventID) REFERENCES event(eventID) ON DELETE CASCADE
);

-- ============================================
-- INSERT SAMPLE DATA (Optional - for testing)
-- ============================================
-- Insert a default admin account
-- Password: admin123 (encrypted)
INSERT INTO registration (userName, password, confirmPassword, role) 
VALUES ('admin001', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');

-- Insert sample department
INSERT INTO department (deptName) VALUES ('College of Computer Studies');

