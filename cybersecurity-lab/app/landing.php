<?php
// Log page access
error_log("Landing page accessed from IP: " . $_SERVER['REMOTE_ADDR'] . " - User-Agent: " . ($_SERVER['HTTP_USER_AGENT'] ?? 'Unknown'));
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SecureCorp - Corporate Solutions</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            margin: 0;
            padding: 0;
            min-height: 100vh;
        }
        
        .header {
            background-color: rgba(255,255,255,0.95);
            padding: 1rem 2rem;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .logo {
            font-size: 1.5rem;
            font-weight: bold;
            color: #333;
        }
        
        .nav-links {
            display: flex;
            gap: 2rem;
        }
        
        .nav-links a {
            color: #666;
            text-decoration: none;
            padding: 0.5rem 1rem;
            border-radius: 4px;
            transition: background-color 0.3s;
        }
        
        .nav-links a:hover {
            background-color: #f0f0f0;
            color: #333;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 4rem 2rem;
            text-align: center;
            color: white;
        }
        
        .hero {
            margin-bottom: 4rem;
        }
        
        .hero h1 {
            font-size: 3rem;
            margin-bottom: 1rem;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
        }
        
        .hero p {
            font-size: 1.2rem;
            margin-bottom: 2rem;
            opacity: 0.9;
        }
        
        .services {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            margin-top: 3rem;
        }
        
        .service-card {
            background: rgba(255,255,255,0.1);
            backdrop-filter: blur(10px);
            padding: 2rem;
            border-radius: 10px;
            border: 1px solid rgba(255,255,255,0.2);
        }
        
        .service-card h3 {
            margin-bottom: 1rem;
            color: white;
        }
        
        .service-card p {
            opacity: 0.8;
            line-height: 1.6;
        }
        
        .footer {
            background-color: rgba(0,0,0,0.2);
            color: white;
            text-align: center;
            padding: 2rem;
            margin-top: 4rem;
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="nav">
            <div class="logo">SecureCorp</div>
                        <div class="nav-links">
                <a href="contact.php">Contact</a>
                <a href="gen.php">Gen</a>
            </div>
        </div>
    </div>
    
    <div class="container">
        <div class="hero">
            <h1>SecureCorp</h1>
            <p>Leading Enterprise Security Solutions</p>
            <p>Protecting your business with cutting-edge cybersecurity technology</p>
        </div>
        
        <div class="services">
            <div class="service-card">
                <h3>🛡️ Threat Detection</h3>
                <p>Advanced monitoring and threat detection systems to protect your infrastructure from cyber attacks.</p>
            </div>
            
            <div class="service-card">
                <h3>🔐 Identity Management</h3>
                <p>Comprehensive identity and access management solutions for secure user authentication.</p>
            </div>
            
            <div class="service-card">
                <h3>📊 Security Analytics</h3>
                <p>Real-time security analytics and reporting to stay ahead of emerging threats.</p>
            </div>
            
            <div class="service-card">
                <h3>🌐 Network Security</h3>
                <p>Enterprise-grade network security solutions including firewalls and intrusion detection.</p>
            </div>
            
            <div class="service-card">
                <h3>💼 Compliance</h3>
                <p>Ensure regulatory compliance with our comprehensive security audit and management tools.</p>
            </div>
            
            <div class="service-card">
                <h3>🔧 Security Consulting</h3>
                <p>Expert security consulting services to help design and implement robust security strategies.</p>
            </div>
        </div>
    </div>
    
    <div class="footer">
        <p>&copy; 2025 SecureCorp. All rights reserved. | <a href="/privacy" style="color: #ccc;">Privacy Policy</a> | <a href="/terms" style="color: #ccc;">Terms of Service</a></p>
    </div>
</body>
</html>