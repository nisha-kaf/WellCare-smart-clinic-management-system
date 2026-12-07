<?php
$page_title = "Our Services - WellCare";
require_once __DIR__ . '/includes/header.php';
?>

<!-- Page Hero -->
<section class="page-hero">
    <div class="container text-center">
        <span class="badge bg-primary-light text-primary-custom mb-3 px-3 py-2 rounded-pill">Our Services</span>
        <h1 class="display-4 fw-bold text-dark-custom mb-3">Everything Your Clinic Needs</h1>
        <p class="lead text-muted-custom mx-auto" style="max-width: 700px;">
            From smart scheduling to digital prescriptions — WellCare covers the full clinic workflow.
        </p>
    </div>
</section>

<!-- Services Grid -->
<section class="py-5">
    <div class="container">
        <div class="row g-4">
            <?php
            $services = [
                ['icon' => 'bi-calendar2-check', 'title' => 'Online Appointment Booking', 'desc' => 'Patients can book real-time appointments by doctor, date, and time slot without duplicate bookings.'],
                ['icon' => 'bi-person-badge', 'title' => 'Doctor Management', 'desc' => 'Admins can add doctors, set specializations, manage schedules, and control availability.'],
                ['icon' => 'bi-list-check', 'title' => 'Smart Queue Management', 'desc' => 'FIFO for normal patients and priority queue for emergencies — with live token numbers.'],
                ['icon' => 'bi-folder2-open', 'title' => 'Digital Medical Records', 'desc' => 'Symptoms, diagnoses, vitals, and visit history — all stored securely per patient.'],
                ['icon' => 'bi-capsule', 'title' => 'Electronic Prescriptions', 'desc' => 'Doctors can create e-prescriptions with medicines, dosage, and follow-up schedules.'],
                ['icon' => 'bi-receipt', 'title' => 'Transparent Billing', 'desc' => 'Automatic subtotal, discount, tax, and grand total with paid and due amount tracking.'],
            ];
            foreach ($services as $s): ?>
                <div class="col-lg-4 col-md-6">
                    <div class="info-card p-4 rounded-4 bg-white shadow-sm h-100 service-card">
                        <div class="icon-circle bg-primary-light mb-3">
                            <i class="bi <?php echo $s['icon']; ?> text-primary-custom fs-3"></i>
                        </div>
                        <h5 class="fw-bold text-dark-custom"><?php echo $s['title']; ?></h5>
                        <p class="text-muted-custom mb-0 small"><?php echo $s['desc']; ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- CTA -->
<section class="py-5 bg-primary-light">
    <div class="container text-center">
        <h2 class="fw-bold text-dark-custom mb-3">Ready to modernize your clinic?</h2>
        <p class="text-muted-custom mb-4">Join WellCare today and start using smart healthcare tools.</p>
        <a href="register.php" class="btn btn-primary-custom btn-lg">Get Started</a>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>