<?= $this->extend('main_layout') ?>

<?= $this->section('content') ?>

<h2>Feedback Form</h2>

<?php if (session()->getFlashdata('success')): ?>
    <p class="success"><?= session()->getFlashdata('success') ?></p>
<?php endif; ?>

<?php if (isset($validation)): ?>
    <div class="error">
        <?= $validation->listErrors() ?>
    </div>
<?php endif; ?>

<form action="<?= base_url('feedback/submit') ?>" method="post">
    
    <?= csrf_field() ?>

    <label>Name:</label><br>
    <input type="text" name="name" value="<?= old('name') ?>"><br><br>

    <label>Message:</label><br>
    <textarea name="message"><?= old('message') ?></textarea><br><br>

    <button type="submit">Submit</button>
</form>

<?= $this->endSection() ?>