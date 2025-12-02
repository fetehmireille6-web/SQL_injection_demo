<?php
session_start();
require_once 'config.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    
    // Basic validation
    if ($password !== $confirm_password) {
        $error = "Passwords do not match!";
    } elseif (strlen($password) < 6) {
        $error = "Password must be at least 6 characters!";
    } else {
        // Check if user already exists
        $check_sql = "SELECT * FROM users WHERE username = ? OR email = ?";
        $stmt = $conn->prepare($check_sql);
        $stmt->bind_param("ss", $username, $email);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            $error = "Username or email already exists!";
        } else {
            // Insert new user - Using prepared statement to prevent SQL injection
            $insert_sql = "INSERT INTO users (username, email, password) VALUES (?, ?, ?)";
            $stmt = $conn->prepare($insert_sql);
            
            // In a real application, you should hash the password
            // For demonstration, we're storing it plaintext (not recommended for production)
            $stmt->bind_param("sss", $username, $email, $password);
            
            if ($stmt->execute()) {
                $success = "Registration successful! You can now try to login with SQL injection.";
            } else {
                $error = "Registration failed: " . $conn->error;
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SQL Injection Demo - Register</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Roboto+Mono:wght@400;500&display=swap" rel="stylesheet">
</head>
<body>
    <div class="container">
        <header>
            <h1><i class="fas fa-user-plus"></i> Registration</h1>
            <p class="subtitle">Create a test account for SQL injection demonstration</p>
        </header>
        
        <nav>
            <ul>
                <li><a href="index.php"><i class="fas fa-home"></i> Home</a></li>
                <li><a href="login.php"><i class="fas fa-sign-in-alt"></i> Login (Vulnerable)</a></li>
                <li><a href="register.php" class="active"><i class="fas fa-user-plus"></i> Register</a></li>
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
                    <div class="card-header secure">
                        <i class="fas fa-shield-alt"></i>
                        <h3>Secure Registration</h3>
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
                                <label for="email"><i class="fas fa-envelope"></i> Email</label>
                                <input type="email" id="email" name="email" placeholder="Enter email" required>
                            </div>
                            
                            <div class="form-group">
                                <label for="password"><i class="fas fa-lock"></i> Password</label>
                                <input type="password" id="password" name="password" placeholder="Enter password" required>
                                <small class="form-hint">For demonstration only - not hashed</small>
                            </div>
                            
                            <div class="form-group">
                                <label for="confirm_password"><i class="fas fa-lock"></i> Confirm Password</label>
                                <input type="password" id="confirm_password" name="confirm_password" placeholder="Confirm password" required>
                            </div>
                            
                            <button type="submit" class="btn btn-primary"><i class="fas fa-user-plus"></i> Register</button>
                        </form>
                        
                        <div class="registration-note">
                            <h4><i class="fas fa-info-circle"></i> Note</h4>
                            <p>This registration form uses prepared statements to prevent SQL injection.</p>
                            <p>In a real application, you should:</p>
                            <ul>
                                <li>Hash passwords using bcrypt or Argon2</li>
                                <li>Validate email format</li>
                                <li>Implement CSRF protection</li>
                                <li>Add email verification</li>
                            </ul>
                        </div>
                    </div>
                </div>
                
                <div class="card">
                    <div class="card-header vulnerable">
                        <i class="fas fa-exclamation-triangle"></i>
                        <h3>Why Registration Should Be Secure</h3>
                    </div>
                    <div class="card-body">
                        <p>Even though login is the common target, registration forms can also be vulnerable:</p>
                        <div class="code-block">
                            <code>
                                // Vulnerable registration code<br>
                                $sql = "INSERT INTO users (username, password) VALUES ('$username', '$password')";<br>
                                <br>
                                // Attacker could inject:<br>
                                // Username: <span class="injection">admin', 'password'); DROP TABLE users; --</span><br>
                            </code>
                        </div>
                        
                        <p>This could result in:</p>
                        <ul>
                            <li>Data corruption or deletion</li>
                            <li>Creation of admin accounts</li>
                            <li>Extraction of sensitive data</li>
                            <li>Database takeover</li>
                        </ul>
                        
                        <p>Always use prepared statements for ALL database queries.</p>
                        
                        <div class="secure-code">
                            <h4><i class="fas fa-check-circle"></i> Secure Code Example</h4>
                            <div class="code-block">
                                <code>
                                    $stmt = $conn->prepare("INSERT INTO users (username, password) VALUES (?, ?)");<br>
                                    $stmt->bind_param("ss", $username, $hashed_password);<br>
                                    $stmt->execute();<br>
                                </code>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
        
        <footer>
            <p>SQL Injection Demonstration &copy; 2023 | For Educational Purposes Only</p>
            <p class="footer-note">Use this form to create test accounts for SQL injection demonstration.</p>
        </footer>
    </div>
    
    <script src="js/script.js"></script>
</body>
</html>