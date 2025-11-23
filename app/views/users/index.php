<h2>Data Pengguna</h2>

<a href="<?php echo URL; ?>/users/input" class="btn btn-primary mb-3">Tambah User</a>

<table class="table table-bordered">
      <tr>
            <th>NO</th>
            <th>USERNAME</th>
            <th>NAMA LENGKAP</th>
            <th>STATUS</th>
            <th>AKSI</th>
      </tr>

      <?php foreach ($data['rows'] as $row) { ?>
            <tr>
                  <td><?php echo $row['user_id']; ?></td>
                  <td><?php echo $row['user_name']; ?></td>
                  <td><?php echo $row['user_namalengkap']; ?></td>
                  <td><?php echo ($row['user_aktif'] == 1) ? 'Aktif' : 'Non-Aktif'; ?></td>
                  <td>
                        <a href="<?php echo URL; ?>/users/edit/<?php echo $row['user_id']; ?>" class="btn btn-sm btn-warning">Edit</a>
                        <a href="<?php echo URL; ?>/users/delete/<?php echo $row['user_id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Hapus user ini?')">Delete</a>
                  </td>
            </tr>
      <?php } ?>
</table>