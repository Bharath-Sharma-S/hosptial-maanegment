<?php
require_once __DIR__ . '/../includes/auth.php';
require_login();

$type = preg_replace('/[^a-z0-9_-]/i', '', $_GET['type'] ?? 'summary');
header('Content-Type: text/html; charset=utf-8');
?>
<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Hospital Report</title>
    <style>body{font-family:Arial,sans-serif;padding:28px;color:#102331}table{width:100%;border-collapse:collapse}td,th{border:1px solid #b6d7e2;padding:8px;text-align:left}.brand{color:#067d96}</style>
</head>
<body>
<h1 class="brand"><?= e(HMS_APP_NAME) ?> <?= e(ucfirst($type)) ?> Report</h1>
<p>PDF engines such as TCPDF/FPDF can render this same data. Use browser print to save as PDF in XAMPP.</p>
<table>
    <tr><th>Metric</th><th>Value</th></tr>
    <tr><td>Total Patients</td><td><?= table_count('patients') ?></td></tr>
    <tr><td>Total Doctors</td><td><?= table_count('doctors') ?></td></tr>
    <tr><td>Revenue</td><td><?= money((float) db()->query('SELECT COALESCE(SUM(total_amount),0) FROM billing')->fetchColumn()) ?></td></tr>
    <tr><td>Generated</td><td><?= e(date('Y-m-d H:i:s')) ?></td></tr>
</table>
<script>window.print()</script>
</body>
</html>

