<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/auth.php';

if (empty($_SESSION['reset_verified']) || empty($_SESSION['reset_otp'])) {
    redirect('forgot_password.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $password = (string) post('password');
    if (strlen($password) < 8) {
        flash('error', 'Use at least 8 characters.');
    } else {
        $reset = $_SESSION['reset_otp'];
        $tables = ['admin' => 'admins', 'doctor' => 'doctors', 'patient' => 'patients'];
        $table = $tables[$reset['role']] ?? 'staff';
        $sql = 'UPDATE ' . $table . ' SET password = ? WHERE email = ?';
        if (!in_array($reset['role'], ['admin', 'doctor', 'patient'], true)) {
            $sql .= ' AND role = ' . db()->quote($reset['role']);
        }
        db()->prepare($sql)->execute([password_hash($password, PASSWORD_DEFAULT), $reset['email']]);
        unset($_SESSION['reset_otp'], $_SESSION['reset_verified']);
        flash('success', 'Password reset complete. Please sign in.');
        redirect('login_hms.php');
    }
}
?>
<!doctype html>
<html lang="en" data-theme="dark">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Reset Password</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"><link href="<?= e(asset('css/neon-hospital.css')) ?>" rel="stylesheet"></head>
<body><main class="auth-wrap"><form class="auth-card auth-form d-block" method="post"><?= csrf_field() ?><h2>Reset Password</h2><?php if ($msg = flash('error')): ?><div class="alert alert-danger"><?= e($msg) ?></div><?php endif; ?><div class="mb-3"><label class="form-label">New Password</label><input class="form-control" type="password" name="password" minlength="8" required></div><button class="btn neon-btn">Update Password</button></form></main></body></html>

