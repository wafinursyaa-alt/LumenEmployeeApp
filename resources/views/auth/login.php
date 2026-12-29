<?php use App\Support\Web; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css">
</head>
<body class="bg-light">
<div class="container" style="max-width: 420px; margin-top: 90px;">
    <div class="card shadow-sm">
        <div class="card-body">
            <h3 class="card-title text-center mb-4">Login</h3>

            <?php if (!empty($logout)) { ?>
                <div class="alert alert-info">Anda sudah logout.</div>
            <?php } ?>
            <?php if (!empty($error)) { ?>
                <div class="alert alert-danger"><?php echo Web::e($error) ?></div>
            <?php } ?>

            <form method="POST" action="/login">
                <?php echo Web::csrf() ?>
                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" class="form-control" id="username" name="username"
                           value="<?php echo Web::e($old) ?>" required autofocus>
                </div>
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" class="form-control" id="password" name="password" required>
                </div>
                <button type="submit" class="btn btn-primary btn-block">Login</button>
            </form>
        </div>
    </div>
</div>
</body>
</html>
