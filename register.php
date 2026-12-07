<?php
$page_title = "Register - WellCare";
require_once __DIR__ . '/includes/csrf.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/config/database.php';

// If already logged in, redirect
if (is_logged_in()) {
    redirect_to_dashboard($_SESSION['user_role']);
}

$errors = [];
$success = '';
$old = ['full_name' => '', 'email' => '', 'phone' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // CSRF check
    if (!csrf_verify($_POST['csrf_token'] ?? '')) {
        $errors[] = 'Invalid request. Please try again.';
    }

    $full_name = trim($_POST['full_name'] ?? '');
    $email     = trim($_POST['email'] ?? '');
    $phone     = trim($_POST['phone'] ?? '');
    $password  = $_POST['password'] ?? '';
    $confirm   = $_POST['confirm_password'] ?? '';

    $old['full_name'] = $full_name;
    $old['email']     = $email;
    $old['phone']     = $phone;

    // Validation
    if ($full_name === '' || strlen($full_name) < 3 || strlen($full_name) > 100) {
        $errors[] = 'Full name must be between 3 and 100 characters.';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Please enter a valid email address.';
    }
    if ($phone !== '' && !preg_match('/^[0-9+\-\s]{7,20}$/', $phone)) {
        $errors[] = 'Phone number format is invalid.';
    }
    if (strlen($password) < 8) {
        $errors[] = 'Password must be at least 8 characters long.';
    }
    if ($password !== $confirm) {
        $errors[] = 'Password and confirm password do not match.';
    }

    // Check duplicate email
    if (empty($errors)) {
        $existing = db_fetch_one($pdo, "SELECT id FROM users WHERE email = :e", [':e' => $email]);
        if ($existing) {
            $errors[] = 'This email is already registered. Try logging in.';
        }
    }

    // Insert
    if (empty($errors)) {
        try {
            $pdo->beginTransaction();

            $hash = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $pdo->prepare(
                "INSERT INTO users (full_name, email, phone, password_hash, role)
                 VALUES (:n, :e, :p, :h, 'patient')"
            );
            $stmt->execute([
                ':n' => $full_name,
                ':e' => $email,
                ':p' => $phone ?: null,
                ':h' => $hash,
            ]);
            $userId = (int) $pdo->lastInsertId();

            // Create patients row
            $pdo->prepare("INSERT INTO patients (user_id) VALUES (:uid)")
                ->execute([':uid' => $userId]);

            $pdo->commit();

            $success = 'Registration successful! You can now log in.';
            $old = ['full_name' => '', 'email' => '', 'phone' => ''];
        } catch (PDOException $e) {
            $pdo->rollBack();
            $errors[] = 'Something went wrong. Please try again.';
        }
    }
}

require_once __DIR__ . '/includes/header.php';
?>

<section class="page-hero">
    <div class="container text-center">
        <span class="badge bg-primary-light text-primary-custom mb-3 px-3 py-2 rounded-pill">Get Started</span>
        <h1 class="display-4 fw-bold text-dark-custom mb-3">Create Your Account</h1>
        <p class="lead text-muted-custom mx-auto" style="max-width: 700px;">
            Register as a patient to book appointments and view your medical records.
        </p>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-6 col-md-8">
                <div class="info-card p-4 p-lg-5 rounded-4 bg-white shadow-sm">
                    <h3 class="fw-bold text-dark-custom mb-4">Sign Up</h3>

                    <?php if ($success): ?>
                        <div class="alert alert-success rounded-3">
                            <i class="bi bi-check-circle-fill me-2"></i><?php echo htmlspecialchars($success); ?>
                            <br><a href="login.php" class="fw-bold">Go to Login →</a>
                        </div>
                    <?php endif; ?>

                    <?php if (!empty($errors)): ?>
                        <div class="alert alert-danger rounded-3">
                            <ul class="mb-0 ps-3">
                                <?php foreach ($errors as $err): ?>
                                    <li><?php echo htmlspecialchars($err); ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                    <form method="POST" action="register.php" novalidate>
                        <?php echo csrf_field(); ?>

                        <div class="mb-3">
                            <label class="form-label fw-medium small">Full Name *</label>
                            <input type="text" name="full_name" class="form-control py-2" required
                                   minlength="3" maxlength="100"
                                   value="<?php echo htmlspecialchars($old['full_name']); ?>"
                                   placeholder="e.g. Ram Bahadur Tamang">
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-medium small">Email *</label>
                            <input type="email" name="email" class="form-control py-2" required
                                   value="<?php echo htmlspecialchars($old['email']); ?>"
                                   placeholder="you@example.com">
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-medium small">Phone (optional)</label>
                            <input type="text" name="phone" class="form-control py-2"
                                   value="<?php echo htmlspecialchars($old['phone']); ?>"
                                   placeholder="98XXXXXXXX">
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-medium small">Password *</label>
                            <input type="password" name="password" class="form-control py-2" required
                                   minlength="8" placeholder="At least 8 characters">
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-medium small">Confirm Password *</label>
                            <input type="password" name="confirm_password" class="form-control py-2" required
                                   minlength="8" placeholder="Re-enter password">
                        </div>

                        <button type="submit" class="btn btn-primary-custom w-100 py-2">
                            <i class="bi bi-person-plus me-2"></i>Create Account
                        </button>

                        <p class="text-center text-muted-custom small mt-3 mb-0">
                            Already have an account? <a href="login.php" class="text-primary-custom fw-medium">Log in</a>
                        </p>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>