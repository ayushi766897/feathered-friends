session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Our Birds - Feathered Friends Bird Sanctuary</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Playfair+Display:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #FF6B6B; /* Coral Red */
            --primary-dark: #FF5252; /* Darker Coral */
            --secondary: #4ECDC4; /* Turquoise */
            --accent: #FFD166; /* Yellow */
            --light: #F7FFF7; /* Off-white */
            --dark: #1A535C; /* Dark Teal */
            --text: #2B2D42; /* Dark Blue-Gray */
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
        
        .hero-section {
            background: linear-gradient(rgba(26, 83, 92, 0.7), rgba(26, 83, 92, 0.8)), url('https://images.unsplash.com/photo-1551085254-e96b210db58a?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2080&q=80');
            background-size: cover;
            background-position: center;
            height: 60vh;
            display: flex;
            align-items: center;
            color: white;
        }
        
        .section-title {
            position: relative;
            margin-bottom: 60px;
            font-weight: 800;
            color: var(--dark);
            text-align: center;
            font-size: 2.5rem;
        }
        
        .section-title::after {
            content: '';
            position: absolute;
            width: 120px;
            height: 6px;
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            bottom: -20px;
            left: 50%;
            transform: translateX(-50%);
            border-radius: 10px;
            box-shadow: 0 3px 10px rgba(255, 107, 107, 0.3);
        }
        
        .section-title::before {
            content: '';
            position: absolute;
            width: 20px;
            height: 20px;
            background: var(--primary);
            bottom: -27px;
            left: 50%;
            transform: translateX(-50%) rotate(45deg);
            border-radius: 3px;
        }
        
        .bird-card {
            border: none;
            border-radius: 20px;
            overflow: hidden;
            transition: all 0.4s ease;
            box-shadow: 0 15px 35px rgba(0,0,0,0.1);
            height: 100%;
            opacity: 0;
            transform: translateY(20px);
            background: linear-gradient(to bottom, #ffffff, #f8f9fa);
            position: relative;
        }
        
        .bird-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 5px;
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
        }
        
        .bird-card.visible {
            opacity: 1;
            transform: translateY(0);
        }
        
        .bird-card:hover {
            transform: translateY(-15px);
            box-shadow: 0 25px 50px rgba(0,0,0,0.2);
        }
        
        .bird-img {
            height: 280px;
            object-fit: cover;
            transition: all 0.5s ease;
            border-bottom: 3px solid var(--primary);
        }
        
        .bird-card:hover .bird-img {
            transform: scale(1.05);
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
            box-shadow: 0 8px 25px rgba(255, 107, 107, 0.5);
            color: white;
        }
        
        .card-body {
            padding: 25px !important;
        }
        
        .card-title {
            font-size: 1.4rem;
            margin-bottom: 10px;
            color: var(--dark);
        }
        
        .badge-custom {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            border-radius: 50px;
            padding: 6px 18px;
            font-weight: 600;
            font-size: 0.85rem;
        }
        
        .btn-group .btn {
            border-radius: 50px !important;
            margin: 0 2px;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        
        .btn-group .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        
        .btn-outline-primary {
            border-color: var(--primary);
            color: var(--primary);
        }
        
        .btn-outline-primary:hover {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            border-color: var(--primary-dark);
            color: white;
        }
        
        .category-filter {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(10px);
            border-radius: 50px;
            padding: 8px 20px;
        }
        
        .filter-btn {
            border-radius: 50px;
            padding: 8px 20px;
            margin: 5px;
            transition: all 0.3s ease;
        }
        
        .filter-btn.active {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            color: white;
            border: none;
        }
        
        .footer {
            background: linear-gradient(135deg, var(--dark), #0d3b42);
            color: white;
            padding: 80px 0 30px;
        }
        
        .badge-custom {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            border-radius: 50px;
            padding: 5px 15px;
            font-weight: 500;
        }
        
        .search-box {
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            border-radius: 50px;
            overflow: hidden;
        }
        
        .search-box input {
            border: none;
            padding: 15px 20px;
        }
        
        .search-box button {
            border-radius: 50px;
            padding: 10px 25px;
        }
        
        /* Bird Details Modal */
        .modal-content {
            border-radius: 20px;
            overflow: hidden;
        }
        
        .modal-img {
            height: 300px;
            object-fit: cover;
        }
        
        /* Loading Spinner */
        .spinner {
            width: 40px;
            height: 40px;
            border: 4px solid rgba(255, 255, 255, 0.3);
            border-radius: 50%;
            border-top-color: var(--primary);
            animation: spin 1s ease-in-out infinite;
            margin: 20px auto;
        }
        
        @keyframes spin {
            to { transform: rotate(360deg); }
        }
        
        /* Comparison Feature */
        .comparison-container {
            background: white;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            padding: 20px;
            margin-top: 30px;
        }
        
        .comparison-card {
            border: 2px solid #e9ecef;
            border-radius: 10px;
            padding: 15px;
            transition: all 0.3s ease;
        }
        
        .comparison-card.selected {
            border-color: var(--primary);
            background-color: rgba(255, 107, 107, 0.05);
        }
        
        .compare-btn {
            background: linear-gradient(135deg, var(--secondary), #1A535C);
            border: none;
            border-radius: 50px;
            padding: 10px 20px;
            font-weight: 600;
            color: white;
        }
        
        .compare-btn:disabled {
            background: #cccccc;
        }
        
        /* Sort Options */
        .sort-options {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(10px);
            border-radius: 50px;
            padding: 8px 20px;
        }
        
        /* Bird Stats */
        .bird-stats {
            display: flex;
            justify-content: space-around;
            margin: 15px 0;
            padding: 10px;
            background: rgba(78, 205, 196, 0.1);
            border-radius: 10px;
        }
        
        .stat-item {
            text-align: center;
        }
        
        .stat-value {
            font-weight: 700;
            font-size: 1.2rem;
            color: var(--primary);
        }
        
        /* Gallery Items */
        .gallery-item {
            transition: all 0.3s ease;
            border-radius: 15px;
            overflow: hidden;
            opacity: 0;
            transform: translateY(20px);
            position: relative;
            height: 100%;
        }
        
        .gallery-item.visible {
            opacity: 1;
            transform: translateY(0);
        }
        
        .gallery-item:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(0,0,0,0.15);
        }
        
        .gallery-img {
            height: 250px;
            object-fit: cover;
            transition: all 0.5s ease;
        }
        
        .gallery-item:hover .gallery-img {
            transform: scale(1.05);
        }
        
        .gallery-overlay {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            background: linear-gradient(to top, rgba(26, 83, 92, 0.9), transparent);
            color: white;
            padding: 20px;
            transform: translateY(100%);
            transition: transform 0.3s ease;
        }
        
        .gallery-item:hover .gallery-overlay {
            transform: translateY(0);
        }
        
        /* Responsive */
        @media (max-width: 992px) {
            .hero-title {
                font-size: 2.8rem;
            }
        }
        
        @media (max-width: 768px) {
            .hero-title {
                font-size: 2.2rem;
            }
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
                        <a class="nav-link active" href="birds.html">Birds</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="index.php#gallery">Gallery</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="services.html">Services</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="index.php#contact">Contact</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="health_tracker.php">Health Tracker</a>
                    </li>
                </ul>
                <div class="ms-3">
                    <?php if (isset($_SESSION['user_logged_in']) && $_SESSION['user_logged_in'] === true): ?>
                        <div class="dropdown">
                            <button class="btn btn-outline-primary dropdown-toggle" type="button" id="userDropdown" data-bs-toggle="dropdown">
                                <i class="fas fa-user me-1"></i><?php echo htmlspecialchars($_SESSION['username']); ?>
                            </button>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="wishlist.php">My Wishlist <span class="badge bg-primary" id="wishlist-count">0</span></a></li>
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

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <div class="row">
                <div class="col-12 text-center">
                    <h1 class="display-3 fw-bold mb-4">Our Bird Collection</h1>
                    <p class="lead mb-5">Discover our diverse collection of beautiful and healthy birds</p>
                    <div class="d-flex justify-content-center gap-3">
                        <a href="#birds" class="btn btn-light btn-lg px-4 py-3 rounded-pill">
                            <i class="fas fa-binoculars me-2"></i>Explore Birds
                        </a>
                        <a href="#contact" class="btn btn-outline-light btn-lg px-4 py-3 rounded-pill">
                            <i class="fas fa-phone-alt me-2"></i>Contact Us
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Search, Filter and Sort Section -->
    <section class="py-5 bg-gradient" style="background: linear-gradient(135deg, #f8f9fa, #e9ecef);">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="text-center mb-5">
                        <h2 class="display-5 fw-bold mb-3">Find Your Perfect Feathered Companion</h2>
                        <p class="lead text-muted">Search, filter, and compare our beautiful birds to find the one that's right for you</p>
                    </div>
                    
                    <!-- Search Box -->
                    <div class="search-box mb-4 shadow-lg">
                        <div class="input-group">
                            <span class="input-group-text bg-white border-0">
                                <i class="fas fa-search text-primary"></i>
                            </span>
                            <input type="text" id="searchInput" class="form-control border-0 py-3" placeholder="Search birds by name, type, or characteristics...">
                            <button class="btn btn-primary-custom px-4" type="button" id="searchBtn">
                                <i class="fas fa-search me-2"></i>Search
                            </button>
                        </div>
                    </div>
                    
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                        <!-- Category Filter -->
                        <div class="category-filter shadow">
                            <button class="btn btn-sm filter-btn active" data-category="all">All Birds</button>
                            <button class="btn btn-sm filter-btn" data-category="parrot">Parrots</button>
                            <button class="btn btn-sm filter-btn" data-category="songbird">Songbirds</button>
                            <button class="btn btn-sm filter-btn" data-category="waterfowl">Waterfowl</button>
                            <button class="btn btn-sm filter-btn" data-category="exotic">Exotic</button>
                            <button class="btn btn-sm filter-btn" data-category="rare">Rare Species</button>
                        </div>
                        
                        <!-- Sort Options -->
                        <div class="sort-options shadow">
                            <select id="sortSelect" class="form-select form-select-sm border-0">
                                <option value="name">Sort by Name</option>
                                <option value="price-low">Price: Low to High</option>
                                <option value="price-high">Price: High to Low</option>
                                <option value="rating">Rating</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Birds Section -->
    <section class="section-padding">
        <div class="container">
            <h2 class="section-title">Featured Birds</h2>
            
            <div class="row" id="birdsContainer">
                <!-- Bird cards will be dynamically loaded here -->
                <div class="col-12 text-center" id="loadingSpinner">
                    <div class="spinner"></div>
                    <p>Loading birds...</p>
                </div>
            </div>
            
            <div class="row mt-5">
                <div class="col-12 text-center">
                    <button class="btn btn-primary-custom btn-lg" id="loadMoreBtn">
                        <i class="fas fa-sync-alt me-2"></i>Load More Birds
                    </button>
                </div>
            </div>
        </div>
    </section>

    <!-- Bird Comparison Section -->
    <section class="section-padding bg-light">
        <div class="container">
            <h2 class="section-title">Compare Birds</h2>
            <p class="text-center mb-4 lead">Select up to 3 birds to compare their characteristics</p>
            
            <div class="comparison-container shadow-lg">
                <div class="row" id="comparisonArea">
                    <div class="col-12 text-center py-5">
                        <i class="fas fa-balance-scale fa-3x text-muted mb-3"></i>
                        <h4>Select Birds to Compare</h4>
                        <p class="text-muted">Click the checkbox on bird cards to add them to comparison</p>
                    </div>
                </div>
                
                <div class="text-center mt-4">
                    <button class="btn compare-btn btn-lg px-5 py-3 rounded-pill" id="compareBtn" disabled>
                        <i class="fas fa-balance-scale me-2"></i>Compare Selected Birds
                    </button>
                </div>
            </div>
        </div>
    </section>

    <!-- Bird Details Modal -->
    <div class="modal fade" id="birdDetailsModal" tabindex="-1" aria-labelledby="birdDetailsModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="birdDetailsModalLabel">Bird Details</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <img src="" class="img-fluid modal-img" id="modalBirdImage" alt="Bird Image">
                        </div>
                        <div class="col-md-6">
                            <h3 id="modalBirdName"></h3>
                            <p class="text-primary" id="modalBirdCategory"></p>
                            <h4 class="text-success" id="modalBirdPrice"></h4>
                            
                            <!-- Bird Stats -->
                            <div class="bird-stats">
                                <div class="stat-item">
                                    <div class="stat-value" id="modalBirdLifespan">N/A</div>
                                    <div>Lifespan</div>
                                </div>
                                <div class="stat-item">
                                    <div class="stat-value" id="modalBirdSize">N/A</div>
                                    <div>Size</div>
                                </div>
                                <div class="stat-item">
                                    <div class="stat-value" id="modalBirdNoise">N/A</div>
                                    <div>Noise Level</div>
                                </div>
                            </div>
                            
                            <div class="mt-3">
                                <h5>Characteristics:</h5>
                                <ul id="modalBirdCharacteristics"></ul>
                            </div>
                            
                            <div class="mt-3">
                                <h5>Care Requirements:</h5>
                                <ul id="modalBirdCare"></ul>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row mt-4">
                        <div class="col-12">
                            <h5>Description:</h5>
                            <p id="modalBirdDescription"></p>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <a href="index.php#contact" class="btn btn-primary-custom">Inquire About This Bird</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Bird Care Tips -->
    <section class="section-padding bg-gradient" style="background: linear-gradient(135deg, #e9f7fe, #d1f0f9);">
        <div class="container">
            <h2 class="section-title">Bird Care Tips</h2>
            <p class="text-center mb-5 lead">Essential guidance for keeping your feathered friends healthy and happy</p>
            
            <div class="row">
                <div class="col-md-4 mb-4">
                    <div class="card border-0 shadow-sm h-100 rounded-3">
                        <div class="card-body text-center p-4">
                            <div class="mb-4">
                                <div class="d-inline-block p-3 rounded-circle bg-primary bg-opacity-10">
                                    <i class="fas fa-utensils text-primary fa-2x"></i>
                                </div>
                            </div>
                            <h4 class="card-title fw-bold">Proper Nutrition</h4>
                            <p class="card-text">Learn about the specific dietary needs of different bird species to keep them healthy and vibrant.</p>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-4 mb-4">
                    <div class="card border-0 shadow-sm h-100 rounded-3">
                        <div class="card-body text-center p-4">
                            <div class="mb-4">
                                <div class="d-inline-block p-3 rounded-circle bg-success bg-opacity-10">
                                    <i class="fas fa-home text-success fa-2x"></i>
                                </div>
                            </div>
                            <h4 class="card-title fw-bold">Habitat Setup</h4>
                            <p class="card-text">Tips for creating the perfect environment for your feathered friend, including cage size and enrichment.</p>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-4 mb-4">
                    <div class="card border-0 shadow-sm h-100 rounded-3">
                        <div class="card-body text-center p-4">
                            <div class="mb-4">
                                <div class="d-inline-block p-3 rounded-circle bg-info bg-opacity-10">
                                    <i class="fas fa-stethoscope text-info fa-2x"></i>
                                </div>
                            </div>
                            <h4 class="card-title fw-bold">Health Monitoring</h4>
                            <p class="card-text">Recognize signs of illness and when to seek professional veterinary care for your bird.</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="text-center mt-5">
                <a href="services.html" class="btn btn-primary-custom btn-lg px-5 py-3 rounded-pill">
                    <i class="fas fa-book-reader me-2"></i>Learn More About Bird Care
                </a>
            </div>
        </div>
    </section>

    <!-- Beautiful Bird Gallery -->
    <section class="section-padding">
        <div class="container">
            <h2 class="section-title">Beautiful Bird Gallery</h2>
            <p class="text-center mb-5 lead">A stunning collection of our most beautiful birds and facilities</p>
            
            <div class="row">
                <!-- Added cc2.jpg -->
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="gallery-item card border-0 shadow-lg rounded-3 overflow-hidden">
                        <img src="image/cc2.jpg" class="gallery-img card-img-top" alt="Tropical Birds">
                        <div class="gallery-overlay d-flex flex-column justify-content-end p-4">
                            <h5 class="text-white fw-bold">Tropical Bird Paradise</h5>
                            <p class="text-white mb-0">Exotic species thriving in our climate-controlled environment</p>
                        </div>
                    </div>
                </div>
                
                <!-- Added cc3.jpg -->
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="gallery-item card border-0 shadow-lg rounded-3 overflow-hidden">
                        <img src="image/cc3.jpg" class="gallery-img card-img-top" alt="Bird Care">
                        <div class="gallery-overlay d-flex flex-column justify-content-end p-4">
                            <h5 class="text-white fw-bold">Expert Bird Care</h5>
                            <p class="text-white mb-0">Our specialists providing personalized attention to each bird</p>
                        </div>
                    </div>
                </div>
                
                <!-- Added ccc.jpg -->
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="gallery-item card border-0 shadow-lg rounded-3 overflow-hidden">
                        <img src="image/ccc.jpg" class="gallery-img card-img-top" alt="Colorful Birds">
                        <div class="gallery-overlay d-flex flex-column justify-content-end p-4">
                            <h5 class="text-white fw-bold">Rainbow of Feathers</h5>
                            <p class="text-white mb-0">A stunning collection of birds with vibrant coloration</p>
                        </div>
                    </div>
                </div>
                
                <!-- Added c112.jpg -->
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="gallery-item card border-0 shadow-lg rounded-3 overflow-hidden">
                        <img src="image/c112.jpg" class="gallery-img card-img-top" alt="Bird Sanctuary">
                        <div class="gallery-overlay d-flex flex-column justify-content-end p-4">
                            <h5 class="text-white fw-bold">Pristine Sanctuary</h5>
                            <p class="text-white mb-0">Our award-winning facilities designed for bird wellness</p>
                        </div>
                    </div>
                </div>
                
                <!-- Added cc7.jpg -->
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="gallery-item card border-0 shadow-lg rounded-3 overflow-hidden">
                        <img src="image/cc7.jpg" class="gallery-img card-img-top" alt="Bird Breeding">
                        <div class="gallery-overlay d-flex flex-column justify-content-end p-4">
                            <h5 class="text-white fw-bold">Breeding Excellence</h5>
                            <p class="text-white mb-0">Our successful breeding programs for rare species</p>
                        </div>
                    </div>
                </div>
                
                <!-- Added cc22.jpg -->
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="gallery-item card border-0 shadow-lg rounded-3 overflow-hidden">
                        <img src="image/cc22.jpg" class="gallery-img card-img-top" alt="Waterfowl">
                        <div class="gallery-overlay d-flex flex-column justify-content-end p-4">
                            <h5 class="text-white fw-bold">Waterfowl Haven</h5>
                            <p class="text-white mb-0">Specialized care for ducks, geese, and other water birds</p>
                        </div>
                    </div>
                </div>
                
                <!-- Added cc26.jpg -->
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="gallery-item card border-0 shadow-lg rounded-3 overflow-hidden">
                        <img src="image/cc26.jpg" class="gallery-img card-img-top" alt="Small Birds">
                        <div class="gallery-overlay d-flex flex-column justify-content-end p-4">
                            <h5 class="text-white fw-bold">Delicate Songbirds</h5>
                            <p class="text-white mb-0">Beautiful small birds with melodious voices</p>
                        </div>
                    </div>
                </div>
                
                <!-- Added cc6.jpg -->
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="gallery-item card border-0 shadow-lg rounded-3 overflow-hidden">
                        <img src="image/cc6.jpg" class="gallery-img card-img-top" alt="Lovebirds">
                        <div class="gallery-overlay d-flex flex-column justify-content-end p-4">
                            <h5 class="text-white fw-bold">Playful Lovebirds</h5>
                            <p class="text-white mb-0">Small parrots known for their bonding behavior</p>
                        </div>
                    </div>
                </div>
                
                <!-- Added cc4.jpg -->
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="gallery-item card border-0 shadow-lg rounded-3 overflow-hidden">
                        <img src="image/cc4.jpg" class="gallery-img card-img-top" alt="Bird Species">
                        <div class="gallery-overlay d-flex flex-column justify-content-end p-4">
                            <h5 class="text-white fw-bold">Diverse Bird Species</h5>
                            <p class="text-white mb-0">Collection of various bird species in our sanctuary</p>
                        </div>
                    </div>
                </div>
                
                <!-- Added cc12.jpg -->
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="gallery-item card border-0 shadow-lg rounded-3 overflow-hidden">
                        <img src="image/cc12.jpg" class="gallery-img card-img-top" alt="Cockatoo">
                        <div class="gallery-overlay d-flex flex-column justify-content-end p-4">
                            <h5 class="text-white fw-bold">Majestic Cockatoos</h5>
                            <p class="text-white mb-0">Intelligent birds with distinctive crests and personalities</p>
                        </div>
                    </div>
                </div>
                
                <!-- Added cc44.jpg -->
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="gallery-item card border-0 shadow-lg rounded-3 overflow-hidden">
                        <img src="image/cc44.jpg" class="gallery-img card-img-top" alt="Canary">
                        <div class="gallery-overlay d-flex flex-column justify-content-end p-4">
                            <h5 class="text-white fw-bold">Golden Canaries</h5>
                            <p class="text-white mb-0">Bright yellow birds known for their beautiful songs</p>
                        </div>
                    </div>
                </div>
                
                <!-- Added cc9.jpg -->
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="gallery-item card border-0 shadow-lg rounded-3 overflow-hidden">
                        <img src="image/cc9.jpg" class="gallery-img card-img-top" alt="Bird Sanctuary">
                        <div class="gallery-overlay d-flex flex-column justify-content-end p-4">
                            <h5 class="text-white fw-bold">Sanctuary Excellence</h5>
                            <p class="text-white mb-0">Our award-winning facilities designed for bird wellness</p>
                        </div>
                    </div>
                </div>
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
                        <a href="#" class="text-white me-3"><i class="fab fa-facebook-f fa-lg"></i></a>
                        <a href="#" class="text-white me-3"><i class="fab fa-twitter fa-lg"></i></a>
                        <a href="#" class="text-white me-3"><i class="fab fa-instagram fa-lg"></i></a>
                        <a href="#" class="text-white me-3"><i class="fab fa-youtube fa-lg"></i></a>
                        <a href="#" class="text-white"><i class="fab fa-pinterest fa-lg"></i></a>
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
        // Update wishlist count on page load
        document.addEventListener('DOMContentLoaded', function() {
            // Check if user is logged in by looking for the wishlist count element
            const wishlistCountElement = document.getElementById('wishlist-count');
            
            if (wishlistCountElement) {
                fetch('get_wishlist_count.php')
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            wishlistCountElement.textContent = data.count;
                        }
                    })
                    .catch(error => {
                        console.error('Error fetching wishlist count:', error);
                    });
            }
        });
    </script>
</body>
</html>