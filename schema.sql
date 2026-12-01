CREATE DATABASE IF NOT EXISTS booba_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE booba_db;

CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    category VARCHAR(80) NOT NULL DEFAULT 'Trà sữa',
    price DECIMAL(12,0) NOT NULL,
    stock INT NOT NULL DEFAULT 0,
    image VARCHAR(255) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS customers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    phone VARCHAR(20) NOT NULL UNIQUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    customer_id INT NULL,
    customer_name VARCHAR(150) NOT NULL,
    total DECIMAL(12,0) NOT NULL,
    status ENUM('Đang xử lý','Hoàn thành','Đã hủy') NOT NULL DEFAULT 'Hoàn thành',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (customer_id) REFERENCES customers(id) ON DELETE SET NULL
);

CREATE TABLE IF NOT EXISTS order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NULL,
    product_name VARCHAR(150) NOT NULL,
    quantity INT NOT NULL,
    price DECIMAL(12,0) NOT NULL,
    subtotal DECIMAL(12,0) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE SET NULL
);

INSERT INTO products (name, category, price, stock) VALUES
('Trà sữa truyền thống','Trà sữa',30000,50),
('Trà sữa trân châu đường đen','Trà sữa',35000,40),
('Trà đào cam sả','Trà trái cây',32000,35),
('Matcha latte','Đá xay',38000,25),
('Hồng trà sữa','Trà sữa',28000,45)
ON DUPLICATE KEY UPDATE name=VALUES(name);
