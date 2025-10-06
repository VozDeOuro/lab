#!/bin/bash

# Update Script - Apply changes to running cybersecurity lab

WEB_DIR="/var/www/html/cybersecurity-lab"

echo "🔄 Updating cybersecurity lab files..."

# Copy updated application files
sudo cp -r ./app/* "$WEB_DIR/"

# Set correct permissions
sudo chown -R www-data:www-data "$WEB_DIR" 2>/dev/null || sudo chown -R apache:apache "$WEB_DIR" 2>/dev/null || sudo chown -R http:http "$WEB_DIR"
sudo chmod -R 755 "$WEB_DIR"
sudo chmod -R 775 "$WEB_DIR/uploads"

# Restart Apache to clear any cached sessions
sudo systemctl restart apache2 2>/dev/null || sudo systemctl restart httpd

echo "✅ Lab updated successfully!"
echo ""
echo "🎯 Testing the SQL injection fix:"
echo "   The login form should now respond consistently to SQLMap"
echo "   Automated testing payloads won't cause redirects"
echo "   Manual SQL injection will still work: ') OR '1'='1"
echo ""
echo "🔍 Run this SQLMap command to test:"
echo "   sqlmap -u http://192.168.6.137/login.php --data=\"username=test&password=test\" --dbs"