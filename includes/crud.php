<?php
declare(strict_types=1);

require_once __DIR__ . '/layout.php';

function handle_crud(array $config): void
{
    require_login($config['role'] ?? null);

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        verify_csrf();
        $action = post('action');
        $table = $config['table'];
        $fields = array_keys($config['fields']);

        try {
            if ($action === 'delete') {
                db()->prepare("DELETE FROM {$table} WHERE id = ?")->execute([(int) post('id')]);
                activity('Deleted ' . $config['singular']);
                flash('success', $config['singular'] . ' deleted.');
            } else {
                $data = [];
                foreach ($fields as $field) {
                    $data[$field] = trim((string) post($field));
                }

                if (!empty($config['file_field']) && isset($_FILES[$config['file_field']])) {
                    $uploaded = upload_file($_FILES[$config['file_field']], $config['upload_dir'] ?? 'profiles');
                    if ($uploaded) {
                        $data[$config['file_field']] = $uploaded;
                    }
                }

                if ($action === 'update') {
                    $sets = implode(', ', array_map(fn ($field) => "{$field} = ?", array_keys($data)));
                    db()->prepare("UPDATE {$table} SET {$sets} WHERE id = ?")
                        ->execute([...array_values($data), (int) post('id')]);
                    activity('Updated ' . $config['singular']);
                    flash('success', $config['singular'] . ' updated.');
                } else {
                    if (!empty($config['default_password_field'])) {
                        $data['password'] = password_hash($config['default_password'] ?? 'Password@123', PASSWORD_DEFAULT);
                    }
                    $columns = implode(', ', array_keys($data));
                    $marks = implode(', ', array_fill(0, count($data), '?'));
                    db()->prepare("INSERT INTO {$table} ({$columns}) VALUES ({$marks})")->execute(array_values($data));
                    activity('Created ' . $config['singular']);
                    flash('success', $config['singular'] . ' created.');
                }
            }
        } catch (Throwable $e) {
            flash('error', $e->getMessage());
        }

        redirect($config['redirect']);
    }
}

function render_crud_page(array $config): void
{
    handle_crud($config);
    $rows = db()->query($config['query'] ?? ('SELECT * FROM ' . $config['table'] . ' ORDER BY id DESC'))->fetchAll();
    hms_header($config['title'], $config['active']);
    ?>
    <div class="module-toolbar" data-aos="fade-up">
        <div>
            <h2><?= e($config['title']) ?></h2>
            <p><?= e($config['subtitle'] ?? 'Manage live hospital records with secure CRUD workflows.') ?></p>
        </div>
        <button class="btn neon-btn" data-bs-toggle="modal" data-bs-target="#createModal"><i class="fa-solid fa-plus"></i> Add <?= e($config['singular']) ?></button>
    </div>

    <div class="glass-card p-3" data-aos="fade-up" data-aos-delay="100">
        <div class="table-responsive">
            <table class="table table-dark table-hover align-middle data-table">
                <thead><tr>
                    <?php foreach ($config['columns'] as $label): ?><th><?= e($label) ?></th><?php endforeach; ?>
                    <th class="text-end">Actions</th>
                </tr></thead>
                <tbody>
                <?php foreach ($rows as $row): ?>
                    <tr class="searchable-row">
                        <?php foreach (array_keys($config['columns']) as $field): ?>
                            <td><?= e((string) ($row[$field] ?? '')) ?></td>
                        <?php endforeach; ?>
                        <td class="text-end">
                            <button class="btn btn-sm btn-outline-info edit-row" data-row='<?= e(json_encode($row, JSON_HEX_APOS | JSON_HEX_TAG)) ?>'><i class="fa-solid fa-pen"></i></button>
                            <form method="post" class="d-inline" onsubmit="return confirm('Delete this record?')">
                                <?= csrf_field() ?>
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="id" value="<?= (int) $row['id'] ?>">
                                <button class="btn btn-sm btn-outline-danger"><i class="fa-solid fa-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <?php crud_modal('createModal', $config, 'create'); ?>
    <?php crud_modal('editModal', $config, 'update'); ?>
    <?php hms_footer();
}

function crud_modal(string $id, array $config, string $action): void
{
    $isEdit = $action === 'update';
    ?>
    <div class="modal fade" id="<?= e($id) ?>" tabindex="-1">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <form class="modal-content neon-modal" method="post" enctype="multipart/form-data">
                <?= csrf_field() ?>
                <input type="hidden" name="action" value="<?= e($action) ?>">
                <?php if ($isEdit): ?><input type="hidden" name="id" data-fill="id"><?php endif; ?>
                <div class="modal-header">
                    <h5 class="modal-title"><?= $isEdit ? 'Edit' : 'Add' ?> <?= e($config['singular']) ?></h5>
                    <button class="btn-close btn-close-white" data-bs-dismiss="modal" type="button"></button>
                </div>
                <div class="modal-body row g-3">
                    <?php foreach ($config['fields'] as $field => $meta): ?>
                        <div class="col-md-<?= (int) ($meta['cols'] ?? 6) ?>">
                            <label class="form-label"><?= e($meta['label']) ?></label>
                            <?php if (($meta['type'] ?? 'text') === 'select'): ?>
                                <select class="form-select" name="<?= e($field) ?>" data-fill="<?= e($field) ?>" <?= !empty($meta['required']) ? 'required' : '' ?>>
                                    <?php foreach ($meta['options'] as $value => $label): ?>
                                        <option value="<?= e((string) $value) ?>"><?= e((string) $label) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            <?php elseif (($meta['type'] ?? 'text') === 'textarea'): ?>
                                <textarea class="form-control" name="<?= e($field) ?>" data-fill="<?= e($field) ?>" rows="3"></textarea>
                            <?php else: ?>
                                <input class="form-control" type="<?= e($meta['type'] ?? 'text') ?>" name="<?= e($field) ?>" data-fill="<?= e($field) ?>" <?= !empty($meta['required']) ? 'required' : '' ?>>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                    <?php if (!empty($config['file_field'])): ?>
                        <div class="col-md-6">
                            <label class="form-label">Upload File</label>
                            <input class="form-control" type="file" name="<?= e($config['file_field']) ?>">
                        </div>
                    <?php endif; ?>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-outline-light" data-bs-dismiss="modal" type="button">Cancel</button>
                    <button class="btn neon-btn" type="submit">Save</button>
                </div>
            </form>
        </div>
    </div>
    <?php
}

