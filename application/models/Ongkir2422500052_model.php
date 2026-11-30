<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Ongkir2422500052_model extends CI_Model
{
    private $_table = "ongkir2422500052";

    public function get_all()
    {
        $query = $this->db->get($this->_table);
        return $query->result_array();
    }

    public function tambah($data)
    {
        $this->db->insert($this->_table, $data);
        #untuk check apakah berhasil atau tidak input data
        return $this->db->affected_rows() != 1 ? false : true;
    }

    public function get_by_id($id)
    {
        $this->db->where('id_ongkir052', $id);
        $query = $this->db->get($this->_table);
        return $query->row_array();
    }

    public function hapus($id)
    {
        $this->db->delete($this->_table, array('id_ongkir052' => $id));
        return $this->db->affected_rows() != 1 ? false : true;
    }

    public function ubah($data, $id)
    {
        $this->db->where('id_ongkir052', $id);
        $this->db->update($this->_table, $data);
        return $this->db->affected_rows() != 1 ? false : true;
    }
}