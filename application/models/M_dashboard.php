<?php
defined('BASEPATH') or exit('No direct script access allowed');

class M_dashboard extends CI_Model
{
  // 1. Menghitung total user
  public function jumlah_user()
  {
    return $this->db->count_all('tb_user');
  }

  // 2. Mengubah jumlah_wisata() menjadi jumlah_produk()
  public function jumlah_produk()
  {
    return $this->db->count_all('tb_produk');
  }

  // 3. Menghitung total kategori
  public function jumlah_kategori()
  {
    return $this->db->count_all('tb_kategori');
  }

  // 4. Mengubah query join untuk menghitung jumlah produk per kategori
  public function jumlah_per_kategori()
  {
    $this->db->select('tb_kategori.nama_kategori, COUNT(tb_produk.id_produk) as jumlah');
    $this->db->from('tb_kategori');
    $this->db->join(
      'tb_produk',
      'tb_produk.id_kategori = tb_kategori.id_kategori', // Disesuaikan dengan struktur VARCHAR tanpa FK
      'left'
    );
    $this->db->group_by('tb_kategori.id_kategori');
    return $this->db->get()->result();
  }
}
