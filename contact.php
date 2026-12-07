<?php
$page_title = "Contact Us - WellCare";
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/config/database.php';   // <-- NEW

$formMessage = '';
$formError = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name    = trim($_POST['name'] ?? '');
    $email   = trim($_POST['email'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');

    // Server-side validation
    if ($name === '' || $email === '' || $subject === '' || $message === '') {
        $formError = 'Please fill in all fields.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $formError = 'Please enter a valid email address.';
    } elseif (strlen($name) < 2 || strlen($name) > 100) {
        $formError = 'Name must be between 2 and 100 characters.';
    } elseif (strlen($message) < 10) {
        $formError = 'Message must be at least 10 characters.';
    } else {
        try {
            $sql = "INSERT INTO contact_messages (name, email, subject, message)
                    VALUES (:name, :email, :subject, :message)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':name'    => $name,
                ':email'   => $email,
                ':subject' => $subject,
                ':message' => $message,
            ]);
            $formMessage = 'Thank you, ' . htmlspecialchars($name) . '! Your message has been received. We will get back to you shortly.';
            // Clear form fields after successful save
            $_POST = [];
        } catch (PDOException $e) {
            $formError = 'Sorry, something went wrong while saving your message. Please try again later.';
            // For debugging: error_log($e->getMessage());
        }
    }
}
?>

<!-- Page Hero -->
<section class="page-hero">
    <div class="container text-center">
        <span class="badge bg-primary-light text-primary-custom mb-3 px-3 py-2 rounded-pill">Contact Us</span>
        <h1 class="display-4 fw-bold text-dark-custom mb-3">Get in Touch</h1>
        <p class="lead text-muted-custom mx-auto" style="max-width: 700px;">
            Have a question? We are here to help. Reach out and we will respond as soon as possible.
        </p>
    </div>
</section>

<!-- Contact Section -->
<section class="py-5">
    <div class="container">
        <div class="row g-4">

            <!-- Contact Info Cards -->
            <div class="col-lg-4">
                <div class="d-flex flex-column gap-4">
                    <div class="info-card p-4 rounded-4 bg-white shadow-sm">
                        <div class="d-flex align-items-start gap-3">
                            <div class="icon-circle bg-primary-light flex-shrink-0">
                                <i class="bi bi-geo-alt text-primary-custom fs-5"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold text-dark-custom mb-1">Our Address</h6>
                                <p class="text-muted-custom small mb-0">Kathmandu, Nepal</p>
                            </div>
                        </div>
                    </div>

                    <div class="info-card p-4 rounded-4 bg-white shadow-sm">
                        <div class="d-flex align-items-start gap-3">
                            <div class="icon-circle bg-primary-light flex-shrink-0">
                                <i class="bi bi-telephone text-primary-custom fs-5"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold text-dark-custom mb-1">Phone</h6>
                                <p class="text-muted-custom small mb-0">+977 98XXXXXXXX</p>
                            </div>
                        </div>
                    </div>

                    <div class="info-card p-4 rounded-4 bg-white shadow-sm">
                        <div class="d-flex align-items-start gap-3">
                            <div class="icon-circle bg-primary-light flex-shrink-0">
                                <i class="bi bi-envelope text-primary-custom fs-5"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold text-dark-custom mb-1">Email</h6>
                                <p class="text-muted-custom small mb-0">info@wellcare.com</p>
                            </div>
                        </div>
                    </div>

                    <div class="info-card p-4 rounded-4 bg-white shadow-sm">
                        <div class="d-flex align-items-start gap-3">
                            <div class="icon-circle bg-primary-light flex-shrink-0">
                                <i class="bi bi-clock text-primary-custom fs-5"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold text-dark-custom mb-1">Working Hours</h6>
                                <p class="text-muted-custom small mb-0">Sun - Fri, 9:00 AM - 5:00 PM</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Contact Form -->
            <div class="col-lg-8">
                <div class="info-card p-4 p-lg-5 rounded-4 bg-white shadow-sm">
                    <h3 class="fw-bold text-dark-custom mb-4">Send Us a Message</h3>

                    <?php if ($formMessage): ?>
                        <div class="alert alert-success rounded-3">
                            <i class="bi bi-check-circle-fill me-2"></i><?php echo $formMessage; ?>
                        </div>
                    <?php endif; ?>

                    <?php if ($formError): ?>
                        <div class="alert alert-danger rounded-3">
                            <i class="bi bi-exclamation-circle-fill me-2"></i><?php echo htmlspecialchars($formError); ?>
                        </div>
                    <?php endif; ?>

                    <form id="contactForm" method="POST" action="contact.php" novalidate>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-medium small">Full Name *</label>
                                <input type="text" name="name" id="c_name" class="form-control py-2" required minlength="2" maxlength="100" value="<?php echo isset($_POST['name']) ? htmlspecialchars($_POST['name']) : ''; ?>">
                                <div class="invalid-feedback">Please enter your full name.</div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-medium small">Email *</label>
                                <input type="email" name="email" id="c_email" class="form-control py-2" required value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
                                <div class="invalid-feedback">Please enter a valid email.</div>
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-medium small">Subject *</label>
                                <input type="text" name="subject" id="c_subject" class="form-control py-2" required value="<?php echo isset($_POST['subject']) ? htmlspecialchars($_POST['subject']) : ''; ?>">
                                <div class="invalid-feedback">Please enter a subject.</div>
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-medium small">Message *</label>
                                <textarea name="message" id="c_message" rows="5" class="form-control" required minlength="10"><?php echo isset($_POST['message']) ? htmlspecialchars($_POST['message']) : ''; ?></textarea>
                                <div class="invalid-feedback">Please enter a message (min 10 characters).</div>
                            </div>
                            <div class="col-12 mt-3">
                                <button type="submit" class="btn btn-primary-custom btn-lg px-5">
                                    <i class="bi bi-send me-2"></i>Send Message
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>