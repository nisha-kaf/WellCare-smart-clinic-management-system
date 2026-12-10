<?php
$page_title = "My Appointments - WellCare";
require_once __DIR__ . '/../includes/auth.php';
require_role('doctor');
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/doctor_helpers.php';

$user = current_user();
$doctor = get_doctor_row($pdo, (int)$user['id']);
$doctorId = (int)$doctor['id'];

// Filters
$from   = $_GET['from']   ?? '';
$to     = $_GET['to']     ?? '';
$status = $_GET['status'] ?? '';

$appts = get_doctor_appointments($pdo, $doctorId, $from ?: null, $to ?: null, $status ?: null);

$activePage = 'appointments';
require_once __DIR__ . '/../includes/header.php';
?>

<section class="page-hero">
    <div class="container">
        <span class="badge bg-primary-light text-primary-custom mb-2 px-3 py-2 rounded-pill">Appointments</span>
        <h1 class="fw-bold text-dark-custom mb-1">My Appointments</h1>
        <p class="text-muted-custom mb-0">View, filter, and manage your patient appointments.</p>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-3">
                <?php require __DIR__ . '/../includes/doctor_sidebar.php'; ?>
            </div>

            <div class="col-lg-9">
                <!-- Filter form -->
                <div class="info-card bg-white rounded-4 shadow-sm p-3 mb-4">
                    <form method="GET" class="row g-2 align-items-end">
                        <div class="col-md-3">
                            <label class="form-label small fw-medium mb-1">From</label>
                            <input type="date" name="from" class="form-control form-control-sm" value="<?php echo htmlspecialchars($from); ?>">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small fw-medium mb-1">To</label>
                            <input type="date" name="to" class="form-control form-control-sm" value="<?php echo htmlspecialchars($to); ?>">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small fw-medium mb-1">Status</label>
                            <select name="status" class="form-select form-select-sm">
                                <option value="">All</option>
                                <?php foreach (['pending','confirmed','completed','cancelled','no_show'] as $s): ?>
                                    <option value="<?php echo $s; ?>" <?php echo $status === $s ? 'selected' : ''; ?>>
                                        <?php echo ucfirst(str_replace('_',' ',$s)); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-3 d-flex gap-2">
                            <button type="submit" class="btn btn-primary-custom btn-sm w-100">Filter</button>
                            <a href="appointments.php" class="btn btn-outline-custom btn-sm">Reset</a>
                        </div>
                    </form>
                </div>

                <!-- Table -->
                <div class="info-card bg-white rounded-4 shadow-sm p-4">
                    <?php if (empty($appts)): ?>
                        <div class="text-center py-4">
                            <i class="bi bi-calendar2-x text-muted-custom fs-1"></i>
                            <p class="text-muted-custom mt-2 mb-0">No appointments match your filters.</p>
                        </div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table align-middle">
                                <thead>
                                    <tr class="text-muted-custom small">
                                        <th>Token</th>
                                        <th>Patient</th>
                                        <th>Date / Time</th>
                                        <th>Status</th>
                                        <th class="text-end">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($appts as $a): ?>
                                        <tr>
                                            <td><span class="token-pill">#<?php echo (int)$a['token_number']; ?></span></td>
                                            <td>
                                                <div class="fw-semibold"><?php echo htmlspecialchars($a['patient_name']); ?></div>
                                                <a href="/wellcare/doctor/patient_history.php?pid=<?php echo (int)$a['patient_row_id']; ?>"
                                                   class="small text-primary-custom">View History</a>
                                            </td>
                                            <td>
                                                <div><?php echo date('d M Y', strtotime($a['appointment_date'])); ?></div>
                                                <div class="small text-muted-custom"><?php echo date('h:i A', strtotime($a['appointment_time'])); ?></div>
                                            </td>
                                            <td><?php echo appointment_badge($a['status']); ?></td>
                                            <td class="text-end">
                                                <?php if (in_array($a['status'], ['pending','confirmed'])): ?>
                                                    <a href="/wellcare/doctor/consultation.php?appt_id=<?php echo (int)$a['id']; ?>"
                                                       class="btn btn-sm btn-primary-custom">
                                                        <i class="bi bi-play-fill"></i>Start
                                                    </a>
                                                <?php else: ?>
                                                    <a href="/wellcare/doctor/consultation.php?appt_id=<?php echo (int)$a['id']; ?>"
                                                       class="btn btn-sm btn-outline-custom">View</a>
                                                <?php endif; ?>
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