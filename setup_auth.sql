-- setup_auth.sql - Run this in phpMyAdmin to create users table for signup/login
-- Use database student_db (must already exist from setup.sql)

USE student_db;

-- Users table (teachers and students)
-- Use simple, widely compatible column definitions
CREATE TABLE users (
    id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role VARCHAR(20) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
