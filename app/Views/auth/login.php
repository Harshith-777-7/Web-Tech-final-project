<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?= validation_list_errors() ?>

<form action="<?= base_url('login') ?>" method="post">
    <?= csrf_field() ?>

    <p>
        <label for="email">Email:</label><br>
        <input type="email" id="email" name="email" value="<?= set_value('email') ?>" required>
    </p>

    <p>
        <label for="password">Password:</label><br>
        <input type="password" id="password" name="password" required>
    </p>

    <p>
        <button type="submit">Login</button>
    </p>
</form>
<?= $this->endSection() ?>
