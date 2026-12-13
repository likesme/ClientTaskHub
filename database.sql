CREATE DATABASE IF NOT EXISTS client_task_hub CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE client_task_hub;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE tickets (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NULL,
    title VARCHAR(200) NOT NULL,
    description TEXT NOT NULL,
    priority ENUM('Low', 'Medium', 'High') DEFAULT 'Medium',
    status ENUM('Open', 'In Progress', 'Closed') DEFAULT 'Open',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
);

INSERT INTO tickets (title, description, priority, status) VALUES
('Fix contact form validation on homepage', 'Users can submit empty email fields on mobile Safari.', 'High', 'Open'),
('Update WordPress plugins & backup DB', 'Monthly maintenance check for client corporate site.', 'Medium', 'In Progress'),
('Optimize product gallery image loading', 'Compress hero banners to improve page speed score.', 'Low', 'Closed');
