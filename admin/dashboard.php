<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit();
}

// Include database configuration
require_once __DIR__ . '/../config/db.php';

// Get database connection
$con = getDBConnection();

// Initialize variables
$totalUsers = 0;
$recentSubmissions = [];
$monthlySubmissions = [];
$topCountries = [];
$userGrowthData = [];

if ($con !== null) {
    // Get total user count
    $countQuery = "SELECT COUNT(*) as total FROM userinfodata";
    $countResult = mysqli_query($con, $countQuery);
    if ($countResult) {
        $countRow = mysqli_fetch_assoc($countResult);
        $totalUsers = $countRow['total'];
    }
    
    // Fetch recent submissions (last 5)
    $recentQuery = "SELECT id, user, Email, Mobile, message, reg_date FROM userinfodata ORDER BY reg_date DESC LIMIT 5";
    $recentResult = mysqli_query($con, $recentQuery);
    
    if ($recentResult && mysqli_num_rows($recentResult) > 0) {
        while ($row = mysqli_fetch_assoc($recentResult)) {
            $recentSubmissions[] = $row;
        }
    }
    
    // Fetch monthly submissions for chart
    $monthlyQuery = "SELECT 
                        DATE_FORMAT(reg_date, '%M %Y') as month,
                        COUNT(*) as count 
                     FROM userinfodata 
                     WHERE reg_date >= DATE_SUB(NOW(), INTERVAL 6 MONTH)
                     GROUP BY DATE_FORMAT(reg_date, '%Y-%m')
                     ORDER BY DATE_FORMAT(reg_date, '%Y-%m')";
    $monthlyResult = mysqli_query($con, $monthlyQuery);
    
    if ($monthlyResult && mysqli_num_rows($monthlyResult) > 0) {
        while ($row = mysqli_fetch_assoc($monthlyResult)) {
            $monthlySubmissions[] = $row;
        }
    }
    
    // Fetch user growth data for the last 12 months
    $growthQuery = "SELECT 
                        DATE_FORMAT(reg_date, '%M %Y') as month,
                        COUNT(*) as count 
                     FROM userinfodata 
                     WHERE reg_date >= DATE_SUB(NOW(), INTERVAL 12 MONTH)
                     GROUP BY DATE_FORMAT(reg_date, '%Y-%m')
                     ORDER BY DATE_FORMAT(reg_date, '%Y-%m')";
    $growthResult = mysqli_query($con, $growthQuery);
    
    if ($growthResult && mysqli_num_rows($growthResult) > 0) {
        while ($row = mysqli_fetch_assoc($growthResult)) {
            $userGrowthData[] = $row;
        }
    }
    
    // Get top countries (simulated data since we don't have country data in DB)
    $topCountries = [
        ['country' => 'India', 'count' => 45, 'percentage' => 45],
        ['country' => 'USA', 'count' => 30, 'percentage' => 30],
        ['country' => 'UK', 'count' => 15, 'percentage' => 15],
        ['country' => 'Canada', 'count' => 7, 'percentage' => 7],
        ['country' => 'Australia', 'count' => 3, 'percentage' => 3]
    ];
} else {
    $dbError = "Database connection failed. Please check your database configuration.";
}

// Calculate growth percentage
$growthPercentage = 0;
if ($con !== null) {
    $thisMonthQuery = "SELECT COUNT(*) as count FROM userinfodata WHERE MONTH(reg_date) = MONTH(NOW()) AND YEAR(reg_date) = YEAR(NOW())";
    $lastMonthQuery = "SELECT COUNT(*) as count FROM userinfodata WHERE MONTH(reg_date) = MONTH(DATE_SUB(NOW(), INTERVAL 1 MONTH)) AND YEAR(reg_date) = YEAR(DATE_SUB(NOW(), INTERVAL 1 MONTH))";
    
    $thisMonthResult = mysqli_query($con, $thisMonthQuery);
    $lastMonthResult = mysqli_query($con, $lastMonthQuery);
    
    if ($thisMonthResult && $lastMonthResult) {
        $thisMonthRow = mysqli_fetch_assoc($thisMonthResult);
        $lastMonthRow = mysqli_fetch_assoc($lastMonthResult);
        
        $thisMonthCount = $thisMonthRow['count'];
        $lastMonthCount = $lastMonthRow['count'];
        
        if ($lastMonthCount > 0) {
            $growthPercentage = round((($thisMonthCount - $lastMonthCount) / $lastMonthCount) * 100, 2);
        } else if ($thisMonthCount > 0) {
            $growthPercentage = 100;
        }
    }
}

// Calculate average submissions per day for the current month
$avgSubmissions = 0;
if ($con !== null) {
    $avgQuery = "SELECT COUNT(*) as count FROM userinfodata WHERE MONTH(reg_date) = MONTH(NOW()) AND YEAR(reg_date) = YEAR(NOW())";
    $avgResult = mysqli_query($con, $avgQuery);
    
    if ($avgResult) {
        $avgRow = mysqli_fetch_assoc($avgResult);
        $daysInMonth = date('t'); // Days in current month
        $avgSubmissions = round($avgRow['count'] / $daysInMonth, 2);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Feathered Friends</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        .sidebar {
            min-height: 100vh;
            background: linear-gradient(135deg, #1A535C, #0d3b42);
        }
        .stat-card {
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            transition: transform 0.3s ease;
        }
        .stat-card:hover {
            transform: translateY(-5px);
        }
        .stat-icon {
            font-size: 2.5rem;
        }
        .nav-link {
            color: rgba(255,255,255,0.7);
            transition: all 0.3s ease;
        }
        .nav-link:hover, .nav-link.active {
            color: white;
            background-color: rgba(255,255,255,0.1);
        }
        .chart-container {
            position: relative;
            height: 300px;
        }
        .table-responsive {
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            border-radius: 10px;
            overflow: hidden;
        }
        .activity-item {
            border-left: 3px solid #4ECDC4;
            padding-left: 15px;
            margin-bottom: 15px;
        }
        .progress-bar-custom {
            background: linear-gradient(135deg, #4ECDC4, #1A535C);
        }
        .country-flag {
            width: 30px;
            height: 20px;
            margin-right: 10px;
            border-radius: 3px;
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <nav class="col-md-3 col-lg-2 d-md-block sidebar collapse">
                <div class="position-sticky pt-3">
                    <div class="text-center mb-4">
                        <h4 class="text-white">Feathered Friends</h4>
                        <p class="text-muted small">Admin Panel</p>
                    </div>
                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a class="nav-link active" href="dashboard.php">
                                <i class="fas fa-tachometer-alt me-2"></i> Dashboard
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="view_users.php">
                                <i class="fas fa-users me-2"></i> User Submissions
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="manage_users.php">
                                <i class="fas fa-user-cog me-2"></i> Manage Users
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="db_test.php">
                                <i class="fas fa-database me-2"></i> Database Test
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="settings.php">
                                <i class="fas fa-cog me-2"></i> Settings
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="../index.php">
                                <i class="fas fa-home me-2"></i> Back to Website
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="logout.php">
                                <i class="fas fa-sign-out-alt me-2"></i> Logout
                            </a>
                        </li>
                    </ul>
                </div>
            </nav>

            <!-- Main content -->
            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                    <h1 class="h2">Admin Dashboard</h1>
                    <div class="btn-toolbar mb-2 mb-md-0">
                        <div class="btn-group me-2">
                            <button type="button" class="btn btn-sm btn-outline-secondary">Export</button>
                            <button type="button" class="btn btn-sm btn-outline-secondary">Share</button>
                        </div>
                    </div>
                </div>

                <?php if (isset($dbError)): ?>
                    <div class="alert alert-danger">
                        <?php echo htmlspecialchars($dbError); ?>
                        <a href="db_test.php" class="btn btn-sm btn-outline-danger ms-2">Test Database Connection</a>
                    </div>
                <?php endif; ?>

                <!-- Stats Cards -->
                <div class="row mb-4">
                    <div class="col-md-3 mb-4">
                        <div class="card stat-card border-0 bg-primary text-white h-100">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <h5 class="card-title">Total Submissions</h5>
                                        <h2><?php echo $totalUsers; ?></h2>
                                    </div>
                                    <div class="stat-icon">
                                        <i class="fas fa-users"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 mb-4">
                        <div class="card stat-card border-0 bg-success text-white h-100">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <h5 class="card-title">This Month</h5>
                                        <h2>
                                            <?php 
                                            if ($con !== null) {
                                                $thisMonthQuery = "SELECT COUNT(*) as count FROM userinfodata WHERE MONTH(reg_date) = MONTH(NOW()) AND YEAR(reg_date) = YEAR(NOW())";
                                                $thisMonthResult = mysqli_query($con, $thisMonthQuery);
                                                if ($thisMonthResult) {
                                                    $thisMonthRow = mysqli_fetch_assoc($thisMonthResult);
                                                    echo $thisMonthRow['count'];
                                                } else {
                                                    echo "0";
                                                }
                                            } else {
                                                echo "0";
                                            }
                                            ?>
                                        </h2>
                                    </div>
                                    <div class="stat-icon">
                                        <i class="fas fa-calendar-plus"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 mb-4">
                        <div class="card stat-card border-0 bg-info text-white h-100">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <h5 class="card-title">Avg. Daily</h5>
                                        <h2><?php echo $avgSubmissions; ?></h2>
                                    </div>
                                    <div class="stat-icon">
                                        <i class="fas fa-chart-line"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 mb-4">
                        <div class="card stat-card border-0 bg-warning text-white h-100">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <h5 class="card-title">Database</h5>
                                        <h2>
                                            <?php if ($con !== null): ?>
                                                <i class="fas fa-check-circle"></i>
                                            <?php else: ?>
                                                <i class="fas fa-times-circle"></i>
                                            <?php endif; ?>
                                        </h2>
                                    </div>
                                    <div class="stat-icon">
                                        <i class="fas fa-database"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Charts and Recent Activity -->
                <div class="row mb-4">
                    <div class="col-lg-8 mb-4">
                        <div class="card">
                            <div class="card-header">
                                <h5>Submissions Over Time</h5>
                            </div>
                            <div class="card-body">
                                <div class="chart-container">
                                    <canvas id="submissionsChart"></canvas>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 mb-4">
                        <div class="card">
                            <div class="card-header">
                                <h5>Top Countries</h5>
                            </div>
                            <div class="card-body">
                                <?php foreach ($topCountries as $country): ?>
                                    <div class="d-flex align-items-center mb-3">
                                        <div class="flex-grow-1">
                                            <div class="d-flex justify-content-between">
                                                <span><?php echo htmlspecialchars($country['country']); ?></span>
                                                <span><?php echo $country['count']; ?></span>
                                            </div>
                                            <div class="progress mt-1">
                                                <div class="progress-bar progress-bar-custom" role="progressbar" style="width: <?php echo $country['percentage']; ?>%"></div>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- User Growth Chart -->
                <div class="row mb-4">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h5>User Growth (Last 12 Months)</h5>
                            </div>
                            <div class="card-body">
                                <div class="chart-container">
                                    <canvas id="growthChart"></canvas>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Recent Submissions -->
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <h5>Recent Submissions</h5>
                                <a href="view_users.php" class="btn btn-primary btn-sm">View All</a>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-striped">
                                        <thead>
                                            <tr>
                                                <th>Name</th>
                                                <th>Email</th>
                                                <th>Mobile</th>
                                                <th>Date</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php if (!empty($recentSubmissions)): ?>
                                                <?php foreach ($recentSubmissions as $submission): ?>
                                                    <tr>
                                                        <td><?php echo htmlspecialchars($submission['user']); ?></td>
                                                        <td><?php echo htmlspecialchars($submission['Email']); ?></td>
                                                        <td><?php echo htmlspecialchars($submission['Mobile'] ?? 'N/A'); ?></td>
                                                        <td><?php echo htmlspecialchars($submission['reg_date']); ?></td>
                                                        <td>
                                                            <button class="btn btn-sm btn-outline-primary">
                                                                <i class="fas fa-eye"></i>
                                                            </button>
                                                            <button class="btn btn-sm btn-outline-danger">
                                                                <i class="fas fa-trash"></i>
                                                            </button>
                                                        </td>
                                                    </tr>
                                                <?php endforeach; ?>
                                            <?php else: ?>
                                                <tr>
                                                    <td colspan="5" class="text-center">No submissions found</td>
                                                </tr>
                                            <?php endif; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Chart Initialization -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            <?php if (!empty($monthlySubmissions)): ?>
                const ctx = document.getElementById('submissionsChart').getContext('2d');
                const months = <?php echo json_encode(array_column($monthlySubmissions, 'month')); ?>;
                const counts = <?php echo json_encode(array_column($monthlySubmissions, 'count')); ?>;
                
                new Chart(ctx, {
                    type: 'line',
                    data: {
                        labels: months,
                        datasets: [{
                            label: 'Submissions',
                            data: counts,
                            borderColor: '#4ECDC4',
                            backgroundColor: 'rgba(78, 205, 196, 0.1)',
                            borderWidth: 3,
                            fill: true,
                            tension: 0.3
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        scales: {
                            y: {
                                beginAtZero: true,
                                grid: {
                                    color: 'rgba(0,0,0,0.05)'
                                }
                            },
                            x: {
                                grid: {
                                    color: 'rgba(0,0,0,0.05)'
                                }
                            }
                        },
                        plugins: {
                            legend: {
                                display: false
                            }
                        }
                    }
                });
            <?php endif; ?>
            
            <?php if (!empty($userGrowthData)): ?>
                const growthCtx = document.getElementById('growthChart').getContext('2d');
                const growthMonths = <?php echo json_encode(array_column($userGrowthData, 'month')); ?>;
                const growthCounts = <?php echo json_encode(array_column($userGrowthData, 'count')); ?>;
                
                new Chart(growthCtx, {
                    type: 'bar',
                    data: {
                        labels: growthMonths,
                        datasets: [{
                            label: 'New Users',
                            data: growthCounts,
                            backgroundColor: 'rgba(78, 205, 196, 0.7)',
                            borderColor: '#4ECDC4',
                            borderWidth: 1
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        scales: {
                            y: {
                                beginAtZero: true,
                                grid: {
                                    color: 'rgba(0,0,0,0.05)'
                                }
                            },
                            x: {
                                grid: {
                                    color: 'rgba(0,0,0,0.05)'
                                }
                            }
                        }
                    }
                });
            <?php endif; ?>
        });
    </script>
</body>
</html>

<?php
// Close connection if it exists
if ($con !== null) {
    mysqli_close($con);
}
?>