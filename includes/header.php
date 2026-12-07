<?php
// includes/header.php
// Reusable Header & Navbar
// $page_title is set before including this file
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!function_exists('is_logged_in')) {
    require_once __DIR__ . '/auth.php';
}
if (!isset($page_title)) {
    $page_title = "WellCare - Smart Healthcare, Better Care";
}

// Base URL - adjust if needed
$base_url = "/wellcare/";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($page_title); ?></title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="<?php echo $base_url; ?>assets/css/style.css">
</head>
<body>

    <!-- Navigation Bar -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white fixed-top shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold text-primary-custom" href="<?php echo $base_url; ?>index.php">
                <i class="bi bi-heart-pulse-fill me-2"></i>WellCare
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto mb-2 mb-lg-0 fw-medium">
                    <li class="nav-item"><a class="nav-link" href="<?php echo $base_url; ?>index.php">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?php echo $base_url; ?>about.php">About</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?php echo $base_url; ?>services.php">Services</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?php echo $base_url; ?>doctors.php">Doctors</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?php echo $base_url; ?>contact.php">Contact</a></li>
                </ul>
                <div class="ms-lg-4 d-flex gap-2 mt-3 mt-lg-0">
    <?php if (function_exists('is_logged_in') && is_logged_in()): ?>
        <?php
        $dashUrl = $base_url . ($_SESSION['user_role'] ?? 'patient') . '/dashboard.php';
        ?>
        <a href="<?php echo $dashUrl; ?>" class="btn btn-primary-custom">
            <i class="bi bi-speedometer2 me-1"></i>Dashboard
        </a>
        <a href="<?php echo $base_url; ?>logout.php" class="btn btn-outline-custom">Logout</a>
    <?php else: ?>
        <a href="<?php echo $base_url; ?>login.php" class="btn btn-outline-custom">Login</a>
        <a href="<?php echo $base_url; ?>register.php" class="btn btn-primary-custom">Get Started</a>
    <?php endif; ?>
</div>
            </div>
        </div>
    </nav>