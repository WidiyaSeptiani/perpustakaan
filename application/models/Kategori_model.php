<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Kategori_model extends CI_Model {

    public function getList(){
        if(!$this->db->table_exists('kategori')) return array();
        return $this->db->order_by('ID_KATEGORI','ASC')->get('kategori')->result();
    }

    public function getCount(){
        if(!$this->db->table_exists('kategori')) return 0;
        return $this->db->count_all('kategori');
    }

    public function getDetail($id){
        if(!$this->db->table_exists('kategori')) return null;
        return $this->db->where('ID_KATEGORI', $id)->get('kategori')->row();
    }

    public function insert(){
        // Pastikan tabel kategori ada
        if(!$this->db->table_exists('kategori')){
            $this->db->query("CREATE TABLE IF NOT EXISTS `kategori` (
                `ID_KATEGORI` varchar(10) NOT NULL,
                `NAMA_KATEGORI` varchar(100) DEFAULT NULL,
                `KETERANGAN` text DEFAULT NULL,
                `D_CREATED` date DEFAULT NULL,
                PRIMARY KEY (`ID_KATEGORI`)
            ) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;");
        }
        $data = array(
            'ID_KATEGORI'   => $this->generateID(),
            'NAMA_KATEGORI' => $this->input->post('nama_kategori'),
            'D_CREATED'     => date('Ymd')
        );
        $this->db->insert('kategori', $data);
        return $this->db->affected_rows() > 0;
    }

    public function update($id){
        if(!$this->db->table_exists('kategori')) return false;
        $data = array(
            'NAMA_KATEGORI' => $this->input->post('nama_kategori'),
            'KETERANGAN'    => $this->input->post('keterangan')
        );
        $this->db->where('ID_KATEGORI', $id)->update('kategori', $data);
        return $this->db->affected_rows() > 0;
    }

    public function delete($id){
        if(!$this->db->table_exists('kategori')) return false;
        $this->db->where('ID_KATEGORI', $id)->delete('kategori');
        return $this->db->affected_rows() > 0;
    }

    public function checkAvailability($id){
        if(!$this->db->table_exists('kategori')) return false;
        return $this->db->where('ID_KATEGORI', $id)->get('kategori')->num_rows() > 0;
    }

    public function generateID(){        if(!$this->db->table_exists('kategori')) return 'KTG001';        $query = $this->db->order_by('ID_KATEGORI','DESC')->limit(1)->get('kategori')->row('ID_KATEGORI');
        $lastNo = $query !== null ? (int) substr($query, 3) : 0;
        return 'KAT' . sprintf('%03d', $lastNo + 1);
    }
}
