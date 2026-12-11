<?php
require_once __DIR__ . '/../includes/auth.php';
require_role('admin');
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/csrf.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /wellcare/admin/patients.php');
    exit;
}

if (!csrf_verify($_POST['csrf_token'] ?? '')) {
    header('Location: /wellcare/admin/patients.php?error=csrf');
    exit;
}

$patientId = (int)($_POST['patient_id'] ?? 0);
if ($patientId <= 0) {
    header('Location: /wellcare/admin/patients.php');
    exit;
}

// Get patient's user_id and current state
$row = db_fetch_one($pdo, "SELECT p.id, u.id AS user_id, u.is_active
                            FROM patients p JOIN users u ON p.user_id = u.id
                            WHERE p.id = :id", [':id' => $patientId]);
if (!$row) {
    header('Location: /wellcare/admin/patients.php');
    exit;
}

$newState = $row['is_active'] ? 0 : 1;
$pdo->prepare("UPDATE users SET is_active = :s WHERE id = :id")
    ->execute([':s' => $newState, ':id' => $row['user_id']]);

header('Location: /wellcare/admin/patients.php?toggled=1');
exit;