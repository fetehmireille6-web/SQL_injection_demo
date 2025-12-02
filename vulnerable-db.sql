-- Create database
CREATE DATABASE IF NOT EXISTS sql_injection_demo;
USE sql_injection_demo;

-- Users table
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Products table
CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    price DECIMAL(10, 2) NOT NULL,
    category VARCHAR(50),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert sample products
INSERT INTO products (name, description, price, category) VALUES
('Laptop', 'High-performance laptop with 16GB RAM', 1299.99, 'Electronics'),
('Smartphone', 'Latest model with 128GB storage', 899.99, 'Electronics'),
('Coffee Maker', 'Automatic coffee machine', 149.99, 'Home Appliances'),
('Desk Chair', 'Ergonomic office chair', 299.99, 'Furniture'),
('Running Shoes', 'Lightweight running shoes', 89.99, 'Sports'),
('SQL Guide Book', 'Learn SQL programming', 39.99, 'Books'),
('Water Bottle', 'Insulated stainless steel', 24.99, 'Sports'),
('Backpack', 'Water-resistant laptop backpack', 59.99, 'Accessories');

-- Insert a default admin user (password: admin123)
INSERT INTO users (username, email, password) VALUES
('admin', 'admin@demo.com', 'admin123'),
('testuser', 'test@demo.com', 'password123');