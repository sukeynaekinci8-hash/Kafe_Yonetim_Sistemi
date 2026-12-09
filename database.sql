CREATE DATABASE IF NOT EXISTS kafe_yonetim CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE kafe_yonetim;
CREATE TABLE IF NOT EXISTS users(
 id INT AUTO_INCREMENT PRIMARY KEY,name VARCHAR(120) NOT NULL,username VARCHAR(60) NOT NULL UNIQUE,
 password VARCHAR(255) NOT NULL,role ENUM('admin','garson','kasiyer') NOT NULL DEFAULT 'garson',
 is_active TINYINT(1) NOT NULL DEFAULT 1,created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS attendance(
 id INT AUTO_INCREMENT PRIMARY KEY,user_id INT NOT NULL,work_date DATE NOT NULL,check_in DATETIME NOT NULL,check_out DATETIME NULL,
 FOREIGN KEY(user_id) REFERENCES users(id),INDEX(work_date),INDEX(user_id,work_date)
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS products(
 id INT AUTO_INCREMENT PRIMARY KEY,name VARCHAR(120) NOT NULL,price DECIMAL(10,2) NOT NULL,is_active TINYINT(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS orders(
 id INT AUTO_INCREMENT PRIMARY KEY,table_no INT NOT NULL,created_by INT NOT NULL,status ENUM('pending','paid') NOT NULL DEFAULT 'pending',
 total DECIMAL(10,2) NOT NULL,payment_method ENUM('cash','card') NULL,paid_by INT NULL,paid_at DATETIME NULL,created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY(created_by) REFERENCES users(id),FOREIGN KEY(paid_by) REFERENCES users(id)
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS order_items(
 id INT AUTO_INCREMENT PRIMARY KEY,order_id INT NOT NULL,product_id INT NOT NULL,quantity INT NOT NULL,unit_price DECIMAL(10,2) NOT NULL,
 FOREIGN KEY(order_id) REFERENCES orders(id),FOREIGN KEY(product_id) REFERENCES products(id)
) ENGINE=InnoDB;
INSERT INTO users(name,username,password,role)
SELECT 'Sistem Yöneticisi','admin','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2uheWG/igi.','admin'
WHERE NOT EXISTS(SELECT 1 FROM users WHERE username='admin');
INSERT INTO products(name,price)
SELECT 'Türk Kahvesi',60.00 WHERE NOT EXISTS(SELECT 1 FROM products WHERE name='Türk Kahvesi');
INSERT INTO products(name,price)
SELECT 'Çay',20.00 WHERE NOT EXISTS(SELECT 1 FROM products WHERE name='Çay');
INSERT INTO products(name,price)
SELECT 'Latte',85.00 WHERE NOT EXISTS(SELECT 1 FROM products WHERE name='Latte');
