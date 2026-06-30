<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Pages extends CI_Controller
{
	public function __construct()
	{
		parent::__construct();
		// Load semua model yang dibutuhkan di sini
		$this->load->model('M_kegiatan');
		$this->load->model('M_produk');
	}

	public function index()
	{
		// Ambil data untuk tabel riwayat
		$data['riwayat_gear'] = $this->M_kegiatan->get_all();

		// Ambil data untuk card GEAR
		$data['produk'] = $this->M_produk->get_all();

		// Kirim semua data ke satu view
		$this->load->view('v_profil', $data);
	}

	public function simpan()
	{
		$data = [
			'budget' => $this->input->post('budget'),
			'durasi_pakai' => $this->input->post('durasi'),
			'kategori' => $this->input->post('kategori')
		];
		$this->M_kegiatan->input_data($data);
		$this->session->set_flashdata('success', 'Data berhasil disimpan');
		redirect('pages');
	}


}
