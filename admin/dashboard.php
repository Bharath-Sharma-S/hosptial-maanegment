<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/layout.php';
require_login('admin');

$metrics = [
    ['Total Patients', table_count('patients'), 'fa-solid fa-hospital-user'],
    ['Total Doctors', table_count('doctors'), 'fa-solid fa-user-doctor'],
    ['Appointments Today', table_count('appointments', 'appointment_date = CURDATE()'), 'fa-solid fa-calendar-day'],
    ['Monthly Revenue', money((float) db()->query("SELECT COALESCE(SUM(total_amount),0) FROM billing WHERE MONTH(created_at)=MONTH(CURDATE()) AND YEAR(created_at)=YEAR(CURDATE())")->fetchColumn()), 'fa-solid fa-sack-dollar'],
    ['Medicine Sales', money((float) db()->query('SELECT COALESCE(SUM(total),0) FROM medicine_sales')->fetchColumn()), 'fa-solid fa-capsules'],
    ['Bed Occupancy', table_count('beds', "status='occupied'") . '/' . table_count('beds'), 'fa-solid fa-bed-pulse'],
    ['Emergency Cases', table_count('appointments', "type='emergency'"), 'fa-solid fa-truck-medical'],
    ['Lab Pending', table_count('lab_reports', "status='pending'"), 'fa-solid fa-vial'],
];

$activities = db()->query('SELECT * FROM activity_logs ORDER BY id DESC LIMIT 8')->fetchAll();
$lowStock = db()->query('SELECT name, stock, low_stock_threshold FROM medicines WHERE stock <= low_stock_threshold ORDER BY stock ASC LIMIT 6')->fetchAll();
$topDoctors = db()->query('SELECT d.name, COUNT(a.id) total FROM doctors d LEFT JOIN appointments a ON a.doctor_id=d.id GROUP BY d.id ORDER BY total DESC LIMIT 5')->fetchAll();
hms_header('Admin Dashboard', 'dashboard');
?>
<section class="admin-hero" data-aos="fade-up">
    <div>
        <span class="eyebrow"><i class="fa-solid fa-shield-heart"></i> Executive Control Grid</span>
        <h2>Hospital command center</h2>
        <p>Monitor patients, revenue, emergency load, bed occupancy, pharmacy alerts and laboratory flow from one secure admin cockpit.</p>
    </div>
    <div class="admin-hero-actions">
        <a class="btn neon-btn" href="<?= e(page_url('admin/appointments.php')) ?>"><i class="fa-solid fa-calendar-plus"></i> Manage Queue</a>
        <a class="btn btn-outline-info" href="<?= e(page_url('admin/reports.php')) ?>"><i class="fa-solid fa-file-export"></i> Export Reports</a>
    </div>
</section>

<div class="metric-grid">
    <?php foreach ($metrics as $metric): ?>
        <article class="metric-card" data-aos="fade-up">
            <i class="<?= e($metric[2]) ?>"></i><span><?= e($metric[0]) ?></span><strong><?= e((string) $metric[1]) ?></strong>
        </article>
    <?php endforeach; ?>
</div>

<div class="chart-grid">
    <section class="glass-card p-3" data-aos="fade-up">
        <div class="d-flex justify-content-between align-items-center mb-3"><h2 class="h5 m-0">Patient Growth</h2><span class="text-info">Live analytics</span></div>
        <canvas id="patientGrowth" height="120"></canvas>
    </section>
    <section class="glass-card p-3" data-aos="fade-up" data-aos-delay="100">
        <div class="d-flex justify-content-between align-items-center mb-3"><h2 class="h5 m-0">Department Performance</h2><span class="text-info">Cases</span></div>
        <canvas id="departmentChart" height="180"></canvas>
    </section>
</div>

<div class="row g-3 mt-1">
    <div class="col-lg-4"><div class="glass-card p-3 h-100"><h2 class="h5">Recent Activities</h2><?php foreach ($activities as $a): ?><div class="searchable-row py-2 border-bottom border-info-subtle"><strong><?= e($a['role']) ?></strong><br><span class="text-secondary"><?= e($a['action']) ?></span></div><?php endforeach; ?></div></div>
    <div class="col-lg-4"><div class="glass-card p-3 h-100"><h2 class="h5">Low Medicine Stock</h2><?php foreach ($lowStock as $m): ?><div class="searchable-row d-flex justify-content-between py-2 border-bottom border-info-subtle"><span><?= e($m['name']) ?></span><span class="badge text-bg-danger"><?= (int) $m['stock'] ?></span></div><?php endforeach; ?></div></div>
    <div class="col-lg-4"><div class="glass-card p-3 h-100"><h2 class="h5">Top Doctors</h2><?php foreach ($topDoctors as $d): ?><div class="searchable-row d-flex justify-content-between py-2 border-bottom border-info-subtle"><span><?= e($d['name']) ?></span><span class="badge text-bg-info"><?= (int) $d['total'] ?> visits</span></div><?php endforeach; ?></div></div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    renderLineChart('patientGrowth', ['Jan','Feb','Mar','Apr','May','Jun'], [{ label: 'Patients', data: [42,58,77,93,128,164], borderColor: '#20e6ff', backgroundColor: 'rgba(32,230,255,.16)', tension: .42, fill: true }]);
    renderDoughnutChart('departmentChart', ['Cardiology','Neurology','Emergency','Pathology'], [34,28,22,16]);
});
</script>
<?php hms_footer(); ?>
