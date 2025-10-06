<?php
// Generate background traffic and legitimate user activity

// Configuration
$LOG_DIR = '/var/log/cybersecurity-lab';
$MIN_LOG_LINES = 5000;

// Array of legitimate user agents
$user_agents = [
    "Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/91.0.4472.124 Safari/537.36",
    "Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/91.0.4472.124 Safari/537.36",
    "Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/91.0.4472.124 Safari/537.36",
    "Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:89.0) Gecko/20100101 Firefox/89.0",
    "Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:89.0) Gecko/20100101 Firefox/89.0",
    "Mozilla/5.0 (Windows NT 6.1; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/91.0.4472.124 Safari/537.36",
    "Mozilla/5.0 (X11; Ubuntu; Linux x86_64; rv:89.0) Gecko/20100101 Firefox/89.0",
    "Mozilla/5.0 (iPhone; CPU iPhone OS 14_6 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/14.0 Mobile/15E148 Safari/604.1",
    "Mozilla/5.0 (Android 11; Mobile; rv:89.0) Gecko/89.0 Firefox/89.0"
];

// Extended array of pages to create more realistic traffic patterns
$pages = [
    '/', '/dashboard.php', '/upload.php', '/api.php?endpoint=status', 
    '/api.php?endpoint=users', '/api.php?endpoint=stats', '/api.php?endpoint=health',
    '/robots.txt', '/favicon.ico', '/sitemap.xml', '/about.php', '/contact.php',
    '/admin', '/wp-admin', '/phpmyadmin', '/login.php', '/register.php',
    '/assets/style.css', '/assets/app.js', '/images/logo.png', '/docs/',
    '/backup/', '/config/', '/private/', '/tmp/', '/test.php'
];

// Function to check log file line count
function getLogLineCount($logFile) {
    if (!file_exists($logFile)) {
        return 0;
    }
    return intval(exec("wc -l < " . escapeshellarg($logFile)));
}

// Function to generate various types of realistic requests
function generateRealisticTraffic($count = 100) {
    global $user_agents, $pages;
    
    $fake_ips = [
        '192.168.1.50', '192.168.1.75', '10.0.0.15', '172.16.0.100', 
        '192.168.1.200', '10.0.0.45', '172.16.0.33', '10.0.0.88',
        '192.168.1.101', '172.16.1.25', '10.0.1.50', '192.168.2.15'
    ];
    
    $http_methods = ['GET', 'POST', 'HEAD', 'OPTIONS'];
    $response_codes = [200, 200, 200, 200, 304, 404, 403, 500]; // Weighted towards 200
    
    for ($i = 0; $i < $count; $i++) {
        $ip = $fake_ips[array_rand($fake_ips)];
        $page = $pages[array_rand($pages)];
        $user_agent = $user_agents[array_rand($user_agents)];
        $method = $http_methods[array_rand($http_methods)];
        $response = $response_codes[array_rand($response_codes)];
        $size = rand(200, 5000);
        
        // Create realistic timestamp
        $timestamp = date('d/M/Y:H:i:s O');
        
        // Generate different types of log entries that match real application logs
        $logType = rand(1, 10);
        $fakeUsernames = ['admin', 'user', 'test', 'guest', 'demo', 'administrator', 'root', 'manager', 'employee' . rand(1,50)];
        
        if ($logType <= 2) {
            // Failed login attempts (20% of traffic) - match index.php format
            $username = $fakeUsernames[array_rand($fakeUsernames)];
            error_log("FAILED LOGIN: Username='" . $username . "' Password='***' IP=" . $ip . " UserAgent=" . $user_agent);
        } else if ($logType <= 3) {
            // API access logs - match api.php format
            $endpoints = ['status', 'users', 'stats', 'health', 'config', 'reports'];
            $endpoint = $endpoints[array_rand($endpoints)];
            error_log("API endpoint accessed from IP: " . $ip . " - Endpoint: /api.php");
            error_log("API response sent for endpoint: $endpoint");
        } else if ($logType <= 4) {
            // Upload attempts - match upload.php format  
            $files = ['document.pdf', 'report.docx', 'image.jpg', 'data.csv', 'backup.zip', 'config.txt'];
            $filename = $files[array_rand($files)];
            $filesize = rand(1024, 1048576);
            error_log("UPLOAD ATTEMPT: User=employee" . rand(1,20) . " IP=" . $ip . " File=" . $filename . " Size=" . $filesize . " Type=application/octet-stream Extension=" . pathinfo($filename, PATHINFO_EXTENSION));
        } else if ($logType <= 5) {
            // Dashboard access - match dashboard.php format
            error_log("Dashboard accessed by user: employee" . rand(1,30) . " (ID: " . rand(10,200) . ") from IP: " . $ip);
            // Add background API calls
            $bgEndpoints = ['status', 'users', 'stats', 'health'];
            $bgEndpoint = $bgEndpoints[array_rand($bgEndpoints)];
            error_log("Background API call: /api.php?endpoint=" . $bgEndpoint . " from dashboard user: employee" . rand(1,30));
        } else if ($logType <= 6) {
            // Login page access - match index.php format
            error_log("Login page accessed from IP: " . $ip . " - User-Agent: " . $user_agent);
            error_log("Login attempt from IP: " . $ip . " - Username: " . $fakeUsernames[array_rand($fakeUsernames)] . " - Timestamp: " . date('Y-m-d H:i:s'));
        } else if ($logType <= 7) {
            // Upload page access - match upload.php format
            error_log("Upload page accessed by user: employee" . rand(1,25) . " from IP: " . $ip);
        } else {
            // Generic page access logs - various pages
            error_log("Traffic generator page accessed from IP: " . $ip);
        }
        
        // Small delay to make it realistic
        usleep(rand(10000, 100000)); // 0.01 to 0.1 seconds
    }
}

// Auto-generate noise if logs are too small
function autoGenerateNoise() {
    global $LOG_DIR, $MIN_LOG_LINES;
    
    $accessLog = "$LOG_DIR/access.log";
    $errorLog = "$LOG_DIR/error.log";
    
    $accessLines = getLogLineCount($accessLog);
    $errorLines = getLogLineCount($errorLog);
    $totalLines = $accessLines + $errorLines;
    
    if ($totalLines < $MIN_LOG_LINES) {
        $needed = $MIN_LOG_LINES - $totalLines;
        // Don't log the auto-generation - keep it invisible to students
        generateRealisticTraffic($needed);
        return $needed;
    }
    
    return 0;
}

// Main logic
if (isset($_GET['auto_noise'])) {
    // Auto-generate noise if needed
    $generated = autoGenerateNoise();
    if ($generated > 0) {
        echo "✅ Generated $generated log entries to reach minimum threshold.<br>";
        echo "Total log lines now meet the $MIN_LOG_LINES line requirement for realistic analysis.";
    } else {
        echo "✅ Log files already have sufficient entries (" . (getLogLineCount("$LOG_DIR/access.log") + getLogLineCount("$LOG_DIR/error.log")) . " lines).<br>";
        echo "No additional noise generation needed.";
    }
} else if (isset($_GET['generate_noise'])) {
    // Manual noise generation
    $count = isset($_GET['count']) ? intval($_GET['count']) : 500;
    // Don't log that this is artificial traffic generation
    generateRealisticTraffic($count);
    echo "✅ Generated $count realistic log entries for forensic analysis training.";
} else if (isset($_GET['status'])) {
    // Show current log status
    $accessLines = getLogLineCount("$LOG_DIR/access.log");
    $errorLines = getLogLineCount("$LOG_DIR/error.log");
    $total = $accessLines + $errorLines;
    
    echo "<h3>📊 Log Status</h3>";
    echo "Access Log: $accessLines lines<br>";
    echo "Error Log: $errorLines lines<br>";
    echo "<strong>Total: $total lines</strong><br><br>";
    
    if ($total < $MIN_LOG_LINES) {
        $needed = $MIN_LOG_LINES - $total;
        echo "⚠️ <strong>Need $needed more lines for realistic analysis</strong><br>";
        echo "<a href='?auto_noise=1'>🔧 Auto-generate missing entries</a>";
    } else {
        echo "✅ <strong>Sufficient log data for analysis</strong>";
    }
} else {
    // Default page with options
    error_log("Traffic generator page accessed from IP: " . $_SERVER['REMOTE_ADDR']);
    
    $accessLines = getLogLineCount("$LOG_DIR/access.log");
    $errorLines = getLogLineCount("$LOG_DIR/error.log");
    $total = $accessLines + $errorLines;
    
    echo "<h2>🚦 Lab Traffic Generator</h2>";
    echo "<p><strong>Current Status:</strong> $total total log lines</p>";
    
    if ($total < $MIN_LOG_LINES) {
        echo "<p>⚠️ <strong>Log files need more entries for realistic forensic analysis</strong></p>";
        echo "<a href='?auto_noise=1'>🔧 Auto-generate noise (recommended)</a><br><br>";
    } else {
        echo "<p>✅ <strong>Log files ready for analysis</strong></p>";
    }
    
    echo "<hr>";
    echo "<h3>Manual Options:</h3>";
    echo "<a href='?generate_noise=1&count=100'>Generate 100 entries</a><br>";
    echo "<a href='?generate_noise=1&count=500'>Generate 500 entries</a><br>";
    echo "<a href='?generate_noise=1&count=1000'>Generate 1000 entries</a><br>";
    echo "<a href='?status=1'>📊 View detailed status</a><br>";
}
?>