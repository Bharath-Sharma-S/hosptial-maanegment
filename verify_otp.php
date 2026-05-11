<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/auth.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $reset = $_SESSION['reset_otp'] ?? null;
    if ($reset && time() <= $reset['expires'] && password_verify((string) post('otp'), $reset['otp'])) {
        $_SESSION['reset_verified'] = true;
        redirect('reset_password.php');
    }
    flash('error', 'Invalid or expired OTP.');
}
?>
<!doctype html>
<html lang="en" data-theme="dark">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Verify OTP</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"><link href="<?= e(asset('css/neon-hospital.css')) ?>" rel="stylesheet"></head>
<body><main class="auth-wrap"><form class="auth-card auth-form d-block" method="post"><?= csrf_field() ?><h2>Verify OTP</h2><?php if ($msg = flash('success')): ?><div class="alert alert-success"><?= e($msg) ?></div><?php endif; ?><?php if ($msg = flash('error')): ?><div class="alert alert-danger"><?= e($msg) ?></div><?php endif; ?><div class="mb-3"><label class="form-label">OTP</label><input class="form-control" name="otp" maxlength="6" required></div><button class="btn neon-btn">Verify</button></form></main></body></html>

