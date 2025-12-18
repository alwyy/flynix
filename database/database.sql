-- Create database
CREATE DATABASE IF NOT EXISTS flynix_db;
USE flynix_db;

-- Users table
CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(50) NOT NULL,
  email VARCHAR(50) UNIQUE NOT NULL,
  phone VARCHAR(20),
  password VARCHAR(255) NOT NULL,
  role ENUM('user', 'admin') DEFAULT 'user',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert default admin (password: admin123)
INSERT INTO users (name, email, password, role) VALUES
('Administrator', 'admin@flynix.com', 'admin123', 'admin'),
('User', 'user@flynix.com', 'user123', 'user');

-- User Addresses table
CREATE TABLE user_addresses (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  label VARCHAR(50) NOT NULL, -- e.g., "Home", "Office"
  recipient_name VARCHAR(100) NOT NULL,
  phone VARCHAR(20) NOT NULL,
  address TEXT NOT NULL,
  latitude DECIMAL(10, 8),
  longitude DECIMAL(11, 8),
  is_default BOOLEAN DEFAULT FALSE,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Wishlist table
CREATE TABLE wishlists (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  product_id INT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
  UNIQUE KEY unique_wishlist (user_id, product_id)
);

-- Products table
CREATE TABLE products (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  description TEXT,
  price DECIMAL(10,2) NOT NULL,
  stock INT NOT NULL DEFAULT 0,
  image VARCHAR(200),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Orders table
CREATE TABLE orders (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  total_price DECIMAL(10,2) NOT NULL,
  status ENUM('pending','processing','shipped','completed','cancelled') DEFAULT 'pending',
  shipping_address TEXT,
  shipping_note TEXT,
  shipping_expedition VARCHAR(100),
  shipping_cost DECIMAL(10,2) DEFAULT 0,
  payment_method VARCHAR(50),
  payment_code VARCHAR(50) DEFAULT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Order items table
CREATE TABLE order_items (
  id INT AUTO_INCREMENT PRIMARY KEY,
  order_id INT NOT NULL,
  product_id INT NOT NULL,
  quantity INT NOT NULL,
  price DECIMAL(10,2) NOT NULL,
  FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
  FOREIGN KEY (product_id) REFERENCES products(id)
);

-- Insert products based on katalog.php
INSERT INTO products (name, description, price, stock, image) VALUES
('FLYNIX CLASSIC WHITE', 'Sepatu running klasik dengan desain yang nyaman dan stylish untuk penggunaan sehari-hari.', 799000.00, 50, 'classic_white.png'),
('FLYNIX ULTRA BLUE', 'Sepatu running modern dengan teknologi ultra ringan dan responsif.', 899000.00, 45, 'blue.png'),
('FLYNIX CLASSIC BLACK', 'Sepatu casual versatile yang cocok untuk berbagai acara formal dan informal.', 849000.00, 30, 'classic_black.png'),
('FLYNIX TRAIL WHITE', 'Sepatu trail yang dirancang khusus untuk medan berat dan off-road.', 949000.00, 25, 'trail_white.png'),
('FLYNIX TRAIL YELLOW', 'Sepatu trail dengan desain cerah dan eye-catching untuk petualangan Anda.', 999000.00, 20, 'trail_yellow.png'),
('FLYNIX TRAIL ZEBRA', 'Sepatu trail limited edition dengan pattern zebra yang eksklusif.', 1099000.00, 15, 'trail_zebra.png');
