<?php

namespace App\Models;

use App\Core\Model;

class User extends Model
{
      public function tampil()
      {
            $sql = "SELECT * FROM tb_users";
            $stmt = $this->db->prepare($sql);
            $stmt->execute();

            return $this->selects($stmt);
      }

      public function simpan(array $data)
      {
            $sql = "INSERT INTO tb_users (user_name, user_password, user_namalengkap, user_aktif) VALUES (:user_name, :user_password, :user_namalengkap, 1)";
            $stmt = $this->db->prepare($sql);
            $stmt->bindParam(":user_name", $data['user_name']);
            $stmt->bindParam(":user_password", $data['user_password']);
            $stmt->bindParam(":user_namalengkap", $data['user_namalengkap']);
            $stmt->execute();
      }

      public function edit($id)
      {
            $sql = "SELECT * FROM tb_users WHERE user_id=:user_id";
            $stmt = $this->db->prepare($sql);
            $stmt->bindParam(":user_id", $id);
            $stmt->execute();

            return $this->select($stmt);
      }

      public function update(array $data)
      {
            // Cek apakah password diubah atau tidak
            if (!empty($data['user_password'])) {
                  $sql = "UPDATE tb_users SET user_name=:user_name, user_password=:user_password, user_namalengkap=:user_namalengkap WHERE user_id=:user_id";
            } else {
                  $sql = "UPDATE tb_users SET user_name=:user_name, user_namalengkap=:user_namalengkap WHERE user_id=:user_id";
            }

            $stmt = $this->db->prepare($sql);
            $stmt->bindParam(":user_name", $data['user_name']);
            $stmt->bindParam(":user_namalengkap", $data['user_namalengkap']);
            $stmt->bindParam(":user_id", $data['user_id']);

            if (!empty($data['user_password'])) {
                  $stmt->bindParam(":user_password", $data['user_password']);
            }

            $stmt->execute();
      }

      public function delete($id)
      {
            $sql = "DELETE FROM tb_users WHERE user_id=:user_id";
            $stmt = $this->db->prepare($sql);
            $stmt->bindParam(":user_id", $id);
            $stmt->execute();
      }
}