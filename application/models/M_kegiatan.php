<?php

class M_kegiatan extends CI_Model
{
  //mengambil data dari tabel
  public function get_all()
  {
    return $this->db->get('tb_contoh')->result();
  }

  public function input_data($data)
  {
    return $this->db->insert('tb_contoh', $data);
  }
}
