<?php
$page_title = "System Settings - WellCare";
require_once __DIR__ . '/../includes/auth.php';
require_role('admin');
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/admin_helpers.php';

$user = current_user();
$stats = admin_dashboard_stats($pdo);

$activePage = 'settings';
require_once __DIR__ . '/../includes/header.php';
?>

<section class="page-hero">
    <div class="container">
        <span class="badge bg-primary-light text-primary-custom mb-2 px-3 py-2 rounded-pill">Settings</span>
        <h1 class="fw-bold text-dark-custom mb-1">System Settings</h1>
        <p class="text-muted-custom mb-0">Clinic-wide configuration and system information.</p>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-3">
                <?php require __DIR__ . '/../includes/admin_sidebar.php'; ?>
            </div>

            <div class="col-lg-9">
                <!-- Clinic info (static for now) -->
                <div class="info-card bg-white rounded-4 shadow-sm p-4 mb-4">
                    <h5 class="fw-bold text-dark-custom mb-3">Clinic Information</h5>
                    <p class="text-muted-custom small mb-3">
                        These values are placeholders. In a future phase, you can add a `settings` table to make them editable from this page.
                    </p>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-medium">Clinic Name</label>
                            <input type="text" class="form-control" value="WellCare Clinic" disabled>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-medium">Phone</label>
                            <input type="text" class="form-control" value="+977 98XXXXXXXX" disabled>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-medium">Email</label>
                            <input type="email" class="form-control" value="info@wellcare.com" disabled>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-medium">Address</label>
                            <input type="text" class="form-control" value="Kathmandu, Nepal" disabled>
                        </div>
                    </div>
                </div>

                <!-- System info -->
                <div class="info-card bg-white rounded-4 shadow-sm p-4 mb-4">
                    <h5 class="fw-bold text-dark-custom mb-3">System Information</h5>
                    <table class="table table-sm mb-0">
                        <tr><th class="text-muted-custom small">Application</th><td>WellCare – Smart Clinic Management System</td></tr>
                        <tr><th class="text-muted-custom small">Version</th><td>1.0 (Phase 7)</td></tr>
                        <tr><th class="text-muted-custom small">PHP Version</th><td><?php echo phpversion(); ?></td></tr>
                        <tr><th class="text-muted-custom small">MySQL Version</th><td><?php echo htmlspecialchars($pdo->query('SELECT VERSION()')->fetchColumn()); ?></td></tr>
                        <tr><th class="text-muted-custom small">Server Time</th><td><?php echo date('d M Y, h:i A'); ?></td></tr>
                        <tr><th class="text-muted-custom small">Timezone</th><td><?php echo date_default_timezone_get(); ?></td></tr>
                    </table>
                </div>

                <!-- Data summary -->
                <div class="info-card bg-white rounded-4 shadow-sm p-4">
                    <h5 class="fw-bold text-dark-custom mb-3">Data Summary</h5>
                    <div class="row g-3">
                        <div class="col-6 col-md-3">
                            <div class="p-3 bg-light rounded-3 text-center">
                                <div class="fs-4 fw-bold text-dark-custom"><?php echo $stats['patients']; ?></div>
                                <div class="small text-muted-custom">Patients</div>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="p-3 bg-light rounded-3 text-center">
                                <div class="fs-4 fw-bold text-dark-custom"><?php echo $stats['doctors']; ?></div>
                                <div class="small text-muted-custom">Doctors</div>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="p-3 bg-light rounded-3 text-center">
                                <div class="fs-4 fw-bold text-dark-custom"><?php echo $stats['appointments']; ?></div>
                                <div class="small text-muted-custom">Appointments</div>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="p-3 bg-light rounded-3 text-center">
                                <div class="fs-4 fw-bold text-dark-custom"><?php echo $stats['unread_messages']; ?></div>
                                <div class="small text-muted-custom">Unread Msgs</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Placeholder -->
                <div class="alert alert-info mt-4 small">
                    <i class="bi bi-info-circle me-1"></i>
                    <strong>Future Phase:</strong> A `settings` table will be added in a later phase to make clinic info editable from this page.
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>