<?php
$page_title = "Manage Patients - WellCare";
require_once __DIR__ . '/../includes/auth.php';
require_role('admin');
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/admin_helpers.php';

$user = current_user();
$search = trim($_GET['q'] ?? '');
$patients = admin_get_patients($pdo, $search);

$activePage = 'patients';
require_once __DIR__ . '/../includes/header.php';
?>

<section class="page-hero">
    <div class="container">
        <span class="badge bg-primary-light text-primary-custom mb-2 px-3 py-2 rounded-pill">Patients</span>
        <h1 class="fw-bold text-dark-custom mb-1">Manage Patients</h1>
        <p class="text-muted-custom mb-0">Search, view, and manage patient accounts.</p>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-3">
                <?php require __DIR__ . '/../includes/admin_sidebar.php'; ?>
            </div>

            <div class="col-lg-9">
                <?php if (isset($_GET['toggled'])): ?>
                    <div class="alert alert-success rounded-3">
                        <i class="bi bi-check-circle-fill me-2"></i>Patient status updated.
                    </div>
                <?php endif; ?>

                <!-- Search -->
                <div class="info-card bg-white rounded-4 shadow-sm p-3 mb-4">
                    <form method="GET" class="row g-2 align-items-center">
                        <div class="col-md-9">
                            <input type="text" name="q" class="form-control"
                                   placeholder="Search by name, email, or phone..."
                                   value="<?php echo htmlspecialchars($search); ?>">
                        </div>
                        <div class="col-md-3 d-flex gap-2">
                            <button class="btn btn-primary-custom w-100" type="submit">
                                <i class="bi bi-search me-1"></i>Search
                            </button>
                            <?php if ($search): ?>
                                <a href="patients.php" class="btn btn-outline-custom">Clear</a>
                            <?php endif; ?>
                        </div>
                    </form>
                </div>

                <!-- Table -->
                <div class="info-card bg-white rounded-4 shadow-sm p-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="fw-bold text-dark-custom mb-0">
                            All Patients
                            <span class="badge bg-primary-light text-primary-custom ms-2"><?php echo count($patients); ?></span>
                        </h5>
                    </div>

                    <?php if (empty($patients)): ?>
                        <div class="text-center py-4">
                            <i class="bi bi-people text-muted-custom fs-1"></i>
                            <p class="text-muted-custom mt-2 mb-0">
                                <?php echo $search ? 'No patients match your search.' : 'No patients yet.'; ?>
                            </p>
                        </div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table align-middle mb-0">
                                <thead>
                                    <tr class="text-muted-custom small">
                                        <th>#</th>
                                        <th>Name</th>
                                        <th>Email</th>
                                        <th>Phone</th>
                                        <th>Appts</th>
                                        <th>Status</th>
                                        <th class="text-end">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($patients as $i => $p): ?>
                                        <tr>
                                            <td><?php echo $i + 1; ?></td>
                                            <td>
                                                <div class="fw-semibold"><?php echo htmlspecialchars($p['full_name']); ?></div>
                                                <div class="small text-muted-custom">
                                                    <?php echo htmlspecialchars($p['gender'] ?? '—'); ?>
                                                    • <?php echo htmlspecialchars($p['blood_group'] ?? '—'); ?>
                                                </div>
                                            </td>
                                            <td><?php echo htmlspecialchars($p['email']); ?></td>
                                            <td><?php echo htmlspecialchars($p['phone'] ?? '—'); ?></td>
                                            <td><span class="token-pill"><?php echo (int)$p['appt_count']; ?></span></td>
                                            <td>
                                                <?php if ($p['is_active']): ?>
                                                    <span class="badge bg-success">Active</span>
                                                <?php else: ?>
                                                    <span class="badge bg-secondary">Inactive</span>
                                                <?php endif; ?>
                                            </td>
                                            <td class="text-end">
                                                <a href="patient_view.php?id=<?php echo (int)$p['id']; ?>"
                                                   class="btn btn-sm btn-outline-custom">
                                                    <i class="bi bi-eye"></i> View
                                                </a>
                                                <form method="POST" action="patient_toggle.php" class="d-inline"
                                                      onsubmit="return confirm('<?php echo $p['is_active'] ? 'Deactivate' : 'Activate'; ?> this patient?');">
                                                    <?php require_once __DIR__ . '/../includes/csrf.php'; echo csrf_field(); ?>
                                                    <input type="hidden" name="patient_id" value="<?php echo (int)$p['id']; ?>">
                                                    <button type="submit" class="btn btn-sm <?php echo $p['is_active'] ? 'btn-outline-danger' : 'btn-outline-success'; ?>">
                                                        <i class="bi <?php echo $p['is_active'] ? 'bi-pause' : 'bi-play'; ?>"></i>
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>