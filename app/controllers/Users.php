<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\User as UserModel;

class Users extends Controller
{
	private $model;

	public function __construct()
	{
		$this->model = new UserModel();
	}

	public function index()
	{
		$data['rows'] = $this->model->tampil();
		$this->dashboard('users/index', $data);
	}

	public function input()
	{
		$this->dashboard('users/input');
	}

	public function simpan()
	{
		$this->model->simpan($_POST);
		header('Location: ' . URL . '/users');
	}

	public function edit($id)
	{
		$data['row'] = $this->model->edit($id);
		$this->dashboard('users/edit', $data);
	}

	public function update()
	{
		$this->model->update($_POST);
		header('Location: ' . URL . '/users');
	}

	public function delete($id)
	{
		$this->model->delete($id);
		header('Location: ' . URL . '/users');
	}
}