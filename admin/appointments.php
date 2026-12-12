<?php
$page_title = "All Appointments - WellCare";
require_once __DIR__ . '/../includes/auth.php';
require_role('admin');
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/csrf.php';
require_once __DIR__ . '/../includes/admin_helpers.php';

$user = current_user();

// Filters
$from      = $_GET['from']   ?? '';
$to        = $_GET['to']     ?? '';
$status    = $_GET['status'] ?? '';
$doctorId  = (int)($_GET['doctor'] ?? 0);
$search    = trim($_GET['q'] ?? '');

$appointments = admin_get_appointments(
    $pdo,
    $from ?: null, $to ?: null, $status ?: null,
    $doctorId ?: null, null, $search
);

$doctors = admin_get_doctors($pdo);

$activePage = 'appointments';
require_once __DIR__ . '/../includes/header.php';
?>

<section class="page-hero">
    <div class="container">
        <span class="badge bg-primary-light text-primary-custom mb-2 px-3 py-2 rounded-pill">Appointments</span>
        <h1 class="fw-bold text-dark-custom mb-1">All Appointments</h1>
        <p class="text-muted-custom mb-0">View, filter, and manage clinic appointments.</p>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-3">
                <?php require __DIR__ . '/../includes/admin_sidebar.php'; ?>
            </div>

            <div class="col-lg-9">
                <?php if (isset($_GET['updated'])): ?>
                    <div class="alert alert-success rounded-3"><i class="bi bi-check-circle-fill me-2"></i>Appointment status updated.</div>
                <?php endif; ?>

                <!-- Filters -->
                <div class="info-card bg-white rounded-4 shadow-sm p-3 mb-4">
                    <form method="GET" class="row g-2">
                        <div class="col-md-4">
                            <input type="text" name="q" class="form-control form-control-sm"
                                   placeholder="Patient or doctor name..."
                                   value="<?php echo htmlspecialchars($search); ?>">
                        </div>
                        <div class="col-md-2">
                            <input type="date" name="from" class="form-control form-control-sm"
                                   value="<?php echo htmlspecialchars($from); ?>" title="From date">
                        </div>
                        <div class="col-md-2">
                            <input type="date" name="to" class="form-control form-control-sm"
                                   value="<?php echo htmlspecialchars($to); ?>" title="To date">
                        </div>
                        <div class="col-md-2">
                            <select name="status" class="form-select form-select-sm">
                                <option value="">All Status</option>
                                <?php foreach (['pending','confirmed','completed','cancelled','no_show'] as $s): ?>
                                    <option value="<?php echo $s; ?>" <?php echo $status === $s ? 'selected' : ''; ?>>
                                        <?php echo ucfirst(str_replace('_',' ',$s)); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <select name="doctor" class="form-select form-select-sm">
                                <option value="0">All Doctors</option>
                                <?php foreach ($doctors as $d): ?>
                                    <option value="<?php echo (int)$d['id']; ?>" <?php echo $doctorId === (int)$d['id'] ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($d['full_name']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-12 d-flex gap-2 mt-2">
                            <button class="btn btn-primary-custom btn-sm" type="submit">
                                <i class="bi bi-funnel me-1"></i>Apply Filters
                            </button>
                            <a href="appointments.php" class="btn btn-outline-custom btn-sm">Reset</a>
                        </div>
                    </form>
                </div>

                <!-- Table -->
                <div class="info-card bg-white rounded-4 shadow-sm p-4">
                    <h5 class="fw-bold text-dark-custom mb-3">
                        Results
                        <span class="badge bg-primary-light text-primary-custom ms-2"><?php echo count($appointments); ?></span>
                    </h5>

                    <?php if (empty($appointments)): ?>
                        <div class="text-center py-4">
                            <i class="bi bi-calendar2-x text-muted-custom fs-1"></i>
                            <p class="text-muted-custom mt-2 mb-0">No appointments match your filters.</p>
                        </div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table align-middle mb-0">
                                <thead>
                                    <tr class="text-muted-custom small">
                                        <th>Token</th>
                                        <th>Patient</th>
                                        <th>Doctor</th>
                                        <th>Date / Time</th>
                                        <th>Status</th>
                                        <th class="text-end">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($appointments as $a): ?>
                                        <tr>
                                            <td><span class="token-pill">#<?php echo (int)$a['token_number']; ?></span></td>
                                            <td>
                                                <div class="fw-semibold"><?php echo htmlspecialchars($a['patient_name']); ?></div>
                                                <div class="small text-muted-custom"><?php echo htmlspecialchars($a['patient_email']); ?></div>
                                            </td>
                                            <td>
                                                <div><?php echo htmlspecialchars($a['doctor_name']); ?></div>
                                                <div class="small text-muted-custom"><?php echo htmlspecialchars($a['specialization']); ?></div>
                                            </td>
                                            <td>
                                                <div><?php echo date('d M Y', strtotime($a['appointment_date'])); ?></div>
                                                <div class="small text-muted-custom"><?php echo date('h:i A', strtotime($a['appointment_time'])); ?></div>
                                            </td>
                                            <td><?php echo appointment_badge($a['status']); ?></td>
                                            <td class="text-end">
                                                <button type="button" class="btn btn-sm btn-outline-custom"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#statusModal<?php echo (int)$a['id']; ?>">
                                                    <i class="bi bi-pencil"></i> Change Status
                                                </button>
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

<?php if (!empty($appointments)): ?>
<!-- ✅ Modals OUTSIDE the table (prevents flickering) -->
<?php foreach ($appointments as $a): ?>
    <div class="modal fade" id="statusModal<?php echo (int)$a['id']; ?>" tabindex="-1" aria-labelledby="statusModalLabel<?php echo (int)$a['id']; ?>" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded-4">
                <div class="modal-header">
                    <h5 class="modal-title" id="statusModalLabel<?php echo (int)$a['id']; ?>">
                        Change Status — Token #<?php echo (int)$a['token_number']; ?>
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form method="POST" action="appointment_status.php">
                    <div class="modal-body">
                        <?php echo csrf_field(); ?>
                        <input type="hidden" name="appointment_id" value="<?php echo (int)$a['id']; ?>">
                        <label class="form-label small fw-medium">New Status</label>
                        <select name="new_status" class="form-select">
                            <?php foreach (['pending','confirmed','completed','cancelled','no_show'] as $s): ?>
                                <option value="<?php echo $s; ?>" <?php echo $a['status'] === $s ? 'selected' : ''; ?>>
                                    <?php echo ucfirst(str_replace('_',' ',$s)); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-custom btn-sm" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary-custom btn-sm">Update Status</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
<?php endforeach; ?>
<?php endif; ?>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>