<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    error_log("Unauthorized access attempt to dashboard from IP: " . $_SERVER['REMOTE_ADDR']);
    header("Location: login.php");
    exit();
}

$username = $_SESSION['username'];

// Log successful dashboard access
error_log("Dashboard accessed by user: " . $username . " (ID: " . $_SESSION['user_id'] . ") from IP: " . $_SERVER['REMOTE_ADDR']);

// Generate some background API calls (simulate AJAX requests)
$background_endpoints = ['status', 'users', 'stats', 'health'];
foreach ($background_endpoints as $endpoint) {
    error_log("Background API call: /api.php?endpoint=" . $endpoint . " from dashboard user: " . $username);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SecureCorp Dashboard</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f8f9fa;
            margin: 0;
            padding: 0;
        }
        
        .header {
            background-color: #007bff;
            color: white;
            padding: 1rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .header h1 {
            margin: 0;
        }
        
        .user-info {
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        
        .main-content {
            max-width: 800px;
            margin: 2rem auto;
            padding: 0 1rem;
        }
        
        .welcome-card {
            background: white;
            padding: 2rem;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            margin-bottom: 2rem;
        }
        
        .features {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1rem;
        }
        
        .feature-card {
            background: white;
            padding: 1.5rem;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            text-align: center;
        }
        
        .feature-card h3 {
            color: #333;
            margin-bottom: 1rem;
        }
        
        .btn {
            display: inline-block;
            padding: 0.75rem 1.5rem;
            background-color: #007bff;
            color: white;
            text-decoration: none;
            border-radius: 4px;
            margin: 0.5rem;
        }
        
        .btn:hover {
            background-color: #0056b3;
        }
        
        .btn-secondary {
            background-color: #6c757d;
        }
        
        .btn-secondary:hover {
            background-color: #545b62;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>SecureCorp Employee Portal</h1>
        <div class="user-info">
            <span>Welcome, <?php echo htmlspecialchars($username); ?>!</span>
            <a href="logout.php" class="btn btn-secondary">Logout</a>
        </div>
    </div>
    
    <div class="main-content">
        <div class="welcome-card">
            <h2>Dashboard</h2>
            <p>Welcome to the SecureCorp employee portal. Here you can access various company resources and tools.</p>
        </div>
        
        <div class="features">
            <div class="feature-card">
                <h3>File Manager</h3>
                <p>Upload and manage your work files securely.</p>
                <a href="upload.php" class="btn">Access File Manager</a>
            </div>
            
            <div class="feature-card">
                <h3>Employee Directory</h3>
                <p>Find contact information for your colleagues.</p>
                <a href="#" class="btn" onclick="alert('Feature coming soon!')">View Directory</a>
            </div>
            
            <div class="feature-card">
                <h3>Timesheet</h3>
                <p>Track your working hours and submit timesheets.</p>
                <a href="#" class="btn" onclick="alert('Feature coming soon!')">Open Timesheet</a>
            </div>
            
            <div class="feature-card">
                <h3>Company News</h3>
                <p>Stay updated with the latest company announcements.</p>
                <a href="#" class="btn" onclick="alert('Feature coming soon!')">Read News</a>
            </div>
        </div>
    </div>
</body>
</html>