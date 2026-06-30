<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Produk extends CI_Controller
{
  public function __construct()
  {
    parent::__construct();
    // Tetap load Model bawaan dosen biar gak repot bikin baru
    $this->load->model('M_produk');
    $this->load->model('M_kategori');
  }

  public function index()
  {
    $data['produk'] = $this->M_produk->get_all();
    $this->load->view('v_header');
    $this->load->view('v_navbar');
    $this->load->view('v_main');
    $this->load->view('v_produk', $data); // Mengarah ke tabel data produk lu
    $this->load->view('v_footer');
  }

  public function tambah()
  {
    $data['kategori'] = $this->M_kategori->get_all();
    $this->load->view('v_header');
    $this->load->view('v_navbar');
    $this->load->view('v_main');
    $this->load->view('v_tambah_produk', $data); // Mengarah ke form tambah produk lu
    $this->load->view('v_footer');
  }

  public function simpan()
  {
    $config['upload_path'] = './assets/upload/';
    $config['allowed_types'] = 'jpg|jpeg|png|webp';
    $config['encrypt_name'] = TRUE;

    $this->load->library('upload', $config);

    if (!$this->upload->do_upload('foto')) {
      echo $this->upload->display_errors();
      return;
    }

    $upload = $this->upload->data();

    // PERUBAHAN 1: Menyesuaikan key database lu dengan name inputan di form tambah
    $data = [
      'nama_produk' => $this->input->post('nama_produk'), // ganti dari nama_produk
      'harga'       => $this->input->post('harga'),       // ganti dari harga_tiket
      'stok'        => $this->input->post('stok'),        // ganti dari jam_operasional
      'maps'        => $this->input->post('maps'),        // ganti dari link_maps
      'deskripsi'   => $this->input->post('deskripsi'),   // tetep
      'id_kategori' => $this->input->post('id_kategori'), // tetep
      'foto'        => $upload['file_name']               // tetep
    ];

    $this->M_produk->insert($data);
    $this->session->set_flashdata('success', 'Produk berhasil ditambahkan');
    redirect('produk');
  }

  public function detail($id)
  {
    $data['produk'] = $this->M_produk->get_by_id($id);
    if (!$data['produk']) {
      show_404();
    }
    $this->load->view('v_header');
    $this->load->view('v_navbar');
    $this->load->view('v_main');
    // mengarahkan ke file v_detail.php
    $this->load->view('v_detail', $data);
    $this->load->view('v_footer');
  }

  // Mengembalikan partial HTML untuk ditampilkan via AJAX (modal) di halaman utama
  public function ajax_detail($id)
  {
    $produk = $this->M_produk->get_by_id($id);
    if (!$produk) {
      show_404();
    }
    $data['produk'] = $produk;
    $this->load->view('v_detail_partial', $data);
  }

  // Public view page (non-dashboard) untuk menampilkan detail produk
  public function view($id)
  {
    $produk = $this->M_produk->get_by_id($id);
    if (!$produk) {
      show_404();
    }
    $data['produk'] = $produk;
    $this->load->view('v_detail_page', $data);
  }

  public function edit($id)
  {
    $data['produk'] = $this->M_produk->get_by_id($id);
    $data['kategori'] = $this->M_kategori->get_all();
    if (!$data['produk']) {
      show_404();
    }
    $this->load->view('v_header');
    $this->load->view('v_navbar');
    $this->load->view('v_main');
    $this->load->view('v_edit_produk', $data);
    $this->load->view('v_footer');
  }

  public function update($id)
  {
    $produk = $this->M_produk->get_by_id($id);
    if (!$produk) {
      show_404();
    }

    // PERUBAHAN 2: Menyesuaikan array data pas update data produk
    $data = [
      'nama_produk' => $this->input->post('nama_produk'),
      'harga'       => $this->input->post('harga'),
      'stok'        => $this->input->post('stok'),
      'maps'        => $this->input->post('maps'),
      'deskripsi'   => $this->input->post('deskripsi'),
      'id_kategori' => $this->input->post('id_kategori')
    ];

    if (!empty($_FILES['foto']['name'])) {
      $config['upload_path'] = './assets/upload/';
      $config['allowed_types'] = 'jpg|jpeg|png|webp';
      $config['encrypt_name'] = TRUE;

      $this->load->library('upload', $config);

      if ($this->upload->do_upload('foto')) {
        $upload = $this->upload->data();
        if (!empty($produk->foto) && file_exists('./assets/upload/' . $produk->foto)) {
          unlink('./assets/upload/' . $produk->foto);
        }
        $data['foto'] = $upload['file_name'];
      }
    }

    $this->M_produk->update($id, $data);
    $this->session->set_flashdata('success', 'Produk berhasil diperbarui');
    redirect('produk');
  }

  public function hapus($id)
  {
    $produk = $this->M_produk->get_by_id($id);
    if (!$produk) {
      show_404();
    }
    if (!empty($produk->foto) && file_exists('./assets/upload/' . $produk->foto)) {
      unlink('./assets/upload/' . $produk->foto);
    }
    $this->M_produk->delete($id);
    $this->session->set_flashdata('success', 'Produk berhasil dihapus');
    redirect('produk');
  }
}
