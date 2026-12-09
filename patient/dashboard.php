<?php
$page_title = "Patient Dashboard - WellCare";
require_once __DIR__ . '/../includes/auth.php';
require_role('patient');
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/patient_helpers.php';

$user = current_user();
$patient = get_patient_row($pdo, (int)$user['id']);
if (!$patient) {
    die('Patient profile not found. Please contact support.');
}
$patientId = (int)$patient['id'];

$total     = count_patient_appointments($pdo, $patientId);
$pending   = count_patient_appointments($pdo, $patientId, 'pending');
$confirmed = count_patient_appointments($pdo, $patientId, 'confirmed');
$completed = count_patient_appointments($pdo, $patientId, 'completed');
$upcoming  = get_upcoming_appointments($pdo, $patientId, 3);

$activePage = 'dashboard';
require_once __DIR__ . '/../includes/header.php';
?>

<section class="page-hero">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <span class="badge bg-primary-light text-primary-custom mb-2 px-3 py-2 rounded-pill">Patient Portal</span>
                <h1 class="fw-bold text-dark-custom mb-1">Welcome, <?php echo htmlspecialchars($user['name']); ?></h1>
                <p class="text-muted-custom mb-0">Your health, in your hands.</p>
            </div>
            <a href="/wellcare/patient/book_appointment.php" class="btn btn-primary-custom">
                <i class="bi bi-calendar2-plus me-2"></i>Book Appointment
            </a>
        </div>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="row g-4">
            <!-- Sidebar -->
            <div class="col-lg-3">
                <?php require __DIR__ . '/../includes/patient_sidebar.php'; ?>
            </div>

            <!-- Main -->
            <div class="col-lg-9">

                <!-- Stats -->
                <div class="row g-3 mb-4">
                    <div class="col-6 col-md-3">
                        <div class="stat-card bg-white rounded-4 shadow-sm p-3">
                            <div class="text-muted-custom small">Total</div>
                            <div class="fs-3 fw-bold text-dark-custom"><?php echo $total; ?></div>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="stat-card bg-white rounded-4 shadow-sm p-3">
                            <div class="text-muted-custom small">Pending</div>
                            <div class="fs-3 fw-bold" style="color:#946200;"><?php echo $pending; ?></div>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="stat-card bg-white rounded-4 shadow-sm p-3">
                            <div class="text-muted-custom small">Confirmed</div>
                            <div class="fs-3 fw-bold" style="color:#005F87;"><?php echo $confirmed; ?></div>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="stat-card bg-white rounded-4 shadow-sm p-3">
                            <div class="text-muted-custom small">Completed</div>
                            <div class="fs-3 fw-bold" style="color:#086B44;"><?php echo $completed; ?></div>
                        </div>
                    </div>
                </div>

                <!-- Upcoming Appointments -->
                <div class="info-card bg-white rounded-4 shadow-sm p-4 mb-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="fw-bold text-dark-custom mb-0">Upcoming Appointments</h5>
                        <a href="/wellcare/patient/appointments.php" class="small text-primary-custom fw-medium">View all →</a>
                    </div>

                    <?php if (empty($upcoming)): ?>
                        <div class="text-center py-4">
                            <i class="bi bi-calendar-x text-muted-custom fs-1"></i>
                            <p class="text-muted-custom mt-2 mb-0">No upcoming appointments.</p>
                            <a href="/wellcare/patient/book_appointment.php" class="btn btn-primary-custom mt-3">Book Now</a>
                        </div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table align-middle mb-0">
                                <thead>
                                    <tr class="text-muted-custom small">
                                        <th>Doctor</th>
                                        <th>Date</th>
                                        <th>Time</th>
                                        <th>Token</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($upcoming as $a): ?>
                                        <tr>
                                            <td>
                                                <div class="fw-semibold"><?php echo htmlspecialchars($a['doctor_name']); ?></div>
                                                <div class="small text-muted-custom"><?php echo htmlspecialchars($a['specialization']); ?></div>
                                            </td>
                                            <td><?php echo date('d M Y', strtotime($a['appointment_date'])); ?></td>
                                            <td><?php echo date('h:i A', strtotime($a['appointment_time'])); ?></td>
                                            <td><span class="token-pill">#<?php echo (int)$a['token_number']; ?></span></td>
                                            <td><?php echo appointment_badge($a['status']); ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Quick Actions -->
                <div class="row g-3">
                    <div class="col-md-4">
                        <a href="/wellcare/patient/book_appointment.php" class="quick-action card border-0 bg-white rounded-4 shadow-sm p-4 h-100 text-decoration-none">
                            <div class="icon-circle bg-primary-light mb-3">
                                <i class="bi bi-calendar2-plus text-primary-custom fs-4"></i>
                            </div>
                            <h6 class="fw-bold text-dark-custom mb-1">Book Appointment</h6>
                            <small class="text-muted-custom">Choose a doctor and time</small>
                        </a>
                    </div>
                    <div class="col-md-4">
                        <a href="/wellcare/patient/appointments.php" class="quick-action card border-0 bg-white rounded-4 shadow-sm p-4 h-100 text-decoration-none">
                            <div class="icon-circle bg-primary-light mb-3">
                                <i class="bi bi-list-check text-primary-custom fs-4"></i>
                            </div>
                            <h6 class="fw-bold text-dark-custom mb-1">My Appointments</h6>
                            <small class="text-muted-custom">View & cancel history</small>
                        </a>
                    </div>
                    <div class="col-md-4">
                        <a href="/wellcare/patient/profile.php" class="quick-action card border-0 bg-white rounded-4 shadow-sm p-4 h-100 text-decoration-none">
                            <div class="icon-circle bg-primary-light mb-3">
                                <i class="bi bi-person-circle text-primary-custom fs-4"></i>
                            </div>
                            <h6 class="fw-bold text-dark-custom mb-1">My Profile</h6>
                            <small class="text-muted-custom">Update your information</small>
                        </a>
                    </div>
                </div>

            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>