<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?php
$role             = $user['role'] ?? '';
$isEditorOrAdmin  = in_array($role, ['admin', 'editor'], true);
?>

<p>
    <a href="<?= base_url('admin/news/new') ?>">+ Create News Item</a>
</p>

<p>
    Filter by status:
    <a href="<?= base_url('admin/news') ?>">All</a> |
    <a href="<?= base_url('admin/news?status=draft') ?>">Draft</a> |
    <a href="<?= base_url('admin/news?status=pending_review') ?>">Pending Review</a> |
    <a href="<?= base_url('admin/news?status=published') ?>">Published</a> |
    <a href="<?= base_url('admin/news?status=archived') ?>">Archived</a>
    <?php if ($current_status !== null): ?>
        (Current: <strong><?= esc($current_status) ?></strong>)
    <?php endif; ?>
</p>

<?php if ($news_list !== []): ?>
    <table border="1" cellpadding="6" cellspacing="0">
        <thead>
            <tr>
                <th>ID</th>
                <th>Title</th>
                <th>Image</th>
                <th>Status</th>
                <th>Author</th>
                <th>Published At</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($news_list as $item): ?>
                <?php
                $isOwner   = (int) ($item['author_id'] ?? 0) === (int) ($user['id'] ?? -1);
                $canEdit   = $isEditorOrAdmin || ($role === 'author' && $isOwner && in_array($item['status'], ['draft', 'pending_review'], true));
                $canSubmit = $item['status'] === 'draft' && ($isEditorOrAdmin || ($role === 'author' && $isOwner));
                ?>
                <tr>
                    <td><?= esc((string) $item['id']) ?></td>
                    <td>
                        <?= esc($item['title']) ?>
                        <?php if ($item['status'] === 'published'): ?>
                            (<a href="<?= base_url('news/' . esc($item['slug'], 'url')) ?>">View</a>)
                        <?php endif; ?>
                    </td>
                    <td>
                        <?php if (! empty($item['image'])): ?>
                            <img src="<?= esc(base_url($item['image'])) ?>" alt="<?= esc($item['title'], 'attr') ?>" width="80">
                        <?php else: ?>
                            None
                        <?php endif; ?>
                    </td>
                    <td><?= esc($item['status']) ?></td>
                    <td><?= esc($item['author_name'] ?? 'N/A') ?></td>
                    <td><?= esc($item['published_at'] ?? '-') ?></td>
                    <td>
                        <?php if ($canEdit): ?>
                            <a href="<?= base_url('admin/news/' . $item['id'] . '/edit') ?>">Edit</a>
                        <?php endif; ?>

                        <?php if ($canSubmit): ?>
                            <form action="<?= base_url('admin/news/' . $item['id'] . '/submit') ?>" method="post">
                                <?= csrf_field() ?>
                                <button type="submit">Submit for Review</button>
                            </form>
                        <?php endif; ?>

                        <?php if ($isEditorOrAdmin && $item['status'] !== 'published'): ?>
                            <form action="<?= base_url('admin/news/' . $item['id'] . '/publish') ?>" method="post">
                                <?= csrf_field() ?>
                                <button type="submit">Publish</button>
                            </form>
                        <?php endif; ?>

                        <?php if ($isEditorOrAdmin && $item['status'] === 'pending_review'): ?>
                            <form action="<?= base_url('admin/news/' . $item['id'] . '/reject') ?>" method="post">
                                <?= csrf_field() ?>
                                <button type="submit">Return to Draft</button>
                            </form>
                        <?php endif; ?>

                        <?php if ($isEditorOrAdmin && $item['status'] === 'published'): ?>
                            <form action="<?= base_url('admin/news/' . $item['id'] . '/archive') ?>" method="post">
                                <?= csrf_field() ?>
                                <button type="submit">Archive</button>
                            </form>
                        <?php endif; ?>

                        <?php if ($isEditorOrAdmin): ?>
                            <form action="<?= base_url('admin/news/' . $item['id'] . '/delete') ?>" method="post" onsubmit="return confirm('Delete this news item?');">
                                <?= csrf_field() ?>
                                <button type="submit">Delete</button>
                            </form>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <?= $pager->links('default', 'plain') ?>
<?php else: ?>
    <p>No news items found.</p>
<?php endif; ?>
<?= $this->endSection() ?>
