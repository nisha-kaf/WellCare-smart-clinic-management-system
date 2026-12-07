<?php
$page_title = "Login - WellCare";
require_once __DIR__ . '/includes/csrf.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/config/database.php';

if (is_logged_in()) {
    redirect_to_dashboard($_SESSION['user_role']);
}

$errors = [];
$old_email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_verify($_POST['csrf_token'] ?? '')) {
        $errors[] = 'Invalid request. Please try again.';
    }

    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $old_email = $email;

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Please enter a valid email address.';
    }
    if ($password === '') {
        $errors[] = 'Password is required.';
    }

    if (empty($errors)) {
        $user = db_fetch_one($pdo, "SELECT * FROM users WHERE email = :e LIMIT 1", [':e' => $email]);

        if (!$user) {
            $errors[] = 'Invalid email or password.';
        } elseif (!$user['is_active']) {
            $errors[] = 'Your account is disabled. Please contact the administrator.';
        } elseif (!password_verify($password, $user['password_hash'])) {
            $errors[] = 'Invalid email or password.';
        } else {
            login_user($user);
            redirect_to_dashboard($user['role']);
        }
    }
}

require_once __DIR__ . '/includes/header.php';
?>

<section class="page-hero">
    <div class="container text-center">
        <span class="badge bg-primary-light text-primary-custom mb-3 px-3 py-2 rounded-pill">Welcome Back</span>
        <h1 class="display-4 fw-bold text-dark-custom mb-3">Log In to WellCare</h1>
        <p class="lead text-muted-custom mx-auto" style="max-width: 700px;">
            Access your dashboard, appointments, and medical records.
        </p>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-5 col-md-7">
                <div class="info-card p-4 p-lg-5 rounded-4 bg-white shadow-sm">
                    <h3 class="fw-bold text-dark-custom mb-4">Sign In</h3>

                    <?php if (!empty($errors)): ?>
                        <div class="alert alert-danger rounded-3">
                            <ul class="mb-0 ps-3">
                                <?php foreach ($errors as $err): ?>
                                    <li><?php echo htmlspecialchars($err); ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                    <form method="POST" action="login.php" novalidate>
                        <?php echo csrf_field(); ?>

                        <div class="mb-3">
                            <label class="form-label fw-medium small">Email *</label>
                            <input type="email" name="email" class="form-control py-2" required
                                   value="<?php echo htmlspecialchars($old_email); ?>"
                                   placeholder="you@example.com">
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-medium small">Password *</label>
                            <input type="password" name="password" class="form-control py-2" required
                                   placeholder="Enter your password">
                        </div>

                        <button type="submit" class="btn btn-primary-custom w-100 py-2">
                            <i class="bi bi-box-arrow-in-right me-2"></i>Log In
                        </button>

                        <p class="text-center text-muted-custom small mt-3 mb-0">
                            Don't have an account? <a href="register.php" class="text-primary-custom fw-medium">Register</a>
                        </p>
                    </form>

                    <hr class="my-4">

                    <div class="small text-muted-custom">
                        <strong>Demo accounts</strong> (password: <code>password123</code>):
                        <ul class="mb-0 ps-3 mt-1">
                            <li>Patient: <code>patient@wellcare.com</code></li>
                            <li>Doctor: <code>sarita@wellcare.com</code></li>
                            <li>Admin: <code>admin@wellcare.com</code></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>