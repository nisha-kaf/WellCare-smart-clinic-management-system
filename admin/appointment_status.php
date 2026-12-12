<?php
require_once __DIR__ . '/../includes/auth.php';
require_role('admin');
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/csrf.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /wellcare/admin/appointments.php');
    exit;
}
if (!csrf_verify($_POST['csrf_token'] ?? '')) {
    header('Location: /wellcare/admin/appointments.php');
    exit;
}

$apptId    = (int)($_POST['appointment_id'] ?? 0);
$newStatus = $_POST['new_status'] ?? '';

$allowed = ['pending','confirmed','completed','cancelled','no_show'];

if ($apptId <= 0 || !in_array($newStatus, $allowed, true)) {
    header('Location: /wellcare/admin/appointments.php');
    exit;
}

$pdo->prepare("UPDATE appointments SET status = :s WHERE id = :id")
    ->execute([':s' => $newStatus, ':id' => $apptId]);

header('Location: /wellcare/admin/appointments.php?updated=1');
exit;