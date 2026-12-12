<?php
/**
 * includes/admin_helpers.php
 * Reusable helpers for admin module
 */

require_once __DIR__ . '/common_helpers.php';

/**
 * Count rows with optional WHERE clause
 */
function admin_count(PDO $pdo, string $table, string $where = '1=1', array $params = []): int {
    // whitelist tables to prevent SQL injection through $table
    $allowed = ['users','patients','doctors','appointments','specializations','contact_messages','bills','payments','queues','consultations'];
    if (!in_array($table, $allowed, true)) {
        throw new InvalidArgumentException("Invalid table: $table");
    }
    $sql = "SELECT COUNT(*) FROM $table WHERE $where";
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return (int) $stmt->fetchColumn();
}

/**
 * Get all patients with user info + appointment count
 */
function admin_get_patients(PDO $pdo, string $search = ''): array {
    $sql = "SELECT p.*, u.full_name, u.email, u.phone, u.is_active, u.created_at AS user_created,
                   (SELECT COUNT(*) FROM appointments a WHERE a.patient_id = p.id) AS appt_count
            FROM patients p
            JOIN users u ON p.user_id = u.id";
    $params = [];
    if ($search !== '') {
        $sql .= " WHERE u.full_name LIKE :name OR u.email LIKE :email OR u.phone LIKE :phone";
        $like = '%' . $search . '%';
        $params[':name']  = $like;
        $params[':email'] = $like;
        $params[':phone'] = $like;
    }
    $sql .= " ORDER BY p.id DESC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll();
}

/**
 * Get single patient full detail
 */
function admin_get_patient(PDO $pdo, int $patientId): ?array {
    $sql = "SELECT p.*, u.full_name, u.email, u.phone, u.is_active, u.created_at AS user_created
            FROM patients p JOIN users u ON p.user_id = u.id
            WHERE p.id = :id LIMIT 1";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':id' => $patientId]);
    $row = $stmt->fetch();
    return $row ?: null;
}

/**
 * Get appointments for a patient (admin view)
 */
function admin_patient_appointments(PDO $pdo, int $patientId): array {
    $sql = "SELECT a.*, du.full_name AS doctor_name, s.name AS specialization
            FROM appointments a
            JOIN doctors d ON a.doctor_id = d.id
            JOIN users du ON d.user_id = du.id
            JOIN specializations s ON d.specialization_id = s.id
            WHERE a.patient_id = :pid
            ORDER BY a.appointment_date DESC, a.appointment_time DESC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':pid' => $patientId]);
    return $stmt->fetchAll();
}

/**
 * Get doctors with full info
 */
function admin_get_doctors(PDO $pdo, string $search = '', ?int $specId = null): array {
    $sql = "SELECT d.*, u.full_name, u.email, u.phone, u.is_active,
                   s.name AS specialization
            FROM doctors d
            JOIN users u ON d.user_id = u.id
            JOIN specializations s ON d.specialization_id = s.id
            WHERE 1=1";
    $params = [];
    if ($search !== '') {
        $sql .= " AND (u.full_name LIKE :name OR u.email LIKE :email)";
        $like = '%' . $search . '%';
        $params[':name']  = $like;
        $params[':email'] = $like;
    }
    if ($specId !== null && $specId > 0) {
        $sql .= " AND d.specialization_id = :sp";
        $params[':sp'] = $specId;
    }
    $sql .= " ORDER BY u.full_name ASC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll();
}

/**
 * Get all specializations with doctor count
 */
function admin_get_specializations(PDO $pdo): array {
    $sql = "SELECT s.*, (SELECT COUNT(*) FROM doctors d WHERE d.specialization_id = s.id) AS doctor_count
            FROM specializations s
            ORDER BY s.name ASC";
    return $pdo->query($sql)->fetchAll();
}

/**
 * Dashboard stats (all-in-one)
 */
function admin_dashboard_stats(PDO $pdo): array {
    return [
        'patients'         => admin_count($pdo, 'patients'),
        'doctors'          => admin_count($pdo, 'doctors'),
        'appointments'     => admin_count($pdo, 'appointments'),
        'today_appts'      => admin_count($pdo, 'appointments', 'appointment_date = CURDATE()'),
        'completed_appts'  => admin_count($pdo, 'appointments', "status = 'completed'"),
        'pending_appts'    => admin_count($pdo, 'appointments', "status = 'pending'"),
        'cancelled_appts'  => admin_count($pdo, 'appointments', "status = 'cancelled'"),
        'unread_messages'  => admin_count($pdo, 'contact_messages', 'is_read = 0'),
    ];
}

/**
 * Get single doctor full detail
 */
function admin_get_doctor(PDO $pdo, int $doctorId): ?array {
    $sql = "SELECT d.*, u.full_name, u.email, u.phone, u.is_active,
                   s.name AS specialization
            FROM doctors d
            JOIN users u ON d.user_id = u.id
            JOIN specializations s ON d.specialization_id = s.id
            WHERE d.id = :id LIMIT 1";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':id' => $doctorId]);
    $row = $stmt->fetch();
    return $row ?: null;
}

/**
 * Get all specializations (simple, no doctor count)
 */
function admin_specializations_list(PDO $pdo): array {
    return $pdo->query("SELECT * FROM specializations ORDER BY name ASC")->fetchAll();
}

/**
 * Get specialization by id
 */
function admin_get_specialization(PDO $pdo, int $id): ?array {
    $stmt = $pdo->prepare("SELECT * FROM specializations WHERE id = :id LIMIT 1");
    $stmt->execute([':id' => $id]);
    $row = $stmt->fetch();
    return $row ?: null;
}

/**
 * Count doctors in a specialization
 */
function admin_specialization_doctor_count(PDO $pdo, int $specId): int {
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM doctors WHERE specialization_id = :id");
    $stmt->execute([':id' => $specId]);
    return (int) $stmt->fetchColumn();
}

/**
 * Get all appointments with optional filters (admin view)
 */
function admin_get_appointments(
    PDO $pdo,
    ?string $from = null,
    ?string $to = null,
    ?string $status = null,
    ?int $doctorId = null,
    ?int $patientId = null,
    string $search = ''
): array {
    $sql = "SELECT a.*,
                   pu.full_name AS patient_name, pu.email AS patient_email,
                   du.full_name AS doctor_name,
                   s.name AS specialization
            FROM appointments a
            JOIN patients p ON a.patient_id = p.id
            JOIN users pu ON p.user_id = pu.id
            JOIN doctors d ON a.doctor_id = d.id
            JOIN users du ON d.user_id = du.id
            JOIN specializations s ON d.specialization_id = s.id
            WHERE 1=1";
    $params = [];

    if ($from) { $sql .= " AND a.appointment_date >= :from"; $params[':from'] = $from; }
    if ($to)   { $sql .= " AND a.appointment_date <= :to";   $params[':to']   = $to; }
    if ($status) { $sql .= " AND a.status = :status"; $params[':status'] = $status; }
    if ($doctorId) { $sql .= " AND a.doctor_id = :did"; $params[':did'] = $doctorId; }
    if ($patientId) { $sql .= " AND a.patient_id = :pid"; $params[':pid'] = $patientId; }
    if ($search !== '') {
        $sql .= " AND (pu.full_name LIKE :pname OR du.full_name LIKE :dname OR pu.email LIKE :pemail)";
        $like = '%' . $search . '%';
        $params[':pname']  = $like;
        $params[':dname']  = $like;
        $params[':pemail'] = $like;
    }

    $sql .= " ORDER BY a.appointment_date DESC, a.appointment_time DESC LIMIT 300";
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll();
}

/**
 * Get single appointment (admin view)
 */
function admin_get_appointment(PDO $pdo, int $apptId): ?array {
    $sql = "SELECT a.*,
                   pu.full_name AS patient_name, pu.email AS patient_email, pu.phone AS patient_phone,
                   p.gender, p.blood_group, p.id AS patient_row_id,
                   du.full_name AS doctor_name, du.email AS doctor_email,
                   d.id AS doctor_row_id, d.consultation_fee,
                   s.name AS specialization
            FROM appointments a
            JOIN patients p ON a.patient_id = p.id
            JOIN users pu ON p.user_id = pu.id
            JOIN doctors d ON a.doctor_id = d.id
            JOIN users du ON d.user_id = du.id
            JOIN specializations s ON d.specialization_id = s.id
            WHERE a.id = :id LIMIT 1";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':id' => $apptId]);
    $row = $stmt->fetch();
    return $row ?: null;
}

/**
 * Get all contact messages
 */
function admin_get_messages(PDO $pdo, string $filter = 'all', string $search = ''): array {
    $sql = "SELECT * FROM contact_messages WHERE 1=1";
    $params = [];
    if ($filter === 'unread') { $sql .= " AND is_read = 0"; }
    if ($filter === 'read')   { $sql .= " AND is_read = 1"; }
    if ($search !== '') {
        $sql .= " AND (name LIKE :n OR email LIKE :e OR subject LIKE :s OR message LIKE :m)";
        $like = '%' . $search . '%';
        $params[':n'] = $like; $params[':e'] = $like;
        $params[':s'] = $like; $params[':m'] = $like;
    }
    $sql .= " ORDER BY created_at DESC LIMIT 100";
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll();
}

/**
 * Get single contact message
 */
function admin_get_message(PDO $pdo, int $id): ?array {
    $stmt = $pdo->prepare("SELECT * FROM contact_messages WHERE id = :id LIMIT 1");
    $stmt->execute([':id' => $id]);
    $row = $stmt->fetch();
    return $row ?: null;
}