<?php use App\Support\Web; ?>
<?php $title = 'Detail Data'; include __DIR__ . '/../layout/header.php'; ?>

<h2 class="mb-3">Detail Data</h2>

<table class="table table-bordered" style="max-width: 600px;">
    <tbody>
        <tr><th style="width:30%">ID</th><td><?php echo (int) $row['id'] ?></td></tr>
        <tr><th>Nama</th><td><?php echo Web::e($row['name']) ?></td></tr>
        <tr><th>Gaji</th><td><?php echo Web::e(number_format((float) $row['salary'], 0, ',', '.')) ?></td></tr>
        <tr><th>Umur</th><td><?php echo Web::e($row['age']) ?></td></tr>
    </tbody>
</table>

<a href="/employees" class="btn btn-secondary">&larr; Kembali</a>
<a href="/employees/<?php echo (int) $row['id'] ?>/edit" class="btn btn-warning">Edit</a>

<?php include __DIR__ . '/../layout/footer.php'; ?>
