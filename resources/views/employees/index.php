<?php use App\Support\Web; ?>
<?php $title = 'Daftar Karyawan'; include __DIR__ . '/../layout/header.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="mb-0">Daftar Karyawan</h2>
    <a href="/employees/create" class="btn btn-primary">+ Tambah Data</a>
</div>

<?php if (!empty($error)) { ?>
    <div class="alert alert-danger"><?php echo Web::e($error) ?></div>
<?php } ?>

<?php if ($driver === 'restapiexample') { ?>
    <div class="alert alert-info small">
        Sumber data: Dummy API (dummy.restapiexample.com). API ini tidak menyimpan perubahan,
        jadi data yang ditambah, diubah, atau dihapus tidak berubah di daftar ini.
    </div>
<?php } else { ?>
    <div class="alert alert-secondary small">Sumber data: penyimpanan lokal (file JSON).</div>
<?php } ?>

<table class="table table-striped table-bordered">
    <thead class="thead-dark">
        <tr>
            <th style="width:60px">No</th>
            <th>Nama</th>
            <th>Gaji</th>
            <th>Umur</th>
            <th style="width:230px">Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($rows as $i => $row) { ?>
        <tr>
            <td><?php echo $i + 1 ?></td>
            <td><?php echo Web::e($row['name']) ?></td>
            <td><?php echo Web::e(number_format((float) $row['salary'], 0, ',', '.')) ?></td>
            <td><?php echo Web::e($row['age']) ?></td>
            <td>
                <a href="/employees/<?php echo (int) $row['id'] ?>" class="btn btn-info btn-sm">View</a>
                <a href="/employees/<?php echo (int) $row['id'] ?>/edit" class="btn btn-warning btn-sm">Edit</a>
                <form method="POST" action="/employees/<?php echo (int) $row['id'] ?>/delete" class="d-inline"
                      onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini?');">
                    <?php echo Web::csrf() ?>
                    <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                </form>
            </td>
        </tr>
        <?php } ?>
        <?php if (count($rows) === 0) { ?>
        <tr><td colspan="5" class="text-center">Belum ada data.</td></tr>
        <?php } ?>
    </tbody>
</table>

<?php include __DIR__ . '/../layout/footer.php'; ?>
