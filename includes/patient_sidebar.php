<?php
// expects: $activePage (string) one of dashboard, book, appointments, profile
$patientNav = [
    'dashboard'    => ['url' => '/wellcare/patient/dashboard.php',    'icon' => 'bi-speedometer2',     'label' => 'Dashboard'],
    'book'         => ['url' => '/wellcare/patient/book_appointment.php','icon' => 'bi-calendar2-plus','label' => 'Book Appointment'],
    'appointments' => ['url' => '/wellcare/patient/appointments.php', 'icon' => 'bi-list-check',      'label' => 'My Appointments'],
    'profile'      => ['url' => '/wellcare/patient/profile.php',      'icon' => 'bi-person-circle',   'label' => 'My Profile'],
];
?>
<div class="info-card bg-white rounded-4 shadow-sm p-3 patient-sidebar">
    <ul class="list-unstyled mb-0 patient-nav">
        <?php foreach ($patientNav as $key => $item): ?>
            <li>
                <a href="<?php echo $item['url']; ?>"
                   class="patient-nav-link <?php echo ($activePage === $key) ? 'active' : ''; ?>">
                    <i class="bi <?php echo $item['icon']; ?> me-2"></i><?php echo $item['label']; ?>
                </a>
            </li>
        <?php endforeach; ?>
        <li class="mt-2 border-top pt-2">
            <a href="/wellcare/logout.php" class="patient-nav-link text-danger-custom">
                <i class="bi bi-box-arrow-right me-2"></i>Logout
            </a>
        </li>
    </ul>
</div>