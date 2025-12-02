<?php
session_start();
require_once 'config.php';

$error = '';
$success = '';
$query_used = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];
    
    // UNSAFE: Direct concatenation - VULNERABLE TO SQL INJECTION
    $sql = "SELECT * FROM users WHERE username = '$username' AND password = '$password'";
    $query_used = htmlspecialchars($sql);
    
    $result = $conn->query($sql);
    
    if ($result && $result->num_rows > 0) {
        $user = $result->fetch_assoc();
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $success = "Login successful! Welcome, " . htmlspecialchars($user['username']) . ". You bypassed authentication!";
        header("Location: dashboard.php");
        exit();
    } else {
        $error = "Invalid username or password!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SQL Injection Demo - Vulnerable Login</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Roboto+Mono:wght@400;500&display=swap" rel="stylesheet">
</head>
<body>
    <div class="container">
        <header>
            <h1><i class="fas fa-sign-in-alt"></i> Vulnerable Login</h1>
            <p class="subtitle">This login form is vulnerable to SQL injection</p>
        </header>
        
        <nav>
            <ul>
                <li><a href="index.php"><i class="fas fa-home"></i> Home</a></li>
                <li><a href="login.php" class="active"><i class="fas fa-sign-in-alt"></i> Login (Vulnerable)</a></li>
                <li><a href="register.php"><i class="fas fa-user-plus"></i> Register</a></li>
                <li><a href="search.php"><i class="fas fa-search"></i> Search (Vulnerable)</a></li>
                <?php if (isset($_SESSION['user_id'])): ?>
                <li><a href="dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
                <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
                <?php endif; ?>
            </ul>
        </nav>
        
        <main>
            <div class="content-row">
                <div class="card">
                    <div class="card-header vulnerable">
                        <i class="fas fa-exclamation-triangle"></i>
                        <h3>Vulnerable Login Form</h3>
                    </div>
                    <div class="card-body">
                        <?php if ($error): ?>
                        <div class="alert alert-danger">
                            <i class="fas fa-times-circle"></i> <?php echo $error; ?>
                        </div>
                        <?php endif; ?>
                        
                        <?php if ($success): ?>
                        <div class="alert alert-success">
                            <i class="fas fa-check-circle"></i> <?php echo $success; ?>
                        </div>
                        <?php endif; ?>
                        
                        <form method="POST" action="">
                            <div class="form-group">
                                <label for="username"><i class="fas fa-user"></i> Username</label>
                                <input type="text" id="username" name="username" placeholder="Enter username" required>
                            </div>
                            
                            <div class="form-group">
                                <label for="password"><i class="fas fa-lock"></i> Password</label>
                                <input type="password" id="password" name="password" placeholder="Enter password" required>
                               
                            </div>
                            
                            <button type="submit" class="btn btn-danger"><i class="fas fa-sign-in-alt"></i> Login</button>
                        </form>
                        
                       
                    </div>
                </div>
                
                <div class="card">
                    <div class="card-header secure">
                        <i class="fas fa-shield-alt"></i>
                        <h3>Secure Login Alternative</h3>
                    </div>
                    <div class="card-body">
                        <p>The secure version uses prepared statements:</p>
                        <div class="code-block">
                            <code>
                                // Prepare statement<br>
                                $stmt = $conn->prepare("SELECT * FROM users WHERE username = ? AND password = ?");<br>
                                <br>
                                // Bind parameters<br>
                                $stmt->bind_param("ss", $username, $password);<br>
                                <br>
                                // Execute<br>
                                $stmt->execute();<br>
                                <br>
                                // Get result<br>
                                $result = $stmt->get_result();<br>
                            </code>
                        </div>
                        
                        <p>Additionally, you should:</p>
                        <ul>
                            <li>Use password hashing (bcrypt, Argon2)</li>
                            <li>Implement rate limiting</li>
                            <li>Use multi-factor authentication</li>
                            <li>Validate input format</li>
                        </ul>
                        
                        <a href="register.php" class="btn btn-primary"><i class="fas fa-user-plus"></i> Create Test Account</a>
                    </div>
                </div>
            </div>
            
            <?php if ($query_used): ?>
            <div class="card">
                <div class="card-header info">
                    <i class="fas fa-code"></i>
                    <h3>SQL Query Executed</h3>
                </div>
                <div class="card-body">
                    <div class="code-block">
                        <?php echo $query_used; ?>
                    </div>
                    <p class="query-note">This query is vulnerable to SQL injection because user input is directly concatenated into the SQL string.</p>
                </div>
            </div>
            <?php endif; ?>
        </main>
        
        <footer>
            <p>SQL Injection Demonstration &copy; 2025 | For Educational Purposes Only</p>
            <p class="footer-note">This login form is intentionally vulnerable to demonstrate SQL injection attacks for the GGIT program.</p>
        </footer>
    </div>
    
    <script src="js/script.js"></script>
</body>
</html>