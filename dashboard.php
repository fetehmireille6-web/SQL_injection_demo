<?php
session_start();
require_once 'config.php';

// Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

// Get user info
$user_id = $_SESSION['user_id'];
$sql = "SELECT * FROM users WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SQL Injection Demo - Dashboard</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Roboto+Mono:wght@400;500&display=swap" rel="stylesheet">
</head>
<body>
    <div class="container">
        <header>
            <h1><i class="fas fa-tachometer-alt"></i> User Dashboard</h1>
            <p class="subtitle">Welcome, <?php echo htmlspecialchars($user['username']); ?>!</p>
        </header>
        
        <nav>
            <ul>
                <li><a href="index.php"><i class="fas fa-home"></i> Home</a></li>
                <li><a href="login.php"><i class="fas fa-sign-in-alt"></i> Login (Vulnerable)</a></li>
                <li><a href="register.php"><i class="fas fa-user-plus"></i> Register</a></li>
                <li><a href="search.php"><i class="fas fa-search"></i> Search (Vulnerable)</a></li>
                <li><a href="dashboard.php" class="active"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
                <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
            </ul>
        </nav>
        
        <main>
            <div class="dashboard-grid">
                <div class="card">
                    <div class="card-header info">
                        <i class="fas fa-user-circle"></i>
                        <h3>Your Account</h3>
                    </div>
                    <div class="card-body">
                        <div class="user-info">
                            <p><strong>Username:</strong> <?php echo htmlspecialchars($user['username']); ?></p>
                            <p><strong>Email:</strong> <?php echo htmlspecialchars($user['email']); ?></p>
                            <p><strong>Member Since:</strong> <?php echo date('F j, Y', strtotime($user['created_at'])); ?></p>
                            <p><strong>User ID:</strong> <?php echo htmlspecialchars($user['id']); ?></p>
                        </div>
                        <div class="alert alert-warning">
                            <i class="fas fa-exclamation-triangle"></i>
                            <strong>Warning:</strong> Your password is stored in plain text for demonstration purposes. In a real application, passwords should always be hashed!
                        </div>
                    </div>
                </div>
                
                <div class="card">
                    <div class="card-header secure">
                        <i class="fas fa-shield-alt"></i>
                        <h3>Security Status</h3>
                    </div>
                    <div class="card-body">
                        <div class="security-check">
                            <div class="check-item check-bad">
                                <i class="fas fa-times-circle"></i>
                                <span>Password is not hashed</span>
                            </div>
                            <div class="check-item check-good">
                                <i class="fas fa-check-circle"></i>
                                <span>This page uses prepared statements</span>
                            </div>
                            <div class="check-item check-bad">
                                <i class="fas fa-times-circle"></i>
                                <span>Login page is vulnerable to SQLi</span>
                            </div>
                            <div class="check-item check-bad">
                                <i class="fas fa-times-circle"></i>
                                <span>Search page is vulnerable to SQLi</span>
                            </div>
                        </div>
                        <p>This dashboard is secure because it uses prepared statements to fetch user data.</p>
                        <div class="code-block">
                            <code>
                                $sql = "SELECT * FROM users WHERE id = ?";<br>
                                $stmt = $conn->prepare($sql);<br>
                                $stmt->bind_param("i", $user_id);<br>
                                $stmt->execute();<br>
                            </code>
                        </div>
                    </div>
                </div>
                
                <div class="card">
                    <div class="card-header vulnerable">
                        <i class="fas fa-exclamation-triangle"></i>
                        <h3>What Could Happen</h3>
                    </div>
                    <div class="card-body">
                        <p>If this page were vulnerable like the login page, an attacker could:</p>
                        <ul>
                            <li>Access other users' accounts</li>
                            <li>Extract all user data</li>
                            <li>Modify or delete user accounts</li>
                            <li>Escalate privileges</li>
                        </ul>
                        <p><strong>Vulnerable Code Example:</strong></p>
                        <div class="code-block">
                            <code>
                                // UNSAFE - Vulnerable to SQL injection<br>
                                $sql = "SELECT * FROM users WHERE id = $user_id";<br>
                                <br>
                                // Attacker could manipulate $user_id to:<br>
                                // <span class="injection">1 OR 1=1</span> - View all users<br>
                                // <span class="injection">1; DROP TABLE users; --</span> - Delete table<br>
                            </code>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="demo-section">
                <h2><i class="fas fa-graduation-cap"></i> Learning Points</h2>
                <div class="learning-points">
                    <div class="point">
                        <i class="fas fa-ban"></i>
                        <h4>Never Trust User Input</h4>
                        <p>Always validate, sanitize, and use parameterized queries for any user input that interacts with the database.</p>
                    </div>
                    <div class="point">
                        <i class="fas fa-code"></i>
                        <h4>Use Prepared Statements</h4>
                        <p>Prepared statements with parameterized queries separate SQL logic from data, preventing injection.</p>
                    </div>
                    <div class="point">
                        <i class="fas fa-user-secret"></i>
                        <h4>Principle of Least Privilege</h4>
                        <p>Database users should have only the permissions they need, not full admin access.</p>
                    </div>
                    <div class="point">
                        <i class="fas fa-eye"></i>
                        <h4>Input Validation</h4>
                        <p>Validate input format, length, and type before processing. Use allowlists, not denylists.</p>
                    </div>
                </div>
            </div>
        </main>
        
        <footer>
            <p>SQL Injection Demonstration &copy; 2023 | For Educational Purposes Only</p>
            <p class="footer-note">Logged in as: <?php echo htmlspecialchars($user['username']); ?></p>
        </footer>
    </div>
    
    <script src="js/script.js"></script>
</body>
</html>