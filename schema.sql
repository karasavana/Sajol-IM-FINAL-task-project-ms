-- Schema for project_track_db
CREATE DATABASE IF NOT EXISTS project_track_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE project_track_db;

-- users table
CREATE TABLE IF NOT EXISTS users (
    user_id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('admin', 'member') DEFAULT 'member'
);

-- projects table
CREATE TABLE IF NOT EXISTS projects (
    project_id INT PRIMARY KEY AUTO_INCREMENT,
    project_name VARCHAR(100) NOT NULL,
    description TEXT,
    owner_id INT,
    status ENUM('active', 'on_hold', 'completed') DEFAULT 'active',
    FOREIGN KEY (owner_id) REFERENCES users(user_id) ON DELETE SET NULL
);

-- milestones table
CREATE TABLE IF NOT EXISTS milestones (
    milestone_id INT PRIMARY KEY AUTO_INCREMENT,
    milestone_name VARCHAR(100) NOT NULL,
    project_id INT,
    due_date DATE NOT NULL,
    status ENUM('pending', 'in_progress', 'completed') DEFAULT 'pending',
    FOREIGN KEY (project_id) REFERENCES projects(project_id) ON DELETE CASCADE
);

-- tasks table
CREATE TABLE IF NOT EXISTS tasks (
    task_id INT PRIMARY KEY AUTO_INCREMENT,
    task_name VARCHAR(100) NOT NULL,
    milestone_id INT,
    assigned_to INT,
    status ENUM('todo', 'in_progress', 'done') DEFAULT 'todo',
    FOREIGN KEY (milestone_id) REFERENCES milestones(milestone_id) ON DELETE SET NULL,
    FOREIGN KEY (assigned_to) REFERENCES users(user_id) ON DELETE SET NULL
);

-- Sample data: users
INSERT INTO users (username, email, password_hash, role) VALUES
('alice', 'alice@example.com', '$2y$10$samplehashsamplehashsamplehashsamplehash', 'admin'),
('bob', 'bob@example.com', '$2y$10$samplehashsamplehashsamplehashsamplehash', 'member'),
('carol', 'carol@example.com', '$2y$10$samplehashsamplehashsamplehashsamplehash', 'member');

-- Sample data: projects
INSERT INTO projects (project_name, description, owner_id, status) VALUES
('Website Redesign', 'Redesign company website', 1, 'active'),
('Mobile App', 'Develop mobile application', 2, 'on_hold'),
('Marketing Campaign', 'Q3 marketing push', 1, 'active');

-- Sample data: milestones
INSERT INTO milestones (milestone_name, project_id, due_date, status) VALUES
('Design Phase', 1, DATE_ADD(CURDATE(), INTERVAL 14 DAY), 'in_progress'),
('Backend API', 2, DATE_ADD(CURDATE(), INTERVAL 30 DAY), 'pending'),
('Launch Prep', 1, DATE_ADD(CURDATE(), INTERVAL 45 DAY), 'pending');

-- Sample data: tasks
INSERT INTO tasks (task_name, milestone_id, assigned_to, status) VALUES
('Create wireframes', 1, 1, 'in_progress'),
('Set up database', 2, 2, 'todo'),
('Content migration', 3, 3, 'todo');
