<?php
$page_title = "Manage Doctors - WellCare";
require_once __DIR__ . '/../includes/auth.php';
require_role('admin');
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/admin_helpers.php';

$user = current_user();
$search = trim($_GET['q'] ?? '');
$specFilter = (int)($_GET['spec'] ?? 0);

$doctors = admin_get_doctors($pdo, $search, $specFilter ?: null);
$specializations = admin_specializations_list($pdo);

$activePage = 'doctors';
require_once __DIR__ . '/../includes/header.php';
?>

<section class="page-hero">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <span class="badge bg-primary-light text-primary-custom mb-2 px-3 py-2 rounded-pill">Doctors</span>
                <h1 class="fw-bold text-dark-custom mb-1">Manage Doctors</h1>
                <p class="text-muted-custom mb-0">Add, edit, and manage doctor accounts.</p>
            </div>
            <a href="doctor_add.php" class="btn btn-primary-custom">
                <i class="bi bi-person-plus me-2"></i>Add New Doctor
            </a>
        </div>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-3">
                <?php require __DIR__ . '/../includes/admin_sidebar.php'; ?>
            </div>

            <div class="col-lg-9">
                <?php if (isset($_GET['added'])): ?>
                    <div class="alert alert-success rounded-3">
                        <i class="bi bi-check-circle-fill me-2"></i>Doctor added successfully.
                    </div>
                <?php endif; ?>
                <?php if (isset($_GET['updated'])): ?>
                    <div class="alert alert-success rounded-3">
                        <i class="bi bi-check-circle-fill me-2"></i>Doctor updated successfully.
                    </div>
                <?php endif; ?>
                <?php if (isset($_GET['toggled'])): ?>
                    <div class="alert alert-success rounded-3">
                        <i class="bi bi-check-circle-fill me-2"></i>Doctor status updated.
                    </div>
                <?php endif; ?>

                <!-- Filters -->
                <div class="info-card bg-white rounded-4 shadow-sm p-3 mb-4">
                    <form method="GET" class="row g-2 align-items-center">
                        <div class="col-md-5">
                            <input type="text" name="q" class="form-control"
                                   placeholder="Search by name or email..."
                                   value="<?php echo htmlspecialchars($search); ?>">
                        </div>
                        <div class="col-md-4">
                            <select name="spec" class="form-select">
                                <option value="0">All Specializations</option>
                                <?php foreach ($specializations as $s): ?>
                                    <option value="<?php echo (int)$s['id']; ?>"
                                        <?php echo $specFilter === (int)$s['id'] ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($s['name']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-3 d-flex gap-2">
                            <button class="btn btn-primary-custom w-100" type="submit">
                                <i class="bi bi-search me-1"></i>Filter
                            </button>
                            <?php if ($search || $specFilter): ?>
                                <a href="doctors.php" class="btn btn-outline-custom">Clear</a>
                            <?php endif; ?>
                        </div>
                    </form>
                </div>

                <!-- Table -->
                <div class="info-card bg-white rounded-4 shadow-sm p-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="fw-bold text-dark-custom mb-0">
                            All Doctors
                            <span class="badge bg-primary-light text-primary-custom ms-2"><?php echo count($doctors); ?></span>
                        </h5>
                    </div>

                    <?php if (empty($doctors)): ?>
                        <div class="text-center py-4">
                            <i class="bi bi-person-x text-muted-custom fs-1"></i>
                            <p class="text-muted-custom mt-2 mb-0">
                                <?php echo ($search || $specFilter) ? 'No doctors match your filters.' : 'No doctors yet.'; ?>
                            </p>
                            <?php if (!$search && !$specFilter): ?>
                                <a href="doctor_add.php" class="btn btn-primary-custom mt-3">Add First Doctor</a>
                            <?php endif; ?>
                        </div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table align-middle mb-0">
                                <thead>
                                    <tr class="text-muted-custom small">
                                        <th>#</th>
                                        <th>Doctor</th>
                                        <th>Specialization</th>
                                        <th>Exp.</th>
                                        <th>Fee</th>
                                        <th>Status</th>
                                        <th class="text-end">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($doctors as $i => $d): ?>
                                        <tr>
                                            <td><?php echo $i + 1; ?></td>
                                            <td>
                                                <div class="fw-semibold"><?php echo htmlspecialchars($d['full_name']); ?></div>
                                                <div class="small text-muted-custom"><?php echo htmlspecialchars($d['email']); ?></div>
                                            </td>
                                            <td><?php echo htmlspecialchars($d['specialization']); ?></td>
                                            <td><?php echo (int)$d['experience_years']; ?> yrs</td>
                                            <td>Rs. <?php echo number_format((float)$d['consultation_fee'], 0); ?></td>
                                            <td>
                                                <?php if ($d['is_active']): ?>
                                                    <span class="badge bg-success">Active</span>
                                                <?php else: ?>
                                                    <span class="badge bg-secondary">Inactive</span>
                                                <?php endif; ?>
                                                <?php if (!$d['is_available']): ?>
                                                    <span class="badge bg-warning text-dark ms-1">Not Available</span>
                                                <?php endif; ?>
                                            </td>
                                            <td class="text-end">
                                                <a href="doctor_edit.php?id=<?php echo (int)$d['id']; ?>"
                                                   class="btn btn-sm btn-outline-custom">
                                                    <i class="bi bi-pencil"></i>
                                                </a>
                                                <form method="POST" action="doctor_toggle.php" class="d-inline"
                                                      onsubmit="return confirm('<?php echo $d['is_active'] ? 'Deactivate' : 'Activate'; ?> this doctor?');">
                                                    <?php require_once __DIR__ . '/../includes/csrf.php'; echo csrf_field(); ?>
                                                    <input type="hidden" name="doctor_id" value="<?php echo (int)$d['id']; ?>">
                                                    <button type="submit" class="btn btn-sm <?php echo $d['is_active'] ? 'btn-outline-danger' : 'btn-outline-success'; ?>">
                                                        <i class="bi <?php echo $d['is_active'] ? 'bi-pause' : 'bi-play'; ?>"></i>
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