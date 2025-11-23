<h2>Edit Transaksi</h2>

<form action="<?php echo URL; ?>/transaksi/update" method="post">
    <input type="hidden" name="trans_id" value="<?php echo $data['row']['trans_id']; ?>">

    <div class="mb-3">
        <label>PELANGGAN</label>
        <select name="trans_id_pelanggan" class="form-control" required>
            <?php foreach ($data['opt_pelanggan'] as $pel) { ?>
                <option value="<?php echo $pel['pel_id']; ?>" <?php echo ($pel['pel_id'] == $data['row']['trans_id_pelanggan']) ? 'selected' : ''; ?>>
                    <?php echo $pel['pel_nama']; ?>
                </option>
            <?php } ?>
        </select>
    </div>

    <div class="mb-3">
        <label>LAYANAN</label>
        <select name="trans_id_layanan" class="form-control" required>
            <?php foreach ($data['opt_layanan'] as $lay) { ?>
                <option value="<?php echo $lay['lay_id']; ?>" <?php echo ($lay['lay_id'] == $data['row']['trans_id_layanan']) ? 'selected' : ''; ?>>
                    <?php echo $lay['lay_jenis']; ?>
                </option>
            <?php } ?>
        </select>
    </div>

    <div class="row">
        <div class="col">
            <label>TGL MASUK</label>
            <input type="date" name="trans_tgl_masuk" class="form-control" value="<?php echo $data['row']['trans_tgl_masuk']; ?>" required>
        </div>
        <div class="col">
            <label>TGL SELESAI</label>
            <input type="date" name="trans_tgl_selesai" class="form-control" value="<?php echo $data['row']['trans_tgl_selesai']; ?>" required>
        </div>
    </div>

    <div class="mb-3 mt-3">
        <label>BERAT (KG)</label>
        <input type="number" name="trans_berat" class="form-control" value="<?php echo $data['row']['trans_berat']; ?>" required>
    </div>

    <input type="submit" name="btn_update" value="UPDATE TRANSAKSI" class="btn btn-primary">
</form>