<?php
session_start();
require_once 'config.php';

$results = [];
$query_used = '';
$search_term = '';

if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['q'])) {
    $search_term = $_GET['q'];
    
    // UNSAFE: Direct concatenation - VULNERABLE TO SQL INJECTION
    $sql = "SELECT * FROM products WHERE name LIKE '%$search_term%' OR description LIKE '%$search_term%'";
    $query_used = htmlspecialchars($sql);
    
    $result = $conn->query($sql);
    
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $results[] = $row;
        }
    } else {
        $error = "Error in query: " . $conn->error;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SQL Injection Demo - Vulnerable Search</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Roboto+Mono:wght@400;500&display=swap" rel="stylesheet">
</head>
<body>
    <div class="container">
        <header>
            <h1><i class="fas fa-search"></i> Vulnerable Search</h1>
            <p class="subtitle">This search form is vulnerable to SQL injection</p>
        </header>
        
        <nav>
            <ul>
                <li><a href="index.php"><i class="fas fa-home"></i> Home</a></li>
                <li><a href="login.php"><i class="fas fa-sign-in-alt"></i> Login (Vulnerable)</a></li>
                <li><a href="register.php"><i class="fas fa-user-plus"></i> Register</a></li>
                <li><a href="search.php" class="active"><i class="fas fa-search"></i> Search (Vulnerable)</a></li>
                <?php if (isset($_SESSION['user_id'])): ?>
                <li><a href="dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
                <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
                <?php endif; ?>
            </ul>
        </nav>
        
        <main>
            <div class="search-section">
                <div class="card">
                    <div class="card-header vulnerable">
                        <i class="fas fa-exclamation-triangle"></i>
                        <h3>Vulnerable Search Form</h3>
                    </div>
                    <div class="card-body">
                        <form method="GET" action="">
                            <div class="form-group">
                                <label for="search"><i class="fas fa-search"></i> Search Products</label>
                                <input type="text" id="search" name="q" placeholder="Search for products..." value="<?php echo htmlspecialchars($search_term); ?>" required>
                                
                            </div>
                            <button type="submit" class="btn btn-danger"><i class="fas fa-search"></i> Search (Vulnerable)</button>
                        </form>
                        
                    </div>
                </div>
                
                <?php if (!empty($results) || $query_used): ?>
                <div class="card">
                    <div class="card-header info">
                        <i class="fas fa-list"></i>
                        <h3>Search Results</h3>
                    </div>
                    <div class="card-body">
                        <?php if (empty($results)): ?>
                        <p>No products found.</p>
                        <?php else: ?>
                        <div class="table-container">
                            <table>
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Name</th>
                                        <th>Description</th>
                                        <th>Price</th>
                                        <th>Category</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($results as $product): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($product['id']); ?></td>
                                        <td><?php echo htmlspecialchars($product['name']); ?></td>
                                        <td><?php echo htmlspecialchars($product['description']); ?></td>
                                        <td>$<?php echo htmlspecialchars($product['price']); ?></td>
                                        <td><?php echo htmlspecialchars($product['category']); ?></td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                        <p class="result-count">Found <?php echo count($results); ?> product(s).</p>
                        <?php endif; ?>
                    </div>
                </div>
                
                <div class="card">
                    <div class="card-header warning">
                        <i class="fas fa-code"></i>
                        <h3>SQL Query Executed</h3>
                    </div>
                    <div class="card-body">
                        <div class="code-block">
                            <?php echo $query_used; ?>
                        </div>
                        <p class="query-note">This query is vulnerable! User input is directly concatenated without sanitization.</p>
                        
                        <h4><i class="fas fa-shield-alt"></i> Secure Alternative</h4>
                        <div class="code-block">
                            <code>
                                // Prepare statement<br>
                                $stmt = $conn->prepare("SELECT * FROM products WHERE name LIKE ? OR description LIKE ?");<br>
                                <br>
                                // Bind parameters<br>
                                $search_param = "%$search_term%";<br>
                                $stmt->bind_param("ss", $search_param, $search_param);<br>
                                <br>
                                // Execute<br>
                                $stmt->execute();<br>
                            </code>
                        </div>
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </main>
        
        <footer>
            <p>SQL Injection Demonstration &copy; 2023 | For Educational Purposes Only</p>
            <p class="footer-note">This search form is intentionally vulnerable to demonstrate SQL injection attacks for the GGIT program.</p>
        </footer>
    </div>
    
    <script src="js/script.js"></script>
</body>
</html>