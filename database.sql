CREATE DATABASE IF NOT EXISTS talabati CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE talabati;
CREATE TABLE users(id INT AUTO_INCREMENT PRIMARY KEY,name VARCHAR(120) NOT NULL,username VARCHAR(80) UNIQUE NOT NULL,password VARCHAR(255) NOT NULL,phone VARCHAR(30),role ENUM('admin','marketer','courier') NOT NULL,active TINYINT DEFAULT 1,created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP);
CREATE TABLE cities(id INT AUTO_INCREMENT PRIMARY KEY,name VARCHAR(100) UNIQUE NOT NULL);
CREATE TABLE orders(
 id INT AUTO_INCREMENT PRIMARY KEY,order_no VARCHAR(40) UNIQUE NOT NULL,product_name VARCHAR(150) NOT NULL,product_type VARCHAR(100),model VARCHAR(100),price DECIMAL(10,2) DEFAULT 0,
 city_id INT,address TEXT,recipient_name VARCHAR(150) NOT NULL,recipient_phone VARCHAR(40),notes TEXT,
 marketer_id INT,courier_id INT,status ENUM('new','assigned','received','delivering','delivered','cancelled','failed','postponed') DEFAULT 'new',
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
 FOREIGN KEY(city_id) REFERENCES cities(id) ON DELETE SET NULL,
 FOREIGN KEY(marketer_id) REFERENCES users(id) ON DELETE SET NULL,
 FOREIGN KEY(courier_id) REFERENCES users(id) ON DELETE SET NULL
);
CREATE TABLE order_logs(id INT AUTO_INCREMENT PRIMARY KEY,order_id INT,user_id INT NULL,action VARCHAR(255),created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,FOREIGN KEY(order_id) REFERENCES orders(id) ON DELETE CASCADE);
INSERT INTO users(name,username,password,phone,role) VALUES
('مدير طلبياتي','admin',MD5('admin123'),'0910000000','admin'),
('سارة المسوّقة','sara',MD5('123456'),'0920000000','marketer'),
('أحمد المندوب','ahmed',MD5('123456'),'0930000000','courier'),
('سالم المندوب','salem',MD5('123456'),'0940000000','courier');
INSERT INTO cities(name) VALUES('طرابلس'),('مصراتة'),('بنغازي'),('الزاوية'),('زليتن'),('الخمس');
