# 🔧 Fix MySQL Connection Error in phpMyAdmin

## Error You're Seeing:
- "MySQL said: Cannot connect: invalid settings"
- "No such file or directory" (HY000/2002)
- "Connection for controluser failed"

## ✅ SOLUTION STEPS:

### Step 1: Check if MySQL is Running
1. Open **XAMPP Control Panel**
2. Look at the **MySQL** row
3. If it shows **"Stopped"** or **"Not Running"**:
   - Click the **"Start"** button
   - Wait for it to turn **GREEN**
   - If it doesn't start, see Step 2 below

### Step 2: If MySQL Won't Start

**On Mac, try these:**

**Option A: Check Port Conflict**
1. Open **Terminal** (Applications → Utilities → Terminal)
2. Type: `sudo lsof -i :3306`
3. If something is using port 3306, you'll see output
4. If MySQL is already running elsewhere, stop it:
   ```bash
   sudo /usr/local/mysql/support-files/mysql.server stop
   ```
   OR
   ```bash
   brew services stop mysql
   ```

**Option B: Check MySQL Socket Location (Mac)**
1. In XAMPP Control Panel, click **"Config"** next to MySQL
2. Select **"my.cnf"**
3. Look for `socket =` line
4. It should be: `socket = /Applications/XAMPP/xamppfiles/var/mysql/mysql.sock`
5. If different, update it

**Option C: Restart XAMPP Services**
1. In XAMPP Control Panel:
   - Click **"Stop"** for MySQL
   - Wait 5 seconds
   - Click **"Start"** for MySQL
   - Wait for GREEN status

### Step 3: Fix phpMyAdmin Configuration (If Still Not Working)

**On Mac, the socket path might be wrong:**

1. Find phpMyAdmin config file:
   - Location: `/Applications/XAMPP/xamppfiles/phpmyadmin/config.inc.php`
   - OR: `/Applications/XAMPP/xamppfiles/etc/phpmyadmin/config.inc.php`

2. Open the file in a text editor

3. Look for these lines:
   ```php
   $cfg['Servers'][$i]['host'] = '127.0.0.1';
   $cfg['Servers'][$i]['socket'] = '';
   ```

4. Change to:
   ```php
   $cfg['Servers'][$i]['host'] = '127.0.0.1';
   $cfg['Servers'][$i]['socket'] = '/Applications/XAMPP/xamppfiles/var/mysql/mysql.sock';
   ```

5. Save the file

6. Refresh phpMyAdmin in browser

### Step 4: Alternative - Use 127.0.0.1 Instead of localhost

Sometimes "localhost" uses socket, but "127.0.0.1" uses TCP/IP:

1. Instead of: `http://localhost/phpmyadmin`
2. Try: `http://127.0.0.1/phpmyadmin`

### Step 5: Check MySQL Logs

If still not working, check the error log:

1. In XAMPP Control Panel, click **"Logs"** next to MySQL
2. Look for error messages
3. Common errors:
   - Port already in use → Stop other MySQL instance
   - Permission denied → Run XAMPP with proper permissions
   - Socket file missing → MySQL didn't start properly

---

## 🎯 QUICK FIX CHECKLIST:

- [ ] MySQL is GREEN (Running) in XAMPP Control Panel
- [ ] No other MySQL instance running (check port 3306)
- [ ] Tried restarting MySQL service
- [ ] Tried using `127.0.0.1` instead of `localhost`
- [ ] Checked socket path in phpMyAdmin config
- [ ] Checked MySQL logs for errors

---

## 💡 COMMON MAC-SPECIFIC ISSUES:

### Issue 1: macOS Built-in MySQL Conflict
If you have MySQL installed via Homebrew or macOS, it might conflict:

**Solution:**
```bash
# Stop Homebrew MySQL
brew services stop mysql

# Stop macOS MySQL
sudo /usr/local/mysql/support-files/mysql.server stop
```

### Issue 2: Permission Issues
XAMPP might need proper permissions:

**Solution:**
1. Right-click XAMPP Control Panel
2. Select "Open" (if macOS blocks it)
3. Or run: `sudo /Applications/XAMPP/xamppfiles/xampp startmysql`

### Issue 3: Port 3306 Already in Use
Another application is using MySQL port:

**Solution:**
```bash
# Find what's using port 3306
sudo lsof -i :3306

# Kill the process (replace PID with actual number)
kill -9 PID
```

---

## 🔄 ALTERNATIVE: Use MySQL Command Line

If phpMyAdmin still doesn't work, you can create the database using command line:

1. Open Terminal
2. Navigate to XAMPP:
   ```bash
   cd /Applications/XAMPP/xamppfiles/bin
   ```
3. Run MySQL:
   ```bash
   ./mysql -u root
   ```
4. Create database:
   ```sql
   CREATE DATABASE uc_intramurals;
   USE uc_intramurals;
   ```
5. Then import the SQL file:
   ```bash
   ./mysql -u root uc_intramurals < /Applications/XAMPP/xamppfiles/htdocs/UMIS/database.sql
   ```

---

## ✅ TEST IF IT'S WORKING:

1. MySQL shows GREEN in XAMPP Control Panel
2. Go to: `http://localhost/phpmyadmin`
3. You should see the phpMyAdmin interface (no errors)
4. You should see `uc_intramurals` database in the left sidebar

---

## 📞 Still Not Working?

If none of these work, try:
1. Restart your Mac
2. Reinstall XAMPP (backup your htdocs folder first!)
3. Check XAMPP version compatibility with your macOS version

---

**Most common fix: Just make sure MySQL is GREEN (Running) in XAMPP Control Panel!** ✅

