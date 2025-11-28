CREATE DATABASE IF NOT EXISTS ecommerce_db;
USE ecommerce_db;
CREATE TABLE users(id INT AUTO_INCREMENT PRIMARY KEY,name VARCHAR(100),email VARCHAR(100),password VARCHAR(100),phone VARCHAR(15),address TEXT);
CREATE TABLE orders(id INT AUTO_INCREMENT PRIMARY KEY,user_id INT,order_id VARCHAR(50),items TEXT,total INT,status VARCHAR(50),date DATE);
CREATE TABLE tracking(id INT AUTO_INCREMENT PRIMARY KEY,order_id VARCHAR(50),step VARCHAR(50),date DATE);
INSERT INTO users(name,email,password) VALUES('Ammu','ammu@gmail.com','1234');
INSERT INTO orders(user_id,order_id,items,total,status,date) VALUES(1,'ORD1001','Crab Masala x1',2499,'Delivered','2025-10-30');
INSERT INTO tracking(order_id,step,date) VALUES('ORD1001','Shipped','2025-11-06'),('ORD1001','Delivered','2025-11-09');