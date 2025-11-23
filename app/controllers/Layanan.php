<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Layanan as LayananModel;

class Layanan extends Controller
{
	private $model;

	public function __construct()
	{
		$this->model = new LayananModel();
	}

	public function index()
	{
		$data['rows'] = $this->model->tampil();
		$this->dashboard('layanan/index', $data);
	}

	public function input()
	{
		$this->dashboard('layanan/input');
	}

	public function simpan()
	{
		$this->model->simpan($_POST);
		header('Location: ' . URL . '/layanan');
	}

	public function edit($id)
	{
		$data['row'] = $this->model->edit($id);
		$this->dashboard('layanan/edit', $data);
	}

	public function update()
	{
		$this->model->update($_POST);
		header('Location: ' . URL . '/layanan');
	}

	public function delete($id)
	{
		$this->model->delete($id);
		header('Location: ' . URL . '/layanan');
	}
}