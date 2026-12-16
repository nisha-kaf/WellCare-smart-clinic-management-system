<?php
$page_title = "Book Appointment - WellCare";
require_once __DIR__ . '/../includes/auth.php';
require_role('patient');
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/csrf.php';
require_once __DIR__ . '/../includes/patient_helpers.php';
require_once __DIR__ . '/../includes/scheduling_helpers.php';

$user = current_user();
$patient = get_patient_row($pdo, (int)$user['id']);
$patientId = (int)$patient['id'];

$doctors = get_active_doctors($pdo);

$errors = [];
$success = '';
$tokenInfo = null;
$old = ['doctor_id' => '', 'appointment_date' => '', 'appointment_time' => '', 'reason' => ''];

// For dynamic slot display
$selectedDoctor = (int)($old['doctor_id'] ?? 0);
$selectedDate   = $old['appointment_date'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_verify($_POST['csrf_token'] ?? '')) {
        $errors[] = 'Invalid request. Please try again.';
    }

    $doctorId = (int)($_POST['doctor_id'] ?? 0);
    $date     = trim($_POST['appointment_date'] ?? '');
    $time     = trim($_POST['appointment_time'] ?? '');
    $reason   = trim($_POST['reason'] ?? '');

    $old = compact('doctorId', 'date', 'time', 'reason');
    $old = [
        'doctor_id' => $doctorId,
        'appointment_date' => $date,
        'appointment_time' => $time,
        'reason' => $reason,
    ];

    $selectedDoctor = $doctorId;
    $selectedDate   = $date;

    // Basic validations
    if ($doctorId <= 0) $errors[] = 'Please choose a doctor.';
    if ($date === '')   $errors[] = 'Please choose a date.';
    if ($time === '')   $errors[] = 'Please choose a time.';

    if ($date !== '' && $date < date('Y-m-d')) {
        $errors[] = 'Appointment date cannot be in the past.';
    }

    // Doctor exists & available?
    if ($doctorId > 0) {
        $doc = db_fetch_one($pdo, "SELECT id FROM doctors WHERE id = :id AND is_available = 1", [':id' => $doctorId]);
        if (!$doc) $errors[] = 'Selected doctor is not available.';
    }

    // **Algorithm 1: Doctor schedule check**
    if (empty($errors) && $doctorId > 0 && $date && $time) {
        if (!is_doctor_available($pdo, $doctorId, $date, $time)) {
            $errors[] = 'Doctor is not available on this date/time. Please choose another slot.';
        }
    }

    // **Algorithm 3 & 4: Booking with transaction**
    if (empty($errors)) {
        try {
            $pdo->beginTransaction();

            // **Lock existing appointments for this doctor/date**
            $lock = $pdo->prepare(
                "SELECT id, appointment_time, patient_id
                 FROM appointments
                 WHERE doctor_id = :d AND appointment_date = :dt
                   AND status IN ('pending','confirmed')
                 FOR UPDATE"
            );
            $lock->execute([':d' => $doctorId, ':dt' => $date]);
            $existing = $lock->fetchAll();

            // **Overlap check**
            foreach ($existing as $e) {
                if ($e['appointment_time'] === $time) {
                    $pdo->rollBack();
                    $errors[] = 'That slot was just taken. Please choose another time.';
                    break;
                }
            }

            // **Duplicate check**
            if (empty($errors)) {
                foreach ($existing as $e) {
                    if ((int)$e['patient_id'] === $patientId) {
                        $pdo->rollBack();
                        $errors[] = 'You already have an appointment with this doctor on this date.';
                        break;
                    }
                }
            }

            // **Token generation**
            if (empty($errors)) {
                $tokenStmt = $pdo->prepare(
                    "SELECT COALESCE(MAX(token_number), 0) + 1
                     FROM appointments
                     WHERE appointment_date = :dt
                     FOR UPDATE"
                );
                $tokenStmt->execute([':dt' => $date]);
                $token = (int) $tokenStmt->fetchColumn();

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

                $success = "Appointment booked successfully!";
                $tokenInfo = ['token' => $token, 'date' => $date, 'time' => $time];
                $old = ['doctor_id' => '', 'appointment_date' => '', 'appointment_time' => '', 'reason' => ''];
                $selectedDoctor = 0;
                $selectedDate   = '';
            }
        } catch (PDOException $e) {
            if ($pdo->inTransaction()) $pdo->rollBack();
            $errors[] = 'Could not book appointment. Please try again.';
        }
    }
}

// Get slots for selected doctor/date (for showing available slots)
$availableSlots = [];
if ($selectedDoctor > 0 && $selectedDate) {
    $availableSlots = generate_doctor_slots($pdo, $selectedDoctor, $selectedDate);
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

                <?php if ($success && $tokenInfo): ?>
                    <div class="alert alert-success rounded-3">
                        <h5 class="fw-bold mb-2"><i class="bi bi-check-circle-fill me-2"></i>Appointment Confirmed!</h5>
                        <p class="mb-1"><?php echo htmlspecialchars($success); ?></p>
                        <p class="mb-0">
                            Your token number: <span class="token-pill">#<?php echo (int)$tokenInfo['token']; ?></span>
                            for <strong><?php echo date('d M Y', strtotime($tokenInfo['date'])); ?></strong>
                            at <strong><?php echo date('h:i A', strtotime($tokenInfo['time'])); ?></strong>
                        </p>
                        <a href="/wellcare/patient/appointments.php" class="fw-bold small">View my appointments →</a>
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

                <div class="info-card bg-white rounded-4 shadow-sm p-4 p-lg-5">
                    <form method="POST" action="book_appointment.php" novalidate id="appointmentForm">
                        <?php echo csrf_field(); ?>

                        <div class="mb-3">
                            <label class="form-label fw-medium small">Doctor *</label>
                            <select name="doctor_id" id="doctorSelect" class="form-select py-2" required
                                    onchange="this.form.submit()">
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
                            <small class="text-muted-custom">Selecting a doctor will show available slots.</small>
                        </div>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-medium small">Date *</label>
                                <input type="date" name="appointment_date" id="dateInput" class="form-control py-2"
                                       min="<?php echo date('Y-m-d'); ?>"
                                       value="<?php echo htmlspecialchars($old['appointment_date']); ?>" required
                                       onchange="this.form.submit()">
                            </div>
                        </div>

                        <?php if (!empty($availableSlots)): ?>
                            <div class="mt-4">
                                <label class="form-label fw-medium small">Available Slots</label>
                                <div class="slot-grid">
                                    <?php foreach ($availableSlots as $slot): ?>
                                        <label class="slot-option <?php echo $slot['available'] ? '' : 'slot-disabled'; ?>">
                                            <input type="radio" name="appointment_time" value="<?php echo $slot['time']; ?>"
                                                <?php echo ($old['appointment_time'] === $slot['time']) ? 'checked' : ''; ?>
                                                <?php echo $slot['available'] ? '' : 'disabled'; ?>
                                                required>
                                            <span class="slot-label"><?php echo $slot['label']; ?></span>
                                        </label>
                                    <?php endforeach; ?>
                                </div>
                                <small class="text-muted-custom mt-2 d-block">
                                    <span class="badge bg-primary-light text-primary-custom">Free</span>
                                    <span class="badge bg-secondary ms-1">Booked</span>
                                </small>
                            </div>
                        <?php elseif ($selectedDoctor > 0 && $selectedDate): ?>
                            <div class="alert alert-warning mt-4 mb-0">
                                <i class="bi bi-exclamation-circle me-1"></i>
                                No available slots for this date. Doctor may not work on this day. Please choose another date.
                            </div>
                        <?php endif; ?>

                        <div class="mb-4 mt-3">
                            <label class="form-label fw-medium small">Reason for Visit</label>
                            <textarea name="reason" rows="3" class="form-control"
                                      maxlength="255" placeholder="e.g. Chest pain, general checkup..."><?php echo htmlspecialchars($old['reason']); ?></textarea>
                        </div>

                        <button type="submit" class="btn btn-primary-custom px-4 py-2">
                            <i class="bi bi-check2-circle me-2"></i>Confirm Booking
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>