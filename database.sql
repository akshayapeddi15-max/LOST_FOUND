CREATE DATABASE lost_found;
USE lost_found;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    email VARCHAR(100) UNIQUE,
    password VARCHAR(255)
);

CREATE TABLE admin (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(100),
    password VARCHAR(255)
);

CREATE TABLE items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    type ENUM('lost','found'),
    name VARCHAR(255),
    description TEXT,
    location VARCHAR(255),
    date DATE,
    image VARCHAR(255),
    status VARCHAR(50) DEFAULT 'pending'
);

CREATE TABLE claims (
    id INT AUTO_INCREMENT PRIMARY KEY,
    item_id INT,
    user_name VARCHAR(100),
    message TEXT,
    status VARCHAR(50) DEFAULT 'pending',
    FOREIGN KEY(item_id) REFERENCES items(id)
);

INSERT INTO admin(email,password)
VALUES('admin@gcet.edu.in','admin123');