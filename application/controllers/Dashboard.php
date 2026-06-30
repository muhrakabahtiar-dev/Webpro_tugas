<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Dashboard extends CI_Controller
{
  public function __construct()
  {
    parent::__construct();

    // Mengecek apakah user sudah login, jika belum kembalikan ke login
    if ($this->session->userdata('login') != TRUE) {
      $this->session->set_flashdata('error', 'Silakan login terlebih dahulu!');
      redirect('login');
    }

    // Load model
    $this->load->model('M_dashboard');
  }

  public function index()
  {
    $data['jml_user']     = $this->M_dashboard->jumlah_user();
    $data['jml_produk']   = $this->M_dashboard->jumlah_produk();
    $data['jml_kategori'] = $this->M_dashboard->jumlah_kategori();

    $data['produk_per_kategori'] = $this->M_dashboard->jumlah_per_kategori();

    $this->load->view('v_header');
    $this->load->view('v_navbar');
    $this->load->view('v_main');
    $this->load->view('v_dashboard', $data);
    $this->load->view('v_footer');
  }
}
