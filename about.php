<?php
$page_title = "About Us - WellCare";
require_once __DIR__ . '/includes/header.php';
?>

<!-- Page Hero -->
<section class="page-hero">
    <div class="container text-center">
        <span class="badge bg-primary-light text-primary-custom mb-3 px-3 py-2 rounded-pill">About WellCare</span>
        <h1 class="display-4 fw-bold text-dark-custom mb-3">Our Story &amp; Mission</h1>
        <p class="lead text-muted-custom mx-auto" style="max-width: 700px;">
            We are on a mission to modernize local clinics with smart, secure, and affordable digital tools.
        </p>
    </div>
</section>

<!-- Mission & Vision -->
<section class="py-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-6">
                <div class="info-card h-100 p-4 p-lg-5 rounded-4 bg-white shadow-sm">
                    <div class="icon-circle bg-primary-light mb-3">
                        <i class="bi bi-bullseye text-primary-custom fs-3"></i>
                    </div>
                    <h3 class="fw-bold text-dark-custom mb-3">Our Mission</h3>
                    <p class="text-muted-custom mb-0">
                        To empower clinics with modern technology that eliminates paperwork, reduces patient waiting times, and ensures secure digital medical records for everyone.
                    </p>
                </div>
            </div>
            <div class="col-md-6">
                <div class="info-card h-100 p-4 p-lg-5 rounded-4 bg-white shadow-sm">
                    <div class="icon-circle bg-primary-light mb-3">
                        <i class="bi bi-eye text-primary-custom fs-3"></i>
                    </div>
                    <h3 class="fw-bold text-dark-custom mb-3">Our Vision</h3>
                    <p class="text-muted-custom mb-0">
                        A future where every clinic, big or small, uses smart digital tools to deliver faster, safer, and more compassionate healthcare to their communities.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Project Overview -->
<section class="py-5 bg-white">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <img src="https://images.unsplash.com/photo-1576091160550-2173dba999ef?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80"
                     alt="Clinic team"
                     class="img-fluid rounded-4 shadow">
            </div>
            <div class="col-lg-6">
                <h2 class="fw-bold text-dark-custom mb-3">What is WellCare?</h2>
                <p class="text-muted-custom mb-3">
                    WellCare is a Smart Clinic Management System built to digitize every step of the clinic experience — from appointment booking to billing.
                </p>
                <p class="text-muted-custom mb-4">
                    It connects three key roles — <strong>Patients</strong>, <strong>Doctors</strong>, and <strong>Administrators</strong> — on a single unified platform.
                </p>
                <ul class="list-unstyled">
                    <li class="mb-2"><i class="bi bi-check-circle-fill text-primary-custom me-2"></i>Real-time appointment scheduling</li>
                    <li class="mb-2"><i class="bi bi-check-circle-fill text-primary-custom me-2"></i>Priority-based patient queues</li>
                    <li class="mb-2"><i class="bi bi-check-circle-fill text-primary-custom me-2"></i>Secure digital medical records</li>
                    <li class="mb-2"><i class="bi bi-check-circle-fill text-primary-custom me-2"></i>Automated billing calculations</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- Benefits -->
<section class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold text-dark-custom">Why Choose WellCare?</h2>
            <p class="text-muted-custom">Real benefits for real clinics.</p>
        </div>
        <div class="row g-4">
            <?php
            $benefits = [
                ['icon' => 'bi-calendar2-check', 'title' => 'Easy Booking', 'desc' => 'Book appointments online in under a minute, without phone calls.'],
                ['icon' => 'bi-folder2-open', 'title' => 'Digital Records', 'desc' => 'All patient history, prescriptions, and reports stored safely.'],
                ['icon' => 'bi-speedometer2', 'title' => 'Smart Queue', 'desc' => 'FIFO and priority-based queues reduce waiting confusion.'],
                ['icon' => 'bi-shield-lock', 'title' => 'Secure Data', 'desc' => 'Hashed passwords, encrypted sessions, and role-based access.'],
                ['icon' => 'bi-receipt', 'title' => 'Clear Billing', 'desc' => 'Automatic totals, tax, and discount calculations you can trust.'],
                ['icon' => 'bi-people', 'title' => 'Better Workflow', 'desc' => 'Less paperwork for doctors and staff, more time for patients.'],
            ];
            foreach ($benefits as $b): ?>
                <div class="col-lg-4 col-md-6">
                    <div class="info-card p-4 rounded-4 bg-white shadow-sm h-100">
                        <div class="icon-circle bg-primary-light mb-3">
                            <i class="bi <?php echo $b['icon']; ?> text-primary-custom fs-3"></i>
                        </div>
                        <h5 class="fw-bold text-dark-custom"><?php echo $b['title']; ?></h5>
                        <p class="text-muted-custom mb-0 small"><?php echo $b['desc']; ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>