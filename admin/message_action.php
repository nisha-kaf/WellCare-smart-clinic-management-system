<?php
require_once __DIR__ . '/../includes/auth.php';
require_role('admin');
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/csrf.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /wellcare/admin/messages.php');
    exit;
}
if (!csrf_verify($_POST['csrf_token'] ?? '')) {
    header('Location: /wellcare/admin/messages.php');
    exit;
}

$id     = (int)($_POST['id'] ?? 0);
$action = $_POST['action'] ?? '';

if ($id <= 0) {
    header('Location: /wellcare/admin/messages.php');
    exit;
}

switch ($action) {
    case 'delete':
        $pdo->prepare("DELETE FROM contact_messages WHERE id = :id")->execute([':id' => $id]);
        header('Location: /wellcare/admin/messages.php?deleted=1');
        break;

    case 'mark_read':
        $pdo->prepare("UPDATE contact_messages SET is_read = 1 WHERE id = :id")->execute([':id' => $id]);
        header('Location: /wellcare/admin/messages.php?marked=read');
        break;

    case 'mark_unread':
        $pdo->prepare("UPDATE contact_messages SET is_read = 0 WHERE id = :id")->execute([':id' => $id]);
        header('Location: /wellcare/admin/messages.php?marked=unread');
        break;

    default:
        header('Location: /wellcare/admin/messages.php');
}
exit;