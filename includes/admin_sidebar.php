<?php
// expects: $activePage (string)
$adminNav = [
    'dashboard'       => ['url' => '/wellcare/admin/dashboard.php',       'icon' => 'bi-speedometer2',      'label' => 'Dashboard'],
    'patients'        => ['url' => '/wellcare/admin/patients.php',        'icon' => 'bi-people',            'label' => 'Patients'],
    'doctors'         => ['url' => '/wellcare/admin/doctors.php',         'icon' => 'bi-person-badge',      'label' => 'Doctors'],
    'specializations' => ['url' => '/wellcare/admin/specializations.php', 'icon' => 'bi-tags',              'label' => 'Specializations'],
    'appointments'    => ['url' => '/wellcare/admin/appointments.php',    'icon' => 'bi-calendar2-check',   'label' => 'Appointments'],
    'messages'        => ['url' => '/wellcare/admin/messages.php',        'icon' => 'bi-envelope',          'label' => 'Contact Messages'],
    'settings'        => ['url' => '/wellcare/admin/settings.php',        'icon' => 'bi-gear',              'label' => 'Settings'],
];
?>
<div class="info-card bg-white rounded-4 shadow-sm p-3 patient-sidebar">
    <ul class="list-unstyled mb-0 patient-nav">
        <?php foreach ($adminNav as $key => $item): ?>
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