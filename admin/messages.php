<?php
$page_title = "Contact Messages - WellCare";
require_once __DIR__ . '/../includes/auth.php';
require_role('admin');
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/csrf.php';
require_once __DIR__ . '/../includes/admin_helpers.php';

$user = current_user();
$filter = $_GET['filter'] ?? 'all';
$search = trim($_GET['q'] ?? '');
$messages = admin_get_messages($pdo, $filter, $search);

$activePage = 'messages';
require_once __DIR__ . '/../includes/header.php';
?>

<section class="page-hero">
    <div class="container">
        <span class="badge bg-primary-light text-primary-custom mb-2 px-3 py-2 rounded-pill">Inbox</span>
        <h1 class="fw-bold text-dark-custom mb-1">Contact Messages</h1>
        <p class="text-muted-custom mb-0">Messages submitted from the public contact form.</p>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-3">
                <?php require __DIR__ . '/../includes/admin_sidebar.php'; ?>
            </div>

            <div class="col-lg-9">
                <?php if (isset($_GET['marked'])): ?>
                    <div class="alert alert-success rounded-3"><i class="bi bi-check-circle-fill me-2"></i>Message marked as <?php echo $_GET['marked'] === 'read' ? 'read' : 'unread'; ?>.</div>
                <?php endif; ?>
                <?php if (isset($_GET['deleted'])): ?>
                    <div class="alert alert-success rounded-3"><i class="bi bi-check-circle-fill me-2"></i>Message deleted.</div>
                <?php endif; ?>

                <!-- Tabs + search -->
                <div class="info-card bg-white rounded-4 shadow-sm p-3 mb-4">
                    <div class="d-flex flex-wrap gap-2 mb-3">
                        <a href="?filter=all"    class="btn btn-sm <?php echo $filter === 'all' ? 'btn-primary-custom' : 'btn-outline-custom'; ?>">All</a>
                        <a href="?filter=unread" class="btn btn-sm <?php echo $filter === 'unread' ? 'btn-primary-custom' : 'btn-outline-custom'; ?>">Unread</a>
                        <a href="?filter=read"   class="btn btn-sm <?php echo $filter === 'read' ? 'btn-primary-custom' : 'btn-outline-custom'; ?>">Read</a>
                    </div>
                    <form method="GET" class="row g-2">
                        <input type="hidden" name="filter" value="<?php echo htmlspecialchars($filter); ?>">
                        <div class="col-md-9">
                            <input type="text" name="q" class="form-control form-control-sm"
                                   placeholder="Search by name, email, subject..."
                                   value="<?php echo htmlspecialchars($search); ?>">
                        </div>
                        <div class="col-md-3 d-flex gap-2">
                            <button class="btn btn-primary-custom btn-sm w-100" type="submit">
                                <i class="bi bi-search me-1"></i>Search
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Messages list -->
                <div class="info-card bg-white rounded-4 shadow-sm p-4">
                    <h5 class="fw-bold text-dark-custom mb-3">
                        Messages
                        <span class="badge bg-primary-light text-primary-custom ms-2"><?php echo count($messages); ?></span>
                    </h5>

                    <?php if (empty($messages)): ?>
                        <div class="text-center py-4">
                            <i class="bi bi-envelope-open text-muted-custom fs-1"></i>
                            <p class="text-muted-custom mt-2 mb-0">No messages found.</p>
                        </div>
                    <?php else: ?>
                        <div class="message-list">
                            <?php foreach ($messages as $m): ?>
                                <div class="message-item p-3 mb-2 rounded-3 <?php echo $m['is_read'] ? 'bg-light' : 'bg-white border'; ?>">
                                    <div class="d-flex justify-content-between align-items-start gap-2">
                                        <div class="flex-grow-1">
                                            <div class="d-flex align-items-center gap-2 mb-1">
                                                <?php if (!$m['is_read']): ?>
                                                    <span class="badge bg-danger" style="font-size:0.6rem;">NEW</span>
                                                <?php endif; ?>
                                                <strong><?php echo htmlspecialchars($m['name']); ?></strong>
                                                <small class="text-muted-custom">&lt;<?php echo htmlspecialchars($m['email']); ?>&gt;</small>
                                            </div>
                                            <div class="fw-medium text-dark-custom"><?php echo htmlspecialchars($m['subject']); ?></div>
                                            <div class="text-muted-custom small mt-1" style="max-height:2.8em; overflow:hidden;">
                                                <?php echo htmlspecialchars(substr($m['message'], 0, 120)); ?><?php echo strlen($m['message']) > 120 ? '...' : ''; ?>
                                            </div>
                                            <div class="text-muted-custom small mt-1">
                                                <i class="bi bi-clock me-1"></i><?php echo date('d M Y, h:i A', strtotime($m['created_at'])); ?>
                                            </div>
                                        </div>
                                        <div class="d-flex flex-column gap-1">
                                            <a href="message_view.php?id=<?php echo (int)$m['id']; ?>" class="btn btn-sm btn-primary-custom">
                                                <i class="bi bi-envelope-open"></i>
                                            </a>
                                            <form method="POST" action="message_action.php" onsubmit="return confirm('Delete this message?');">
                                                <?php echo csrf_field(); ?>
                                                <input type="hidden" name="action" value="delete">
                                                <input type="hidden" name="id" value="<?php echo (int)$m['id']; ?>">
                                                <button type="submit" class="btn btn-sm btn-outline-danger w-100">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>