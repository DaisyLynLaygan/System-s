# 📥 How to Import database.sql File

## ✅ METHOD 1: Using phpMyAdmin (EASIEST - Recommended)

### Step-by-Step:

1. **Make sure MySQL is running** in XAMPP Control Panel (should be GREEN)

2. **Open phpMyAdmin:**
   - Go to: `http://localhost/phpmyadmin`
   - OR: `http://127.0.0.1/phpmyadmin`

3. **Create the database:**
   - Click **"New"** in the left sidebar
   - Database name: **`uc_intramurals`**
   - Collation: **`utf8_general_ci`** (or leave default)
   - Click **"Create"** button

4. **Select the database:**
   - Click on **`uc_intramurals`** in the left sidebar (it should be highlighted)

5. **Import the SQL file:**
   - Click the **"Import"** tab at the top menu
   - Click **"Choose File"** or **"Browse"** button
   - Navigate to your project folder:
     - `/Applications/XAMPP/xamppfiles/htdocs/UMIS/`
   - Select **`database.sql`** file
   - Click **"Open"**

6. **Start the import:**
   - Scroll down to the bottom
   - Click **"Go"** button
   - Wait a few seconds...

7. **Success!** ✅
   - You should see: **"Import has been successfully finished"**
   - You should see all tables in the left sidebar:
     - ✅ registration
     - ✅ department
     - ✅ tournamentmanager
     - ✅ event
     - ✅ coach
     - ✅ dean
     - ✅ athletesprofile

---

## ✅ METHOD 2: Using MySQL Command Line (Alternative)

If phpMyAdmin doesn't work, use Terminal:

1. **Open Terminal** (Applications → Utilities → Terminal)

2. **Navigate to XAMPP bin folder:**
   ```bash
   cd /Applications/XAMPP/xamppfiles/bin
   ```

3. **Import the database:**
   ```bash
   ./mysql -u root -e "CREATE DATABASE IF NOT EXISTS uc_intramurals;"
   ./mysql -u root uc_intramurals < /Applications/XAMPP/xamppfiles/htdocs/UMIS/database.sql
   ```

4. **Verify it worked:**
   ```bash
   ./mysql -u root -e "USE uc_intramurals; SHOW TABLES;"
   ```
   
   You should see all 7 tables listed!

---

## ✅ METHOD 3: Copy-Paste SQL (If Import Fails)

If import button doesn't work, you can copy-paste:

1. **Open `database.sql`** in a text editor
2. **Select ALL** (Cmd+A) and **Copy** (Cmd+C)
3. **Go to phpMyAdmin:**
   - Select `uc_intramurals` database
   - Click **"SQL"** tab
4. **Paste** the entire SQL code (Cmd+V)
5. **Click "Go"** button

---

## 🎯 What the database.sql File Contains:

- ✅ Creates database: `uc_intramurals`
- ✅ Creates 7 tables:
  1. registration
  2. department
  3. tournamentmanager
  4. event
  5. coach
  6. dean
  7. athletesprofile
- ✅ Sets up foreign keys and relationships
- ✅ Inserts sample admin account (admin001 / admin123)
- ✅ Inserts sample department

---

## ✅ Verify Import Was Successful:

After importing, check:

1. **In phpMyAdmin:**
   - Click `uc_intramurals` database
   - You should see 7 tables in the left sidebar
   - Click on `registration` table → Browse → You should see 1 admin account

2. **Test in your app:**
   - Go to: `http://localhost/UMIS/login.php`
   - Try logging in with: `admin001` / `admin123`
   - If it works, database is imported correctly! ✅

---

## 🐛 Troubleshooting:

### Problem: "Import failed" or "Error"
**Solution:**
- Make sure database `uc_intramurals` exists first
- Check file size (should be small, not corrupted)
- Try Method 2 (command line) or Method 3 (copy-paste)

### Problem: "Table already exists"
**Solution:**
- Database was partially imported before
- Drop all tables first:
  - In phpMyAdmin → Select database → Click "Operations" tab
  - Scroll down → Click "Drop the database (DROP)"
  - Create new database and import again

### Problem: "Access denied"
**Solution:**
- Make sure MySQL is running in XAMPP
- Default username is `root` with no password
- If you set a password, you'll need to update `config.php`

---

## 📝 Quick Checklist:

- [ ] MySQL is running (GREEN in XAMPP)
- [ ] Database `uc_intramurals` is created
- [ ] Imported `database.sql` file
- [ ] See 7 tables in phpMyAdmin
- [ ] Can login with admin001 / admin123

---


