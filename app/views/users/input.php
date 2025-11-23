<h2>Input User</h2>

<form action="<?php echo URL; ?>/users/simpan" method="post">
    <div class="mb-3">
        <label>USERNAME</label>
        <input type="text" name="user_name" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>PASSWORD</label>
        <input type="password" name="user_password" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>NAMA LENGKAP</label>
        <input type="text" name="user_namalengkap" class="form-control" required>
    </div>
    <input type="submit" name="btn_simpan" value="SIMPAN" class="btn btn-primary">
</form>