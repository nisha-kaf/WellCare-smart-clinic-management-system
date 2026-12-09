<?php
/**
 * includes/patient_helpers.php
 * Reusable helpers for patient module
 */

/**
 * Get the patients.id for the currently logged-in patient user
 */
function get_patient_row(PDO $pdo, int $userId): ?array {
    $stmt = $pdo->prepare("SELECT * FROM patients WHERE user_id = :uid LIMIT 1");
    $stmt->execute([':uid' => $userId]);
    $row = $stmt->fetch();
    return $row ?: null;
}

/**
 * Count appointments for patient by status
 */
function count_patient_appointments(PDO $pdo, int $patientId, ?string $status = null): int {
    if ($status !== null) {
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM appointments WHERE patient_id = :pid AND status = :s");
        $stmt->execute([':pid' => $patientId, ':s' => $status]);
    } else {
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM appointments WHERE patient_id = :pid");
        $stmt->execute([':pid' => $patientId]);
    }
    return (int) $stmt->fetchColumn();
}

/**
 * Get upcoming appointments (pending/confirmed, today or future)
 */
function get_upcoming_appointments(PDO $pdo, int $patientId, int $limit = 5): array {
    $sql = "SELECT a.*, u.full_name AS doctor_name, s.name AS specialization
            FROM appointments a
            JOIN doctors d ON a.doctor_id = d.id
            JOIN users u ON d.user_id = u.id
            JOIN specializations s ON d.specialization_id = s.id
            WHERE a.patient_id = :pid
              AND a.status IN ('pending', 'confirmed')
              AND a.appointment_date >= CURDATE()
            ORDER BY a.appointment_date ASC, a.appointment_time ASC
            LIMIT " . (int)$limit;
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':pid' => $patientId]);
    return $stmt->fetchAll();
}

/**
 * Get all appointments (history)
 */
function get_all_appointments(PDO $pdo, int $patientId): array {
    $sql = "SELECT a.*, u.full_name AS doctor_name, s.name AS specialization
            FROM appointments a
            JOIN doctors d ON a.doctor_id = d.id
            JOIN users u ON d.user_id = u.id
            JOIN specializations s ON d.specialization_id = s.id
            WHERE a.patient_id = :pid
            ORDER BY a.appointment_date DESC, a.appointment_time DESC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':pid' => $patientId]);
    return $stmt->fetchAll();
}

/**
 * Get active doctors with their specialization
 */
function get_active_doctors(PDO $pdo): array {
    $sql = "SELECT d.id, u.full_name AS doctor_name, s.name AS specialization,
                   d.consultation_fee, d.experience_years, d.qualification
            FROM doctors d
            JOIN users u ON d.user_id = u.id
            JOIN specializations s ON d.specialization_id = s.id
            WHERE d.is_available = 1 AND u.is_active = 1
            ORDER BY u.full_name ASC";
    return $pdo->query($sql)->fetchAll();
}

/**
 * Appointment status badge HTML
 */
function appointment_badge(string $status): string {
    $map = [
        'pending'   => ['bg' => '#FFF4D6', 'color' => '#946200', 'label' => 'Pending'],
        'confirmed' => ['bg' => '#D6F1FF', 'color' => '#005F87', 'label' => 'Confirmed'],
        'completed' => ['bg' => '#D6FFE7', 'color' => '#086B44', 'label' => 'Completed'],
        'cancelled' => ['bg' => '#FFE0E0', 'color' => '#A72B2B', 'label' => 'Cancelled'],
        'no_show'   => ['bg' => '#EEE', 'color' => '#555', 'label' => 'No Show'],
    ];
    $b = $map[$status] ?? ['bg' => '#EEE', 'color' => '#555', 'label' => ucfirst($status)];
    return '<span class="appt-badge" style="background:' . $b['bg'] . ';color:' . $b['color'] . ';">'
        . htmlspecialchars($b['label']) . '</span>';
}

/**
 * Can this appointment be cancelled?
 * Rule: only pending/confirmed AND appointment is in the future (or today before slot time).
 */
function can_cancel_appointment(array $appt): bool {
    if (!in_array($appt['status'], ['pending', 'confirmed'], true)) {
        return false;
    }
    $apptTs = strtotime($appt['appointment_date'] . ' ' . $appt['appointment_time']);
    return $apptTs > time();
}