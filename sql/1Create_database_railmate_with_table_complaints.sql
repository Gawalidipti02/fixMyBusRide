
-- RailMate Database Schema
-- Compatible with MySQL / MariaDB

CREATE DATABASE IF NOT EXISTS railmate;
USE railmate;

CREATE TABLE IF NOT EXISTS complaints (
    id INT AUTO_INCREMENT PRIMARY KEY,
    complaint_type ENUM('train','station') NOT NULL,
    name VARCHAR(100),
    email VARCHAR(100),
    mobile VARCHAR(15),
    pnr VARCHAR(20),
    train_no VARCHAR(10),
    coach VARCHAR(10),
    station_name VARCHAR(50),
    description TEXT,
    media VARCHAR(255),
    ai_tags VARCHAR(255),
    priority ENUM('Low','Medium','High') DEFAULT 'Low',
    status ENUM('Registered','In Progress','Resolved') DEFAULT 'Registered',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Sample index for faster search
CREATE INDEX idx_mobile ON complaints(mobile);
