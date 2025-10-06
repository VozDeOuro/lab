<?php
// Log access to contact page
error_log("Contact page accessed from IP: " . $_SERVER['REMOTE_ADDR'] . " - User-Agent: " . ($_SERVER['HTTP_USER_AGENT'] ?? 'Unknown'));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SecureCorp - Contact Us</title>
    <style>
        body { 
            font-family: Arial, sans-serif; 
            margin: 0; 
            padding: 2rem; 
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            min-height: 100vh;
        }
        .container { 
            max-width: 800px; 
            margin: 0 auto; 
            background: rgba(255,255,255,0.1);
            backdrop-filter: blur(10px);
            padding: 2rem;
            border-radius: 10px;
            border: 1px solid rgba(255,255,255,0.2);
        }
        h1 { color: white; text-align: center; }
        .back-link { 
            color: #58a6ff; 
            text-decoration: none; 
            display: inline-block;
            margin-top: 1rem;
            padding: 0.5rem 1rem;
            background-color: rgba(255,255,255,0.1);
            border-radius: 4px;
        }
        .contact-info {
            margin: 2rem 0;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Contact SecureCorp</h1>
        <div class="contact-info">
            <p><strong>📧 Email:</strong> info@securecorp.com</p>
            <p><strong>📞 Phone:</strong> +1 (555) 123-4567</p>
            <p><strong>🏢 Address:</strong> 123 Security Blvd, Cyber City, CC 12345</p>
            <p><strong>🕒 Hours:</strong> Monday - Friday, 9:00 AM - 6:00 PM EST</p>
        </div>
        <p>For technical support or security incidents, please contact our 24/7 SOC at emergency@securecorp.com</p>
        <br>
        <a href="landing.php" class="back-link">← Back to Home</a>
    </div>
</body>
</html>