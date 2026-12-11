<?php
$page_title = "Admin Dashboard - WellCare";
require_once __DIR__ . '/../includes/auth.php';
require_role('admin');
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/admin_helpers.php';

$user = current_user();
$stats = admin_dashboard_stats($pdo);

// Recent appointments
$recent = db_fetch_all($pdo, "
    SELECT a.*, pu.full_name AS patient_name, du.full_name AS doctor_name, s.name AS specialization
    FROM appointments a
    JOIN patients p ON a.patient_id = p.id
    JOIN users pu ON p.user_id = pu.id
    JOIN doctors d ON a.doctor_id = d.id
    JOIN users du ON d.user_id = du.id
    JOIN specializations s ON d.specialization_id = s.id
    ORDER BY a.created_at DESC
    LIMIT 6
");

$activePage = 'dashboard';
require_once __DIR__ . '/../includes/header.php';
?>

<section class="page-hero">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <span class="badge bg-primary-light text-primary-custom mb-2 px-3 py-2 rounded-pill">Admin Portal</span>
                <h1 class="fw-bold text-dark-custom mb-1">Welcome, <?php echo htmlspecialchars($user['name']); ?></h1>
                <p class="text-muted-custom mb-0">Manage your clinic from a single dashboard.</p>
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
            <div class="col-lg-3">
                <?php require __DIR__ . '/../includes/admin_sidebar.php'; ?>
            </div>

            <div class="col-lg-9">

                <!-- Stats -->
                <div class="row g-3 mb-4">
                    <div class="col-6 col-md-3">
                        <div class="stat-card bg-white rounded-4 shadow-sm p-3">
                            <div class="d-flex align-items-center gap-2 mb-1">
                                <i class="bi bi-people text-primary-custom"></i>
                                <span class="text-muted-custom small">Patients</span>
                            </div>
                            <div class="fs-3 fw-bold text-dark-custom"><?php echo $stats['patients']; ?></div>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="stat-card bg-white rounded-4 shadow-sm p-3">
                            <div class="d-flex align-items-center gap-2 mb-1">
                                <i class="bi bi-person-badge text-primary-custom"></i>
                                <span class="text-muted-custom small">Doctors</span>
                            </div>
                            <div class="fs-3 fw-bold text-dark-custom"><?php echo $stats['doctors']; ?></div>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="stat-card bg-white rounded-4 shadow-sm p-3">
                            <div class="d-flex align-items-center gap-2 mb-1">
                                <i class="bi bi-calendar2-check text-primary-custom"></i>
                                <span class="text-muted-custom small">Appointments</span>
                            </div>
                            <div class="fs-3 fw-bold text-dark-custom"><?php echo $stats['appointments']; ?></div>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="stat-card bg-white rounded-4 shadow-sm p-3">
                            <div class="d-flex align-items-center gap-2 mb-1">
                                <i class="bi bi-envelope text-primary-custom"></i>
                                <span class="text-muted-custom small">Messages</span>
                            </div>
                            <div class="fs-3 fw-bold text-dark-custom">
                                <?php echo $stats['unread_messages']; ?>
                                <?php if ($stats['unread_messages'] > 0): ?>
                                    <span class="badge bg-danger ms-1" style="font-size:0.6rem;">new</span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Today's + Status breakdown -->
                <div class="row g-3 mb-4">
                    <div class="col-md-3">
                        <div class="stat-card bg-white rounded-4 shadow-sm p-3 text-center">
                            <div class="text-muted-custom small">Today</div>
                            <div class="fs-4 fw-bold text-primary-custom"><?php echo $stats['today_appts']; ?></div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stat-card bg-white rounded-4 shadow-sm p-3 text-center">
                            <div class="text-muted-custom small">Pending</div>
                            <div class="fs-4 fw-bold" style="color:#946200;"><?php echo $stats['pending_appts']; ?></div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stat-card bg-white rounded-4 shadow-sm p-3 text-center">
                            <div class="text-muted-custom small">Completed</div>
                            <div class="fs-4 fw-bold" style="color:#086B44;"><?php echo $stats['completed_appts']; ?></div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stat-card bg-white rounded-4 shadow-sm p-3 text-center">
                            <div class="text-muted-custom small">Cancelled</div>
                            <div class="fs-4 fw-bold" style="color:#A72B2B;"><?php echo $stats['cancelled_appts']; ?></div>
                        </div>
                    </div>
                </div>

                <!-- Recent Appointments -->
                <div class="info-card bg-white rounded-4 shadow-sm p-4 mb-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="fw-bold text-dark-custom mb-0">Recent Appointments</h5>
                        <a href="/wellcare/admin/appointments.php" class="small text-primary-custom fw-medium">View all →</a>
                    </div>

                    <?php if (empty($recent)): ?>
                        <div class="text-center py-4">
                            <i class="bi bi-calendar2-x text-muted-custom fs-1"></i>
                            <p class="text-muted-custom mt-2 mb-0">No appointments yet.</p>
                        </div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table align-middle mb-0">
                                <thead>
                                    <tr class="text-muted-custom small">
                                        <th>Token</th>
                                        <th>Patient</th>
                                        <th>Doctor</th>
                                        <th>Date</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($recent as $r): ?>
                                        <tr>
                                            <td><span class="token-pill">#<?php echo (int)$r['token_number']; ?></span></td>
                                            <td><?php echo htmlspecialchars($r['patient_name']); ?></td>
                                            <td>
                                                <div><?php echo htmlspecialchars($r['doctor_name']); ?></div>
                                                <div class="small text-muted-custom"><?php echo htmlspecialchars($r['specialization']); ?></div>
                                            </td>
                                            <td>
                                                <div><?php echo date('d M Y', strtotime($r['appointment_date'])); ?></div>
                                                <div class="small text-muted-custom"><?php echo date('h:i A', strtotime($r['appointment_time'])); ?></div>
                                            </td>
                                            <td><?php echo appointment_badge($r['status']); ?></td>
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
                        <a href="/wellcare/admin/doctors.php" class="quick-action card border-0 bg-white rounded-4 shadow-sm p-4 h-100 text-decoration-none">
                            <div class="icon-circle bg-primary-light mb-3">
                                <i class="bi bi-person-plus text-primary-custom fs-4"></i>
                            </div>
                            <h6 class="fw-bold text-dark-custom mb-1">Add Doctor</h6>
                            <small class="text-muted-custom">Register new doctor</small>
                        </a>
                    </div>
                    <div class="col-md-4">
                        <a href="/wellcare/admin/specializations.php" class="quick-action card border-0 bg-white rounded-4 shadow-sm p-4 h-100 text-decoration-none">
                            <div class="icon-circle bg-primary-light mb-3">
                                <i class="bi bi-tags text-primary-custom fs-4"></i>
                            </div>
                            <h6 class="fw-bold text-dark-custom mb-1">Specializations</h6>
                            <small class="text-muted-custom">Manage departments</small>
                        </a>
                    </div>
                    <div class="col-md-4">
                        <a href="/wellcare/admin/messages.php" class="quick-action card border-0 bg-white rounded-4 shadow-sm p-4 h-100 text-decoration-none">
                            <div class="icon-circle bg-primary-light mb-3">
                                <i class="bi bi-envelope text-primary-custom fs-4"></i>
                            </div>
                            <h6 class="fw-bold text-dark-custom mb-1">Messages</h6>
                            <small class="text-muted-custom"><?php echo $stats['unread_messages']; ?> unread</small>
                        </a>
                    </div>
                </div>

            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>