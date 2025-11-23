<?php

namespace App\Models;

use App\Core\Model;

class Transaksi extends Model
{
      public function tampil()
      {
            // JOIN 3 Tabel: Transaksi, Pelanggan, dan Layanan
            $sql = "SELECT * FROM tb_transaksi 
                    JOIN tb_pelanggan ON tb_transaksi.trans_id_pelanggan = tb_pelanggan.pel_id 
                    JOIN tb_layanan ON tb_transaksi.trans_id_layanan = tb_layanan.lay_id 
                    ORDER BY trans_id DESC";
            
            $stmt = $this->db->prepare($sql);
            $stmt->execute();

            return $this->selects($stmt);
      }

      public function simpan(array $data)
      {
            $sql = "INSERT INTO tb_transaksi (trans_id_pelanggan, trans_id_layanan, trans_tgl_masuk, trans_tgl_selesai, trans_berat, trans_total) 
                    VALUES (:id_pel, :id_lay, :tgl_masuk, :tgl_selesai, :berat, :total)";
            
            $stmt = $this->db->prepare($sql);
            $stmt->bindParam(":id_pel", $data['trans_id_pelanggan']);
            $stmt->bindParam(":id_lay", $data['trans_id_layanan']);
            $stmt->bindParam(":tgl_masuk", $data['trans_tgl_masuk']);
            $stmt->bindParam(":tgl_selesai", $data['trans_tgl_selesai']);
            $stmt->bindParam(":berat", $data['trans_berat']);
            $stmt->bindParam(":total", $data['trans_total']);
            $stmt->execute();
      }

      public function edit($id)
      {
            $sql = "SELECT * FROM tb_transaksi WHERE trans_id=:trans_id";
            $stmt = $this->db->prepare($sql);
            $stmt->bindParam(":trans_id", $id);
            $stmt->execute();

            return $this->select($stmt);
      }

      public function update(array $data)
      {
            $sql = "UPDATE tb_transaksi SET trans_id_pelanggan=:id_pel, trans_id_layanan=:id_lay, trans_tgl_masuk=:tgl_masuk, trans_tgl_selesai=:tgl_selesai, trans_berat=:berat, trans_total=:total 
                    WHERE trans_id=:trans_id";
            
            $stmt = $this->db->prepare($sql);
            $stmt->bindParam(":id_pel", $data['trans_id_pelanggan']);
            $stmt->bindParam(":id_lay", $data['trans_id_layanan']);
            $stmt->bindParam(":tgl_masuk", $data['trans_tgl_masuk']);
            $stmt->bindParam(":tgl_selesai", $data['trans_tgl_selesai']);
            $stmt->bindParam(":berat", $data['trans_berat']);
            $stmt->bindParam(":total", $data['trans_total']);
            $stmt->bindParam(":trans_id", $data['trans_id']);
            $stmt->execute();
      }

      public function delete($id)
      {
            $sql = "DELETE FROM tb_transaksi WHERE trans_id=:trans_id";
            $stmt = $this->db->prepare($sql);
            $stmt->bindParam(":trans_id", $id);
            $stmt->execute();
      }
}