<?php
$page_title = "My Appointments - WellCare";
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/csrf.php';
require_role('patient');
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/patient_helpers.php';

$user = current_user();
$patient = get_patient_row($pdo, (int)$user['id']);
$patientId = (int)$patient['id'];

$appointments = get_all_appointments($pdo, $patientId);

$activePage = 'appointments';
require_once __DIR__ . '/../includes/header.php';
?>

<section class="page-hero">
    <div class="container">
        <span class="badge bg-primary-light text-primary-custom mb-2 px-3 py-2 rounded-pill">History</span>
        <h1 class="fw-bold text-dark-custom mb-1">My Appointments</h1>
        <p class="text-muted-custom mb-0">View all your past and upcoming appointments.</p>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-3">
                <?php require __DIR__ . '/../includes/patient_sidebar.php'; ?>
            </div>

            <div class="col-lg-9">
                <div class="info-card bg-white rounded-4 shadow-sm p-4">

                    <?php if (isset($_GET['cancelled'])): ?>
                        <div class="alert alert-success rounded-3">
                            <i class="bi bi-check-circle-fill me-2"></i>Appointment cancelled successfully.
                        </div>
                    <?php endif; ?>

                    <?php if (isset($_GET['cancel_error'])): ?>
                        <div class="alert alert-danger rounded-3">
                            <i class="bi bi-exclamation-circle-fill me-2"></i>
                            <?php
                            $msg = 'Could not cancel appointment.';
                            if ($_GET['cancel_error'] === 'rule') $msg = 'This appointment cannot be cancelled (already completed/cancelled, or time has passed).';
                            elseif ($_GET['cancel_error'] === 'notfound') $msg = 'Appointment not found.';
                            elseif ($_GET['cancel_error'] === 'csrf') $msg = 'Security token invalid. Please try again.';
                            echo htmlspecialchars($msg);
                            ?>
                        </div>
                    <?php endif; ?>

                    <?php if (empty($appointments)): ?>
                        <div class="text-center py-5">
                            <i class="bi bi-calendar-x text-muted-custom fs-1"></i>
                            <h5 class="fw-bold text-dark-custom mt-3">No appointments yet</h5>
                            <p class="text-muted-custom">Book your first appointment to get started.</p>
                            <a href="/wellcare/patient/book_appointment.php" class="btn btn-primary-custom">Book Appointment</a>
                        </div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table align-middle">
                                <thead>
                                    <tr class="text-muted-custom small">
                                        <th>Token</th>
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
                                                <div class="fw-semibold"><?php echo htmlspecialchars($a['doctor_name']); ?></div>
                                                <div class="small text-muted-custom"><?php echo htmlspecialchars($a['specialization']); ?></div>
                                            </td>
                                            <td>
                                                <div><?php echo date('d M Y', strtotime($a['appointment_date'])); ?></div>
                                                <div class="small text-muted-custom"><?php echo date('h:i A', strtotime($a['appointment_time'])); ?></div>
                                            </td>
                                            <td><?php echo appointment_badge($a['status']); ?></td>
                                            <td class="text-end">
                                                <?php if (can_cancel_appointment($a)): ?>
                                                    <form method="POST" action="appointment_cancel.php" class="d-inline"
                                                          onsubmit="return confirm('Cancel this appointment?');">
                                                        <?php echo csrf_field(); ?>
                                                        <input type="hidden" name="appointment_id" value="<?php echo (int)$a['id']; ?>">
                                                        <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill">
                                                            <i class="bi bi-x-circle me-1"></i>Cancel
                                                        </button>
                                                    </form>
                                                <?php else: ?>
                                                    <span class="text-muted-custom small">—</span>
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