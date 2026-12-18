CREATE DATABASE IF NOT EXISTS student_management;
USE student_management;

-- Users table (supports Admin/User roles)
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(120) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'user') NOT NULL DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Students table
CREATE TABLE IF NOT EXISTS students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_code VARCHAR(30) NOT NULL UNIQUE,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(120) NOT NULL UNIQUE,
    phone VARCHAR(25),
    department VARCHAR(80) NOT NULL,
    year_level VARCHAR(20) NOT NULL,
    gpa DECIMAL(3,2) DEFAULT 0.00,
    status ENUM('Active', 'Inactive', 'Graduated') DEFAULT 'Active',
    address TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Default Admin Account (Email: admin@devixo.com | Password: password)
INSERT INTO users (full_name, email, password, role) VALUES
('System Admin', 'admin@devixo.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin'),
('Standard User', 'user@devixo.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'user');

-- Sample Students
INSERT INTO students (student_code, full_name, email, phone, department, year_level, gpa, status, address) VALUES
('STU-1001', 'Ali Raza', 'ali.raza@example.com', '0300-1234567', 'Computer Science', '3rd Year', 3.75, 'Active', 'Karachi, Pakistan'),
('STU-1002', 'Ayesha Khan', 'ayesha.khan@example.com', '0312-9876543', 'Software Engineering', '4th Year', 3.90, 'Active', 'Lahore, Pakistan'),
('STU-1003', 'Usman Tariq', 'usman.tariq@example.com', '0321-4567890', 'Information Tech', '2nd Year', 3.40, 'Active', 'Islamabad, Pakistan'),
('STU-1004', 'Sara Ahmed', 'sara.ahmed@example.com', '0333-1122334', 'Data Science', '1st Year', 3.60, 'Active', 'Karachi, Pakistan'),
('STU-1005', 'Bilal Hussain', 'bilal.h@example.com', '0345-5566778', 'Computer Science', '4th Year', 3.20, 'Graduated', 'Multan, Pakistan'),
('STU-1006', 'Zainab Fatima', 'zainab.f@example.com', '0301-9988776', 'Cyber Security', '3rd Year', 3.85, 'Inactive', 'Rawalpindi, Pakistan');