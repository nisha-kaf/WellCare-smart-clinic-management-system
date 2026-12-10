<?php
// expects: $activePage (string)
$doctorNav = [
    'dashboard'    => ['url' => '/wellcare/doctor/dashboard.php',    'icon' => 'bi-speedometer2',     'label' => 'Dashboard'],
    'appointments' => ['url' => '/wellcare/doctor/appointments.php', 'icon' => 'bi-calendar2-check',  'label' => 'Appointments'],
    'queue'        => ['url' => '/wellcare/doctor/queue.php',        'icon' => 'bi-people',           'label' => "Today's Queue"],
    'profile'      => ['url' => '/wellcare/doctor/profile.php',      'icon' => 'bi-person-circle',    'label' => 'My Profile'],
];
?>
<div class="info-card bg-white rounded-4 shadow-sm p-3 patient-sidebar">
    <ul class="list-unstyled mb-0 patient-nav">
        <?php foreach ($doctorNav as $key => $item): ?>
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