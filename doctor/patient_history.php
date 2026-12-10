<?php
$page_title = "Patient History - WellCare";
require_once __DIR__ . '/../includes/auth.php';
require_role('doctor');
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/doctor_helpers.php';

$user = current_user();
$doctor = get_doctor_row($pdo, (int)$user['id']);
$doctorId = (int)$doctor['id'];

$patientId = (int)($_GET['pid'] ?? 0);
if ($patientId <= 0) {
    header('Location: /wellcare/doctor/appointments.php');
    exit;
}

// Patient must have at least one appointment with this doctor (basic access control)
$access = db_fetch_one(
    $pdo,
    "SELECT 1 FROM appointments WHERE patient_id = :p AND doctor_id = :d LIMIT 1",
    [':p' => $patientId, ':d' => $doctorId]
);
if (!$access) {
    die('You do not have access to this patient\'s records.');
}

$patient = db_fetch_one(
    $pdo,
    "SELECT p.*, u.full_name, u.email, u.phone
     FROM patients p JOIN users u ON p.user_id = u.id
     WHERE p.id = :pid",
    [':pid' => $patientId]
);
if (!$patient) die('Patient not found.');

$history = get_patient_history($pdo, $patientId);

require_once __DIR__ . '/../includes/header.php';
?>

<section class="page-hero">
    <div class="container">
        <span class="badge bg-primary-light text-primary-custom mb-2 px-3 py-2 rounded-pill">Patient History</span>
        <h1 class="fw-bold text-dark-custom mb-1"><?php echo htmlspecialchars($patient['full_name']); ?></h1>
        <p class="text-muted-custom mb-0">
            <?php echo htmlspecialchars($patient['gender'] ?: '—'); ?> •
            <?php echo htmlspecialchars($patient['blood_group'] ?: '—'); ?> •
            <?php echo htmlspecialchars($patient['phone'] ?: '—'); ?>
        </p>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <a href="javascript:history.back()" class="btn btn-outline-custom mb-4">← Back</a>

        <?php if (empty($history)): ?>
            <div class="info-card bg-white rounded-4 shadow-sm p-5 text-center">
                <i class="bi bi-folder2-open text-muted-custom fs-1"></i>
                <p class="text-muted-custom mt-3 mb-0">No consultation records yet.</p>
            </div>
        <?php else: ?>
            <div class="row g-3">
                <?php foreach ($history as $c): ?>
                    <div class="col-12">
                        <div class="info-card bg-white rounded-4 shadow-sm p-4">
                            <div class="d-flex flex-wrap justify-content-between mb-2">
                                <div>
                                    <strong><?php echo date('d M Y', strtotime($c['appointment_date'])); ?></strong>
                                    <span class="text-muted-custom small ms-2">
                                        Token #<?php echo (int)$c['token_number']; ?>
                                    </span>
                                </div>
                                <div class="text-muted-custom small">
                                    Dr. <?php echo htmlspecialchars($c['doctor_name']); ?>
                                    (<?php echo htmlspecialchars($c['specialization']); ?>)
                                </div>
                            </div>

                            <div class="row g-2 mt-2">
                                <div class="col-md-6"><small class="text-muted-custom">Symptoms</small><div><?php echo nl2br(htmlspecialchars($c['symptoms'] ?: '—')); ?></div></div>
                                <div class="col-md-6"><small class="text-muted-custom">Diagnosis</small><div><?php echo nl2br(htmlspecialchars($c['diagnosis'] ?: '—')); ?></div></div>
                            </div>

                            <?php if ($c['blood_pressure'] || $c['temperature'] || $c['weight_kg'] || $c['height_cm']): ?>
                                <div class="mt-2 small text-muted-custom">
                                    <?php if ($c['blood_pressure']): ?><span class="me-3">BP: <strong><?php echo htmlspecialchars($c['blood_pressure']); ?></strong></span><?php endif; ?>
                                    <?php if ($c['temperature']): ?><span class="me-3">Temp: <strong><?php echo $c['temperature']; ?>°C</strong></span><?php endif; ?>
                                    <?php if ($c['weight_kg']): ?><span class="me-3">Wt: <strong><?php echo $c['weight_kg']; ?> kg</strong></span><?php endif; ?>
                                    <?php if ($c['height_cm']): ?><span>Ht: <strong><?php echo $c['height_cm']; ?> cm</strong></span><?php endif; ?>
                                </div>
                            <?php endif; ?>

                            <?php if ($c['follow_up_date']): ?>
                                <div class="mt-2">
                                    <span class="badge bg-primary-light text-primary-custom">
                                        Follow-up: <?php echo date('d M Y', strtotime($c['follow_up_date'])); ?>
                                    </span>
                                </div>
                            <?php endif; ?>

                            <?php
                            $rx = get_prescription_items($pdo, (int)$c['id']);
                            if (!empty($rx)):
                            ?>
                                <hr class="my-3">
                                <small class="text-muted-custom text-uppercase">Prescription</small>
                                <ul class="mb-0 mt-2 small">
                                    <?php foreach ($rx as $r): ?>
                                        <li>
                                            <strong><?php echo htmlspecialchars($r['medicine_name']); ?></strong>
                                            <?php if ($r['dosage']): ?> — <?php echo htmlspecialchars($r['dosage']); ?><?php endif; ?>
                                            <?php if ($r['frequency']): ?> (<?php echo htmlspecialchars($r['frequency']); ?>)<?php endif; ?>
                                            <?php if ($r['duration_days']): ?> for <?php echo (int)$r['duration_days']; ?> days<?php endif; ?>
                                            <?php if ($r['instructions']): ?> — <?php echo htmlspecialchars($r['instructions']); ?><?php endif; ?>
                                        </li>
                                    <?php endforeach; ?>
                                </ul>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>