CREATE DATABASE IF NOT EXISTS media_services_db;
USE media_services_db;

CREATE TABLE users (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    company_name VARCHAR(100),
    email VARCHAR(150) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('client', 'creator', 'admin') DEFAULT 'client',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE media_services (
    service_id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(100) NOT NULL,
    category VARCHAR(50) NOT NULL,
    base_price DECIMAL(10, 2) NOT NULL
);

CREATE TABLE campaign_orders (
    order_id INT AUTO_INCREMENT PRIMARY KEY,
    client_id INT NOT NULL,
    service_id INT NOT NULL,
    brief_text TEXT NOT NULL,
    deadline DATE NOT NULL,
    is_rush TINYINT(1) DEFAULT 0,
    status ENUM('Pending', 'In Production', 'In Revision', 'Completed') DEFAULT 'Pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (client_id) REFERENCES users(user_id),
    FOREIGN KEY (service_id) REFERENCES media_services(service_id)
);

INSERT INTO media_services (title, category, base_price) VALUES
('Promo Video Ad', 'Video', 250.00),
('Branding Kit', 'Design', 180.00),
('Social Media Campaign', 'Marketing', 300.00);
