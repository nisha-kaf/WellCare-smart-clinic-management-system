<?php
// index.php - Landing Page for WellCare
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WellCare - Smart Healthcare, Better Care</title>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

    <!-- Navigation Bar -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white fixed-top shadow-sm">
        <div class="container">
            <!-- Logo -->
            <a class="navbar-brand fw-bold text-primary-custom" href="#">
                <i class="bi bi-heart-pulse-fill me-2"></i>WellCare
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-toggle="target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto mb-2 mb-lg-0 fw-medium">
                    <li class="nav-item"><a class="nav-link active" href="#home">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="#about">About</a></li>
                    <li class="nav-item"><a class="nav-link" href="#services">Services</a></li>
                    <li class="nav-item"><a class="nav-link" href="#doctors">Doctors</a></li>
                    <li class="nav-item"><a class="nav-link" href="#contact">Contact</a></li>
                </ul>
                <div class="ms-lg-4 d-flex gap-3 mt-3 mt-lg-0">
                    <a href="login.php" class="btn btn-outline-custom">Login</a>
                    <a href="register.php" class="btn btn-primary-custom">Get Started</a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section id="home" class="hero-section">
        <div class="container">
            <div class="row align-items-center min-vh-100 pt-5">
                <!-- Left Side: Text -->
                <div class="col-lg-6 hero-text">
                    <span class="badge bg-light text-dark-custom mb-3 px-3 py-2 rounded-pill shadow-sm">
                        <i class="bi bi-stars text-primary-custom me-1"></i> Smart Clinic Management
                    </span>
                    <h1 class="display-3 fw-bold mb-4 text-dark-custom lh-sm">
                        Smart Healthcare, <br>
                        <span class="text-primary-custom">Better Care.</span>
                    </h1>
                    <p class="lead text-muted-custom mb-5 pe-lg-5">
                        Experience seamless appointment booking, smart queue management, and digital medical records. WellCare brings modern technology to your local clinic.
                    </p>
                    <div class="d-flex gap-3 flex-wrap">
                        <a href="register.php" class="btn btn-primary-custom btn-lg">Book an Appointment</a>
                        <a href="#services" class="btn btn-outline-custom btn-lg">Explore Services</a>
                    </div>
                    
                    <!-- Trust Indicators -->
                    <div class="d-flex gap-4 mt-5 pt-4 border-top border-light">
                        <div>
                            <h4 class="fw-bold mb-0 text-dark-custom">50+</h4>
                            <small class="text-muted-custom">Expert Doctors</small>
                        </div>
                        <div>
                            <h4 class="fw-bold mb-0 text-dark-custom">10k+</h4>
                            <small class="text-muted-custom">Happy Patients</small>
                        </div>
                        <div>
                            <h4 class="fw-bold mb-0 text-dark-custom">24/7</h4>
                            <small class="text-muted-custom">Support</small>
                        </div>
                    </div>
                </div>
                
                <!-- Right Side: Image & Floating Cards -->
                <div class="col-lg-6 hero-image mt-5 mt-lg-0 position-relative text-center">
                    <!-- Main Hero Image (Using a high-quality Unsplash medical image) -->
                    <img src="https://images.unsplash.com/photo-1559839734-2b71ea197ec2?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" 
                         alt="Doctor smiling" 
                         class="img-fluid rounded-4 shadow-lg main-hero-img">
                    
                    <!-- Floating Card 1: Doctor Availability -->
                    <div class="floating-card card-1 shadow-lg bg-white p-3 rounded-4 d-none d-md-flex align-items-center gap-3">
                        <div class="bg-primary-light p-2 rounded-circle">
                            <i class="bi bi-person-check-fill text-primary-custom fs-4"></i>
                        </div>
                        <div class="text-start">
                            <h6 class="mb-0 fw-bold">Dr. Sarah Smith</h6>
                            <small class="text-success fw-medium">Available Now</small>
                        </div>
                    </div>

                    <!-- Floating Card 2: Appointment Info -->
                    <div class="floating-card card-2 shadow-lg bg-white p-3 rounded-4 d-none d-md-block text-start">
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <i class="bi bi-calendar2-check text-primary-custom"></i>
                            <h6 class="mb-0 fw-bold">Next Appointment</h6>
                        </div>
                        <small class="text-muted-custom">Today, 2:30 PM</small>
                        <div class="progress mt-2" style="height: 6px;">
                            <div class="progress-bar bg-primary-custom" role="progressbar" style="width: 75%;"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Note: Phase 2 will add About, Services, Doctors, and Contact sections here -->

    <!-- Temporary Footer for Phase 1 -->
    <footer class="bg-dark text-white text-center py-4 mt-5">
        <div class="container">
            <p class="mb-0">&copy; <?php echo date('Y'); ?> WellCare - Smart Clinic Management System. All rights reserved.</p>
        </div>
    </footer>

    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Custom JS -->
    <script src="assets/js/main.js"></script>
</body>
</html>