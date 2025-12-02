<?php
session_start();
require_once 'config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SQL Injection Demo - Home</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Roboto+Mono:wght@400;500&display=swap" rel="stylesheet">
</head>
<body>
    <div class="container">
        <header>
            <h1><i class="fas fa-database"></i> SQL Injection Demonstration</h1>
            <p class="subtitle">Learn how SQL injection works and how to prevent it</p>
        </header>
        
        <nav>
            <ul>
                <li><a href="index.php" class="active"><i class="fas fa-home"></i> Home</a></li>
                <li><a href="login.php"><i class="fas fa-sign-in-alt"></i> Login (Vulnerable)</a></li>
                <li><a href="register.php"><i class="fas fa-user-plus"></i> Register</a></li>
                <li><a href="search.php"><i class="fas fa-search"></i> Search (Vulnerable)</a></li>
                <?php if (isset($_SESSION['user_id'])): ?>
                <li><a href="dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
                <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
                <?php endif; ?>
            </ul>
        </nav>
        
        <main>
            <div class="hero">
                <h2>Understanding SQL Injection</h2>
                <p>SQL injection is a code injection technique that might destroy your database. It is one of the most common web hacking techniques.</p>
                <p>This demonstration shows both vulnerable and secure implementations.</p>
            </div>
            
            <div class="content-grid">
                <div class="card">
                    <div class="card-header vulnerable">
                        <i class="fas fa-exclamation-triangle"></i>
                        <h3>Vulnerable Examples</h3>
                    </div>
                    <div class="card-body">
                        <p>These pages demonstrate SQL injection vulnerabilities:</p>
                        <ul>
                            <li><strong>Login Page:</strong> Bypass authentication using SQL injection</li>
                            <li><strong>Search Page:</strong> Extract all data from the database</li>
                        </ul>
                       
                    </div>
                </div>
                
                <div class="card">
                    <div class="card-header secure">
                        <i class="fas fa-shield-alt"></i>
                        <h3>Prevention Techniques</h3>
                    </div>
                    <div class="card-body">
                        <p>These methods protect against SQL injection:</p>
                        <ul>
                            <li><strong>Prepared Statements:</strong> Use parameterized queries</li>
                            <li><strong>Input Validation:</strong> Validate and sanitize user inputs</li>
                            <li><strong>Stored Procedures:</strong> Use predefined SQL procedures</li>
                            <li><strong>ORM:</strong> Use Object-Relational Mapping libraries</li>
                            <li><strong>Least Privilege:</strong> Limit database user permissions</li>
                        </ul>
                    </div>
                </div>
                
                <div class="card">
                    <div class="card-header info">
                        <i class="fas fa-info-circle"></i>
                        <h3>How It Works</h3>
                    </div>
                    <div class="card-body">
                        <p>SQL injection occurs when an attacker manipulates SQL queries by injecting malicious SQL code through user inputs.</p>
                        <p><strong>Vulnerable Query:</strong></p>
                        <div class="code-block">
                            <code>SELECT * FROM users WHERE username = '<span class="injection">$username</span>' AND password = '<span class="injection">$password</span>'</code>
                        </div>
                       
                    </div>
                </div>
            </div>
            
        
        </main>
        
        <footer>
            <p>SQL Injection Demonstration &copy; 2025 | For Educational Purposes Only</p>
            <p class="footer-note">This website is intentionally vulnerable to demonstrate SQL injection attacks for the GGIT program</p>
        </footer>
    </div>
    
    <script src="js/script.js"></script>
</body>
</html>