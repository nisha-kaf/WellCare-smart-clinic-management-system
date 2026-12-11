<?php
$page_title = "Add Specialization - WellCare";
require_once __DIR__ . '/../includes/auth.php';
require_role('admin');
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/csrf.php';

$user = current_user();
$errors = [];
$old = ['name' => '', 'description' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_verify($_POST['csrf_token'] ?? '')) $errors[] = 'Invalid request.';

    $name = trim($_POST['name'] ?? '');
    $desc = trim($_POST['description'] ?? '');
    $old = ['name' => $name, 'description' => $desc];

    if (strlen($name) < 2 || strlen($name) > 100) $errors[] = 'Name must be 2–100 characters.';

    if (empty($errors)) {
        $exists = db_fetch_one($pdo, "SELECT id FROM specializations WHERE name = :n", [':n' => $name]);
        if ($exists) $errors[] = 'Specialization with this name already exists.';
    }

    if (empty($errors)) {
        try {
            $pdo->prepare("INSERT INTO specializations (name, description) VALUES (:n, :d)")
                ->execute([':n' => $name, ':d' => $desc ?: null]);
            header('Location: /wellcare/admin/specializations.php?added=1');
            exit;
        } catch (PDOException $e) {
            $errors[] = 'Could not add: ' . $e->getMessage();
        }
    }
}

$activePage = 'specializations';
require_once __DIR__ . '/../includes/header.php';
?>

<section class="page-hero">
    <div class="container">
        <a href="specializations.php" class="btn btn-outline-custom btn-sm mb-3">← All Specializations</a>
        <h1 class="fw-bold text-dark-custom mb-1">Add Specialization</h1>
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
                                   value="<?php echo htmlspecialchars($old['name']); ?>">
                        </div>
                        <div class="mb-4">
                            <label class="form-label fw-medium small">Description</label>
                            <textarea name="description" rows="3" class="form-control"><?php echo htmlspecialchars($old['description']); ?></textarea>
                        </div>
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary-custom px-4 py-2">Add</button>
                            <a href="specializations.php" class="btn btn-outline-custom px-4 py-2">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>