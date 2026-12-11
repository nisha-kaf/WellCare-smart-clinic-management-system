<?php
$page_title = "Edit Specialization - WellCare";
require_once __DIR__ . '/../includes/auth.php';
require_role('admin');
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/csrf.php';
require_once __DIR__ . '/../includes/admin_helpers.php';

$user = current_user();
$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) { header('Location: /wellcare/admin/specializations.php'); exit; }

$spec = admin_get_specialization($pdo, $id);
if (!$spec) { header('Location: /wellcare/admin/specializations.php'); exit; }

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_verify($_POST['csrf_token'] ?? '')) $errors[] = 'Invalid request.';

    $name = trim($_POST['name'] ?? '');
    $desc = trim($_POST['description'] ?? '');

    if (strlen($name) < 2 || strlen($name) > 100) $errors[] = 'Name must be 2–100 characters.';

    if (empty($errors)) {
        $exists = db_fetch_one($pdo, "SELECT id FROM specializations WHERE name = :n AND id != :id",
            [':n' => $name, ':id' => $id]);
        if ($exists) $errors[] = 'Name already in use.';
    }

    if (empty($errors)) {
        try {
            $pdo->prepare("UPDATE specializations SET name = :n, description = :d WHERE id = :id")
                ->execute([':n' => $name, ':d' => $desc ?: null, ':id' => $id]);
            header('Location: /wellcare/admin/specializations.php?updated=1');
            exit;
        } catch (PDOException $e) {
            $errors[] = 'Update failed: ' . $e->getMessage();
        }
    }
    $spec = ['name' => $name, 'description' => $desc, 'id' => $id];
}

$activePage = 'specializations';
require_once __DIR__ . '/../includes/header.php';
?>

<section class="page-hero">
    <div class="container">
        <a href="specializations.php" class="btn btn-outline-custom btn-sm mb-3">← All Specializations</a>
        <h1 class="fw-bold text-dark-custom mb-1">Edit Specialization</h1>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-6">
                <div class="info-card bg-white rounded-4 shadow-sm p-4 p-lg-5">
                    <?php if (!empty($errors)): ?>
                        <div class="alert alert-danger rounded-3">
                            <ul class="mb-0 ps-3"><?php foreach ($errors as $e): ?><li><?php echo htmlspecialchars($e); ?></li><?php endforeach; ?></ul>
                        </div>
                    <?php endif; ?>

                    <form method="POST">
                        <?php echo csrf_field(); ?>
                        <div class="mb-3">
                            <label class="form-label fw-medium small">Name *</label>
                            <input type="text" name="name" class="form-control py-2" required
                                   value="<?php echo htmlspecialchars($spec['name']); ?>">
                        </div>
                        <div class="mb-4">
                            <label class="form-label fw-medium small">Description</label>
                            <textarea name="description" rows="3" class="form-control"><?php echo htmlspecialchars($spec['description'] ?? ''); ?></textarea>
                        </div>
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary-custom px-4 py-2">Save</button>
                            <a href="specializations.php" class="btn btn-outline-custom px-4 py-2">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>