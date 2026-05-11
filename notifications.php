<?php
require_once __DIR__ . '/includes/layout.php';
require_login();
$role = current_user()['role'];
$stmt = db()->prepare("SELECT * FROM notices WHERE audience IN ('all', ?) ORDER BY id DESC");
$stmt->execute([$role]);
$notices = $stmt->fetchAll();
hms_header('Notifications', 'notifications');
?>
<div class="glass-card p-3">
    <?php foreach ($notices as $notice): ?>
        <article class="searchable-row py-3 border-bottom border-info-subtle"><h2 class="h5"><?= e($notice['title']) ?></h2><p class="text-secondary mb-1"><?= e($notice['message']) ?></p><small><?= e($notice['created_at']) ?></small></article>
    <?php endforeach; ?>
</div>
<?php hms_footer(); ?>

