<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?= esc($title ?? 'News App') ?> - CodeIgniter 4 News</title>
</head>
<body>

    <?php $sessionUser = session()->get('user'); ?>

    <nav>
        <a href="<?= base_url('/') ?>">Home</a> |
        <a href="<?= base_url('about') ?>">About</a> |
        <a href="<?= base_url('news') ?>">News</a>
        <?php if (is_array($sessionUser) && in_array($sessionUser['role'] ?? '', ['admin', 'editor', 'author'], true)): ?>
            | <a href="<?= base_url('admin/news') ?>">Admin News</a>
        <?php endif; ?>
        |
        <?php if (is_array($sessionUser)): ?>
            Logged in as <strong><?= esc($sessionUser['name']) ?></strong> (<?= esc($sessionUser['role']) ?>)
            <form action="<?= base_url('logout') ?>" method="post">
                <?= csrf_field() ?>
                <button type="submit">Logout</button>
            </form>
        <?php else: ?>
            <a href="<?= base_url('login') ?>">Login</a>
        <?php endif; ?>
    </nav>

    <hr>

    <h1><?= esc($title ?? 'News App') ?></h1>

    <?php if (session()->getFlashdata('success')): ?>
        <p><strong>Notice:</strong> <?= esc(session()->getFlashdata('success')) ?></p>
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')): ?>
        <p><strong>Error:</strong> <?= esc(session()->getFlashdata('error')) ?></p>
    <?php endif; ?>

    <?= $this->renderSection('content') ?>

    <hr>
    <footer>
        <em>&copy; 2026 CodeIgniter 4 News App</em>
    </footer>

</body>
</html>
