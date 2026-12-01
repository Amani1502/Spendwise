-- Run in phpMyAdmin (or: mysql -u root < schema.sql)
CREATE DATABASE IF NOT EXISTS spendwise CHARACTER SET utf8mb4;
USE spendwise;

CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(80) NOT NULL,
  email VARCHAR(120) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  monthly_budget DECIMAL(10,2) NOT NULL DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS categories (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(40) NOT NULL,
  color VARCHAR(7) NOT NULL,
  icon VARCHAR(8) NOT NULL
);

CREATE TABLE IF NOT EXISTS expenses (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  category_id INT NOT NULL,
  title VARCHAR(120) NOT NULL,
  amount DECIMAL(10,2) NOT NULL,
  spent_on DATE NOT NULL,
  note VARCHAR(255) DEFAULT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (category_id) REFERENCES categories(id),
  INDEX (user_id, spent_on)
);

INSERT INTO categories (name, color, icon) VALUES
('Food','#e67e22','🍽️'),('Travel','#3498db','🚌'),('Shopping','#9b59b6','🛍️'),
('Bills','#e74c3c','💡'),('Health','#2ecc71','💊'),('Education','#f1c40f','📚'),
('Entertainment','#1abc9c','🎬'),('Other','#95a5a6','📦');
