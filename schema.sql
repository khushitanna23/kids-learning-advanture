-- SparkleSprout Kids Learning Platform
-- MySQL Database Schema

CREATE DATABASE IF NOT EXISTS sparklesprout_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE sparklesprout_db;

-- Users table (parents register; child name stored in name field)
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    total_stars INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Admin users
CREATE TABLE IF NOT EXISTS admin (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(80) NOT NULL UNIQUE,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Quiz scores
CREATE TABLE IF NOT EXISTS quiz_scores (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    score INT NOT NULL DEFAULT 0,
    stars INT NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Activity tracking
CREATE TABLE IF NOT EXISTS activities (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    activity_type VARCHAR(50) NOT NULL,
    activity_name VARCHAR(120) NOT NULL,
    stars_earned INT DEFAULT 1,
    completed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Quiz questions (managed by admin)
CREATE TABLE IF NOT EXISTS quiz_questions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    question TEXT NOT NULL,
    option_a VARCHAR(200) NOT NULL,
    option_b VARCHAR(200) NOT NULL,
    option_c VARCHAR(200) NOT NULL,
    option_d VARCHAR(200) NOT NULL,
    correct_option CHAR(1) NOT NULL DEFAULT 'a',
    category VARCHAR(50) DEFAULT 'general',
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Default admin — password: "password" OR run database/setup-admin.php for admin123
INSERT INTO admin (username, email, password) VALUES
('admin', 'admin@sparklesprout.local', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');

-- Sample quiz questions
INSERT INTO quiz_questions (question, option_a, option_b, option_c, option_d, correct_option, category) VALUES
('What color is the sky on a sunny day?', 'Green', 'Blue', 'Pink', 'Brown', 'b', 'colors'),
('How many legs does a dog have?', 'Two', 'Four', 'Six', 'Eight', 'b', 'animals'),
('Which letter comes first in the alphabet?', 'B', 'Z', 'A', 'M', 'c', 'alphabet'),
('What do bees make?', 'Milk', 'Honey', 'Juice', 'Bread', 'b', 'nature'),
('How many fingers do you have on one hand?', 'Three', 'Four', 'Five', 'Six', 'c', 'numbers'),
('Which animal says Moo?', 'Cat', 'Cow', 'Bird', 'Fish', 'b', 'animals'),
('What shape has three sides?', 'Circle', 'Square', 'Triangle', 'Star', 'c', 'shapes'),
('What fruit is yellow and monkeys love it?', 'Apple', 'Banana', 'Grape', 'Orange', 'b', 'food');
