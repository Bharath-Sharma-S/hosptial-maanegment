<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/auth.php';
if ($user = current_user()) {
    activity('Signed out', (int) $user['id'], $user['role']);
}
session_destroy();
redirect('login_hms.php');

