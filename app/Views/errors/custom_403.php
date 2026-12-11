<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<p><?= esc($message ?? 'You do not have permission to access this resource.') ?></p>
<p><a href="<?= base_url('news') ?>">Go to News Archive</a></p>
<?= $this->endSection() ?>
