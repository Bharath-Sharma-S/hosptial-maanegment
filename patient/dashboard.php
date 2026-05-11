<?php
require_once __DIR__ . '/../includes/layout.php';
require_login('patient');
$patientId = current_user()['id'];
hms_header('Patient Dashboard', 'dashboard');
?>
<div class="metric-grid">
    <div class="metric-card"><i class="fa-solid fa-calendar-check"></i><span>Appointments</span><strong><?= table_count('appointments','patient_id=?',[$patientId]) ?></strong></div>
    <div class="metric-card"><i class="fa-solid fa-prescription"></i><span>Prescriptions</span><strong><?= table_count('prescriptions','patient_id=?',[$patientId]) ?></strong></div>
    <div class="metric-card"><i class="fa-solid fa-vial"></i><span>Lab Reports</span><strong><?= table_count('lab_reports','patient_id=?',[$patientId]) ?></strong></div>
    <div class="metric-card"><i class="fa-solid fa-file-invoice-dollar"></i><span>Bills</span><strong><?= table_count('billing','patient_id=?',[$patientId]) ?></strong></div>
</div>
<div class="module-toolbar mt-3">
    <div><h2>Medicine & Payment Shortcuts</h2><p>View prescribed tablets, pharmacy receipts and direct payment slips.</p></div>
    <div class="d-flex flex-wrap gap-2">
        <a class="btn neon-btn" href="<?= e(page_url('patient/medicines.php')) ?>"><i class="fa-solid fa-tablets"></i> My Medicines</a>
        <a class="btn btn-outline-info" href="<?= e(page_url('patient/bills.php')) ?>"><i class="fa-solid fa-receipt"></i> Payment Slips</a>
    </div>
</div>
<?php hms_footer(); ?>
