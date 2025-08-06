<?php
session_start();
require_once 'classes/StudentGradeSystem.php';

$system = new StudentGradeSystem();
$stats = $system->getQueryStats();
$recentQueries = $system->getRecentQueries(20);

// Calculate totals
$totalQueries = 0;
$totalCacheHits = 0;
$totalDbHits = 0;
$avgExecutionTime = 0;

foreach ($stats as $stat) {
    $totalQueries += $stat['total_queries'];
    $totalCacheHits += $stat['cache_hits'];
    $totalDbHits += $stat['db_hits'];
    $avgExecutionTime += $stat['avg_execution_time'] * $stat['total_queries'];
}

if ($totalQueries > 0) {
    $avgExecutionTime = $avgExecutionTime / $totalQueries;
    $cacheHitRate = ($totalCacheHits / $totalQueries) * 100;
} else {
    $cacheHitRate = 0;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Student Grade System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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
                <a class="nav-link" href="admin.php">
                    <i class="fas fa-cog"></i> Admin Panel
                </a>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="row">
            <div class="col-12">
                <h1><i class="fas fa-chart-bar"></i> Performance Dashboard</h1>
                <p class="text-muted">System performance metrics for the last 24 hours</p>
            </div>
        </div>

        <!-- Stats Cards -->
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="card bg-primary text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h4><?php echo $totalQueries; ?></h4>
                                <p class="mb-0">Total Queries</p>
                            </div>
                            <div class="align-self-center">
                                <i class="fas fa-database fa-2x"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3">
                <div class="card bg-success text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h4><?php echo $totalCacheHits; ?></h4>
                                <p class="mb-0">Cache Hits</p>
                            </div>
                            <div class="align-self-center">
                                <i class="fas fa-bolt fa-2x"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3">
                <div class="card bg-info text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h4><?php echo round($cacheHitRate, 1); ?>%</h4>
                                <p class="mb-0">Cache Hit Rate</p>
                            </div>
                            <div class="align-self-center">
                                <i class="fas fa-percentage fa-2x"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3">
                <div class="card bg-warning text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h4><?php echo round($avgExecutionTime * 1000, 2); ?>ms</h4>
                                <p class="mb-0">Avg Query Time</p>
                            </div>
                            <div class="align-self-center">
                                <i class="fas fa-clock fa-2x"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Query Stats Chart -->
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h5><i class="fas fa-chart-pie"></i> Cache vs Database Hits</h5>
                    </div>
                    <div class="card-body">
                        <canvas id="cacheChart" width="400" height="200"></canvas>
                    </div>
                </div>
            </div>
            
            <!-- Query Types Chart -->
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h5><i class="fas fa-chart-bar"></i> Query Types</h5>
                    </div>
                    <div class="card-body">
                        <canvas id="queryTypesChart" width="400" height="200"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Queries -->
        <div class="row mt-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h5><i class="fas fa-history"></i> Recent Queries</h5>
                    </div>
                    <div class="card-body">
                        <?php if (!empty($recentQueries)): ?>
                            <div class="table-responsive">
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th>Timestamp</th>
                                            <th>Query Type</th>
                                            <th>Student ID</th>
                                            <th>Execution Time</th>
                                            <th>Source</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($recentQueries as $query): ?>
                                            <tr>
                                                <td><?php echo date('Y-m-d H:i:s', strtotime($query['query_timestamp'])); ?></td>
                                                <td>
                                                    <span class="badge bg-secondary">
                                                        <?php echo htmlspecialchars($query['query_type']); ?>
                                                    </span>
                                                </td>
                                                <td><?php echo htmlspecialchars($query['student_id'] ?? 'N/A'); ?></td>
                                                <td><?php echo round($query['execution_time'] * 1000, 2); ?>ms</td>
                                                <td>
                                                    <span class="badge bg-<?php echo $query['cache_hit'] ? 'success' : 'primary'; ?>">
                                                        <?php echo $query['cache_hit'] ? 'Cache' : 'Database'; ?>
                                                    </span>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php else: ?>
                            <p class="text-muted">No recent queries found.</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Detailed Stats -->
        <div class="row mt-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h5><i class="fas fa-table"></i> Detailed Statistics</h5>
                    </div>
                    <div class="card-body">
                        <?php if (!empty($stats)): ?>
                            <div class="table-responsive">
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th>Query Type</th>
                                            <th>Total Queries</th>
                                            <th>Cache Hits</th>
                                            <th>DB Hits</th>
                                            <th>Cache Hit Rate</th>
                                            <th>Avg Execution Time</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($stats as $stat): ?>
                                            <tr>
                                                <td><?php echo htmlspecialchars($stat['query_type']); ?></td>
                                                <td><?php echo $stat['total_queries']; ?></td>
                                                <td><?php echo $stat['cache_hits']; ?></td>
                                                <td><?php echo $stat['db_hits']; ?></td>
                                                <td>
                                                    <?php 
                                                    $hitRate = ($stat['cache_hits'] / $stat['total_queries']) * 100;
                                                    echo round($hitRate, 1) . '%';
                                                    ?>
                                                </td>
                                                <td><?php echo round($stat['avg_execution_time'] * 1000, 2); ?>ms</td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php else: ?>
                            <p class="text-muted">No statistics available yet. Perform some queries to see data.</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Cache vs Database Chart
        const cacheCtx = document.getElementById('cacheChart').getContext('2d');
        new Chart(cacheCtx, {
            type: 'doughnut',
            data: {
                labels: ['Cache Hits', 'Database Hits'],
                datasets: [{
                    data: [<?php echo $totalCacheHits; ?>, <?php echo $totalDbHits; ?>],
                    backgroundColor: ['#28a745', '#007bff'],
                    borderWidth: 2
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        });

        // Query Types Chart
        const queryTypesCtx = document.getElementById('queryTypesChart').getContext('2d');
        new Chart(queryTypesCtx, {
            type: 'bar',
            data: {
                labels: [<?php echo implode(',', array_map(function($s) { return '"' . $s['query_type'] . '"'; }, $stats)); ?>],
                datasets: [{
                    label: 'Total Queries',
                    data: [<?php echo implode(',', array_map(function($s) { return $s['total_queries']; }, $stats)); ?>],
                    backgroundColor: '#007bff',
                    borderColor: '#0056b3',
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    </script>
</body>
</html>
