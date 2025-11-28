-- Time Tracking System Database Schema
-- Created for PHP/MySQL Time Tracking Application

-- Create database
CREATE DATABASE IF NOT EXISTS time_tracker;
USE time_tracker;

-- Users table for authentication
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    first_name VARCHAR(50) NOT NULL,
    last_name VARCHAR(50) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Time entries table
CREATE TABLE time_entries (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    task_name VARCHAR(255) NOT NULL,
    project_name VARCHAR(100),
    entry_date DATE NOT NULL,
    start_time TIME NOT NULL,
    end_time TIME NOT NULL,
    duration_minutes INT GENERATED ALWAYS AS (
        TIME_TO_SEC(TIMEDIFF(end_time, start_time)) / 60
    ) STORED,
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_user_date (user_id, entry_date),
    INDEX idx_project (project_name),
    INDEX idx_date (entry_date)
);

-- Insert sample data for testing (password: 'password')
INSERT INTO users (username, email, password_hash, first_name, last_name) VALUES
('demo_user', 'demo@example.com', '$2y$10$kFe9GOiV1W2/RQvazjUuw.os9LI/ZtfxnBp/gN1Ax837I6YukEBn.', 'Demo', 'User');

-- Sample time entries
INSERT INTO time_entries (user_id, task_name, project_name, entry_date, start_time, end_time, notes) VALUES
((SELECT id FROM users WHERE username = 'demo_user'), 'Database Design', 'Time Tracker', '2024-01-15', '09:00:00', '11:30:00', 'Designed database schema and relationships'),
((SELECT id FROM users WHERE username = 'demo_user'), 'Frontend Development', 'Time Tracker', '2024-01-15', '13:00:00', '17:00:00', 'Created responsive HTML templates'),
((SELECT id FROM users WHERE username = 'demo_user'), 'Code Review', 'Client Project A', '2024-01-16', '10:00:00', '12:00:00', 'Reviewed pull requests and provided feedback'),
((SELECT id FROM users WHERE username = 'demo_user'), 'Meeting with Client', 'Client Project A', '2024-01-16', '14:00:00', '15:30:00', 'Discussed project requirements and timeline');

