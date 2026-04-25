CREATE DATABASE IF NOT EXISTS login_users;

USE login_users;

DROP TABLE IF EXISTS users;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO users (username, password) VALUES
('admin', '123456'),
('user1', '111111'),
('user2', '222222'),
('user3', '333333'),
('test',  'password');
