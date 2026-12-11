<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?php
$isEdit          = is_array($news);
$role            = $user['role'] ?? 'author';
$isEditorOrAdmin = in_array($role, ['admin', 'editor'], true);
$selectedStatus  = old('status', $news['status'] ?? 'draft');
?>

<?= validation_list_errors() ?>

<form action="<?= esc($action) ?>" method="post" enctype="multipart/form-data">
    <?= csrf_field() ?>

    <p>
        <label for="title">Title:</label><br>
        <input type="text" id="title" name="title" size="60" value="<?= esc(old('title', $news['title'] ?? ''), 'attr') ?>" required>
    </p>

    <p>
        <label for="body">Body:</label><br>
        <textarea id="body" name="body" rows="8" cols="60" required><?= esc(old('body', $news['body'] ?? '')) ?></textarea>
    </p>

    <p>
        <label for="image">Image (optional, JPG/PNG/WebP, max 2MB):</label><br>
        <input type="file" id="image" name="image" accept="image/jpeg,image/png,image/webp">
    </p>

    <?php if ($isEdit && ! empty($news['image'])): ?>
        <p>
            Current image:<br>
            <img src="<?= esc(base_url($news['image'])) ?>" alt="<?= esc($news['title'], 'attr') ?>" width="200"><br>
            <label>
                <input type="checkbox" name="remove_image" value="1"> Remove current image
            </label>
        </p>
    <?php endif; ?>

    <p>
        <label for="status">Workflow Status:</label><br>
        <select id="status" name="status">
            <?php if ($isEditorOrAdmin): ?>
                <?php foreach (['draft', 'pending_review', 'published', 'archived'] as $statusOption): ?>
                    <option value="<?= esc($statusOption, 'attr') ?>" <?= $selectedStatus === $statusOption ? 'selected' : '' ?>>
                        <?= esc($statusOption) ?>
                    </option>
                <?php endforeach; ?>
            <?php else: ?>
                <?php foreach (['draft', 'pending_review'] as $statusOption): ?>
                    <option value="<?= esc($statusOption, 'attr') ?>" <?= $selectedStatus === $statusOption ? 'selected' : '' ?>>
                        <?= esc($statusOption) ?>
                    </option>
                <?php endforeach; ?>
            <?php endif; ?>
        </select>
    </p>

    <p>
        <button type="submit"><?= $isEdit ? 'Update News Item' : 'Create News Item' ?></button>
        <a href="<?= base_url('admin/news') ?>">Cancel</a>
    </p>
</form>
<?= $this->endSection() ?>
