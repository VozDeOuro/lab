#!/bin/bash

echo "🔍 Cybersecurity Lab Network Troubleshooting"
echo "=============================================="
echo ""

# Check if Apache is running
echo "📋 Apache Status:"
if systemctl is-active --quiet apache2 || systemctl is-active --quiet httpd; then
    echo "✅ Apache is running"
else
    echo "❌ Apache is NOT running"
    echo "   Try: sudo systemctl start apache2"
fi

# Check if site files exist
echo ""
echo "📁 Site Files:"
if [ -d "/var/www/html/cybersecurity-lab" ]; then
    echo "✅ Lab directory exists"
    echo "   Files: $(ls -la /var/www/html/cybersecurity-lab/ | wc -l) items"
else
    echo "❌ Lab directory missing"
fi

# Check listening ports
echo ""
echo "🌐 Network Ports:"
if netstat -tlnp | grep -q ":80 "; then
    echo "✅ Apache listening on port 80"
    echo "   $(netstat -tlnp | grep ":80 ")"
else
    echo "❌ Nothing listening on port 80"
fi

# Check virtual host config
echo ""
echo "⚙️  Virtual Host:"
if [ -f "/etc/apache2/sites-enabled/cybersec-lab.conf" ] || [ -f "/etc/httpd/conf.d/cybersec-lab.conf" ]; then
    echo "✅ Virtual host configured"
else
    echo "❌ Virtual host missing"
fi

# Check firewall
echo ""
echo "🛡️  Firewall Status:"
if command -v ufw >/dev/null 2>&1; then
    if ufw status | grep -q "Status: active"; then
        echo "⚠️  UFW firewall is active"
        if ufw status | grep -q "80/tcp"; then
            echo "   ✅ Port 80 is allowed"
        else
            echo "   ❌ Port 80 might be blocked"
            echo "   Fix: sudo ufw allow 80"
        fi
    else
        echo "✅ UFW firewall is inactive"
    fi
fi

# Get server IP
echo ""
echo "🌍 Server Network Info:"
echo "   IP addresses:"
ip addr show | grep "inet " | grep -v "127.0.0.1" | awk '{print "   - " $2}' | head -5

echo ""
echo "🔧 Quick Fixes:"
echo "1. If accessing by IP, try: http://YOUR_SERVER_IP/landing.php"
echo "2. If using domain, add to /etc/hosts: YOUR_SERVER_IP cybersec-lab.local"
echo "3. Allow firewall: sudo ufw allow 80"
echo "4. Restart Apache: sudo systemctl restart apache2"
echo ""
echo "📝 Test URLs:"
echo "   http://cybersec-lab.local/landing.php"
echo "   http://YOUR_SERVER_IP/landing.php"