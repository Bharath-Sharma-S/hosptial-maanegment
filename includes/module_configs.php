<?php
declare(strict_types=1);

require_once __DIR__ . '/crud.php';
ensure_hospital_feature_columns();

function option_rows(string $sql, string $key = 'id', string $label = 'name'): array
{
    $options = [];
    foreach (db()->query($sql)->fetchAll() as $row) {
        $options[(string) $row[$key]] = $row[$label];
    }
    return $options;
}

function doctor_config(string $redirect = 'admin/doctors.php', string $role = 'admin'): array
{
    return [
        'role' => $role, 'title' => 'Doctor Management', 'active' => 'doctors', 'table' => 'doctors',
        'singular' => 'Doctor', 'redirect' => $redirect, 'file_field' => 'photo', 'upload_dir' => 'profiles', 'default_password_field' => true,
        'query' => 'SELECT d.*, dep.name department FROM doctors d LEFT JOIN departments dep ON dep.id=d.department_id ORDER BY d.id DESC',
        'columns' => ['name' => 'Doctor', 'department' => 'Department', 'specialization' => 'Specialization', 'hospital_name' => 'Hospital', 'availability' => 'Availability', 'schedule' => 'Schedule', 'salary' => 'Salary'],
        'fields' => [
            'department_id' => ['label' => 'Department', 'type' => 'select', 'options' => option_rows('SELECT id, name FROM departments ORDER BY name')],
            'name' => ['label' => 'Name', 'required' => true],
            'email' => ['label' => 'Email', 'type' => 'email', 'required' => true],
            'phone' => ['label' => 'Phone'],
            'specialization' => ['label' => 'Specialization'],
            'hospital_name' => ['label' => 'Hospital Name'],
            'qualification' => ['label' => 'Qualification'],
            'experience_years' => ['label' => 'Experience Years', 'type' => 'number'],
            'schedule' => ['label' => 'Schedule'],
            'availability' => ['label' => 'Availability', 'type' => 'select', 'options' => ['available' => 'Available', 'busy' => 'Busy', 'off-duty' => 'Off Duty']],
            'salary' => ['label' => 'Salary', 'type' => 'number'],
            'status' => ['label' => 'Status', 'type' => 'select', 'options' => ['active' => 'Active', 'inactive' => 'Inactive']],
        ],
    ];
}

function patient_config(string $redirect = 'admin/patients.php', string $role = 'admin'): array
{
    return [
        'role' => $role, 'title' => 'Patient Management', 'active' => 'patients', 'table' => 'patients',
        'singular' => 'Patient', 'redirect' => $redirect, 'file_field' => 'photo', 'upload_dir' => 'profiles', 'default_password_field' => true,
        'columns' => ['name' => 'Patient', 'phone' => 'Phone', 'blood_group' => 'Blood', 'preferred_hospital' => 'Preferred Hospital', 'insurance_provider' => 'Insurance', 'emergency_contact_phone' => 'Emergency Phone'],
        'fields' => [
            'name' => ['label' => 'Name', 'required' => true],
            'email' => ['label' => 'Email', 'type' => 'email', 'required' => true],
            'phone' => ['label' => 'Phone'],
            'gender' => ['label' => 'Gender', 'type' => 'select', 'options' => ['male' => 'Male', 'female' => 'Female', 'other' => 'Other']],
            'date_of_birth' => ['label' => 'Date of Birth', 'type' => 'date'],
            'blood_group' => ['label' => 'Blood Group'],
            'preferred_hospital' => ['label' => 'Preferred Hospital'],
            'insurance_provider' => ['label' => 'Insurance Provider'],
            'insurance_policy_no' => ['label' => 'Policy No'],
            'emergency_contact_name' => ['label' => 'Emergency Contact'],
            'emergency_contact_phone' => ['label' => 'Emergency Phone'],
            'address' => ['label' => 'Address', 'type' => 'textarea', 'cols' => 12],
            'status' => ['label' => 'Status', 'type' => 'select', 'options' => ['active' => 'Active', 'inactive' => 'Inactive']],
        ],
    ];
}

function appointment_config(string $redirect = 'admin/appointments.php', string $role = 'admin'): array
{
    return [
        'role' => $role, 'title' => 'Appointment Management', 'active' => 'appointments', 'table' => 'appointments',
        'singular' => 'Appointment', 'redirect' => $redirect,
        'query' => 'SELECT a.*, p.name patient, d.name doctor FROM appointments a JOIN patients p ON p.id=a.patient_id JOIN doctors d ON d.id=a.doctor_id ORDER BY a.appointment_date DESC, a.appointment_time DESC',
        'columns' => ['patient' => 'Patient', 'doctor' => 'Doctor', 'appointment_date' => 'Date', 'appointment_time' => 'Time', 'type' => 'Type', 'status' => 'Status', 'token_no' => 'Token'],
        'fields' => [
            'patient_id' => ['label' => 'Patient', 'type' => 'select', 'options' => option_rows('SELECT id, name FROM patients ORDER BY name')],
            'doctor_id' => ['label' => 'Doctor / Hospital', 'type' => 'select', 'options' => option_rows("SELECT id, CONCAT(name, ' - ', COALESCE(specialization, 'General'), ' @ ', COALESCE(NULLIF(hospital_name, ''), 'Hospital not set')) name FROM doctors ORDER BY name")],
            'appointment_date' => ['label' => 'Date', 'type' => 'date', 'required' => true],
            'appointment_time' => ['label' => 'Time', 'type' => 'time', 'required' => true],
            'type' => ['label' => 'Type', 'type' => 'select', 'options' => ['regular' => 'Regular', 'emergency' => 'Emergency', 'video' => 'Video']],
            'status' => ['label' => 'Status', 'type' => 'select', 'options' => ['pending' => 'Pending', 'approved' => 'Approved', 'rejected' => 'Rejected', 'completed' => 'Completed', 'cancelled' => 'Cancelled']],
            'token_no' => ['label' => 'Queue Token'],
            'video_link' => ['label' => 'Video Link'],
            'symptoms' => ['label' => 'Symptoms', 'type' => 'textarea', 'cols' => 12],
        ],
    ];
}

function medicine_config(string $redirect = 'admin/medicines.php', string $role = 'admin'): array
{
    return [
        'role' => $role, 'title' => 'Pharmacy Stock', 'active' => 'pharmacy', 'table' => 'medicines',
        'singular' => 'Medicine', 'redirect' => $redirect,
        'columns' => ['name' => 'Medicine', 'category' => 'Category', 'supplier' => 'Supplier', 'stock' => 'Stock', 'expiry_date' => 'Expiry', 'price' => 'Price'],
        'fields' => [
            'name' => ['label' => 'Medicine Name', 'required' => true],
            'category' => ['label' => 'Category'],
            'supplier' => ['label' => 'Supplier'],
            'barcode' => ['label' => 'Barcode'],
            'batch_no' => ['label' => 'Batch No'],
            'expiry_date' => ['label' => 'Expiry Date', 'type' => 'date'],
            'stock' => ['label' => 'Stock', 'type' => 'number'],
            'low_stock_threshold' => ['label' => 'Low Stock Threshold', 'type' => 'number'],
            'price' => ['label' => 'Price', 'type' => 'number'],
            'status' => ['label' => 'Status', 'type' => 'select', 'options' => ['active' => 'Active', 'inactive' => 'Inactive']],
        ],
    ];
}

function lab_report_config(string $redirect = 'admin/lab-reports.php', string $role = 'admin'): array
{
    return [
        'role' => $role, 'title' => 'Lab Reports', 'active' => 'lab', 'table' => 'lab_reports',
        'singular' => 'Lab Report', 'redirect' => $redirect, 'file_field' => 'report_file', 'upload_dir' => 'reports',
        'query' => 'SELECT r.*, p.name patient, t.name test_name FROM lab_reports r JOIN patients p ON p.id=r.patient_id JOIN lab_tests t ON t.id=r.lab_test_id ORDER BY r.id DESC',
        'columns' => ['patient' => 'Patient', 'test_name' => 'Test', 'status' => 'Status', 'requested_at' => 'Requested', 'completed_at' => 'Completed'],
        'fields' => [
            'patient_id' => ['label' => 'Patient', 'type' => 'select', 'options' => option_rows('SELECT id, name FROM patients ORDER BY name')],
            'lab_test_id' => ['label' => 'Lab Test', 'type' => 'select', 'options' => option_rows('SELECT id, name FROM lab_tests ORDER BY name')],
            'technician_id' => ['label' => 'Technician', 'type' => 'select', 'options' => option_rows("SELECT id, name FROM staff WHERE role='lab' ORDER BY name")],
            'result_summary' => ['label' => 'Result Summary', 'type' => 'textarea', 'cols' => 12],
            'status' => ['label' => 'Status', 'type' => 'select', 'options' => ['pending' => 'Pending', 'completed' => 'Completed', 'delivered' => 'Delivered']],
            'completed_at' => ['label' => 'Completed At', 'type' => 'datetime-local'],
        ],
    ];
}

function billing_config(string $redirect = 'admin/billing.php', string $role = 'admin'): array
{
    return [
        'role' => $role, 'title' => 'Billing & Invoices', 'active' => 'billing', 'table' => 'billing',
        'singular' => 'Invoice', 'redirect' => $redirect,
        'query' => 'SELECT b.*, p.name patient FROM billing b JOIN patients p ON p.id=b.patient_id ORDER BY b.id DESC',
        'columns' => ['invoice_no' => 'Invoice', 'patient' => 'Patient', 'total_amount' => 'Total', 'payment_status' => 'Status', 'created_at' => 'Created'],
        'fields' => [
            'patient_id' => ['label' => 'Patient', 'type' => 'select', 'options' => option_rows('SELECT id, name FROM patients ORDER BY name')],
            'invoice_no' => ['label' => 'Invoice No', 'required' => true],
            'room_charges' => ['label' => 'Room Charges', 'type' => 'number'],
            'doctor_charges' => ['label' => 'Doctor Charges', 'type' => 'number'],
            'medicine_charges' => ['label' => 'Medicine Charges', 'type' => 'number'],
            'lab_charges' => ['label' => 'Lab Charges', 'type' => 'number'],
            'gst_percent' => ['label' => 'GST %', 'type' => 'number'],
            'discount' => ['label' => 'Discount', 'type' => 'number'],
            'insurance_covered' => ['label' => 'Insurance Covered', 'type' => 'number'],
            'total_amount' => ['label' => 'Total Amount', 'type' => 'number', 'required' => true],
            'payment_status' => ['label' => 'Payment Status', 'type' => 'select', 'options' => ['unpaid' => 'Unpaid', 'partial' => 'Partial', 'paid' => 'Paid']],
        ],
    ];
}

function admission_config(string $redirect = 'admin/admissions.php', string $role = 'admin'): array
{
    return [
        'role' => $role, 'title' => 'Admissions & Beds', 'active' => 'admissions', 'table' => 'admissions',
        'singular' => 'Admission', 'redirect' => $redirect,
        'query' => 'SELECT a.*, p.name patient, CONCAT(b.room_no, " / ", b.bed_no) bed FROM admissions a JOIN patients p ON p.id=a.patient_id LEFT JOIN beds b ON b.id=a.bed_id ORDER BY a.id DESC',
        'columns' => ['patient' => 'Patient', 'bed' => 'Bed', 'admitted_at' => 'Admitted', 'status' => 'Status', 'reason' => 'Reason'],
        'fields' => [
            'patient_id' => ['label' => 'Patient', 'type' => 'select', 'options' => option_rows('SELECT id, name FROM patients ORDER BY name')],
            'bed_id' => ['label' => 'Bed', 'type' => 'select', 'options' => option_rows('SELECT id, CONCAT(room_no, " / ", bed_no, " - ", status) name FROM beds ORDER BY room_no')],
            'admitted_at' => ['label' => 'Admitted At', 'type' => 'datetime-local', 'required' => true],
            'reason' => ['label' => 'Reason', 'type' => 'textarea', 'cols' => 12],
            'status' => ['label' => 'Status', 'type' => 'select', 'options' => ['admitted' => 'Admitted', 'discharged' => 'Discharged']],
        ],
    ];
}
