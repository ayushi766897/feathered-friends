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
$users = [];
$searchQuery = "";
$errorMessage = "";
$successMessage = "";

// Handle search
if (isset($_GET['search']) && !empty($_GET['search'])) {
    $searchQuery = trim($_GET['search']);
}

// Handle pagination
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = 10;
$offset = ($page - 1) * $limit;

// Handle user deletion
if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['id'])) {
    $userId = (int)$_GET['id'];
    
    if ($con !== null) {
        $deleteQuery = "DELETE FROM userinfodata WHERE id = ?";
        $stmt = mysqli_prepare($con, $deleteQuery);
        mysqli_stmt_bind_param($stmt, "i", $userId);
        
        if (mysqli_stmt_execute($stmt)) {
            $successMessage = "User deleted successfully.";
        } else {
            $errorMessage = "Error deleting user: " . mysqli_stmt_error($stmt);
        }
        
        mysqli_stmt_close($stmt);
    }
}

// Handle export functionality
if (isset($_GET['action']) && $_GET['action'] === 'export') {
    if ($con !== null) {
        // Fetch all users for export
        if (!empty($searchQuery)) {
            $exportQuery = "SELECT id, user, Email, Mobile, message, reg_date FROM userinfodata WHERE user LIKE ? OR Email LIKE ? OR Mobile LIKE ? ORDER BY reg_date DESC";
            $stmt = mysqli_prepare($con, $exportQuery);
            $searchTerm = "%$searchQuery%";
            mysqli_stmt_bind_param($stmt, "sss", $searchTerm, $searchTerm, $searchTerm);
            mysqli_stmt_execute($stmt);
            $exportResult = mysqli_stmt_get_result($stmt);
        } else {
            $exportQuery = "SELECT id, user, Email, Mobile, message, reg_date FROM userinfodata ORDER BY reg_date DESC";
            $exportResult = mysqli_query($con, $exportQuery);
        }
        
        if ($exportResult && mysqli_num_rows($exportResult) > 0) {
            // Set headers for CSV download
            header('Content-Type: text/csv');
            header('Content-Disposition: attachment; filename="user_data_export_' . date('Y-m-d') . '.csv"');
            
            // Output CSV headers
            echo "ID,Name,Email,Mobile,Message,Registration Date\n";
            
            // Output data rows
            while ($row = mysqli_fetch_assoc($exportResult)) {
                echo '"' . $row['id'] . '",';
                echo '"' . str_replace('"', '""', $row['user']) . '",';
                echo '"' . str_replace('"', '""', $row['Email']) . '",';
                echo '"' . str_replace('"', '""', $row['Mobile']) . '",';
                echo '"' . str_replace('"', '""', $row['message']) . '",';
                echo '"' . $row['reg_date'] . '"' . "\n";
            }
            
            exit(); // Stop further execution after export
        } else {
            $errorMessage = "No data found to export.";
        }
    } else {
        $errorMessage = "Database connection failed.";
    }
}

if ($con !== null) {
    // Get total user count
    if (!empty($searchQuery)) {
        $countQuery = "SELECT COUNT(*) as total FROM userinfodata WHERE user LIKE ? OR Email LIKE ? OR Mobile LIKE ?";
        $stmt = mysqli_prepare($con, $countQuery);
        $searchTerm = "%$searchQuery%";
        mysqli_stmt_bind_param($stmt, "sss", $searchTerm, $searchTerm, $searchTerm);
        mysqli_stmt_execute($stmt);
        $countResult = mysqli_stmt_get_result($stmt);
    } else {
        $countQuery = "SELECT COUNT(*) as total FROM userinfodata";
        $countResult = mysqli_query($con, $countQuery);
    }
    
    if ($countResult) {
        $countRow = mysqli_fetch_assoc($countResult);
        $totalUsers = $countRow['total'];
    }
    
    // Fetch users with pagination and search
    if (!empty($searchQuery)) {
        $usersQuery = "SELECT id, user, Email, Mobile, message, reg_date FROM userinfodata WHERE user LIKE ? OR Email LIKE ? OR Mobile LIKE ? ORDER BY reg_date DESC LIMIT ? OFFSET ?";
        $stmt = mysqli_prepare($con, $usersQuery);
        $searchTerm = "%$searchQuery%";
        mysqli_stmt_bind_param($stmt, "sssii", $searchTerm, $searchTerm, $searchTerm, $limit, $offset);
        mysqli_stmt_execute($stmt);
        $usersResult = mysqli_stmt_get_result($stmt);
    } else {
        $usersQuery = "SELECT id, user, Email, Mobile, message, reg_date FROM userinfodata ORDER BY reg_date DESC LIMIT ? OFFSET ?";
        $stmt = mysqli_prepare($con, $usersQuery);
        mysqli_stmt_bind_param($stmt, "ii", $limit, $offset);
        mysqli_stmt_execute($stmt);
        $usersResult = mysqli_stmt_get_result($stmt);
    }
    
    if ($usersResult && mysqli_num_rows($usersResult) > 0) {
        while ($row = mysqli_fetch_assoc($usersResult)) {
            $users[] = $row;
        }
    }
} else {
    $errorMessage = "Database connection failed. Please check your database configuration.";
}

// Calculate total pages
$totalPages = ceil($totalUsers / $limit);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Users - Feathered Friends</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .sidebar {
            min-height: 100vh;
            background: linear-gradient(135deg, #1A535C, #0d3b42);
        }
        .stat-card {
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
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
        .table-responsive {
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            border-radius: 10px;
            overflow: hidden;
        }
        .search-box {
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
        .action-btn {
            margin: 0 2px;
        }
        .export-btn {
            background: linear-gradient(135deg, #4ECDC4, #1A535C);
            border: none;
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
                            <a class="nav-link active" href="manage_users.php">
                                <i class="fas fa-user-cog me-2"></i> Manage Users
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="db_test.php">
                                <i class="fas fa-database me-2"></i> DB Test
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
                    <h1 class="h2">Manage Users</h1>
                </div>

                <?php if ($errorMessage): ?>
                    <div class="alert alert-danger">
                        <?php echo htmlspecialchars($errorMessage); ?>
                    </div>
                <?php endif; ?>
                
                <?php if ($successMessage): ?>
                    <div class="alert alert-success">
                        <?php echo htmlspecialchars($successMessage); ?>
                    </div>
                <?php endif; ?>

                <!-- Search and Filter -->
                <div class="row mb-4">
                    <div class="col-12">
                        <div class="card search-box">
                            <div class="card-body">
                                <form method="GET" class="d-flex">
                                    <input type="text" name="search" class="form-control me-2" placeholder="Search by name, email, or mobile..." value="<?php echo htmlspecialchars($searchQuery); ?>">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-search"></i> Search
                                    </button>
                                    <?php if (!empty($searchQuery)): ?>
                                        <a href="manage_users.php" class="btn btn-outline-secondary ms-2">
                                            <i class="fas fa-times"></i> Clear
                                        </a>
                                    <?php endif; ?>
                                    
                                    <!-- Export Button -->
                                    <a href="?action=export<?php echo !empty($searchQuery) ? '&search=' . urlencode($searchQuery) : ''; ?>" class="btn btn-success ms-2 export-btn">
                                        <i class="fas fa-download me-1"></i> Export CSV
                                    </a>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Stats Cards -->
                <div class="row mb-4">
                    <div class="col-md-4">
                        <div class="card stat-card border-0 bg-primary text-white">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <h5 class="card-title">Total Users</h5>
                                        <h2><?php echo $totalUsers; ?></h2>
                                    </div>
                                    <div class="stat-icon">
                                        <i class="fas fa-users"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card stat-card border-0 bg-success text-white">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <h5 class="card-title">This Page</h5>
                                        <h2><?php echo count($users); ?></h2>
                                    </div>
                                    <div class="stat-icon">
                                        <i class="fas fa-list"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card stat-card border-0 bg-info text-white">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <h5 class="card-title">Database Status</h5>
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

                <!-- Users Table -->
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <h5>User Management</h5>
                                <span class="badge bg-secondary"><?php echo $totalUsers; ?> users</span>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-striped table-sm">
                                        <thead>
                                            <tr>
                                                <th scope="col">#</th>
                                                <th scope="col">Name</th>
                                                <th scope="col">Email</th>
                                                <th scope="col">Mobile</th>
                                                <th scope="col">Message</th>
                                                <th scope="col">Date</th>
                                                <th scope="col">Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php if (!empty($users)): ?>
                                                <?php foreach ($users as $user): ?>
                                                    <tr>
                                                        <td><?php echo htmlspecialchars($user['id']); ?></td>
                                                        <td><?php echo htmlspecialchars($user['user']); ?></td>
                                                        <td><?php echo htmlspecialchars($user['Email']); ?></td>
                                                        <td><?php echo htmlspecialchars($user['Mobile'] ?? 'N/A'); ?></td>
                                                        <td><?php echo htmlspecialchars(substr($user['message'] ?? 'N/A', 0, 50)) . (strlen($user['message'] ?? '') > 50 ? '...' : ''); ?></td>
                                                        <td><?php echo htmlspecialchars($user['reg_date']); ?></td>
                                                        <td>
                                                            <button class="btn btn-sm btn-outline-primary action-btn" title="View Details" data-bs-toggle="modal" data-bs-target="#viewUserModal<?php echo $user['id']; ?>">
                                                                <i class="fas fa-eye"></i>
                                                            </button>
                                                            <a href="manage_users.php?action=delete&id=<?php echo $user['id']; ?>" class="btn btn-sm btn-outline-danger action-btn" title="Delete" onclick="return confirm('Are you sure you want to delete this user?')">
                                                                <i class="fas fa-trash"></i>
                                                            </a>
                                                        </td>
                                                    </tr>
                                                    
                                                    <!-- User Details Modal -->
                                                    <div class="modal fade" id="viewUserModal<?php echo $user['id']; ?>" tabindex="-1" aria-labelledby="viewUserModalLabel<?php echo $user['id']; ?>" aria-hidden="true">
                                                        <div class="modal-dialog">
                                                            <div class="modal-content">
                                                                <div class="modal-header">
                                                                    <h5 class="modal-title" id="viewUserModalLabel<?php echo $user['id']; ?>">User Details</h5>
                                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                                </div>
                                                                <div class="modal-body">
                                                                    <div class="row">
                                                                        <div class="col-md-6">
                                                                            <p><strong>ID:</strong> <?php echo htmlspecialchars($user['id']); ?></p>
                                                                            <p><strong>Name:</strong> <?php echo htmlspecialchars($user['user']); ?></p>
                                                                            <p><strong>Email:</strong> <?php echo htmlspecialchars($user['Email']); ?></p>
                                                                            <p><strong>Mobile:</strong> <?php echo htmlspecialchars($user['Mobile'] ?? 'N/A'); ?></p>
                                                                        </div>
                                                                        <div class="col-md-6">
                                                                            <p><strong>Date:</strong> <?php echo htmlspecialchars($user['reg_date']); ?></p>
                                                                        </div>
                                                                        <div class="col-12">
                                                                            <p><strong>Message:</strong></p>
                                                                            <p><?php echo htmlspecialchars($user['message'] ?? 'N/A'); ?></p>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="modal-footer">
                                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                <?php endforeach; ?>
                                            <?php else: ?>
                                                <tr>
                                                    <td colspan="7" class="text-center">No users found</td>
                                                </tr>
                                            <?php endif; ?>
                                        </tbody>
                                    </table>
                                </div>
                                
                                <!-- Pagination -->
                                <?php if ($totalPages > 1): ?>
                                    <nav aria-label="Page navigation">
                                        <ul class="pagination justify-content-center">
                                            <?php if ($page > 1): ?>
                                                <li class="page-item">
                                                    <a class="page-link" href="?page=<?php echo $page - 1; ?><?php echo !empty($searchQuery) ? '&search=' . urlencode($searchQuery) : ''; ?>" aria-label="Previous">
                                                        <span aria-hidden="true">&laquo;</span>
                                                    </a>
                                                </li>
                                            <?php endif; ?>
                                            
                                            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                                                <li class="page-item <?php echo $i == $page ? 'active' : ''; ?>">
                                                    <a class="page-link" href="?page=<?php echo $i; ?><?php echo !empty($searchQuery) ? '&search=' . urlencode($searchQuery) : ''; ?>"><?php echo $i; ?></a>
                                                </li>
                                            <?php endfor; ?>
                                            
                                            <?php if ($page < $totalPages): ?>
                                                <li class="page-item">
                                                    <a class="page-link" href="?page=<?php echo $page + 1; ?><?php echo !empty($searchQuery) ? '&search=' . urlencode($searchQuery) : ''; ?>" aria-label="Next">
                                                        <span aria-hidden="true">&raquo;</span>
                                                    </a>
                                                </li>
                                            <?php endif; ?>
                                        </ul>
                                    </nav>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php
// Close connection if it exists
if ($con !== null) {
    mysqli_close($con);
}
?>