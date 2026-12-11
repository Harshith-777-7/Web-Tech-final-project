<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?php if ($news_list !== []): ?>

    <?php foreach ($news_list as $news_item): ?>

        <h3><?= esc($news_item['title']) ?></h3>

        <p>
            <small>
                By <?= esc($news_item['author_name'] ?? 'Staff') ?>
                <?php if (! empty($news_item['published_at'])): ?>
                    | Published: <?= esc($news_item['published_at']) ?>
                <?php endif; ?>
            </small>
        </p>

        <?php if (! empty($news_item['image'])): ?>
            <p>
                <img src="<?= esc(base_url($news_item['image'])) ?>" alt="<?= esc($news_item['title'], 'attr') ?>" width="240">
            </p>
        <?php endif; ?>

        <div class="main">
            <?= nl2br(esc($news_item['body'])) ?>
        </div>

        <p>
            <a href="<?= base_url('news/' . esc($news_item['slug'], 'url')) ?>">View article</a>
        </p>

        <hr>

    <?php endforeach; ?>

    <?= $pager->links('default', 'plain') ?>

<?php else: ?>

    <h3>No News</h3>
    <p>Unable to find any published news for you.</p>

<?php endif; ?>
<?= $this->endSection() ?>
