/* ============================
   PHASE 2 – Doctor Search & Filter
   ============================ */
document.addEventListener('DOMContentLoaded', () => {
    const searchInput = document.getElementById('searchDoctor');
    const filterSelect = document.getElementById('filterSpecialization');
    const doctorItems = document.querySelectorAll('.doctor-item');
    const noResults = document.getElementById('noResults');

    if (!searchInput || !filterSelect) return; // Not on doctors page

    function filterDoctors() {
        const search = searchInput.value.toLowerCase().trim();
        const spec = filterSelect.value;
        let visibleCount = 0;

        doctorItems.forEach(item => {
            const name = item.getAttribute('data-name');
            const itemSpec = item.getAttribute('data-specialization');

            const matchesSearch = name.includes(search);
            const matchesSpec = spec === '' || itemSpec === spec;

            if (matchesSearch && matchesSpec) {
                item.classList.remove('d-none');
                visibleCount++;
            } else {
                item.classList.add('d-none');
            }
        });

        if (noResults) {
            if (visibleCount === 0) {
                noResults.classList.remove('d-none');
            } else {
                noResults.classList.add('d-none');
            }
        }
    }

    searchInput.addEventListener('input', filterDoctors);
    filterSelect.addEventListener('change', filterDoctors);
});


/* ============================
   PHASE 2 – Contact Form Validation
   ============================ */
document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('contactForm');
    if (!form) return; // Not on contact page

    form.addEventListener('submit', (e) => {
        let isValid = true;

        // Validate all fields
        const fields = form.querySelectorAll('input, textarea');
        fields.forEach(field => {
            if (!field.checkValidity()) {
                isValid = false;
                field.classList.add('is-invalid');
            } else {
                field.classList.remove('is-invalid');
            }
        });

        if (!isValid) {
            e.preventDefault();
            e.stopPropagation();
        }
        form.classList.add('was-validated');
    });

    // Real-time clearing of error on input
    form.querySelectorAll('input, textarea').forEach(field => {
        field.addEventListener('input', () => {
            if (field.checkValidity()) {
                field.classList.remove('is-invalid');
            }
        });
    });
});