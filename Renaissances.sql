CREATE DATABASE renaissances;

USE renaissances;

CREATE TABLE users (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(100) NOT NULL,
    dob DATE,
    age INT(3),
    gender ENUM('Male', 'Female', 'Other'),
    mobile VARCHAR(15),
    class VARCHAR(50),
    streak INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
