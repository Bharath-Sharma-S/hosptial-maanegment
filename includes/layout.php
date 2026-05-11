<?php
declare(strict_types=1);

require_once __DIR__ . '/auth.php';

function hms_header(string $title, string $active = 'dashboard'): void
{
    $user = current_user();
    $role = $user['role'] ?? 'guest';
    ?>
<!doctype html>
<html lang="en" data-theme="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title) ?> | <?= e(HMS_APP_NAME) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link href="<?= e(asset('css/neon-hospital.css')) ?>" rel="stylesheet">
</head>
<body class="role-<?= e($role) ?>">
<div class="app-shell <?= $role === 'admin' ? 'admin-shell' : '' ?>">
    <aside class="sidebar" id="sidebar">
        <a class="brand" href="<?= e(page_url(dashboard_path($role))) ?>">
            <span class="brand-mark"><i class="<?= $role === 'admin' ? 'fa-solid fa-tower-broadcast' : 'fa-solid fa-heart-pulse' ?>"></i></span>
            <span><strong>NeuroCare</strong><small>Hospital ERP</small></span>
        </a>
        <?php if ($role === 'admin'): ?>
            <div class="admin-orbit">
                <strong>Admin Command</strong>
                <span>Live hospital control panel</span>
            </div>
        <?php endif; ?>
        <nav class="nav flex-column">
            <?php foreach (menu_items($role) as $key => $item): ?>
                <a class="nav-link <?= $active === $key ? 'active' : '' ?>" href="<?= e(page_url($item['href'])) ?>">
                    <i class="<?= e($item['icon']) ?>"></i><span><?= e($item['label']) ?></span>
                </a>
            <?php endforeach; ?>
        </nav>
    </aside>
    <main class="main">
        <header class="topbar">
            <button class="icon-btn" id="sidebarToggle" aria-label="Toggle sidebar"><i class="fa-solid fa-bars"></i></button>
            <div>
                <h1><?= e($title) ?></h1>
                <p><?= e(date('l, M d, Y')) ?> &middot; Secure <?= e(HMS_ROLES[$role] ?? 'Guest') ?> workspace</p>
            </div>
            <div class="top-actions">
                <input class="form-control live-search" data-search-target=".searchable-row" placeholder="Search modules...">
                <button class="icon-btn" id="themeToggle" aria-label="Toggle theme"><i class="fa-solid fa-circle-half-stroke"></i></button>
                <a class="profile-chip" href="<?= e(page_url('profile.php')) ?>">
                    <i class="fa-solid fa-user-shield"></i><span><?= e($user['name'] ?? 'Guest') ?></span>
                </a>
            </div>
        </header>
        <section class="content">
            <?php if ($msg = flash('success')): ?><div class="alert alert-success glass-alert"><?= e($msg) ?></div><?php endif; ?>
            <?php if ($msg = flash('error')): ?><div class="alert alert-danger glass-alert"><?= e($msg) ?></div><?php endif; ?>
    <?php
}

function hms_footer(): void
{
    ?>
        </section>
    </main>
</div>
<div class="page-loader" id="pageLoader">
    <div class="loader-core"><span></span><i class="fa-solid fa-heart-pulse"></i></div>
    <strong>Loading secure workspace</strong>
    <small>Preparing hospital data</small>
</div>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script src="<?= e(asset('js/app.js')) ?>"></script>
</body>
</html>
    <?php
}

function menu_items(string $role): array
{
    $common = [
        'dashboard' => ['label' => 'Dashboard', 'href' => dashboard_path($role), 'icon' => 'fa-solid fa-grid-2'],
        'profile' => ['label' => 'Profile', 'href' => 'profile.php', 'icon' => 'fa-solid fa-id-card'],
        'notifications' => ['label' => 'Notifications', 'href' => 'notifications.php', 'icon' => 'fa-solid fa-bell'],
    ];

    $admin = [
        'patients' => ['label' => 'Patients', 'href' => 'admin/patients.php', 'icon' => 'fa-solid fa-hospital-user'],
        'doctors' => ['label' => 'Doctors', 'href' => 'admin/doctors.php', 'icon' => 'fa-solid fa-user-doctor'],
        'appointments' => ['label' => 'Appointments', 'href' => 'admin/appointments.php', 'icon' => 'fa-solid fa-calendar-check'],
        'pharmacy' => ['label' => 'Medicines', 'href' => 'admin/medicines.php', 'icon' => 'fa-solid fa-capsules'],
        'lab' => ['label' => 'Lab Reports', 'href' => 'admin/lab-reports.php', 'icon' => 'fa-solid fa-vial-virus'],
        'billing' => ['label' => 'Billing', 'href' => 'admin/billing.php', 'icon' => 'fa-solid fa-file-invoice-dollar'],
        'admissions' => ['label' => 'Admissions', 'href' => 'admin/admissions.php', 'icon' => 'fa-solid fa-bed-pulse'],
        'analytics' => ['label' => 'Analytics', 'href' => 'admin/analytics.php', 'icon' => 'fa-solid fa-chart-line'],
        'reports' => ['label' => 'Reports', 'href' => 'admin/reports.php', 'icon' => 'fa-solid fa-file-export'],
        'settings' => ['label' => 'Settings', 'href' => 'admin/settings.php', 'icon' => 'fa-solid fa-sliders'],
    ];

    return match ($role) {
        'doctor' => $common + [
            'appointments' => ['label' => 'Appointments', 'href' => 'doctor/appointments.php', 'icon' => 'fa-solid fa-calendar-check'],
            'prescriptions' => ['label' => 'Prescriptions', 'href' => 'doctor/prescriptions.php', 'icon' => 'fa-solid fa-prescription'],
            'records' => ['label' => 'Patient Records', 'href' => 'doctor/records.php', 'icon' => 'fa-solid fa-notes-medical'],
        ],
        'patient' => $common + [
            'book' => ['label' => 'Book Appointment', 'href' => 'patient/book-appointment.php', 'icon' => 'fa-solid fa-calendar-plus'],
            'history' => ['label' => 'Medical History', 'href' => 'patient/medical-history.php', 'icon' => 'fa-solid fa-folder-open'],
            'medicines' => ['label' => 'Medicines', 'href' => 'patient/medicines.php', 'icon' => 'fa-solid fa-tablets'],
            'bills' => ['label' => 'Bills', 'href' => 'patient/bills.php', 'icon' => 'fa-solid fa-credit-card'],
            'feedback' => ['label' => 'Feedback', 'href' => 'patient/feedback.php', 'icon' => 'fa-solid fa-message'],
        ],
        'receptionist' => $common + [
            'patients' => ['label' => 'Register Patients', 'href' => 'receptionist/patients.php', 'icon' => 'fa-solid fa-user-plus'],
            'appointments' => ['label' => 'Appointments', 'href' => 'receptionist/appointments.php', 'icon' => 'fa-solid fa-calendar-days'],
            'queue' => ['label' => 'Queue', 'href' => 'receptionist/queue.php', 'icon' => 'fa-solid fa-list-ol'],
            'billing' => ['label' => 'Billing Assist', 'href' => 'receptionist/billing.php', 'icon' => 'fa-solid fa-receipt'],
        ],
        'pharmacy' => $common + [
            'medicines' => ['label' => 'Medicines', 'href' => 'pharmacy/medicines.php', 'icon' => 'fa-solid fa-capsules'],
            'sales' => ['label' => 'Sales', 'href' => 'pharmacy/sales.php', 'icon' => 'fa-solid fa-cash-register'],
            'stock' => ['label' => 'Low Stock', 'href' => 'pharmacy/stock.php', 'icon' => 'fa-solid fa-triangle-exclamation'],
        ],
        'lab' => $common + [
            'tests' => ['label' => 'Lab Tests', 'href' => 'lab/tests.php', 'icon' => 'fa-solid fa-vials'],
            'reports' => ['label' => 'Reports', 'href' => 'lab/reports.php', 'icon' => 'fa-solid fa-file-medical'],
            'pending' => ['label' => 'Pending Tests', 'href' => 'lab/pending.php', 'icon' => 'fa-solid fa-hourglass-half'],
        ],
        default => $common + $admin,
    };
}
