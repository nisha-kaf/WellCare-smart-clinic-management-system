<?php
/**
 * includes/scheduling_helpers.php
 * Appointment Scheduling Algorithm Helpers (Phase 8)
 */

/**
 * Get day of week (0=Sunday, 6=Saturday)
 */
function get_day_of_week(string $date): int {
    return (int) date('w', strtotime($date));
}

/**
 * Check if doctor is available on given date/time
 */
function is_doctor_available(PDO $pdo, int $doctorId, string $date, string $time): bool {
    $dayOfWeek = get_day_of_week($date);

    $stmt = $pdo->prepare(
        "SELECT start_time, end_time
         FROM doctor_schedules
         WHERE doctor_id = :d
           AND day_of_week = :w
           AND is_active = 1
         LIMIT 1"
    );
    $stmt->execute([':d' => $doctorId, ':w' => $dayOfWeek]);
    $schedule = $stmt->fetch();

    if (!$schedule) {
        return false;  // Doctor doesn't work this day
    }

    // Check time within range
    return ($time >= $schedule['start_time'] && $time < $schedule['end_time']);
}

/**
 * Generate all available slots for a doctor on a given date
 * Returns array of ['time' => 'HH:MM:SS', 'available' => true/false]
 */
function generate_doctor_slots(PDO $pdo, int $doctorId, string $date): array {
    $dayOfWeek = get_day_of_week($date);

    $stmt = $pdo->prepare(
        "SELECT start_time, end_time, slot_duration_minutes
         FROM doctor_schedules
         WHERE doctor_id = :d
           AND day_of_week = :w
           AND is_active = 1
         LIMIT 1"
    );
    $stmt->execute([':d' => $doctorId, ':w' => $dayOfWeek]);
    $schedule = $stmt->fetch();

    if (!$schedule) {
        return [];
    }

    $slots = [];
    $start   = strtotime($schedule['start_time']);
    $end     = strtotime($schedule['end_time']);
    $step    = ((int)$schedule['slot_duration_minutes']) * 60;

    // Get booked slots for this doctor + date
    $booked = $pdo->prepare(
        "SELECT appointment_time FROM appointments
         WHERE doctor_id = :d
           AND appointment_date = :dt
           AND status IN ('pending','confirmed')"
    );
    $booked->execute([':d' => $doctorId, ':dt' => $date]);
    $bookedTimes = $booked->fetchAll(PDO::FETCH_COLUMN);

    for ($t = $start; $t < $end; $t += $step) {
        $slotTime = date('H:i:s', $t);
        $slots[] = [
            'time'      => $slotTime,
            'label'     => date('h:i A', $t),
            'available' => !in_array($slotTime, $bookedTimes),
        ];
    }

    return $slots;
}