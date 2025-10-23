<!DOCTYPE html>
<?php
session_start();
?>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Feathered Friends - Premium Bird Sanctuary</title>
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
        
        /* Header Styles */
        .header {
            background: linear-gradient(135deg, var(--dark), #0d3b42);
            color: white;
            padding: 15px 0;
            font-size: 14px;
        }
        
        .header-contact {
            display: flex;
            align-items: center;
            gap: 20px;
        }
        
        .header-contact i {
            color: var(--accent);
            margin-right: 5px;
        }
        
        .header-social a {
            color: white;
            margin-left: 15px;
            transition: all 0.3s ease;
        }
        
        .header-social a:hover {
            color: var(--accent);
            transform: translateY(-3px);
        }
        
        /* Navigation */
        .navbar {
            padding: 20px 0;
            background: rgba(255, 255, 255, 0.95) !important;
            backdrop-filter: blur(10px);
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
            transition: all 0.4s ease;
        }
        
        .navbar-scrolled {
            padding: 12px 0;
            background: rgba(255, 255, 255, 0.98) !important;
            box-shadow: 0 8px 25px rgba(0,0,0,0.1);
        }
        
        .logo-container {
            display: flex;
            align-items: center;
        }
        
        .logo-icon {
            font-size: 32px;
            color: var(--primary);
            margin-right: 12px;
            transition: all 0.3s ease;
        }
        
        .logo-text {
            font-weight: 800;
            font-size: 28px;
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            letter-spacing: -0.5px;
        }
        
        .nav-link {
            font-weight: 600;
            margin: 0 8px;
            border-radius: 8px;
            transition: all 0.3s ease;
            position: relative;
            color: var(--dark) !important;
            padding: 8px 16px !important;
        }
        
        .nav-link:hover {
            background-color: rgba(255, 107, 107, 0.1);
            transform: translateY(-2px);
            color: var(--primary) !important;
        }
        
        .nav-link::after {
            content: '';
            position: absolute;
            width: 0;
            height: 3px;
            bottom: 0;
            left: 50%;
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            transition: all 0.3s ease;
            border-radius: 10px;
        }
        
        .nav-link:hover::after {
            width: 80%;
            left: 10%;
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
        
        /* Hero Section */
        .hero-section {
            background: linear-gradient(rgba(26, 83, 92, 0.7), rgba(26, 83, 92, 0.8)), url('https://images.unsplash.com/photo-1551085254-e96b210db58a?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2080&q=80');
            background-size: cover;
            background-position: center;
            height: 80vh;
            display: flex;
            align-items: center;
            color: white;
            position: relative;
            overflow: hidden;
        }
        
        .hero-content {
            max-width: 800px;
            z-index: 2;
        }
        
        .hero-title {
            font-size: 3.5rem;
            font-weight: 800;
            margin-bottom: 1.5rem;
            line-height: 1.1;
            text-shadow: 2px 2px 10px rgba(0,0,0,0.3);
            animation: fadeInUp 1s ease-out;
        }
        
        .hero-subtitle {
            font-size: 1.3rem;
            margin-bottom: 2.5rem;
            font-weight: 400;
            opacity: 0.9;
            animation: fadeInUp 1s ease-out 0.2s both;
        }
        
        /* Section Styling */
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
        
        .section-padding {
            padding: 80px 0;
        }
        
        .bg-light-custom {
            background-color: #f8f9fa;
        }
        
        /* About Section */
        .about-image {
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            transition: all 0.5s ease;
        }
        
        .about-image:hover {
            transform: scale(1.02);
            box-shadow: 0 25px 50px rgba(0,0,0,0.15);
        }
        
        /* Bird Carousel */
        .bird-carousel {
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
        }
        
        .carousel-caption-custom {
            background: rgba(0,0,0,0.6);
            border-radius: 15px;
            padding: 20px;
            bottom: 50px;
        }
        
        /* Bird Cards */
        .bird-card {
            border: none;
            border-radius: 15px;
            overflow: hidden;
            transition: all 0.4s ease;
            box-shadow: 0 10px 25px rgba(0,0,0,0.08);
            height: 100%;
            position: relative;
        }
        
        .bird-card:hover {
            transform: translateY(-15px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.15);
        }
        
        .bird-img {
            height: 250px;
            object-fit: cover;
            transition: all 0.5s ease;
        }
        
        .bird-card:hover .bird-img {
            transform: scale(1.05);
        }
        
        /* Gallery Section */
        .gallery-item {
            position: relative;
            border-radius: 15px;
            overflow: hidden;
            margin-bottom: 30px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.08);
            transition: all 0.4s ease;
            height: 300px;
        }
        
        .gallery-item:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.15);
        }
        
        .gallery-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: all 0.5s ease;
        }
        
        .gallery-item:hover .gallery-img {
            transform: scale(1.1);
        }
        
        .gallery-overlay {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            background: linear-gradient(transparent, rgba(0,0,0,0.7));
            padding: 30px 20px 20px;
            color: white;
            transform: translateY(10px);
            opacity: 0;
            transition: all 0.4s ease;
        }
        
        .gallery-item:hover .gallery-overlay {
            transform: translateY(0);
            opacity: 1;
        }
        
        /* Services Section */
        .service-card {
            transition: all 0.3s ease;
            border-radius: 15px;
            border: none;
            box-shadow: 0 10px 25px rgba(0,0,0,0.08);
        }
        
        .service-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.15);
        }
        
        .service-icon {
            width: 80px;
            height: 80px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            margin: 0 auto 20px;
            font-size: 2rem;
        }
        
        /* Contact Form */
        .contact-card {
            border-radius: 25px;
            overflow: hidden;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            border: none;
        }
        
        .form-control-custom {
            border-radius: 12px;
            padding: 15px 20px;
            border: 1px solid #e0e0e0;
            transition: all 0.3s ease;
            font-size: 16px;
        }
        
        .form-control-custom:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 0.2rem rgba(255, 107, 107, 0.25);
        }
        
        /* Footer */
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
        
        /* Animations */
        .animate-on-scroll {
            opacity: 0;
            transform: translateY(30px);
            transition: all 0.6s ease;
        }
        
        .animate-on-scroll.animated {
            opacity: 1;
            transform: translateY(0);
        }
        
        /* Advanced Animations */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        @keyframes float {
            0% {
                transform: translateY(0) rotate(0deg);
                opacity: 0.1;
            }
            50% {
                transform: translateY(-20px) rotate(10deg);
                opacity: 0.2;
            }
            100% {
                transform: translateY(0) rotate(0deg);
                opacity: 0.1;
            }
        }
        
        @keyframes pulse {
            0% {
                transform: scale(1);
                box-shadow: 0 0 0 0 rgba(255, 107, 107, 0.7);
            }
            70% {
                transform: scale(1.05);
                box-shadow: 0 0 0 10px rgba(255, 107, 107, 0);
            }
            100% {
                transform: scale(1);
                box-shadow: 0 0 0 0 rgba(255, 107, 107, 0);
            }
        }
        
        @keyframes bounce {
            0%, 20%, 50%, 80%, 100% {
                transform: translateY(0);
            }
            40% {
                transform: translateY(-20px);
            }
            60% {
                transform: translateY(-10px);
            }
        }
        
        @keyframes shimmer {
            0% {
                background-position: -1000px 0;
            }
            100% {
                background-position: 1000px 0;
            }
        }
        
        /* Alert styles */
        .alert-custom {
            border-radius: 12px;
            padding: 15px 20px;
            margin-bottom: 20px;
            border: none;
            font-weight: 500;
        }
        
        .alert-success-custom {
            background-color: rgba(78, 205, 196, 0.2);
            color: #0c5460;
            border: 1px solid rgba(78, 205, 196, 0.3);
        }
        
        .alert-danger-custom {
            background-color: rgba(255, 107, 107, 0.2);
            color: #721c24;
            border: 1px solid rgba(255, 107, 107, 0.3);
        }
        
        /* Floating elements */
        .floating-elements {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: 1;
        }
        
        .floating-element {
            position: absolute;
            color: rgba(255, 255, 255, 0.1);
            font-size: 2rem;
            animation: float 15s infinite ease-in-out;
        }
        
        .floating-element-1 {
            top: 20%;
            left: 10%;
            animation-delay: 0s;
        }
        
        .floating-element-2 {
            top: 60%;
            right: 10%;
            animation-delay: 5s;
        }
        
        .floating-element-3 {
            bottom: 20%;
            left: 20%;
            animation-delay: 10s;
        }
        
        /* Scroll Down Indicator */
        .scroll-down {
            position: absolute;
            bottom: 30px;
            left: 50%;
            transform: translateX(-50%);
            display: flex;
            flex-direction: column;
            align-items: center;
        }
        
        .scroll-link {
            display: flex;
            flex-direction: column;
            align-items: center;
            color: white;
            text-decoration: none;
            font-size: 14px;
        }
        
        .mouse {
            width: 30px;
            height: 50px;
            border: 2px solid white;
            border-radius: 20px;
            position: relative;
            animation: scroll 2s infinite;
        }
        
        .mouse::before {
            content: '';
            position: absolute;
            top: 10px;
            left: 50%;
            transform: translateX(-50%);
            width: 6px;
            height: 6px;
            background-color: white;
            border-radius: 50%;
        }
        
        @keyframes scroll {
            0% {
                transform: translateY(0);
                opacity: 1;
            }
            50% {
                transform: translateY(10px);
                opacity: 0.5;
            }
            100% {
                transform: translateY(0);
                opacity: 1;
            }
        }
        
        /* Testimonials */
        .testimonial-card {
            border-radius: 15px;
            border: none;
            box-shadow: 0 10px 25px rgba(0,0,0,0.08);
            transition: all 0.3s ease;
            opacity: 0;
            transform: translateY(20px);
        }
        
        .testimonial-card.animated {
            opacity: 1;
            transform: translateY(0);
        }
        
        .testimonial-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(0,0,0,0.1);
        }
        
        /* Newsletter */
        .newsletter-card {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            border-radius: 15px;
            color: white;
            padding: 40px;
        }
        
        .newsletter-card .form-control {
            border-radius: 50px;
            padding: 12px 20px;
            border: none;
        }
        
        .newsletter-card .btn {
            border-radius: 50px;
            padding: 12px 25px;
            font-weight: 600;
        }
        
        /* Bird Card Animation */
        .bird-card {
            animation: fadeInUp 0.6s ease-out;
        }
        
        .bird-card:nth-child(1) {
            animation-delay: 0.1s;
        }
        
        .bird-card:nth-child(2) {
            animation-delay: 0.2s;
        }
        
        .bird-card:nth-child(3) {
            animation-delay: 0.3s;
        }
        
        /* Stats Counter */
        .counter {
            font-size: 2.5rem;
            font-weight: 700;
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        
        /* Interactive Elements */
        .interactive-element {
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .interactive-element:hover {
            transform: scale(1.05);
        }
        
        /* Shimmer Effect for Premium Content */
        .shimmer-effect {
            background: linear-gradient(to right, #f6f7f8 0%, #edeef1 20%, #f6f7f8 40%, #f6f7f8 100%);
            background-size: 1000px 100%;
            animation: shimmer 2s infinite linear;
        }
        
        /* Responsive */
        @media (max-width: 992px) {
            .hero-title {
                font-size: 2.8rem;
            }
            
            .section-padding {
                padding: 60px 0;
            }
            
            .header-contact {
                justify-content: center;
                margin-bottom: 10px;
            }
        }
        
        @media (max-width: 768px) {
            .hero-title {
                font-size: 2.2rem;
            }
            
            .hero-subtitle {
                font-size: 1.1rem;
            }
            
            .section-padding {
                padding: 40px 0;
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
    <nav class="navbar navbar-expand-lg navbar-light fixed-top">
        <div class="container">
            <a class="navbar-brand logo-container" href="#">
                <div class="logo-icon">
                    <i class="fas fa-dove"></i>
                </div>
                <span class="logo-text">Feathered Friends</span>
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarContent">
                <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link" href="#home">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="about.html">About</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="birds.php">Birds</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#gallery">Gallery</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="services.html">Services</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#testimonials">Testimonials</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#contact">Contact</a>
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

    <!-- Hero Section -->
    <section class="hero-section" id="home">
        <div class="container">
            <div class="hero-content animate-on-scroll">
                <h1 class="hero-title">Discover the World of Beautiful Birds</h1>
                <p class="hero-subtitle">Explore our premium collection of exotic and domestic birds. Learn about their habitats, behaviors, and find your perfect feathered companion.</p>
                <div class="d-flex flex-wrap gap-3">
                    <a href="#birds" class="btn btn-primary-custom btn-lg">Explore Birds</a>
                    <a href="#contact" class="btn btn-outline-light btn-lg">Contact Us</a>
                </div>
                
                <!-- Stats -->
                <div class="row mt-5">
                    <div class="col-md-4 mb-4 mb-md-0">
                        <div class="d-flex align-items-center interactive-element" onclick="animateCounter(this)">
                            <div class="me-3">
                                <i class="fas fa-dove fa-2x text-accent"></i>
                            </div>
                            <div>
                                <h3 class="mb-0 text-white counter" data-target="150">0</h3>
                                <p class="mb-0 text-light">Bird Species</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 mb-4 mb-md-0">
                        <div class="d-flex align-items-center interactive-element" onclick="animateCounter(this)">
                            <div class="me-3">
                                <i class="fas fa-users fa-2x text-accent"></i>
                            </div>
                            <div>
                                <h3 class="mb-0 text-white counter" data-target="5000">0</h3>
                                <p class="mb-0 text-light">Happy Customers</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="d-flex align-items-center interactive-element" onclick="animateCounter(this)">
                            <div class="me-3">
                                <i class="fas fa-award fa-2x text-accent"></i>
                            </div>
                            <div>
                                <h3 class="mb-0 text-white counter" data-target="15">0</h3>
                                <p class="mb-0 text-light">Years Experience</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Floating elements for visual enhancement -->
        <div class="floating-elements">
            <div class="floating-element floating-element-1">
                <i class="fas fa-feather-alt"></i>
            </div>
            <div class="floating-element floating-element-2">
                <i class="fas fa-dove"></i>
            </div>
            <div class="floating-element floating-element-3">
                <i class="fas fa-feather"></i>
            </div>
        </div>
        
        <!-- Scroll Down Indicator -->
        <div class="scroll-down">
            <a href="#about" class="scroll-link">
                <div class="mouse"></div>
            </a>
        </div>
    </section>

    <!-- About Section -->
    <section class="about-section section-padding" id="about">
        <div class="container">
            <h2 class="section-title display-4 fw-bold animate-on-scroll">About Feathered Friends</h2>
            
            <div class="row align-items-center mb-5">
                <div class="col-lg-6 mb-5 mb-lg-0 animate-on-scroll">
                    <div class="about-image position-relative interactive-element">
                        <img src="image/cc22.jpg" alt="White Duck" class="img-fluid">
                        <div class="position-absolute bottom-0 start-0 m-4">
                            <div class="bg-white rounded-pill px-4 py-2 shadow">
                                <i class="fas fa-certificate text-primary me-2"></i>
                                <span class="fw-bold">Certified Avian Specialists</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 animate-on-scroll">
                    <h3 class="fw-bold mb-4">White Duck (White Hansa)</h3>
                    <p class="mb-4">The White Duck is a domestic duck with pure white feathers and orange or yellow beak and legs. They are calm, social, and love swimming. White ducks are used for eggs, meat, and sometimes kept as decorative birds in ponds or farms.</p>
                    <p class="mb-5">At Feathered Friends, we specialize in providing healthy, well-cared-for birds to enthusiasts and families. Our white ducks are raised in spacious, clean environments with proper nutrition and care.</p>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <div class="d-flex align-items-center interactive-element">
                                <i class="fas fa-check-circle text-success me-3 fs-5"></i>
                                <span>Calm and Social Nature</span>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="d-flex align-items-center interactive-element">
                                <i class="fas fa-check-circle text-success me-3 fs-5"></i>
                                <span>Excellent Egg Layers</span>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="d-flex align-items-center interactive-element">
                                <i class="fas fa-check-circle text-success me-3 fs-5"></i>
                                <span>Beautiful Pond Decorations</span>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="d-flex align-items-center interactive-element">
                                <i class="fas fa-check-circle text-success me-3 fs-5"></i>
                                <span>Easy to Care For</span>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Certifications -->
                    <div class="mt-4 p-4 bg-light rounded interactive-element">
                        <h5 class="fw-bold mb-3"><i class="fas fa-award text-primary me-2"></i> Our Certifications</h5>
                        <div class="d-flex flex-wrap gap-3">
                            <div class="text-center interactive-element">
                                <i class="fas fa-feather-alt fa-2x text-primary"></i>
                                <p class="mb-0 mt-2 small">Avian Care Certified</p>
                            </div>
                            <div class="text-center interactive-element">
                                <i class="fas fa-shield-alt fa-2x text-success"></i>
                                <p class="mb-0 mt-2 small">Health Certified</p>
                            </div>
                            <div class="text-center interactive-element">
                                <i class="fas fa-leaf fa-2x text-info"></i>
                                <p class="mb-0 mt-2 small">Eco-Friendly</p>
                            </div>
                        </div>
                    </div>
                    
                    <a href="about.html" class="btn btn-primary-custom mt-4">Learn More About Us</a>
                </div>
            </div>
            
            <!-- Why Choose Us -->
            <div class="row mt-5 animate-on-scroll">
                <div class="col-12">
                    <div class="card border-0 shadow-sm interactive-element">
                        <div class="card-body p-5">
                            <h3 class="text-center fw-bold mb-5">Why Choose Feathered Friends?</h3>
                            <div class="row text-center">
                                <div class="col-md-3 mb-4 mb-md-0">
                                    <div class="mb-3">
                                        <div class="rounded-circle bg-primary bg-opacity-10 d-inline-flex align-items-center justify-content-center interactive-element" style="width: 80px; height: 80px;">
                                            <i class="fas fa-heartbeat fa-2x text-primary"></i>
                                        </div>
                                    </div>
                                    <h5 class="fw-bold">Health Guarantee</h5>
                                    <p class="text-muted">30-day health guarantee on all birds</p>
                                </div>
                                <div class="col-md-3 mb-4 mb-md-0">
                                    <div class="mb-3">
                                        <div class="rounded-circle bg-success bg-opacity-10 d-inline-flex align-items-center justify-content-center interactive-element" style="width: 80px; height: 80px;">
                                            <i class="fas fa-shield-alt fa-2x text-success"></i>
                                        </div>
                                    </div>
                                    <h5 class="fw-bold">Ethical Breeding</h5>
                                    <p class="text-muted">Responsible breeding practices</p>
                                </div>
                                <div class="col-md-3 mb-4 mb-md-0">
                                    <div class="mb-3">
                                        <div class="rounded-circle bg-info bg-opacity-10 d-inline-flex align-items-center justify-content-center interactive-element" style="width: 80px; height: 80px;">
                                            <i class="fas fa-headset fa-2x text-info"></i>
                                        </div>
                                    </div>
                                    <h5 class="fw-bold">Lifetime Support</h5>
                                    <p class="text-muted">Ongoing care advice and support</p>
                                </div>
                                <div class="col-md-3">
                                    <div class="mb-3">
                                        <div class="rounded-circle bg-warning bg-opacity-10 d-inline-flex align-items-center justify-content-center interactive-element" style="width: 80px; height: 80px;">
                                            <i class="fas fa-truck fa-2x text-warning"></i>
                                        </div>
                                    </div>
                                    <h5 class="fw-bold">Safe Delivery</h5>
                                    <p class="text-muted">Stress-free bird transportation</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Birds Section -->
    <section class="section-padding bg-light-custom" id="birds">
        <div class="container">
            <h2 class="section-title display-4 fw-bold animate-on-scroll">Our Bird Collection</h2>
            <p class="text-center mb-5 lead animate-on-scroll">Discover our diverse collection of beautiful and healthy birds.</p>
            
            <div class="row">
                <div class="col-lg-4 col-md-6 mb-4 animate-on-scroll">
                    <div class="bird-card interactive-element">
                        <div class="position-relative">
                            <img src="image/ccc.jpg" class="bird-img" alt="Bird 1">
                            <div class="position-absolute top-0 end-0 m-3">
                                <span class="badge bg-danger">HOT</span>
                            </div>
                            <div class="position-absolute bottom-0 start-0 m-3">
                                <span class="badge bg-success">IN STOCK</span>
                            </div>
                        </div>
                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <h4 class="card-title fw-bold mb-0">Exotic Parrot</h4>
                                <div class="rating">
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="fas fa-star-half-alt text-warning"></i>
                                    <span class="text-muted ms-1">(4.5)</span>
                                </div>
                            </div>
                            <p class="card-text">Colorful and intelligent birds known for their ability to mimic sounds and their vibrant plumage.</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="fw-bold text-primary">₹22,425</span>
                                <div class="btn-group" role="group">
                                    <a href="#contact" class="btn btn-primary-custom btn-sm">Inquire</a>
                                    <button class="btn btn-outline-primary btn-sm" onclick="addToWishlist(1, 'Exotic Parrot', 'image/ccc.jpg', '₹22,425')">
                                        <i class="far fa-heart"></i>
                                    </button>
                                </div>
                            </div>
                            <div class="mt-3">
                                <small class="text-muted"><i class="fas fa-shipping-fast me-1"></i> Free Shipping</small>
                                <small class="text-muted ms-3"><i class="fas fa-shield-alt me-1"></i> 1-Year Health Guarantee</small>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-4 col-md-6 mb-4 animate-on-scroll">
                    <div class="bird-card interactive-element">
                        <div class="position-relative">
                            <img src="image/cc26.jpg" class="bird-img" alt="Bird 2">
                            <div class="position-absolute top-0 end-0 m-3">
                                <span class="badge bg-success">BEST SELLER</span>
                            </div>
                        </div>
                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <h4 class="card-title fw-bold mb-0">Colorful Finch</h4>
                                <div class="rating">
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="far fa-star text-warning"></i>
                                    <span class="text-muted ms-1">(4.0)</span>
                                </div>
                            </div>
                            <p class="card-text">Small, active songbirds with beautiful colors and cheerful chirps, perfect for aviaries.</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="fw-bold text-primary">₹6,675</span>
                                <div class="btn-group" role="group">
                                    <a href="#contact" class="btn btn-primary-custom btn-sm">Inquire</a>
                                    <button class="btn btn-outline-primary btn-sm" onclick="addToWishlist(2, 'Colorful Finch', 'image/cc26.jpg', '₹6,675')">
                                        <i class="far fa-heart"></i>
                                    </button>
                                </div>
                            </div>
                            <div class="mt-3">
                                <small class="text-muted"><i class="fas fa-shipping-fast me-1"></i> Free Shipping</small>
                                <small class="text-muted ms-3"><i class="fas fa-shield-alt me-1"></i> 6-Month Health Guarantee</small>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-4 col-md-6 mb-4 animate-on-scroll">
                    <div class="bird-card interactive-element">
                        <div class="position-relative">
                            <img src="image/cc12.jpg" class="bird-img" alt="Bird 3">
                            <div class="position-absolute top-0 end-0 m-3">
                                <span class="badge bg-info">NEW</span>
                            </div>
                        </div>
                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <h4 class="card-title fw-bold mb-0">Majestic Cockatoo</h4>
                                <div class="rating">
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="fas fa-star text-warning"></i>
                                    <span class="text-muted ms-1">(5.0)</span>
                                </div>
                            </div>
                            <p class="card-text">Stunning white birds with distinctive crests, known for their intelligence and affectionate nature.</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="fw-bold text-primary">₹44,925</span>
                                <div class="btn-group" role="group">
                                    <a href="#contact" class="btn btn-primary-custom btn-sm">Inquire</a>
                                    <button class="btn btn-outline-primary btn-sm" onclick="addToWishlist(3, 'Majestic Cockatoo', 'image/cc12.jpg', '₹44,925')">
                                        <i class="far fa-heart"></i>
                                    </button>
                                </div>
                            </div>
                            <div class="mt-3">
                                <small class="text-muted"><i class="fas fa-shipping-fast me-1"></i> Free Shipping</small>
                                <small class="text-muted ms-3"><i class="fas fa-shield-alt me-1"></i> 2-Year Health Guarantee</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="row mt-4">
                <div class="col-lg-4 col-md-6 mb-4 animate-on-scroll">
                    <div class="bird-card interactive-element">
                        <div class="position-relative">
                            <img src="image/cc6.jpg" class="bird-img" alt="Bird 4">
                        </div>
                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <h4 class="card-title fw-bold mb-0">Tropical Lovebird</h4>
                                <div class="rating">
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="far fa-star text-warning"></i>
                                    <span class="text-muted ms-1">(4.0)</span>
                                </div>
                            </div>
                            <p class="card-text">Small parrots with vibrant colors, known for forming strong bonds with their mates and owners.</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="fw-bold text-primary">₹11,175</span>
                                <div class="btn-group" role="group">
                                    <a href="#contact" class="btn btn-primary-custom btn-sm">Inquire</a>
                                    <button class="btn btn-outline-primary btn-sm" onclick="addToWishlist(4, 'Tropical Lovebird', 'image/cc6.jpg', '₹11,175')">
                                        <i class="far fa-heart"></i>
                                    </button>
                                </div>
                            </div>
                            <div class="mt-3">
                                <small class="text-muted"><i class="fas fa-shipping-fast me-1"></i> Free Shipping</small>
                                <small class="text-muted ms-3"><i class="fas fa-shield-alt me-1"></i> 1-Year Health Guarantee</small>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-4 col-md-6 mb-4 animate-on-scroll">
                    <div class="bird-card interactive-element">
                        <div class="position-relative">
                            <img src="image/cc44.jpg" class="bird-img" alt="Bird 5">
                            <div class="position-absolute top-0 end-0 m-3">
                                <span class="badge bg-warning">LIMITED</span>
                            </div>
                        </div>
                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <h4 class="card-title fw-bold mb-0">Golden Canary</h4>
                                <div class="rating">
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="fas fa-star-half-alt text-warning"></i>
                                    <i class="far fa-star text-warning"></i>
                                    <span class="text-muted ms-1">(3.5)</span>
                                </div>
                            </div>
                            <p class="card-text">Beautiful songbirds prized for their melodious voices and bright yellow plumage.</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="fw-bold text-primary">₹5,925</span>
                                <div class="btn-group" role="group">
                                    <a href="#contact" class="btn btn-primary-custom btn-sm">Inquire</a>
                                    <button class="btn btn-outline-primary btn-sm" onclick="addToWishlist(5, 'Golden Canary', 'image/cc44.jpg', '₹5,925')">
                                        <i class="far fa-heart"></i>
                                    </button>
                                </div>
                            </div>
                            <div class="mt-3">
                                <small class="text-muted"><i class="fas fa-shipping-fast me-1"></i> Free Shipping</small>
                                <small class="text-muted ms-3"><i class="fas fa-shield-alt me-1"></i> 6-Month Health Guarantee</small>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-4 col-md-6 mb-4 animate-on-scroll">
                    <div class="bird-card interactive-element">
                        <div class="position-relative">
                            <img src="image/cc55.avif" class="bird-img" alt="Bird 6">
                            <div class="position-absolute top-0 end-0 m-3">
                                <span class="badge bg-danger">RARE</span>
                            </div>
                        </div>
                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <h4 class="card-title fw-bold mb-0">Rare Macaw</h4>
                                <div class="rating">
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="fas fa-star text-warning"></i>
                                    <span class="text-muted ms-1">(5.0)</span>
                                </div>
                            </div>
                            <p class="card-text">Large, colorful parrots with impressive intelligence and the ability to learn many words and tricks.</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="fw-bold text-primary">₹67,425</span>
                                <div class="btn-group" role="group">
                                    <a href="#contact" class="btn btn-primary-custom btn-sm">Inquire</a>
                                    <button class="btn btn-outline-primary btn-sm" onclick="addToWishlist(6, 'Rare Macaw', 'image/cc55.avif', '₹67,425')">
                                        <i class="far fa-heart"></i>
                                    </button>
                                </div>
                            </div>
                            <div class="mt-3">
                                <small class="text-muted"><i class="fas fa-shipping-fast me-1"></i> Free Shipping</small>
                                <small class="text-muted ms-3"><i class="fas fa-shield-alt me-1"></i> 3-Year Health Guarantee</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Bird Collection CTA -->
            <div class="row mt-5">
                <div class="col-12 text-center">
                    <div class="card border-0 bg-gradient text-white p-5 interactive-element" style="background: linear-gradient(135deg, var(--primary), var(--primary-dark)); border-radius: 20px; box-shadow: 0 10px 30px rgba(255, 107, 107, 0.3);">
                        <div class="mb-4">
                            <i class="fas fa-dove fa-3x"></i>
                        </div>
                        <h3 class="mb-3 display-5 fw-bold">Discover Our Complete Bird Collection</h3>
                        <p class="mb-4 lead">Explore over 150 species of beautiful birds with detailed information, pricing, and care guides</p>
                        <div class="mt-4">
                            <a href="birds.php" class="btn btn-light btn-lg px-5 py-3 fw-bold" style="border-radius: 50px;">
                                <i class="fas fa-binoculars me-2"></i>View All Birds
                            </a>
                        </div>
                        <div class="mt-3">
                            <small class="opacity-75">Find your perfect feathered companion today</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Gallery Section -->
    <section class="section-padding" id="gallery">
        <div class="container">
            <h2 class="section-title display-4 fw-bold animate-on-scroll">Bird Gallery</h2>
            <p class="text-center mb-5 lead animate-on-scroll">A visual showcase of our beautiful feathered friends.</p>
            
            <div class="row">
                <div class="col-lg-4 col-md-6 mb-4 animate-on-scroll">
                    <div class="gallery-item interactive-element">
                        <img src="image/cc9.jpg" class="gallery-img" alt="Gallery 1">
                        <div class="gallery-overlay">
                            <h5>Colorful Parrot</h5>
                            <p>Vibrant feathers and playful personality</p>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-4 col-md-6 mb-4 animate-on-scroll">
                    <div class="gallery-item interactive-element">
                        <img src="image/cc44.jpg" class="gallery-img" alt="Gallery 2">
                        <div class="gallery-overlay">
                            <h5>Golden Canary</h5>
                            <p>Melodious singer with bright plumage</p>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-4 col-md-6 mb-4 animate-on-scroll">
                    <div class="gallery-item interactive-element">
                        <img src="image/cc12.jpg" class="gallery-img" alt="Gallery 3">
                        <div class="gallery-overlay">
                            <h5>White Cockatoo</h5>
                            <p>Intelligent bird with distinctive crest</p>
                        </div>
                    </div>
                </div>
                
                <!-- Added iamge1.jpg -->
                <div class="col-lg-4 col-md-6 mb-4 animate-on-scroll">
                    <div class="gallery-item interactive-element">
                        <img src="image/image1.jpg" class="gallery-img" alt="Bird Sanctuary">
                        <div class="gallery-overlay">
                            <h5>Beautiful Bird Habitat</h5>
                            <p>Our carefully designed habitats ensure birds thrive in natural conditions</p>
                        </div>
                    </div>
                </div>
                
                <!-- Added image4.jpg -->
                <div class="col-lg-4 col-md-6 mb-4 animate-on-scroll">
                    <div class="gallery-item interactive-element">
                        <img src="image/image4.jpg" class="gallery-img" alt="Bird Collection">
                        <div class="gallery-overlay">
                            <h5>Diverse Bird Collection</h5>
                            <p>Home to over 150 species of beautiful birds from around the world</p>
                        </div>
                    </div>
                </div>
                
                <!-- Added cc2.jpg -->
                <div class="col-lg-4 col-md-6 mb-4 animate-on-scroll">
                    <div class="gallery-item interactive-element">
                        <img src="image/cc2.jpg" class="gallery-img" alt="Tropical Birds">
                        <div class="gallery-overlay">
                            <h5>Tropical Bird Paradise</h5>
                            <p>Exotic species thriving in our climate-controlled environment</p>
                        </div>
                    </div>
                </div>
                
                <!-- Added cc3.jpg -->
                <div class="col-lg-4 col-md-6 mb-4 animate-on-scroll">
                    <div class="gallery-item interactive-element">
                        <img src="image/cc3.jpg" class="gallery-img" alt="Bird Care">
                        <div class="gallery-overlay">
                            <h5>Expert Bird Care</h5>
                            <p>Our specialists providing personalized attention to each bird</p>
                        </div>
                    </div>
                </div>
                
                <!-- Added ccc.jpg -->
                <div class="col-lg-4 col-md-6 mb-4 animate-on-scroll">
                    <div class="gallery-item interactive-element">
                        <img src="image/ccc.jpg" class="gallery-img" alt="Colorful Birds">
                        <div class="gallery-overlay">
                            <h5>Rainbow of Feathers</h5>
                            <p>A stunning collection of birds with vibrant coloration</p>
                        </div>
                    </div>
                </div>
                
                <!-- Added cc26.jpg -->
                <div class="col-lg-4 col-md-6 mb-4 animate-on-scroll">
                    <div class="gallery-item interactive-element">
                        <img src="image/cc26.jpg" class="gallery-img" alt="Small Birds">
                        <div class="gallery-overlay">
                            <h5>Delicate Songbirds</h5>
                            <p>Beautiful small birds with melodious voices</p>
                        </div>
                    </div>
                </div>
                
                <!-- Added cc6.jpg -->
                <div class="col-lg-4 col-md-6 mb-4 animate-on-scroll">
                    <div class="gallery-item interactive-element">
                        <img src="image/cc6.jpg" class="gallery-img" alt="Lovebirds">
                        <div class="gallery-overlay">
                            <h5>Playful Lovebirds</h5>
                            <p>Small parrots known for their bonding behavior</p>
                        </div>
                    </div>
                </div>
                
                <!-- Added cc55.avif -->
                <div class="col-lg-4 col-md-6 mb-4 animate-on-scroll">
                    <div class="gallery-item interactive-element">
                        <img src="image/cc55.avif" class="gallery-img" alt="Exotic Macaw">
                        <div class="gallery-overlay">
                            <h5>Exotic Macaw</h5>
                            <p>Brilliantly colored large parrot species</p>
                        </div>
                    </div>
                </div>
                
                <!-- Added cc7.jpg -->
                <div class="col-lg-4 col-md-6 mb-4 animate-on-scroll">
                    <div class="gallery-item interactive-element">
                        <img src="image/cc7.jpg" class="gallery-img" alt="Bird Breeding">
                        <div class="gallery-overlay">
                            <h5>Breeding Excellence</h5>
                            <p>Our successful breeding programs for rare species</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section class="section-padding bg-light-custom" id="services">
        <div class="container">
            <h2 class="section-title display-4 fw-bold animate-on-scroll">Our Premium Services</h2>
            <p class="text-center mb-5 lead animate-on-scroll">We offer comprehensive services for bird enthusiasts with unmatched quality.</p>
            
            <div class="row">
                <div class="col-lg-3 col-md-6 mb-4 animate-on-scroll">
                    <div class="card border-0 shadow-sm h-100 service-card interactive-element">
                        <div class="card-body text-center p-4">
                            <div class="mb-4">
                                <div class="service-icon bg-primary bg-opacity-10 rounded-circle p-3 d-inline-block">
                                    <i class="fas fa-dove fa-2x text-primary"></i>
                                </div>
                            </div>
                            <h4 class="card-title fw-bold">Bird Adoption</h4>
                            <p class="card-text">Find your perfect feathered companion from our carefully selected collection of healthy birds.</p>
                            <a href="services.html" class="btn btn-link p-0 text-primary fw-bold text-decoration-none">Learn More <i class="fas fa-arrow-right ms-1"></i></a>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-3 col-md-6 mb-4 animate-on-scroll">
                    <div class="card border-0 shadow-sm h-100 service-card interactive-element">
                        <div class="card-body text-center p-4">
                            <div class="mb-4">
                                <div class="service-icon bg-success bg-opacity-10 rounded-circle p-3 d-inline-block">
                                    <i class="fas fa-home fa-2x text-success"></i>
                                </div>
                            </div>
                            <h4 class="card-title fw-bold">Habitat Setup</h4>
                            <p class="card-text">Professional assistance in setting up the perfect habitat for your new bird companion.</p>
                            <a href="services.html" class="btn btn-link p-0 text-primary fw-bold text-decoration-none">Learn More <i class="fas fa-arrow-right ms-1"></i></a>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-3 col-md-6 mb-4 animate-on-scroll">
                    <div class="card border-0 shadow-sm h-100 service-card interactive-element">
                        <div class="card-body text-center p-4">
                            <div class="mb-4">
                                <div class="service-icon bg-info bg-opacity-10 rounded-circle p-3 d-inline-block">
                                    <i class="fas fa-heartbeat fa-2x text-info"></i>
                                </div>
                            </div>
                            <h4 class="card-title fw-bold">Health Care</h4>
                            <p class="card-text">Comprehensive health checks and ongoing care advice to keep your bird happy and healthy.</p>
                            <a href="services.html" class="btn btn-link p-0 text-primary fw-bold text-decoration-none">Learn More <i class="fas fa-arrow-right ms-1"></i></a>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-3 col-md-6 mb-4 animate-on-scroll">
                    <div class="card border-0 shadow-sm h-100 service-card interactive-element">
                        <div class="card-body text-center p-4">
                            <div class="mb-4">
                                <div class="service-icon bg-warning bg-opacity-10 rounded-circle p-3 d-inline-block">
                                    <i class="fas fa-graduation-cap fa-2x text-warning"></i>
                                </div>
                            </div>
                            <h4 class="card-title fw-bold">Training</h4>
                            <p class="card-text">Expert training programs to help your bird develop skills and strengthen your bond.</p>
                            <a href="services.html" class="btn btn-link p-0 text-primary fw-bold text-decoration-none">Learn More <i class="fas fa-arrow-right ms-1"></i></a>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Additional Services -->
            <div class="row mt-4">
                <div class="col-lg-3 col-md-6 mb-4 animate-on-scroll">
                    <div class="card border-0 shadow-sm h-100 service-card interactive-element">
                        <div class="card-body text-center p-4">
                            <div class="mb-4">
                                <div class="service-icon bg-danger bg-opacity-10 rounded-circle p-3 d-inline-block">
                                    <i class="fas fa-concierge-bell fa-2x text-danger"></i>
                                </div>
                            </div>
                            <h4 class="card-title fw-bold">Grooming</h4>
                            <p class="card-text">Professional grooming services to keep your bird looking and feeling their best.</p>
                            <a href="services.html" class="btn btn-link p-0 text-primary fw-bold text-decoration-none">Learn More <i class="fas fa-arrow-right ms-1"></i></a>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-3 col-md-6 mb-4 animate-on-scroll">
                    <div class="card border-0 shadow-sm h-100 service-card interactive-element">
                        <div class="card-body text-center p-4">
                            <div class="mb-4">
                                <div class="service-icon bg-secondary bg-opacity-10 rounded-circle p-3 d-inline-block">
                                    <i class="fas fa-plane fa-2x text-secondary"></i>
                                </div>
                            </div>
                            <h4 class="card-title fw-bold">Relocation</h4>
                            <p class="card-text">Safe and stress-free bird relocation services for moving to new homes.</p>
                            <a href="services.html" class="btn btn-link p-0 text-primary fw-bold text-decoration-none">Learn More <i class="fas fa-arrow-right ms-1"></i></a>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-3 col-md-6 mb-4 animate-on-scroll">
                    <div class="card border-0 shadow-sm h-100 service-card interactive-element">
                        <div class="card-body text-center p-4">
                            <div class="mb-4">
                                <div class="service-icon bg-success bg-opacity-10 rounded-circle p-3 d-inline-block">
                                    <i class="fas fa-calendar-check fa-2x text-success"></i>
                                </div>
                            </div>
                            <h4 class="card-title fw-bold">Breeding</h4>
                            <p class="card-text">Ethical breeding programs for rare and endangered bird species.</p>
                            <a href="services.html" class="btn btn-link p-0 text-primary fw-bold text-decoration-none">Learn More <i class="fas fa-arrow-right ms-1"></i></a>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-3 col-md-6 mb-4 animate-on-scroll">
                    <div class="card border-0 shadow-sm h-100 service-card interactive-element">
                        <div class="card-body text-center p-4">
                            <div class="mb-4">
                                <div class="service-icon bg-primary bg-opacity-10 rounded-circle p-3 d-inline-block">
                                    <i class="fas fa-headset fa-2x text-primary"></i>
                                </div>
                            </div>
                            <h4 class="card-title fw-bold">24/7 Support</h4>
                            <p class="card-text">Round-the-clock expert support for any bird care emergencies or questions.</p>
                            <a href="services.html" class="btn btn-link p-0 text-primary fw-bold text-decoration-none">Learn More <i class="fas fa-arrow-right ms-1"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section class="section-padding" id="testimonials">
        <div class="container">
            <h2 class="section-title display-4 fw-bold animate-on-scroll">What Our Customers Say</h2>
            <p class="text-center mb-5 lead animate-on-scroll">Hear from bird owners who trust us with their feathered companions</p>
            
            <div class="row">
                <div class="col-lg-4 mb-4 animate-on-scroll">
                    <div class="card testimonial-card border-0 h-100 interactive-element">
                        <div class="card-body p-4">
                            <div class="mb-3">
                                <i class="fas fa-star text-warning"></i>
                                <i class="fas fa-star text-warning"></i>
                                <i class="fas fa-star text-warning"></i>
                                <i class="fas fa-star text-warning"></i>
                                <i class="fas fa-star text-warning"></i>
                            </div>
                            <p class="card-text mb-4">"The team at Feathered Friends helped me set up the perfect habitat for my new parrot. Their expertise and attention to detail made all the difference!"</p>
                            <div class="d-flex align-items-center">
                                <img src="https://images.unsplash.com/photo-1494790108377-be9c29b29330?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=774&q=80" class="rounded-circle me-3" width="50" height="50" alt="Customer">
                                <div>
                                    <h6 class="mb-0">Priya Sharma</h6>
                                    <small class="text-muted">Parrot Owner</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-4 mb-4 animate-on-scroll">
                    <div class="card testimonial-card border-0 h-100 interactive-element">
                        <div class="card-body p-4">
                            <div class="mb-3">
                                <i class="fas fa-star text-warning"></i>
                                <i class="fas fa-star text-warning"></i>
                                <i class="fas fa-star text-warning"></i>
                                <i class="fas fa-star text-warning"></i>
                                <i class="fas fa-star text-warning"></i>
                            </div>
                            <p class="card-text mb-4">"I've been using their health care services for my canary for over a year now. The regular checkups give me peace of mind knowing my bird is in excellent hands."</p>
                            <div class="d-flex align-items-center">
                                <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=774&q=80" class="rounded-circle me-3" width="50" height="50" alt="Customer">
                                <div>
                                    <h6 class="mb-0">Raj Patel</h6>
                                    <small class="text-muted">Canary Owner</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-4 mb-4 animate-on-scroll">
                    <div class="card testimonial-card border-0 h-100 interactive-element">
                        <div class="card-body p-4">
                            <div class="mb-3">
                                <i class="fas fa-star text-warning"></i>
                                <i class="fas fa-star text-warning"></i>
                                <i class="fas fa-star text-warning"></i>
                                <i class="fas fa-star text-warning"></i>
                                <i class="fas fa-star-half-alt text-warning"></i>
                            </div>
                            <p class="card-text mb-4">"Their training program transformed my cockatoo from anxious to confident. The trainers are patient and truly understand bird behavior."</p>
                            <div class="d-flex align-items-center">
                                <img src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=764&q=80" class="rounded-circle me-3" width="50" height="50" alt="Customer">
                                <div>
                                    <h6 class="mb-0">Anita Desai</h6>
                                    <small class="text-muted">Cockatoo Owner</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Newsletter Section -->
    <section class="section-padding bg-light-custom">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 mx-auto">
                    <div class="newsletter-card text-center interactive-element">
                        <h3 class="mb-3">Join Our Bird Lover Community</h3>
                        <p class="mb-4">Subscribe to our newsletter for bird care tips, special offers, and updates on new arrivals.</p>
                        <form class="row g-3 justify-content-center newsletter-form">
                            <div class="col-md-8">
                                <input type="email" class="form-control" placeholder="Enter your email address" required>
                            </div>
                            <div class="col-md-4">
                                <button type="submit" class="btn btn-light w-100">Subscribe</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section class="section-padding" id="contact">
        <div class="container">
            <h2 class="section-title display-4 fw-bold animate-on-scroll">Contact Us</h2>
            <p class="text-center mb-5 lead animate-on-scroll">Ready to welcome a bird into your home? Get in touch with us!</p>
            
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="card contact-card interactive-element">
                        <div class="card-body p-5">
                            <?php 
                            // Display success or error messages from session
                            if (isset($_SESSION['success'])) {
                                echo '<div class="alert alert-custom alert-success-custom">' . htmlspecialchars($_SESSION['success']) . '</div>';
                                unset($_SESSION['success']); // Clear the message
                            }
                            if (isset($_SESSION['error'])) {
                                echo '<div class="alert alert-custom alert-danger-custom">' . htmlspecialchars($_SESSION['error']) . '</div>';
                                unset($_SESSION['error']); // Clear the message
                            }
                            
                            // Fallback to URL parameters (for backward compatibility)
                            if (isset($_GET['success'])) {
                                echo '<div class="alert alert-custom alert-success-custom">' . htmlspecialchars($_GET['success']) . '</div>';
                            }
                            if (isset($_GET['error'])) {
                                echo '<div class="alert alert-custom alert-danger-custom">' . htmlspecialchars($_GET['error']) . '</div>';
                            }
                            ?>
                            
                            <form action="userinfo.php" method="post" class="contact-form">
                                <div class="row">
                                    <div class="col-md-6 mb-4">
                                        <label for="name" class="form-label fw-bold">Full Name <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control form-control-custom" id="name" name="name" required>
                                    </div>
                                    <div class="col-md-6 mb-4">
                                        <label for="email" class="form-label fw-bold">Email Address <span class="text-danger">*</span></label>
                                        <input type="email" class="form-control form-control-custom" id="email" name="email" required>
                                    </div>
                                </div>
                                <div class="mb-4">
                                    <label for="mobile" class="form-label fw-bold">Phone Number</label>
                                    <input type="tel" class="form-control form-control-custom" id="mobile" name="mobile">
                                </div>
                                <div class="mb-4">
                                    <label for="message" class="form-label fw-bold">Your Message</label>
                                    <textarea class="form-control form-control-custom" id="message" name="message" rows="5" placeholder="Tell us about your interest in birds and any questions you have..."></textarea>
                                </div>
                                <div class="d-grid">
                                    <button type="submit" class="btn btn-primary-custom btn-lg py-3">Send Inquiry</button>
                                </div>
                            </form>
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
                    <div class="logo-container mb-4">
                        <div class="logo-icon">
                            <i class="fas fa-dove"></i>
                        </div>
                        <span class="logo-text">Feathered Friends</span>
                    </div>
                    <p class="mb-4">Connecting bird enthusiasts with beautiful, healthy feathered companions since 2008. We prioritize ethical practices and bird welfare above all.</p>
                    <div class="mt-4">
                        <a href="#" class="social-icon"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="social-icon"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="social-icon"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="social-icon"><i class="fab fa-youtube"></i></a>
                        <a href="#" class="social-icon"><i class="fab fa-pinterest"></i></a>
                    </div>
                </div>
                <div class="col-lg-2 col-md-6 mb-4 mb-md-0 footer-links">
                    <h5>Explore</h5>
                    <ul class="list-unstyled">
                        <li><a href="#home">Home</a></li>
                        <li><a href="about.html">About</a></li>
                        <li><a href="birds.php">Birds</a></li>
                        <li><a href="#gallery">Gallery</a></li>
                        <li><a href="services.html">Services</a></li>
                    </ul>
                </div>
                <div class="col-lg-3 col-md-6 mb-4 mb-md-0 footer-links">
                    <h5>Bird Categories</h5>
                    <ul class="list-unstyled">
                        <li><a href="#">White Ducks</a></li>
                        <li><a href="#">Parrots</a></li>
                        <li><a href="#">Songbirds</a></li>
                        <li><a href="#">Exotic Birds</a></li>
                        <li><a href="#">Rare Species</a></li>
                    </ul>
                </div>
                <div class="col-lg-3 footer-links">
                    <h5>Contact Info</h5>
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
        // Navbar scroll effect
        window.addEventListener('scroll', function() {
            const navbar = document.querySelector('.navbar');
            if (window.scrollY > 50) {
                navbar.classList.add('navbar-scrolled');
            } else {
                navbar.classList.remove('navbar-scrolled');
            }
        });
        
        // Smooth scrolling for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                
                const targetId = this.getAttribute('href');
                if(targetId === '#') return;
                
                const targetElement = document.querySelector(targetId);
                if(targetElement) {
                    window.scrollTo({
                        top: targetElement.offsetTop - 100,
                        behavior: 'smooth'
                    });
                }
            });
        });
        
        // Animate on scroll
        function animateOnScroll() {
            const elements = document.querySelectorAll('.animate-on-scroll');
            
            elements.forEach(element => {
                const elementTop = element.getBoundingClientRect().top;
                const elementVisible = 150;
                
                if (elementTop < window.innerHeight - elementVisible) {
                    element.classList.add('animated');
                }
            });
        }
        
        // Initialize when page loads
        window.addEventListener('load', function() {
            animateOnScroll();
        });
        
        // Animate on scroll
        window.addEventListener('scroll', animateOnScroll);
        
        // Wishlist functionality
        function addToWishlist(birdId, birdName, birdImage, birdPrice) {
            // Send request to server to add to wishlist
            const formData = new FormData();
            formData.append('bird_id', birdId);
            formData.append('bird_name', birdName);
            formData.append('bird_image', birdImage);
            formData.append('bird_price', birdPrice);
            
            fetch('add_to_wishlist.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Change the heart icon to filled
                    const heartIcon = event.currentTarget.querySelector('i');
                    if (heartIcon) {
                        heartIcon.classList.remove('far');
                        heartIcon.classList.add('fas', 'text-danger');
                    }
                }
                alert(data.message);
            })
            .catch(error => {
                console.error('Error:', error);
                alert('An error occurred. Please try again.');
            });
        }
        
        // Testimonial carousel
        document.addEventListener('DOMContentLoaded', function() {
            // Add hover effect to service cards
            const serviceCards = document.querySelectorAll('.service-card');
            serviceCards.forEach(card => {
                card.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateY(-10px)';
                });
                card.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateY(0)';
                });
            });
            
            // Add animation to bird cards on hover
            const birdCards = document.querySelectorAll('.bird-card');
            birdCards.forEach(card => {
                card.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateY(-15px)';
                });
                card.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateY(0)';
                });
            });
            
            // Initialize counter animation
            const counters = document.querySelectorAll('.counter');
            const speed = 200;
            
            counters.forEach(counter => {
                const updateCount = () => {
                    const target = +counter.getAttribute('data-target');
                    const count = +counter.innerText;
                    
                    const inc = target / speed;
                    
                    if (count < target) {
                        counter.innerText = Math.ceil(count + inc);
                        setTimeout(updateCount, 10);
                    } else {
                        counter.innerText = target;
                    }
                };
                
                // Start counter when element is in viewport
                const observer = new IntersectionObserver((entries) => {
                    entries.forEach(entry => {
                        if (entry.isIntersecting) {
                            updateCount();
                            observer.unobserve(entry.target);
                        }
                    });
                }, {
                    threshold: 0.5
                });
                
                observer.observe(counter);
            });
            
            // Add pulse animation to interactive elements
            const interactiveElements = document.querySelectorAll('.interactive-element');
            interactiveElements.forEach(element => {
                element.addEventListener('mouseenter', function() {
                    this.style.animation = 'pulse 1s';
                });
                
                element.addEventListener('animationend', function() {
                    this.style.animation = '';
                });
            });
        });
        
        // Form validation
        document.addEventListener('DOMContentLoaded', function() {
            const contactForm = document.querySelector('.contact-form');
            if (contactForm) {
                contactForm.addEventListener('submit', function(e) {
                    const name = document.getElementById('name').value;
                    const email = document.getElementById('email').value;
                    
                    if (!name || !email) {
                        e.preventDefault();
                        alert('Please fill in all required fields.');
                        return false;
                    }
                    
                    // Simple email validation
                    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                    if (!emailRegex.test(email)) {
                        e.preventDefault();
                        alert('Please enter a valid email address.');
                        return false;
                    }
                    
                    // Show loading state
                    const submitButton = contactForm.querySelector('button[type="submit"]');
                    submitButton.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span> Sending...';
                    submitButton.disabled = true;
                });
            }
            
            // Newsletter form submission
            const newsletterForm = document.querySelector('.newsletter-form');
            if (newsletterForm) {
                newsletterForm.addEventListener('submit', function(e) {
                    e.preventDefault();
                    const emailInput = this.querySelector('input[type="email"]');
                    const email = emailInput.value;
                    
                    if (!email) {
                        alert('Please enter your email address.');
                        return;
                    }
                    
                    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                    if (!emailRegex.test(email)) {
                        alert('Please enter a valid email address.');
                        return;
                    }
                    
                    // Simulate form submission
                    const submitButton = this.querySelector('button');
                    const originalText = submitButton.innerHTML;
                    submitButton.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span> Subscribing...';
                    submitButton.disabled = true;
                    
                    // Simulate API call
                    setTimeout(() => {
                        alert('Thank you for subscribing to our newsletter!');
                        emailInput.value = '';
                        submitButton.innerHTML = originalText;
                        submitButton.disabled = false;
                    }, 1500);
                });
            }
        });
        
        // Bird gallery hover effect
        document.addEventListener('DOMContentLoaded', function() {
            const galleryItems = document.querySelectorAll('.gallery-item');
            galleryItems.forEach(item => {
                item.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateY(-10px)';
                });
                item.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateY(0)';
                });
            });
        });
        
        // Advanced animations
        document.addEventListener('DOMContentLoaded', function() {
            // Add parallax effect to hero section
            const heroSection = document.querySelector('.hero-section');
            window.addEventListener('scroll', function() {
                const scrollPosition = window.pageYOffset;
                heroSection.style.backgroundPositionY = scrollPosition * 0.5 + 'px';
            });
            
            // Add floating animation to elements
            const floatingElements = document.querySelectorAll('.floating-element');
            floatingElements.forEach((element, index) => {
                // Randomize animation delays
                const delay = index * 2;
                element.style.animationDelay = delay + 's';
            });
            
            // Add bounce animation to scroll down indicator
            const scrollDown = document.querySelector('.scroll-down');
            if (scrollDown) {
                scrollDown.style.animation = 'bounce 2s infinite';
            }
        });
        
        // Testimonial slider
        document.addEventListener('DOMContentLoaded', function() {
            let currentTestimonial = 0;
            const testimonials = document.querySelectorAll('.testimonial-card');
            
            if (testimonials.length > 1) {
                setInterval(() => {
                    testimonials[currentTestimonial].classList.remove('d-block');
                    testimonials[currentTestimonial].classList.add('d-none');
                    
                    currentTestimonial = (currentTestimonial + 1) % testimonials.length;
                    
                    testimonials[currentTestimonial].classList.remove('d-none');
                    testimonials[currentTestimonial].classList.add('d-block');
                }, 5000);
            }
        });
        
        // Function to animate counter when clicked
        function animateCounter(element) {
            const counter = element.querySelector('.counter');
            if (counter) {
                const target = +counter.getAttribute('data-target');
                let count = 0;
                const speed = 50;
                
                const updateCount = () => {
                    if (count < target) {
                        count += Math.ceil(target / speed);
                        if (count > target) count = target;
                        counter.innerText = count;
                        setTimeout(updateCount, 20);
                    }
                };
                
                counter.innerText = '0';
                updateCount();
            }
        }
    </script>
</body>
</html>