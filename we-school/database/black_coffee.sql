-- database/black_coffee.sql
-- Black Coffee E-commerce Database Schema

CREATE DATABASE IF NOT EXISTS black_coffee CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE black_coffee;

-- Products table
CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    description TEXT,
    price DECIMAL(10,2) NOT NULL,
    image VARCHAR(255) DEFAULT 'default.jpg',
    category VARCHAR(100) NOT NULL,
    stock INT DEFAULT 100,
    likes INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Users table
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    phone VARCHAR(20),
    address TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Orders table
CREATE TABLE orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    total_amount DECIMAL(10,2) NOT NULL,
    status VARCHAR(50) DEFAULT 'pending',
    shipping_address TEXT NOT NULL,
    phone VARCHAR(20) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
);

-- Order items table
CREATE TABLE order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

-- Insert sample products
INSERT INTO products (name, description, price, category, image, likes) VALUES
('Hot Chocolate', 'Rich and creamy hot chocolate topped with whipped cream', 25.00, 'hot_chocolate', 'hot-chocolate.jpg', 30),
('Espresso Coffee', 'Strong and bold single shot espresso', 20.00, 'espresso', 'espresso.jpg', 50),
('Mocha Coffee', 'Perfect blend of espresso and chocolate', 30.00, 'mocha', 'mocha.jpg', 100),
('Latte Coffee', 'Smooth espresso with steamed milk', 28.00, 'latte', 'latte.jpg', 40),
('Biscoff Milkshake', 'Creamy milkshake with Biscoff cookie flavor', 35.00, 'milkshake', 'biscoff.jpg', 30),
('Salted Caramel Milkshake', 'Sweet and salty caramel milkshake', 38.00, 'milkshake', 'salted-caramel.jpg', 50),
('Decadent Chocolate Milkshake', 'Rich chocolate milkshake with whipped cream', 40.00, 'milkshake', 'chocolate.jpg', 100),
('Classic Chocolate Milkshake', 'Traditional chocolate milkshake', 32.00, 'milkshake', 'classic-chocolate.jpg', 40);