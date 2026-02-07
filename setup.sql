-- setup.sql - Run this in phpMyAdmin to create database and table
-- Before using the Student Management System, execute this SQL

-- Note: This script uses simple, portable SQL (no IF/IGNORE) to
-- minimize parser/linter issues. Run CREATE DATABASE once.

CREATE DATABASE student_db;
USE student_db;

CREATE TABLE students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    course VARCHAR(50) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Courses table for dropdown selection when adding students
CREATE TABLE courses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL UNIQUE
);

-- Seed sample courses
INSERT INTO courses (name) VALUES
('Computer Science'),
('Mathematics I'),
('Communication Skills'),
('Physics I'),
('Introduction to Programming');
