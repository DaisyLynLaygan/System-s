# 🚀 XAMPP Installation Quick Guide

## Where to Download XAMPP

**Official Website:** https://www.apachefriends.org/

### Download Steps:
1. Go to https://www.apachefriends.org/
2. Click the big **"Download"** button
3. Choose your operating system:
   - **Windows** - Download the .exe file
   - **Mac** - Download the .dmg file  
   - **Linux** - Download the .run file
4. The download will start automatically

## Version Compatibility

### ✅ This Code Works With:
- **PHP 5.5** and above
- **PHP 5.6, 7.0, 7.1, 7.2, 7.3, 7.4, 8.0, 8.1, 8.2, 8.3**

### 📦 Recommended XAMPP Versions:

| XAMPP Version | PHP Version | Status | Recommendation |
|--------------|-------------|--------|----------------|
| XAMPP 8.2.x | PHP 8.2 | ✅ Latest | Best for new projects |
| XAMPP 8.0.x | PHP 8.0 | ✅ Stable | Good performance |
| XAMPP 7.4.x | PHP 7.4 | ✅ Very Stable | Most reliable |
| XAMPP 7.3.x | PHP 7.3 | ✅ Stable | Works great |
| XAMPP 7.2.x | PHP 7.2 | ✅ Stable | Works great |
| XAMPP 7.1.x | PHP 7.1 | ✅ Stable | Works great |
| XAMPP 7.0.x | PHP 7.0 | ✅ Stable | Works great |
| XAMPP 5.6.x | PHP 5.6 | ⚠️ Old | Works but outdated |
| XAMPP 5.5.x | PHP 5.5 | ⚠️ Old | Minimum requirement |

### ❌ Will NOT Work With:
- PHP 5.4 or older
- Very old XAMPP versions (before 5.5)

## Installation Instructions

### For Windows:
1. Run the downloaded `.exe` file
2. Click "Next" through the installation wizard
3. **Important:** Make sure these are checked:
   - ✅ Apache
   - ✅ MySQL
   - ✅ PHP
   - ✅ phpMyAdmin
4. Choose installation folder (default `C:\xampp` is fine)
5. Click "Next" and wait for installation to complete
6. Click "Finish"

### For Mac:
1. Open the downloaded `.dmg` file
2. Drag XAMPP to Applications folder
3. Open Applications → XAMPP
4. Double-click "manager-osx" to start XAMPP

### For Linux:
1. Make the downloaded file executable:
   ```bash
   chmod +x xampp-linux-*.run
   ```
2. Run the installer:
   ```bash
   sudo ./xampp-linux-*.run
   ```
3. Follow the installation wizard

## After Installation

### 1. Start XAMPP:
- **Windows:** Open "XAMPP Control Panel" from Start Menu
- **Mac:** Open XAMPP from Applications
- **Linux:** Run `sudo /opt/lampp/manager-linux-x64.run`

### 2. Start Services:
- Click **"Start"** for **Apache**
- Click **"Start"** for **MySQL**
- Both should show green "Running" status

### 3. Test Installation:
- Open browser
- Go to: `http://localhost`
- You should see the XAMPP welcome page

### 4. Check PHP Version:
- After setting up your project, go to: `http://localhost/UMIS/check_php_version.php`
- This will tell you if everything is compatible

## Common Issues

### Issue: Port 80 or 443 already in use
**Solution:**
- Another program (like Skype) is using the port
- In XAMPP Control Panel, click "Config" → "httpd.conf"
- Change port from 80 to 8080
- Then access via: `http://localhost:8080/UMIS/`

### Issue: MySQL won't start
**Solution:**
- Check if another MySQL service is running
- Stop other MySQL services
- Try starting MySQL again in XAMPP

### Issue: Can't find XAMPP Control Panel
**Solution:**
- **Windows:** Search "XAMPP" in Start Menu
- **Mac:** Applications → XAMPP → manager-osx
- **Linux:** Run from terminal: `sudo /opt/lampp/manager-linux-x64.run`

## Quick Checklist

After installing XAMPP, verify:
- [ ] XAMPP Control Panel opens
- [ ] Apache starts successfully (green)
- [ ] MySQL starts successfully (green)
- [ ] `http://localhost` shows XAMPP welcome page
- [ ] `http://localhost/phpmyadmin` opens phpMyAdmin
- [ ] PHP version is 5.5 or higher (check with `check_php_version.php`)

## Need Help?

If you encounter issues:
1. Check the XAMPP Control Panel for error messages
2. Make sure no other web servers are running
3. Check firewall settings (may block Apache/MySQL)
4. Try restarting your computer
5. Reinstall XAMPP if problems persist

---

**Remember:** Always download XAMPP from the official website (apachefriends.org) to avoid viruses or malware!

