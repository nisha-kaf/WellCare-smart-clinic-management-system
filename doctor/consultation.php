<?php
$page_title = "Consultation - WellCare";
require_once __DIR__ . '/../includes/auth.php';
require_role('doctor');
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/csrf.php';
require_once __DIR__ . '/../includes/doctor_helpers.php';

$user = current_user();
$doctor = get_doctor_row($pdo, (int)$user['id']);
$doctorId = (int)$doctor['id'];

$apptId = (int)($_GET['appt_id'] ?? 0);
if ($apptId <= 0) {
    header('Location: /wellcare/doctor/appointments.php');
    exit;
}

// Fetch appointment — must belong to this doctor
$appt = db_fetch_one(
    $pdo,
    "SELECT a.*, pu.full_name AS patient_name, p.id AS patient_row_id, p.gender, p.blood_group,
            p.date_of_birth, p.address
     FROM appointments a
     JOIN patients p ON a.patient_id = p.id
     JOIN users pu ON p.user_id = pu.id
     WHERE a.id = :id AND a.doctor_id = :d LIMIT 1",
    [':id' => $apptId, ':d' => $doctorId]
);
if (!$appt) {
    die('Appointment not found or you do not have access.');
}

$consultation = get_consultation_by_appointment($pdo, $apptId);
$isExisting = (bool)$consultation;
$rxItems = $isExisting ? get_prescription_items($pdo, (int)$consultation['id']) : [];

$errors = [];
$success = '';

// Save consultation
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'save_consultation') {
    if (!csrf_verify($_POST['csrf_token'] ?? '')) {
        $errors[] = 'Invalid request.';
    }

    $symptoms  = trim($_POST['symptoms'] ?? '');
    $diagnosis = trim($_POST['diagnosis'] ?? '');
    $notes     = trim($_POST['notes'] ?? '');
    $bp        = trim($_POST['blood_pressure'] ?? '');
    $temp      = $_POST['temperature'] !== '' ? (float)$_POST['temperature'] : null;
    $weight    = $_POST['weight_kg'] !== '' ? (float)$_POST['weight_kg'] : null;
    $height    = $_POST['height_cm'] !== '' ? (float)$_POST['height_cm'] : null;
    $followUp  = trim($_POST['follow_up_date'] ?? '');

    if ($symptoms === '') $errors[] = 'Symptoms are required.';
    if ($diagnosis === '') $errors[] = 'Diagnosis is required.';

    if (empty($errors)) {
        try {
            $pdo->beginTransaction();

            if ($isExisting) {
                // Update
                $pdo->prepare(
                    "UPDATE consultations
                     SET symptoms = :s, diagnosis = :d, notes = :n,
                         blood_pressure = :bp, temperature = :t,
                         weight_kg = :w, height_cm = :h,
                         follow_up_date = :f
                     WHERE id = :id"
                )->execute([
                    ':s' => $symptoms, ':d' => $diagnosis, ':n' => $notes ?: null,
                    ':bp' => $bp ?: null, ':t' => $temp,
                    ':w' => $weight, ':h' => $height,
                    ':f' => $followUp ?: null, ':id' => $consultation['id'],
                ]);
            } else {
                // Insert
                $pdo->prepare(
                    "INSERT INTO consultations
                     (appointment_id, doctor_id, patient_id, symptoms, diagnosis, notes,
                      blood_pressure, temperature, weight_kg, height_cm, follow_up_date,
                      consultation_started_at)
                     VALUES (:a, :d, :p, :s, :dx, :n, :bp, :t, :w, :h, :f, NOW())"
                )->execute([
                    ':a' => $apptId, ':d' => $doctorId, ':p' => (int)$appt['patient_row_id'],
                    ':s' => $symptoms, ':dx' => $diagnosis, ':n' => $notes ?: null,
                    ':bp' => $bp ?: null, ':t' => $temp,
                    ':w' => $weight, ':h' => $height, ':f' => $followUp ?: null,
                ]);
            }

            // Mark appointment completed
            $pdo->prepare("UPDATE appointments SET status = 'completed' WHERE id = :id")
                ->execute([':id' => $apptId]);

            $pdo->commit();
            $success = 'Consultation saved successfully.';
            $consultation = get_consultation_by_appointment($pdo, $apptId);
            $isExisting = true;
        } catch (PDOException $e) {
            $pdo->rollBack();
            $errors[] = 'Could not save consultation: ' . $e->getMessage();
        }
    }
}

// Save prescription
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'save_prescription') {
    if (!csrf_verify($_POST['csrf_token'] ?? '')) {
        $errors[] = 'Invalid request.';
    }
    if (!$isExisting) {
        $errors[] = 'Please save the consultation first before adding prescriptions.';
    }

    if (empty($errors)) {
        $medNames = $_POST['medicine_name'] ?? [];
        $dosages  = $_POST['dosage'] ?? [];
        $freqs    = $_POST['frequency'] ?? [];
        $durs     = $_POST['duration_days'] ?? [];
        $insts    = $_POST['instructions'] ?? [];

        try {
            $pdo->beginTransaction();

            // Find or create prescription for this consultation
            $rx = db_fetch_one($pdo, "SELECT id FROM prescriptions WHERE consultation_id = :c LIMIT 1",
                [':c' => (int)$consultation['id']]);

            if (!$rx) {
                $pdo->prepare("INSERT INTO prescriptions (consultation_id) VALUES (:c)")
                    ->execute([':c' => (int)$consultation['id']]);
                $rxId = (int)$pdo->lastInsertId();
            } else {
                $rxId = (int)$rx['id'];
                // Clear old items (simple replace strategy)
                $pdo->prepare("DELETE FROM prescription_items WHERE prescription_id = :p")
                    ->execute([':p' => $rxId]);
            }

            $inserted = 0;
            foreach ($medNames as $i => $name) {
                $name = trim((string)$name);
                if ($name === '') continue;
                $pdo->prepare(
                    "INSERT INTO prescription_items
                     (prescription_id, medicine_name, dosage, frequency, duration_days, instructions)
                     VALUES (:r, :n, :do, :fr, :du, :in)"
                )->execute([
                    ':r'  => $rxId,
                    ':n'  => $name,
                    ':do' => trim((string)($dosages[$i] ?? '')) ?: null,
                    ':fr' => trim((string)($freqs[$i] ?? '')) ?: null,
                    ':du' => ($durs[$i] ?? '') !== '' ? (int)$durs[$i] : null,
                    ':in' => trim((string)($insts[$i] ?? '')) ?: null,
                ]);
                $inserted++;
            }

            $pdo->commit();
            $success = "Prescription saved ($inserted item(s)).";
            $rxItems = get_prescription_items($pdo, (int)$consultation['id']);
        } catch (PDOException $e) {
            $pdo->rollBack();
            $errors[] = 'Could not save prescription: ' . $e->getMessage();
        }
    }
}

require_once __DIR__ . '/../includes/header.php';
?>

<section class="page-hero">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <span class="badge bg-primary-light text-primary-custom mb-2 px-3 py-2 rounded-pill">Consultation</span>
                <h1 class="fw-bold text-dark-custom mb-1"><?php echo htmlspecialchars($appt['patient_name']); ?></h1>
                <p class="text-muted-custom mb-0">
                    Token #<?php echo (int)$appt['token_number']; ?> •
                    <?php echo date('d M Y, h:i A', strtotime($appt['appointment_date'] . ' ' . $appt['appointment_time'])); ?>
                </p>
            </div>
            <a href="/wellcare/doctor/patient_history.php?pid=<?php echo (int)$appt['patient_row_id']; ?>"
               class="btn btn-outline-custom">
                <i class="bi bi-folder2-open me-1"></i>Full History
            </a>
        </div>
    </div>
</section>

<section class="py-5">
    <div class="container">

        <?php if ($success): ?>
            <div class="alert alert-success rounded-3"><i class="bi bi-check-circle-fill me-2"></i><?php echo htmlspecialchars($success); ?></div>
        <?php endif; ?>
        <?php if (!empty($errors)): ?>
            <div class="alert alert-danger rounded-3">
                <ul class="mb-0 ps-3"><?php foreach ($errors as $e): ?><li><?php echo htmlspecialchars($e); ?></li><?php endforeach; ?></ul>
            </div>
        <?php endif; ?>

        <!-- Patient quick info -->
        <div class="info-card bg-white rounded-4 shadow-sm p-4 mb-4">
            <div class="row g-3">
                <div class="col-md-3"><small class="text-muted-custom d-block">Gender</small><strong><?php echo htmlspecialchars($appt['gender'] ?: '—'); ?></strong></div>
                <div class="col-md-3"><small class="text-muted-custom d-block">Blood Group</small><strong><?php echo htmlspecialchars($appt['blood_group'] ?: '—'); ?></strong></div>
                <div class="col-md-3"><small class="text-muted-custom d-block">Date of Birth</small><strong><?php echo $appt['date_of_birth'] ? date('d M Y', strtotime($appt['date_of_birth'])) : '—'; ?></strong></div>
                <div class="col-md-3"><small class="text-muted-custom d-block">Address</small><strong><?php echo htmlspecialchars($appt['address'] ?: '—'); ?></strong></div>
            </div>
        </div>

        <div class="row g-4">
            <!-- Consultation form -->
            <div class="col-lg-7">
                <div class="info-card bg-white rounded-4 shadow-sm p-4">
                    <h5 class="fw-bold text-dark-custom mb-3">Consultation Details</h5>
                    <form method="POST">
                        <?php echo csrf_field(); ?>
                        <input type="hidden" name="action" value="save_consultation">

                        <div class="mb-3">
                            <label class="form-label fw-medium small">Symptoms *</label>
                            <textarea name="symptoms" rows="2" class="form-control" required><?php echo htmlspecialchars($consultation['symptoms'] ?? ''); ?></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-medium small">Diagnosis *</label>
                            <textarea name="diagnosis" rows="2" class="form-control" required><?php echo htmlspecialchars($consultation['diagnosis'] ?? ''); ?></textarea>
                        </div>

                        <h6 class="text-muted-custom small text-uppercase mt-4 mb-2">Vitals</h6>
                        <div class="row g-2">
                            <div class="col-6 col-md-3">
                                <label class="form-label small">BP (mmHg)</label>
                                <input type="text" name="blood_pressure" class="form-control form-control-sm"
                                       placeholder="120/80" value="<?php echo htmlspecialchars($consultation['blood_pressure'] ?? ''); ?>">
                            </div>
                            <div class="col-6 col-md-3">
                                <label class="form-label small">Temp (°C)</label>
                                <input type="number" step="0.1" name="temperature" class="form-control form-control-sm"
                                       value="<?php echo htmlspecialchars($consultation['temperature'] ?? ''); ?>">
                            </div>
                            <div class="col-6 col-md-3">
                                <label class="form-label small">Weight (kg)</label>
                                <input type="number" step="0.01" name="weight_kg" class="form-control form-control-sm"
                                       value="<?php echo htmlspecialchars($consultation['weight_kg'] ?? ''); ?>">
                            </div>
                            <div class="col-6 col-md-3">
                                <label class="form-label small">Height (cm)</label>
                                <input type="number" step="0.01" name="height_cm" class="form-control form-control-sm"
                                       value="<?php echo htmlspecialchars($consultation['height_cm'] ?? ''); ?>">
                            </div>
                        </div>

                        <div class="mt-3 mb-3">
                            <label class="form-label fw-medium small">Clinical Notes</label>
                            <textarea name="notes" rows="2" class="form-control"><?php echo htmlspecialchars($consultation['notes'] ?? ''); ?></textarea>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-medium small">Follow-up Date</label>
                            <input type="date" name="follow_up_date" class="form-control"
                                   value="<?php echo htmlspecialchars($consultation['follow_up_date'] ?? ''); ?>">
                        </div>

                        <button type="submit" class="btn btn-primary-custom px-4 py-2">
                            <i class="bi bi-check2-circle me-1"></i><?php echo $isExisting ? 'Update Consultation' : 'Save Consultation'; ?>
                        </button>
                    </form>
                </div>
            </div>

            <!-- Prescription -->
            <div class="col-lg-5">
                <div class="info-card bg-white rounded-4 shadow-sm p-4">
                    <h5 class="fw-bold text-dark-custom mb-3">Prescription</h5>

                    <?php if (!$isExisting): ?>
                        <div class="alert alert-warning small">
                            Save consultation first to enable prescription.
                        </div>
                    <?php else: ?>
                        <form method="POST" id="rxForm">
                            <?php echo csrf_field(); ?>
                            <input type="hidden" name="action" value="save_prescription">

                            <div id="rxItems">
                                <?php if (empty($rxItems)): ?>
                                    <div class="rx-row row g-2 mb-2">
                                        <div class="col-12"><input type="text" name="medicine_name[]" class="form-control form-control-sm" placeholder="Medicine name"></div>
                                        <div class="col-6"><input type="text" name="dosage[]" class="form-control form-control-sm" placeholder="Dosage (500mg)"></div>
                                        <div class="col-6"><input type="text" name="frequency[]" class="form-control form-control-sm" placeholder="1-0-1"></div>
                                        <div class="col-6"><input type="number" name="duration_days[]" class="form-control form-control-sm" placeholder="Days"></div>
                                        <div class="col-6"><input type="text" name="instructions[]" class="form-control form-control-sm" placeholder="After meal"></div>
                                    </div>
                                <?php else: ?>
                                    <?php foreach ($rxItems as $item): ?>
                                        <div class="rx-row row g-2 mb-2">
                                            <div class="col-12"><input type="text" name="medicine_name[]" class="form-control form-control-sm" value="<?php echo htmlspecialchars($item['medicine_name']); ?>"></div>
                                            <div class="col-6"><input type="text" name="dosage[]" class="form-control form-control-sm" value="<?php echo htmlspecialchars($item['dosage'] ?? ''); ?>"></div>
                                            <div class="col-6"><input type="text" name="frequency[]" class="form-control form-control-sm" value="<?php echo htmlspecialchars($item['frequency'] ?? ''); ?>"></div>
                                            <div class="col-6"><input type="number" name="duration_days[]" class="form-control form-control-sm" value="<?php echo htmlspecialchars($item['duration_days'] ?? ''); ?>"></div>
                                            <div class="col-6"><input type="text" name="instructions[]" class="form-control form-control-sm" value="<?php echo htmlspecialchars($item['instructions'] ?? ''); ?>"></div>
                                        </div>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </div>

                            <button type="button" class="btn btn-outline-custom btn-sm mb-3" onclick="addRxRow()">
                                <i class="bi bi-plus-circle me-1"></i>Add Medicine
                            </button>

                            <button type="submit" class="btn btn-primary-custom w-100">
                                <i class="bi bi-save me-1"></i>Save Prescription
                            </button>
                        </form>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
function addRxRow() {
    const wrapper = document.getElementById('rxItems');
    const row = document.createElement('div');
    row.className = 'rx-row row g-2 mb-2';
    row.innerHTML = `
        <div class="col-12"><input type="text" name="medicine_name[]" class="form-control form-control-sm" placeholder="Medicine name"></div>
        <div class="col-6"><input type="text" name="dosage[]" class="form-control form-control-sm" placeholder="Dosage (500mg)"></div>
        <div class="col-6"><input type="text" name="frequency[]" class="form-control form-control-sm" placeholder="1-0-1"></div>
        <div class="col-6"><input type="number" name="duration_days[]" class="form-control form-control-sm" placeholder="Days"></div>
        <div class="col-6"><input type="text" name="instructions[]" class="form-control form-control-sm" placeholder="After meal"></div>
    `;
    wrapper.appendChild(row);
}
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>