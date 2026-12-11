<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<h2>Welcome to My CodeIgniter Website</h2>

<p>This is the home page. Browse the <a href="<?= base_url('news') ?>">News Archive</a> or <a href="<?= base_url('login') ?>">Log in</a> to manage articles.</p>
<?= $this->endSection() ?>
