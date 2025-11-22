<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Events Registration System</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }
        .container {
            max-width: 1200px;
            margin: 0 auto;
            background: white;
            border-radius: 10px;
            padding: 30px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
        }
        h1 {
            text-align: center;
            color: #333;
            margin-bottom: 30px;
            font-size: 2.5em;
        }
        .menu-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-top: 30px;
        }
        .menu-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 30px;
            border-radius: 10px;
            text-align: center;
            color: white;
            text-decoration: none;
            transition: transform 0.3s, box-shadow 0.3s;
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }
        .menu-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.3);
        }
        .menu-card h2 {
            margin-bottom: 10px;
            font-size: 1.5em;
        }
        .menu-card p {
            font-size: 0.9em;
            opacity: 0.9;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Events Registration System</h1>
        <div class="menu-grid">
            <a href="events.php" class="menu-card">
                <h2>Events Management</h2>
                <p>Add, Update, Delete, View Events</p>
            </a>
            <a href="participants.php" class="menu-card">
                <h2>Participants Management</h2>
                <p>Add, Update, Delete, View Participants</p>
            </a>
            <a href="registration.php" class="menu-card">
                <h2>Participant Registration</h2>
                <p>Register participants to events</p>
            </a>
            <a href="monitoring.php" class="menu-card">
                <h2>Registration Monitoring</h2>
                <p>View registration reports and statistics</p>
            </a>
        </div>
    </div>
</body>
</html>

