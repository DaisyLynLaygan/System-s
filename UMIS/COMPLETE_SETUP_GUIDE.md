# 🚀 COMPLETE SETUP GUIDE - UC Main Intramurals System
## Step-by-Step Instructions for Complete Beginners

---

## 📋 TABLE OF CONTENTS

1. [Step 1: Check PHP Compatibility](#step-1-check-php-compatibility)
2. [Step 2: Start XAMPP Services](#step-2-start-xampp-services)
3. [Step 3: Fix MySQL Connection (If Needed)](#step-3-fix-mysql-connection-if-needed)
4. [Step 4: Create Database](#step-4-create-database)
5. [Step 5: Import Database File](#step-5-import-database-file)
6. [Step 6: Create Admin Account](#step-6-create-admin-account)
7. [Step 7: Test the System](#step-7-test-the-system)
8. [Troubleshooting](#troubleshooting)

---

## ✅ STEP 1: CHECK PHP COMPATIBILITY

**Why:** Make sure your PHP version supports all the features needed.

**How to do it:**

1. **Make sure XAMPP is installed:**
   - If not installed, download from: https://www.apachefriends.org/
   - Install it (default location is fine)

2. **Start Apache:**
   - Open **XAMPP Control Panel**
   - Click **"Start"** button next to **Apache**
   - Wait until it turns **GREEN** (Running)

3. **Check PHP version:**
   - Open your web browser
   - Type in address bar: **`http://localhost/UMIS/check_php_version.php`**
   - Press Enter

4. **What you should see:**
   - ✅ PHP Version: 7.4 or higher (or at least 5.5)
   - ✅ All extensions show green checkmarks ✅
   - ✅ All functions are available ✅

5. **If you see errors:**
   - ❌ PHP version too old → Update XAMPP
   - ❌ Extensions missing → Check XAMPP installation
   - See [Troubleshooting](#troubleshooting) section below

**✅ CHECKPOINT:** All items should show green checkmarks ✅

---

## ✅ STEP 2: START XAMPP SERVICES

**Why:** Apache (web server) and MySQL (database) need to be running for your website to work.

**How to do it:**

1. **Open XAMPP Control Panel:**
   - On Mac: Applications → XAMPP → XAMPP Control Panel
   - On Windows: Start Menu → XAMPP → XAMPP Control Panel

2. **Start Apache:**
   - Find the row labeled **"Apache"**
   - Click the **"Start"** button
   - Wait 5-10 seconds
   - Status should change to **GREEN** with text **"Running"**

3. **Start MySQL:**
   - Find the row labeled **"MySQL"**
   - Click the **"Start"** button
   - Wait 5-10 seconds
   - Status should change to **GREEN** with text **"Running"**

4. **Verify both are running:**
   - ✅ Apache: Green "Running"
   - ✅ MySQL: Green "Running"

**⚠️ IMPORTANT:** Keep XAMPP Control Panel open while using the system!

**✅ CHECKPOINT:** Both Apache and MySQL should be GREEN (Running)

---

## ✅ STEP 3: FIX MYSQL CONNECTION (IF NEEDED)

**Why:** Sometimes MySQL won't start or phpMyAdmin shows connection errors.

**If MySQL won't start:**

1. **Check for port conflicts (Mac):**
   - Open **Terminal** (Applications → Utilities → Terminal)
   - Type: `sudo lsof -i :3306`
   - Press Enter
   - If you see output, another MySQL is running
   - Stop it: `sudo /usr/local/mysql/support-files/mysql.server stop`
   - OR: `brew services stop mysql`

2. **Try starting MySQL again:**
   - Go back to XAMPP Control Panel
   - Click **"Stop"** for MySQL
   - Wait 5 seconds
   - Click **"Start"** for MySQL

**If phpMyAdmin shows connection error:**

1. **Try using 127.0.0.1 instead of localhost:**
   - Instead of: `http://localhost/phpmyadmin`
   - Try: `http://127.0.0.1/phpmyadmin`

2. **Test MySQL connection:**
   - Go to: `http://localhost/UMIS/test_mysql_connection.php`
   - This will show you exactly what's wrong
   - Follow the recommendations it gives you

**✅ CHECKPOINT:** MySQL should be running and phpMyAdmin should work

---

## ✅ STEP 4: CREATE DATABASE

**Why:** Your system needs a database to store all the data (users, departments, events, etc.).

**How to do it:**

1. **Open phpMyAdmin:**
   - Open web browser
   - Go to: **`http://localhost/phpmyadmin`**
   - OR: **`http://127.0.0.1/phpmyadmin`**

2. **Create new database:**
   - Look at the left sidebar
   - Click the **"New"** link (at the top of the sidebar)
   - OR click the **"+"** icon next to "New"

3. **Enter database name:**
   - In the "Database name" field, type: **`uc_intramurals`**
   - Make sure spelling is EXACT: `uc_intramurals`
   - Leave "Collation" as default (utf8_general_ci)

4. **Create the database:**
   - Click the **"Create"** button
   - You should see: "Database `uc_intramurals` has been created"

5. **Verify:**
   - Look at the left sidebar
   - You should see **`uc_intramurals`** listed
   - Click on it to select it

**✅ CHECKPOINT:** Database `uc_intramurals` exists in phpMyAdmin

---

## ✅ STEP 5: IMPORT DATABASE FILE

**Why:** Instead of creating tables manually, we'll import the ready-made database structure.

**How to do it:**

1. **Select the database:**
   - In phpMyAdmin, click **`uc_intramurals`** in the left sidebar
   - Make sure it's highlighted/selected

2. **Open Import tab:**
   - Look at the top menu tabs
   - Click the **"Import"** tab

3. **Choose the SQL file:**
   - Click **"Choose File"** or **"Browse"** button
   - Navigate to your project folder:
     - **Mac:** `/Applications/XAMPP/xamppfiles/htdocs/UMIS/`
     - **Windows:** `C:\xampp\htdocs\UMIS\`
   - Select the file: **`database.sql`**
   - Click **"Open"**

4. **Start the import:**
   - Scroll down to the bottom of the page
   - Click the **"Go"** button
   - Wait 5-10 seconds...

5. **Success message:**
   - You should see: **"Import has been successfully finished"**
   - You should see: **"7 queries executed"** (or similar)

6. **Verify tables were created:**
   - Look at the left sidebar
   - Click the arrow next to **`uc_intramurals`** to expand
   - You should see 7 tables:
     - ✅ registration
     - ✅ department
     - ✅ tournamentmanager
     - ✅ event
     - ✅ coach
     - ✅ dean
     - ✅ athletesprofile

**✅ CHECKPOINT:** All 7 tables are visible in phpMyAdmin

---

## ✅ STEP 6: CREATE ADMIN ACCOUNT

**Why:** You need an admin account to login and use the system.

**Method 1: Using Setup Script (Easiest)**

1. **Open setup page:**
   - Go to: **`http://localhost/UMIS/setup_admin.php`**

2. **Wait for success message:**
   - You should see: "Admin account created successfully!"
   - Username: **`admin001`**
   - Password: **`admin123`**

3. **⚠️ IMPORTANT - Delete setup file:**
   - After creating admin, DELETE `setup_admin.php` file for security
   - Or rename it to `setup_admin.php.bak`

**Method 2: Using Registration Page**

1. **Open registration page:**
   - Go to: **`http://localhost/UMIS/register.php`**

2. **Fill in the form:**
   - Username: `admin001` (or any ID number)
   - Password: `admin123` (or your choice, at least 6 characters)
   - Confirm Password: (same as password)
   - Role: Select **"Admin"** from dropdown

3. **Click Register:**
   - You should see: "Registration successful!"

**✅ CHECKPOINT:** You have an admin account ready to use

---

## ✅ STEP 7: TEST THE SYSTEM

**Why:** Make sure everything is working before you start using it.

**Test 1: Login**

1. **Open login page:**
   - Go to: **`http://localhost/UMIS/`**
   - OR: **`http://localhost/UMIS/login.php`**

2. **Login:**
   - Username: `admin001`
   - Password: `admin123`
   - Click **"Login"**

3. **You should see:**
   - Main menu page
   - Welcome message with your username
   - Menu items (Department Management, View Departments, View Events)

**Test 2: Create a Department (Admin)**

1. **From main menu:**
   - Click **"Department Management"**

2. **Add new department:**
   - Click **"➕ Add New Department"**
   - Department Name: `College of Computer Studies`
   - Click **"Save Department"**

3. **Verify:**
   - You should see the department in the list

**Test 3: Register as Tournament Manager**

1. **Logout:**
   - Click **"Logout"** button

2. **Register:**
   - Click **"Register here"**
   - Username: `tm001`
   - Password: `password123`
   - Confirm Password: `password123`
   - Role: **Tournament Manager**
   - Click **"Register"**

3. **Login as Tournament Manager:**
   - Login with: `tm001` / `password123`
   - You should see "Event Management" in the menu

**Test 4: Create an Event (Tournament Manager)**

1. **From main menu:**
   - Click **"Event Management"**

2. **Add new event:**
   - Click **"➕ Add New Event"**
   - Category: Select **"Athletic"**
   - Event Name: `Volleyball Men`
   - Number of Participants: `12`
   - Click **"Save Event"**

3. **Verify:**
   - You should see the event in the list

**✅ CHECKPOINT:** All tests pass - system is working!

---

## 🐛 TROUBLESHOOTING

### Problem: "Connection failed" error

**Symptoms:**
- Page shows: "Connection failed: ..."
- Can't connect to database

**Solutions:**
1. ✅ Check MySQL is running (GREEN in XAMPP)
2. ✅ Verify database name in `config.php` is `uc_intramurals`
3. ✅ Check database exists in phpMyAdmin
4. ✅ Try: `http://localhost/UMIS/test_mysql_connection.php` for diagnosis

---

### Problem: "404 Not Found" error

**Symptoms:**
- Page shows: "404 Not Found"
- Page doesn't load

**Solutions:**
1. ✅ Check Apache is running (GREEN in XAMPP)
2. ✅ Verify files are in correct folder:
   - Mac: `/Applications/XAMPP/xamppfiles/htdocs/UMIS/`
   - Windows: `C:\xampp\htdocs\UMIS\`
3. ✅ Try: `http://localhost/UMIS/login.php` directly

---

### Problem: Can't login

**Symptoms:**
- "Invalid username or password" error
- Login doesn't work

**Solutions:**
1. ✅ Make sure you registered first
2. ✅ Check username and password are correct
3. ✅ Try default admin: `admin001` / `admin123`
4. ✅ Check database has data (go to phpMyAdmin → registration table)

---

### Problem: MySQL won't start

**Symptoms:**
- MySQL stays "Stopped" in XAMPP
- Can't start MySQL service

**Solutions:**
1. ✅ Check port 3306 is not in use (see Step 3)
2. ✅ Restart your computer
3. ✅ Check XAMPP logs (click "Logs" button next to MySQL)
4. ✅ Reinstall XAMPP (backup htdocs folder first!)

---

### Problem: phpMyAdmin connection error

**Symptoms:**
- phpMyAdmin shows red error messages
- "Cannot connect: invalid settings"

**Solutions:**
1. ✅ Make sure MySQL is running
2. ✅ Try: `http://127.0.0.1/phpmyadmin` instead of localhost
3. ✅ Check MySQL socket path (see FIX_MYSQL_CONNECTION.md)
4. ✅ Restart MySQL service in XAMPP

---

### Problem: Import failed

**Symptoms:**
- "Import failed" message
- Tables not created

**Solutions:**
1. ✅ Make sure database `uc_intramurals` exists first
2. ✅ Check file `database.sql` is not corrupted
3. ✅ Try copy-paste method:
   - Open `database.sql` in text editor
   - Copy all content
   - Go to phpMyAdmin → SQL tab
   - Paste and click "Go"

---

## 📝 QUICK REFERENCE

| What | URL |
|------|-----|
| **Check PHP** | http://localhost/UMIS/check_php_version.php |
| **Test MySQL** | http://localhost/UMIS/test_mysql_connection.php |
| **phpMyAdmin** | http://localhost/phpmyadmin |
| **Login Page** | http://localhost/UMIS/login.php |
| **Register** | http://localhost/UMIS/register.php |
| **Setup Admin** | http://localhost/UMIS/setup_admin.php |
| **Main Menu** | http://localhost/UMIS/ |

---

## ✅ FINAL CHECKLIST

Before you start using the system, make sure:

- [ ] PHP version is compatible (checked with check_php_version.php)
- [ ] Apache is running (GREEN in XAMPP)
- [ ] MySQL is running (GREEN in XAMPP)
- [ ] Database `uc_intramurals` exists in phpMyAdmin
- [ ] All 7 tables are created (visible in phpMyAdmin)
- [ ] Admin account is created (admin001 / admin123)
- [ ] Can login successfully
- [ ] Can create a department
- [ ] Can create an event (as tournament manager)

---

## 🎉 CONGRATULATIONS!

If all checkpoints are passed, your system is ready to use!

**Next Steps:**
1. Start using the system
2. Create more users (coach, dean, athlete)
3. Add more departments and events
4. Explore all the features

**Need Help?**
- Check other guide files in the project folder
- Read README.md for more information
- Check troubleshooting section above

---

**Good luck with your project! 🚀**

