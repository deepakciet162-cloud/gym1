-- Database Configuration for Fitness Academy (AME)

CREATE DATABASE IF NOT EXISTS gym_db;
USE gym_db;

-- Users Table
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    phone VARCHAR(20) DEFAULT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'trainer', 'user') DEFAULT 'user',
    education ENUM('10th', '12th', 'Graduation', 'Post Graduation') DEFAULT NULL,
    course_selection ENUM('AME-CPT', 'AME-DPT') DEFAULT NULL,
    source ENUM('Friend', 'Google', 'Instagram', 'Other') DEFAULT NULL,
    referral_details VARCHAR(255) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Profiles Table (Extended User Data)
CREATE TABLE IF NOT EXISTS profiles (
    user_id INT PRIMARY KEY,
    goal ENUM('weightloss', 'muscle', 'endurance', 'recovery') DEFAULT 'weightloss',
    weight DECIMAL(5,2),
    height DECIMAL(5,2),
    avatar VARCHAR(255) DEFAULT 'default.png',
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Courses Table
CREATE TABLE IF NOT EXISTS courses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(100) NOT NULL,
    description TEXT,
    price DECIMAL(10,2) NOT NULL,
    trainer_id INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (trainer_id) REFERENCES users(id) ON DELETE SET NULL
);

-- Enrollments Table
CREATE TABLE IF NOT EXISTS enrollments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    course_id INT NOT NULL,
    status ENUM('active', 'completed', 'cancelled') DEFAULT 'active',
    enrolled_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE
);

-- Workouts Table
CREATE TABLE IF NOT EXISTS workouts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    trainer_id INT,
    title VARCHAR(100) NOT NULL,
    details TEXT NOT NULL,
    scheduled_date DATE,
    status ENUM('pending', 'completed') DEFAULT 'pending',
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (trainer_id) REFERENCES users(id) ON DELETE SET NULL
);

-- Diet Plans Table
CREATE TABLE IF NOT EXISTS diet_plans (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    trainer_id INT,
    meal_details TEXT NOT NULL,
    assigned_date DATE DEFAULT (CURDATE()),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (trainer_id) REFERENCES users(id) ON DELETE SET NULL
);

-- Progress Tracking Table
CREATE TABLE IF NOT EXISTS progress_tracking (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    current_weight DECIMAL(5,2) NOT NULL,
    notes TEXT,
    recorded_on DATE DEFAULT (CURDATE()),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Payments Table
CREATE TABLE IF NOT EXISTS payments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    amount DECIMAL(10,2) NOT NULL,
    provider VARCHAR(50) DEFAULT 'stripe',
    status ENUM('pending', 'completed', 'failed') DEFAULT 'completed',
    payment_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- INJECT MOCK DATA

-- Password for all mock users is: password123
-- Hash: $2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi

INSERT INTO users (id, name, email, password, role) VALUES 
(1, 'Admin Boss', 'admin@fit.test', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin'),
(2, 'Marcus Trainer', 'marcus@fit.test', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'trainer'),
(3, 'Elena Trainer', 'elena@fit.test', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'trainer'),
(4, 'James Wilson', 'james@fit.test', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'user'),
(5, 'Mia Thompson', 'mia@fit.test', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'user');

INSERT INTO profiles (user_id, goal, weight, height) VALUES 
(4, 'muscle', 185.00, 180.00),
(5, 'weightloss', 160.00, 165.00);

INSERT INTO courses (id, title, description, price, trainer_id) VALUES 
(1, 'Strength Mastery', 'Build raw power.', 49.00, 2),
(2, 'HIIT Burn', 'Torch fat fast.', 49.00, 3),
(3, 'Elite Plan', 'Custom 1 on 1 plan.', 99.00, 2);

INSERT INTO enrollments (user_id, course_id) VALUES 
(4, 1),
(5, 2);

INSERT INTO workouts (user_id, trainer_id, title, details, scheduled_date) VALUES 
(4, 2, 'Upper Body Power', 'Bench press 4x8, Pullups 4x10', CURDATE()),
(5, 3, 'Cardio Blast', '30m treadmill intervals', CURDATE());

INSERT INTO progress_tracking (user_id, current_weight, recorded_on) VALUES 
(4, 210, DATE_SUB(CURDATE(), INTERVAL 5 MONTH)),
(4, 205, DATE_SUB(CURDATE(), INTERVAL 4 MONTH)),
(4, 198, DATE_SUB(CURDATE(), INTERVAL 3 MONTH)),
(4, 192, DATE_SUB(CURDATE(), INTERVAL 2 MONTH)),
(4, 188, DATE_SUB(CURDATE(), INTERVAL 1 MONTH)),
(4, 185, CURDATE());

INSERT INTO payments (user_id, amount, status) VALUES 
(4, 49.00, 'completed'),
(5, 49.00, 'completed');
