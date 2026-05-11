<?php
require_once __DIR__ . '/../includes/auth.php';
require_login('patient');

$patientId = (int) current_user()['id'];
$billId = (int) ($_GET['id'] ?? 0);

$stmt = db()->prepare('SELECT b.*, p.name patient_name, p.email patient_email, p.phone patient_phone FROM billing b JOIN patients p ON p.id=b.patient_id WHERE b.id=? AND b.patient_id=?');
$stmt->execute([$billId, $patientId]);
$bill = $stmt->fetch();

if (!$bill) {
    http_response_code(404);
    exit('Bill not found.');
}

$paidStmt = db()->prepare('SELECT COALESCE(SUM(amount),0) FROM payments WHERE billing_id=?');
$paidStmt->execute([$billId]);
$alreadyPaid = (float) $paidStmt->fetchColumn();
$total = (float) $bill['total_amount'];
$remaining = max(0, $total - $alreadyPaid);

if ($bill['payment_status'] !== 'paid' && $remaining > 0) {
    $ref = 'PAY-' . date('YmdHis') . '-' . $billId;
    db()->prepare('INSERT INTO payments (billing_id, amount, method, transaction_ref) VALUES (?, ?, ?, ?)')
        ->execute([$billId, $remaining, 'online', $ref]);
    db()->prepare("UPDATE billing SET payment_status='paid' WHERE id=?")->execute([$billId]);
    $alreadyPaid += $remaining;
    $bill['payment_status'] = 'paid';
} else {
    $refStmt = db()->prepare('SELECT transaction_ref FROM payments WHERE billing_id=? ORDER BY id DESC LIMIT 1');
    $refStmt->execute([$billId]);
    $ref = $refStmt->fetchColumn() ?: 'PAID-' . $billId;
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Payment Slip <?= e($bill['invoice_no']) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background:#eef6f8; color:#102331; font-family:Arial,sans-serif; }
        .slip { max-width:850px; margin:30px auto; background:#fff; border-radius:18px; padding:28px; box-shadow:0 24px 70px rgba(15,55,80,.16); }
        .brand { display:flex; justify-content:space-between; gap:16px; border-bottom:2px solid #d7e5ec; padding-bottom:16px; margin-bottom:20px; }
        .paid { color:#047857; font-weight:900; font-size:1.4rem; }
        table td { padding:10px 0; border-bottom:1px solid #e7eff3; }
        @media print { .no-print { display:none; } body { background:#fff; } .slip { box-shadow:none; margin:0; max-width:100%; } }
    </style>
</head>
<body>
<main class="slip">
    <div class="brand">
        <div><h1 class="h3 mb-1">NeuroCare HMS</h1><p class="mb-0 text-secondary">Patient Payment Slip</p></div>
        <div class="text-end"><div class="paid">PAID</div><small><?= e(date('Y-m-d H:i:s')) ?></small></div>
    </div>
    <div class="row g-3 mb-3">
        <div class="col-md-6"><strong>Patient</strong><br><?= e($bill['patient_name']) ?><br><span class="text-secondary"><?= e($bill['patient_email']) ?> · <?= e($bill['patient_phone']) ?></span></div>
        <div class="col-md-6 text-md-end"><strong>Invoice</strong><br><?= e($bill['invoice_no']) ?><br><span class="text-secondary">Reference: <?= e((string) $ref) ?></span></div>
    </div>
    <table class="w-100">
        <tr><td>Room Charges</td><td class="text-end"><?= money($bill['room_charges']) ?></td></tr>
        <tr><td>Doctor Charges</td><td class="text-end"><?= money($bill['doctor_charges']) ?></td></tr>
        <tr><td>Medicine Charges</td><td class="text-end"><?= money($bill['medicine_charges']) ?></td></tr>
        <tr><td>Lab Charges</td><td class="text-end"><?= money($bill['lab_charges']) ?></td></tr>
        <tr><td>Discount</td><td class="text-end">-<?= money($bill['discount']) ?></td></tr>
        <tr><td>Insurance Covered</td><td class="text-end">-<?= money($bill['insurance_covered']) ?></td></tr>
        <tr><td><strong>Total Paid</strong></td><td class="text-end"><strong><?= money($total) ?></strong></td></tr>
    </table>
    <div class="d-flex flex-wrap gap-2 mt-4 no-print">
        <button class="btn btn-success" onclick="window.print()">Print Slip</button>
        <a class="btn btn-outline-secondary" href="<?= e(page_url('patient/bills.php')) ?>">Back to Bills</a>
    </div>
</main>
</body>
</html>
