<?php
// Database configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'sql_injection_demo');

// Create connection
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Set charset to UTF-8
$conn->set_charset("utf8mb4");

// Create tables if they don't exist
function initializeDatabase($conn) {
    // Users table
    $users_table = "CREATE TABLE IF NOT EXISTS users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(50) UNIQUE NOT NULL,
        email VARCHAR(100) UNIQUE NOT NULL,
        password VARCHAR(255) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";
    
    // Products table
    $products_table = "CREATE TABLE IF NOT EXISTS products (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL,
        description TEXT,
        price DECIMAL(10, 2) NOT NULL,
        category VARCHAR(50),
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";
    
    // Execute queries
    $conn->query($users_table);
    $conn->query($products_table);
    
    // Insert sample products if table is empty
    $result = $conn->query("SELECT COUNT(*) as count FROM products");
    $row = $result->fetch_assoc();
    
    if ($row['count'] == 0) {
        $sample_products = [
            "('Laptop', 'High-performance laptop with 16GB RAM', 1299.99, 'Electronics')",
            "('Smartphone', 'Latest model with 128GB storage', 899.99, 'Electronics')",
            "('Coffee Maker', 'Automatic coffee machine', 149.99, 'Home Appliances')",
            "('Desk Chair', 'Ergonomic office chair', 299.99, 'Furniture')",
            "('Running Shoes', 'Lightweight running shoes', 89.99, 'Sports')",
            "('SQL Guide Book', 'Learn SQL programming', 39.99, 'Books')",
            "('Water Bottle', 'Insulated stainless steel', 24.99, 'Sports')",
            "('Backpack', 'Water-resistant laptop backpack', 59.99, 'Accessories')"
        ];
        
        $insert_query = "INSERT INTO products (name, description, price, category) VALUES " . implode(', ', $sample_products);
        $conn->query($insert_query);
    }
}

// Initialize database
initializeDatabase($conn);
?>