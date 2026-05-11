USE neurocare_hms;

SET @demo_password = '$2y$10$7EiSnbhSXf8a31MMhKOEBOU86QWWFDoEmvHyaDebyhAois2bxnURW';

ALTER TABLE doctors
    ADD COLUMN IF NOT EXISTS hospital_name VARCHAR(180) NULL AFTER specialization;

ALTER TABLE patients
    ADD COLUMN IF NOT EXISTS preferred_hospital VARCHAR(180) NULL AFTER address;

INSERT INTO doctors (department_id, name, email, password, phone, specialization, hospital_name, qualification, experience_years, schedule, availability, status)
VALUES (1, 'Dr. Liam Chen', 'doctor@neurocare.test', @demo_password, '+1 555 0101', 'Interventional Cardiology', 'NeuroCare Advanced Hospital', 'MD, FACC', 12, 'Mon-Fri 09:00-15:00', 'available', 'active')
ON DUPLICATE KEY UPDATE password = @demo_password, hospital_name = 'NeuroCare Advanced Hospital', status = 'active';

INSERT INTO patients (name, email, password, phone, gender, date_of_birth, blood_group, address, preferred_hospital, emergency_contact_name, emergency_contact_phone, status)
VALUES ('Noah Rivera', 'patient@neurocare.test', @demo_password, '+1 555 0201', 'male', '1988-02-14', 'O+', '112 Pulse Avenue', 'NeuroCare Advanced Hospital', 'Elena Rivera', '+1 555 0202', 'active')
ON DUPLICATE KEY UPDATE password = @demo_password, preferred_hospital = 'NeuroCare Advanced Hospital', status = 'active';

INSERT INTO staff (name, email, password, phone, role, designation, status)
VALUES ('Rina Patel', 'reception@neurocare.test', @demo_password, '+1 555 0301', 'receptionist', 'Front Desk Executive', 'active')
ON DUPLICATE KEY UPDATE password = @demo_password, status = 'active';

INSERT INTO staff (name, email, password, phone, role, designation, status)
VALUES ('Owen Brooks', 'pharmacy@neurocare.test', @demo_password, '+1 555 0302', 'pharmacy', 'Pharmacist', 'active')
ON DUPLICATE KEY UPDATE password = @demo_password, status = 'active';

INSERT INTO staff (name, email, password, phone, role, designation, status)
VALUES ('Iris Lin', 'lab@neurocare.test', @demo_password, '+1 555 0303', 'lab', 'Lab Technician', 'active')
ON DUPLICATE KEY UPDATE password = @demo_password, status = 'active';
