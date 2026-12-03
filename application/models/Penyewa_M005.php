<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Model Penyewa
 * Nama : INDRA IRIANSA - NIM 2522510005
 */
class Penyewa_M005 extends CI_Model
{
    private $table = 'penyewa';
    private $pk    = 'user_plg005';

    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    public function get_all()
    {
        return $this->db->order_by($this->pk, 'ASC')->get($this->table)->result();
    }

    public function get_by_id($id)
    {
        return $this->db->get_where($this->table, array($this->pk => $id))->row();
    }

    public function exists($id)
    {
        return $this->db->where($this->pk, $id)->count_all_results($this->table) > 0;
    }

    public function insert($data)
    {
        return $this->db->insert($this->table, $data);
    }

    public function update($id, $data)
    {
        return $this->db->where($this->pk, $id)->update($this->table, $data);
    }

    public function delete($id)
    {
        return $this->db->where($this->pk, $id)->delete($this->table);
    }

    /** Buat kode user otomatis: U0001, U0002, ... */
    public function kode_otomatis()
    {
        $row = $this->db->select_max($this->pk, 'maks')
                        ->like($this->pk, 'U', 'after')
                        ->get($this->table)->row();
        $no = ($row && $row->maks) ? ((int) substr($row->maks, 1)) + 1 : 1;
        return 'U' . str_pad($no, 4, '0', STR_PAD_LEFT);
    }
}
