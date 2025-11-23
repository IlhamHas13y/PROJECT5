<h2>Input Layanan</h2>

<form action="<?php echo URL; ?>/layanan/simpan" method="post">
    <div class="mb-3">
        <label>JENIS LAYANAN</label>
        <input type="text" name="lay_jenis" class="form-control" required placeholder="Contoh: Cuci Komplit, Setrika Saja">
    </div>
    <div class="mb-3">
        <label>HARGA (Rp)</label>
        <input type="number" name="lay_harga" class="form-control" required>
    </div>
    <input type="submit" name="btn_simpan" value="SIMPAN" class="btn btn-primary">
</form>