<?php
$page_title = "Doctor Dashboard - WellCare";
require_once __DIR__ . '/../includes/auth.php';
require_role('doctor');
require_once __DIR__ . '/../config/database.php';

$user = current_user();
require_once __DIR__ . '/../includes/header.php';
?>

<section class="page-hero">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <span class="badge bg-primary-light text-primary-custom mb-2 px-3 py-2 rounded-pill">Doctor Portal</span>
                <h1 class="fw-bold text-dark-custom mb-1">Welcome, <?php echo htmlspecialchars($user['name']); ?></h1>
                <p class="text-muted-custom mb-0">Manage your appointments and patient consultations.</p>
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
                        <i class="bi bi-calendar2-check text-primary-custom fs-3"></i>
                    </div>
                    <h5 class="fw-bold">Today's Appointments</h5>
                    <p class="text-muted-custom small">Coming in Phase 6</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="info-card p-4 rounded-4 bg-white shadow-sm h-100">
                    <div class="icon-circle bg-primary-light mb-3">
                        <i class="bi bi-people text-primary-custom fs-3"></i>
                    </div>
                    <h5 class="fw-bold">Patient Queue</h5>
                    <p class="text-muted-custom small">Coming in Phase 9</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="info-card p-4 rounded-4 bg-white shadow-sm h-100">
                    <div class="icon-circle bg-primary-light mb-3">
                        <i class="bi bi-capsule text-primary-custom fs-3"></i>
                    </div>
                    <h5 class="fw-bold">Prescriptions</h5>
                    <p class="text-muted-custom small">Coming in Phase 10</p>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>