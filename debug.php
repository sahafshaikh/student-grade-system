<?php
// Debug script to check database status
require_once 'classes/StudentGradeSystem.php';

echo "<!DOCTYPE html>
<html>
<head>
    <title>Debug - Student Grade System</title>
    <link href='https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css' rel='stylesheet'>
</head>
<body class='bg-light'>
<div class='container mt-5'>
<div class='card'>
<div class='card-header bg-info text-white'>
<h2>System Debug Information</h2>
</div>
<div class='card-body'>";

try {
    $system = new StudentGradeSystem();
    
    echo "<div class='alert alert-success'>✓ System initialized successfully!</div>";
    
    // Test database connection
    $database = new Database();
    $conn = $database->getConnection();
    
    echo "<div class='alert alert-success'>✓ Database connection successful!</div>";
    
    // Check tables exist
    $tables = ['students', 'subjects', 'grades', 'query_logs', 'admin_users'];
    foreach ($tables as $table) {
        $result = $conn->query("SHOW TABLES LIKE '$table'");
        if ($result->rowCount() > 0) {
            $count = $conn->query("SELECT COUNT(*) FROM $table")->fetchColumn();
            echo "<div class='alert alert-success'>✓ Table '$table' exists with $count records</div>";
        } else {
            echo "<div class='alert alert-danger'>✗ Table '$table' does not exist!</div>";
        }
    }
    
    // Test specific student
    $testStudentId = 'STU202300012';
    $student = $system->debugStudentExists($testStudentId);
    
    if ($student) {
        echo "<div class='alert alert-success'>✓ Test student $testStudentId found: " . $student['name'] . "</div>";
        
        // Get full student data
        $studentData = $system->getStudentGrades($testStudentId);
        if (isset($studentData['error'])) {
            echo "<div class='alert alert-danger'>✗ Error getting student grades: " . $studentData['error'] . "</div>";
        } else {
            echo "<div class='alert alert-success'>✓ Student grades retrieved successfully!</div>";
            echo "<div class='alert alert-info'>
                <h5>Student Data:</h5>
                <ul>
                    <li>Name: " . $studentData['name'] . "</li>
                    <li>Email: " . $studentData['email'] . "</li>
                    <li>GPA: " . $studentData['gpa'] . "</li>
                    <li>Total Credits: " . $studentData['total_credits'] . "</li>
                    <li>Subjects: " . count($studentData['subjects']) . "</li>
                </ul>
            </div>";
        }
    } else {
        echo "<div class='alert alert-danger'>✗ Test student $testStudentId NOT found!</div>";
        
        // Show all students
        $allStudents = $conn->query("SELECT student_id, name FROM students ORDER BY student_id")->fetchAll();
        if ($allStudents) {
            echo "<div class='alert alert-warning'>
                <h5>Available Students:</h5>
                <ul>";
            foreach ($allStudents as $student) {
                echo "<li>" . $student['student_id'] . " - " . $student['name'] . "</li>";
            }
            echo "</ul></div>";
        }
    }
    
    // PHP and MySQL versions
    echo "<div class='alert alert-info'>
        <h5>System Information:</h5>
        <ul>
            <li>PHP Version: " . phpversion() . "</li>
            <li>MySQL Version: " . $conn->query('SELECT VERSION()')->fetchColumn() . "</li>
            <li>PDO Available: " . (class_exists('PDO') ? 'Yes' : 'No') . "</li>
            <li>Redis Available: " . (class_exists('Redis') ? 'Yes' : 'No') . "</li>
        </ul>
    </div>";
    
} catch (Exception $e) {
    echo "<div class='alert alert-danger'>
        <h4>❌ Debug Error</h4>
        <p><strong>Error:</strong> " . $e->getMessage() . "</p>
        <p><strong>File:</strong> " . $e->getFile() . "</p>
        <p><strong>Line:</strong> " . $e->getLine() . "</p>
    </div>";
}

echo "<div class='mt-3'>
    <a href='install.php' class='btn btn-warning'>Re-run Installation</a>
    <a href='index.php' class='btn btn-primary'>Go to Main System</a>
</div>";

echo "</div></div></div></body></html>";
?>
