<?php
// Enhanced Database installation script with better error handling
echo "<!DOCTYPE html>
<html>
<head>
    <title>Student Grade System - Installation</title>
    <link href='https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css' rel='stylesheet'>
</head>
<body class='bg-light'>
<div class='container mt-5'>
<div class='row justify-content-center'>
<div class='col-md-8'>
<div class='card'>
<div class='card-header bg-primary text-white'>
<h2 class='mb-0'>Installing Student Grade System Database...</h2>
</div>
<div class='card-body'>";

try {
    // Database configuration
    $host = 'localhost';
    $username = 'root';
    $password = '';
    $dbname = 'student_grades_db';
    
    // Create database connection without selecting database first
    $pdo = new PDO("mysql:host=$host;charset=utf8mb4", $username, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    ]);
    
    echo "<div class='alert alert-success'>✓ Connected to MySQL server successfully!</div>";
    
    // Create database if it doesn't exist
    $pdo->exec("CREATE DATABASE IF NOT EXISTS `$dbname` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    $pdo->exec("USE `$dbname`");
    
    echo "<div class='alert alert-success'>✓ Database '$dbname' created/selected successfully!</div>";
    
    // Create tables
    $createTables = "
    -- Drop existing tables if they exist
    DROP TABLE IF EXISTS query_logs;
    DROP TABLE IF EXISTS grades;
    DROP TABLE IF EXISTS subjects;
    DROP TABLE IF EXISTS students;
    DROP TABLE IF EXISTS admin_users;
    
    -- Students table
    CREATE TABLE students (
        id INT AUTO_INCREMENT PRIMARY KEY,
        student_id VARCHAR(20) UNIQUE NOT NULL,
        name VARCHAR(100) NOT NULL,
        email VARCHAR(100),
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        INDEX idx_student_id (student_id),
        INDEX idx_name (name)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

    -- Subjects table
    CREATE TABLE subjects (
        id INT AUTO_INCREMENT PRIMARY KEY,
        subject_code VARCHAR(10) UNIQUE NOT NULL,
        subject_name VARCHAR(100) NOT NULL,
        credits INT DEFAULT 3,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

    -- Grades table
    CREATE TABLE grades (
        id INT AUTO_INCREMENT PRIMARY KEY,
        student_id VARCHAR(20) NOT NULL,
        subject_code VARCHAR(10) NOT NULL,
        marks DECIMAL(5,2) NOT NULL,
        grade VARCHAR(2),
        semester VARCHAR(10),
        academic_year VARCHAR(10),
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (student_id) REFERENCES students(student_id) ON DELETE CASCADE,
        FOREIGN KEY (subject_code) REFERENCES subjects(subject_code) ON DELETE CASCADE,
        INDEX idx_student_grades (student_id),
        INDEX idx_subject_grades (subject_code),
        INDEX idx_semester (semester),
        UNIQUE KEY unique_student_subject (student_id, subject_code, semester, academic_year)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

    -- Query logs table
    CREATE TABLE query_logs (
        id INT AUTO_INCREMENT PRIMARY KEY,
        query_type VARCHAR(50) NOT NULL,
        execution_time DECIMAL(10,6) NOT NULL,
        cache_hit BOOLEAN DEFAULT FALSE,
        student_id VARCHAR(20),
        query_timestamp TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        INDEX idx_timestamp (query_timestamp),
        INDEX idx_query_type (query_type)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

    -- Admin users table
    CREATE TABLE admin_users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(50) UNIQUE NOT NULL,
        password_hash VARCHAR(255) NOT NULL,
        email VARCHAR(100),
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
    ";
    
    // Execute table creation
    $statements = array_filter(array_map('trim', explode(';', $createTables)));
    foreach ($statements as $statement) {
        if (!empty($statement)) {
            $pdo->exec($statement);
        }
    }
    
    echo "<div class='alert alert-success'>✓ Database tables created successfully!</div>";
    
    // Insert admin user
    $adminPassword = password_hash('admin123', PASSWORD_DEFAULT);
    $pdo->exec("INSERT INTO admin_users (username, password_hash, email) VALUES ('admin', '$adminPassword', 'admin@example.com')");
    
    echo "<div class='alert alert-success'>✓ Admin user created (admin/admin123)!</div>";
    
    // Insert subjects
    $subjects = [
        ['MATH101', 'Mathematics I', 4],
        ['PHY101', 'Physics I', 4],
        ['CHEM101', 'Chemistry I', 4],
        ['ENG101', 'English I', 3],
        ['CS101', 'Computer Science I', 4],
        ['HIST101', 'History I', 3],
        ['BIO101', 'Biology I', 4]
    ];
    
    $stmt = $pdo->prepare("INSERT INTO subjects (subject_code, subject_name, credits) VALUES (?, ?, ?)");
    foreach ($subjects as $subject) {
        $stmt->execute($subject);
    }
    
    echo "<div class='alert alert-success'>✓ Subjects inserted successfully!</div>";
    
    // Insert sample students
    $students = [
        ['STU202300001', 'John Smith', 'john.smith@university.edu'],
        ['STU202300002', 'Jane Doe', 'jane.doe@university.edu'],
        ['STU202300003', 'Mike Johnson', 'mike.johnson@university.edu'],
        ['STU202300004', 'Sarah Wilson', 'sarah.wilson@university.edu'],
        ['STU202300005', 'David Brown', 'david.brown@university.edu'],
        ['STU202300006', 'Lisa Davis', 'lisa.davis@university.edu'],
        ['STU202300007', 'Tom Anderson', 'tom.anderson@university.edu'],
        ['STU202300008', 'Emma Taylor', 'emma.taylor@university.edu'],
        ['STU202300009', 'Chris Martin', 'chris.martin@university.edu'],
        ['STU202300010', 'Amy White', 'amy.white@university.edu'],
        ['STU202300011', 'Robert Garcia', 'robert.garcia@university.edu'],
        ['STU202300012', 'Jennifer Lee', 'jennifer.lee@university.edu']
    ];
    
    $stmt = $pdo->prepare("INSERT INTO students (student_id, name, email) VALUES (?, ?, ?)");
    foreach ($students as $student) {
        $stmt->execute($student);
    }
    
    echo "<div class='alert alert-success'>✓ Sample students inserted successfully!</div>";
    
    // Insert sample grades
    $grades = [
        // Student 1 - John Smith
        ['STU202300001', 'MATH101', 85.50, 'A', 'Fall', '2023'],
        ['STU202300001', 'PHY101', 78.25, 'B+', 'Fall', '2023'],
        ['STU202300001', 'CHEM101', 92.00, 'A+', 'Fall', '2023'],
        ['STU202300001', 'ENG101', 88.75, 'A', 'Fall', '2023'],
        ['STU202300001', 'CS101', 95.50, 'A+', 'Fall', '2023'],
        
        // Student 2 - Jane Doe
        ['STU202300002', 'MATH101', 76.50, 'B+', 'Fall', '2023'],
        ['STU202300002', 'PHY101', 82.25, 'A-', 'Fall', '2023'],
        ['STU202300002', 'CHEM101', 79.00, 'B+', 'Fall', '2023'],
        ['STU202300002', 'ENG101', 91.75, 'A+', 'Fall', '2023'],
        ['STU202300002', 'CS101', 87.50, 'A', 'Fall', '2023'],
        
        // Student 3 - Mike Johnson
        ['STU202300003', 'MATH101', 68.50, 'B-', 'Fall', '2023'],
        ['STU202300003', 'PHY101', 72.25, 'B', 'Fall', '2023'],
        ['STU202300003', 'CHEM101', 85.00, 'A', 'Fall', '2023'],
        ['STU202300003', 'ENG101', 79.75, 'B+', 'Fall', '2023'],
        ['STU202300003', 'CS101', 91.50, 'A+', 'Fall', '2023'],
        
        // Student 12 - Jennifer Lee (Full grades for testing)
        ['STU202300012', 'MATH101', 94.50, 'A+', 'Fall', '2023'],
        ['STU202300012', 'PHY101', 89.25, 'A', 'Fall', '2023'],
        ['STU202300012', 'CHEM101', 96.00, 'A+', 'Fall', '2023'],
        ['STU202300012', 'ENG101', 92.75, 'A+', 'Fall', '2023'],
        ['STU202300012', 'CS101', 98.50, 'A+', 'Fall', '2023'],
        ['STU202300012', 'HIST101', 87.25, 'A', 'Fall', '2023'],
        ['STU202300012', 'BIO101', 93.75, 'A+', 'Fall', '2023']
    ];
    
    $stmt = $pdo->prepare("INSERT INTO grades (student_id, subject_code, marks, grade, semester, academic_year) VALUES (?, ?, ?, ?, ?, ?)");
    foreach ($grades as $grade) {
        $stmt->execute($grade);
    }
    
    echo "<div class='alert alert-success'>✓ Sample grades inserted successfully!</div>";
    
    // Create uploads directory
    if (!is_dir('uploads')) {
        mkdir('uploads', 0777, true);
        echo "<div class='alert alert-success'>✓ Uploads directory created!</div>";
    }
    
    // Verify data insertion
    $studentCount = $pdo->query("SELECT COUNT(*) FROM students")->fetchColumn();
    $gradeCount = $pdo->query("SELECT COUNT(*) FROM grades")->fetchColumn();
    $subjectCount = $pdo->query("SELECT COUNT(*) FROM subjects")->fetchColumn();
    
    echo "<div class='alert alert-info'>
        <h5>Database Statistics:</h5>
        <ul>
            <li>Students: $studentCount</li>
            <li>Subjects: $subjectCount</li>
            <li>Grades: $gradeCount</li>
        </ul>
    </div>";
    
    // Test specific student
    $testStudent = $pdo->prepare("SELECT * FROM students WHERE student_id = 'STU202300012'");
    $testStudent->execute();
    $student = $testStudent->fetch();
    
    if ($student) {
        echo "<div class='alert alert-success'>✓ Test student STU202300012 found: " . $student['name'] . "</div>";
    } else {
        echo "<div class='alert alert-danger'>✗ Test student STU202300012 NOT found!</div>";
    }
    
    echo "<div class='alert alert-success'>
        <h3>🎉 Installation Complete!</h3>
        <p>Your Student Grade System is now ready to use!</p>
    </div>";
    
    echo "<div class='card mt-3'>
        <div class='card-header'><h5>Quick Links</h5></div>
        <div class='card-body'>
            <div class='row'>
                <div class='col-md-4'>
                    <a href='index.php' class='btn btn-primary w-100 mb-2'>
                        <i class='fas fa-search'></i> Student Search
                    </a>
                </div>
                <div class='col-md-4'>
                    <a href='admin.php' class='btn btn-warning w-100 mb-2'>
                        <i class='fas fa-cog'></i> Admin Panel
                    </a>
                </div>
                <div class='col-md-4'>
                    <a href='dashboard.php' class='btn btn-info w-100 mb-2'>
                        <i class='fas fa-chart-bar'></i> Dashboard
                    </a>
                </div>
            </div>
        </div>
    </div>";
    
    echo "<div class='card mt-3'>
        <div class='card-header'><h5>Test Student IDs</h5></div>
        <div class='card-body'>
            <div class='row'>
                <div class='col-md-6'>
                    <ul>
                        <li><strong>STU202300001</strong> - John Smith</li>
                        <li><strong>STU202300002</strong> - Jane Doe</li>
                        <li><strong>STU202300003</strong> - Mike Johnson</li>
                    </ul>
                </div>
                <div class='col-md-6'>
                    <ul>
                        <li><strong>STU202300012</strong> - Jennifer Lee (Full grades)</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>";
    
    echo "<div class='card mt-3'>
        <div class='card-header'><h5>Admin Credentials</h5></div>
        <div class='card-body'>
            <p><strong>Username:</strong> admin</p>
            <p><strong>Password:</strong> admin123</p>
        </div>
    </div>";
    
} catch (Exception $e) {
    echo "<div class='alert alert-danger'>
        <h4>❌ Installation Error</h4>
        <p><strong>Error:</strong> " . $e->getMessage() . "</p>
        <p><strong>File:</strong> " . $e->getFile() . "</p>
        <p><strong>Line:</strong> " . $e->getLine() . "</p>
    </div>";
    
    echo "<div class='alert alert-warning'>
        <h5>Troubleshooting Tips:</h5>
        <ul>
            <li>Make sure MySQL server is running</li>
            <li>Check database credentials in config/database.php</li>
            <li>Ensure PHP has MySQL extension enabled</li>
            <li>Verify file permissions</li>
        </ul>
    </div>";
}

echo "</div></div></div></div></div>
<script src='https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/js/all.min.js'></script>
</body></html>";
?>
