<h2>Edit User</h2>

<form action="<?php echo URL; ?>/users/update" method="post">
    <input type="hidden" name="user_id" value="<?php echo $data['row']['user_id']; ?>">
    
    <div class="mb-3">
        <label>USERNAME</label>
        <input type="text" name="user_name" class="form-control" value="<?php echo $data['row']['user_name']; ?>" required>
    </div>
    <div class="mb-3">
        <label>PASSWORD (Kosongkan jika tidak ingin mengubah)</label>
        <input type="password" name="user_password" class="form-control">
    </div>
    <div class="mb-3">
        <label>NAMA LENGKAP</label>
        <input type="text" name="user_namalengkap" class="form-control" value="<?php echo $data['row']['user_namalengkap']; ?>" required>
    </div>
    <input type="submit" name="btn_update" value="UPDATE" class="btn btn-primary">
</form>