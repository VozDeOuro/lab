#!/bin/bash

# Cybersecurity Lab Installation Script
# Installs Apache, PHP, MySQL and configures the vulnerable web application

set -e  # Exit on any error

RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
BLUE='\033[0;34m'
NC='\033[0m' # No Color

# Configuration
DB_NAME="customdb"
DB_USER="labuser"
DB_PASS="labpassword123"
DB_ROOT_PASS="rootpassword123"
WEB_DIR="/var/www/html/cybersecurity-lab"
LOG_DIR="/var/log/cybersecurity-lab"

echo -e "${BLUE}=========================================="
echo -e "   Cybersecurity Lab Installation Script"
echo -e "==========================================${NC}"
echo ""

# Check if running as root
if [[ $EUID -eq 0 ]]; then
   echo -e "${RED}This script should NOT be run as root for security reasons.${NC}"
   echo -e "${YELLOW}Please run as a regular user with sudo privileges.${NC}"
   exit 1
fi

# Detect OS
if [[ -f /etc/os-release ]]; then
    . /etc/os-release
    OS=$ID
else
    echo -e "${RED}Cannot detect operating system${NC}"
    exit 1
fi

echo -e "${BLUE}Detected OS: $PRETTY_NAME${NC}"

# Function to install packages based on OS
install_packages() {
    echo -e "${YELLOW}Installing required packages...${NC}"
    
    case $OS in
        ubuntu|debian)
            sudo apt update
            sudo apt install -y apache2 php libapache2-mod-php php-mysql mysql-server curl inotify-tools
            ;;
        centos|rhel|fedora)
            if command -v dnf &> /dev/null; then
                sudo dnf install -y httpd php php-mysqlnd mariadb-server mariadb curl inotify-tools
            else
                sudo yum install -y httpd php php-mysqlnd mariadb-server mariadb curl inotify-tools
            fi
            ;;
        arch)
            sudo pacman -Sy apache php php-apache mariadb curl inotify-tools
            ;;
        *)
            echo -e "${RED}Unsupported operating system: $OS${NC}"
            exit 1
            ;;
    esac
}

# Function to configure Apache
configure_apache() {
    echo -e "${YELLOW}Configuring Apache...${NC}"
    
    # Create web directory
    sudo mkdir -p "$WEB_DIR"
    sudo mkdir -p "$LOG_DIR"
    
    # Copy application files
    sudo cp -r ./app/* "$WEB_DIR/"
    
    # Set permissions
    sudo chown -R www-data:www-data "$WEB_DIR" 2>/dev/null || sudo chown -R apache:apache "$WEB_DIR" 2>/dev/null || sudo chown -R http:http "$WEB_DIR"
    sudo chmod -R 755 "$WEB_DIR"
    sudo chmod -R 775 "$WEB_DIR/uploads"
    
    # Set log directory permissions
    sudo chown -R www-data:www-data "$LOG_DIR" 2>/dev/null || sudo chown -R apache:apache "$LOG_DIR" 2>/dev/null || sudo chown -R http:http "$LOG_DIR"
    
    # Create virtual host configuration
    cat > /tmp/cybersec-lab.conf << EOF
<VirtualHost *:80>
    ServerName cybersec-lab.local
    ServerAlias *
    DocumentRoot $WEB_DIR
    
    # Enable detailed logging
    LogLevel info
    ErrorLog $LOG_DIR/error.log
    CustomLog $LOG_DIR/access.log combined
    
    # PHP configuration
    <Directory "$WEB_DIR">
        AllowOverride All
        Require all granted
        DirectoryIndex index.php landing.php
    </Directory>
    
    # Enable file uploads
    <Directory "$WEB_DIR/uploads">
        Options -Indexes
        AllowOverride None
        Require all granted
    </Directory>
</VirtualHost>
EOF
    
    # Install virtual host
    case $OS in
        ubuntu|debian)
            sudo mv /tmp/cybersec-lab.conf /etc/apache2/sites-available/
            sudo a2ensite cybersec-lab
            sudo a2enmod rewrite
            sudo systemctl enable apache2
            sudo systemctl restart apache2
            ;;
        centos|rhel|fedora)
            sudo mv /tmp/cybersec-lab.conf /etc/httpd/conf.d/
            sudo systemctl enable httpd
            sudo systemctl restart httpd
            ;;
        arch)
            sudo mv /tmp/cybersec-lab.conf /etc/httpd/conf/extra/
            echo "Include conf/extra/cybersec-lab.conf" | sudo tee -a /etc/httpd/conf/httpd.conf
            sudo systemctl enable httpd
            sudo systemctl restart httpd
            ;;
    esac
}

# Function to configure PHP
configure_php() {
    echo -e "${YELLOW}Configuring PHP...${NC}"
    
    # Find PHP configuration file
    PHP_INI=$(php --ini | grep "Loaded Configuration" | awk '{print $4}')
    
    if [[ -f "$PHP_INI" ]]; then
        # Enable error logging
        sudo sed -i 's/;log_errors = On/log_errors = On/' "$PHP_INI"
        sudo sed -i "s|;error_log = php_errors.log|error_log = $LOG_DIR/error.log|" "$PHP_INI"
        
        # Allow file uploads
        sudo sed -i 's/file_uploads = Off/file_uploads = On/' "$PHP_INI"
        sudo sed -i 's/upload_max_filesize = 2M/upload_max_filesize = 10M/' "$PHP_INI"
        sudo sed -i 's/post_max_size = 8M/post_max_size = 10M/' "$PHP_INI"
        
        echo -e "${GREEN}PHP configured successfully${NC}"
    else
        echo -e "${YELLOW}Could not find PHP configuration file, using defaults${NC}"
    fi
}

# Function to configure MySQL/MariaDB
configure_database() {
    echo -e "${YELLOW}Configuring database...${NC}"
    
    # Start MySQL/MariaDB service
    case $OS in
        ubuntu|debian)
            sudo systemctl enable mysql
            sudo systemctl start mysql
            ;;
        *)
            sudo systemctl enable mariadb
            sudo systemctl start mariadb
            ;;
    esac
    
    # Secure MySQL installation (automated)
    sudo mysql -e "ALTER USER 'root'@'localhost' IDENTIFIED WITH mysql_native_password BY '$DB_ROOT_PASS';" 2>/dev/null || true
    sudo mysql -u root -p"$DB_ROOT_PASS" -e "DELETE FROM mysql.user WHERE User='';" 2>/dev/null || true
    sudo mysql -u root -p"$DB_ROOT_PASS" -e "DELETE FROM mysql.user WHERE User='root' AND Host NOT IN ('localhost', '127.0.0.1', '::1');" 2>/dev/null || true
    sudo mysql -u root -p"$DB_ROOT_PASS" -e "DROP DATABASE IF EXISTS test;" 2>/dev/null || true
    sudo mysql -u root -p"$DB_ROOT_PASS" -e "DELETE FROM mysql.db WHERE Db='test' OR Db='test\\_%';" 2>/dev/null || true
    sudo mysql -u root -p"$DB_ROOT_PASS" -e "FLUSH PRIVILEGES;" 2>/dev/null || true
    
    # Create lab database and user
    sudo mysql -u root -p"$DB_ROOT_PASS" -e "CREATE DATABASE IF NOT EXISTS $DB_NAME;"
    sudo mysql -u root -p"$DB_ROOT_PASS" -e "CREATE USER IF NOT EXISTS '$DB_USER'@'localhost' IDENTIFIED BY '$DB_PASS';"
    sudo mysql -u root -p"$DB_ROOT_PASS" -e "GRANT ALL PRIVILEGES ON $DB_NAME.* TO '$DB_USER'@'localhost';"
    sudo mysql -u root -p"$DB_ROOT_PASS" -e "FLUSH PRIVILEGES;"
    
    echo -e "${GREEN}Database configured successfully${NC}"
}

# Function to update database connection settings
update_db_config() {
    echo -e "${YELLOW}Updating database configuration...${NC}"
    
    # Update db_connect.php with correct credentials
    sudo tee "$WEB_DIR/db_connect.php" > /dev/null << EOF
<?php
// Database connection configuration
\$db_host = 'localhost';
\$db_user = '$DB_USER';
\$db_password = '$DB_PASS';
\$db_name = '$DB_NAME';

// Create connection
\$conn = new mysqli(\$db_host, \$db_user, \$db_password, \$db_name);

// Check connection
if (\$conn->connect_error) {
    die("Connection failed: " . \$conn->connect_error);
}

// Set charset to prevent some injection techniques
\$conn->set_charset("utf8");
?>
EOF
    
    # Set correct ownership for the database config file
    sudo chown www-data:www-data "$WEB_DIR/db_connect.php" 2>/dev/null || sudo chown apache:apache "$WEB_DIR/db_connect.php" 2>/dev/null || sudo chown http:http "$WEB_DIR/db_connect.php"
    sudo chmod 644 "$WEB_DIR/db_connect.php"
}

# Function to create EDR monitoring service
create_edr_monitor() {
    echo -e "${YELLOW}Setting up EDR monitoring...${NC}"
    
    # Create EDR monitoring script
    cat > /tmp/edr-monitor.sh << 'EOF'
#!/bin/bash

UPLOAD_DIR="/var/www/html/cybersecurity-lab/uploads"
ALERT_DIR="/var/www/html/cybersecurity-lab/blue-team-files"
CURRENT_TIME=$(date -u +"%Y-%m-%dT%H:%M:%SZ")

mkdir -p "$ALERT_DIR"

# Monitor for new .php files in uploads directory
inotifywait -m -e create --format '%f' "$UPLOAD_DIR" | while read filename
do
    if [[ $filename == *.php ]]; then
        echo "Suspicious PHP file detected: $filename"
        
        # Generate EDR alert
        cat > "$ALERT_DIR/alert.json" << EOFINNER
{
  "alert_id": "EDR-$(shuf -i 10-99 -n 1)-$(shuf -i 1000-9999 -n 1)",
  "timestamp": "$CURRENT_TIME",
  "hostname": "$(hostname)",
  "severity": "High",
  "rule_name": "New PHP File Created in Uploads Directory",
  "file_path": "$UPLOAD_DIR/$filename",
  "process_name": "apache2",
  "detection_method": "File System Monitor",
  "file_size": "$(stat -c%s "$UPLOAD_DIR/$filename" 2>/dev/null || echo "unknown") bytes",
  "file_hash": "$(md5sum "$UPLOAD_DIR/$filename" 2>/dev/null | cut -d' ' -f1 || echo "unknown")",
  "user_context": "www-data",
  "additional_info": {
    "file_extension": ".php",
    "created_via": "HTTP POST upload",
    "parent_process": "/usr/sbin/apache2"
  }
}
EOFINNER
        
        echo "Alert generated: $ALERT_DIR/alert.json"
    fi
done
EOF
    
    sudo mv /tmp/edr-monitor.sh /usr/local/bin/edr-monitor.sh
    sudo chmod +x /usr/local/bin/edr-monitor.sh
    
    # Create systemd service
    cat > /tmp/edr-monitor.service << EOF
[Unit]
Description=EDR Monitor for Cybersecurity Lab
After=apache2.service

[Service]
Type=simple
ExecStart=/usr/local/bin/edr-monitor.sh
Restart=always
RestartSec=5
User=root

[Install]
WantedBy=multi-user.target
EOF
    
    sudo mv /tmp/edr-monitor.service /etc/systemd/system/
    sudo systemctl daemon-reload
    sudo systemctl enable edr-monitor
    sudo systemctl start edr-monitor
}

# Function to create helper scripts
create_helper_scripts() {
    echo -e "${YELLOW}Creating helper scripts...${NC}"
    
    # Create log collection script
    cat > collect-logs.sh << EOF
#!/bin/bash

echo "=========================================="
echo "  Blue Team Log Collection Script"
echo "=========================================="
echo ""

echo "🔍 Collecting logs from the lab environment..."

# Check if we need to generate more noise for realistic analysis
echo "📊 Checking log file size..."
ACCESS_LINES=\$(wc -l < "$LOG_DIR/access.log" 2>/dev/null || echo 0)
ERROR_LINES=\$(wc -l < "$LOG_DIR/error.log" 2>/dev/null || echo 0)
TOTAL_LINES=\$((ACCESS_LINES + ERROR_LINES))

if [ \$TOTAL_LINES -lt 5000 ]; then
    echo "📈 Optimizing log files for analysis..."
    curl -s "http://cybersec-lab.local/traffic-gen.php?auto_noise=1" > /dev/null
    echo "✅ Log files prepared for forensic analysis"
else
    echo "✅ Log files ready for analysis (\$TOTAL_LINES entries)"
fi

# Copy logs from system directories
echo "📄 Copying Apache access logs..."
sudo cp "$LOG_DIR/access.log" "./blue-team-files/access.log" 2>/dev/null || echo "⚠️  Access log not found or empty"

echo "📄 Copying Apache/PHP error logs..."
sudo cp "$LOG_DIR/error.log" "./blue-team-files/error.log" 2>/dev/null || echo "⚠️  Error log not found or empty"

# Fix permissions
sudo chown \$USER:\$USER ./blue-team-files/*.log 2>/dev/null || true

# Check if alert.json was generated
if [ -f "./blue-team-files/alert.json" ]; then
    echo "🚨 EDR alert found: alert.json"
else
    echo "⚠️  No EDR alert generated yet (upload a PHP file to trigger)"
fi

echo ""
echo "✅ Log collection complete!"
echo ""
echo "Blue Team files available for analysis:"
echo "  📁 ./blue-team-files/access.log    - Web server access logs"
echo "  📁 ./blue-team-files/error.log     - Application error logs" 
echo "  📁 ./blue-team-files/alert.json    - EDR security alert"
echo "  📁 ./blue-team-files/Incident-Report.md - Report template"
echo ""
echo "Start your investigation by examining the alert.json file first!"
EOF
    
    chmod +x collect-logs.sh
}

# Function to add hosts entry
add_hosts_entry() {
    echo -e "${YELLOW}Adding hosts entry...${NC}"
    
    # Check if entry already exists
    if ! grep -q "cybersec-lab.local" /etc/hosts; then
        echo "127.0.0.1 cybersec-lab.local" | sudo tee -a /etc/hosts
    fi
}

# Main installation process
main() {
    echo -e "${GREEN}Starting installation...${NC}"
    
    install_packages
    configure_apache
    configure_php
    configure_database
    update_db_config
    create_edr_monitor
    create_helper_scripts
    add_hosts_entry
    
    echo -e "${GREEN}=========================================="
    echo -e "   Installation Complete!"
    echo -e "==========================================${NC}"
    echo ""
    echo -e "${BLUE}Lab Access Information:${NC}"
    echo -e "URL: ${GREEN}http://cybersec-lab.local${NC}"
    echo -e "Database: ${GREEN}$DB_NAME${NC}"
    echo -e "DB User: ${GREEN}$DB_USER${NC}"
    echo -e "DB Pass: ${GREEN}$DB_PASS${NC}"
    echo ""
    echo -e "${BLUE}Default Login Credentials:${NC}"
    echo -e "Username: ${GREEN}admin${NC}"
    echo -e "Password: ${GREEN}password123${NC}"
    echo ""
    echo -e "${BLUE}Next Steps:${NC}"
    echo "1. Visit http://cybersec-lab.local/setup.php to initialize the database"
    echo "2. Start the Red Team phase at http://cybersec-lab.local"
    echo "3. Perform your attacks (reconnaissance, SQL injection, file upload)"
    echo "4. After attacks, collect logs with: ./collect-logs.sh"
    echo ""
    echo -e "${YELLOW}Log Files Location:${NC}"
    echo "System logs: $LOG_DIR/"
    echo "Blue Team files: ./blue-team-files/"
    echo ""
    echo -e "${GREEN}Happy Hacking! 🎯${NC}"
}

# Check for required directories
if [[ ! -d "./app" ]]; then
    echo -e "${RED}Error: ./app directory not found. Please run this script from the lab root directory.${NC}"
    exit 1
fi

# Run installation
main