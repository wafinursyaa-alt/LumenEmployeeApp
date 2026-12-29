<?php use App\Support\Web; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo Web::e(isset($title) ? $title : 'CRUD Karyawan') ?></title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css">
    <style>
        body {
            background-color: #f4f7f6;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: #2d3748;
        }
        /* Ubah warna Navbar atas */
        .navbar.bg-dark {
            background: linear-gradient(135deg, #1e3a8a, #2563eb) !important;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
        .navbar-brand {
            font-weight: 700;
            letter-spacing: 0.5px;
        }
        /* Percantik Tabel */
        .table {
            background-color: #ffffff;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        }
        .table thead th {
            background-color: #1e3a8a !important;
            color: #ffffff !important;
            border: none;
        }
        /* Tombol lebih membulat */
        .btn {
            border-radius: 6px;
            font-weight: 500;
        }
    </style>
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
