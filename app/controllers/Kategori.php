<?php

// Update November 2024

namespace App\Controllers;

use App\Core\Controller;

class Kategori extends Controller
{
	public object $model;

	public function __construct()
	{
		$this->model = new \App\Models\Kategori();
	}

	public function index()
	{
		$data['rows'] = $this->model->tampil();
		$this->dashboard('kategori/index', $data);
	}

	public function input()
	{
		$this->dashboard('kategori/input');
	}

	public function simpan()
	{
		// Ambil input dari request, validasi ringan
		$input = [
			'kat_nama' => $_POST['kat_nama'] ?? null,
			'kat_keterangan' => $_POST['kat_keterangan'] ?? null,
		];

		$this->model->simpan($input);
		header('Location: ' . URL . '/kategori');
	}

	public function edit($id)
	{
		$data['row'] = $this->model->edit($id);
		$this->dashboard('kategori/edit', $data);
	}

	public function update()
	{
		$input = [
			'kat_id' => $_POST['kat_id'] ?? null,
			'kat_nama' => $_POST['kat_nama'] ?? null,
			'kat_keterangan' => $_POST['kat_keterangan'] ?? null,
		];

		$this->model->update($input);
		header('Location: ' . URL . '/kategori');
	}
}
