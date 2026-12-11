<?php
$page_title = "Add Doctor - WellCare";
require_once __DIR__ . '/../includes/auth.php';
require_role('admin');
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/csrf.php';
require_once __DIR__ . '/../includes/admin_helpers.php';

$user = current_user();
$specializations = admin_specializations_list($pdo);

$errors = [];
$old = [
    'full_name' => '', 'email' => '', 'phone' => '',
    'specialization_id' => '', 'qualification' => '',
    'experience_years' => 0, 'consultation_fee' => 0, 'bio' => '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_verify($_POST['csrf_token'] ?? '')) {
        $errors[] = 'Invalid request.';
    }

    $full_name  = trim($_POST['full_name'] ?? '');
    $email      = trim($_POST['email'] ?? '');
    $phone      = trim($_POST['phone'] ?? '');
    $specId     = (int)($_POST['specialization_id'] ?? 0);
    $qual       = trim($_POST['qualification'] ?? '');
    $exp        = (int)($_POST['experience_years'] ?? 0);
    $fee        = (float)($_POST['consultation_fee'] ?? 0);
    $bio        = trim($_POST['bio'] ?? '');
    $password   = $_POST['password'] ?? '';

    $old = [
        'full_name' => $full_name, 'email' => $email, 'phone' => $phone,
        'specialization_id' => $specId, 'qualification' => $qual,
        'experience_years' => $exp, 'consultation_fee' => $fee, 'bio' => $bio,
    ];

    // Validation
    if (strlen($full_name) < 3 || strlen($full_name) > 100) {
        $errors[] = 'Full name must be 3–100 characters.';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Invalid email address.';
    }
    if ($specId <= 0) {
        $errors[] = 'Please select a specialization.';
    } else {
        $specExists = db_fetch_one($pdo, "SELECT id FROM specializations WHERE id = :id", [':id' => $specId]);
        if (!$specExists) $errors[] = 'Selected specialization not found.';
    }
    if (strlen($password) < 8) {
        $errors[] = 'Password must be at least 8 characters.';
    }
    if ($exp < 0 || $exp > 60) {
        $errors[] = 'Experience must be 0–60.';
    }
    if ($fee < 0) {
        $errors[] = 'Fee cannot be negative.';
    }

    // Check duplicate email
    if (empty($errors)) {
        $existing = db_fetch_one($pdo, "SELECT id FROM users WHERE email = :e", [':e' => $email]);
        if ($existing) $errors[] = 'Email already registered.';
    }

    // Insert
    if (empty($errors)) {
        try {
            $pdo->beginTransaction();

            $hash = password_hash($password, PASSWORD_DEFAULT);

            $pdo->prepare(
                "INSERT INTO users (full_name, email, phone, password_hash, role)
                 VALUES (:n, :e, :p, :h, 'doctor')"
            )->execute([
                ':n' => $full_name,
                ':e' => $email,
                ':p' => $phone ?: null,
                ':h' => $hash,
            ]);
            $userId = (int)$pdo->lastInsertId();

            $pdo->prepare(
                "INSERT INTO doctors
                 (user_id, specialization_id, qualification, experience_years, consultation_fee, bio, is_available)
                 VALUES (:uid, :sp, :q, :e, :f, :b, 1)"
            )->execute([
                ':uid' => $userId,
                ':sp'  => $specId,
                ':q'   => $qual ?: null,
                ':e'   => $exp,
                ':f'   => $fee,
                ':b'   => $bio ?: null,
            ]);

            $pdo->commit();
            header('Location: /wellcare/admin/doctors.php?added=1');
            exit;
        } catch (PDOException $ex) {
            $pdo->rollBack();
            $errors[] = 'Could not create doctor: ' . $ex->getMessage();
        }
    }
}

$activePage = 'doctors';
require_once __DIR__ . '/../includes/header.php';
?>

<section class="page-hero">
    <div class="container">
        <a href="doctors.php" class="btn btn-outline-custom btn-sm mb-3">← All Doctors</a>
        <h1 class="fw-bold text-dark-custom mb-1">Add New Doctor</h1>
        <p class="text-muted-custom mb-0">Create a new doctor account.</p>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="info-card bg-white rounded-4 shadow-sm p-4 p-lg-5">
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
                                       minlength="3" maxlength="100"
                                       value="<?php echo htmlspecialchars($old['full_name']); ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-medium small">Email *</label>
                                <input type="email" name="email" class="form-control py-2" required
                                       value="<?php echo htmlspecialchars($old['email']); ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-medium small">Phone</label>
                                <input type="text" name="phone" class="form-control py-2"
                                       value="<?php echo htmlspecialchars($old['phone']); ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-medium small">Password *</label>
                                <input type="password" name="password" class="form-control py-2" required
                                       minlength="8" placeholder="Min 8 characters">
                            </div>
                        </div>

                        <h6 class="text-muted-custom small text-uppercase mb-3">Professional Info</h6>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-medium small">Specialization *</label>
                                <select name="specialization_id" class="form-select py-2" required>
                                    <option value="">— Select —</option>
                                    <?php foreach ($specializations as $s): ?>
                                        <option value="<?php echo (int)$s['id']; ?>"
                                            <?php echo $old['specialization_id'] == $s['id'] ? 'selected' : ''; ?>>
                                            <?php echo htmlspecialchars($s['name']); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-medium small">Qualification</label>
                                <input type="text" name="qualification" class="form-control py-2"
                                       placeholder="e.g. MBBS, MD"
                                       value="<?php echo htmlspecialchars($old['qualification']); ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-medium small">Experience (years)</label>
                                <input type="number" name="experience_years" class="form-control py-2"
                                       min="0" max="60"
                                       value="<?php echo (int)$old['experience_years']; ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-medium small">Consultation Fee (Rs.)</label>
                                <input type="number" step="0.01" name="consultation_fee" class="form-control py-2"
                                       min="0"
                                       value="<?php echo htmlspecialchars($old['consultation_fee']); ?>">
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-medium small">Bio / About</label>
                                <textarea name="bio" rows="3" class="form-control"><?php echo htmlspecialchars($old['bio']); ?></textarea>
                            </div>
                        </div>

                        <div class="d-flex gap-2 mt-4">
                            <button type="submit" class="btn btn-primary-custom px-4 py-2">
                                <i class="bi bi-person-plus me-2"></i>Create Doctor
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