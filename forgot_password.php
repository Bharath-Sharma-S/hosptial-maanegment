<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/auth.php';

$resetRoles = [
    'doctor' => ['label' => 'Doctor', 'icon' => 'fa-solid fa-user-doctor'],
    'patient' => ['label' => 'Patient', 'icon' => 'fa-solid fa-hospital-user'],
    'receptionist' => ['label' => 'Reception', 'icon' => 'fa-solid fa-headset'],
    'pharmacy' => ['label' => 'Pharmacy', 'icon' => 'fa-solid fa-prescription-bottle-medical'],
    'lab' => ['label' => 'Lab', 'icon' => 'fa-solid fa-microscope'],
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $role = (string) post('role', 'patient');
    $email = filter_var(post('email'), FILTER_VALIDATE_EMAIL);
    $password = (string) post('password');
    $confirmPassword = (string) post('confirm_password');

    try {
        if (!isset($resetRoles[$role])) {
            throw new RuntimeException('Please select a valid role.');
        }
        if (!$email) {
            throw new RuntimeException('Please enter a valid email.');
        }
        if (strlen($password) < 8) {
            throw new RuntimeException('Password must be at least 8 characters.');
        }
        if ($password !== $confirmPassword) {
            throw new RuntimeException('New password and confirm password do not match.');
        }

        $hash = password_hash($password, PASSWORD_DEFAULT);
        if ($role === 'doctor') {
            $check = db()->prepare('SELECT id FROM doctors WHERE email = ? AND status = "active"');
            $check->execute([$email]);
            $stmt = db()->prepare('UPDATE doctors SET password = ? WHERE email = ? AND status = "active"');
            $stmt->execute([$hash, $email]);
        } elseif ($role === 'patient') {
            $check = db()->prepare('SELECT id FROM patients WHERE email = ? AND status = "active"');
            $check->execute([$email]);
            $stmt = db()->prepare('UPDATE patients SET password = ? WHERE email = ? AND status = "active"');
            $stmt->execute([$hash, $email]);
        } else {
            $check = db()->prepare('SELECT id FROM staff WHERE email = ? AND role = ? AND status = "active"');
            $check->execute([$email, $role]);
            $stmt = db()->prepare('UPDATE staff SET password = ? WHERE email = ? AND role = ? AND status = "active"');
            $stmt->execute([$hash, $email, $role]);
        }

        if (!$check->fetch()) {
            throw new RuntimeException('No active account found for this role and email.');
        }

        activity('Password reset directly from forgot password', null, $role);
        flash('success', 'Password updated. Please login with your new password.');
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
    <title>Forgot Password | <?= e(HMS_APP_NAME) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <link href="<?= e(asset('css/neon-hospital.css')) ?>" rel="stylesheet">
</head>
<body class="login-v2">
<main class="auth-wrap">
    <form class="auth-card auth-form d-block reset-card" method="post">
        <?= csrf_field() ?>
        <h2>Reset Password</h2>
        <p class="text-secondary mb-4">Choose your role and set a new password directly. No OTP required.</p>
        <?php if ($msg = flash('error')): ?><div class="alert alert-danger"><?= e($msg) ?></div><?php endif; ?>
        <input type="hidden" name="role" id="resetRole" value="doctor">
        <div class="role-login-grid mb-3">
            <?php foreach ($resetRoles as $key => $meta): ?>
                <button class="role-login <?= $key === 'doctor' ? 'active' : '' ?>" type="button" data-reset-role="<?= e($key) ?>"><i class="<?= e($meta['icon']) ?>"></i><span><?= e($meta['label']) ?></span></button>
            <?php endforeach; ?>
        </div>
        <div class="row g-3">
            <div class="col-12"><label class="form-label">Email</label><input class="form-control" type="email" name="email" required></div>
            <div class="col-md-6"><label class="form-label">New Password</label><input class="form-control" type="password" name="password" minlength="8" required></div>
            <div class="col-md-6"><label class="form-label">Confirm Password</label><input class="form-control" type="password" name="confirm_password" minlength="8" required></div>
            <div class="col-12 d-flex flex-wrap gap-2">
                <button class="btn neon-btn"><i class="fa-solid fa-lock"></i> Update Password</button>
                <a class="btn btn-outline-info" href="<?= e(page_url('login_hms.php')) ?>">Back to Login</a>
            </div>
        </div>
    </form>
</main>
<script>
document.querySelectorAll('[data-reset-role]').forEach((button) => {
    button.addEventListener('click', () => {
        document.querySelectorAll('[data-reset-role]').forEach((item) => item.classList.remove('active'));
        button.classList.add('active');
        document.getElementById('resetRole').value = button.dataset.resetRole;
    });
});
</script>
</body>
</html>
