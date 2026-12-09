<?php
$page_title = "Book Appointment - WellCare";
require_once __DIR__ . '/../includes/auth.php';
require_role('patient');
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/csrf.php';
require_once __DIR__ . '/../includes/patient_helpers.php';

$user = current_user();
$patient = get_patient_row($pdo, (int)$user['id']);
$patientId = (int)$patient['id'];

$doctors = get_active_doctors($pdo);

$errors = [];
$success = '';
$old = ['doctor_id' => '', 'appointment_date' => '', 'appointment_time' => '', 'reason' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_verify($_POST['csrf_token'] ?? '')) {
        $errors[] = 'Invalid request. Please try again.';
    }

    $doctorId = (int)($_POST['doctor_id'] ?? 0);
    $date     = trim($_POST['appointment_date'] ?? '');
    $time     = trim($_POST['appointment_time'] ?? '');
    $reason   = trim($_POST['reason'] ?? '');

    $old['doctor_id'] = $doctorId;
    $old['appointment_date'] = $date;
    $old['appointment_time'] = $time;
    $old['reason'] = $reason;

    // Basic validations
    if ($doctorId <= 0) $errors[] = 'Please choose a doctor.';
    if ($date === '') $errors[] = 'Please choose a date.';
    if ($time === '') $errors[] = 'Please choose a time.';

    if ($date !== '') {
        $today = date('Y-m-d');
        if ($date < $today) {
            $errors[] = 'Appointment date cannot be in the past.';
        }
    }

    // Verify doctor exists
    if ($doctorId > 0) {
        $doc = db_fetch_one($pdo, "SELECT id FROM doctors WHERE id = :id AND is_available = 1", [':id' => $doctorId]);
        if (!$doc) $errors[] = 'Selected doctor is not available.';
    }

    // Duplicate slot check (basic; full algorithm in Phase 8)
    if (empty($errors)) {
        $dup = db_fetch_one(
            $pdo,
            "SELECT id FROM appointments
             WHERE doctor_id = :d AND appointment_date = :dt AND appointment_time = :tm
             AND status IN ('pending','confirmed')",
            [':d' => $doctorId, ':dt' => $date, ':tm' => $time]
        );
        if ($dup) {
            $errors[] = 'That slot is already taken. Please choose another time.';
        }
    }

    if (empty($errors)) {
        try {
            $pdo->beginTransaction();

            // Generate daily token (basic; full algorithm in Phase 8)
            $stmt = $pdo->prepare(
                "SELECT COALESCE(MAX(token_number), 0) + 1
                 FROM appointments
                 WHERE appointment_date = :dt
                 FOR UPDATE"
            );
            $stmt->execute([':dt' => $date]);
            $token = (int) $stmt->fetchColumn();

            $ins = $pdo->prepare(
                "INSERT INTO appointments
                 (patient_id, doctor_id, appointment_date, appointment_time, token_number, status, reason)
                 VALUES (:pid, :did, :dt, :tm, :tok, 'pending', :r)"
            );
            $ins->execute([
                ':pid' => $patientId,
                ':did' => $doctorId,
                ':dt'  => $date,
                ':tm'  => $time,
                ':tok' => $token,
                ':r'   => $reason ?: null,
            ]);

            $pdo->commit();

            $success = "Appointment booked! Your token number is #{$token}. Please arrive 10 minutes early.";
            $old = ['doctor_id' => '', 'appointment_date' => '', 'appointment_time' => '', 'reason' => ''];
        } catch (PDOException $e) {
            $pdo->rollBack();
            $errors[] = 'Could not book appointment. Please try again.';
        }
    }
}

$activePage = 'book';
require_once __DIR__ . '/../includes/header.php';
?>

<section class="page-hero">
    <div class="container">
        <span class="badge bg-primary-light text-primary-custom mb-2 px-3 py-2 rounded-pill">Book</span>
        <h1 class="fw-bold text-dark-custom mb-1">Book an Appointment</h1>
        <p class="text-muted-custom mb-0">Choose a doctor, date, and time that suits you.</p>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-3">
                <?php require __DIR__ . '/../includes/patient_sidebar.php'; ?>
            </div>

            <div class="col-lg-9">
                <div class="info-card bg-white rounded-4 shadow-sm p-4 p-lg-5">

                    <?php if ($success): ?>
                        <div class="alert alert-success rounded-3">
                            <i class="bi bi-check-circle-fill me-2"></i><?php echo htmlspecialchars($success); ?>
                            <br><a href="/wellcare/patient/appointments.php" class="fw-bold">View my appointments →</a>
                        </div>
                    <?php endif; ?>

                    <?php if (!empty($errors)): ?>
                        <div class="alert alert-danger rounded-3">
                            <ul class="mb-0 ps-3">
                                <?php foreach ($errors as $e): ?>
                                    <li><?php echo htmlspecialchars($e); ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                    <form method="POST" action="book_appointment.php" novalidate id="appointmentForm">
                        <?php echo csrf_field(); ?>

                        <div class="mb-3">
                            <label class="form-label fw-medium small">Doctor *</label>
                            <select name="doctor_id" class="form-select py-2" required>
                                <option value="">— Choose a doctor —</option>
                                <?php foreach ($doctors as $d): ?>
                                    <option value="<?php echo (int)$d['id']; ?>"
                                        <?php echo ($old['doctor_id'] == $d['id']) ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($d['doctor_name']); ?>
                                        — <?php echo htmlspecialchars($d['specialization']); ?>
                                        (Rs. <?php echo number_format((float)$d['consultation_fee'], 2); ?>)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-medium small">Date *</label>
                                <input type="date" name="appointment_date" class="form-control py-2"
                                       min="<?php echo date('Y-m-d'); ?>"
                                       value="<?php echo htmlspecialchars($old['appointment_date']); ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-medium small">Time *</label>
                                <input type="time" name="appointment_time" class="form-control py-2"
                                       value="<?php echo htmlspecialchars($old['appointment_time']); ?>" required>
                                <small class="text-muted-custom">Clinic hours: 9:00 AM – 5:00 PM</small>
                            </div>
                        </div>

                        <div class="mb-4 mt-3">
                            <label class="form-label fw-medium small">Reason for Visit</label>
                            <textarea name="reason" rows="3" class="form-control"
                                      maxlength="255" placeholder="e.g. Chest pain, general checkup..."><?php echo htmlspecialchars($old['reason']); ?></textarea>
                        </div>

                        <button type="submit" class="btn btn-primary-custom px-4 py-2">
                            <i class="bi bi-check2-circle me-2"></i>Confirm Booking
                        </button>
                    </form>

                    <div class="alert alert-info mt-4 mb-0 small">
                        <i class="bi bi-info-circle me-1"></i>
                        <strong>Note:</strong> Full scheduling checks (doctor availability, overlap prevention) will be added in Phase 8. Currently only basic conflict prevention is applied.
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>