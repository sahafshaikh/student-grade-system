<?php
session_start();
require_once 'classes/StudentGradeSystem.php';

// Simple authentication (in production, use proper authentication)
if (!isset($_SESSION['admin_logged_in'])) {
    if ($_POST && isset($_POST['username']) && isset($_POST['password'])) {
        if ($_POST['username'] === 'admin' && $_POST['password'] === 'admin123') {
            $_SESSION['admin_logged_in'] = true;
        } else {
            $loginError = 'Invalid credentials';
        }
    }
    
    if (!isset($_SESSION['admin_logged_in'])) {
        ?>
        <!DOCTYPE html>
        <html lang="en">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>Admin Login</title>
            <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
        </head>
        <body class="bg-light">
            <div class="container">
                <div class="row justify-content-center mt-5">
                    <div class="col-md-4">
                        <div class="card">
                            <div class="card-header">
                                <h4>Admin Login</h4>
                            </div>
                            <div class="card-body">
                                <?php if (isset($loginError)): ?>
                                    <div class="alert alert-danger"><?php echo $loginError; ?></div>
                                <?php endif; ?>
                                <form method="POST">
                                    <div class="mb-3">
                                        <label class="form-label">Username</label>
                                        <input type="text" class="form-control" name="username" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Password</label>
                                        <input type="password" class="form-control" name="password" required>
                                    </div>
                                    <button type="submit" class="btn btn-primary w-100">Login</button>
                                </form>
                                <div class="mt-3">
                                    <small class="text-muted">Default: admin / admin123</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </body>
        </html>
        <?php
        exit;
    }
}

$system = new StudentGradeSystem();
$uploadResult = null;

if ($_POST && isset($_FILES['csv_file'])) {
    $uploadDir = 'uploads/';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }
    
    $uploadFile = $uploadDir . basename($_FILES['csv_file']['name']);
    
    if (move_uploaded_file($_FILES['csv_file']['tmp_name'], $uploadFile)) {
        $uploadResult = $system->uploadCSV($uploadFile);
        unlink($uploadFile); // Clean up
    } else {
        $uploadResult = ['error' => 'File upload failed'];
    }
}

if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: admin.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - Student Grade System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <i class="fas fa-graduation-cap"></i> Student Grade System
            </a>
            <div class="navbar-nav ms-auto">
                <a class="nav-link" href="index.php">
                    <i class="fas fa-search"></i> Search
                </a>
                <a class="nav-link" href="dashboard.php">
                    <i class="fas fa-chart-bar"></i> Dashboard
                </a>
                <a class="nav-link" href="admin.php?logout=1">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="row">
            <div class="col-12">
                <h1><i class="fas fa-cog"></i> Admin Panel</h1>
                <p class="text-muted">Upload student grades via CSV file</p>
            </div>
        </div>

        <?php if ($uploadResult): ?>
            <div class="row mb-4">
                <div class="col-12">
                    <?php if (isset($uploadResult['error'])): ?>
                        <div class="alert alert-danger">
                            <i class="fas fa-exclamation-triangle"></i> <?php echo htmlspecialchars($uploadResult['error']); ?>
                        </div>
                    <?php else: ?>
                        <div class="alert alert-success">
                            <h5><i class="fas fa-check-circle"></i> Upload Results</h5>
                            <ul class="mb-0">
                                <li>Total Processed: <?php echo $uploadResult['total_processed']; ?></li>
                                <li>Successfully Inserted: <?php echo $uploadResult['success']; ?></li>
                                <li>Duplicates Skipped: <?php echo $uploadResult['duplicates']; ?></li>
                                <li>Errors: <?php echo count($uploadResult['errors']); ?></li>
                            </ul>
                        </div>
                        
                        <?php if (!empty($uploadResult['errors'])): ?>
                            <div class="alert alert-warning">
                                <h6>Errors encountered:</h6>
                                <ul class="mb-0">
                                    <?php foreach (array_slice($uploadResult['errors'], 0, 10) as $error): ?>
                                        <li><?php echo htmlspecialchars($error); ?></li>
                                    <?php endforeach; ?>
                                    <?php if (count($uploadResult['errors']) > 10): ?>
                                        <li>... and <?php echo count($uploadResult['errors']) - 10; ?> more errors</li>
                                    <?php endif; ?>
                                </ul>
                            </div>
                        <?php endif; ?>
                    <?php endif; ?>
                </div>
            </div>
        <?php endif; ?>

        <div class="row">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h4><i class="fas fa-upload"></i> Upload CSV File</h4>
                    </div>
                    <div class="card-body">
                        <form method="POST" enctype="multipart/form-data">
                            <div class="mb-3">
                                <label for="csv_file" class="form-label">Select CSV File</label>
                                <input type="file" class="form-control" id="csv_file" name="csv_file" accept=".csv" required>
                                <div class="form-text">
                                    CSV format: student_id, name, email, subject_code, marks, semester, academic_year
                                </div>
                            </div>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-upload"></i> Upload and Process
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="card">
                    <div class="card-header">
                        <h5><i class="fas fa-info-circle"></i> CSV Format</h5>
                    </div>
                    <div class="card-body">
                        <p><strong>Required columns:</strong></p>
                        <ol>
                            <li>student_id</li>
                            <li>name</li>
                            <li>email</li>
                            <li>subject_code</li>
                            <li>marks (0-100)</li>
                            <li>semester</li>
                            <li>academic_year</li>
                        </ol>
                        <p class="text-muted">
                            <small>Grades are automatically calculated based on marks.</small>
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mt-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h5><i class="fas fa-download"></i> Sample CSV File</h5>
                    </div>
                    <div class="card-body">
                        <p>Download a sample CSV file to see the correct format:</p>
                        <a href="sample.csv" class="btn btn-outline-primary" download>
                            <i class="fas fa-download"></i> Download Sample CSV
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
