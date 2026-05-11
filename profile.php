<?php
require_once __DIR__ . '/includes/layout.php';
require_login();
$user = current_user();
hms_header('Profile', 'profile');
?>
<div class="glass-card p-4">
    <div class="d-flex align-items-center gap-3">
        <div class="brand-mark"><i class="fa-solid fa-user-shield"></i></div>
        <div><h2 class="h4 mb-1"><?= e($user['name']) ?></h2><p class="text-secondary mb-0"><?= e($user['email']) ?> · <?= e(HMS_ROLES[$user['role']] ?? $user['role']) ?></p></div>
    </div>
    <hr class="border-info-subtle">
    <div class="row g-3">
        <div class="col-md-4"><div class="metric-card"><i class="fa-solid fa-lock"></i><span>Session Security</span><strong>Active</strong></div></div>
        <div class="col-md-4"><div class="metric-card"><i class="fa-solid fa-shield-halved"></i><span>Role Access</span><strong><?= e(ucfirst($user['role'])) ?></strong></div></div>
        <div class="col-md-4"><div class="metric-card"><i class="fa-solid fa-clock"></i><span>Timeout</span><strong><?= HMS_SESSION_TIMEOUT / 60 ?>m</strong></div></div>
    </div>
    <a class="btn btn-outline-danger mt-3" href="<?= e(page_url('logout_hms.php')) ?>">Logout</a>
</div>
<?php hms_footer(); ?>

