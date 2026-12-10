<?php
/**
 * includes/common_helpers.php
 * Shared helper functions used by patient, doctor, and admin modules.
 * Include this wherever you need appointment_badge() or similar.
 */

/**
 * Appointment status badge HTML
 */
function appointment_badge(string $status): string {
    $map = [
        'pending'   => ['bg' => '#FFF4D6', 'color' => '#946200', 'label' => 'Pending'],
        'confirmed' => ['bg' => '#D6F1FF', 'color' => '#005F87', 'label' => 'Confirmed'],
        'completed' => ['bg' => '#D6FFE7', 'color' => '#086B44', 'label' => 'Completed'],
        'cancelled' => ['bg' => '#FFE0E0', 'color' => '#A72B2B', 'label' => 'Cancelled'],
        'no_show'   => ['bg' => '#EEE',    'color' => '#555',    'label' => 'No Show'],
    ];
    $b = $map[$status] ?? ['bg' => '#EEE', 'color' => '#555', 'label' => ucfirst($status)];
    return '<span class="appt-badge" style="background:' . $b['bg'] . ';color:' . $b['color'] . ';">'
        . htmlspecialchars($b['label']) . '</span>';
}