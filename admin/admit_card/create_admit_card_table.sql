-- create_admit_card_table.sql
CREATE DATABASE IF NOT EXISTS admitcard;

USE pratap_computers;

CREATE TABLE IF NOT EXISTS admit_cards (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_name VARCHAR(255) NOT NULL,
    father_name VARCHAR(255) NOT NULL,
    roll_number VARCHAR(50) UNIQUE NOT NULL,
    course_name VARCHAR(100) NOT NULL,
    exam_name VARCHAR(100) NOT NULL,
    exam_date DATE NOT NULL,
    exam_time TIME NOT NULL,
    exam_venue VARCHAR(255) NOT NULL,
    instructions TEXT,
    photo_path VARCHAR(255), -- Path to student's photo if uploaded
    generated_at DATETIME DEFAULT CURRENT_TIMESTAMP
);