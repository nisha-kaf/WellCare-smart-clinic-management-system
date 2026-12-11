<?php
require_once __DIR__ . '/../includes/auth.php';
require_role('admin');
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/csrf.php';
require_once __DIR__ . '/../includes/admin_helpers.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /wellcare/admin/specializations.php');
    exit;
}
if (!csrf_verify($_POST['csrf_token'] ?? '')) {
    header('Location: /wellcare/admin/specializations.php?delete_error=csrf');
    exit;
}

$id = (int)($_POST['id'] ?? 0);
if ($id <= 0) {
    header('Location: /wellcare/admin/specializations.php');
    exit;
}

// Safety: cannot delete if doctors are using it
$count = admin_specialization_doctor_count($pdo, $id);
if ($count > 0) {
    header('Location: /wellcare/admin/specializations.php?delete_error=has_doctors');
    exit;
}

$pdo->prepare("DELETE FROM specializations WHERE id = :id")->execute([':id' => $id]);
header('Location: /wellcare/admin/specializations.php?deleted=1');
exit;