<?php
$page_title = "Edit Doctor - WellCare";
require_once __DIR__ . '/../includes/auth.php';
require_role('admin');
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/csrf.php';
require_once __DIR__ . '/../includes/admin_helpers.php';

$user = current_user();
$doctorId = (int)($_GET['id'] ?? 0);
if ($doctorId <= 0) {
    header('Location: /wellcare/admin/doctors.php');
    exit;
}

$doctor = admin_get_doctor($pdo, $doctorId);
if (!$doctor) {
    header('Location: /wellcare/admin/doctors.php');
    exit;
}

$specializations = admin_specializations_list($pdo);
$errors = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_verify($_POST['csrf_token'] ?? '')) {
        $errors[] = 'Invalid request.';
    }

    $full_name = trim($_POST['full_name'] ?? '');
    $phone     = trim($_POST['phone'] ?? '');
    $specId    = (int)($_POST['specialization_id'] ?? 0);
    $qual      = trim($_POST['qualification'] ?? '');
    $exp       = (int)($_POST['experience_years'] ?? 0);
    $fee       = (float)($_POST['consultation_fee'] ?? 0);
    $bio       = trim($_POST['bio'] ?? '');
    $available = isset($_POST['is_available']) ? 1 : 0;
    $newPassword = $_POST['new_password'] ?? '';

    if (strlen($full_name) < 3) $errors[] = 'Name too short.';
    if ($specId <= 0) $errors[] = 'Please choose a specialization.';
    if ($exp < 0 || $exp > 60) $errors[] = 'Experience must be 0–60.';
    if ($fee < 0) $errors[] = 'Fee cannot be negative.';
    if ($newPassword !== '' && strlen($newPassword) < 8) {
        $errors[] = 'New password must be at least 8 characters.';
    }

    if (empty($errors)) {
        try {
            $pdo->beginTransaction();

            $pdo->prepare(
                "UPDATE users SET full_name = :n, phone = :p WHERE id = :id"
            )->execute([':n' => $full_name, ':p' => $phone ?: null, ':id' => $doctor['user_id']]);

            if ($newPassword !== '') {
                $hash = password_hash($newPassword, PASSWORD_DEFAULT);
                $pdo->prepare("UPDATE users SET password_hash = :h WHERE id = :id")
                    ->execute([':h' => $hash, ':id' => $doctor['user_id']]);
            }

            $pdo->prepare(
                "UPDATE doctors
                 SET specialization_id = :sp, qualification = :q, experience_years = :e,
                     consultation_fee = :f, bio = :b, is_available = :a
                 WHERE id = :id"
            )->execute([
                ':sp' => $specId, ':q' => $qual ?: null, ':e' => $exp,
                ':f' => $fee, ':b' => $bio ?: null, ':a' => $available,
                ':id' => $doctorId,
            ]);

            $pdo->commit();
            $success = 'Doctor updated successfully.';
            $doctor = admin_get_doctor($pdo, $doctorId); // refresh
        } catch (PDOException $ex) {
            $pdo->rollBack();
            $errors[] = 'Update failed: ' . $ex->getMessage();
        }
    }
}

$activePage = 'doctors';
require_once __DIR__ . '/../includes/header.php';
?>

<section class="page-hero">
    <div class="container">
        <a href="doctors.php" class="btn btn-outline-custom btn-sm mb-3">← All Doctors</a>
        <h1 class="fw-bold text-dark-custom mb-1">Edit Doctor</h1>
        <p class="text-muted-custom mb-0"><?php echo htmlspecialchars($doctor['full_name']); ?></p>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="info-card bg-white rounded-4 shadow-sm p-4 p-lg-5">
                    <?php if ($success): ?>
                        <div class="alert alert-success rounded-3">
                            <i class="bi bi-check-circle-fill me-2"></i><?php echo htmlspecialchars($success); ?>
                        </div>
                    <?php endif; ?>
                    <?php if (!empty($errors)): ?>
                        <div class="alert alert-danger rounded-3">
                            <ul class="mb-0 ps-3">
                                <?php foreach ($errors as $e): ?><li><?php echo htmlspecialchars($e); ?></li><?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                    <form method="POST" novalidate>
                        <?php echo csrf_field(); ?>

                        <h6 class="text-muted-custom small text-uppercase mb-3">Account</h6>
                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label class="form-label fw-medium small">Full Name *</label>
                                <input type="text" name="full_name" class="form-control py-2" required
                                       value="<?php echo htmlspecialchars($doctor['full_name']); ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-medium small">Email (read-only)</label>
                                <input type="email" class="form-control py-2" readonly
                                       value="<?php echo htmlspecialchars($doctor['email']); ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-medium small">Phone</label>
                                <input type="text" name="phone" class="form-control py-2"
                                       value="<?php echo htmlspecialchars($doctor['phone'] ?? ''); ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-medium small">New Password (leave blank to keep)</label>
                                <input type="password" name="new_password" class="form-control py-2"
                                       placeholder="Min 8 characters">
                            </div>
                        </div>

                        <h6 class="text-muted-custom small text-uppercase mb-3">Professional Info</h6>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-medium small">Specialization *</label>
                                <select name="specialization_id" class="form-select py-2" required>
                                    <?php foreach ($specializations as $s): ?>
                                        <option value="<?php echo (int)$s['id']; ?>"
                                            <?php echo ((int)$doctor['specialization_id'] === (int)$s['id']) ? 'selected' : ''; ?>>
                                            <?php echo htmlspecialchars($s['name']); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-medium small">Qualification</label>
                                <input type="text" name="qualification" class="form-control py-2"
                                       value="<?php echo htmlspecialchars($doctor['qualification'] ?? ''); ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-medium small">Experience (years)</label>
                                <input type="number" name="experience_years" class="form-control py-2"
                                       min="0" max="60" value="<?php echo (int)$doctor['experience_years']; ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-medium small">Consultation Fee (Rs.)</label>
                                <input type="number" step="0.01" name="consultation_fee" class="form-control py-2"
                                       min="0" value="<?php echo htmlspecialchars($doctor['consultation_fee']); ?>">
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-medium small">Bio</label>
                                <textarea name="bio" rows="3" class="form-control"><?php echo htmlspecialchars($doctor['bio'] ?? ''); ?></textarea>
                            </div>
                            <div class="col-12">
                                <div class="form-check">
                                    <input type="checkbox" name="is_available" id="avail" class="form-check-input"
                                        <?php echo $doctor['is_available'] ? 'checked' : ''; ?>>
                                    <label for="avail" class="form-check-label small">Available for booking</label>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex gap-2 mt-4">
                            <button type="submit" class="btn btn-primary-custom px-4 py-2">
                                <i class="bi bi-check2-circle me-2"></i>Save Changes
                            </button>
                            <a href="doctors.php" class="btn btn-outline-custom px-4 py-2">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>