<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/auth.php';
ensure_hospital_feature_columns();

$registerRoles = [
    'doctor' => [
        'label' => 'Doctor',
        'icon' => 'fa-solid fa-user-doctor',
        'tasks' => 'Appointments, prescriptions, patient records, doctor notes, video consultation links.',
    ],
    'patient' => [
        'label' => 'Patient',
        'icon' => 'fa-solid fa-hospital-user',
        'tasks' => 'Book appointment, view history, download reports, pay bills, submit feedback.',
    ],
    'receptionist' => [
        'label' => 'Receptionist',
        'icon' => 'fa-solid fa-headset',
        'tasks' => 'Register patients, manage appointments, queue tokens, admission and billing assistance.',
    ],
    'pharmacy' => [
        'label' => 'Pharmacy',
        'icon' => 'fa-solid fa-prescription-bottle-medical',
        'tasks' => 'Medicine stock, sales, expiry tracking, low stock alerts, medicine billing.',
    ],
    'lab' => [
        'label' => 'Lab',
        'icon' => 'fa-solid fa-microscope',
        'tasks' => 'Lab tests, pending samples, report upload, patient test history, report delivery.',
    ],
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $role = (string) post('role', 'patient');
    $email = filter_var(post('email'), FILTER_VALIDATE_EMAIL);
    $password = (string) post('password');

    try {
        if (!isset($registerRoles[$role])) {
            throw new RuntimeException('Please select a valid role.');
        }
        if (!$email) {
            throw new RuntimeException('Please enter a valid email.');
        }
        if (strlen($password) < 8) {
            throw new RuntimeException('Password must be at least 8 characters.');
        }

        if ($role === 'patient') {
            $stmt = db()->prepare('INSERT INTO patients (name, email, password, phone, gender, date_of_birth, blood_group, address, preferred_hospital, emergency_contact_name, emergency_contact_phone) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)');
            $stmt->execute([
                trim((string) post('name')),
                $email,
                password_hash($password, PASSWORD_DEFAULT),
                trim((string) post('phone')),
                post('gender', 'other'),
                post('date_of_birth') ?: null,
                trim((string) post('blood_group')),
                trim((string) post('address')),
                trim((string) post('preferred_hospital')),
                trim((string) post('emergency_contact_name')),
                trim((string) post('emergency_contact_phone')),
            ]);
        } elseif ($role === 'doctor') {
            $stmt = db()->prepare('INSERT INTO doctors (name, email, password, phone, specialization, hospital_name, qualification, experience_years, schedule, availability, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)');
            $stmt->execute([
                trim((string) post('name')),
                $email,
                password_hash($password, PASSWORD_DEFAULT),
                trim((string) post('phone')),
                trim((string) post('specialization')),
                trim((string) post('hospital_name')),
                trim((string) post('qualification')),
                (int) post('experience_years', 0),
                trim((string) post('schedule')),
                'available',
                'active',
            ]);
        } else {
            $stmt = db()->prepare('INSERT INTO staff (name, email, password, phone, role, designation, status) VALUES (?, ?, ?, ?, ?, ?, ?)');
            $stmt->execute([
                trim((string) post('name')),
                $email,
                password_hash($password, PASSWORD_DEFAULT),
                trim((string) post('phone')),
                $role,
                trim((string) post('designation', $registerRoles[$role]['label'])),
                'active',
            ]);
        }

        activity('New ' . $registerRoles[$role]['label'] . ' registered', null, $role);
        flash('success', $registerRoles[$role]['label'] . ' registration complete. You can sign in now.');
        redirect('login_hms.php');
    } catch (Throwable $e) {
        flash('error', $e->getMessage());
    }
}
?>
<!doctype html>
<html lang="en" data-theme="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>New Registration | <?= e(HMS_APP_NAME) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <link href="<?= e(asset('css/neon-hospital.css')) ?>" rel="stylesheet">
</head>
<body class="login-v2">
<main class="auth-wrap">
    <section class="auth-card registration-card">
        <div class="auth-visual">
            <div class="brand mb-4"><span class="brand-mark"><i class="fa-solid fa-user-plus"></i></span><span><strong>NeuroCare</strong><small>New User Access</small></span></div>
            <span class="auth-kicker">Create hospital users</span>
            <h1>Register the right team member for the right workflow.</h1>
            <div class="role-task-list">
                <?php foreach ($registerRoles as $key => $meta): ?>
                    <article data-task-card="<?= e($key) ?>" class="<?= $key === 'doctor' ? 'active' : '' ?>">
                        <i class="<?= e($meta['icon']) ?>"></i>
                        <strong><?= e($meta['label']) ?></strong>
                        <span><?= e($meta['tasks']) ?></span>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
        <form class="auth-form" method="post">
            <?= csrf_field() ?>
            <h2 class="mb-1">New Registration</h2>
            <p class="text-secondary mb-4">Admin access removed from public login. Create Doctor, Patient, Reception, Pharmacy or Lab users here.</p>
            <?php if ($msg = flash('error')): ?><div class="alert alert-danger"><?= e($msg) ?></div><?php endif; ?>
            <input type="hidden" name="role" id="registerRole" value="doctor">
            <div class="role-login-grid mb-3">
                <?php foreach ($registerRoles as $key => $meta): ?>
                    <button class="role-login <?= $key === 'doctor' ? 'active' : '' ?>" type="button" data-register-role="<?= e($key) ?>"><i class="<?= e($meta['icon']) ?>"></i><span><?= e($meta['label']) ?></span></button>
                <?php endforeach; ?>
            </div>
            <div class="row g-3">
                <div class="col-md-6"><label class="form-label">Full Name</label><input class="form-control" name="name" required></div>
                <div class="col-md-6"><label class="form-label">Email</label><input class="form-control" type="email" name="email" required></div>
                <div class="col-md-6"><label class="form-label">Password</label><input class="form-control" type="password" name="password" minlength="8" required></div>
                <div class="col-md-6"><label class="form-label">Phone</label><input class="form-control" name="phone" required></div>

                <div class="col-md-6 doctor-only"><label class="form-label">Specialization</label><input class="form-control" name="specialization" placeholder="Cardiology, Neurology..."></div>
                <div class="col-md-6 doctor-only"><label class="form-label">Hospital Name</label><input class="form-control" name="hospital_name" list="hospitalList" placeholder="NeuroCare Advanced Hospital"></div>
                <div class="col-md-6 doctor-only"><label class="form-label">Qualification</label><input class="form-control" name="qualification" placeholder="MBBS, MD..."></div>
                <div class="col-md-6 doctor-only"><label class="form-label">Experience Years</label><input class="form-control" type="number" name="experience_years" value="0" min="0"></div>
                <div class="col-md-6 doctor-only"><label class="form-label">Schedule</label><input class="form-control" name="schedule" placeholder="Mon-Fri 09:00-15:00"></div>

                <div class="col-md-6 staff-only d-none"><label class="form-label">Designation</label><input class="form-control" name="designation" placeholder="Front Desk, Pharmacist, Technician"></div>

                <div class="col-md-4 patient-only d-none"><label class="form-label">Gender</label><select class="form-select" name="gender"><option value="male">Male</option><option value="female">Female</option><option value="other">Other</option></select></div>
                <div class="col-md-4 patient-only d-none"><label class="form-label">Date of Birth</label><input class="form-control" type="date" name="date_of_birth"></div>
                <div class="col-md-4 patient-only d-none"><label class="form-label">Blood Group</label><input class="form-control" name="blood_group"></div>
                <div class="col-md-6 patient-only d-none"><label class="form-label">Available / Preferred Hospital</label><input class="form-control" name="preferred_hospital" list="hospitalList" placeholder="Choose hospital for visit"></div>
                <div class="col-md-6 patient-only d-none"><label class="form-label">Emergency Contact</label><input class="form-control" name="emergency_contact_name"></div>
                <div class="col-md-6 patient-only d-none"><label class="form-label">Emergency Phone</label><input class="form-control" name="emergency_contact_phone"></div>
                <div class="col-12 patient-only d-none"><label class="form-label">Address</label><textarea class="form-control" name="address"></textarea></div>

                <div class="col-12 d-flex flex-wrap gap-2">
                    <button class="btn neon-btn"><i class="fa-solid fa-user-check"></i> Create User</button>
                    <a class="btn btn-outline-info" href="<?= e(page_url('login_hms.php')) ?>">Back to Login</a>
                </div>
            </div>
            <datalist id="hospitalList">
                <option value="NeuroCare Advanced Hospital"></option>
                <option value="Metro Pulse Hospital"></option>
                <option value="CityCare Medical Center"></option>
                <option value="Lifeline Multispeciality Hospital"></option>
            </datalist>
        </form>
    </section>
</main>
<script>
const registerRole = document.getElementById('registerRole');
const doctorFields = document.querySelectorAll('.doctor-only');
const patientFields = document.querySelectorAll('.patient-only');
const staffFields = document.querySelectorAll('.staff-only');
const cards = document.querySelectorAll('[data-task-card]');

function syncRegistrationRole(role) {
    registerRole.value = role;
    document.querySelectorAll('[data-register-role]').forEach((button) => button.classList.toggle('active', button.dataset.registerRole === role));
    cards.forEach((card) => card.classList.toggle('active', card.dataset.taskCard === role));
    doctorFields.forEach((field) => field.classList.toggle('d-none', role !== 'doctor'));
    patientFields.forEach((field) => field.classList.toggle('d-none', role !== 'patient'));
    staffFields.forEach((field) => field.classList.toggle('d-none', !['receptionist', 'pharmacy', 'lab'].includes(role)));
}

document.querySelectorAll('[data-register-role]').forEach((button) => {
    button.addEventListener('click', () => syncRegistrationRole(button.dataset.registerRole));
});
</script>
</body>
</html>
