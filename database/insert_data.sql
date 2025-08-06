-- Use the database
USE `student_grades_db`;

-- Insert admin user (password: admin123)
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
('STU202300012', 'BIO101', 93.75, 'A+', 'Fall', '2023');
