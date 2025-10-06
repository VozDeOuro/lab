<?php
// Log access to about page
error_log("About page accessed from IP: " . $_SERVER['REMOTE_ADDR'] . " - User-Agent: " . ($_SERVER['HTTP_USER_AGENT'] ?? 'Unknown'));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SecureCorp - About Us</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; padding: 2rem; background-color: #f8f9fa; }
        .container { max-width: 800px; margin: 0 auto; }
        h1 { color: #333; }
        .back-link { color: #007bff; text-decoration: none; }
    </style>
</head>
<body>
    <div class="container">
        <h1>About SecureCorp</h1>
        <p>SecureCorp has been a leading provider of enterprise cybersecurity solutions since 2010. We specialize in protecting organizations from advanced persistent threats and ensuring compliance with industry standards.</p>
        <p>Our team of security experts works around the clock to monitor, detect, and respond to security incidents.</p>
        <br>
        <a href="landing.php" class="back-link">← Back to Home</a>
    </div>
</body>
</html>