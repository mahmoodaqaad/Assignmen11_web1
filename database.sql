CREATE DATABASE IF NOT EXISTS student_management
    CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE student_management;

CREATE TABLE IF NOT EXISTS students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    age INT,
    major VARCHAR(100) NOT NULL,
    gpa DECIMAL(3, 2) NOT NULL DEFAULT 0.00,
    is_active BOOLEAN NOT NULL DEFAULT TRUE,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

INSERT INTO students (name, email, age, major, gpa, is_active)
VALUES
    ('mahmood', 'mahmood@gmail.com', 21, 'front end', 4.0, TRUE),
    ('khaled', 'khaled@gmail.com', 20, 'backend', 3.50, TRUE)
ON DUPLICATE KEY UPDATE id = id;
