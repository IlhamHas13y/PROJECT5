<h2>Input Pelanggan</h2>

<form action="<?php echo URL; ?>/pelanggan/simpan" method="post">
    <table class="table">
        <tr>
            <td>NAMA</td>
            <td><input type="text" name="pel_nama" class="form-control" required></td>
        </tr>
        <tr>
            <td>ALAMAT</td>
            <td><textarea name="pel_alamat" class="form-control" cols="30" rows="5" required></textarea></td>
        </tr>
        <tr>
            <td>NO HP</td>
            <td><input type="text" name="pel_hp" class="form-control" required></td>
        </tr>
        <tr>
            <td></td>
            <td><input type="submit" name="btn_simpan" value="SIMPAN" class="btn btn-primary"></td>
        </tr>
    </table>
</form>