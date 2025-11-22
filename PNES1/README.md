# Philippine National Election System

A complete CRUD system for managing elections, built with PHP and MySQL.

## Features

### Backend
- MySQL Database with 4 main tables:
  - **Positions** (posID, posName, numOfPositions, posStat)
  - **Voters** (voterID, voterPass, voterFName, voterMName, voterLName, voterStat, voted)
  - **Candidates** (candID, candName, candMName, candLName, posID, candStat)
  - **Votes** (posID, voterID, candID)

### Frontend Modules

1. **Positions Management** (Weight: 3)
   - Add position
   - Update position
   - Deactivate/Activate position

2. **Candidates Management** (Weight: 3)
   - Add candidate
   - Update candidate
   - Deactivate/Activate candidate

3. **Voters Management** (Weight: 3)
   - Add voter
   - Update voter
   - Deactivate/Activate voter

4. **Voting/Votation UI** (Weight: 4)
   - Voter login with voterID and voterPass
   - Vote for candidates per position
   - Validation: Voter must be active, not voted yet, and votes must not exceed numOfPositions

5. **Election Results UI** (Weight: 3)
   - Display total votes per candidate
   - Display voting percentage per candidate

6. **Election Winners UI** (Weight: 4)
   - Display winners per position
   - Show top N winners for positions with multiple winners
   - Display in descending order by votes

## Installation

### Requirements
- XAMPP (PHP 5.6+ and MySQL)
- Web browser

### Setup Steps

1. **Import Database**
   - Open phpMyAdmin (http://localhost/phpmyadmin)
   - Create a new database named `election_db`
   - Import the `Election.sql` file

2. **Configure Database Connection**
   - Open `config.php`
   - Update database credentials if needed (default XAMPP settings should work):
     ```php
     define('DB_HOST', 'localhost');
     define('DB_USER', 'root');
     define('DB_PASS', '');
     define('DB_NAME', 'election_db');
     ```

3. **Access the System**
   - Open browser and go to: `http://localhost/PNES/`
   - Login with:
     - **Admin**: username: `admin`, password: `admin123`
     - **Voter**: username: `V001`, password: `pass123`

## File Structure

```
PNES/
├── config.php              # Database configuration and connection
├── index.php               # Login page (Admin & Voter)
├── admin_dashboard.php     # Admin main menu
├── positions.php           # Positions management
├── candidates.php          # Candidates management
├── voters.php              # Voters management
├── voting.php              # Voting interface for voters
├── results.php             # Election results display
├── winners.php             # Election winners display
├── logout.php              # Logout script
├── Election.sql            # Database schema and sample data
└── README.md               # This file
```

## Code Features

- **Beginner-friendly**: Well-commented code, easy to understand
- **PHP Version Compatibility**: Works with PHP 5.6+ (compatibility check included)
- **Security**: Basic SQL injection protection using mysqli_real_escape_string
- **User-friendly UI**: Clean, modern interface
- **Validation**: Proper form validation and vote checking

## Testing

1. Login as admin and create positions, candidates, and voters
2. Login as a voter and cast votes
3. View results and winners as admin

## Notes

- The system checks PHP version compatibility on startup
- All database operations use prepared statements or escaped strings
- Session management for authentication
- Vote validation ensures voters can't vote twice or exceed position limits

## Support

For issues or questions, check:
- PHP version compatibility (must be 5.6+)
- MySQL service running in XAMPP
- Database imported correctly
- File permissions

