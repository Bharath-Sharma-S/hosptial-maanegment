<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/auth.php';

if (current_user()) {
    redirect(dashboard_path(current_user()['role']));
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $email = filter_var(post('email'), FILTER_VALIDATE_EMAIL);
    $password = (string) post('password');
    $role = (string) post('role', 'doctor');
    $remember = isset($_POST['remember']);

    if ($email && login_user($email, $password, $role, $remember)) {
        redirect(dashboard_path($role));
    }

    flash('error', 'Invalid credentials or inactive account.');
}
?>
<!doctype html>
<html lang="en" data-theme="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login | <?= e(HMS_APP_NAME) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <link href="<?= e(asset('css/neon-hospital.css')) ?>" rel="stylesheet">
</head>
<body class="login-v2">
<main class="auth-wrap">
    <section class="auth-card">
        <div class="auth-visual">
            <div class="brand mb-4"><span class="brand-mark"><i class="fa-solid fa-staff-snake"></i></span><span><strong>NeuroCare</strong><small>Digital Hospital Suite</small></span></div>
            <span class="auth-kicker">Secure ERP Access</span>
            <h1>One portal for every hospital team.</h1>
            <div class="auth-stats">
                <span><strong>5</strong> Role Panels</span>
                <span><strong>24/7</strong> Operations</span>
                <span><strong>RBAC</strong> Protected</span>
            </div>
        </div>
        <form class="auth-form" method="post">
            <?= csrf_field() ?>
            <h2 class="mb-1">Choose Your Panel</h2>
            <p class="text-secondary mb-4">Select a role, then sign in. Demo password: <strong>Password@123</strong></p>
            <?php if (isset($_GET['timeout'])): ?><div class="alert alert-warning">Session timed out. Please sign in again.</div><?php endif; ?>
            <?php if ($msg = flash('error')): ?><div class="alert alert-danger"><?= e($msg) ?></div><?php endif; ?>
            <?php if ($msg = flash('success')): ?><div class="alert alert-success"><?= e($msg) ?></div><?php endif; ?>
            <div class="row g-3">
                <div class="col-12">
                    <input type="hidden" name="role" id="roleInput" value="doctor">
                    <div class="role-login-grid" aria-label="Choose login role">
                        <button class="role-login active" type="button" data-role="doctor" data-email="doctor@neurocare.test"><i class="fa-solid fa-user-doctor"></i><span>Doctor</span></button>
                        <button class="role-login" type="button" data-role="patient" data-email="patient@neurocare.test"><i class="fa-solid fa-hospital-user"></i><span>Patient</span></button>
                        <button class="role-login" type="button" data-role="receptionist" data-email="reception@neurocare.test"><i class="fa-solid fa-headset"></i><span>Reception</span></button>
                        <button class="role-login" type="button" data-role="pharmacy" data-email="pharmacy@neurocare.test"><i class="fa-solid fa-prescription-bottle-medical"></i><span>Pharmacy</span></button>
                        <button class="role-login" type="button" data-role="lab" data-email="lab@neurocare.test"><i class="fa-solid fa-microscope"></i><span>Lab</span></button>
                    </div>
                </div>
                <div class="col-12">
                    <div class="demo-credentials">
                        <strong><i class="fa-solid fa-key"></i> Demo Credentials</strong>
                        <div>
                            <button type="button" data-role="doctor" data-email="doctor@neurocare.test">Doctor</button>
                            <button type="button" data-role="patient" data-email="patient@neurocare.test">Patient</button>
                            <button type="button" data-role="receptionist" data-email="reception@neurocare.test">Reception</button>
                            <button type="button" data-role="pharmacy" data-email="pharmacy@neurocare.test">Pharmacy</button>
                            <button type="button" data-role="lab" data-email="lab@neurocare.test">Lab</button>
                        </div>
                        <ul>
                            <li>Doctor: <code>doctor@neurocare.test</code></li>
                            <li>Patient: <code>patient@neurocare.test</code></li>
                            <li>Reception: <code>reception@neurocare.test</code></li>
                            <li>Pharmacy: <code>pharmacy@neurocare.test</code></li>
                            <li>Lab: <code>lab@neurocare.test</code></li>
                        </ul>
                        <small>Password for all demo users: <b>Password@123</b></small>
                    </div>
                </div>
                <div class="col-12">
                    <label class="form-label">Email</label>
                    <input class="form-control" id="emailInput" type="email" name="email" value="<?= e($_COOKIE['hms_remember_email'] ?? 'doctor@neurocare.test') ?>" required>
                </div>
                <div class="col-12">
                    <label class="form-label">Password</label>
                    <input class="form-control" type="password" name="password" required>
                </div>
                <div class="col-12 d-flex justify-content-between align-items-center">
                    <label class="form-check-label"><input class="form-check-input me-2" type="checkbox" name="remember">Remember me</label>
                    <a href="<?= e(page_url('forgot_password.php')) ?>">Forgot password?</a>
                </div>
                <div class="col-12 d-grid">
                    <button class="btn neon-btn btn-lg"><i class="fa-solid fa-right-to-bracket"></i> Enter HMS</button>
                </div>
                <div class="col-12">
                    <a class="btn btn-outline-info w-100" href="<?= e(page_url('register_hms.php')) ?>"><i class="fa-solid fa-user-plus"></i> New Registration</a>
                </div>
            </div>
        </form>
    </section>
</main>
<div class="page-loader" id="pageLoader">
    <div class="loader-core"><span></span><i class="fa-solid fa-staff-snake"></i></div>
    <strong>Opening secure panel</strong>
    <small>Verifying role access</small>
</div>
<script>
document.querySelectorAll('.role-login').forEach((button) => {
    button.addEventListener('click', () => {
        document.querySelectorAll('.role-login').forEach((item) => item.classList.remove('active'));
        button.classList.add('active');
        document.getElementById('roleInput').value = button.dataset.role;
        document.getElementById('emailInput').value = button.dataset.email;
    });
});
document.querySelectorAll('.demo-credentials button').forEach((button) => {
    button.addEventListener('click', () => {
        const target = document.querySelector(`[data-role="${button.dataset.role}"]`);
        target?.click();
        document.querySelector('input[name="password"]').value = 'Password@123';
    });
});
document.querySelector('.auth-form').addEventListener('submit', () => {
    document.getElementById('pageLoader').classList.add('show');
});
</script>
</body>
</html>
