<?php
$page_title = "My Profile - WellCare";
require_once __DIR__ . '/../includes/auth.php';
require_role('patient');
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/csrf.php';
require_once __DIR__ . '/../includes/patient_helpers.php';

$user = current_user();
$patient = get_patient_row($pdo, (int)$user['id']);
$patientId = (int)$patient['id'];

$errors = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_verify($_POST['csrf_token'] ?? '')) {
        $errors[] = 'Invalid request. Please try again.';
    }

    $full_name = trim($_POST['full_name'] ?? '');
    $phone     = trim($_POST['phone'] ?? '');
    $dob       = trim($_POST['date_of_birth'] ?? '');
    $gender    = $_POST['gender'] ?? '';
    $blood     = trim($_POST['blood_group'] ?? '');
    $address   = trim($_POST['address'] ?? '');
    $emg       = trim($_POST['emergency_contact'] ?? '');

    if (strlen($full_name) < 3 || strlen($full_name) > 100) {
        $errors[] = 'Full name must be between 3 and 100 characters.';
    }
    if ($phone !== '' && !preg_match('/^[0-9+\-\s]{7,20}$/', $phone)) {
        $errors[] = 'Phone number format is invalid.';
    }
    if (!in_array($gender, ['', 'male', 'female', 'other'], true)) {
        $errors[] = 'Invalid gender.';
    }

    if (empty($errors)) {
        try {
            $pdo->beginTransaction();

            $pdo->prepare(
                "UPDATE users SET full_name = :n, phone = :p WHERE id = :uid"
            )->execute([':n' => $full_name, ':p' => $phone ?: null, ':uid' => $user['id']]);

            $pdo->prepare(
                "UPDATE patients
                 SET date_of_birth = :dob, gender = :g, blood_group = :bg,
                     address = :addr, emergency_contact = :em
                 WHERE id = :pid"
            )->execute([
                ':dob'  => $dob ?: null,
                ':g'    => $gender ?: null,
                ':bg'   => $blood ?: null,
                ':addr' => $address ?: null,
                ':em'   => $emg ?: null,
                ':pid'  => $patientId,
            ]);

            $pdo->commit();

            // Update session name
            $_SESSION['user_name'] = $full_name;

            $success = 'Profile updated successfully.';
            // Refresh data
            $patient = get_patient_row($pdo, (int)$user['id']);
            $user['name'] = $full_name;
        } catch (PDOException $e) {
            $pdo->rollBack();
            $errors[] = 'Could not update profile. Please try again.';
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
        <p class="text-muted-custom mb-0">Keep your information up to date.</p>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-3">
                <?php require __DIR__ . '/../includes/patient_sidebar.php'; ?>
            </div>

            <div class="col-lg-9">
                <div class="info-card bg-white rounded-4 shadow-sm p-4 p-lg-5">

                    <?php if ($success): ?>
                        <div class="alert alert-success rounded-3">
                            <i class="bi bi-check-circle-fill me-2"></i><?php echo htmlspecialchars($success); ?>
                        </div>
                    <?php endif; ?>

                    <?php if (!empty($errors)): ?>
                        <div class="alert alert-danger rounded-3">
                            <ul class="mb-0 ps-3">
                                <?php foreach ($errors as $e): ?>
                                    <li><?php echo htmlspecialchars($e); ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                    <form method="POST" action="profile.php" novalidate>
                        <?php echo csrf_field(); ?>

                        <h6 class="text-muted-custom small text-uppercase mb-3">Account Info</h6>

                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label class="form-label fw-medium small">Full Name *</label>
                                <input type="text" name="full_name" class="form-control py-2" required
                                       minlength="3" maxlength="100"
                                       value="<?php echo htmlspecialchars($user['name']); ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-medium small">Email (read-only)</label>
                                <input type="email" class="form-control py-2" value="<?php echo htmlspecialchars($user['email']); ?>" readonly>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-medium small">Phone</label>
                                <input type="text" name="phone" class="form-control py-2"
                                       value="<?php echo htmlspecialchars($patient['emergency_contact'] ? '' : ''); ?><?php
                                       $row = db_fetch_one($pdo, "SELECT phone FROM users WHERE id = :id", [':id' => $user['id']]);
                                       echo htmlspecialchars($row['phone'] ?? ''); ?>">
                            </div>
                        </div>

                        <h6 class="text-muted-custom small text-uppercase mb-3">Health Info</h6>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-medium small">Date of Birth</label>
                                <input type="date" name="date_of_birth" class="form-control py-2"
                                       value="<?php echo htmlspecialchars($patient['date_of_birth'] ?? ''); ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-medium small">Gender</label>
                                <select name="gender" class="form-select py-2">
                                    <option value="">— Select —</option>
                                    <option value="male"   <?php echo ($patient['gender'] === 'male') ? 'selected' : ''; ?>>Male</option>
                                    <option value="female" <?php echo ($patient['gender'] === 'female') ? 'selected' : ''; ?>>Female</option>
                                    <option value="other"  <?php echo ($patient['gender'] === 'other') ? 'selected' : ''; ?>>Other</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-medium small">Blood Group</label>
                                <input type="text" name="blood_group" class="form-control py-2"
                                       maxlength="5" placeholder="e.g. O+"
                                       value="<?php echo htmlspecialchars($patient['blood_group'] ?? ''); ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-medium small">Emergency Contact</label>
                                <input type="text" name="emergency_contact" class="form-control py-2"
                                       value="<?php echo htmlspecialchars($patient['emergency_contact'] ?? ''); ?>">
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-medium small">Address</label>
                                <textarea name="address" rows="2" class="form-control" maxlength="255"><?php echo htmlspecialchars($patient['address'] ?? ''); ?></textarea>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary-custom mt-4 px-4 py-2">
                            <i class="bi bi-check2-circle me-2"></i>Save Changes
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>