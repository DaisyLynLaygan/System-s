===========================================
CLINIC CONSULTATIONS LOGGING SYSTEM
Capstone Project 1 - Skills Test
===========================================

SETUP INSTRUCTIONS:
-------------------
1. Import the database:
   - Open phpMyAdmin (http://localhost/phpmyadmin)
   - Create a new database or use existing
   - Import Clinic.sql file
   - Database will be created with sample data

2. Configure database connection:
   - Open config.php
   - Update if needed (default: localhost, root, no password)
   - Database name: Clinic

3. Access the system:
   - Open: http://localhost/PNES/Clinic/index.php
   - Or: http://localhost/Clinic/index.php (if Clinic folder is in htdocs root)

MODULES:
--------
1. Doctors Management (doctors.php)
   - Add Doctor
   - Search/Update Doctor
   - Search/Delete Doctor
   - View All Doctors

2. Patients Management (patients.php)
   - Add Patient
   - Search/Update Patient
   - Search/Delete Patient
   - View All Patients

3. Consultations Management (consultations.php)
   - Add Consultation
   - Search/Update Consultation
   - Search/Delete Consultation
   - View All Consultations

4. Consultations Inquiry (inquiry.php)
   - Query 1: Search Doctors by Specialization
   - Query 2: Search Patients by Age Range
   - Query 3: Search Consultations by Patient ID
   - Query 4: Search Consultations by Doctor ID
   - Query 5: Search Consultations by Date Range
   - All queries display COUNT of results

DATABASE STRUCTURE:
-------------------
- Doctor Table: docID (PK), docFName, docLName, docAddress, docSpecial
- Patient Table: patID (PK), patFName, patLName, patDate, patTelNo
- Consultation Table: consID (PK), patID (FK), docID (FK), consDate, diagnosis, prescription

FEATURES:
---------
- Simple and beginner-friendly code
- Menu-based interface
- Search functionality in all modules
- Foreign key constraints (prevents deletion of doctors/patients with consultations)
- COUNT aggregate function in inquiry module
- Clean and modern UI design

CODE STRUCTURE:
---------------
- config.php: Database connection (mysqli)
- index.php: Main menu page
- doctors.php: Doctors CRUD operations
- patients.php: Patients CRUD operations
- consultations.php: Consultations CRUD operations
- inquiry.php: 5 search queries with COUNT
- style.css: Styling for all pages

NOTES:
------
- Uses mysqli (simple and easy to understand)
- All forms use POST method for security
- Search uses GET method
- Foreign key checks prevent data integrity issues
- Age calculation done in PHP for patients
- Date/time formatting for better readability

===========================================

