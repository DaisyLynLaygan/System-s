<?php
/**
 * Clinic Consultations Logging System
 * Main Menu Page
 * Simple menu-based interface for skills test
 */
require_once 'config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Clinic Consultations Logging System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Clinic Consultations Logging System</h1>
        <p class="subtitle">Capstone Project 1 - Skills Test</p>
        
        <div class="menu-section">
            <h2>Management Modules</h2>
            <div class="menu-grid">
                <a href="doctors.php" class="menu-button">
                    <span class="title">Doctors Management</span>
                    <span class="desc">Add, Update, Delete, View Doctors</span>
                </a>
                
                <a href="patients.php" class="menu-button">
                    <span class="title">Patients Management</span>
                    <span class="desc">Add, Update, Delete, View Patients</span>
                </a>
                
                <a href="consultations.php" class="menu-button">
                    <span class="title">Consultations Management</span>
                    <span class="desc">Add, Update, Delete, View Consultations</span>
                </a>
            </div>
        </div>
        
        <div class="menu-section">
            <h2>Inquiry Modules</h2>
            <div class="menu-grid">
                <a href="inquiry.php" class="menu-button">
                    <span class="title">Consultations Inquiry</span>
                    <span class="desc">Search by Specialization, Age, Patient, Doctor, Date Range</span>
                </a>
            </div>
        </div>
    </div>
</body>
</html>

