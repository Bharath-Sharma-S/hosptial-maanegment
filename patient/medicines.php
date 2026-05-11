<?php
require_once __DIR__ . '/../includes/layout.php';
require_login('patient');
$patientId = (int) current_user()['id'];

$rx = db()->prepare('SELECT pr.*, d.name doctor_name FROM prescriptions pr JOIN doctors d ON d.id=pr.doctor_id WHERE pr.patient_id=? ORDER BY pr.id DESC');
$rx->execute([$patientId]);
$sales = db()->prepare('SELECT s.*, m.name medicine_name, m.category FROM medicine_sales s JOIN medicines m ON m.id=s.medicine_id WHERE s.patient_id=? ORDER BY s.sale_date DESC');
$sales->execute([$patientId]);

hms_header('My Medicines', 'medicines');
?>
<div class="module-toolbar">
    <div><h2>Prescribed Tablets</h2><p>Doctor-added medicines and pharmacy receipt history for this patient.</p></div>
    <a class="btn btn-outline-info" href="<?= e(page_url('patient/bills.php')) ?>"><i class="fa-solid fa-credit-card"></i> Pay Bills</a>
</div>

<div class="row g-3">
    <div class="col-lg-6">
        <div class="glass-card p-3 h-100">
            <h3 class="h5">Doctor Prescriptions</h3>
            <?php foreach ($rx->fetchAll() as $row): ?>
                <article class="searchable-row py-3 border-bottom border-info-subtle">
                    <div class="d-flex justify-content-between gap-2"><strong><?= e($row['doctor_name']) ?></strong><small><?= e($row['created_at']) ?></small></div>
                    <p class="mb-1"><b>Diagnosis:</b> <?= e($row['diagnosis']) ?></p>
                    <p class="mb-1"><b>Tablets / Medicines:</b> <?= nl2br(e($row['medicines'])) ?></p>
                    <small class="text-secondary"><?= e($row['notes']) ?></small>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="glass-card p-3 h-100">
            <h3 class="h5">Medicine Receipts</h3>
            <table class="table table-dark data-table">
                <thead><tr><th>Medicine</th><th>Qty</th><th>Total</th><th>Date</th></tr></thead>
                <tbody>
                <?php foreach ($sales->fetchAll() as $sale): ?>
                    <tr class="searchable-row">
                        <td><?= e($sale['medicine_name']) ?><br><small class="text-secondary"><?= e($sale['category']) ?></small></td>
                        <td><?= (int) $sale['quantity'] ?></td>
                        <td><?= money($sale['total']) ?></td>
                        <td><?= e($sale['sale_date']) ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php hms_footer(); ?>
