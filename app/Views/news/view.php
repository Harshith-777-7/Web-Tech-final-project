<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<h2><?= esc($news['title']) ?></h2>

<p>
    <small>
        By <?= esc($news['author_name'] ?? 'Staff') ?>
        <?php if (! empty($news['published_at'])): ?>
            | Published: <?= esc($news['published_at']) ?>
        <?php endif; ?>
    </small>
</p>

<?php if (! empty($news['image'])): ?>
    <p>
        <img src="<?= esc(base_url($news['image'])) ?>" alt="<?= esc($news['title'], 'attr') ?>" width="400">
    </p>
<?php endif; ?>

<p><?= nl2br(esc($news['body'])) ?></p>

<p><a href="<?= base_url('news') ?>">Back to News Archive</a></p>
<?= $this->endSection() ?>
