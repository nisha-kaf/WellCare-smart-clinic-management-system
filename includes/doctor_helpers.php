<?php
/**
 * includes/doctor_helpers.php
 * Reusable helpers for doctor module
 */
require_once __DIR__ . '/common_helpers.php';

/**
 * Get doctors.id row for logged-in doctor user
 */
function get_doctor_row(PDO $pdo, int $userId): ?array {
    $stmt = $pdo->prepare(
        "SELECT d.*, u.full_name AS doctor_name, u.email, u.phone,
                s.name AS specialization
         FROM doctors d
         JOIN users u ON d.user_id = u.id
         JOIN specializations s ON d.specialization_id = s.id
         WHERE d.user_id = :uid LIMIT 1"
    );
    $stmt->execute([':uid' => $userId]);
    $row = $stmt->fetch();
    return $row ?: null;
}

/**
 * Count appointments for doctor by status (optionally for today only)
 */
function count_doctor_appointments(PDO $pdo, int $doctorId, ?string $status = null, bool $todayOnly = false): int {
    $sql = "SELECT COUNT(*) FROM appointments WHERE doctor_id = :d";
    $params = [':d' => $doctorId];

    if ($status !== null) {
        $sql .= " AND status = :s";
        $params[':s'] = $status;
    }
    if ($todayOnly) {
        $sql .= " AND appointment_date = CURDATE()";
    }

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return (int) $stmt->fetchColumn();
}

/**
 * Get today's appointments for doctor (with patient info)
 */
function get_today_appointments(PDO $pdo, int $doctorId): array {
    $sql = "SELECT a.*, pu.full_name AS patient_name, p.id AS patient_row_id,
                   p.gender, p.blood_group
            FROM appointments a
            JOIN patients p ON a.patient_id = p.id
            JOIN users pu ON p.user_id = pu.id
            WHERE a.doctor_id = :d
              AND a.appointment_date = CURDATE()
            ORDER BY a.appointment_time ASC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':d' => $doctorId]);
    return $stmt->fetchAll();
}

/**
 * Get all appointments for doctor (with optional filters)
 */
function get_doctor_appointments(PDO $pdo, int $doctorId, ?string $fromDate = null, ?string $toDate = null, ?string $status = null): array {
    $sql = "SELECT a.*, pu.full_name AS patient_name, p.id AS patient_row_id
            FROM appointments a
            JOIN patients p ON a.patient_id = p.id
            JOIN users pu ON p.user_id = pu.id
            WHERE a.doctor_id = :d";
    $params = [':d' => $doctorId];

    if ($fromDate) { $sql .= " AND a.appointment_date >= :from"; $params[':from'] = $fromDate; }
    if ($toDate)   { $sql .= " AND a.appointment_date <= :to";   $params[':to']   = $toDate; }
    if ($status)   { $sql .= " AND a.status = :s";               $params[':s']    = $status; }

    $sql .= " ORDER BY a.appointment_date DESC, a.appointment_time DESC LIMIT 200";
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll();
}

/**
 * Get consultation by appointment id (or null)
 */
function get_consultation_by_appointment(PDO $pdo, int $appointmentId): ?array {
    $stmt = $pdo->prepare("SELECT * FROM consultations WHERE appointment_id = :a LIMIT 1");
    $stmt->execute([':a' => $appointmentId]);
    $row = $stmt->fetch();
    return $row ?: null;
}

/**
 * Get full patient history for a given patients.id
 */
function get_patient_history(PDO $pdo, int $patientId): array {
    $sql = "SELECT c.*,
                   a.appointment_date, a.token_number,
                   du.full_name AS doctor_name,
                   s.name AS specialization
            FROM consultations c
            JOIN appointments a ON c.appointment_id = a.id
            JOIN doctors d ON c.doctor_id = d.id
            JOIN users du ON d.user_id = du.id
            JOIN specializations s ON d.specialization_id = s.id
            WHERE c.patient_id = :pid
            ORDER BY c.created_at DESC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':pid' => $patientId]);
    return $stmt->fetchAll();
}

/**
 * Get prescriptions for a consultation
 */
function get_prescription_items(PDO $pdo, int $consultationId): array {
    $sql = "SELECT pi.* FROM prescription_items pi
            JOIN prescriptions pr ON pi.prescription_id = pr.id
            WHERE pr.consultation_id = :c
            ORDER BY pi.id ASC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':c' => $consultationId]);
    return $stmt->fetchAll();
}

/**
 * Queue status badge
 */
function queue_badge(?string $status): string {
    $map = [
        'waiting'         => ['bg' => '#FFF4D6', 'color' => '#946200', 'label' => 'Waiting'],
        'called'          => ['bg' => '#D6F1FF', 'color' => '#005F87', 'label' => 'Called'],
        'in_consultation' => ['bg' => '#E7DBFF', 'color' => '#462C8A', 'label' => 'In Consultation'],
        'done'            => ['bg' => '#D6FFE7', 'color' => '#086B44', 'label' => 'Done'],
        'skipped'         => ['bg' => '#EEE',    'color' => '#555',    'label' => 'Skipped'],
    ];
    $b = $map[$status ?? 'waiting'] ?? $map['waiting'];
    return '<span class="appt-badge" style="background:' . $b['bg'] . ';color:' . $b['color'] . ';">'
        . htmlspecialchars($b['label']) . '</span>';
}