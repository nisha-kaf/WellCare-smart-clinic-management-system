<?php
$page_title = "Manage Specializations - WellCare";
require_once __DIR__ . '/../includes/auth.php';
require_role('admin');
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/csrf.php';
require_once __DIR__ . '/../includes/admin_helpers.php';

$user = current_user();
$specializations = admin_get_specializations($pdo);

$activePage = 'specializations';
require_once __DIR__ . '/../includes/header.php';
?>

<section class="page-hero">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <span class="badge bg-primary-light text-primary-custom mb-2 px-3 py-2 rounded-pill">Specializations</span>
                <h1 class="fw-bold text-dark-custom mb-1">Specializations</h1>
                <p class="text-muted-custom mb-0">Manage clinic departments.</p>
            </div>
            <a href="specialization_add.php" class="btn btn-primary-custom">
                <i class="bi bi-plus-circle me-2"></i>Add Specialization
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
                    <div class="alert alert-success rounded-3"><i class="bi bi-check-circle-fill me-2"></i>Specialization added.</div>
                <?php endif; ?>
                <?php if (isset($_GET['updated'])): ?>
                    <div class="alert alert-success rounded-3"><i class="bi bi-check-circle-fill me-2"></i>Specialization updated.</div>
                <?php endif; ?>
                <?php if (isset($_GET['deleted'])): ?>
                    <div class="alert alert-success rounded-3"><i class="bi bi-check-circle-fill me-2"></i>Specialization deleted.</div>
                <?php endif; ?>
                <?php if (isset($_GET['delete_error']) && $_GET['delete_error'] === 'has_doctors'): ?>
                    <div class="alert alert-danger rounded-3">
                        <i class="bi bi-exclamation-circle-fill me-2"></i>
                        Cannot delete: specialization is assigned to one or more doctors.
                    </div>
                <?php endif; ?>

                <div class="info-card bg-white rounded-4 shadow-sm p-4">
                    <h5 class="fw-bold text-dark-custom mb-3">
                        All Specializations
                        <span class="badge bg-primary-light text-primary-custom ms-2"><?php echo count($specializations); ?></span>
                    </h5>

                    <?php if (empty($specializations)): ?>
                        <div class="text-center py-4">
                            <i class="bi bi-tags text-muted-custom fs-1"></i>
                            <p class="text-muted-custom mt-2 mb-0">No specializations yet.</p>
                        </div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table align-middle mb-0">
                                <thead>
                                    <tr class="text-muted-custom small">
                                        <th>#</th>
                                        <th>Name</th>
                                        <th>Description</th>
                                        <th>Doctors</th>
                                        <th class="text-end">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($specializations as $i => $s): ?>
                                        <tr>
                                            <td><?php echo $i + 1; ?></td>
                                            <td class="fw-semibold"><?php echo htmlspecialchars($s['name']); ?></td>
                                            <td class="small text-muted-custom"><?php echo htmlspecialchars($s['description'] ?? '—'); ?></td>
                                            <td><span class="token-pill"><?php echo (int)$s['doctor_count']; ?></span></td>
                                            <td class="text-end">
                                                <a href="specialization_edit.php?id=<?php echo (int)$s['id']; ?>"
                                                   class="btn btn-sm btn-outline-custom">
                                                    <i class="bi bi-pencil"></i>
                                                </a>
                                                <form method="POST" action="specialization_delete.php" class="d-inline"
                                                      onsubmit="return confirm('Delete this specialization?');">
                                                    <?php echo csrf_field(); ?>
                                                    <input type="hidden" name="id" value="<?php echo (int)$s['id']; ?>">
                                                    <button type="submit" class="btn btn-sm btn-outline-danger">
                                                        <i class="bi bi-trash"></i>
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