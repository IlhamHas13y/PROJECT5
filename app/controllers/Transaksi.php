<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Transaksi as TransaksiModel;
use App\Models\Pelanggan as PelangganModel; // Panggil Model Lain
use App\Models\Layanan as LayananModel;     // Panggil Model Lain

class Transaksi extends Controller
{
	private $model;
    private $pelangganModel;
    private $layananModel;

	public function __construct()
	{
		$this->model = new TransaksiModel();
        $this->pelangganModel = new PelangganModel();
        $this->layananModel = new LayananModel();
	}

	public function index()
	{
		$data['rows'] = $this->model->tampil();
		$this->dashboard('transaksi/index', $data);
	}

	public function input()
	{
        // Ambil data untuk Dropdown
        $data['opt_pelanggan'] = $this->pelangganModel->tampil();
        $data['opt_layanan'] = $this->layananModel->tampil();

		$this->dashboard('transaksi/input', $data);
	}

	public function simpan()
	{
        // Hitung Total Harga Otomatis (Berat * Harga Layanan)
        // 1. Ambil harga layanan dari database berdasarkan ID yang dipilih
        $layanan = $this->layananModel->edit($_POST['trans_id_layanan']);
        $harga_per_kg = $layanan['lay_harga'];
        
        // 2. Hitung total
        $berat = $_POST['trans_berat'];
        $total = $berat * $harga_per_kg;

        // 3. Masukkan ke array data
        $data = [
            'trans_id_pelanggan' => $_POST['trans_id_pelanggan'],
            'trans_id_layanan' => $_POST['trans_id_layanan'],
            'trans_tgl_masuk' => $_POST['trans_tgl_masuk'],
            'trans_tgl_selesai' => $_POST['trans_tgl_selesai'],
            'trans_berat' => $berat,
            'trans_total' => $total 
        ];

		$this->model->simpan($data);
		header('Location: ' . URL . '/transaksi');
	}

	public function edit($id)
	{
		$data['row'] = $this->model->edit($id);
        
        // Kirim juga data dropdown untuk form edit
        $data['opt_pelanggan'] = $this->pelangganModel->tampil();
        $data['opt_layanan'] = $this->layananModel->tampil();

		$this->dashboard('transaksi/edit', $data);
	}

	public function update()
	{
        // Hitung ulang total jika diedit
        $layanan = $this->layananModel->edit($_POST['trans_id_layanan']);
        $total = $_POST['trans_berat'] * $layanan['lay_harga'];

        $data = [
            'trans_id' => $_POST['trans_id'],
            'trans_id_pelanggan' => $_POST['trans_id_pelanggan'],
            'trans_id_layanan' => $_POST['trans_id_layanan'],
            'trans_tgl_masuk' => $_POST['trans_tgl_masuk'],
            'trans_tgl_selesai' => $_POST['trans_tgl_selesai'],
            'trans_berat' => $_POST['trans_berat'],
            'trans_total' => $total
        ];

		$this->model->update($data);
		header('Location: ' . URL . '/transaksi');
	}

	public function delete($id)
	{
		$this->model->delete($id);
		header('Location: ' . URL . '/transaksi');
	}
}