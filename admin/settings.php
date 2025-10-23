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
$settings = [
    'site_name' => 'Feathered Friends Bird Sanctuary',
    'admin_email' => 'admin@featheredfriends.com',
    'contact_phone' => '+1 (555) 123-BIRDS',
    'contact_address' => '123 Aviary Lane, Bird City',
    'maintenance_mode' => false
];

$successMessage = "";
$errorMessage = "";

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $settings['site_name'] = isset($_POST['site_name']) ? trim($_POST['site_name']) : $settings['site_name'];
    $settings['admin_email'] = isset($_POST['admin_email']) ? trim($_POST['admin_email']) : $settings['admin_email'];
    $settings['contact_phone'] = isset($_POST['contact_phone']) ? trim($_POST['contact_phone']) : $settings['contact_phone'];
    $settings['contact_address'] = isset($_POST['contact_address']) ? trim($_POST['contact_address']) : $settings['contact_address'];
    $settings['maintenance_mode'] = isset($_POST['maintenance_mode']);
    
    // In a real application, you would save these settings to a database
    // For this demo, we'll just show a success message
    $successMessage = "Settings saved successfully!";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Settings - Feathered Friends</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .sidebar {
            min-height: 100vh;
            background: linear-gradient(135deg, #1A535C, #0d3b42);
        }
        .nav-link {
            color: rgba(255,255,255,0.7);
            transition: all 0.3s ease;
        }
        .nav-link:hover, .nav-link.active {
            color: white;
            background-color: rgba(255,255,255,0.1);
        }
        .form-control, .form-select {
            border-radius: 10px;
            padding: 12px 15px;
        }
        .btn-save {
            background: linear-gradient(135deg, #4ECDC4, #1A535C);
            border: none;
            border-radius: 10px;
            padding: 12px 25px;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        .btn-save:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(78, 205, 196, 0.4);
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
                            <a class="nav-link" href="db_test.php">
                                <i class="fas fa-database me-2"></i> Database Test
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link active" href="settings.php">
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
                    <h1 class="h2">Settings</h1>
                </div>

                <?php if ($successMessage): ?>
                    <div class="alert alert-success">
                        <?php echo htmlspecialchars($successMessage); ?>
                    </div>
                <?php endif; ?>
                
                <?php if ($errorMessage): ?>
                    <div class="alert alert-danger">
                        <?php echo htmlspecialchars($errorMessage); ?>
                    </div>
                <?php endif; ?>

                <div class="row">
                    <div class="col-lg-8">
                        <div class="card">
                            <div class="card-header">
                                <h5>General Settings</h5>
                            </div>
                            <div class="card-body">
                                <form method="POST">
                                    <div class="mb-3">
                                        <label for="site_name" class="form-label">Site Name</label>
                                        <input type="text" class="form-control" id="site_name" name="site_name" value="<?php echo htmlspecialchars($settings['site_name']); ?>">
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label for="admin_email" class="form-label">Admin Email</label>
                                        <input type="email" class="form-control" id="admin_email" name="admin_email" value="<?php echo htmlspecialchars($settings['admin_email']); ?>">
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label for="contact_phone" class="form-label">Contact Phone</label>
                                        <input type="text" class="form-control" id="contact_phone" name="contact_phone" value="<?php echo htmlspecialchars($settings['contact_phone']); ?>">
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label for="contact_address" class="form-label">Contact Address</label>
                                        <textarea class="form-control" id="contact_address" name="contact_address" rows="3"><?php echo htmlspecialchars($settings['contact_address']); ?></textarea>
                                    </div>
                                    
                                    <div class="mb-3 form-check">
                                        <input type="checkbox" class="form-check-input" id="maintenance_mode" name="maintenance_mode" <?php echo $settings['maintenance_mode'] ? 'checked' : ''; ?>>
                                        <label class="form-check-label" for="maintenance_mode">Maintenance Mode</label>
                                        <small class="form-text text-muted d-block">Enable this to put the site in maintenance mode for visitors.</small>
                                    </div>
                                    
                                    <button type="submit" class="btn btn-save">Save Settings</button>
                                </form>
                            </div>
                        </div>
                        
                        <div class="card mt-4">
                            <div class="card-header">
                                <h5>System Information</h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <p><strong>PHP Version:</strong> <?php echo phpversion(); ?></p>
                                        <p><strong>Server Software:</strong> <?php echo $_SERVER['SERVER_SOFTWARE'] ?? 'Unknown'; ?></p>
                                        <p><strong>Database Connection:</strong> 
                                            <?php if ($con !== null): ?>
                                                <span class="text-success">Connected</span>
                                            <?php else: ?>
                                                <span class="text-danger">Disconnected</span>
                                            <?php endif; ?>
                                        </p>
                                    </div>
                                    <div class="col-md-6">
                                        <p><strong>Total Users:</strong> 
                                            <?php 
                                            if ($con !== null) {
                                                $countQuery = "SELECT COUNT(*) as total FROM userinfodata";
                                                $countResult = mysqli_query($con, $countQuery);
                                                if ($countResult) {
                                                    $countRow = mysqli_fetch_assoc($countResult);
                                                    echo $countRow['total'];
                                                } else {
                                                    echo "0";
                                                }
                                            } else {
                                                echo "0";
                                            }
                                            ?>
                                        </p>
                                        <p><strong>Last User Submission:</strong> 
                                            <?php 
                                            if ($con !== null) {
                                                $lastQuery = "SELECT reg_date FROM userinfodata ORDER BY reg_date DESC LIMIT 1";
                                                $lastResult = mysqli_query($con, $lastQuery);
                                                if ($lastResult && mysqli_num_rows($lastResult) > 0) {
                                                    $lastRow = mysqli_fetch_assoc($lastResult);
                                                    echo $lastRow['reg_date'];
                                                } else {
                                                    echo "None";
                                                }
                                            } else {
                                                echo "None";
                                            }
                                            ?>
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-lg-4">
                        <div class="card">
                            <div class="card-header">
                                <h5>Quick Actions</h5>
                            </div>
                            <div class="card-body">
                                <div class="d-grid gap-2">
                                    <a href="db_test.php" class="btn btn-outline-primary">
                                        <i class="fas fa-database me-2"></i> Test Database
                                    </a>
                                    <a href="view_users.php" class="btn btn-outline-secondary">
                                        <i class="fas fa-users me-2"></i> View Users
                                    </a>
                                    <a href="../index.php" class="btn btn-outline-success">
                                        <i class="fas fa-home me-2"></i> Visit Site
                                    </a>
                                    <button class="btn btn-outline-warning" onclick="clearCache()">
                                        <i class="fas fa-broom me-2"></i> Clear Cache
                                    </button>
                                    <button class="btn btn-outline-danger" onclick="backupDatabase()">
                                        <i class="fas fa-download me-2"></i> Backup Database
                                    </button>
                                </div>
                            </div>
                        </div>
                        
                        <div class="card mt-4">
                            <div class="card-header">
                                <h5>Recent Activity</h5>
                            </div>
                            <div class="card-body">
                                <ul class="list-group list-group-flush">
                                    <li class="list-group-item">
                                        <small class="text-muted">
                                            <i class="fas fa-user-plus me-2"></i>
                                            New user registered
                                            <span class="float-end">2 hours ago</span>
                                        </small>
                                    </li>
                                    <li class="list-group-item">
                                        <small class="text-muted">
                                            <i class="fas fa-database me-2"></i>
                                            Database backup completed
                                            <span class="float-end">1 day ago</span>
                                        </small>
                                    </li>
                                    <li class="list-group-item">
                                        <small class="text-muted">
                                            <i class="fas fa-cog me-2"></i>
                                            Settings updated
                                            <span class="float-end">3 days ago</span>
                                        </small>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        function clearCache() {
            if (confirm('Are you sure you want to clear the cache?')) {
                alert('Cache cleared successfully!');
            }
        }
        
        function backupDatabase() {
            if (confirm('Are you sure you want to backup the database?')) {
                alert('Database backup started. You will receive a download link shortly.');
            }
        }
    </script>
</body>
</html>

<?php
// Close connection if it exists
if ($con !== null) {
    mysqli_close($con);
}
?>