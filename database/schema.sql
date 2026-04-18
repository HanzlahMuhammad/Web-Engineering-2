CREATE DATABASE internship_db;
USE internship_db;

CREATE TABLE students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id VARCHAR(20) UNIQUE,
    name VARCHAR(100),
    email VARCHAR(100) UNIQUE,
    password VARCHAR(255),
    cnic VARCHAR(20),
    phone VARCHAR(15),
    cgpa DECIMAL(3,2) CHECK (cgpa BETWEEN 0 AND 4),
    department VARCHAR(50),
    resume VARCHAR(255)
);