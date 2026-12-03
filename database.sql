CREATE DATABASE IF NOT EXISTS dream_electronics;
USE dream_electronics;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    fullname VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role VARCHAR(20) DEFAULT 'admin',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    product_name VARCHAR(100) NOT NULL,
    brand VARCHAR(50) NOT NULL,
    category VARCHAR(50) NOT NULL,
    buying_price DECIMAL(10,2) NOT NULL,
    selling_price DECIMAL(10,2) NOT NULL,
    stock INT NOT NULL DEFAULT 0,
    imei VARCHAR(50),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE customers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    fullname VARCHAR(100) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    location VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE sales (
    id INT AUTO_INCREMENT PRIMARY KEY,
    product_id INT,
    customer_id INT,
    quantity INT NOT NULL,
    total_amount DECIMAL(10,2) NOT NULL,
    payment_method VARCHAR(20) DEFAULT 'Cash',
    sale_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE SET NULL,
    FOREIGN KEY (customer_id) REFERENCES customers(id) ON DELETE SET NULL
);

-- Default Admin: email admin@dream.com , password: admin123
INSERT INTO users (fullname, email, password) VALUES ('Admin Dream', 'admin@dream.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');

-- Sample Products
INSERT INTO products (product_name, brand, category, buying_price, selling_price, stock) VALUES
('Samsung Galaxy A15', 'Samsung', 'Phone', 280000, 350000, 15),
('iPhone 13', 'Apple', 'Phone', 950000, 1150000, 8),
('Tecno Spark 20', 'Tecno', 'Phone', 230000, 295000, 20),
('Infinix Hot 40', 'Infinix', 'Phone', 260000, 320000, 12),
('AirPods Pro', 'Apple', 'Accessories', 45000, 75000, 30),
('Charger 25W', 'Samsung', 'Accessories', 15000, 25000, 50);

INSERT INTO customers (fullname, phone, location) VALUES ('Juma Mushi', '0755123456', 'Kariakoo'), ('Neema John', '0687987654', 'Ilala');