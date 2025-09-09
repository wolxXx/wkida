-- Create the database
CREATE DATABASE IF NOT EXISTS wkida_shop CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

-- Use the database
USE wkida_shop;

-- Create categories table
CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    description TEXT,
    image VARCHAR(255),
    parent_id INT,
    created_at DATETIME NOT NULL,
    updated_at DATETIME,
    FOREIGN KEY (parent_id) REFERENCES categories(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- Create products table
CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    description TEXT,
    price DECIMAL(10, 2) NOT NULL,
    stock INT NOT NULL DEFAULT 0,
    image VARCHAR(255),
    featured BOOLEAN NOT NULL DEFAULT FALSE,
    category_id INT,
    created_at DATETIME NOT NULL,
    updated_at DATETIME,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- Create orders table
CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    customer_name VARCHAR(255) NOT NULL,
    customer_email VARCHAR(255) NOT NULL,
    customer_address VARCHAR(255) NOT NULL,
    customer_city VARCHAR(255) NOT NULL,
    customer_postal_code VARCHAR(20) NOT NULL,
    customer_country VARCHAR(255) NOT NULL,
    total_amount DECIMAL(10, 2) NOT NULL,
    status VARCHAR(50) NOT NULL,
    created_at DATETIME NOT NULL,
    updated_at DATETIME,
    payment_method VARCHAR(50) NULL
) ENGINE=InnoDB;

-- Create order_items table
CREATE TABLE IF NOT EXISTS order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    total DECIMAL(10, 2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE RESTRICT
) ENGINE=InnoDB;

-- Insert sample categories
INSERT INTO categories (name, description, created_at) VALUES
('Electronics', 'Electronic devices and gadgets', NOW()),
('Clothing', 'Apparel and fashion items', NOW()),
('Books', 'Books and publications', NOW()),
('Home & Kitchen', 'Home and kitchen products', NOW());

-- Insert sample products
INSERT INTO products (name, description, price, stock, featured, category_id, created_at) VALUES
('Smartphone X', 'Latest smartphone with advanced features', 699.99, 50, TRUE, 1, NOW()),
('Laptop Pro', 'High-performance laptop for professionals', 1299.99, 25, TRUE, 1, NOW()),
('Wireless Headphones', 'Noise-cancelling wireless headphones', 149.99, 100, FALSE, 1, NOW()),
('T-Shirt', 'Comfortable cotton t-shirt', 19.99, 200, FALSE, 2, NOW()),
('Jeans', 'Classic blue jeans', 49.99, 150, FALSE, 2, NOW()),
('Dress Shirt', 'Formal dress shirt', 39.99, 75, TRUE, 2, NOW()),
('Programming Guide', 'Comprehensive programming guide', 29.99, 30, FALSE, 3, NOW()),
('Novel', 'Bestselling fiction novel', 14.99, 50, FALSE, 3, NOW()),
('Cookbook', 'Collection of delicious recipes', 24.99, 40, TRUE, 3, NOW()),
('Coffee Maker', 'Automatic coffee maker', 89.99, 20, TRUE, 4, NOW()),
('Blender', 'High-speed blender for smoothies', 69.99, 15, FALSE, 4, NOW()),
('Toaster', '2-slice toaster', 29.99, 30, FALSE, 4, NOW());
