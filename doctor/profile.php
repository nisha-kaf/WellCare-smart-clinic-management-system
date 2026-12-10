<?php
$page_title = "My Profile - WellCare";
require_once __DIR__ . '/../includes/auth.php';
require_role('doctor');
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/csrf.php';
require_once __DIR__ . '/../includes/doctor_helpers.php';

$user = current_user();
$doctor = get_doctor_row($pdo, (int)$user['id']);
$doctorId = (int)$doctor['id'];

$errors = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_verify($_POST['csrf_token'] ?? '')) {
        $errors[] = 'Invalid request.';
    }

    $full_name  = trim($_POST['full_name'] ?? '');
    $phone      = trim($_POST['phone'] ?? '');
    $qual       = trim($_POST['qualification'] ?? '');
    $exp        = (int)($_POST['experience_years'] ?? 0);
    $fee        = (float)($_POST['consultation_fee'] ?? 0);
    $bio        = trim($_POST['bio'] ?? '');
    $available  = isset($_POST['is_available']) ? 1 : 0;

    if (strlen($full_name) < 3) $errors[] = 'Name is too short.';
    if ($fee < 0) $errors[] = 'Fee cannot be negative.';
    if ($exp < 0) $errors[] = 'Experience cannot be negative.';

    if (empty($errors)) {
        try {
            $pdo->beginTransaction();
            $pdo->prepare("UPDATE users SET full_name = :n, phone = :p WHERE id = :id")
                ->execute([':n' => $full_name, ':p' => $phone ?: null, ':id' => $user['id']]);

            $pdo->prepare(
                "UPDATE doctors
                 SET qualification = :q, experience_years = :e, consultation_fee = :f,
                     bio = :b, is_available = :a
                 WHERE id = :id"
            )->execute([
                ':q' => $qual ?: null, ':e' => $exp, ':f' => $fee,
                ':b' => $bio ?: null, ':a' => $available, ':id' => $doctorId,
            ]);
            $pdo->commit();
            $_SESSION['user_name'] = $full_name;
            $success = 'Profile updated.';
            $doctor = get_doctor_row($pdo, (int)$user['id']);
            $user['name'] = $full_name;
        } catch (PDOException $e) {
            $pdo->rollBack();
            $errors[] = 'Update failed.';
        }
    }
}

$activePage = 'profile';
require_once __DIR__ . '/../includes/header.php';
?>

<section class="page-hero">
    <div class="container">
        <span class="badge bg-primary-light text-primary-custom mb-2 px-3 py-2 rounded-pill">Profile</span>
        <h1 class="fw-bold text-dark-custom mb-1">My Profile</h1>
        <p class="text-muted-custom mb-0">Update your professional details.</p>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-3"><?php require __DIR__ . '/../includes/doctor_sidebar.php'; ?></div>
            <div class="col-lg-9">
                <div class="info-card bg-white rounded-4 shadow-sm p-4 p-lg-5">
                    <?php if ($success): ?><div class="alert alert-success rounded-3"><i class="bi bi-check-circle-fill me-2"></i><?php echo htmlspecialchars($success); ?></div><?php endif; ?>
                    <?php if (!empty($errors)): ?>
                        <div class="alert alert-danger rounded-3"><ul class="mb-0 ps-3"><?php foreach ($errors as $e): ?><li><?php echo htmlspecialchars($e); ?></li><?php endforeach; ?></ul></div>
                    <?php endif; ?>

                    <form method="POST">
                        <?php echo csrf_field(); ?>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label small fw-medium">Full Name *</label>
                                <input type="text" name="full_name" class="form-control" required value="<?php echo htmlspecialchars($doctor['doctor_name']); ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-medium">Email (read-only)</label>
                                <input type="email" class="form-control" value="<?php echo htmlspecialchars($doctor['email']); ?>" readonly>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-medium">Phone</label>
                                <input type="text" name="phone" class="form-control" value="<?php echo htmlspecialchars($doctor['phone'] ?? ''); ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-medium">Specialization (read-only)</label>
                                <input type="text" class="form-control" value="<?php echo htmlspecialchars($doctor['specialization']); ?>" readonly>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-medium">Qualification</label>
                                <input type="text" name="qualification" class="form-control" value="<?php echo htmlspecialchars($doctor['qualification'] ?? ''); ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-medium">Experience (years)</label>
                                <input type="number" name="experience_years" class="form-control" min="0" value="<?php echo (int)$doctor['experience_years']; ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-medium">Consultation Fee (Rs.)</label>
                                <input type="number" step="0.01" name="consultation_fee" class="form-control" min="0" value="<?php echo htmlspecialchars($doctor['consultation_fee']); ?>">
                            </div>
                            <div class="col-md-6 d-flex align-items-end">
                                <div class="form-check">
                                    <input type="checkbox" name="is_available" id="avail" class="form-check-input" <?php echo $doctor['is_available'] ? 'checked' : ''; ?>>
                                    <label for="avail" class="form-check-label small">Available for booking</label>
                                </div>
                            </div>
                            <div class="col-12">
                                <label class="form-label small fw-medium">Bio / About</label>
                                <textarea name="bio" rows="3" class="form-control"><?php echo htmlspecialchars($doctor['bio'] ?? ''); ?></textarea>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary-custom mt-4 px-4 py-2">
                            <i class="bi bi-check2-circle me-1"></i>Save Changes
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>