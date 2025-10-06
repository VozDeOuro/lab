<?php
include 'db_connect.php';

echo "<h2>🔧 Setting up Cybersecurity Lab Database</h2>";

// Create users table
$create_users_table = "CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(100),
    role VARCHAR(50) DEFAULT 'employee',
    salary DECIMAL(10,2),
    department VARCHAR(50),
    hire_date DATE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

if ($conn->query($create_users_table) === TRUE) {
    echo "✅ Users table created successfully<br>";
} else {
    echo "❌ Error creating users table: " . $conn->error . "<br>";
}

// Create employees table with sensitive data
$create_employees_table = "CREATE TABLE IF NOT EXISTS employees (
    emp_id INT AUTO_INCREMENT PRIMARY KEY,
    first_name VARCHAR(50),
    last_name VARCHAR(50),
    ssn VARCHAR(11),
    credit_card VARCHAR(16),
    salary DECIMAL(10,2),
    department VARCHAR(50),
    manager_id INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

if ($conn->query($create_employees_table) === TRUE) {
    echo "✅ Employees table created successfully<br>";
} else {
    echo "❌ Error creating employees table: " . $conn->error . "<br>";
}

// Create financial data table
$create_financial_table = "CREATE TABLE IF NOT EXISTS financial_records (
    record_id INT AUTO_INCREMENT PRIMARY KEY,
    account_number VARCHAR(20),
    account_type VARCHAR(50),
    balance DECIMAL(15,2),
    customer_name VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

if ($conn->query($create_financial_table) === TRUE) {
    echo "✅ Financial records table created successfully<br>";
} else {
    echo "❌ Error creating financial records table: " . $conn->error . "<br>";
}

// Insert realistic user data
$users_data = [
    ['admin', 'password123', 'admin@securecorp.com', 'administrator', '95000.00', 'IT Security', '2020-01-15'],
    ['jsmith', 'welcome123', 'john.smith@securecorp.com', 'employee', '65000.00', 'Finance', '2021-03-10'],
    ['mjohnson', 'qwerty456', 'mary.johnson@securecorp.com', 'manager', '85000.00', 'HR', '2019-07-22'],
    ['bwilson', 'password1', 'bob.wilson@securecorp.com', 'employee', '72000.00', 'Engineering', '2022-01-05'],
    ['agarcia', 'letmein789', 'anna.garcia@securecorp.com', 'employee', '58000.00', 'Marketing', '2021-09-18'],
    ['dbrown', 'admin123', 'david.brown@securecorp.com', 'manager', '90000.00', 'Sales', '2018-11-30'],
    ['smiller', 'password', 'sarah.miller@securecorp.com', 'employee', '62000.00', 'Customer Service', '2022-05-14']
];

foreach ($users_data as $user) {
    $check_user = "SELECT id FROM users WHERE username = '" . $user[0] . "'";
    $result = $conn->query($check_user);
    
    if ($result->num_rows == 0) {
        $insert_user = "INSERT INTO users (username, password, email, role, salary, department, hire_date) VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($insert_user);
        $stmt->bind_param("sssssss", $user[0], $user[1], $user[2], $user[3], $user[4], $user[5], $user[6]);
        if ($stmt->execute()) {
            echo "✅ User '{$user[0]}' created successfully<br>";
        } else {
            echo "❌ Error creating user '{$user[0]}': " . $stmt->error . "<br>";
        }
        $stmt->close();
    }
}

// Insert sensitive employee data
$employees_data = [
    ['John', 'Smith', '123-45-6789', '4532123456789012', '65000.00', 'Finance', 3],
    ['Mary', 'Johnson', '234-56-7890', '4532234567890123', '85000.00', 'HR', NULL],
    ['Bob', 'Wilson', '345-67-8901', '4532345678901234', '72000.00', 'Engineering', 2],
    ['Anna', 'Garcia', '456-78-9012', '4532456789012345', '58000.00', 'Marketing', 6],
    ['David', 'Brown', '567-89-0123', '4532567890123456', '90000.00', 'Sales', NULL],
    ['Sarah', 'Miller', '678-90-1234', '4532678901234567', '62000.00', 'Customer Service', 2],
    ['Michael', 'Davis', '789-01-2345', '4532789012345678', '75000.00', 'Engineering', 4],
    ['Lisa', 'Wilson', '890-12-3456', '4532890123456789', '68000.00', 'Finance', 3]
];

foreach ($employees_data as $emp) {
    $check_emp = "SELECT emp_id FROM employees WHERE ssn = '" . $emp[2] . "'";
    $result = $conn->query($check_emp);
    
    if ($result->num_rows == 0) {
        $insert_emp = "INSERT INTO employees (first_name, last_name, ssn, credit_card, salary, department, manager_id) VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($insert_emp);
        $stmt->bind_param("ssssssi", $emp[0], $emp[1], $emp[2], $emp[3], $emp[4], $emp[5], $emp[6]);
        if ($stmt->execute()) {
            echo "✅ Employee '{$emp[0]} {$emp[1]}' created successfully<br>";
        } else {
            echo "❌ Error creating employee: " . $stmt->error . "<br>";
        }
        $stmt->close();
    }
}

// Insert financial records
$financial_data = [
    ['ACC-2023-001', 'Checking', '45250.75', 'SecureCorp Payroll Account'],
    ['ACC-2023-002', 'Savings', '128750.50', 'SecureCorp Emergency Fund'],
    ['ACC-2023-003', 'Investment', '890450.25', 'SecureCorp Retirement Plan'],
    ['ACC-2023-004', 'Checking', '25680.00', 'SecureCorp Operating Expenses'],
    ['ACC-2023-005', 'Savings', '67890.30', 'SecureCorp Marketing Budget']
];

foreach ($financial_data as $financial) {
    $check_financial = "SELECT record_id FROM financial_records WHERE account_number = '" . $financial[0] . "'";
    $result = $conn->query($check_financial);
    
    if ($result->num_rows == 0) {
        $insert_financial = "INSERT INTO financial_records (account_number, account_type, balance, customer_name) VALUES (?, ?, ?, ?)";
        $stmt = $conn->prepare($insert_financial);
        $stmt->bind_param("ssds", $financial[0], $financial[1], $financial[2], $financial[3]);
        if ($stmt->execute()) {
            echo "✅ Financial record '{$financial[0]}' created successfully<br>";
        } else {
            echo "❌ Error creating financial record: " . $stmt->error . "<br>";
        }
        $stmt->close();
    }
}

echo "<br><h3>🎯 Database Setup Complete!</h3>";
echo "<p><strong>Tables created:</strong></p>";
echo "<ul>";
echo "<li>📊 <strong>users</strong> - Login credentials and employee info</li>";
echo "<li>👥 <strong>employees</strong> - Sensitive PII data (SSN, Credit Cards)</li>";
echo "<li>💰 <strong>financial_records</strong> - Company financial data</li>";
echo "</ul>";

echo "<br><p><strong>🔐 Test Credentials:</strong></p>";
echo "<ul>";
echo "<li>admin / password123 (Administrator)</li>";
echo "<li>jsmith / welcome123 (Finance Employee)</li>";
echo "<li>mjohnson / qwerty456 (HR Manager)</li>";
echo "<li>dbrown / admin123 (Sales Manager)</li>";
echo "</ul>";

echo "<br><p><strong>🎯 SQL Injection Targets:</strong></p>";
echo "<ul>";
echo "<li>Extract user passwords and emails</li>";
echo "<li>Dump employee SSNs and credit card numbers</li>";
echo "<li>Access company financial account balances</li>";
echo "</ul>";

echo "<br><div style='background: #f8f9fa; padding: 15px; border-radius: 5px;'>";
echo "<strong>🚀 Next Steps:</strong><br>";
echo "1. <a href='login.php'>Go to Login Page</a><br>";
echo "2. Start SQL injection testing<br>";
echo "3. Try to extract sensitive data from tables<br>";
echo "</div>";

$conn->close();
?>