<?php require_once __DIR__ . '/../includes/layout.php'; require_login('lab'); hms_header('Lab Dashboard','dashboard'); ?>
<div class="metric-grid"><div class="metric-card"><i class="fa-solid fa-vials"></i><span>Lab Tests</span><strong><?= table_count('lab_tests') ?></strong></div><div class="metric-card"><i class="fa-solid fa-hourglass"></i><span>Pending</span><strong><?= table_count('lab_reports',"status='pending'") ?></strong></div><div class="metric-card"><i class="fa-solid fa-check"></i><span>Completed</span><strong><?= table_count('lab_reports',"status='completed'") ?></strong></div><div class="metric-card"><i class="fa-solid fa-file-medical"></i><span>Reports</span><strong><?= table_count('lab_reports') ?></strong></div></div>
<?php hms_footer(); ?>

