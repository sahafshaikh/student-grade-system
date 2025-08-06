<?php
// Test database connection
echo "<!DOCTYPE html>
<html>
<head>
    <title>Database Connection Test</title>
    <link href='https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css' rel='stylesheet'>
</head>
<body class='bg-light'>
<div class='container mt-5'>
<div class='card'>
<div class='card-header bg-info text-white'>
<h2>Database Connection Test</h2>
</div>
<div class='card-body'>";

try {
    // Database configuration
    $host = 'localhost';
    $dbname = 'student_grades_db';
    $username = 'root';
    $password = '';
    
    // Test connection
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    ]);
    
    echo "<div class='alert alert-success'>✅ Database connection successful!</div>";
    
    // Test tables
    $tables = ['students', 'subjects', 'grades', 'query_logs', 'admin_users'];
    
    foreach ($tables as $table) {
        try {
            $result = $pdo->query("SELECT COUNT(*) as count FROM `$table`");
            $count = $result->fetch()['count'];
            echo "<div class='alert alert-success'>✅ Table '$table': $count records</div>";
        } catch (Exception $e) {
            echo "<div class='alert alert-danger'>❌ Table '$table': " . $e->getMessage() . "</div>";
        }
    }
    
    // Test specific student
    $stmt = $pdo->prepare("SELECT * FROM students WHERE student_id = 'STU202300012'");
    $stmt->execute();
    $student = $stmt->fetch();
    
    if ($student) {
        echo "<div class='alert alert-success'>✅ Test student STU202300012 found: " . $student['name'] . "</div>";
    } else {
        echo "<div class='alert alert-danger'>❌ Test student STU202300012 not found!</div>";
    }
    
    echo "<div class='alert alert-info'>
        <h5>System Ready!</h5>
        <a href='index.php' class='btn btn-primary'>Go to Student Search</a>
        <a href='admin.php' class='btn btn-warning'>Go to Admin Panel</a>
    </div>";
    
} catch (Exception $e) {
    echo "<div class='alert alert-danger'>
        <h4>❌ Connection Failed</h4>
        <p><strong>Error:</strong> " . $e->getMessage() . "</p>
        <h5>Troubleshooting:</h5>
        <ul>
            <li>Make sure MySQL server is running</li>
            <li>Check if database 'student_grades_db' exists</li>
            <li>Verify username and password</li>
            <li>Run the SQL commands in phpMyAdmin first</li>
        </ul>
        <a href='simple_install.php' class='btn btn-info'>View Installation Guide</a>
    </div>";
}

echo "</div></div></div></body></html>";
?>
