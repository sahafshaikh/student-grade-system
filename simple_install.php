<?php
// Simple installation script for phpMyAdmin users
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Grade System - Manual Installation Guide</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/prism/1.24.1/themes/prism.min.css" rel="stylesheet">
    <style>
        .code-block {
            background: #f8f9fa;
            border: 1px solid #dee2e6;
            border-radius: 0.375rem;
            padding: 1rem;
            margin: 1rem 0;
        }
        .step {
            border-left: 4px solid #007bff;
            padding-left: 1rem;
            margin: 2rem 0;
        }
    </style>
</head>
<body>
    <div class="container mt-5">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h1 class="mb-0">📚 Student Grade System - Manual Installation</h1>
                    </div>
                    <div class="card-body">
                        <div class="alert alert-info">
                            <h5>🔧 Follow these steps to install the database manually in phpMyAdmin:</h5>
                        </div>

                        <div class="step">
                            <h3>Step 1: Create Database</h3>
                            <p>1. Open phpMyAdmin in your browser</p>
                            <p>2. Click on "New" to create a new database</p>
                            <p>3. Enter database name: <code>student_grades_db</code></p>
                            <p>4. Select Collation: <code>utf8mb4_unicode_ci</code></p>
                            <p>5. Click "Create"</p>
                            
                            <div class="alert alert-warning">
                                <strong>Or run this SQL in phpMyAdmin:</strong>
                            </div>
                            <div class="code-block">
                                <pre><code>CREATE DATABASE IF NOT EXISTS `student_grades_db` 
CHARACTER SET utf8mb4 
COLLATE utf8mb4_unicode_ci;</code></pre>
                            </div>
                        </div>

                        <div class="step">
                            <h3>Step 2: Select Database</h3>
                            <p>1. Click on the <code>student_grades_db</code> database from the left sidebar</p>
                            <p>2. Click on "SQL" tab</p>
                        </div>

                        <div class="step">
                            <h3>Step 3: Create Tables</h3>
                            <p>Copy and paste this SQL code in the SQL tab and click "Go":</p>
                            
                            <div class="code-block">
                                <pre><code>-- Create students table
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;</code></pre>
                            </div>
                        </div>

                        <div class="step">
                            <h3>Step 4: Insert Sample Data</h3>
                            <p>After tables are created successfully, run this SQL to insert sample data:</p>
                            
                            <div class="code-block">
                                <pre><code>-- Insert admin user (password: admin123)
INSERT INTO `admin_users` (`username`, `password_hash`, `email`) VALUES 
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin@example.com');

-- Insert subjects
INSERT INTO `subjects` (`subject_code`, `subject_name`, `credits`) VALUES
('MATH101', 'Mathematics I', 4),
('PHY101', 'Physics I', 4),
('CHEM101', 'Chemistry I', 4),
('ENG101', 'English I', 3),
('CS101', 'Computer Science I', 4),
('HIST101', 'History I', 3),
('BIO101', 'Biology I', 4);

-- Insert sample students
INSERT INTO `students` (`student_id`, `name`, `email`) VALUES
('STU202300001', 'John Smith', 'john.smith@university.edu'),
('STU202300002', 'Jane Doe', 'jane.doe@university.edu'),
('STU202300003', 'Mike Johnson', 'mike.johnson@university.edu'),
('STU202300004', 'Sarah Wilson', 'sarah.wilson@university.edu'),
('STU202300005', 'David Brown', 'david.brown@university.edu'),
('STU202300006', 'Lisa Davis', 'lisa.davis@university.edu'),
('STU202300007', 'Tom Anderson', 'tom.anderson@university.edu'),
('STU202300008', 'Emma Taylor', 'emma.taylor@university.edu'),
('STU202300009', 'Chris Martin', 'chris.martin@university.edu'),
('STU202300010', 'Amy White', 'amy.white@university.edu'),
('STU202300011', 'Robert Garcia', 'robert.garcia@university.edu'),
('STU202300012', 'Jennifer Lee', 'jennifer.lee@university.edu');

-- Insert sample grades
INSERT INTO `grades` (`student_id`, `subject_code`, `marks`, `grade`, `semester`, `academic_year`) VALUES
-- Student 1 - John Smith
('STU202300001', 'MATH101', 85.50, 'A', 'Fall', '2023'),
('STU202300001', 'PHY101', 78.25, 'B+', 'Fall', '2023'),
('STU202300001', 'CHEM101', 92.00, 'A+', 'Fall', '2023'),
('STU202300001', 'ENG101', 88.75, 'A', 'Fall', '2023'),
('STU202300001', 'CS101', 95.50, 'A+', 'Fall', '2023'),

-- Student 2 - Jane Doe
('STU202300002', 'MATH101', 76.50, 'B+', 'Fall', '2023'),
('STU202300002', 'PHY101', 82.25, 'A-', 'Fall', '2023'),
('STU202300002', 'CHEM101', 79.00, 'B+', 'Fall', '2023'),
('STU202300002', 'ENG101', 91.75, 'A+', 'Fall', '2023'),
('STU202300002', 'CS101', 87.50, 'A', 'Fall', '2023'),

-- Student 3 - Mike Johnson
('STU202300003', 'MATH101', 68.50, 'B-', 'Fall', '2023'),
('STU202300003', 'PHY101', 72.25, 'B', 'Fall', '2023'),
('STU202300003', 'CHEM101', 85.00, 'A', 'Fall', '2023'),
('STU202300003', 'ENG101', 79.75, 'B+', 'Fall', '2023'),
('STU202300003', 'CS101', 91.50, 'A+', 'Fall', '2023'),

-- Student 12 - Jennifer Lee (Full grades for testing)
('STU202300012', 'MATH101', 94.50, 'A+', 'Fall', '2023'),
('STU202300012', 'PHY101', 89.25, 'A', 'Fall', '2023'),
('STU202300012', 'CHEM101', 96.00, 'A+', 'Fall', '2023'),
('STU202300012', 'ENG101', 92.75, 'A+', 'Fall', '2023'),
('STU202300012', 'CS101', 98.50, 'A+', 'Fall', '2023'),
('STU202300012', 'HIST101', 87.25, 'A', 'Fall', '2023'),
('STU202300012', 'BIO101', 93.75, 'A+', 'Fall', '2023');</code></pre>
                            </div>
                        </div>

                        <div class="step">
                            <h3>Step 5: Verify Installation</h3>
                            <p>After running all SQL commands, you should see these tables in your database:</p>
                            <ul>
                                <li>✅ <code>students</code> (12 records)</li>
                                <li>✅ <code>subjects</code> (7 records)</li>
                                <li>✅ <code>grades</code> (22 records)</li>
                                <li>✅ <code>query_logs</code> (empty)</li>
                                <li>✅ <code>admin_users</code> (1 record)</li>
                            </ul>
                        </div>

                        <div class="step">
                            <h3>Step 6: Update Database Configuration</h3>
                            <p>Make sure your <code>config/database.php</code> file has the correct settings:</p>
                            
                            <div class="code-block">
                                <pre><code>private $host = 'localhost';
private $db_name = 'student_grades_db';
private $username = 'root';  // Your MySQL username
private $password = '';      // Your MySQL password</code></pre>
                            </div>
                        </div>

                        <div class="alert alert-success mt-4">
                            <h5>🎉 Installation Complete!</h5>
                            <p>After completing all steps, you can test the system:</p>
                            <div class="row">
                                <div class="col-md-4">
                                    <a href="index.php" class="btn btn-primary w-100 mb-2">
                                        🔍 Test Student Search
                                    </a>
                                </div>
                                <div class="col-md-4">
                                    <a href="admin.php" class="btn btn-warning w-100 mb-2">
                                        ⚙️ Admin Panel
                                    </a>
                                </div>
                                <div class="col-md-4">
                                    <a href="dashboard.php" class="btn btn-info w-100 mb-2">
                                        📊 Dashboard
                                    </a>
                                </div>
                            </div>
                        </div>

                        <div class="alert alert-info">
                            <h5>🧪 Test Student IDs:</h5>
                            <ul>
                                <li><strong>STU202300001</strong> - John Smith (5 subjects)</li>
                                <li><strong>STU202300002</strong> - Jane Doe (5 subjects)</li>
                                <li><strong>STU202300003</strong> - Mike Johnson (5 subjects)</li>
                                <li><strong>STU202300012</strong> - Jennifer Lee (7 subjects - Full grades)</li>
                            </ul>
                            
                            <h5>🔐 Admin Login:</h5>
                            <ul>
                                <li><strong>Username:</strong> admin</li>
                                <li><strong>Password:</strong> admin123</li>
                            </ul>
                        </div>

                        <div class="alert alert-warning">
                            <h5>⚠️ Common Issues & Solutions:</h5>
                            <ul>
                                <li><strong>Foreign key constraint fails:</strong> Make sure to create tables in the correct order (students and subjects first, then grades)</li>
                                <li><strong>Charset issues:</strong> Ensure your database uses utf8mb4_unicode_ci collation</li>
                                <li><strong>Connection failed:</strong> Check your database credentials in config/database.php</li>
                                <li><strong>Student not found:</strong> Verify that sample data was inserted correctly</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
