CREATE DATABASE IF NOT EXISTS neurocare_hms CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE neurocare_hms;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS login_activity_logs, activity_logs, feedback, notices, attendance, discharges, admissions, beds, payments, billing, lab_reports, lab_tests, medicine_sales, medicines, prescriptions, medical_history, appointments, emergency_contacts, insurance, ambulance, staff, patients, doctors, departments, admins, system_settings;
SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    email VARCHAR(160) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(40),
    photo VARCHAR(255),
    status ENUM('active','inactive') NOT NULL DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE departments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL UNIQUE,
    description TEXT,
    floor VARCHAR(60),
    status ENUM('active','inactive') NOT NULL DEFAULT 'active'
) ENGINE=InnoDB;

CREATE TABLE doctors (
    id INT AUTO_INCREMENT PRIMARY KEY,
    department_id INT NULL,
    name VARCHAR(120) NOT NULL,
    email VARCHAR(160) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(40),
    specialization VARCHAR(140),
    hospital_name VARCHAR(180),
    qualification VARCHAR(180),
    experience_years INT DEFAULT 0,
    schedule VARCHAR(180),
    availability ENUM('available','busy','off-duty') NOT NULL DEFAULT 'available',
    salary DECIMAL(12,2) DEFAULT 0,
    photo VARCHAR(255),
    status ENUM('active','inactive') NOT NULL DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_doctors_department (department_id),
    CONSTRAINT fk_doctors_department FOREIGN KEY (department_id) REFERENCES departments(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE patients (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    email VARCHAR(160) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(40),
    gender ENUM('male','female','other') DEFAULT 'other',
    date_of_birth DATE NULL,
    blood_group VARCHAR(8),
    address TEXT,
    preferred_hospital VARCHAR(180),
    insurance_provider VARCHAR(120),
    insurance_policy_no VARCHAR(120),
    emergency_contact_name VARCHAR(120),
    emergency_contact_phone VARCHAR(40),
    photo VARCHAR(255),
    status ENUM('active','inactive') NOT NULL DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_patients_name (name),
    INDEX idx_patients_blood (blood_group)
) ENGINE=InnoDB;

CREATE TABLE staff (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    email VARCHAR(160) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(40),
    role ENUM('receptionist','pharmacy','lab','nurse','driver','technician') NOT NULL,
    designation VARCHAR(120),
    salary DECIMAL(12,2) DEFAULT 0,
    photo VARCHAR(255),
    status ENUM('active','inactive') NOT NULL DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_staff_role (role)
) ENGINE=InnoDB;

CREATE TABLE appointments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    patient_id INT NOT NULL,
    doctor_id INT NOT NULL,
    appointment_date DATE NOT NULL,
    appointment_time TIME NOT NULL,
    type ENUM('regular','emergency','video') DEFAULT 'regular',
    status ENUM('pending','approved','rejected','completed','cancelled') DEFAULT 'pending',
    token_no VARCHAR(30),
    video_link VARCHAR(255),
    symptoms TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_appointments_date (appointment_date),
    INDEX idx_appointments_status (status),
    CONSTRAINT fk_appt_patient FOREIGN KEY (patient_id) REFERENCES patients(id) ON DELETE CASCADE,
    CONSTRAINT fk_appt_doctor FOREIGN KEY (doctor_id) REFERENCES doctors(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE medicines (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(160) NOT NULL,
    category VARCHAR(120),
    supplier VARCHAR(160),
    barcode VARCHAR(80),
    batch_no VARCHAR(80),
    expiry_date DATE,
    stock INT NOT NULL DEFAULT 0,
    low_stock_threshold INT NOT NULL DEFAULT 20,
    price DECIMAL(10,2) NOT NULL DEFAULT 0,
    status ENUM('active','inactive') NOT NULL DEFAULT 'active',
    INDEX idx_medicines_name (name),
    INDEX idx_medicines_expiry (expiry_date)
) ENGINE=InnoDB;

CREATE TABLE medicine_sales (
    id INT AUTO_INCREMENT PRIMARY KEY,
    medicine_id INT NOT NULL,
    patient_id INT NULL,
    quantity INT NOT NULL,
    unit_price DECIMAL(10,2) NOT NULL,
    total DECIMAL(12,2) NOT NULL,
    sold_by INT NULL,
    sale_date DATETIME DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_sale_medicine FOREIGN KEY (medicine_id) REFERENCES medicines(id) ON DELETE CASCADE,
    CONSTRAINT fk_sale_patient FOREIGN KEY (patient_id) REFERENCES patients(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE lab_tests (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(160) NOT NULL,
    category VARCHAR(120),
    price DECIMAL(10,2) NOT NULL DEFAULT 0,
    sample_type VARCHAR(80),
    normal_range VARCHAR(120),
    status ENUM('active','inactive') DEFAULT 'active'
) ENGINE=InnoDB;

CREATE TABLE lab_reports (
    id INT AUTO_INCREMENT PRIMARY KEY,
    patient_id INT NOT NULL,
    lab_test_id INT NOT NULL,
    technician_id INT NULL,
    result_summary TEXT,
    report_file VARCHAR(255),
    status ENUM('pending','completed','delivered') DEFAULT 'pending',
    requested_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    completed_at DATETIME NULL,
    CONSTRAINT fk_report_patient FOREIGN KEY (patient_id) REFERENCES patients(id) ON DELETE CASCADE,
    CONSTRAINT fk_report_test FOREIGN KEY (lab_test_id) REFERENCES lab_tests(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE billing (
    id INT AUTO_INCREMENT PRIMARY KEY,
    patient_id INT NOT NULL,
    invoice_no VARCHAR(60) NOT NULL UNIQUE,
    room_charges DECIMAL(12,2) DEFAULT 0,
    doctor_charges DECIMAL(12,2) DEFAULT 0,
    medicine_charges DECIMAL(12,2) DEFAULT 0,
    lab_charges DECIMAL(12,2) DEFAULT 0,
    gst_percent DECIMAL(5,2) DEFAULT 0,
    discount DECIMAL(12,2) DEFAULT 0,
    insurance_covered DECIMAL(12,2) DEFAULT 0,
    total_amount DECIMAL(12,2) NOT NULL,
    payment_status ENUM('unpaid','partial','paid') DEFAULT 'unpaid',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_billing_patient FOREIGN KEY (patient_id) REFERENCES patients(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE payments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    billing_id INT NOT NULL,
    amount DECIMAL(12,2) NOT NULL,
    method ENUM('cash','card','upi','insurance','online') DEFAULT 'cash',
    transaction_ref VARCHAR(140),
    paid_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_payments_billing FOREIGN KEY (billing_id) REFERENCES billing(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE beds (
    id INT AUTO_INCREMENT PRIMARY KEY,
    room_no VARCHAR(40) NOT NULL,
    bed_no VARCHAR(40) NOT NULL,
    category ENUM('ICU','General Ward','Private Room','Emergency') NOT NULL,
    charge_per_day DECIMAL(10,2) DEFAULT 0,
    status ENUM('available','occupied','maintenance') DEFAULT 'available',
    UNIQUE KEY uq_bed (room_no, bed_no)
) ENGINE=InnoDB;

CREATE TABLE admissions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    patient_id INT NOT NULL,
    bed_id INT NULL,
    admitted_at DATETIME NOT NULL,
    reason TEXT,
    status ENUM('admitted','discharged') DEFAULT 'admitted',
    CONSTRAINT fk_admission_patient FOREIGN KEY (patient_id) REFERENCES patients(id) ON DELETE CASCADE,
    CONSTRAINT fk_admission_bed FOREIGN KEY (bed_id) REFERENCES beds(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE discharges (
    id INT AUTO_INCREMENT PRIMARY KEY,
    admission_id INT NOT NULL,
    discharged_at DATETIME NOT NULL,
    summary TEXT,
    follow_up_date DATE NULL,
    CONSTRAINT fk_discharge_admission FOREIGN KEY (admission_id) REFERENCES admissions(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE ambulance (
    id INT AUTO_INCREMENT PRIMARY KEY,
    vehicle_no VARCHAR(80) NOT NULL UNIQUE,
    driver_name VARCHAR(120),
    driver_phone VARCHAR(40),
    availability ENUM('available','on-trip','maintenance') DEFAULT 'available',
    last_trip_details TEXT
) ENGINE=InnoDB;

CREATE TABLE attendance (
    id INT AUTO_INCREMENT PRIMARY KEY,
    staff_type ENUM('doctor','staff') NOT NULL,
    staff_id INT NOT NULL,
    attendance_date DATE NOT NULL,
    status ENUM('present','absent','leave') DEFAULT 'present',
    check_in TIME NULL,
    check_out TIME NULL,
    INDEX idx_attendance_date (attendance_date)
) ENGINE=InnoDB;

CREATE TABLE notices (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(180) NOT NULL,
    message TEXT NOT NULL,
    audience ENUM('all','admin','doctor','patient','receptionist','pharmacy','lab') DEFAULT 'all',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE feedback (
    id INT AUTO_INCREMENT PRIMARY KEY,
    patient_id INT NULL,
    rating TINYINT NOT NULL,
    message TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_feedback_patient FOREIGN KEY (patient_id) REFERENCES patients(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE prescriptions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    appointment_id INT NULL,
    patient_id INT NOT NULL,
    doctor_id INT NOT NULL,
    diagnosis TEXT,
    medicines TEXT,
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_rx_patient FOREIGN KEY (patient_id) REFERENCES patients(id) ON DELETE CASCADE,
    CONSTRAINT fk_rx_doctor FOREIGN KEY (doctor_id) REFERENCES doctors(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE medical_history (
    id INT AUTO_INCREMENT PRIMARY KEY,
    patient_id INT NOT NULL,
    condition_name VARCHAR(160) NOT NULL,
    details TEXT,
    recorded_at DATE,
    report_file VARCHAR(255),
    CONSTRAINT fk_history_patient FOREIGN KEY (patient_id) REFERENCES patients(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE insurance (
    id INT AUTO_INCREMENT PRIMARY KEY,
    patient_id INT NOT NULL,
    provider VARCHAR(160),
    policy_no VARCHAR(160),
    coverage_amount DECIMAL(12,2) DEFAULT 0,
    valid_until DATE,
    CONSTRAINT fk_insurance_patient FOREIGN KEY (patient_id) REFERENCES patients(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE emergency_contacts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    patient_id INT NOT NULL,
    name VARCHAR(120) NOT NULL,
    relation VARCHAR(80),
    phone VARCHAR(40) NOT NULL,
    CONSTRAINT fk_emergency_patient FOREIGN KEY (patient_id) REFERENCES patients(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE activity_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NULL,
    role VARCHAR(40) NOT NULL,
    action VARCHAR(255) NOT NULL,
    ip_address VARCHAR(80),
    user_agent VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_activity_created (created_at)
) ENGINE=InnoDB;

CREATE TABLE login_activity_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(160) NOT NULL,
    role VARCHAR(40) NOT NULL,
    success TINYINT(1) NOT NULL,
    ip_address VARCHAR(80),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE system_settings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    setting_key VARCHAR(120) NOT NULL UNIQUE,
    setting_value TEXT
) ENGINE=InnoDB;

INSERT INTO admins (name, email, password, phone) VALUES
('Ava Sterling', 'admin@neurocare.test', '$2y$10$7EiSnbhSXf8a31MMhKOEBOU86QWWFDoEmvHyaDebyhAois2bxnURW', '+1 555 0100');

INSERT INTO departments (name, description, floor) VALUES
('Cardiology', 'Heart and vascular care', 'Level 4'),
('Neurology', 'Brain, spine and nerve care', 'Level 5'),
('Emergency', '24/7 emergency response', 'Ground'),
('Pathology', 'Diagnostic laboratory services', 'Level 2');

INSERT INTO doctors (department_id, name, email, password, phone, specialization, hospital_name, qualification, experience_years, schedule, availability, salary) VALUES
(1, 'Dr. Liam Chen', 'doctor@neurocare.test', '$2y$10$7EiSnbhSXf8a31MMhKOEBOU86QWWFDoEmvHyaDebyhAois2bxnURW', '+1 555 0101', 'Interventional Cardiology', 'NeuroCare Advanced Hospital', 'MD, FACC', 12, 'Mon-Fri 09:00-15:00', 'available', 185000),
(2, 'Dr. Maya Kapoor', 'maya@neurocare.test', '$2y$10$7EiSnbhSXf8a31MMhKOEBOU86QWWFDoEmvHyaDebyhAois2bxnURW', '+1 555 0102', 'Neurology', 'Metro Pulse Hospital', 'DM Neurology', 9, 'Mon-Sat 11:00-17:00', 'busy', 172000);

INSERT INTO patients (name, email, password, phone, gender, date_of_birth, blood_group, address, preferred_hospital, insurance_provider, insurance_policy_no, emergency_contact_name, emergency_contact_phone) VALUES
('Noah Rivera', 'patient@neurocare.test', '$2y$10$7EiSnbhSXf8a31MMhKOEBOU86QWWFDoEmvHyaDebyhAois2bxnURW', '+1 555 0201', 'male', '1988-02-14', 'O+', '112 Pulse Avenue', 'NeuroCare Advanced Hospital', 'BlueShield', 'BS-88421', 'Elena Rivera', '+1 555 0202'),
('Sophia Wells', 'sophia@neurocare.test', '$2y$10$7EiSnbhSXf8a31MMhKOEBOU86QWWFDoEmvHyaDebyhAois2bxnURW', '+1 555 0203', 'female', '1994-07-09', 'A-', '52 Neon Street', 'Metro Pulse Hospital', 'CareFirst', 'CF-55290', 'Mira Wells', '+1 555 0204');

INSERT INTO staff (name, email, password, phone, role, designation, salary) VALUES
('Rina Patel', 'reception@neurocare.test', '$2y$10$7EiSnbhSXf8a31MMhKOEBOU86QWWFDoEmvHyaDebyhAois2bxnURW', '+1 555 0301', 'receptionist', 'Front Desk Executive', 42000),
('Owen Brooks', 'pharmacy@neurocare.test', '$2y$10$7EiSnbhSXf8a31MMhKOEBOU86QWWFDoEmvHyaDebyhAois2bxnURW', '+1 555 0302', 'pharmacy', 'Pharmacist', 52000),
('Iris Lin', 'lab@neurocare.test', '$2y$10$7EiSnbhSXf8a31MMhKOEBOU86QWWFDoEmvHyaDebyhAois2bxnURW', '+1 555 0303', 'lab', 'Lab Technician', 48000);

INSERT INTO appointments (patient_id, doctor_id, appointment_date, appointment_time, type, status, token_no, video_link, symptoms) VALUES
(1, 1, CURDATE(), '10:30:00', 'regular', 'approved', 'Q-1001', '', 'Chest discomfort and fatigue'),
(2, 2, CURDATE(), '12:00:00', 'video', 'pending', 'Q-1002', 'https://meet.example.com/neuro-12', 'Migraine and dizziness');

INSERT INTO medicines (name, category, supplier, barcode, batch_no, expiry_date, stock, low_stock_threshold, price) VALUES
('Atorvastatin 20mg', 'Cardiac', 'MediSource', '89011110001', 'ATV24A', '2027-02-01', 18, 25, 12.50),
('Paracetamol 500mg', 'Analgesic', 'HealthChem', '89011110002', 'PCM24B', '2027-08-01', 240, 40, 3.20),
('Amoxicillin 625mg', 'Antibiotic', 'BioPharm', '89011110003', 'AMX24C', '2026-10-01', 44, 30, 8.75);

INSERT INTO medicine_sales (medicine_id, patient_id, quantity, unit_price, total, sold_by) VALUES
(2, 1, 4, 3.20, 12.80, 2),
(1, 1, 2, 12.50, 25.00, 2);

INSERT INTO lab_tests (name, category, price, sample_type, normal_range) VALUES
('Complete Blood Count', 'Hematology', 45.00, 'Blood', 'Standard CBC range'),
('Lipid Profile', 'Biochemistry', 70.00, 'Blood', 'LDL < 100 mg/dL'),
('MRI Brain Screening', 'Radiology', 420.00, 'Imaging', 'Radiologist review');

INSERT INTO lab_reports (patient_id, lab_test_id, technician_id, result_summary, status, completed_at) VALUES
(1, 2, 3, 'LDL slightly elevated. Follow-up recommended.', 'completed', NOW()),
(2, 1, 3, 'Awaiting sample processing.', 'pending', NULL);

INSERT INTO beds (room_no, bed_no, category, charge_per_day, status) VALUES
('ICU-1', 'B1', 'ICU', 1200.00, 'occupied'),
('GW-2', 'B4', 'General Ward', 250.00, 'available'),
('PR-8', 'B1', 'Private Room', 650.00, 'available');

INSERT INTO admissions (patient_id, bed_id, admitted_at, reason, status) VALUES
(1, 1, NOW() - INTERVAL 2 DAY, 'Cardiac observation', 'admitted');

INSERT INTO billing (patient_id, invoice_no, room_charges, doctor_charges, medicine_charges, lab_charges, gst_percent, discount, insurance_covered, total_amount, payment_status) VALUES
(1, 'INV-2026-0001', 2400, 350, 37.80, 70, 5, 100, 500, 2450.69, 'partial'),
(2, 'INV-2026-0002', 0, 220, 0, 45, 5, 0, 0, 278.25, 'unpaid');

INSERT INTO payments (billing_id, amount, method, transaction_ref) VALUES
(1, 1000.00, 'card', 'TXN-7781');

INSERT INTO ambulance (vehicle_no, driver_name, driver_phone, availability, last_trip_details) VALUES
('AMB-01-NC', 'Victor Hale', '+1 555 0401', 'available', 'Downtown emergency pickup'),
('AMB-02-NC', 'Sam Green', '+1 555 0402', 'on-trip', 'Inter-hospital transfer');

INSERT INTO prescriptions (patient_id, doctor_id, diagnosis, medicines, notes) VALUES
(1, 1, 'Hyperlipidemia monitoring', 'Atorvastatin 20mg once daily', 'Repeat lipid profile in 6 weeks');

INSERT INTO medical_history (patient_id, condition_name, details, recorded_at) VALUES
(1, 'Hypertension', 'Controlled with medication.', '2025-08-12'),
(2, 'Migraine', 'Intermittent migraine episodes.', '2026-01-19');

INSERT INTO insurance (patient_id, provider, policy_no, coverage_amount, valid_until) VALUES
(1, 'BlueShield', 'BS-88421', 25000, '2027-12-31');

INSERT INTO emergency_contacts (patient_id, name, relation, phone) VALUES
(1, 'Elena Rivera', 'Spouse', '+1 555 0202'),
(2, 'Mira Wells', 'Sister', '+1 555 0204');

INSERT INTO notices (title, message, audience) VALUES
('Emergency Protocol Drill', 'All departments will run a 20-minute drill at 16:00.', 'all'),
('Low Stock Review', 'Pharmacy should review medicines below stock threshold.', 'pharmacy');

INSERT INTO feedback (patient_id, rating, message) VALUES
(1, 5, 'Smooth admission and billing process.'),
(2, 4, 'Doctor consultation was timely.');

INSERT INTO system_settings (setting_key, setting_value) VALUES
('hospital_name', 'NeuroCare Advanced Hospital'),
('gst_percent', '5'),
('invoice_prefix', 'INV-2026');

INSERT INTO activity_logs (user_id, role, action, ip_address, user_agent) VALUES
(1, 'admin', 'System installed with sample data', '127.0.0.1', 'seed');

