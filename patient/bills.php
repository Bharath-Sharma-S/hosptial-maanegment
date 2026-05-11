<?php
require_once __DIR__ . '/../includes/layout.php';
require_login('patient');
$id = current_user()['id'];
hms_header('Online Bill Payments', 'bills');
$stmt = db()->prepare('SELECT * FROM billing WHERE patient_id=? ORDER BY id DESC');
$stmt->execute([$id]);
?>
<div class="glass-card p-3">
    <table class="table table-dark data-table">
        <thead><tr><th>Invoice</th><th>Total</th><th>Status</th><th>Action</th></tr></thead>
        <tbody>
        <?php foreach ($stmt->fetchAll() as $b): ?>
            <tr class="searchable-row">
                <td><?= e($b['invoice_no']) ?></td>
                <td><?= money($b['total_amount']) ?></td>
                <td><span class="badge <?= $b['payment_status'] === 'paid' ? 'text-bg-success' : 'text-bg-warning' ?>"><?= e($b['payment_status']) ?></span></td>
                <td>
                    <a class="btn btn-sm neon-btn" href="<?= e(page_url('patient/payment-slip.php?id=' . (int) $b['id'])) ?>">
                        <i class="fa-solid fa-receipt"></i> <?= $b['payment_status'] === 'paid' ? 'View Slip' : 'Pay & Slip' ?>
                    </a>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php hms_footer(); ?>

