<?php
$page_title = "Patient Dashboard - WellCare";
require_once __DIR__ . '/../includes/auth.php';
require_role('patient');
require_once __DIR__ . '/../config/database.php';

$user = current_user();
require_once __DIR__ . '/../includes/header.php';
?>

<section class="page-hero">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <span class="badge bg-primary-light text-primary-custom mb-2 px-3 py-2 rounded-pill">Patient Portal</span>
                <h1 class="fw-bold text-dark-custom mb-1">Welcome, <?php echo htmlspecialchars($user['name']); ?></h1>
                <p class="text-muted-custom mb-0">Manage your appointments and health records here.</p>
            </div>
            <a href="/wellcare/logout.php" class="btn btn-outline-custom">
                <i class="bi bi-box-arrow-right me-2"></i>Logout
            </a>
        </div>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-4">
                <div class="info-card p-4 rounded-4 bg-white shadow-sm h-100">
                    <div class="icon-circle bg-primary-light mb-3">
                        <i class="bi bi-calendar2-plus text-primary-custom fs-3"></i>
                    </div>
                    <h5 class="fw-bold">Book Appointment</h5>
                    <p class="text-muted-custom small">Coming in Phase 8</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="info-card p-4 rounded-4 bg-white shadow-sm h-100">
                    <div class="icon-circle bg-primary-light mb-3">
                        <i class="bi bi-list-check text-primary-custom fs-3"></i>
                    </div>
                    <h5 class="fw-bold">My Appointments</h5>
                    <p class="text-muted-custom small">Coming in Phase 5</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="info-card p-4 rounded-4 bg-white shadow-sm h-100">
                    <div class="icon-circle bg-primary-light mb-3">
                        <i class="bi bi-folder2-open text-primary-custom fs-3"></i>
                    </div>
                    <h5 class="fw-bold">Medical Records</h5>
                    <p class="text-muted-custom small">Coming in Phase 10</p>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>