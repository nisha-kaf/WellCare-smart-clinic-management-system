-- ============================================================
-- WELLCARE – Demo Seed Data (Roman Nepali Names)
-- Phase 3 – Updated
-- ============================================================
USE wellcare_db;

-- ---- Specializations ----
INSERT INTO specializations (name, description) VALUES
('Cardiology',      'Heart and blood vessel diseases'),
('Orthopedics',     'Bones, joints, and muscle problems'),
('Pediatrics',      'Child healthcare services'),
('Neurology',       'Brain and nervous system disorders'),
('Dermatology',     'Skin, hair, and nail problems'),
('General Medicine','Primary care and general health');

-- ---- Users (admin, doctors, patients) ----
-- Password for ALL demo users: password123
INSERT INTO users (full_name, email, phone, password_hash, role) VALUES
('Sunita Shrestha',    'admin@wellcare.com',    '9841000001',
 '$2y$10$e0MYzXyjpJS7Pd0RVvHwHe1HlCS4bZJ18JYJXc.4dZqE9VvUQ3aXm', 'admin'),

('Dr. Sarita Sharma',  'sarita@wellcare.com',   '9841000002',
 '$2y$10$e0MYzXyjpJS7Pd0RVvHwHe1HlCS4bZJ18JYJXc.4dZqE9VvUQ3aXm', 'doctor'),

('Dr. Rajesh Karki',   'rajesh@wellcare.com',   '9841000003',
 '$2y$10$e0MYzXyjpJS7Pd0RVvHwHe1HlCS4bZJ18JYJXc.4dZqE9VvUQ3aXm', 'doctor'),

('Dr. Anjali Thapa',   'anjali@wellcare.com',   '9841000004',
 '$2y$10$e0MYzXyjpJS7Pd0RVvHwHe1HlCS4bZJ18JYJXc.4dZqE9VvUQ3aXm', 'doctor'),

('Ram Bahadur Tamang', 'patient@wellcare.com',  '9841000005',
 '$2y$10$e0MYzXyjpJS7Pd0RVvHwHe1HlCS4bZJ18JYJXc.4dZqE9VvUQ3aXm', 'patient'),

('Sita Gurung',        'sita@wellcare.com',     '9841000006',
 '$2y$10$e0MYzXyjpJS7Pd0RVvHwHe1HlCS4bZJ18JYJXc.4dZqE9VvUQ3aXm', 'patient'),

('Bikash Adhikari',    'bikash@wellcare.com',   '9841000007',
 '$2y$10$e0MYzXyjpJS7Pd0RVvHwHe1HlCS4bZJ18JYJXc.4dZqE9VvUQ3aXm', 'patient');

-- ---- Patients (extra info) ----
INSERT INTO patients (user_id, date_of_birth, gender, blood_group, address, emergency_contact) VALUES
(5, '1992-03-12', 'male',   'O+', 'Baneshwor, Kathmandu',      '9812345678'),
(6, '1998-07-25', 'female', 'B+', 'Pulchowk, Lalitpur',         '9823456789'),
(7, '1985-11-08', 'male',   'A-', 'Suryabinayak, Bhaktapur',   '9801122334');

-- ---- Doctors (Roman Nepali names) ----
INSERT INTO doctors
(user_id, specialization_id, qualification, experience_years, consultation_fee, bio, is_available)
VALUES
(2, 1, 'MBBS, MD (Cardiology) - TU',      12, 1500.00,
 'Senior cardiologist with 12+ years of experience. MD from Tribhuvan University.', 1),

(3, 2, 'MBBS, MS (Ortho) - KU',            8, 1200.00,
 'Orthopedic surgeon with 8 years of experience. Specializes in joint replacement and sports injuries.', 1),

(4, 3, 'MBBS, MD (Pediatrics) - BPKIHS',   6, 1000.00,
 'Pediatrician with 6 years of experience. Focused on newborn and child healthcare.', 1);

-- ---- Doctor Schedules ----
INSERT INTO doctor_schedules (doctor_id, day_of_week, start_time, end_time, slot_duration_minutes) VALUES
-- Dr. Sarita Sharma (Mon-Fri)
(1, 1, '09:00:00', '17:00:00', 20),
(1, 2, '09:00:00', '17:00:00', 20),
(1, 3, '09:00:00', '17:00:00', 20),
(1, 4, '09:00:00', '17:00:00', 20),
(1, 5, '09:00:00', '17:00:00', 20),
-- Dr. Rajesh Karki (Sun-Fri)
(2, 0, '10:00:00', '16:00:00', 20),
(2, 1, '10:00:00', '16:00:00', 20),
(2, 2, '10:00:00', '16:00:00', 20),
(2, 3, '10:00:00', '16:00:00', 20),
(2, 4, '10:00:00', '16:00:00', 20),
(2, 5, '10:00:00', '14:00:00', 20),
-- Dr. Anjali Thapa (Mon-Sat)
(3, 1, '09:00:00', '15:00:00', 20),
(3, 2, '09:00:00', '15:00:00', 20),
(3, 3, '09:00:00', '15:00:00', 20),
(3, 4, '09:00:00', '15:00:00', 20),
(3, 5, '09:00:00', '15:00:00', 20),
(3, 6, '09:00:00', '13:00:00', 20);

-- ---- Demo Contact Message ----
INSERT INTO contact_messages (name, email, subject, message) VALUES
('Suman Bhattarai', 'suman@example.com', 'Appointment Inquiry',
 'Namaste, I would like to book an appointment with Dr. Sarita Sharma. Please share available slots.');

-- ============================================================
-- Demo password for ALL users: password123
-- (Placeholder hash – real hashes will be generated via
-- registration form in Phase 4.)
-- ============================================================