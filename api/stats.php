<?php
require_once __DIR__ . '/../includes/auth.php';
require_login();
header('Content-Type: application/json');
echo json_encode([
    'patients' => table_count('patients'),
    'doctors' => table_count('doctors'),
    'appointments_today' => table_count('appointments', 'appointment_date = CURDATE()'),
    'low_stock' => table_count('medicines', 'stock <= low_stock_threshold'),
]);

