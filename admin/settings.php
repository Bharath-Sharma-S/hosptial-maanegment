<?php
require_once __DIR__ . '/../includes/layout.php';
require_login('admin');
hms_header('Settings', 'settings');
$settings = db()->query('SELECT * FROM system_settings ORDER BY setting_key')->fetchAll();
?>
<div class="glass-card p-3"><h2 class="h5">System Settings</h2><?php foreach ($settings as $s): ?><div class="searchable-row d-flex justify-content-between py-2 border-bottom border-info-subtle"><strong><?= e($s['setting_key']) ?></strong><span><?= e($s['setting_value']) ?></span></div><?php endforeach; ?><a class="btn neon-btn mt-3" href="<?= e(page_url('database/hospital_schema.sql')) ?>">Backup Database SQL</a></div>
<?php hms_footer(); ?>

