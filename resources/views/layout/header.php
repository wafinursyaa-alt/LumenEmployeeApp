<?php use App\Support\Web; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo Web::e(isset($title) ? $title : 'CRUD Karyawan') ?></title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css">
</head>
<body>
<nav class="navbar navbar-dark bg-dark mb-4">
    <div class="container">
        <a class="navbar-brand" href="/employees">CRUD Karyawan</a>
        <?php if (Web::user()) { ?>
        <form method="POST" action="/logout" class="form-inline">
            <?php echo Web::csrf() ?>
            <span class="navbar-text mr-3">Login sebagai <b><?php echo Web::e(Web::user()) ?></b></span>
            <button type="submit" class="btn btn-outline-light btn-sm">Logout</button>
        </form>
        <?php } ?>
    </div>
</nav>
<div class="container">
<?php if ($msg = Web::flash('success')) { ?>
    <div class="alert alert-success"><?php echo Web::e($msg) ?></div>
<?php } ?>
<?php if ($msg = Web::flash('error')) { ?>
    <div class="alert alert-danger"><?php echo Web::e($msg) ?></div>
<?php } ?>
