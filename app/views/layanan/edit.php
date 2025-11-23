<h2>Edit Layanan</h2>

<form action="<?php echo URL; ?>/layanan/update" method="post">
    <input type="hidden" name="lay_id" value="<?php echo $data['row']['lay_id']; ?>">
    
    <div class="mb-3">
        <label>JENIS LAYANAN</label>
        <input type="text" name="lay_jenis" class="form-control" value="<?php echo $data['row']['lay_jenis']; ?>" required>
    </div>
    <div class="mb-3">
        <label>HARGA (Rp)</label>
        <input type="number" name="lay_harga" class="form-control" value="<?php echo $data['row']['lay_harga']; ?>" required>
    </div>
    <input type="submit" name="btn_update" value="UPDATE" class="btn btn-primary">
</form>