<?php
declare(strict_types=1);

require_once __DIR__ . '/functions.php';
require_once __DIR__ . '/csrf.php';

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'httponly' => true,
        'samesite' => 'Lax',
        'secure' => !empty($_SERVER['HTTPS']),
    ]);
    session_start();
}

function current_user(): ?array
{
    return $_SESSION['hms_user'] ?? null;
}

function require_login(?string $role = null): void
{
    $user = current_user();
    if (!$user) {
        redirect('login_hms.php');
    }

    if (isset($_SESSION['last_activity']) && time() - (int) $_SESSION['last_activity'] > HMS_SESSION_TIMEOUT) {
        session_destroy();
        redirect('login_hms.php?timeout=1');
    }

    $_SESSION['last_activity'] = time();

    if ($role !== null && ($user['role'] ?? '') !== $role) {
        http_response_code(403);
        exit('Access denied.');
    }
}

function login_user(string $email, string $password, string $role, bool $remember = false): bool
{
    $map = [
        'admin' => ['admins', 'id', 'name'],
        'doctor' => ['doctors', 'id', 'name'],
        'patient' => ['patients', 'id', 'name'],
        'receptionist' => ['staff', 'id', 'name'],
        'pharmacy' => ['staff', 'id', 'name'],
        'lab' => ['staff', 'id', 'name'],
    ];

    if (!isset($map[$role])) {
        return false;
    }

    [$table, $idColumn, $nameColumn] = $map[$role];
    $sql = "SELECT * FROM {$table} WHERE email = ? AND status = 'active'";
    if (in_array($role, ['receptionist', 'pharmacy', 'lab'], true)) {
        $sql .= ' AND role = ?';
        $stmt = db()->prepare($sql);
        $stmt->execute([$email, $role]);
    } else {
        $stmt = db()->prepare($sql);
        $stmt->execute([$email]);
    }

    $row = $stmt->fetch();
    $ok = $row && password_verify($password, $row['password']);

    db()->prepare('INSERT INTO login_activity_logs (email, role, success, ip_address) VALUES (?, ?, ?, ?)')
        ->execute([$email, $role, $ok ? 1 : 0, $_SERVER['REMOTE_ADDR'] ?? '']);

    if (!$ok) {
        return false;
    }

    session_regenerate_id(true);
    $_SESSION['hms_user'] = [
        'id' => (int) $row[$idColumn],
        'name' => $row[$nameColumn],
        'email' => $row['email'],
        'role' => $role,
        'photo' => $row['photo'] ?? null,
    ];
    $_SESSION['last_activity'] = time();

    if ($remember) {
        setcookie('hms_remember_email', $email, time() + 86400 * 30, '/', '', !empty($_SERVER['HTTPS']), true);
    }

    activity('Signed in', (int) $row[$idColumn], $role);
    return true;
}

function dashboard_path(string $role): string
{
    return match ($role) {
        'doctor' => 'doctor/dashboard.php',
        'patient' => 'patient/dashboard.php',
        'receptionist' => 'receptionist/dashboard.php',
        'pharmacy' => 'pharmacy/dashboard.php',
        'lab' => 'lab/dashboard.php',
        default => 'admin/dashboard.php',
    };
}

