<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/database.php';

function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function redirect(string $path): never
{
    header('Location: ' . HMS_BASE_URL . '/' . ltrim($path, '/'));
    exit;
}

function asset(string $path): string
{
    return HMS_BASE_URL . '/assets/' . ltrim($path, '/');
}

function page_url(string $path): string
{
    return HMS_BASE_URL . '/' . ltrim($path, '/');
}

function flash(string $key, ?string $message = null): ?string
{
    if ($message !== null) {
        $_SESSION['flash'][$key] = $message;
        return null;
    }

    $value = $_SESSION['flash'][$key] ?? null;
    unset($_SESSION['flash'][$key]);
    return $value;
}

function post(string $key, mixed $default = ''): mixed
{
    return $_POST[$key] ?? $default;
}

function upload_file(array $file, string $subdir, array $allowedExtensions = ['jpg', 'jpeg', 'png', 'pdf']): ?string
{
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        return null;
    }

    if ($file['error'] !== UPLOAD_ERR_OK || $file['size'] > HMS_UPLOAD_MAX_BYTES) {
        throw new RuntimeException('Invalid upload. Keep files under 5 MB.');
    }

    $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($extension, $allowedExtensions, true)) {
        throw new RuntimeException('Unsupported file type.');
    }

    $targetDir = __DIR__ . '/../uploads/' . trim($subdir, '/');
    if (!is_dir($targetDir)) {
        mkdir($targetDir, 0775, true);
    }

    $filename = bin2hex(random_bytes(16)) . '.' . $extension;
    $target = $targetDir . '/' . $filename;

    if (!move_uploaded_file($file['tmp_name'], $target)) {
        throw new RuntimeException('Unable to save uploaded file.');
    }

    return 'uploads/' . trim($subdir, '/') . '/' . $filename;
}

function table_count(string $table, string $where = '1=1', array $params = []): int
{
    $stmt = db()->prepare("SELECT COUNT(*) FROM {$table} WHERE {$where}");
    $stmt->execute($params);
    return (int) $stmt->fetchColumn();
}

function money(float|int|string $amount): string
{
    return '$' . number_format((float) $amount, 2);
}

function activity(string $message, ?int $userId = null, string $role = 'system'): void
{
    $stmt = db()->prepare('INSERT INTO activity_logs (user_id, role, action, ip_address, user_agent) VALUES (?, ?, ?, ?, ?)');
    $stmt->execute([
        $userId,
        $role,
        $message,
        $_SERVER['REMOTE_ADDR'] ?? '',
        substr($_SERVER['HTTP_USER_AGENT'] ?? '', 0, 255),
    ]);
}

function db_column_exists(string $table, string $column): bool
{
    $allowed = ['doctors', 'patients'];
    if (!in_array($table, $allowed, true)) {
        return false;
    }

    $quotedColumn = db()->quote($column);
    $stmt = db()->query("SHOW COLUMNS FROM `{$table}` LIKE {$quotedColumn}");
    return (bool) $stmt->fetch();
}

function ensure_hospital_feature_columns(): void
{
    static $done = false;
    if ($done) {
        return;
    }

    if (!db_column_exists('doctors', 'hospital_name')) {
        db()->exec("ALTER TABLE doctors ADD COLUMN hospital_name VARCHAR(180) NULL AFTER specialization");
    }

    if (!db_column_exists('patients', 'preferred_hospital')) {
        db()->exec("ALTER TABLE patients ADD COLUMN preferred_hospital VARCHAR(180) NULL AFTER address");
    }

    $done = true;
}
