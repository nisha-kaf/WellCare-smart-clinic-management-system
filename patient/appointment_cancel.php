<?php
/**
 * Handles appointment cancellation.
 * Only POST requests accepted.
 */
require_once __DIR__ . '/../includes/auth.php';
require_role('patient');
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/csrf.php';
require_once __DIR__ . '/../includes/patient_helpers.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /wellcare/patient/appointments.php');
    exit;
}

if (!csrf_verify($_POST['csrf_token'] ?? '')) {
    header('Location: /wellcare/patient/appointments.php?cancel_error=csrf');
    exit;
}

$user = current_user();
$patient = get_patient_row($pdo, (int)$user['id']);
$patientId = (int)$patient['id'];

$apptId = (int)($_POST['appointment_id'] ?? 0);

// Fetch appointment, ensure it belongs to this patient
$appt = db_fetch_one(
    $pdo,
    "SELECT * FROM appointments WHERE id = :id AND patient_id = :pid LIMIT 1",
    [':id' => $apptId, ':pid' => $patientId]
);

if (!$appt) {
    header('Location: /wellcare/patient/appointments.php?cancel_error=notfound');
    exit;
}

if (!can_cancel_appointment($appt)) {
    header('Location: /wellcare/patient/appointments.php?cancel_error=rule');
    exit;
}

// Cancel
$pdo->prepare(
    "UPDATE appointments SET status = 'cancelled' WHERE id = :id AND patient_id = :pid"
)->execute([':id' => $apptId, ':pid' => $patientId]);

header('Location: /wellcare/patient/appointments.php?cancelled=1');
exit;