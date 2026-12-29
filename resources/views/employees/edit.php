<?php $title = 'Edit Data'; include __DIR__ . '/../layout/header.php'; ?>

<h2 class="mb-3">Edit Data</h2>

<?php
$action      = '/employees/' . (int) $id . '/update';
$submitLabel = 'Simpan Perubahan';
include __DIR__ . '/_form.php';
?>

<?php include __DIR__ . '/../layout/footer.php'; ?>
