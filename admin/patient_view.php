<?php
$page_title = "Patient Detail - WellCare";
require_once __DIR__ . '/../includes/auth.php';
require_role('admin');
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/admin_helpers.php';

$user = current_user();
$patientId = (int)($_GET['id'] ?? 0);
if ($patientId <= 0) {
    header('Location: /wellcare/admin/patients.php');
    exit;
}

$patient = admin_get_patient($pdo, $patientId);
if (!$patient) {
    header('Location: /wellcare/admin/patients.php');
    exit;
}
$appts = admin_patient_appointments($pdo, $patientId);

$activePage = 'patients';
require_once __DIR__ . '/../includes/header.php';
?>

<section class="page-hero">
    <div class="container">
        <a href="patients.php" class="btn btn-outline-custom btn-sm mb-3">← All Patients</a>
        <h1 class="fw-bold text-dark-custom mb-1"><?php echo htmlspecialchars($patient['full_name']); ?></h1>
        <p class="text-muted-custom mb-0">
            <i class="bi bi-envelope me-1"></i><?php echo htmlspecialchars($patient['email']); ?>
            • <i class="bi bi-telephone me-1"></i><?php echo htmlspecialchars($patient['phone'] ?? '—'); ?>
            <?php if ($patient['is_active']): ?>
                <span class="badge bg-success ms-2">Active</span>
            <?php else: ?>
                <span class="badge bg-secondary ms-2">Inactive</span>
            <?php endif; ?>
        </p>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-4">
                <div class="info-card bg-white rounded-4 shadow-sm p-4">
                    <h5 class="fw-bold text-dark-custom mb-3">Profile</h5>
                    <table class="table table-sm mb-0">
                        <tr><th class="text-muted-custom small">Date of Birth</th><td><?php echo $patient['date_of_birth'] ? date('d M Y', strtotime($patient['date_of_birth'])) : '—'; ?></td></tr>
                        <tr><th class="text-muted-custom small">Gender</th><td><?php echo htmlspecialchars($patient['gender'] ?? '—'); ?></td></tr>
                        <tr><th class="text-muted-custom small">Blood Group</th><td><?php echo htmlspecialchars($patient['blood_group'] ?? '—'); ?></td></tr>
                        <tr><th class="text-muted-custom small">Emergency</th><td><?php echo htmlspecialchars($patient['emergency_contact'] ?? '—'); ?></td></tr>
                        <tr><th class="text-muted-custom small">Address</th><td><?php echo htmlspecialchars($patient['address'] ?? '—'); ?></td></tr>
                        <tr><th class="text-muted-custom small">Registered</th><td><?php echo date('d M Y', strtotime($patient['user_created'])); ?></td></tr>
                    </table>
                </div>
            </div>

            <div class="col-lg-8">
                <div class="info-card bg-white rounded-4 shadow-sm p-4">
                    <h5 class="fw-bold text-dark-custom mb-3">
                        Appointments <span class="badge bg-primary-light text-primary-custom"><?php echo count($appts); ?></span>
                    </h5>
                    <?php if (empty($appts)): ?>
                        <p class="text-muted-custom mb-0">No appointments yet.</p>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table align-middle mb-0">
                                <thead>
                                    <tr class="text-muted-custom small">
                                        <th>Token</th>
                                        <th>Doctor</th>
                                        <th>Date</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($appts as $a): ?>
                                        <tr>
                                            <td><span class="token-pill">#<?php echo (int)$a['token_number']; ?></span></td>
                                            <td>
                                                <div><?php echo htmlspecialchars($a['doctor_name']); ?></div>
                                                <div class="small text-muted-custom"><?php echo htmlspecialchars($a['specialization']); ?></div>
                                            </td>
                                            <td>
                                                <div><?php echo date('d M Y', strtotime($a['appointment_date'])); ?></div>
                                                <div class="small text-muted-custom"><?php echo date('h:i A', strtotime($a['appointment_time'])); ?></div>
                                            </td>
                                            <td><?php echo appointment_badge($a['status']); ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>