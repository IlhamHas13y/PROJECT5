<h2>Input Transaksi</h2>

<form action="<?php echo URL; ?>/transaksi/simpan" method="post">
    <div class="mb-3">
        <label>PELANGGAN</label>
        <select name="trans_id_pelanggan" class="form-control" required>
            <option value="">-- Pilih Pelanggan --</option>
            <?php foreach ($data['opt_pelanggan'] as $pel) { ?>
                <option value="<?php echo $pel['pel_id']; ?>"><?php echo $pel['pel_nama']; ?></option>
            <?php } ?>
        </select>
    </div>

    <div class="mb-3">
        <label>LAYANAN</label>
        <select name="trans_id_layanan" class="form-control" required>
            <option value="">-- Pilih Layanan --</option>
            <?php foreach ($data['opt_layanan'] as $lay) { ?>
                <option value="<?php echo $lay['lay_id']; ?>"><?php echo $lay['lay_jenis']; ?> - Rp <?php echo $lay['lay_harga']; ?>/kg</option>
            <?php } ?>
        </select>
    </div>

    <div class="row">
        <div class="col">
            <label>TGL MASUK</label>
            <input type="date" name="trans_tgl_masuk" class="form-control" value="<?php echo date('Y-m-d'); ?>" required>
        </div>
        <div class="col">
            <label>TGL SELESAI (Estimasi)</label>
            <input type="date" name="trans_tgl_selesai" class="form-control" required>
        </div>
    </div>

    <div class="mb-3 mt-3">
        <label>BERAT (KG)</label>
        <input type="number" name="trans_berat" class="form-control" required placeholder="Contoh: 5">
    </div>

    <input type="submit" name="btn_simpan" value="SIMPAN TRANSAKSI" class="btn btn-primary">
</form>