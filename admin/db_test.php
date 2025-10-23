<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit();
}

// Database connection testing script
require_once __DIR__ . '/../config/db.php';

// Test database connections
$testResults = testDatabaseConnection();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Database Connection Test</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <div class="row">
            <div class="col-3">
                <div class="card">
                    <div class="card-header">
                        <h5>Admin Panel</h5>
                    </div>
                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a class="nav-link" href="dashboard.php">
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
                            <a class="nav-link active" href="db_test.php">
                                <i class="fas fa-database me-2"></i> Database Test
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
            </div>
            <div class="col-9">
                <h1 class="mb-4">Database Connection Test</h1>
                
                <div class="card mb-4">
                    <div class="card-header">
                        <h5>Connection Test Results</h5>
                    </div>
                    <div class="card-body">
                        <?php if (empty($testResults)): ?>
                            <div class="alert alert-warning">
                                No connection tests were performed.
                            </div>
                        <?php else: ?>
                            <div class="table-responsive">
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th>Configuration</th>
                                            <th>Status</th>
                                            <th>Error Message</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($testResults as $result): ?>
                                            <tr>
                                                <td><?php echo htmlspecialchars($result['config']); ?></td>
                                                <td>
                                                    <?php if ($result['status'] === 'Success'): ?>
                                                        <span class="badge bg-success">Success</span>
                                                    <?php elseif ($result['status'] === 'Database Not Found'): ?>
                                                        <span class="badge bg-warning">Database Not Found</span>
                                                    <?php else: ?>
                                                        <span class="badge bg-danger">Failed</span>
                                                    <?php endif; ?>
                                                </td>
                                                <td>
                                                    <?php if ($result['error']): ?>
                                                        <code><?php echo htmlspecialchars($result['error']); ?></code>
                                                    <?php else: ?>
                                                        <span class="text-muted">No error</span>
                                                    <?php endif; ?>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
                
                <div class="card mb-4">
                    <div class="card-header">
                        <h5>Next Steps</h5>
                    </div>
                    <div class="card-body">
                        <?php
                        // Check if any connection was successful
                        $success = false;
                        foreach ($testResults as $result) {
                            if ($result['status'] === 'Success') {
                                $success = true;
                                break;
                            }
                        }
                        ?>
                        
                        <?php if ($success): ?>
                            <div class="alert alert-success">
                                <h5>Connection Successful!</h5>
                                <p>At least one database configuration is working correctly.</p>
                                <a href="../index.php" class="btn btn-primary">Go to Homepage</a>
                                <a href="view_users.php" class="btn btn-secondary">View User Data</a>
                            </div>
                        <?php else: ?>
                            <div class="alert alert-danger">
                                <h5>Connection Issues Detected</h5>
                                <p>None of the database configurations are working. Please check the following:</p>
                                <ol>
                                    <li>Ensure MySQL/MariaDB service is running</li>
                                    <li>Verify database credentials in <code>config/db.php</code></li>
                                    <li>Check if the database <code>ayushiuserdata</code> exists</li>
                                    <li>Confirm MySQL is listening on the correct port (usually 3306)</li>
                                </ol>
                            </div>
                            
                            <div class="card mt-3">
                                <div class="card-header">
                                    <h6>Troubleshooting Commands</h6>
                                </div>
                                <div class="card-body">
                                    <p>Run these commands in your terminal/CLI:</p>
                                    <pre><code># Check if MySQL service is running
net start | findstr -i mysql

# Or on some systems:
sc query mysql

# If using XAMPP, start MySQL from XAMPP Control Panel
# If using WAMP, start MySQL from WAMP Control Panel</code></pre>
                                    
                                    <p>If MySQL is not running, start it using your system's service manager or XAMPP/WAMP control panel.</p>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
                
                <div class="card">
                    <div class="card-header">
                        <h5>Create Database Manually</h5>
                    </div>
                    <div class="card-body">
                        <p>If the database doesn't exist, you can create it manually using these SQL commands:</p>
                        <pre><code>-- Create database
CREATE DATABASE IF NOT EXISTS ayushiuserdata;

-- Use database
USE ayushiuserdata;

-- Create table
CREATE TABLE IF NOT EXISTS userinfodata (
    id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user VARCHAR(50) NOT NULL,
    Email VARCHAR(50) NOT NULL,
    Mobile VARCHAR(15),
    message TEXT,
    reg_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);</code></pre>
                        
                        <a href="../setup_database.php" class="btn btn-primary">Run Automated Setup</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>