<?php
session_start();
require_once 'classes/StudentGradeSystem.php';

$system = new StudentGradeSystem();
$result = null;
$searchTime = 0;

if ($_POST && isset($_POST['student_id'])) {
    $studentId = trim($_POST['student_id']);
    if (!empty($studentId)) {
        $startTime = microtime(true);
        $result = $system->getStudentGrades($studentId);
        $searchTime = round((microtime(true) - $startTime) * 1000, 2);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Grade System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .grade-card {
            transition: transform 0.2s;
        }
        .grade-card:hover {
            transform: translateY(-2px);
        }
        .performance-badge {
            font-size: 0.8rem;
        }
        .search-container {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 2rem 0;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <i class="fas fa-graduation-cap"></i> Student Grade System
            </a>
            <div class="navbar-nav ms-auto">
                <a class="nav-link" href="admin.php">
                    <i class="fas fa-cog"></i> Admin Panel
                </a>
                <a class="nav-link" href="dashboard.php">
                    <i class="fas fa-chart-bar"></i> Dashboard
                </a>
            </div>
        </div>
    </nav>

    <div class="search-container">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-8">
                    <h1 class="text-center mb-4">
                        <i class="fas fa-search"></i> Student Grade Lookup
                    </h1>
                    <form method="POST" class="mb-4">
                        <div class="input-group input-group-lg">
                            <input type="text" 
                                   class="form-control" 
                                   name="student_id" 
                                   placeholder="Enter Student ID (e.g., STU202300012)"
                                   value="<?php echo isset($_POST['student_id']) ? htmlspecialchars($_POST['student_id']) : ''; ?>"
                                   required>
                            <button class="btn btn-warning" type="submit">
                                <i class="fas fa-search"></i> Search
                            </button>
                        </div>
                    </form>
                    
                    <?php if ($searchTime > 0): ?>
                        <div class="alert alert-info">
                            <i class="fas fa-clock"></i> Query executed in <?php echo $searchTime; ?>ms
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <div class="container mt-4">
        <?php if ($result): ?>
            <?php if (isset($result['error'])): ?>
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-triangle"></i> <?php echo htmlspecialchars($result['error']); ?>
                </div>
            <?php else: ?>
                <!-- Student Info Card -->
                <div class="row mb-4">
                    <div class="col-12">
                        <div class="card grade-card shadow">
                            <div class="card-header bg-primary text-white">
                                <h4 class="mb-0">
                                    <i class="fas fa-user"></i> Student Information
                                </h4>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <p><strong>Student ID:</strong> <?php echo htmlspecialchars($result['student_id']); ?></p>
                                        <p><strong>Name:</strong> <?php echo htmlspecialchars($result['name']); ?></p>
                                        <p><strong>Email:</strong> <?php echo htmlspecialchars($result['email']); ?></p>
                                    </div>
                                    <div class="col-md-6">
                                        <p><strong>Total Credits:</strong> <?php echo $result['total_credits']; ?></p>
                                        <p><strong>GPA:</strong> 
                                            <span class="badge bg-<?php echo $result['gpa'] >= 3.5 ? 'success' : ($result['gpa'] >= 2.5 ? 'warning' : 'danger'); ?> fs-6">
                                                <?php echo $result['gpa']; ?>
                                            </span>
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Grades Table -->
                <?php if (!empty($result['subjects'])): ?>
                    <div class="card grade-card shadow">
                        <div class="card-header bg-success text-white">
                            <h4 class="mb-0">
                                <i class="fas fa-list"></i> Subject Grades
                            </h4>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-striped table-hover">
                                    <thead class="table-dark">
                                        <tr>
                                            <th>Subject Code</th>
                                            <th>Subject Name</th>
                                            <th>Credits</th>
                                            <th>Marks</th>
                                            <th>Grade</th>
                                            <th>Semester</th>
                                            <th>Academic Year</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($result['subjects'] as $subject): ?>
                                            <tr>
                                                <td><strong><?php echo htmlspecialchars($subject['subject_code']); ?></strong></td>
                                                <td><?php echo htmlspecialchars($subject['subject_name']); ?></td>
                                                <td><?php echo $subject['credits']; ?></td>
                                                <td><?php echo $subject['marks']; ?>%</td>
                                                <td>
                                                    <span class="badge bg-<?php 
                                                        $grade = $subject['grade'];
                                                        if (in_array($grade, ['A+', 'A', 'A-'])) echo 'success';
                                                        elseif (in_array($grade, ['B+', 'B', 'B-'])) echo 'primary';
                                                        elseif (in_array($grade, ['C+', 'C', 'C-'])) echo 'warning';
                                                        else echo 'danger';
                                                    ?> performance-badge">
                                                        <?php echo htmlspecialchars($subject['grade']); ?>
                                                    </span>
                                                </td>
                                                <td><?php echo htmlspecialchars($subject['semester']); ?></td>
                                                <td><?php echo htmlspecialchars($subject['academic_year']); ?></td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="alert alert-warning">
                        <i class="fas fa-info-circle"></i> No grades found for this student.
                    </div>
                <?php endif; ?>
            <?php endif; ?>
        <?php endif; ?>

        <!-- Sample Student IDs -->
        <div class="card mt-4">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-info-circle"></i> Sample Student IDs for Testing</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4">
                        <p><strong>STU202300001</strong> - John Smith</p>
                        <p><strong>STU202300002</strong> - Jane Doe</p>
                        <p><strong>STU202300003</strong> - Mike Johnson</p>
                    </div>
                    <div class="col-md-4">
                        <p><strong>STU202300012</strong> - Jennifer Lee (Full grades)</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
