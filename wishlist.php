<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['user_logged_in']) || $_SESSION['user_logged_in'] !== true) {
    // Store intended URL for redirect after login
    $_SESSION['intended_url'] = 'wishlist.php';
    header('Location: login.php');
    exit();
}

// Include database configuration
require_once 'config/db.php';

// Get database connection
$con = getDBConnection();

// Initialize variables
$wishlistItems = [];
$error = '';
$success = '';

// Handle item removal
if (isset($_GET['action']) && $_GET['action'] === 'remove' && isset($_GET['id'])) {
    $wishlistId = (int)$_GET['id'];
    $userId = $_SESSION['user_id'];
    
    if ($con !== null) {
        $stmt = $con->prepare("DELETE FROM wishlist WHERE id = ? AND user_id = ?");
        $stmt->bind_param("ii", $wishlistId, $userId);
        
        if ($stmt->execute()) {
            $success = "Item removed from wishlist successfully.";
        } else {
            $error = "Error removing item from wishlist.";
        }
        
        $stmt->close();
    }
}

// Handle clear all items
if (isset($_GET['action']) && $_GET['action'] === 'clear') {
    $userId = $_SESSION['user_id'];
    
    if ($con !== null) {
        $stmt = $con->prepare("DELETE FROM wishlist WHERE user_id = ?");
        $stmt->bind_param("i", $userId);
        
        if ($stmt->execute()) {
            $success = "All items removed from wishlist successfully.";
        } else {
            $error = "Error clearing wishlist.";
        }
        
        $stmt->close();
    }
}

// Fetch wishlist items
if ($con !== null) {
    $stmt = $con->prepare("SELECT id, bird_id, bird_name, bird_image, bird_price, added_date FROM wishlist WHERE user_id = ? ORDER BY added_date DESC");
    $stmt->bind_param("i", $_SESSION['user_id']);
    $stmt->execute();
    $result = $stmt->get_result();
    
    while ($row = $result->fetch_assoc()) {
        $wishlistItems[] = $row;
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
    <title>My Wishlist - Feathered Friends</title>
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
            background-image: radial-gradient(#e0e0e0 1px, transparent 1px);
            background-size: 20px 20px;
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
            box-shadow: 0 4px 15px rgba(255, 107, 107, 0.3);
        }
        
        .btn-primary-custom:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(255, 107, 107, 0.4);
            color: white;
        }
        
        .btn-secondary-custom {
            background: linear-gradient(135deg, var(--secondary), #3db9b1);
            border: none;
            border-radius: 50px;
            padding: 12px 30px;
            font-weight: 600;
            transition: all 0.3s ease;
            color: white;
            box-shadow: 0 4px 15px rgba(78, 205, 196, 0.3);
        }
        
        .btn-secondary-custom:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(78, 205, 196, 0.4);
            color: white;
        }
        
        .wishlist-item {
            border-radius: 15px;
            overflow: hidden;
            transition: all 0.4s ease;
            box-shadow: 0 10px 25px rgba(0,0,0,0.08);
            height: 100%;
            background: white;
            border: none;
        }
        
        .wishlist-item:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.15);
        }
        
        .wishlist-img {
            height: 200px;
            object-fit: cover;
            transition: all 0.5s ease;
            border-bottom: 1px solid rgba(0,0,0,0.05);
        }
        
        .wishlist-item:hover .wishlist-img {
            transform: scale(1.05);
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
        
        .stats-card {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            color: white;
            border-radius: 15px;
            padding: 25px;
            text-align: center;
            box-shadow: 0 10px 25px rgba(255, 107, 107, 0.3);
            transition: all 0.3s ease;
        }
        
        .stats-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(255, 107, 107, 0.4);
        }
        
        .stats-card i {
            font-size: 2.5rem;
            margin-bottom: 15px;
        }
        
        .stats-card .counter {
            font-size: 2.5rem;
            font-weight: 700;
            display: block;
        }
        
        .wishlist-actions {
            background: white;
            border-radius: 15px;
            padding: 20px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            margin-bottom: 30px;
        }
        
        .wishlist-actions .btn {
            margin: 5px;
        }
        
        .empty-wishlist {
            background: white;
            border-radius: 15px;
            padding: 50px 30px;
            text-align: center;
            box-shadow: 0 10px 25px rgba(0,0,0,0.08);
        }
        
        .empty-wishlist i {
            font-size: 5rem;
            color: #e0e0e0;
            margin-bottom: 20px;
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
        
        .footer-links h5 {
            position: relative;
            padding-bottom: 15px;
            margin-bottom: 25px;
        }
        
        .footer-links h5::after {
            content: '';
            position: absolute;
            width: 50px;
            height: 3px;
            background: var(--primary);
            bottom: 0;
            left: 0;
            border-radius: 10px;
        }
        
        .footer-links ul li {
            margin-bottom: 12px;
        }
        
        .footer-links ul li a {
            color: rgba(255,255,255,0.7);
            text-decoration: none;
            transition: all 0.3s ease;
        }
        
        .footer-links ul li a:hover {
            color: white;
            padding-left: 5px;
        }
        
        .price-tag {
            background: linear-gradient(135deg, var(--accent), #ffc44d);
            color: var(--dark);
            padding: 5px 15px;
            border-radius: 20px;
            font-weight: 600;
            display: inline-block;
            margin: 10px 0;
        }
        
        .added-date {
            font-size: 0.85rem;
            color: #6c757d;
            font-style: italic;
        }
        
        .bird-id {
            background: #e9ecef;
            color: #495057;
            padding: 3px 10px;
            border-radius: 10px;
            font-size: 0.8rem;
            display: inline-block;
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
                        <a class="nav-link" href="birds.php">Birds</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="index.php#gallery">Gallery</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="services.html">Services</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="wishlist.php">Wishlist</a>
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

    <!-- Wishlist Section -->
    <section class="section-padding">
        <div class="container">
            <h2 class="section-title display-4 fw-bold">My Professional Wishlist</h2>
            
            <?php if ($error): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-circle me-2"></i><?php echo htmlspecialchars($error); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>
            
            <?php if ($success): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle me-2"></i><?php echo htmlspecialchars($success); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>
            
            <!-- Wishlist Stats -->
            <div class="row mb-4">
                <div class="col-md-4 mb-4">
                    <div class="stats-card">
                        <i class="fas fa-heart"></i>
                        <span class="counter"><?php echo count($wishlistItems); ?></span>
                        <h4>Wishlist Items</h4>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="stats-card">
                        <i class="fas fa-dove"></i>
                        <span class="counter">150+</span>
                        <h4>Bird Species</h4>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="stats-card">
                        <i class="fas fa-shield-alt"></i>
                        <span class="counter">30</span>
                        <h4>Days Guarantee</h4>
                    </div>
                </div>
            </div>
            
            <!-- Wishlist Actions -->
            <?php if (!empty($wishlistItems)): ?>
                <div class="wishlist-actions">
                    <div class="d-flex flex-wrap justify-content-between align-items-center">
                        <h4 class="mb-3 mb-md-0">Manage Your Wishlist</h4>
                        <div>
                            <a href="wishlist.php?action=clear" class="btn btn-outline-danger" onclick="return confirm('Are you sure you want to clear your entire wishlist?')">
                                <i class="fas fa-trash-alt me-2"></i>Clear All
                            </a>
                            <a href="birds.php" class="btn btn-primary-custom">
                                <i class="fas fa-plus me-2"></i>Add More Birds
                            </a>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
            
            <?php if (empty($wishlistItems)): ?>
                <div class="empty-wishlist">
                    <i class="fas fa-heart"></i>
                    <h3>Your Professional Wishlist is Empty</h3>
                    <p class="lead mb-4">Start building your curated collection of beautiful birds!</p>
                    <a href="birds.php" class="btn btn-primary-custom btn-lg">
                        <i class="fas fa-dove me-2"></i>Explore Premium Birds
                    </a>
                </div>
            <?php else: ?>
                <div class="row">
                    <?php foreach ($wishlistItems as $item): ?>
                        <div class="col-lg-4 col-md-6 mb-4">
                            <div class="wishlist-item card h-100">
                                <img src="<?php echo htmlspecialchars($item['bird_image']); ?>" class="wishlist-img card-img-top" alt="<?php echo htmlspecialchars($item['bird_name']); ?>">
                                <div class="card-body d-flex flex-column">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <h5 class="card-title mb-0"><?php echo htmlspecialchars($item['bird_name']); ?></h5>
                                        <span class="bird-id">#<?php echo htmlspecialchars($item['bird_id']); ?></span>
                                    </div>
                                    <div class="price-tag mt-2"><?php echo htmlspecialchars($item['bird_price']); ?></div>
                                    <p class="added-date mb-3"><i class="far fa-calendar-alt me-2"></i>Added on <?php echo date('M j, Y', strtotime($item['added_date'])); ?></p>
                                    <div class="mt-auto d-flex gap-2">
                                        <a href="index.php#contact" class="btn btn-primary-custom btn-sm flex-grow-1">
                                            <i class="fas fa-shopping-cart me-1"></i>Inquire Now
                                        </a>
                                        <a href="wishlist.php?action=remove&id=<?php echo $item['id']; ?>" class="btn btn-outline-danger btn-sm" title="Remove from Wishlist" onclick="return confirm('Are you sure you want to remove this item from your wishlist?')">
                                            <i class="fas fa-times"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
                
                <div class="text-center mt-4">
                    <a href="birds.php" class="btn btn-primary-custom">
                        <i class="fas fa-plus me-2"></i>Add More Birds
                    </a>
                    <a href="wishlist.php?action=clear" class="btn btn-outline-danger ms-2" onclick="return confirm('Are you sure you want to clear your entire wishlist?')">
                        <i class="fas fa-trash-alt me-2"></i>Clear All Items
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <!-- Beautiful Bird Gallery -->
    <section class="section-padding bg-light">
        <div class="container">
            <h2 class="section-title">Discover More Beautiful Birds</h2>
            <p class="text-center mb-5 lead">Explore our stunning collection of birds that might interest you</p>
            
            <div class="row">
                <!-- Added cc2.jpg -->
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="gallery-item">
                        <img src="image/cc2.jpg" class="gallery-img" alt="Tropical Birds">
                        <div class="gallery-overlay">
                            <h5>Tropical Bird Paradise</h5>
                            <p>Exotic species thriving in our climate-controlled environment</p>
                        </div>
                    </div>
                </div>
                
                <!-- Added ccc.jpg -->
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="gallery-item">
                        <img src="image/ccc.jpg" class="gallery-img" alt="Colorful Birds">
                        <div class="gallery-overlay">
                            <h5>Rainbow of Feathers</h5>
                            <p>A stunning collection of birds with vibrant coloration</p>
                        </div>
                    </div>
                </div>
                
                <!-- Added image4.jpg -->
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="gallery-item">
                        <img src="image/image4.jpg" class="gallery-img" alt="Bird Collection">
                        <div class="gallery-overlay">
                            <h5>Diverse Bird Collection</h5>
                            <p>Home to over 150 species of beautiful birds from around the world</p>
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
            </div>
            
            <div class="text-center mt-4">
                <a href="birds.php" class="btn btn-primary-custom btn-lg px-5 py-3 fw-bold" style="border-radius: 50px; box-shadow: 0 5px 20px rgba(255, 107, 107, 0.4);">
                    <i class="fas fa-binoculars me-2"></i>Explore All Birds
                </a>
                <p class="mt-3 text-muted">Discover more beautiful birds to add to your wishlist</p>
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
                        <li class="mb-2"><a href="birds.php" class="text-white text-decoration-none">Birds</a></li>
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
</body>
</html>