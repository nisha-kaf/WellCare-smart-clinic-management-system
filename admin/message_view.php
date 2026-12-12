<?php
$page_title = "Message Detail - WellCare";
require_once __DIR__ . '/../includes/auth.php';
require_role('admin');
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/csrf.php';
require_once __DIR__ . '/../includes/admin_helpers.php';

$user = current_user();
$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) { header('Location: /wellcare/admin/messages.php'); exit; }

$msg = admin_get_message($pdo, $id);
if (!$msg) { header('Location: /wellcare/admin/messages.php'); exit; }

// Auto-mark as read
if (!$msg['is_read']) {
    $pdo->prepare("UPDATE contact_messages SET is_read = 1 WHERE id = :id")->execute([':id' => $id]);
    $msg['is_read'] = 1;
}

$activePage = 'messages';
require_once __DIR__ . '/../includes/header.php';
?>

<section class="page-hero">
    <div class="container">
        <a href="messages.php" class="btn btn-outline-custom btn-sm mb-3">← Inbox</a>
        <h1 class="fw-bold text-dark-custom mb-1"><?php echo htmlspecialchars($msg['subject']); ?></h1>
        <p class="text-muted-custom mb-0">
            From <strong><?php echo htmlspecialchars($msg['name']); ?></strong>
            &lt;<?php echo htmlspecialchars($msg['email']); ?>&gt;
            • <?php echo date('d M Y, h:i A', strtotime($msg['created_at'])); ?>
        </p>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="info-card bg-white rounded-4 shadow-sm p-4 p-lg-5">
                    <div class="mb-4" style="white-space: pre-wrap; line-height: 1.7;">
                        <?php echo htmlspecialchars($msg['message']); ?>
                    </div>

                    <hr>

                    <div class="d-flex flex-wrap gap-2">
                     <?php
                     $gmailUrl = 'https://mail.google.com/mail/?view=cm&fs=1'
                               . '&to=' . rawurlencode($msg['email'])
                               . '&su=' . rawurlencode('Re: ' . $msg['subject'])
                               . '&body=' . rawurlencode("\n\n--- Original message ---\n" . $msg['message']);
                     ?>
                     
                     <div class="d-flex flex-wrap gap-2">
                         <a href="<?php echo htmlspecialchars($gmailUrl); ?>" target="_blank" class="btn btn-primary-custom btn-sm">
                             <i class="bi bi-google me-1"></i>Reply via Gmail
                         </a>
                    
                         <button type="button" class="btn btn-outline-custom btn-sm" 
                                 onclick="navigator.clipboard.writeText('<?php echo htmlspecialchars($msg['email']); ?>'); this.innerHTML='<i class=\'bi bi-check2 me-1\'></i>Copied!';">
                             <i class="bi bi-clipboard me-1"></i>Copy Email
                         </button>
                     </div>

                        <form method="POST" action="message_action.php" class="d-inline">
                            <?php echo csrf_field(); ?>
                            <input type="hidden" name="action" value="mark_unread">
                            <input type="hidden" name="id" value="<?php echo (int)$msg['id']; ?>">
                            <button type="submit" class="btn btn-outline-custom btn-sm">
                                <i class="bi bi-envelope me-1"></i>Mark Unread
                            </button>
                        </form>

                        <form method="POST" action="message_action.php" class="d-inline"
                              onsubmit="return confirm('Delete this message?');">
                            <?php echo csrf_field(); ?>
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="id" value="<?php echo (int)$msg['id']; ?>">
                            <button type="submit" class="btn btn-outline-danger btn-sm">
                                <i class="bi bi-trash me-1"></i>Delete
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>