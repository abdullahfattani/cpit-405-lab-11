-- Student: Abdullah Alfattani | Student ID: 2338121
-- Non-destructive installation: creates only this lab's database and missing tables.
CREATE DATABASE IF NOT EXISTS cpit405_lab11 CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE cpit405_lab11;
CREATE TABLE IF NOT EXISTS products (
 id INT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
 name VARCHAR(100) NOT NULL UNIQUE,
 category VARCHAR(60) NOT NULL,
 price DECIMAL(10,2) NOT NULL CHECK (price >= 0),
 description VARCHAR(255) NOT NULL
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS orders (
 id INT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
 product_id INT UNSIGNED NOT NULL,
 product_name VARCHAR(100) NOT NULL,
 unit_price DECIMAL(10,2) NOT NULL CHECK (unit_price >= 0),
 quantity INT NOT NULL CHECK (quantity BETWEEN 1 AND 100),
 customer_name VARCHAR(100) NOT NULL, email VARCHAR(254) NOT NULL,
 phone VARCHAR(30) NOT NULL, car_make VARCHAR(60) NOT NULL,
 car_model VARCHAR(60) NOT NULL, car_year SMALLINT NOT NULL,
 needed_date DATE NOT NULL, comment VARCHAR(1000) NOT NULL DEFAULT '',
 status ENUM('Pending','Processing','Completed') NOT NULL DEFAULT 'Pending',
 created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY (product_id) REFERENCES products(id)
) ENGINE=InnoDB;
INSERT INTO products (name,category,price,description) VALUES
 ('Engine Oil Filter','Engine',35.00,'Replacement filter for routine engine maintenance.'),
 ('Front Brake Pads','Brakes',180.00,'Front axle brake pad set. Confirm fitment with your vehicle.'),
 ('Cabin Air Filter','Interior',55.00,'Helps keep cabin air clean and fresh.'),
 ('Spark Plug Set','Ignition',120.00,'Four spark plugs for a scheduled tune-up.')
ON DUPLICATE KEY UPDATE name = VALUES(name);
