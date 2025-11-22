# UC Main Intramurals System

A simple web-based intramurals management system built with PHP and MySQL for the University of Cebu (UC-Main).

## 📋 What This System Does

This system helps manage intramurals activities at UC Main. It includes:

1. **User Registration & Login** - Users can register and login as admin, athlete, tournament manager, coach, or dean
2. **Department Management** - Admin can create, view, edit, and delete departments
3. **Event Management** - Tournament managers can create, view, edit, and delete events

## 🛠️ Setup Instructions (Step by Step)

### Step 1: Install XAMPP

**Where to Download XAMPP:**
- **Official Website:** https://www.apachefriends.org/
- Click "Download" button on the homepage
- Choose your operating system (Windows, Mac, or Linux)
- Download the latest version (recommended) or any version with PHP 5.5 or higher

**Version Compatibility:**
- ✅ **This code works with:** PHP 5.5, 5.6, 7.0, 7.1, 7.2, 7.3, 7.4, 8.0, 8.1, 8.2, 8.3
- ✅ **Recommended XAMPP versions:**
  - XAMPP 7.4.x (PHP 7.4) - Very stable
  - XAMPP 8.0.x (PHP 8.0) - Good performance
  - XAMPP 8.2.x (PHP 8.2) - Latest stable
- ⚠️ **Minimum requirement:** PHP 5.5 or higher
- ❌ **Will NOT work with:** PHP 5.4 or older

**Installation Steps:**
1. Download XAMPP from the official website
2. Run the installer
3. During installation, make sure to select:
   - ✅ Apache (web server)
   - ✅ MySQL (database)
   - ✅ PHP (programming language)
4. Follow the installation wizard
5. Choose installation location (default is fine: `C:\xampp` on Windows or `/Applications/XAMPP` on Mac)

**After Installation:**
- Check your PHP version by running: `http://localhost/UMIS/check_php_version.php` (after setting up the project)
- This will tell you if your version is compatible

### Step 2: Start XAMPP Services

1. Open XAMPP Control Panel
2. Click "Start" button for **Apache** (web server)
3. Click "Start" button for **MySQL** (database server)
4. Both should show green "Running" status

### Step 3: Place Your Project Files

1. Copy the entire `UMIS` folder
2. Paste it into: `C:\xampp\htdocs\` (Windows) or `/Applications/XAMPP/htdocs/` (Mac)
   - The full path should be: `C:\xampp\htdocs\UMIS\` or `/Applications/XAMPP/htdocs/UMIS/`

### Step 4: Create the Database

1. Open your web browser
2. Go to: `http://localhost/phpmyadmin`
3. Click on "New" in the left sidebar to create a new database
4. Database name: `uc_intramurals`
5. Click "Create"
6. Click on the `uc_intramurals` database in the left sidebar
7. Click on the "Import" tab at the top
8. Click "Choose File" and select the `database.sql` file from your project folder
9. Click "Go" at the bottom
10. You should see a success message

**OR** (Alternative method - Copy and paste):
1. Go to `http://localhost/phpmyadmin`
2. Click on "New" → Create database `uc_intramurals`
3. Click on the database
4. Click on "SQL" tab
5. Open the `database.sql` file in a text editor
6. Copy all the content
7. Paste it into the SQL box
8. Click "Go"

### Step 5: Configure Database Connection (if needed)

1. Open `config.php` file in your project folder
2. Check these settings (usually these are correct for XAMPP):
   ```php
   $host = "localhost";
   $dbname = "uc_intramurals";
   $username = "root";
   $password = "";  // Usually empty for XAMPP
   ```
3. If your MySQL has a password, change the `$password` value

### Step 6: Check PHP Compatibility (Optional but Recommended)

1. Open your web browser
2. Go to: `http://localhost/UMIS/check_php_version.php`
3. This will show you:
   - Your PHP version
   - If all required extensions are installed
   - If your system is compatible
4. If everything shows ✅ (green checkmarks), you're good to go!

### Step 7: Access Your Website

1. Open your web browser
2. Go to: `http://localhost/UMIS/`
3. You should see the login page!

## 🚀 How to Use the System

### First Time Setup

1. **Register a New Account:**
   - Click "Register here" on the login page
   - Fill in:
     - Username: Your ID number (e.g., `admin001`)
     - Password: Choose a password (at least 6 characters)
     - Confirm Password: Type the same password
     - Role: Select your role (admin, athlete, tournament manager, coach, or dean)
   - Click "Register"
   - Go back to login page and login

2. **Create Default Admin Account:**
   - After setting up the database, go to: `http://localhost/UMIS/setup_admin.php`
   - This will create a default admin account for you
   - Username: `admin001`
   - Password: `admin123`
   - **IMPORTANT:** After running the setup, DELETE the `setup_admin.php` file for security!
   - OR you can simply register a new admin account using the registration page

### Using the System

1. **Login:**
   - Enter your username and password
   - Click "Login"
   - You'll see the main menu

2. **Department Management (Admin Only):**
   - Click "Department Management" from the menu
   - Click "Add New Department" to create a department
   - Click "Edit" to modify a department
   - Click "Delete" to remove a department

3. **Event Management (Tournament Manager Only):**
   - Login as a tournament manager
   - Click "Event Management" from the menu
   - Click "Add New Event" to create an event
   - Fill in: Category, Event Name, Number of Participants
   - Click "Edit" to modify an event
   - Click "Delete" to remove an event

## 📁 File Structure

```
UMIS/
├── config.php              # Database connection settings
├── database.sql            # Database structure (run this in phpMyAdmin)
├── check_php_version.php   # Check if PHP version is compatible
├── setup_admin.php         # Create default admin account
├── index.php               # Main menu page
├── login.php               # Login page
├── register.php            # Registration page
├── logout.php              # Logout script
├── department_list.php     # View all departments
├── department_add.php      # Add new department
├── department_edit.php     # Edit department
├── department_delete.php   # Delete department
├── event_list.php          # View all events
├── event_add.php           # Add new event
├── event_edit.php          # Edit event
├── event_delete.php        # Delete event
└── README.md               # This file
```

## 🔑 Understanding CRUD Operations

**CRUD** stands for:
- **C**reate - Add new data (Add Department, Add Event)
- **R**ead - View data (View Departments, View Events)
- **U**pdate - Edit existing data (Edit Department, Edit Event)
- **D**elete - Remove data (Delete Department, Delete Event)

## 🐛 Troubleshooting

### Problem: "Connection failed" error
**Solution:**
- Make sure MySQL is running in XAMPP Control Panel
- Check that database name in `config.php` matches your database name
- Verify database exists in phpMyAdmin

### Problem: "404 Not Found" error
**Solution:**
- Make sure Apache is running in XAMPP Control Panel
- Check that files are in `htdocs/UMIS/` folder
- Try: `http://localhost/UMIS/login.php` directly

### Problem: Can't login
**Solution:**
- Make sure you registered first
- Check username and password are correct
- Try the default admin account: `admin001` / `admin123`

### Problem: Database errors
**Solution:**
- Make sure you imported `database.sql` file
- Check that all tables exist in phpMyAdmin
- Verify database name in `config.php`

### Problem: PHP version compatibility issues
**Solution:**
- Run `http://localhost/UMIS/check_php_version.php` to check your PHP version
- If PHP version is below 5.5, download a newer XAMPP version
- Make sure PDO and PDO_MySQL extensions are enabled (check in php.ini file)

### Problem: "Call to undefined function password_hash()" error
**Solution:**
- This means your PHP version is too old (needs PHP 5.5+)
- Download a newer XAMPP version from https://www.apachefriends.org/
- XAMPP 7.4 or higher is recommended

## 📝 Notes for Beginners

1. **PHP Files:** All files ending in `.php` contain code that runs on the server
2. **HTML/CSS:** The code inside `<!DOCTYPE html>` tags creates the webpage you see
3. **Database:** MySQL stores all your data (users, departments, events)
4. **Sessions:** PHP uses sessions to remember who is logged in
5. **Security:** Passwords are encrypted using `password_hash()` function

## 🎯 What Each File Does

- **config.php** - Connects to the database (like a phone line to your data)
- **login.php** - Checks if username/password are correct
- **register.php** - Creates new user accounts
- **index.php** - Shows the main menu after login
- **department_list.php** - Shows all departments in a table
- **department_add.php** - Form to add new department
- **department_edit.php** - Form to change department name
- **department_delete.php** - Removes department from database
- **event_list.php** - Shows all events in a table
- **event_add.php** - Form to add new event
- **event_edit.php** - Form to change event details
- **event_delete.php** - Removes event from database

## ✅ Testing Checklist

Before presenting your project, test these:

- [ ] Can register a new user
- [ ] Can login with registered user
- [ ] Can logout
- [ ] Admin can add department
- [ ] Admin can edit department
- [ ] Admin can delete department
- [ ] Tournament manager can add event
- [ ] Tournament manager can edit event
- [ ] Tournament manager can delete event
- [ ] Non-admin users can view departments (but not edit)
- [ ] Non-tournament manager users can view events (but not edit)

## 📞 Need Help?

If you encounter any issues:
1. Check that XAMPP services are running
2. Verify database is created and tables exist
3. Check browser console for errors (F12 key)
4. Make sure all files are in the correct folder

---

**Good luck with your project! 🎉**

