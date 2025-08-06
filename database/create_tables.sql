-- Use the database
USE `student_grades_db`;

-- Drop existing tables if they exist (in correct order due to foreign keys)
DROP TABLE IF EXISTS `query_logs`;
DROP TABLE IF EXISTS `grades`;
DROP TABLE IF EXISTS `subjects`;
DROP TABLE IF EXISTS `students`;
DROP TABLE IF EXISTS `admin_users`;

-- Create students table
CREATE TABLE `students` (
    `id` INT(11) NOT NULL AUTO_INCREMENT,
    `student_id` VARCHAR(20) NOT NULL,
    `name` VARCHAR(100) NOT NULL,
    `email` VARCHAR(100) DEFAULT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `unique_student_id` (`student_id`),
    KEY `idx_student_id` (`student_id`),
    KEY `idx_name` (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Create subjects table
CREATE TABLE `subjects` (
    `id` INT(11) NOT NULL AUTO_INCREMENT,
    `subject_code` VARCHAR(10) NOT NULL,
    `subject_name` VARCHAR(100) NOT NULL,
    `credits` INT(11) DEFAULT 3,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `unique_subject_code` (`subject_code`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Create grades table
CREATE TABLE `grades` (
    `id` INT(11) NOT NULL AUTO_INCREMENT,
    `student_id` VARCHAR(20) NOT NULL,
    `subject_code` VARCHAR(10) NOT NULL,
    `marks` DECIMAL(5,2) NOT NULL,
    `grade` VARCHAR(2) DEFAULT NULL,
    `semester` VARCHAR(10) DEFAULT NULL,
    `academic_year` VARCHAR(10) DEFAULT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_student_grades` (`student_id`),
    KEY `idx_subject_grades` (`subject_code`),
    KEY `idx_semester` (`semester`),
    UNIQUE KEY `unique_student_subject` (`student_id`, `subject_code`, `semester`, `academic_year`),
    CONSTRAINT `fk_grades_student` FOREIGN KEY (`student_id`) REFERENCES `students` (`student_id`) ON DELETE CASCADE,
    CONSTRAINT `fk_grades_subject` FOREIGN KEY (`subject_code`) REFERENCES `subjects` (`subject_code`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Create query_logs table
CREATE TABLE `query_logs` (
    `id` INT(11) NOT NULL AUTO_INCREMENT,
    `query_type` VARCHAR(50) NOT NULL,
    `execution_time` DECIMAL(10,6) NOT NULL,
    `cache_hit` TINYINT(1) DEFAULT 0,
    `student_id` VARCHAR(20) DEFAULT NULL,
    `query_timestamp` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_timestamp` (`query_timestamp`),
    KEY `idx_query_type` (`query_type`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Create admin_users table
CREATE TABLE `admin_users` (
    `id` INT(11) NOT NULL AUTO_INCREMENT,
    `username` VARCHAR(50) NOT NULL,
    `password_hash` VARCHAR(255) NOT NULL,
    `email` VARCHAR(100) DEFAULT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `unique_username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
