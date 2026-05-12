CREATE DATABASE IF NOT EXISTS food_order_db;
USE food_order_db;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(15),
    address TEXT,
    role ENUM('user', 'admin') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE food_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    price DECIMAL(10,2) NOT NULL,
    image VARCHAR(255),
    category VARCHAR(50),
    available TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    total_amount DECIMAL(10,2) NOT NULL,
    status ENUM('Pending', 'Confirmed', 'Delivered', 'Cancelled') DEFAULT 'Pending',
    order_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id)
);

CREATE TABLE order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    food_id INT NOT NULL,
    quantity INT NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id),
    FOREIGN KEY (food_id) REFERENCES food_items(id)
);

INSERT INTO users (name, email, password, phone, address, role) VALUES 
('Admin', 'admin@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '9876543210', 'Admin Address', 'admin');

INSERT INTO food_items (name, description, price, image, category) VALUES 
('Butter Chicken', 'Creamy tomato based curry with tender chicken', 280.00, 'butter_chicken.jpg', 'Main Course'),
('Paneer Tikka', 'Grilled cottage cheese with spices', 220.00, 'paneer_tikka.jpg', 'Starters'),
('Veg Biryani', 'Fragrant rice with mixed vegetables', 180.00, 'veg_biryani.jpg', 'Main Course'),
('Chicken Biryani', 'Aromatic rice with spiced chicken', 250.00, 'chicken_biryani.jpg', 'Main Course'),
('Masala Dosa', 'Crispy crepe with potato filling', 120.00, 'masala_dosa.jpg', 'South Indian'),
('Gulab Jamun', 'Sweet milk dumplings in sugar syrup', 80.00, 'gulab_jamun.jpg', 'Desserts'),
('Mango Lassi', 'Sweet yogurt drink with mango', 60.00, 'mango_lassi.jpg', 'Beverages'),
('Samosa', 'Crispy pastry with spiced potato filling', 40.00, 'samosa.jpg', 'Starters');
