<?php
require_once __DIR__ . '/../includes/layout.php';
require_login('admin');
hms_header('Reports', 'reports');
?>
<div class="module-toolbar"><div><h2>Reports & Exports</h2><p>Daily, monthly, yearly, revenue, patient, medicine sales and doctor performance exports.</p></div><a class="btn neon-btn" href="<?= e(page_url('reports/export.php?type=summary')) ?>"><i class="fa-solid fa-file-pdf"></i> Export PDF</a></div>
<div class="row g-3">
<?php foreach (['Daily Reports','Monthly Reports','Yearly Reports','Revenue Reports','Patient Reports','Medicine Sales Reports','Doctor Performance Reports','Excel Export Ready'] as $item): ?>
<div class="col-md-3 searchable-row"><div class="glass-card p-3 h-100"><i class="fa-solid fa-file-export text-info fs-3"></i><h3 class="h6 mt-3"><?= e($item) ?></h3><button class="btn btn-sm btn-outline-info mt-2" onclick="window.print()">Print</button></div></div>
<?php endforeach; ?>
</div>
<?php hms_footer(); ?>

