-- Phone Store Database Schema
-- Database: phone_store_db

CREATE DATABASE IF NOT EXISTS phone_store_db;
USE phone_store_db;

-- Users table
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    phone VARCHAR(20),
    address TEXT,
    role ENUM('user', 'admin') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Products table
CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    brand VARCHAR(50) NOT NULL,
    model VARCHAR(50) NOT NULL,
    description TEXT,
    price DECIMAL(10, 2) NOT NULL,
    image VARCHAR(255) NOT NULL,
    stock INT DEFAULT 0,
    rating DECIMAL(3, 2) DEFAULT 0.00,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Cart table (for logged-in users)
CREATE TABLE IF NOT EXISTS cart (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    UNIQUE KEY unique_cart_item (user_id, product_id)
);

-- Orders table
CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    order_number VARCHAR(50) UNIQUE NOT NULL,
    total_amount DECIMAL(10, 2) NOT NULL,
    payment_method VARCHAR(50) NOT NULL,
    status ENUM('pending', 'processing', 'shipped', 'delivered', 'cancelled') DEFAULT 'pending',
    shipping_address TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Order items table
CREATE TABLE IF NOT EXISTS order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

-- Reviews table
CREATE TABLE IF NOT EXISTS reviews (
    id INT AUTO_INCREMENT PRIMARY KEY,
    product_id INT NOT NULL,
    user_id INT NOT NULL,
    rating INT NOT NULL CHECK (rating >= 1 AND rating <= 5),
    comment TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    UNIQUE KEY unique_review (product_id, user_id)
);

-- Insert admin user (password: admin123 - hashed)
INSERT INTO users (username, email, password, full_name, role) VALUES
('admin', 'admin@phonestore.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Administrator', 'admin');

-- Insert sample products
INSERT INTO products (name, brand, model, description, price, image, stock, rating) VALUES
('iPhone 15 Pro', 'iPhone', '15 Pro', 'Latest iPhone with A17 Pro chip, 48MP camera, and titanium design. Available in multiple colors.', 999.00, 'iphone1.png', 15, 4.8),
('iPhone 14', 'iPhone', '14', 'Powerful A15 Bionic chip, advanced camera system, and all-day battery life.', 699.00, 'iphone2.png', 20, 4.6),
('iPhone 13', 'iPhone', '13', 'A15 Bionic chip, dual-camera system, and cinematic mode.', 599.00, 'iphone3.png', 25, 4.5),
('Samsung Galaxy S24 Ultra', 'Samsung', 'S24 Ultra', 'Flagship Android phone with S Pen, 200MP camera, and Snapdragon 8 Gen 3.', 1199.00, 'samsung1.png', 12, 4.7),
('Samsung Galaxy S23', 'Samsung', 'S23', 'Premium design with Snapdragon 8 Gen 2 and 50MP camera.', 799.00, 'samsung2.png', 18, 4.6),
('Samsung Galaxy A54', 'Samsung', 'A54', 'Mid-range powerhouse with 50MP camera and 5G connectivity.', 449.00, 'samsung3.png', 30, 4.4),
('Honor Magic 5 Pro', 'Honor', 'Magic 5 Pro', 'Flagship with triple camera system, Snapdragon 8 Gen 2, and fast charging.', 899.00, 'honor1.png', 10, 4.5),
('Honor 90', 'Honor', '90', 'Premium mid-range with 200MP camera and stunning display.', 499.00, 'honor2.png', 22, 4.3);

