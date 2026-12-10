<?php
$page_title = "Today's Queue - WellCare";
require_once __DIR__ . '/../includes/auth.php';
require_role('doctor');
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/doctor_helpers.php';

$user = current_user();
$doctor = get_doctor_row($pdo, (int)$user['id']);
$doctorId = (int)$doctor['id'];

// Today's appointments with queue info (if queue row exists)
$sql = "SELECT a.*, pu.full_name AS patient_name, p.id AS patient_row_id,
               q.id AS queue_id, q.status AS queue_status, q.priority
        FROM appointments a
        JOIN patients p ON a.patient_id = p.id
        JOIN users pu ON p.user_id = pu.id
        LEFT JOIN queues q ON q.appointment_id = a.id AND q.queue_date = CURDATE()
        WHERE a.doctor_id = :d
          AND a.appointment_date = CURDATE()
          AND a.status IN ('pending','confirmed','completed')
        ORDER BY
            CASE q.priority WHEN 'emergency' THEN 1 WHEN 'urgent' THEN 2 ELSE 3 END,
            a.appointment_time ASC";
$stmt = $pdo->prepare($sql);
$stmt->execute([':d' => $doctorId]);
$todayQueue = $stmt->fetchAll();

$activePage = 'queue';
require_once __DIR__ . '/../includes/header.php';
?>

<section class="page-hero">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <span class="badge bg-primary-light text-primary-custom mb-2 px-3 py-2 rounded-pill">Queue</span>
                <h1 class="fw-bold text-dark-custom mb-1">Today's Patient Queue</h1>
                <p class="text-muted-custom mb-0"><?php echo date('l, d M Y'); ?></p>
            </div>
            <a href="/wellcare/doctor/dashboard.php" class="btn btn-outline-custom">← Dashboard</a>
        </div>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-3">
                <?php require __DIR__ . '/../includes/doctor_sidebar.php'; ?>
            </div>

            <div class="col-lg-9">
                <div class="info-card bg-white rounded-4 shadow-sm p-4">
                    <h5 class="fw-bold text-dark-custom mb-3">Active Queue</h5>

                    <div class="alert alert-info small mb-3">
                        <i class="bi bi-info-circle me-1"></i>
                        FIFO + Priority queue algorithm will be fully implemented in <strong>Phase 9</strong>. Currently showing appointments sorted by priority and time.
                    </div>

                    <?php if (empty($todayQueue)): ?>
                        <div class="text-center py-4">
                            <i class="bi bi-people text-muted-custom fs-1"></i>
                            <p class="text-muted-custom mt-2 mb-0">No patients in today's queue.</p>
                        </div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table align-middle">
                                <thead>
                                    <tr class="text-muted-custom small">
                                        <th>#</th>
                                        <th>Token</th>
                                        <th>Patient</th>
                                        <th>Time</th>
                                        <th>Priority</th>
                                        <th>Queue Status</th>
                                        <th class="text-end">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($todayQueue as $i => $q): ?>
                                        <tr>
                                            <td><?php echo $i + 1; ?></td>
                                            <td><span class="token-pill">#<?php echo (int)$q['token_number']; ?></span></td>
                                            <td><?php echo htmlspecialchars($q['patient_name']); ?></td>
                                            <td><?php echo date('h:i A', strtotime($q['appointment_time'])); ?></td>
                                            <td>
                                                <?php
                                                $p = $q['priority'] ?? 'normal';
                                                $pMap = ['emergency' => 'danger', 'urgent' => 'warning', 'normal' => 'secondary'];
                                                $pClass = $pMap[$p] ?? 'secondary';
                                                ?>
                                                <span class="badge bg-<?php echo $pClass; ?>"><?php echo ucfirst($p); ?></span>
                                            </td>
                                            <td><?php echo queue_badge($q['queue_status']); ?></td>
                                            <td class="text-end">
                                                <a href="/wellcare/doctor/consultation.php?appt_id=<?php echo (int)$q['id']; ?>"
                                                   class="btn btn-sm btn-primary-custom">
                                                    <?php echo in_array($q['status'], ['pending','confirmed']) ? 'Start' : 'View'; ?>
                                                </a>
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