<?php
session_start();

// Only redirect if already logged in AND it's not a POST request (to avoid breaking SQLMap)
if (isset($_SESSION['user_id']) && $_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: dashboard.php");
    exit();
}

$error_message = "";

// Log every access to the login page
error_log("Login page accessed from IP: " . $_SERVER['REMOTE_ADDR'] . " - User-Agent: " . ($_SERVER['HTTP_USER_AGENT'] ?? 'Unknown'));

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Capture database connection errors without showing them to user
    ob_start();
    include 'db_connect.php';
    $db_output = ob_get_clean();
    
    // Check if database connection failed
    if (!isset($conn) || $conn->connect_error) {
        http_response_code(500);
        $error_message = "Database connection error. Please contact administrator.";
        error_log("Database connection failed: " . ($conn->connect_error ?? 'Unknown error'));
    } else {
        $username = $_POST['username'];
        $password = $_POST['password'];
        
        // Basic WAF - Block common SQL injection patterns (but allow some for educational purposes)
        $blocked_patterns = [
            '/or\s+1\s*=\s*1/i',
            // '/union\s+select/i',  // Commented out to allow UNION-based attacks for faster results
            '/--\s*$/i',
            '/#.*$/i',
            '/\/\*.*\*\//i',
            '/;\s*drop/i',
            '/;\s*delete/i',
            '/;\s*insert/i',
            '/;\s*update/i'
        ];
        
        $blocked = false;
        foreach ($blocked_patterns as $pattern) {
            if (preg_match($pattern, $username) || preg_match($pattern, $password)) {
                $blocked = true;
                break;
            }
        }
        
        if ($blocked) {
            http_response_code(403);
            $error_message = "Security violation detected. Request blocked.";
            error_log("BLOCKED ATTACK: Basic SQL injection patterns detected from IP: " . $_SERVER['REMOTE_ADDR'] . " - Username: " . $username);
        } else {
            // Log all login attempts (both legitimate and malicious)
            error_log("Login attempt from IP: " . $_SERVER['REMOTE_ADDR'] . " - Username: " . $username . " - Timestamp: " . date('Y-m-d H:i:s'));
            
            // VULNERABLE SQL QUERY - This is intentionally vulnerable to SQL injection
            // Simple injection point for easy UNION attacks: ' UNION SELECT 1,2 -- 
            $sql = "SELECT id, username FROM users WHERE username = '$username' AND password = '$password'";
            
            // Log the SQL query for educational purposes (normally never do this!)
            error_log("SQL Query executed: " . $sql);
            
            $result = $conn->query($sql);
    
    // Check if we got results and set appropriate HTTP status codes
    if ($result && $result->num_rows > 0) {
        $user = $result->fetch_assoc();
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        
        // Return 200 OK for successful login
        http_response_code(200);
        $login_success = true;
        error_log("SUCCESSFUL LOGIN: Username='" . $user['username'] . "' IP=" . $_SERVER['REMOTE_ADDR']);
    } else {
        // Return 401 Unauthorized for failed login
        http_response_code(401);
        $error_message = "Invalid username or password!";
        $login_success = false;
        
        // Log failed login attempt with more details
        error_log("FAILED LOGIN: Username='" . $username . "' Password='" . substr($password, 0, 3) . "***' IP=" . $_SERVER['REMOTE_ADDR'] . " UserAgent=" . ($_SERVER['HTTP_USER_AGENT'] ?? 'Unknown'));
        
        // Log potential SQL injection attempts
        if (strpos($username, "'") !== false || strpos($password, "'") !== false) {
            error_log("SECURITY ALERT: Potential SQL injection in login form from IP: " . $_SERVER['REMOTE_ADDR'] . " - Payload detected in username/password fields");
        }
            }
            
            // Removed timing delay for faster SQLMap execution
            // if (strpos($username, "'") !== false || strpos($password, "'") !== false) {
            //     usleep(200000); // 0.2 second delay for injection attempts to help with timing detection
            // }
            
            $conn->close();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SecureCorp Login Portal</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }
        
        .login-container {
            background-color: white;
            padding: 2rem;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            width: 300px;
        }
        
        .logo {
            text-align: center;
            margin-bottom: 2rem;
        }
        
        .logo h1 {
            color: #333;
            margin: 0;
        }
        
        .form-group {
            margin-bottom: 1rem;
        }
        
        label {
            display: block;
            margin-bottom: 0.5rem;
            color: #333;
        }
        
        input[type="text"], input[type="password"] {
            width: 100%;
            padding: 0.75rem;
            border: 1px solid #ddd;
            border-radius: 4px;
            box-sizing: border-box;
        }
        
        .login-btn {
            width: 100%;
            padding: 0.75rem;
            background-color: #007bff;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 1rem;
        }
        
        .login-btn:hover {
            background-color: #0056b3;
        }
        
        .error {
            color: #dc3545;
            margin-top: 1rem;
            text-align: center;
        }
        
        .setup-link {
            text-align: center;
            margin-top: 1rem;
            font-size: 0.9rem;
        }
        
        .setup-link a {
            color: #007bff;
            text-decoration: none;
        }
        
        .success {
            color: #28a745;
            margin-top: 1rem;
            text-align: center;
        }
    </style>
    <?php if (isset($login_success) && $login_success): ?>
    <script>
        // Redirect after successful login
        setTimeout(function() {
            window.location.href = 'dashboard.php';
        }, 500);
    </script>
    <?php endif; ?>
</head>
<body>
    <div class="login-container">
        <div class="logo">
            <h1>SecureCorp</h1>
            <p>Employee Portal</p>
        </div>
        
        <form method="POST" action="login.php">
            <div class="form-group">
                <label for="username">Username:</label>
                <input type="text" id="username" name="username" required>
            </div>
            
            <div class="form-group">
                <label for="password">Password:</label>
                <input type="password" id="password" name="password" required>
            </div>
            
            <button type="submit" class="login-btn">Login</button>
            
            <?php if (isset($login_success) && $login_success): ?>
                <div class="success">Login successful! Redirecting...</div>
            <?php elseif ($error_message): ?>
                <div class="error"><?php echo htmlspecialchars($error_message); ?></div>
            <?php endif; ?>
        </form>
        
        <div class="setup-link">
            <a href="setup.php">First time? Setup database</a>
        </div>
    </div>
</body>
</html>