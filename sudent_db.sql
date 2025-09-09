-- Drop existing database if exists
DROP DATABASE IF EXISTS student_db;

-- Create new database
CREATE DATABASE student_db;
USE student_db;

-- Admin table
CREATE TABLE admin (
    username VARCHAR(50) PRIMARY KEY,
    password VARCHAR(255) NOT NULL
);

-- No admin inserted → start fresh

-- Students table
CREATE TABLE students (
    id_number VARCHAR(20) PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    course VARCHAR(50) NOT NULL
);

-- Optional: sample students (can remove if you want it empty)
INSERT INTO students (id_number, name, email, course) VALUES
('2025001', 'Juan Dela Cruz', 'juan@example.com', 'IT'),
('2025002', 'Maria Santos', 'maria@example.com', 'CS');
