<?php

namespace App\Models;

use App\Core\Model;

class Layanan extends Model
{
      public function tampil()
      {
            $sql = "SELECT * FROM tb_layanan ORDER BY lay_id DESC";
            $stmt = $this->db->prepare($sql);
            $stmt->execute();

            return $this->selects($stmt);
      }

      public function simpan(array $data)
      {
            $sql = "INSERT INTO tb_layanan (lay_jenis, lay_harga) VALUES (:lay_jenis, :lay_harga)";
            $stmt = $this->db->prepare($sql);
            $stmt->bindParam(":lay_jenis", $data['lay_jenis']);
            $stmt->bindParam(":lay_harga", $data['lay_harga']);
            $stmt->execute();
      }

      public function edit($id)
      {
            $sql = "SELECT * FROM tb_layanan WHERE lay_id=:lay_id";
            $stmt = $this->db->prepare($sql);
            $stmt->bindParam(":lay_id", $id);
            $stmt->execute();

            return $this->select($stmt);
      }

      public function update(array $data)
      {
            $sql = "UPDATE tb_layanan SET lay_jenis=:lay_jenis, lay_harga=:lay_harga WHERE lay_id=:lay_id";
            $stmt = $this->db->prepare($sql);
            $stmt->bindParam(":lay_jenis", $data['lay_jenis']);
            $stmt->bindParam(":lay_harga", $data['lay_harga']);
            $stmt->bindParam(":lay_id", $data['lay_id']);
            $stmt->execute();
      }

      public function delete($id)
      {
            $sql = "DELETE FROM tb_layanan WHERE lay_id=:lay_id";
            $stmt = $this->db->prepare($sql);
            $stmt->bindParam(":lay_id", $id);
            $stmt->execute();
      }
}