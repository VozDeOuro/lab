# Cybersecurity Lab Environment

## Overview
This lab provides a hands-on Purple Team exercise where students learn both offensive and defensive cybersecurity skills by attacking a vulnerable web application and then investigating their own attacks.

## Lab Structure

### Part 1: Red Team (Attack Phase)
Students perform a black-box penetration test against the vulnerable web application.

### Part 2: Blue Team (Investigation Phase) 
Students act as SOC analysts investigating the digital evidence from their attacks.

## Quick Start

### Prerequisites
- Linux system (Ubuntu, Debian, CentOS, Fedora, or Arch)
- Sudo privileges
- Basic knowledge of Linux command line
- Web browser

### Setup Instructions

1. **Clone the lab repository**
   ```bash
   git clone <repository-url>
   cd cybersecurity-lab
   ```

2. **Run the installation script**
   ```bash
   # Make the install script executable and run it
   chmod +x install.sh
   ./install.sh
   ```

3. **Initialize the database**
   ```bash
   # Open your web browser and go to:
   http://cybersec-lab.local/setup.php
   ```

4. **Verify the application is running**
   ```bash
   # Navigate to the main login page:
   http://cybersec-lab.local
   ```

### What the Install Script Does
- Installs Apache, PHP, MySQL/MariaDB
- Creates virtual host configuration
- Sets up proper file permissions
- Configures database with lab credentials
- Creates EDR monitoring service
- Adds local DNS entry for cybersec-lab.local



### Default Credentials
- Username: `admin`
- Password: `password123`

Or:
- Username: `testuser` 
- Password: `test123`

## Red Team Objectives

1. **Reconnaissance**: Discover open ports, services, and hidden pages
   - Check robots.txt for disallowed paths
   - Explore the "Gen" link in the navigation
   - Look for login pages and admin interfaces
2. **Exploitation**: Bypass the login using SQL injection
3. **Post-Exploitation**: Upload and execute a web shell
4. **Persistence**: Verify command execution capabilities

### Key Discovery Hints
- Check `/robots.txt` for interesting disallowed paths
- Explore all navigation links, especially "Gen"
- The login page is not directly accessible from the main page
- The SQL query uses parentheses that require a specific payload format
- File uploads accept any file type without validation
- All activities generate logs for forensic analysis

### Realistic Log Generation

The web application automatically generates realistic logs during your Red Team activities:

- **Reconnaissance scans** create legitimate-looking HTTP requests
- **Failed login attempts** during brute forcing generate authentication logs  
- **SQL injection attempts** are logged with detailed error information
- **File uploads** trigger both access logs and security alerts
- **Web shell execution** creates command execution logs

#### Automatic Noise Generation

If your log files have fewer than 5,000 lines, the system can automatically generate additional background noise:

```bash
# Check current log status
curl http://cybersec-lab.local/traffic-gen.php?status=1

# Auto-generate noise if needed (done automatically during log collection)
curl http://cybersec-lab.local/traffic-gen.php?auto_noise=1
```

This ensures students always have sufficient log noise to practice realistic forensic filtering techniques using `grep`, `awk`, and other analysis tools.

## Blue Team Resources

The `blue-team-files/` directory contains:
- `alert.json` - Initial EDR alert triggering the investigation (generated when PHP file is uploaded)
- `access.log` - Web server access logs (collected from live system)
- `error.log` - Application error logs with SQL injection evidence (collected from live system)  
- `Incident-Report.md` - Template for the final incident report

### Collecting Live Logs for Analysis

After completing the Red Team phase, collect the logs:

```bash
# Collect logs from the running lab environment  
./collect-logs.sh
```

The logs will contain both legitimate traffic and attack evidence. Students must use forensic techniques like:

```bash
# Filter by IP address
grep "192.168.1.100" blue-team-files/access.log

# Find SQL injection attempts
grep -i "OR.*=" blue-team-files/error.log

# Look for PHP file uploads
grep -i "shell.php" blue-team-files/access.log

# Find failed login attempts
grep "FAILED LOGIN" blue-team-files/error.log
```

## Lab Cleanup

```bash
# Quick cleanup (stop services and remove files)
sudo systemctl stop edr-monitor apache2 mysql 2>/dev/null || sudo systemctl stop edr-monitor httpd mariadb
sudo rm -rf /var/www/html/cybersecurity-lab /var/log/cybersecurity-lab
sudo mysql -u root -prootpassword123 -e "DROP DATABASE customdb; DROP USER 'labuser'@'localhost';" 2>/dev/null
sudo rm -f /etc/systemd/system/edr-monitor.service /usr/local/bin/edr-monitor.sh
sudo systemctl daemon-reload
```

## Troubleshooting

### Service Issues
```bash
# Check service status
sudo systemctl status apache2 mysql edr-monitor  # Ubuntu/Debian
# or 
sudo systemctl status httpd mariadb edr-monitor  # CentOS/Fedora

# View service logs
sudo journalctl -u apache2 -f
sudo journalctl -u edr-monitor -f
```

### File Permission Issues
```bash
# Fix web directory permissions
sudo chown -R www-data:www-data /var/www/html/cybersecurity-lab
sudo chmod -R 755 /var/www/html/cybersecurity-lab
sudo chmod -R 775 /var/www/html/cybersecurity-lab/uploads
```

### Database Connection Issues
```bash
# Test database connection
mysql -u labuser -p customdb
# Password: labpassword123

# Reset database if needed
sudo mysql -u root -p -e "DROP DATABASE customdb; CREATE DATABASE customdb; GRANT ALL ON customdb.* TO 'labuser'@'localhost';"
```

### Web Access Issues
```bash
# Check if hostname is in /etc/hosts
grep cybersec-lab.local /etc/hosts

# Add manually if missing
echo "127.0.0.1 cybersec-lab.local" | sudo tee -a /etc/hosts
```

## Educational Notes

### Security Vulnerabilities Demonstrated
1. **SQL Injection**: Improper input sanitization in authentication
2. **Unrestricted File Upload**: No file type validation or sandboxing
3. **Insufficient Logging**: While logs are generated, proper alerting is missing
4. **Weak Access Controls**: No file execution restrictions in upload directory

### Learning Objectives
- Understanding common web application vulnerabilities
- Hands-on experience with penetration testing methodology
- Log analysis and incident response procedures
- Correlation between offensive actions and defensive telemetry

## License and Disclaimer

This lab is for educational purposes only. Do not use these techniques against systems you do not own or without explicit permission. The vulnerabilities in this lab are intentionally created for learning and should never be implemented in production systems.