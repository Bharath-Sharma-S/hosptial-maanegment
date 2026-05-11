<?php
require_once __DIR__ . '/../includes/auth.php';
require_login();
header('Content-Type: application/json');
$q = '%' . ($_GET['q'] ?? '') . '%';
$stmt = db()->prepare('SELECT id, name, email, phone FROM patients WHERE name LIKE ? OR email LIKE ? OR phone LIKE ? LIMIT 20');
$stmt->execute([$q, $q, $q]);
echo json_encode($stmt->fetchAll());

