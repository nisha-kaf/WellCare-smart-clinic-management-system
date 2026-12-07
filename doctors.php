<?php
$page_title = "Our Doctors - WellCare";
require_once __DIR__ . '/includes/header.php';

// ---- DEMO DATA ----
// Phase 3 ma yo data MySQL bata aauxa. Aile demo (sample) data use gareko.
$doctors = [
    [
        'name' => 'Dr. Sarah Smith',
        'specialization' => 'Cardiology',
        'experience' => '12 Years',
        'availability' => 'Mon - Fri, 9AM - 5PM',
        'status' => 'Available',
        'image' => 'https://images.unsplash.com/photo-1559839734-2b71ea197ec2?auto=format&fit=crop&w=400&q=80',
    ],
    [
        'name' => 'Dr. Rajesh Sharma',
        'specialization' => 'Orthopedics',
        'experience' => '8 Years',
        'availability' => 'Mon - Sat, 10AM - 4PM',
        'status' => 'Available',
        'image' => 'https://images.unsplash.com/photo-1612349317150-e413f6a5b16d?auto=format&fit=crop&w=400&q=80',
    ],
    [
        'name' => 'Dr. Anjali Thapa',
        'specialization' => 'Pediatrics',
        'experience' => '6 Years',
        'availability' => 'Tue - Sat, 9AM - 3PM',
        'status' => 'Available',
        'image' => 'https://images.unsplash.com/photo-1594824476967-48c8b964273f?auto=format&fit=crop&w=400&q=80',
    ],
    [
        'name' => 'Dr. Michael Chen',
        'specialization' => 'Neurology',
        'experience' => '15 Years',
        'availability' => 'Mon - Wed, 11AM - 6PM',
        'status' => 'Busy',
        'image' => 'https://images.unsplash.com/photo-1622253692010-333f2da6031d?auto=format&fit=crop&w=400&q=80',
    ],
    [
        'name' => 'Dr. Priya Karki',
        'specialization' => 'Dermatology',
        'experience' => '5 Years',
        'availability' => 'Mon - Fri, 10AM - 4PM',
        'status' => 'Available',
        'image' => 'https://images.unsplash.com/photo-1527613426441-4da17471b66d?auto=format&fit=crop&w=400&q=80',
    ],
    [
        'name' => 'Dr. David Brown',
        'specialization' => 'General Medicine',
        'experience' => '10 Years',
        'availability' => 'Mon - Sat, 8AM - 2PM',
        'status' => 'Available',
        'image' => 'https://images.unsplash.com/photo-1537368910025-700350fe46c7?auto=format&fit=crop&w=400&q=80',
    ],
];

// Unique specializations for filter dropdown
$specializations = array_values(array_unique(array_column($doctors, 'specialization')));
sort($specializations);
?>

<!-- Page Hero -->
<section class="page-hero">
    <div class="container text-center">
        <span class="badge bg-primary-light text-primary-custom mb-3 px-3 py-2 rounded-pill">Our Team</span>
        <h1 class="display-4 fw-bold text-dark-custom mb-3">Meet Our Doctors</h1>
        <p class="lead text-muted-custom mx-auto" style="max-width: 700px;">
            Experienced specialists dedicated to your health. Find the right doctor and book your appointment.
        </p>
    </div>
</section>

<!-- Search & Filter -->
<section class="py-4">
    <div class="container">
        <div class="row g-3 justify-content-center">
            <div class="col-lg-5 col-md-6">
                <div class="input-group shadow-sm rounded-3 overflow-hidden">
                    <span class="input-group-text bg-white border-0"><i class="bi bi-search text-primary-custom"></i></span>
                    <input type="text" id="searchDoctor" class="form-control border-0 py-3" placeholder="Search doctor by name...">
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <select id="filterSpecialization" class="form-select border-0 shadow-sm py-3">
                    <option value="">All Specializations</option>
                    <?php foreach ($specializations as $spec): ?>
                        <option value="<?php echo htmlspecialchars($spec); ?>"><?php echo htmlspecialchars($spec); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>
    </div>
</section>

<!-- Doctors Grid -->
<section class="py-4">
    <div class="container">
        <div class="row g-4" id="doctorGrid">
            <?php foreach ($doctors as $doc): ?>
                <div class="col-lg-4 col-md-6 doctor-item"
                     data-name="<?php echo strtolower(htmlspecialchars($doc['name'])); ?>"
                     data-specialization="<?php echo htmlspecialchars($doc['specialization']); ?>">
                    <div class="doctor-card bg-white rounded-4 shadow-sm h-100 overflow-hidden">
                        <div class="doctor-img-wrapper">
                            <img src="<?php echo htmlspecialchars($doc['image']); ?>"
                                 alt="<?php echo htmlspecialchars($doc['name']); ?>"
                                 class="doctor-img">
                            <span class="status-badge <?php echo $doc['status'] === 'Available' ? 'status-available' : 'status-busy'; ?>">
                                <i class="bi bi-circle-fill me-1" style="font-size: 0.5rem;"></i>
                                <?php echo htmlspecialchars($doc['status']); ?>
                            </span>
                        </div>
                        <div class="p-4">
                            <h5 class="fw-bold text-dark-custom mb-1"><?php echo htmlspecialchars($doc['name']); ?></h5>
                            <p class="text-primary-custom small fw-semibold mb-2"><?php echo htmlspecialchars($doc['specialization']); ?></p>
                            <p class="text-muted-custom small mb-1"><i class="bi bi-briefcase me-2"></i><?php echo htmlspecialchars($doc['experience']); ?> Experience</p>
                            <p class="text-muted-custom small mb-3"><i class="bi bi-clock me-2"></i><?php echo htmlspecialchars($doc['availability']); ?></p>
                            <a href="register.php" class="btn btn-primary-custom w-100">Book Appointment</a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- No results message -->
        <div id="noResults" class="text-center py-5 d-none">
            <i class="bi bi-search text-muted-custom fs-1"></i>
            <h4 class="fw-bold text-dark-custom mt-3">No doctors found</h4>
            <p class="text-muted-custom">Try a different name or specialization.</p>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>