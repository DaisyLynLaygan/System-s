# Employee Attendance Recording System

A simple PHP-based Employee Attendance Recording System with full CRUD functionality.

## Setup Instructions

### 1. Database Setup
1. Open phpMyAdmin (http://localhost/phpmyadmin)
2. Click on "Import" tab
3. Select the file `Attendance.sql`
4. Click "Go" to import the database
5. The database will be created with all tables and sample data

### 2. Configuration
- The database connection is already configured in `config.php`
- Default XAMPP settings:
  - Host: localhost
  - Username: root
  - Password: (empty)
  - Database: Attendance

### 3. Access the System
- Open your browser and go to: `http://localhost/EA/index.php`
- Or simply: `http://localhost/EA/`

## File Structure

```
EA/
├── index.php                    # Main menu page
├── config.php                   # Database connection
├── Attendance.sql               # Database structure and sample data
│
├── departments.php              # List all departments
├── add_department.php           # Add new department
├── edit_department.php          # Edit existing department
│
├── employees.php                # List all employees
├── add_employee.php             # Add new employee
├── edit_employee.php            # Edit existing employee
│
├── attendance.php               # List all attendance records
├── add_attendance.php           # Record new attendance
│
├── monitoring_employee.php      # Monitor attendance by employee
└── monitoring_date.php          # Monitor attendance by date range
```

## Features

### 1. Departments Management
- View all departments
- Add new department
- Edit existing department
- Delete department

### 2. Employees Management
- View all employees with department names
- Add new employee
- Edit existing employee
- Delete employee

### 3. Attendance Recording
- View all attendance records
- Record new attendance (Time In/Time Out)
- Cancel attendance records

### 4. Attendance Monitoring
- **By Employee**: Search by employee ID to see their attendance and calculate salary
- **By Date Range**: Filter attendance records by date range and see total hours

## How It Works

### Database Tables
1. **Departments**: Stores department information
2. **Employees**: Stores employee information (linked to departments)
3. **Attendance**: Stores attendance records (linked to employees)

### Key Functions
- **CRUD Operations**: Create, Read, Update, Delete for all modules
- **Calculations**: Automatic calculation of hours worked and salary
- **Data Validation**: Form validation to ensure data integrity
- **Status Management**: Attendance records can be marked as "Active" or "Cancelled"

## Code Explanation

### Database Connection (`config.php`)
- Uses `mysqli_connect()` to connect to MySQL
- Sets UTF-8 encoding for proper character support
- Includes error handling

### CRUD Pattern
Each module follows the same pattern:
1. **List Page** (e.g., `departments.php`): Displays all records in a table
2. **Add Page** (e.g., `add_department.php`): Form to insert new records
3. **Edit Page** (e.g., `edit_department.php`): Form to update existing records
4. **Delete**: Handled via GET parameter in list page

### SQL Queries
- **SELECT**: Fetch data from database
- **INSERT**: Add new records
- **UPDATE**: Modify existing records
- **DELETE**: Remove records
- **JOIN**: Combine data from multiple tables (e.g., employees with department names)

### Calculations
- **Hours Calculation**: Difference between Time In and Time Out (in seconds, converted to hours)
- **Salary Calculation**: Total Hours × Rate Per Hour

## Tips for Understanding the Code

1. **Start with `index.php`**: This is the entry point
2. **Follow the links**: Each page links to related pages
3. **Check `config.php`**: All database connections use this file
4. **Read the comments**: Each file has comments explaining what it does
5. **Test each module**: Try adding, editing, and deleting records to see how it works

## Sample Data

The database comes with sample data:
- 7 Departments (Accounting, Warehouse, HR, IT, Production, QA, Marketing)
- 7 Employees (with different departments and rates)
- 6 Attendance records (all for Employee 234)

## Troubleshooting

- **Connection Error**: Check if MySQL is running in XAMPP
- **Page Not Found**: Make sure files are in the correct folder (`htdocs/EA/`)
- **Database Error**: Verify database was imported correctly
- **Permission Error**: Check file permissions (should be readable by web server)

Good luck with your skills test! 🎓

