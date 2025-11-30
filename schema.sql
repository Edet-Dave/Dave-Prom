CREATE DATABASE IF NOT EXISTS renaissance CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE renaissance;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120),
    class VARCHAR(8),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP

);

CREATE TABLE subjects (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(140) UNIQUE
);

CREATE TABLE topics (
    id INT AUTO_INCREMENT PRIMARY KEY, 
    subject_id INT,
    title VARCHAR(255),
    content TEXT,
    FOREIGN KEY (subject_id)
    REFERENCES subjects(id) ON DELETE CASCADE
);

CREATE TABLE progress(
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    subject_id INT,
    topic_id INT,
    percent INT DEFAULT 0,
    updated_at TIMESTAMP DEFAULT
    CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id)
    REFERENCES users(id)
);

CREATE TABLE quests (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255),
    description TEXT,
    coins INT DEFAULT 0
);

CREATE TABLE user_coins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    coins INT DEFAULT 0,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
)