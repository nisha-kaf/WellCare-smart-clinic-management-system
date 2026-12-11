<?php
$page_title = "Doctor Dashboard - WellCare";
require_once __DIR__ . '/../includes/auth.php';
require_role('doctor');
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/doctor_helpers.php';

$user = current_user();
$doctor = get_doctor_row($pdo, (int)$user['id']);
if (!$doctor) {
    die('Doctor profile not found. Please contact administrator.');
}
$doctorId = (int)$doctor['id'];

$total      = count_doctor_appointments($pdo, $doctorId);
$todayCount = count_doctor_appointments($pdo, $doctorId, null, true);
$pending    = count_doctor_appointments($pdo, $doctorId, 'pending');
$completed  = count_doctor_appointments($pdo, $doctorId, 'completed');
$todayAppts = get_today_appointments($pdo, $doctorId);

$activePage = 'dashboard';
require_once __DIR__ . '/../includes/header.php';
?>

<section class="page-hero">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <span class="badge bg-primary-light text-primary-custom mb-2 px-3 py-2 rounded-pill">Doctor Portal</span>
                <h1 class="fw-bold text-dark-custom mb-1">Welcome, Dr. <?php echo htmlspecialchars($doctor['doctor_name']); ?></h1>
                <p class="text-muted-custom mb-0">
                    <?php echo htmlspecialchars($doctor['specialization']); ?> •
                    <?php echo (int)$doctor['experience_years']; ?> yrs experience
                </p>
            </div>
            <a href="/wellcare/doctor/queue.php" class="btn btn-primary-custom">
                <i class="bi bi-people me-2"></i>View Today's Queue
            </a>
        </div>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-3">
                <?php require __DIR__ . '/../includes/doctor_sidebar.php'; ?>
            </div>

            <div class="col-lg-9">

                <!-- Stats -->
                <div class="row g-3 mb-4">
                    <div class="col-6 col-md-3">
                        <div class="stat-card bg-white rounded-4 shadow-sm p-3">
                            <div class="text-muted-custom small">Today</div>
                            <div class="fs-3 fw-bold text-primary-custom"><?php echo $todayCount; ?></div>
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
                            <div class="text-muted-custom small">Completed</div>
                            <div class="fs-3 fw-bold" style="color:#086B44;"><?php echo $completed; ?></div>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="stat-card bg-white rounded-4 shadow-sm p-3">
                            <div class="text-muted-custom small">All Time</div>
                            <div class="fs-3 fw-bold text-dark-custom"><?php echo $total; ?></div>
                        </div>
                    </div>
                </div>

                <!-- Today's Appointments -->
                <div class="info-card bg-white rounded-4 shadow-sm p-4 mb-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="fw-bold text-dark-custom mb-0">Today's Appointments</h5>
                        <a href="/wellcare/doctor/appointments.php" class="small text-primary-custom fw-medium">View all →</a>
                    </div>

                    <?php if (empty($todayAppts)): ?>
                        <div class="text-center py-4">
                            <i class="bi bi-calendar2-x text-muted-custom fs-1"></i>
                            <p class="text-muted-custom mt-2 mb-0">No appointments scheduled for today.</p>
                        </div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table align-middle mb-0">
                                <thead>
                                    <tr class="text-muted-custom small">
                                        <th>Token</th>
                                        <th>Patient</th>
                                        <th>Time</th>
                                        <th>Status</th>
                                        <th class="text-end">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($todayAppts as $a): ?>
                                        <tr>
                                            <td><span class="token-pill">#<?php echo (int)$a['token_number']; ?></span></td>
                                            <td>
                                                <div class="fw-semibold"><?php echo htmlspecialchars($a['patient_name']); ?></div>
                                                <div class="small text-muted-custom">
                                                    <?php echo htmlspecialchars($a['gender'] ?: '—'); ?>
                                                    • <?php echo htmlspecialchars($a['blood_group'] ?: '—'); ?>
                                                </div>
                                            </td>
                                            <td><?php echo date('h:i A', strtotime($a['appointment_time'])); ?></td>
                                            <td><?php echo appointment_badge($a['status']); ?></td>
                                            <td class="text-end">
                                                <?php if (in_array($a['status'], ['pending','confirmed'])): ?>
                                                    <a href="/wellcare/doctor/consultation.php?appt_id=<?php echo (int)$a['id']; ?>"
                                                       class="btn btn-sm btn-primary-custom">
                                                        <i class="bi bi-play-fill"></i>Consult
                                                    </a>
                                                <?php else: ?>
                                                    <a href="/wellcare/doctor/consultation.php?appt_id=<?php echo (int)$a['id']; ?>"
                                                       class="btn btn-sm btn-outline-custom">View</a>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Quick links -->
                <div class="row g-3">
                    <div class="col-md-4">
                        <a href="/wellcare/doctor/queue.php" class="quick-action card border-0 bg-white rounded-4 shadow-sm p-4 h-100 text-decoration-none">
                            <div class="icon-circle bg-primary-light mb-3">
                                <i class="bi bi-people text-primary-custom fs-4"></i>
                            </div>
                            <h6 class="fw-bold text-dark-custom mb-1">Today's Queue</h6>
                            <small class="text-muted-custom">Live patient queue</small>
                        </a>
                    </div>
                    <div class="col-md-4">
                        <a href="/wellcare/doctor/appointments.php" class="quick-action card border-0 bg-white rounded-4 shadow-sm p-4 h-100 text-decoration-none">
                            <div class="icon-circle bg-primary-light mb-3">
                                <i class="bi bi-calendar2-check text-primary-custom fs-4"></i>
                            </div>
                            <h6 class="fw-bold text-dark-custom mb-1">All Appointments</h6>
                            <small class="text-muted-custom">Search & filter history</small>
                        </a>
                    </div>
                    <div class="col-md-4">
                        <a href="/wellcare/doctor/profile.php" class="quick-action card border-0 bg-white rounded-4 shadow-sm p-4 h-100 text-decoration-none">
                            <div class="icon-circle bg-primary-light mb-3">
                                <i class="bi bi-person-circle text-primary-custom fs-4"></i>
                            </div>
                            <h6 class="fw-bold text-dark-custom mb-1">My Profile</h6>
                            <small class="text-muted-custom">Update your info</small>
                        </a>
                    </div>
                </div>

            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>