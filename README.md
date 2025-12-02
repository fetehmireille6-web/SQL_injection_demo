# SQL Injection Demonstration Website

A comprehensive educational web application demonstrating SQL injection vulnerabilities and prevention techniques with an interactive, visually appealing interface.

## 📋 Overview

This project is an intentionally vulnerable PHP web application designed to:
- Demonstrate real-world SQL injection vulnerabilities in a safe, controlled environment
- Showcase the difference between vulnerable and secure code implementations
- Provide hands-on learning experience for developers and security professionals
- Explain prevention techniques with clear code examples

## ✨ Features

- **Interactive Vulnerable Pages**: Login and search pages with SQL injection vulnerabilities
- **Secure Implementations**: Registration and dashboard pages showing proper security practices
- **Educational Content**: Side-by-side code comparisons and detailed explanations
- **Beautiful UI**: Modern, responsive design with color-coded sections
- **Interactive Demos**: Built-in SQL injection payload suggestions
- **Real-time SQL Display**: Shows the actual SQL queries being executed

## 🚀 Quick Start Guide

### Prerequisites

- PHP 7.4 or higher
- MySQL 5.7 or higher
- Apache web server (or equivalent)
- Git (for cloning the repository)

### Installation Steps

1. **Clone the Repository**
   ```bash
   git clone https://github.com/yourusername/sql-injection-demo.git
   cd sql-injection-demo
   ```

2. **Configure the Database**
   ```bash
   # Import the database schema
   mysql -u root -p < vulnerable-db.sql
   ```
   
   Or manually:
   - Create a new MySQL database named `sql_injection_demo`
   - Import the SQL file from the project root

3. **Update Database Configuration** (if needed)
   Open `config.php` and update credentials:
   ```php
   define('DB_HOST', 'localhost');
   define('DB_USER', 'your_username');  // Change if needed
   define('DB_PASS', 'your_password');  // Change if needed
   define('DB_NAME', 'sql_injection_demo');
   ```

4. **Set Up Web Server**
   ```bash
   # For Apache on Ubuntu/Debian
   sudo cp -r sql-injection-demo /var/www/html/
   sudo chown -R www-data:www-data /var/www/html/sql-injection-demo
   
   # For XAMPP/WAMP/MAMP
   # Copy the folder to your htdocs/www directory
   ```

5. **Access the Application**
   Open your browser and navigate to:
   ```
   http://localhost/sql-injection-demo/
   ```

### Alternative: Using Docker (Optional)

If you have Docker installed, you can run:

```bash
# Build and run the application
docker-compose up -d

# Access at http://localhost:8080
```

## 🏗️ Project Structure

```
sql-injection-demo/
├── index.php              # Home page with overview
├── login.php             # Vulnerable login page
├── register.php          # Secure registration page
├── search.php            # Vulnerable search page
├── dashboard.php         # Secure dashboard page
├── logout.php            # Logout script
├── config.php            # Database configuration
├── vulnerable-db.sql     # Database schema and sample data
├── css/
│   └── style.css        # Main stylesheet
├── js/
│   └── script.js        # Interactive JavaScript
└── README.md            # This file
```

## 🔍 SQL Injection Demonstrations

### Test Cases to Try:

1. **Login Bypass**
   - Navigate to: `http://localhost/sql-injection-demo/login.php`
   - Username: `' OR '1'='1`
   - Password: `anything`
   - Result: Bypasses authentication

2. **Data Extraction via Search**
   - Navigate to: `http://localhost/sql-injection-demo/search.php`
   - Search for: `' UNION SELECT username, password, email, null FROM users --`
   - Result: Displays all user credentials

3. **Database Schema Discovery**
   - Search for: `' UNION SELECT table_name, null, null, null FROM information_schema.tables --`
   - Result: Lists all tables in the database

### Example Payloads:

| Page | Payload | Purpose |
|------|---------|---------|
| Login | `admin' --` | Comments out password check |
| Login | `' OR '1'='1' --` | Always true condition |
| Search | `' OR '1'='1` | Returns all records |
| Search | `'; DROP TABLE users; --` | Deletes table (demo-safe) |

## 🛡️ Security Features Demonstrated

### Vulnerable Code (Demonstration Only):
```php
// UNSAFE - Direct concatenation
$sql = "SELECT * FROM users WHERE username = '$username' AND password = '$password'";
```

### Secure Code (Prevention Techniques):
```php
// SAFE - Prepared statement
$stmt = $conn->prepare("SELECT * FROM users WHERE username = ? AND password = ?");
$stmt->bind_param("ss", $username, $hashed_password);
$stmt->execute();
```

### Prevention Methods Covered:
1. **Prepared Statements** (Parameterized Queries)
2. **Input Validation** and Sanitization
3. **Stored Procedures**
4. **Least Privilege Principle**
5. **Proper Error Handling**

## 📚 Educational Content

The application includes explanations of:

1. **How SQL Injection Works**
   - Code injection through user inputs
   - UNION-based attacks
   - Blind SQL injection concepts

2. **Impact of SQL Injection**
   - Data theft and exposure
   - Authentication bypass
   - Database manipulation
   - Complete system compromise

3. **Prevention Strategies**
   - Defense in depth approach
   - Input validation best practices
   - Security testing methodologies

## ⚙️ Configuration Options

### Database Customization
Edit `config.php` to:
- Change database connection parameters
- Modify table structures
- Adjust sample data

### UI Customization
Edit `css/style.css` to:
- Change color schemes
- Modify layout and responsive behavior
- Customize animations and transitions

### Content Updates
Each PHP file contains educational content that can be customized for specific training needs.

## 🧪 Testing Guidelines

### Safe Testing Environment
- This application should only run in isolated, controlled environments
- Never deploy on public-facing servers
- Use only test credentials

### Sample Data Included
- Default users: `admin/admin123`, `testuser/password123`
- Sample products for search functionality
- All passwords stored in plain text (for demonstration only)

## ⚠️ Important Security Warnings

🚨 **CRITICAL: DO NOT DEPLOY IN PRODUCTION**
- This application contains intentional vulnerabilities
- All passwords are stored in plain text
- No real-world security measures are implemented
- Designed for educational use only

### Safe Usage Guidelines:
1. Run only on localhost or isolated virtual machines
2. Never use real credentials
3. Disable internet access to the server
4. Destroy the environment after training
5. Do not modify for production use

## 🔧 Troubleshooting

### Common Issues:

1. **Database Connection Error**
   ```
   Solution: Verify credentials in config.php and ensure MySQL is running
   ```

2. **Page Not Found**
   ```
   Solution: Check web server configuration and document root
   ```

3. **Permission Denied**
   ```
   Solution: Set proper file permissions (755 for directories, 644 for files)
   ```

4. **SQL Import Issues**
   ```
   Solution: Import vulnerable-db.sql manually via phpMyAdmin
   ```

### Logs and Debugging:
- Check Apache error logs for PHP errors
- Enable PHP error reporting in config.php if needed
- Verify MySQL query logs for SQL issues

## 📖 Learning Resources

### For Students:
- Try all provided injection examples
- Experiment with creating new payloads
- Compare vulnerable vs secure code side-by-side
- Read the explanations on each page

### For Instructors:
- Use as a hands-on lab exercise
- Modify examples for specific training objectives
- Combine with security theory lessons
- Assess understanding through practical exercises

## 🆘 Support

For issues or questions:
1. Check the troubleshooting section above
2. Review PHP and MySQL error logs
3. Verify all installation steps were followed
4. Ensure all prerequisites are met

## 📄 License

This project is for educational purposes only. Use at your own risk in controlled environments only.

## 🙏 Acknowledgments

- Created for security education and awareness
- Inspired by OWASP Top 10 vulnerabilities
- Designed to promote secure coding practices

---
