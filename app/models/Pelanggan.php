<?php

namespace App\Models;

use App\Core\Model;

class Pelanggan extends Model
{

      public function tampil()
      {
            // Ubah ke tabel pelanggan
            $sql = "SELECT * FROM tb_pelanggan ORDER BY pel_id DESC";
            $stmt = $this->db->prepare($sql);
            $stmt->execute();

            return $this->selects($stmt);
      }

      public function simpan(array $data)
      {
            // Sesuaikan kolom dengan database Anda
            $sql = "INSERT INTO tb_pelanggan (pel_nama, pel_alamat, pel_hp) VALUES (:pel_nama, :pel_alamat, :pel_hp)";
            $stmt = $this->db->prepare($sql);
            $stmt->bindParam(":pel_nama", $data['pel_nama']);
            $stmt->bindParam(":pel_alamat", $data['pel_alamat']);
            $stmt->bindParam(":pel_hp", $data['pel_hp']);
            $stmt->execute();
      }

      public function edit($id)
      {
            // Cari berdasarkan pel_id
            $sql = "SELECT * FROM tb_pelanggan WHERE pel_id=:pel_id";
            $stmt = $this->db->prepare($sql);
            $stmt->bindParam(":pel_id", $id);
            $stmt->execute();

            return $this->select($stmt);
      }

      public function update(array $data)
      {
            $sql = "UPDATE tb_pelanggan SET pel_nama=:pel_nama, pel_alamat=:pel_alamat, pel_hp=:pel_hp WHERE pel_id=:pel_id";
            $stmt = $this->db->prepare($sql);
            $stmt->bindParam(":pel_nama", $data['pel_nama']);
            $stmt->bindParam(":pel_alamat", $data['pel_alamat']);
            $stmt->bindParam(":pel_hp", $data['pel_hp']);
            $stmt->bindParam(":pel_id", $data['pel_id']);
            $stmt->execute();
      }

      // Tambahan fungsi Hapus (Delete)
      public function delete($id)
      {
            $sql = "DELETE FROM tb_pelanggan WHERE pel_id=:pel_id";
            $stmt = $this->db->prepare($sql);
            $stmt->bindParam(":pel_id", $id);
            $stmt->execute();
      }
}