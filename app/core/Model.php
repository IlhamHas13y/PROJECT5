<?php

namespace App\Core;

use PDO;

class Model
{

	protected object $db;

	public function __construct(?PDO $pdo = null)
	{
		// Terima PDO yang diinjeksi (untuk testing/konfigurasi), fallback ke konfigurasi lokal
		if ($pdo instanceof PDO) {
			$this->db = $pdo;
			return;
		}

		try {
			$this->db = new PDO("mysql:host=localhost;dbname=dbproject5", "root", "root");
		} catch (\Exception $e) {
			// Pada environment development Whoops akan menangani error; jangan die() di produksi
			die("error! " . $e->getMessage());
		}
	}

	public function select($stmt)
	{
		//Menampilkan satu data
		return $stmt->fetch();
	}

	public function selects($stmt)
	{
		//Menampilkan semua data
		$data = [];

		while ($rows = $stmt->fetch()) {
			$data[] = $rows;
		}

		return $data;
	}
}
