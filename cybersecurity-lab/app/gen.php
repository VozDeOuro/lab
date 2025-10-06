<?php
// Log access to this "discovery" page
error_log("Gen page accessed from IP: " . $_SERVER['REMOTE_ADDR'] . " - User-Agent: " . ($_SERVER['HTTP_USER_AGENT'] ?? 'Unknown'));

// Auto-generate some realistic traffic when someone discovers this page
$LOG_DIR = '/var/log/cybersecurity-lab';

// Simulate some legitimate employee activity
$employees = ['sarah.johnson', 'mike.chen', 'emma.davis', 'john.smith', 'lisa.wong', 'david.brown'];
$activities = [
    'Dashboard accessed',
    'Report generated',
    'File uploaded',
    'Settings updated',
    'Data exported',
    'Profile modified'
];

for ($i = 0; $i < 20; $i++) {
    $employee = $employees[array_rand($employees)];
    $activity = $activities[array_rand($activities)];
    $timestamp = date('Y-m-d H:i:s', time() - rand(0, 86400)); // Random time in last 24h
    
    error_log("Employee activity: $activity by user: $employee - Timestamp: $timestamp");
    usleep(50000); // Small delay
}

// Some failed login attempts
$failed_users = ['admin', 'administrator', 'test', 'guest', 'demo'];
for ($i = 0; $i < 5; $i++) {
    $user = $failed_users[array_rand($failed_users)];
    $ip = '192.168.1.' . rand(100, 200);
    error_log("FAILED LOGIN: Username='$user' Password='***' IP=$ip UserAgent=Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36");
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SecureCorp - Gen Portal</title>
    <style>
        body {
            font-family: 'Courier New', monospace;
            background-color: #0d1117;
            color: #c9d1d9;
            margin: 0;
            padding: 2rem;
            line-height: 1.6;
        }
        
        .container {
            max-width: 800px;
            margin: 0 auto;
        }
        
        .header {
            text-align: center;
            margin-bottom: 2rem;
            border-bottom: 1px solid #30363d;
            padding-bottom: 1rem;
        }
        
        .header h1 {
            color: #58a6ff;
            margin: 0;
        }
        
        .content {
            background-color: #161b22;
            border: 1px solid #30363d;
            border-radius: 8px;
            padding: 2rem;
            margin-bottom: 2rem;
        }
        
        .status {
            background-color: #0d1117;
            border-left: 3px solid #238636;
            padding: 1rem;
            margin: 1rem 0;
        }
        
        .info-box {
            background-color: #0d1117;
            border-left: 3px solid #1f6feb;
            padding: 1rem;
            margin: 1rem 0;
        }
        
        .code-block {
            background-color: #0d1117;
            border: 1px solid #30363d;
            border-radius: 6px;
            padding: 1rem;
            overflow-x: auto;
            font-family: 'Courier New', monospace;
            font-size: 0.9rem;
        }
        
        a {
            color: #58a6ff;
            text-decoration: none;
        }
        
        a:hover {
            text-decoration: underline;
        }
        
        .back-link {
            display: inline-block;
            margin-top: 1rem;
            padding: 0.5rem 1rem;
            background-color: #21262d;
            border: 1px solid #30363d;
            border-radius: 6px;
            color: #c9d1d9;
            text-decoration: none;
        }
        
        .back-link:hover {
            background-color: #30363d;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>📊 SecureCorp Generation Portal</h1>
            <p>Internal Systems Dashboard</p>
        </div>
        
        <div class="content">
            <div class="status">
                <strong>✅ System Status:</strong> All services operational
            </div>
            
            <h3>🔧 System Information</h3>
            <div class="code-block">
Server: web-server-01<br>
Status: Active<br>
Uptime: <?php echo rand(10, 99); ?> days<br>
Load: <?php echo number_format(rand(1, 300)/100, 2); ?><br>
Memory: <?php echo rand(60, 85); ?>% used<br>
Disk: <?php echo rand(45, 75); ?>% used
            </div>
            
            <div class="info-box">
                <strong>ℹ️ Note:</strong> This portal is for authorized personnel only. All activities are logged and monitored.
            </div>
            
            <h3>📈 Recent Activity</h3>
            <div class="code-block">
<?php
$activities = [
    '[' . date('H:i:s') . '] User sarah.johnson logged in',
    '[' . date('H:i:s', time()-300) . '] Report generated: monthly_stats.pdf',  
    '[' . date('H:i:s', time()-600) . '] Database backup completed',
    '[' . date('H:i:s', time()-900) . '] System health check: OK',
    '[' . date('H:i:s', time()-1200) . '] API endpoint /stats accessed',
];

foreach ($activities as $activity) {
    echo htmlspecialchars($activity) . "<br>";
}
?>
            </div>
            
            <h3>🌐 Available Services</h3>
            <ul>
                <li><a href="/api.php?endpoint=status">System Status API</a></li>
                <li><a href="/api.php?endpoint=users">User Management</a></li>
                <li><a href="/api.php?endpoint=stats">Statistics Dashboard</a></li>
                <li><a href="/dashboard.php">Employee Portal</a> (requires authentication)</li>
            </ul>
            
            <div class="info-box">
                <strong>🔐 Security Notice:</strong> Employee portal access requires valid credentials. 
                Contact IT support for account issues.
            </div>
        </div>
        
        <a href="landing.php" class="back-link">← Back to Main Site</a>
    </div>
</body>
</html>