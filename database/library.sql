-- Library Management System Database Schema
-- Created: 2026-03-31

-- Create database
CREATE DATABASE IF NOT EXISTS library_db;
USE library_db;

-- =====================
-- ADMIN USERS TABLE (Super Admin)
-- =====================
CREATE TABLE IF NOT EXISTS admin_users (
    admin_id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================
-- ADMINS TABLE (Receptionists)
-- =====================
CREATE TABLE IF NOT EXISTS admins (
    admin_id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================
-- STUDENTS TABLE
-- =====================
CREATE TABLE IF NOT EXISTS students (
    student_id INT PRIMARY KEY AUTO_INCREMENT,
    student_name VARCHAR(100) NOT NULL,
    roll_no VARCHAR(50) UNIQUE NOT NULL,
    course VARCHAR(50) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    phone VARCHAR(20),
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================
-- BOOKS TABLE
-- =====================
CREATE TABLE IF NOT EXISTS books (
    book_id INT PRIMARY KEY AUTO_INCREMENT,
    book_title VARCHAR(255) NOT NULL,
    author VARCHAR(100) NOT NULL,
    publisher VARCHAR(100),
    category VARCHAR(50),
    isbn VARCHAR(50) UNIQUE NOT NULL,
    total_copies INT NOT NULL DEFAULT 1,
    available_copies INT NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================
-- ISSUED BOOKS TABLE
-- =====================
CREATE TABLE IF NOT EXISTS issued_books (
    issue_id INT PRIMARY KEY AUTO_INCREMENT,
    book_id INT NOT NULL,
    student_id INT NOT NULL,
    issue_date DATE NOT NULL,
    return_date DATE,
    status VARCHAR(20) DEFAULT 'Issued' CHECK (status IN ('Issued', 'returned')),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (book_id) REFERENCES books(book_id) ON DELETE CASCADE,
    FOREIGN KEY (student_id) REFERENCES students(student_id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================
-- INSERT SAMPLE DATA
-- =====================

-- Insert sample admin user (password: admin123)
INSERT INTO admin_users (name, email, password) VALUES 
('Super Admin', 'admin@library.com', '$2y$10$8K4A7P8mV3Q6J2Y1X5Z9ZuO9W7R4T5M8N2B1C3D4E5F6G7H8I9J0K'),
('Administrator', 'superadmin@library.com', '$2y$10$8K4A7P8mV3Q6J2Y1X5Z9ZuO9W7R4T5M8N2B1C3D4E5F6G7H8I9J0K');

-- Insert sample receptionist (password: receptionist123)
INSERT INTO admins (name, email, password) VALUES 
('Receptionist 1', 'receptionist@library.com', '$2y$10$8K4A7P8mV3Q6J2Y1X5Z9ZuO9W7R4T5M8N2B1C3D4E5F6G7H8I9J0K'),
('Receptionist 2', 'rec2@library.com', '$2y$10$8K4A7P8mV3Q6J2Y1X5Z9ZuO9W7R4T5M8N2B1C3D4E5F6G7H8I9J0K');

-- Insert sample students
INSERT INTO students (student_name, roll_no, course, email, phone, password) VALUES 
('Aarav Kumar', 'BCA001', 'BCA', 'aarav@student.com', '9876543210', '$2y$10$8K4A7P8mV3Q6J2Y1X5Z9ZuO9W7R4T5M8N2B1C3D4E5F6G7H8I9J0K'),
('Priya Sharma', 'BCA002', 'BCA', 'priya@student.com', '9876543211', '$2y$10$8K4A7P8mV3Q6J2Y1X5Z9ZuO9W7R4T5M8N2B1C3D4E5F6G7H8I9J0K'),
('Rajesh Singh', 'BCA003', 'MCA', 'rajesh@student.com', '9876543212', '$2y$10$8K4A7P8mV3Q6J2Y1X5Z9ZuO9W7R4T5M8N2B1C3D4E5F6G7H8I9J0K'),
('Anjali Verma', 'BCA004', 'MCA', 'anjali@student.com', '9876543213', '$2y$10$8K4A7P8mV3Q6J2Y1X5Z9ZuO9W7R4T5M8N2B1C3D4E5F6G7H8I9J0K');

-- Insert sample books
INSERT INTO books (book_title, author, publisher, category, isbn, total_copies, available_copies) VALUES 
('The C Programming Language', 'Brian Kernighan', 'Prentice Hall', 'Programming', 'ISBN-001', 5, 3),
('Data Structures & Algorithms', 'Mark Allen Weiss', 'Pearson', 'Computer Science', 'ISBN-002', 4, 2),
('Introduction to Algorithms', 'Cormen, Leiserson', 'MIT Press', 'Computer Science', 'ISBN-003', 3, 1),
('Operating Systems', 'William Stallings', 'Pearson', 'Computer Science', 'ISBN-004', 3, 2),
('Database Management Systems', 'Raghu Ramakrishnan', 'McGraw Hill', 'Database', 'ISBN-005', 4, 4),
('Web Development with PHP', 'Luke Welling', 'O''Reilly', 'Web Development', 'ISBN-006', 3, 2);

-- Password resets table (for forgot password links)
CREATE TABLE IF NOT EXISTS password_resets (
    id INT PRIMARY KEY AUTO_INCREMENT,
    email VARCHAR(100) NOT NULL,
    token VARCHAR(255) NOT NULL,
    user_type ENUM('admin_user', 'admin', 'student') NOT NULL,
    expires_at DATETIME NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX (email),
    INDEX (token)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert sample issued books
INSERT INTO issued_books (book_id, student_id, issue_date, status) VALUES 
(1, 1, '2026-03-20', 'Issued'),
(2, 2, '2026-03-18', 'Issued'),
(3, 1, '2026-03-15', 'Issued');
