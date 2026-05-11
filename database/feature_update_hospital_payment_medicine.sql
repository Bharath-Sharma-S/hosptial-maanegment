USE neurocare_hms;

ALTER TABLE doctors
    ADD COLUMN IF NOT EXISTS hospital_name VARCHAR(180) NULL AFTER specialization;

ALTER TABLE patients
    ADD COLUMN IF NOT EXISTS preferred_hospital VARCHAR(180) NULL AFTER address;

UPDATE doctors
SET hospital_name = 'NeuroCare Advanced Hospital'
WHERE email = 'doctor@neurocare.test' AND (hospital_name IS NULL OR hospital_name = '');

UPDATE doctors
SET hospital_name = 'Metro Pulse Hospital'
WHERE email = 'maya@neurocare.test' AND (hospital_name IS NULL OR hospital_name = '');

UPDATE patients
SET preferred_hospital = 'NeuroCare Advanced Hospital'
WHERE email = 'patient@neurocare.test' AND (preferred_hospital IS NULL OR preferred_hospital = '');
