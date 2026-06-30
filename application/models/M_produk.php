<?php
defined ('BASEPATH') or exit('No direct script access allowed');
class M_produk extends CI_Model
{
  private $table = 'tb_produk';
  public function get_all()
  {
    $this->db->select('tb_produk.*, tb_kategori.nama_kategori');
    $this->db->from('tb_produk');
    $this->db->join('tb_kategori', 'tb_kategori.id_kategori = tb_produk.id_kategori');
    $this->db->order_by('id_produk', 'DESC');
    return $this->db->get()->result();
  }
  public function get_by_id($id)
  {
    $this->db->select('tb_produk.*, tb_kategori.nama_kategori');
    $this->db->from('tb_produk');
    $this->db->join(
      'tb_kategori',
      'tb_kategori.id_kategori = tb_produk.id_kategori'
    );
    $this->db->where('tb_produk.id_produk', $id);
    return $this->db->get()->row();
  }
  public function insert($data)
  {
    return $this->db->insert($this->table, $data);
  }
  public function update($id, $data)
  {
    return $this->db
      ->where('id_produk', $id)
      ->update($this->table, $data);
  }
  public function delete($id)
  {
    return $this->db
      ->where('id_produk', $id)
      ->delete($this->table);
  }
}
