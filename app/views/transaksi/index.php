<h2>Transaksi Laundry</h2>

<a href="<?php echo URL; ?>/transaksi/input" class="btn btn-primary mb-3">Tambah Transaksi</a>

<table class="table table-bordered">
      <tr>
            <th>NO</th>
            <th>TANGGAL</th>
            <th>PELANGGAN</th>
            <th>LAYANAN</th>
            <th>BERAT (KG)</th>
            <th>TOTAL</th>
            <th>AKSI</th>
      </tr>

      <?php foreach ($data['rows'] as $row) { ?>
            <tr>
                  <td><?php echo $row['trans_id']; ?></td>
                  <td><?php echo $row['trans_tgl_masuk']; ?></td>
                  <td><?php echo $row['pel_nama']; ?></td> <td><?php echo $row['lay_jenis']; ?></td> <td><?php echo $row['trans_berat']; ?></td>
                  <td>Rp <?php echo number_format($row['trans_total'], 0, ',', '.'); ?></td>
                  <td>
                        <a href="<?php echo URL; ?>/transaksi/edit/<?php echo $row['trans_id']; ?>" class="btn btn-sm btn-warning">Edit</a>
                        <a href="<?php echo URL; ?>/transaksi/delete/<?php echo $row['trans_id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Hapus transaksi ini?')">Delete</a>
                  </td>
            </tr>
      <?php } ?>
</table>