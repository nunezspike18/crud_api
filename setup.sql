-- ==============================================
-- STEP 1: Run this in phpMyAdmin or MySQL CLI
-- Go to: http://localhost/phpmyadmin
-- Click "SQL" tab and paste this entire block
-- ==============================================

-- Create the database
CREATE DATABASE IF NOT EXISTS crud_api_db;

-- Use the database
USE crud_api_db;

-- Create the students table
CREATE TABLE IF NOT EXISTS students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    course VARCHAR(100) NOT NULL,
    year_level INT NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Insert sample data
INSERT INTO students (name, email, course, year_level) VALUES
('Juan Dela Cruz', 'juan@email.com', 'BS Computer Science', 3),
('Maria Santos', 'maria@email.com', 'BS Information Technology', 2),
('Pedro Reyes', 'pedro@email.com', 'BS Computer Engineering', 1);

-- Confirm setup
SELECT 'Database and table created successfully!' AS message;
SELECT * FROM students;
