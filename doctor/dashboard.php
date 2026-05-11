<?php
require_once __DIR__ . '/../includes/layout.php';
require_login('doctor');
$doctorId = current_user()['id'];
$appointments = db()->prepare('SELECT a.*, p.name patient FROM appointments a JOIN patients p ON p.id=a.patient_id WHERE a.doctor_id=? ORDER BY a.appointment_date DESC LIMIT 8');
$appointments->execute([$doctorId]);
hms_header('Doctor Dashboard', 'dashboard');
?>
<div class="metric-grid">
    <div class="metric-card"><i class="fa-solid fa-calendar-check"></i><span>My Appointments</span><strong><?= table_count('appointments', 'doctor_id = ?', [$doctorId]) ?></strong></div>
    <div class="metric-card"><i class="fa-solid fa-video"></i><span>Video Consults</span><strong><?= table_count('appointments', "doctor_id = ? AND type='video'", [$doctorId]) ?></strong></div>
    <div class="metric-card"><i class="fa-solid fa-prescription"></i><span>Prescriptions</span><strong><?= table_count('prescriptions', 'doctor_id = ?', [$doctorId]) ?></strong></div>
    <div class="metric-card"><i class="fa-solid fa-clock"></i><span>Pending</span><strong><?= table_count('appointments', "doctor_id = ? AND status='pending'", [$doctorId]) ?></strong></div>
</div>
<div class="glass-card p-3 mt-3"><h2 class="h5">Upcoming Appointments</h2><?php foreach ($appointments->fetchAll() as $a): ?><div class="searchable-row py-2 border-bottom border-info-subtle"><?= e($a['patient']) ?> · <?= e($a['appointment_date']) ?> <?= e($a['appointment_time']) ?> · <?= e($a['status']) ?></div><?php endforeach; ?></div>
<?php hms_footer(); ?>

