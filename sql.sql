CREATE DATABASE IF NOT EXISTS shopping_db;
USE shopping_db;

CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(100) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL
);

CREATE TABLE IF NOT EXISTS products (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  category VARCHAR(50) NOT NULL DEFAULT 'Uncategorized',
  price DECIMAL(10,2) NOT NULL,
  image VARCHAR(255) NOT NULL
);

CREATE TABLE IF NOT EXISTS cart (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  product_id INT NOT NULL,
  quantity INT DEFAULT 1,
  FOREIGN KEY (user_id) REFERENCES users(id),
  FOREIGN KEY (product_id) REFERENCES products(id)
);

CREATE TABLE IF NOT EXISTS orders (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  total DECIMAL(10,2) NOT NULL,
  order_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id)
);

-- Note: We will replace these placeholder URLs with standard local paths once images are copied.
INSERT INTO products (name, category, price, image) VALUES 
('Premium Wireless Headphones', 'Tech', 15000.00, 'assets/product_headphone.png'),
('Luxury Matte Lipstick', 'Beauty', 2500.00, 'assets/product_lipstick.png'),
('Minimalist Leather Sneakers', 'Fashion', 5000.00, 'assets/product_shoes.png'),
('Designer T-Shirt', 'Fashion', 3500.00, 'assets/product_tshirt.png'),
('Emerald Silk Evening Gown', 'Fashion', 22000.00, 'assets/product_gown.png'),
('Tailored Men''s Suit', 'Fashion', 28000.00, 'assets/product_suit.png'),
('Luxury Eyeshadow Palette', 'Beauty', 4500.00, 'assets/product_eyeshadow.png'),
('Premium Gold Skin Serum', 'Beauty', 6000.00, 'assets/product_serum.png'),
('Ultra-Thin Studio Laptop', 'Tech', 120000.00, 'assets/product_laptop.png'),
('Luxe Smartwatch Pro', 'Tech', 35000.00, 'assets/product_smartwatch.png');
