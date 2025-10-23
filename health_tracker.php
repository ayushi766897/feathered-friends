<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['user_logged_in']) || $_SESSION['user_logged_in'] !== true) {
    // Store intended URL for redirect after login
    $_SESSION['intended_url'] = 'health_tracker.php';
    header('Location: login.php');
    exit();
}

// Include database configuration
require_once 'config/db.php';

// Get database connection
$con = getDBConnection();

// Initialize variables
$healthRecords = [];
$error = '';
$success = '';

// Handle form submission for adding/updating health records
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $birdName = isset($_POST['bird_name']) ? trim($_POST['bird_name']) : '';
    $birdSpecies = isset($_POST['bird_species']) ? trim($_POST['bird_species']) : '';
    $lastCheckup = isset($_POST['last_checkup']) ? $_POST['last_checkup'] : '';
    $nextCheckup = isset($_POST['next_checkup']) ? $_POST['next_checkup'] : '';
    $weight = isset($_POST['weight']) ? $_POST['weight'] : '';
    $notes = isset($_POST['notes']) ? trim($_POST['notes']) : '';
    $recordId = isset($_POST['record_id']) ? (int)$_POST['record_id'] : 0;
    
    // Validation
    if (empty($birdName)) {
        $error = 'Bird name is required.';
    } else {
        if ($recordId > 0) {
            // Update existing record
            $stmt = $con->prepare("UPDATE bird_health_tracker SET bird_name=?, bird_species=?, last_checkup=?, next_checkup=?, weight=?, notes=? WHERE id=? AND user_id=?");
            $stmt->bind_param("ssssssii", $birdName, $birdSpecies, $lastCheckup, $nextCheckup, $weight, $notes, $recordId, $_SESSION['user_id']);
            
            if ($stmt->execute()) {
                $success = 'Health record updated successfully.';
            } else {
                $error = 'Error updating health record. Please try again.';
            }
            $stmt->close();
        } else {
            // Add new record
            $stmt = $con->prepare("INSERT INTO bird_health_tracker (user_id, bird_name, bird_species, last_checkup, next_checkup, weight, notes) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("issssss", $_SESSION['user_id'], $birdName, $birdSpecies, $lastCheckup, $nextCheckup, $weight, $notes);
            
            if ($stmt->execute()) {
                $success = 'Health record added successfully.';
            } else {
                $error = 'Error adding health record. Please try again.';
            }
            $stmt->close();
        }
    }
}

// Handle record deletion
if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['id'])) {
    $recordId = (int)$_GET['id'];
    
    $stmt = $con->prepare("DELETE FROM bird_health_tracker WHERE id = ? AND user_id = ?");
    $stmt->bind_param("ii", $recordId, $_SESSION['user_id']);
    
    if ($stmt->execute()) {
        $success = "Health record deleted successfully.";
    } else {
        $error = "Error deleting health record.";
    }
    $stmt->close();
}

// Fetch health records
if ($con !== null) {
    $stmt = $con->prepare("SELECT id, bird_name, bird_species, last_checkup, next_checkup, weight, notes, created_at FROM bird_health_tracker WHERE user_id = ? ORDER BY created_at DESC");
    $stmt->bind_param("i", $_SESSION['user_id']);
    $stmt->execute();
    $result = $stmt->get_result();
    
    while ($row = $result->fetch_assoc()) {
        $healthRecords[] = $row;
    }
    
    $stmt->close();
}

// Close connection
if ($con !== null) {
    $con->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bird Health Tracker - Feathered Friends</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Playfair+Display:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #FF6B6B;
            --primary-dark: #FF5252;
            --secondary: #4ECDC4;
            --accent: #FFD166;
            --light: #F7FFF7;
            --dark: #1A535C;
            --text: #2B2D42;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            color: var(--text);
            overflow-x: hidden;
            background-color: #fefefe;
        }
        
        h1, h2, h3, h4, h5, h6 {
            font-family: 'Playfair Display', serif;
            font-weight: 700;
        }
        
        .header {
            background: linear-gradient(135deg, var(--dark), #0d3b42);
            color: white;
            padding: 15px 0;
            font-size: 14px;
        }
        
        .navbar {
            padding: 20px 0;
            background: rgba(255, 255, 255, 0.95) !important;
            backdrop-filter: blur(10px);
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        }
        
        .logo-text {
            font-weight: 800;
            font-size: 28px;
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            letter-spacing: -0.5px;
        }
        
        .btn-primary-custom {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            border: none;
            border-radius: 50px;
            padding: 12px 30px;
            font-weight: 600;
            transition: all 0.3s ease;
            color: white;
        }
        
        .btn-primary-custom:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(255, 107, 107, 0.4);
            color: white;
        }
        
        .health-card {
            border-radius: 15px;
            overflow: hidden;
            transition: all 0.4s ease;
            box-shadow: 0 10px 25px rgba(0,0,0,0.08);
            height: 100%;
        }
        
        .health-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.15);
        }
        
        .section-padding {
            padding: 80px 0;
        }
        
        .section-title {
            position: relative;
            margin-bottom: 60px;
            font-weight: 700;
            color: var(--dark);
            text-align: center;
        }
        
        .section-title::after {
            content: '';
            position: absolute;
            width: 100px;
            height: 5px;
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            bottom: -20px;
            left: 50%;
            transform: translateX(-50%);
            border-radius: 10px;
        }
        
        .form-control, .form-select {
            border-radius: 10px;
            padding: 12px 15px;
        }
        
        .form-control:focus, .form-select:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 0.2rem rgba(255, 107, 107, 0.25);
        }
        
        .footer {
            background: linear-gradient(135deg, var(--dark), #0d3b42);
            color: white;
            padding: 80px 0 30px;
        }
        
        .social-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 45px;
            height: 45px;
            border-radius: 50%;
            background: rgba(255,255,255,0.1);
            color: white;
            margin-right: 12px;
            transition: all 0.3s ease;
            font-size: 18px;
        }
        
        .social-icon:hover {
            background: var(--primary);
            transform: translateY(-5px);
            color: white;
        }
        
        .status-indicator {
            display: inline-block;
            width: 12px;
            height: 12px;
            border-radius: 50%;
            margin-right: 8px;
        }
        
        .status-good {
            background-color: #4CAF50;
        }
        
        .status-warning {
            background-color: #FFC107;
        }
        
        .status-critical {
            background-color: #F44336;
        }
    </style>
</head>
<body>
    <!-- Header -->
    <div class="header">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <div class="header-contact">
                        <span><i class="fas fa-phone"></i> +1 (555) 123-BIRDS</span>
                        <span><i class="fas fa-envelope"></i> info@featheredfriends.com</span>
                        <span><i class="fas fa-map-marker-alt"></i> 123 Aviary Lane, Bird City</span>
                    </div>
                </div>
                <div class="col-md-4 text-md-end">
                    <div class="header-social">
                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-light">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <span class="logo-text">Feathered Friends</span>
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarContent">
                <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="about.html">About</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="birds.html">Birds</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="index.php#gallery">Gallery</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="services.html">Services</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="wishlist.php">Wishlist</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="health_tracker.php">Health Tracker</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="index.php#contact">Contact</a>
                    </li>
                </ul>
                <div class="ms-3">
                    <?php if (isset($_SESSION['user_logged_in']) && $_SESSION['user_logged_in'] === true): ?>
                        <div class="dropdown">
                            <button class="btn btn-outline-primary dropdown-toggle" type="button" id="userDropdown" data-bs-toggle="dropdown">
                                <i class="fas fa-user me-1"></i><?php echo htmlspecialchars($_SESSION['username']); ?>
                            </button>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="wishlist.php">My Wishlist</a></li>
                                <li><a class="dropdown-item" href="health_tracker.php">Health Tracker</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item" href="logout.php">Logout</a></li>
                            </ul>
                        </div>
                    <?php else: ?>
                        <a href="login.php" class="btn btn-primary-custom">Login</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>

    <!-- Health Tracker Section -->
    <section class="section-padding">
        <div class="container">
            <h2 class="section-title display-4 fw-bold">Bird Health Tracker</h2>
            
            <?php if ($error): ?>
                <div class="alert alert-danger">
                    <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>
            
            <?php if ($success): ?>
                <div class="alert alert-success">
                    <?php echo htmlspecialchars($success); ?>
                </div>
            <?php endif; ?>
            
            <!-- Add/Edit Health Record Form -->
            <div class="card mb-5">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="fas fa-plus-circle me-2"></i>Add New Health Record</h5>
                </div>
                <div class="card-body">
                    <form method="POST">
                        <input type="hidden" name="record_id" id="record_id" value="">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="bird_name" class="form-label">Bird Name *</label>
                                <input type="text" class="form-control" id="bird_name" name="bird_name" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="bird_species" class="form-label">Bird Species</label>
                                <input type="text" class="form-control" id="bird_species" name="bird_species">
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="last_checkup" class="form-label">Last Checkup Date</label>
                                <input type="date" class="form-control" id="last_checkup" name="last_checkup">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="next_checkup" class="form-label">Next Checkup Date</label>
                                <input type="date" class="form-control" id="next_checkup" name="next_checkup">
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="weight" class="form-label">Weight (grams)</label>
                                <input type="number" step="0.01" class="form-control" id="weight" name="weight" placeholder="e.g., 150.50">
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="notes" class="form-label">Notes</label>
                            <textarea class="form-control" id="notes" name="notes" rows="3" placeholder="Any additional notes about your bird's health..."></textarea>
                        </div>
                        
                        <div class="d-flex justify-content-between">
                            <button type="submit" class="btn btn-primary-custom">
                                <i class="fas fa-save me-2"></i>Save Record
                            </button>
                            <button type="button" class="btn btn-outline-secondary" id="resetForm">
                                <i class="fas fa-times me-2"></i>Reset
                            </button>
                        </div>
                    </form>
                </div>
            </div>
            
            <!-- Health Records List -->
            <h3 class="mb-4">Your Health Records</h3>
            
            <?php if (empty($healthRecords)): ?>
                <div class="text-center py-5">
                    <i class="fas fa-heartbeat fa-5x text-muted mb-4"></i>
                    <h4>No health records found</h4>
                    <p class="lead">Start tracking your birds' health by adding a new record above.</p>
                </div>
            <?php else: ?>
                <div class="row">
                    <?php foreach ($healthRecords as $record): ?>
                        <?php 
                        // Determine health status based on next checkup date
                        $status = 'good';
                        $statusText = 'Up to date';
                        if (!empty($record['next_checkup'])) {
                            $nextCheckup = new DateTime($record['next_checkup']);
                            $today = new DateTime();
                            $interval = $today->diff($nextCheckup);
                            
                            if ($nextCheckup < $today) {
                                $status = 'critical';
                                $statusText = 'Overdue';
                            } elseif ($interval->days <= 30) {
                                $status = 'warning';
                                $statusText = 'Due soon';
                            }
                        }
                        ?>
                        <div class="col-lg-6 mb-4">
                            <div class="health-card card h-100">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <div>
                                            <h5 class="card-title"><?php echo htmlspecialchars($record['bird_name']); ?></h5>
                                            <?php if (!empty($record['bird_species'])): ?>
                                                <p class="text-muted mb-2"><?php echo htmlspecialchars($record['bird_species']); ?></p>
                                            <?php endif; ?>
                                        </div>
                                        <span class="badge bg-<?php echo ($status === 'good') ? 'success' : (($status === 'warning') ? 'warning' : 'danger'); ?>">
                                            <span class="status-indicator status-<?php echo $status; ?>"></span>
                                            <?php echo $statusText; ?>
                                        </span>
                                    </div>
                                    
                                    <div class="row mt-3">
                                        <div class="col-6">
                                            <small class="text-muted">Last Checkup</small>
                                            <p class="mb-1"><?php echo !empty($record['last_checkup']) ? date('M j, Y', strtotime($record['last_checkup'])) : 'N/A'; ?></p>
                                        </div>
                                        <div class="col-6">
                                            <small class="text-muted">Next Checkup</small>
                                            <p class="mb-1"><?php echo !empty($record['next_checkup']) ? date('M j, Y', strtotime($record['next_checkup'])) : 'N/A'; ?></p>
                                        </div>
                                    </div>
                                    
                                    <?php if (!empty($record['weight'])): ?>
                                        <div class="mt-2">
                                            <small class="text-muted">Weight</small>
                                            <p class="mb-1"><?php echo htmlspecialchars($record['weight']); ?> grams</p>
                                        </div>
                                    <?php endif; ?>
                                    
                                    <?php if (!empty($record['notes'])): ?>
                                        <div class="mt-2">
                                            <small class="text-muted">Notes</small>
                                            <p class="mb-1"><?php echo htmlspecialchars($record['notes']); ?></p>
                                        </div>
                                    <?php endif; ?>
                                    
                                    <div class="mt-3">
                                        <small class="text-muted">Recorded on <?php echo date('M j, Y', strtotime($record['created_at'])); ?></small>
                                    </div>
                                </div>
                                <div class="card-footer bg-white">
                                    <div class="d-flex justify-content-between">
                                        <button class="btn btn-sm btn-outline-primary edit-btn" 
                                                data-id="<?php echo $record['id']; ?>"
                                                data-bird-name="<?php echo htmlspecialchars($record['bird_name']); ?>"
                                                data-bird-species="<?php echo htmlspecialchars($record['bird_species']); ?>"
                                                data-last-checkup="<?php echo $record['last_checkup']; ?>"
                                                data-next-checkup="<?php echo $record['next_checkup']; ?>"
                                                data-weight="<?php echo $record['weight']; ?>"
                                                data-notes="<?php echo htmlspecialchars($record['notes']); ?>">
                                            <i class="fas fa-edit me-1"></i>Edit
                                        </button>
                                        <a href="health_tracker.php?action=delete&id=<?php echo $record['id']; ?>" 
                                           class="btn btn-sm btn-outline-danger" 
                                           onclick="return confirm('Are you sure you want to delete this health record?')">
                                            <i class="fas fa-trash me-1"></i>Delete
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <!-- Beautiful Bird Gallery -->
    <section class="section-padding bg-light">
        <div class="container">
            <h2 class="section-title">Healthy and Happy Birds</h2>
            <p class="text-center mb-5 lead">See how we care for the health and wellbeing of our birds</p>
            
            <div class="row">
                <!-- Added cc3.jpg -->
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="gallery-item">
                        <img src="image/cc3.jpg" class="gallery-img" alt="Bird Care">
                        <div class="gallery-overlay">
                            <h5>Expert Bird Care</h5>
                            <p>Our specialists providing personalized attention to each bird</p>
                        </div>
                    </div>
                </div>
                
                <!-- Added cc9.jpg -->
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="gallery-item">
                        <img src="image/cc9.jpg" class="gallery-img" alt="Bird Sanctuary">
                        <div class="gallery-overlay">
                            <h5>Sanctuary Excellence</h5>
                            <p>Our award-winning facilities designed for bird wellness</p>
                        </div>
                    </div>
                </div>
                
                <!-- Added cc44.jpg -->
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="gallery-item">
                        <img src="image/cc44.jpg" class="gallery-img" alt="Veterinary Care">
                        <div class="gallery-overlay">
                            <h5>Advanced Veterinary Care</h5>
                            <p>State-of-the-art health monitoring and treatment</p>
                        </div>
                    </div>
                </div>
                
                <!-- Added cc12.jpg -->
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="gallery-item">
                        <img src="image/cc12.jpg" class="gallery-img" alt="Cockatoo">
                        <div class="gallery-overlay">
                            <h5>Majestic Cockatoos</h5>
                            <p>Intelligent birds with distinctive crests and personalities</p>
                        </div>
                    </div>
                </div>
                
                <!-- Added cc26.jpg -->
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="gallery-item">
                        <img src="image/cc26.jpg" class="gallery-img" alt="Small Birds">
                        <div class="gallery-overlay">
                            <h5>Delicate Songbirds</h5>
                            <p>Beautiful small birds with melodious voices</p>
                        </div>
                    </div>
                </div>
                
                <!-- Added cc6.jpg -->
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="gallery-item">
                        <img src="image/cc6.jpg" class="gallery-img" alt="Lovebirds">
                        <div class="gallery-overlay">
                            <h5>Playful Lovebirds</h5>
                            <p>Small parrots known for their bonding behavior</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="text-center mt-4">
                <a href="services.html" class="btn btn-primary-custom btn-lg">
                    <i class="fas fa-heartbeat me-2"></i>Learn About Our Services
                </a>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 mb-5 mb-lg-0">
                    <h3 class="logo-text mb-4">Feathered Friends</h3>
                    <p class="mb-4">Connecting bird enthusiasts with beautiful, healthy feathered companions since 2008. We prioritize ethical practices and bird welfare above all.</p>
                    <div class="mt-4">
                        <a href="#" class="social-icon"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="social-icon"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="social-icon"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="social-icon"><i class="fab fa-youtube"></i></a>
                        <a href="#" class="social-icon"><i class="fab fa-pinterest"></i></a>
                    </div>
                </div>
                <div class="col-lg-2 col-md-6 mb-4 mb-md-0">
                    <h5 class="mb-4">Explore</h5>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="index.php" class="text-white text-decoration-none">Home</a></li>
                        <li class="mb-2"><a href="about.html" class="text-white text-decoration-none">About</a></li>
                        <li class="mb-2"><a href="birds.html" class="text-white text-decoration-none">Birds</a></li>
                        <li class="mb-2"><a href="index.php#gallery" class="text-white text-decoration-none">Gallery</a></li>
                        <li class="mb-2"><a href="services.html" class="text-white text-decoration-none">Services</a></li>
                    </ul>
                </div>
                <div class="col-lg-3 col-md-6 mb-4 mb-md-0">
                    <h5 class="mb-4">Bird Categories</h5>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="#" class="text-white text-decoration-none">Parrots</a></li>
                        <li class="mb-2"><a href="#" class="text-white text-decoration-none">Songbirds</a></li>
                        <li class="mb-2"><a href="#" class="text-white text-decoration-none">Waterfowl</a></li>
                        <li class="mb-2"><a href="#" class="text-white text-decoration-none">Exotic Birds</a></li>
                        <li class="mb-2"><a href="#" class="text-white text-decoration-none">Rare Species</a></li>
                    </ul>
                </div>
                <div class="col-lg-3">
                    <h5 class="mb-4">Contact Info</h5>
                    <ul class="list-unstyled">
                        <li class="mb-3">
                            <i class="fas fa-map-marker-alt me-3"></i>
                            <span>123 Aviary Lane, Bird City</span>
                        </li>
                        <li class="mb-3">
                            <i class="fas fa-phone me-3"></i>
                            <span>+1 (555) 123-BIRDS</span>
                        </li>
                        <li class="mb-3">
                            <i class="fas fa-envelope me-3"></i>
                            <span>info@featheredfriends.com</span>
                        </li>
                        <li class="mb-3">
                            <i class="fas fa-clock me-3"></i>
                            <span>Mon-Sat: 9AM - 6PM</span>
                        </li>
                        <!-- Location Information -->
                        <li class="mb-3">
                            <i class="fas fa-location-arrow me-3"></i>
                            <span>Located in the heart of Bird City, easily accessible by public transport</span>
                        </li>
                        <!-- Payment Information -->
                        <li class="mb-3">
                            <i class="fas fa-credit-card me-3"></i>
                            <span>We accept all major credit cards, PayPal, and bank transfers</span>
                        </li>
                    </ul>
                </div>
            </div>
            <hr class="my-5">
            <div class="row align-items-center">
                <div class="col-md-6 text-center text-md-start">
                    <p class="mb-0">© 2023 Feathered Friends Sanctuary. All rights reserved.</p>
                </div>
                <div class="col-md-6 text-center text-md-end">
                    <a href="#" class="text-white text-decoration-none me-3">Privacy Policy</a>
                    <a href="#" class="text-white text-decoration-none">Terms of Service</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Edit button functionality
        document.querySelectorAll('.edit-btn').forEach(button => {
            button.addEventListener('click', function() {
                // Get data attributes
                const id = this.getAttribute('data-id');
                const birdName = this.getAttribute('data-bird-name');
                const birdSpecies = this.getAttribute('data-bird-species');
                const lastCheckup = this.getAttribute('data-last-checkup');
                const nextCheckup = this.getAttribute('data-next-checkup');
                const weight = this.getAttribute('data-weight');
                const notes = this.getAttribute('data-notes');
                
                // Fill form fields
                document.getElementById('record_id').value = id;
                document.getElementById('bird_name').value = birdName;
                document.getElementById('bird_species').value = birdSpecies;
                document.getElementById('last_checkup').value = lastCheckup;
                document.getElementById('next_checkup').value = nextCheckup;
                document.getElementById('weight').value = weight;
                document.getElementById('notes').value = notes;
                
                // Scroll to form
                document.querySelector('.card').scrollIntoView({ behavior: 'smooth' });
            });
        });
        
        // Reset form button
        document.getElementById('resetForm').addEventListener('click', function() {
            document.getElementById('record_id').value = '';
            document.querySelector('form').reset();
        });
    </script>
</body>
</html>