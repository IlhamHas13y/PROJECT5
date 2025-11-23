<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Pelanggan as PelangganModel; // Menggunakan alias agar lebih jelas

class Pelanggan extends Controller
{
	private $model;

	public function __construct()
	{
		$this->model = new PelangganModel();
	}

	public function index()
	{
		$data['rows'] = $this->model->tampil();
		$this->dashboard('pelanggan/index', $data);
	}

	public function input()
	{
		$this->dashboard('pelanggan/input');
	}

	public function simpan()
	{
		// Ambil input dari form
		$input = [
			'pel_nama' => $_POST['pel_nama'] ?? '',
			'pel_alamat' => $_POST['pel_alamat'] ?? '',
			'pel_hp' => $_POST['pel_hp'] ?? ''
		];

		$this->model->simpan($input);
		header('Location: ' . URL . '/pelanggan');
	}

	public function edit($id)
	{
		$data['row'] = $this->model->edit($id);
		$this->dashboard('pelanggan/edit', $data);
	}

	public function update()
	{
		$input = [
			'pel_id' => $_POST['pel_id'], // ID untuk where clause
			'pel_nama' => $_POST['pel_nama'],
			'pel_alamat' => $_POST['pel_alamat'],
			'pel_hp' => $_POST['pel_hp']
		];

		$this->model->update($input);
		header('Location: ' . URL . '/pelanggan');
	}

	public function delete($id)
	{
		$this->model->delete($id);
		header('Location: ' . URL . '/pelanggan');
	}
}