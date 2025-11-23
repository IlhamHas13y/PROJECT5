<?php

// Update November 2024

namespace App\Models;

use App\Core\Model;

class Kategori extends Model
{

      public function tampil()
      {
            $sql = "SELECT * FROM tb_kategori";
            $stmt = $this->db->prepare($sql);
            $stmt->execute();

            return $this->selects($stmt);
      }

      public function simpan(array $data)
      {
            $kat_nama = $data['kat_nama'] ?? null;
            $kat_keterangan = $data['kat_keterangan'] ?? null;

            $sql = "INSERT INTO tb_kategori SET kat_nama=:kat_nama, kat_keterangan=:kat_keterangan";
            $stmt = $this->db->prepare($sql);
            $stmt->bindParam(":kat_nama", $kat_nama);
            $stmt->bindParam(":kat_keterangan", $kat_keterangan);
            $stmt->execute();
      }

      public function edit($id)
      {
            $query = "SELECT * FROM tb_kategori WHERE kat_id=:kat_id";
            $stmt = $this->db->prepare($query);
            $stmt->bindParam(":kat_id", $id);
            $stmt->execute();

            return $this->select($stmt);
      }

      public function update(array $data)
      {
            $kat_nama = $data['kat_nama'] ?? null;
            $kat_keterangan = $data['kat_keterangan'] ?? null;
            $kat_id = $data['kat_id'] ?? null;

            $sql = "UPDATE tb_kategori SET kat_nama=:kat_nama, kat_keterangan=:kat_keterangan WHERE kat_id=:kat_id";
            $stmt = $this->db->prepare($sql);
            $stmt->bindParam(":kat_nama", $kat_nama);
            $stmt->bindParam(":kat_keterangan", $kat_keterangan);
            $stmt->bindParam(":kat_id", $kat_id);
            $stmt->execute();
      }
}
