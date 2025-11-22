# Events Registration System

A simple CRUD-based Events Registration System built with PHP and MySQL for Capstone Project 2 Skills Test.

## Setup Instructions

### 1. Database Setup
1. Open **phpMyAdmin** (http://localhost/phpmyadmin)
2. Click on "Import" tab
3. Select the file `database.sql`
4. Click "Go" to import the database

**OR** manually run the SQL commands:
- Open `database.sql` file
- Copy all the SQL commands
- Paste and execute in phpMyAdmin SQL tab

### 2. Configuration
- The database configuration is in `config.php`
- Default settings:
  - Host: localhost
  - User: root
  - Password: (empty)
  - Database: events_registration_system

If your XAMPP MySQL has a different password, edit `config.php`

### 3. Access the System
- Open your browser
- Go to: `http://localhost/ERS/` or `http://localhost/ERS/index.php`

## Features

### 1. Events Management (4 points)
- ✅ Add Event record
- ✅ Search-Update Event record
- ✅ Search-Delete Event record
- ✅ View Event records

### 2. Participants Management (4 points)
- ✅ Add Participant record
- ✅ Search-Update Participant record
- ✅ Search-Delete Participant record
- ✅ View Participant records

### 3. Participant Registration (3 points)
- ✅ Register participant to an event
- ✅ Compute registration fee after applying discount rate
- ✅ View Registration records (latest to oldest)

### 4. Events Registration Monitoring (9 points)
- ✅ Filter by Event's Name (1 point)
- ✅ Display columns: Event Name, Participant Full Name, Registration Date, Registration Fee Paid (4 points)
- ✅ Aggregate functions:
  - ✅ count() for number of records (1 point)
  - ✅ sum() for Total Registration Fees Paid (1 point)
  - ✅ (count × evRFee) - sum(regFPaid) for Total Discounts (2 points)

## File Structure

```
ERS/
├── index.php          - Main navigation page
├── config.php         - Database connection
├── database.sql       - Database schema and sample data
├── events.php         - Events Management
├── participants.php   - Participants Management
├── registration.php   - Participant Registration
└── monitoring.php     - Registration Monitoring
```

## Database Tables

1. **events** - Stores event information
2. **participants** - Stores participant information
3. **registration** - Stores registration transactions

## Notes

- All forms use simple prompt-based updates (beginner-friendly)
- The system includes sample data for testing
- All CRUD operations are functional
- The monitoring page calculates aggregates correctly



