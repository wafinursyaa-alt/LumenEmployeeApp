<?php use App\Support\Web; ?>
<?php if (!empty($error)) { ?>
    <div class="alert alert-danger"><?php echo Web::e($error) ?></div>
<?php } ?>

<form method="POST" action="<?php echo Web::e($action) ?>">
    <?php echo Web::csrf() ?>

    <div class="form-group">
        <label for="name">Nama</label>
        <input type="text" id="name" name="name"
               class="form-control <?php echo isset($errors['name']) ? 'is-invalid' : '' ?>"
               value="<?php echo Web::e($old['name']) ?>" required>
        <?php if (isset($errors['name'])) { ?><div class="invalid-feedback"><?php echo Web::e($errors['name']) ?></div><?php } ?>
    </div>

    <div class="form-group">
        <label for="salary">Gaji</label>
        <input type="text" id="salary" name="salary" inputmode="numeric"
               class="form-control <?php echo isset($errors['salary']) ? 'is-invalid' : '' ?>"
               value="<?php echo Web::e($old['salary']) ?>" required>
        <?php if (isset($errors['salary'])) { ?><div class="invalid-feedback"><?php echo Web::e($errors['salary']) ?></div><?php } ?>
    </div>

    <div class="form-group">
        <label for="age">Umur</label>
        <input type="text" id="age" name="age" inputmode="numeric"
               class="form-control <?php echo isset($errors['age']) ? 'is-invalid' : '' ?>"
               value="<?php echo Web::e($old['age']) ?>" required>
        <?php if (isset($errors['age'])) { ?><div class="invalid-feedback"><?php echo Web::e($errors['age']) ?></div><?php } ?>
    </div>

    <button type="submit" class="btn btn-primary"><?php echo Web::e($submitLabel) ?></button>
    <a href="/employees" class="btn btn-secondary">Batal</a>
</form>
