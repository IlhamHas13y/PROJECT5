<h2>Data Layanan</h2>

<a href="<?php echo URL; ?>/layanan/input" class="btn btn-primary mb-3">Tambah Layanan</a>

<table class="table table-bordered">
      <tr>
            <th>NO</th>
            <th>JENIS LAYANAN</th>
            <th>HARGA</th>
            <th>AKSI</th>
      </tr>

      <?php foreach ($data['rows'] as $row) { ?>
            <tr>
                  <td><?php echo $row['lay_id']; ?></td>
                  <td><?php echo $row['lay_jenis']; ?></td>
                  <td>Rp <?php echo number_format($row['lay_harga'], 0, ',', '.'); ?></td>
                  <td>
                        <a href="<?php echo URL; ?>/layanan/edit/<?php echo $row['lay_id']; ?>" class="btn btn-sm btn-warning">Edit</a>
                        <a href="<?php echo URL; ?>/layanan/delete/<?php echo $row['lay_id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Hapus data ini?')">Delete</a>
                  </td>
            </tr>
      <?php } ?>
</table>