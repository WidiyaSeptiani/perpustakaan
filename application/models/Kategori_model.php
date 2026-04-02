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
        return $this->db->where('ID_KATEGORI', $id)->get('kategori')->row();
    }

    public function insert(){
        $data = array(
            'ID_KATEGORI'   => $this->generateID(),
            'NAMA_KATEGORI' => $this->input->post('nama_kategori'),
            'D_CREATED'     => date('Ymd')
        );
        $this->db->insert('kategori', $data);
        return $this->db->affected_rows() > 0;
    }

    public function update($id){
        $data = array(
            'NAMA_KATEGORI' => $this->input->post('nama_kategori'),
            'KETERANGAN'    => $this->input->post('keterangan')
        );
        $this->db->where('ID_KATEGORI', $id)->update('kategori', $data);
        return $this->db->affected_rows() > 0;
    }

    public function delete($id){
        $this->db->where('ID_KATEGORI', $id)->delete('kategori');
        return $this->db->affected_rows() > 0;
    }

    public function checkAvailability($id){
        return $this->db->where('ID_KATEGORI', $id)->get('kategori')->num_rows() > 0;
    }

    public function generateID(){
        $query = $this->db->order_by('ID_KATEGORI','DESC')->limit(1)->get('kategori')->row('ID_KATEGORI');
        $lastNo = $query !== null ? (int) substr($query, 3) : 0;
        return 'KAT' . sprintf('%03d', $lastNo + 1);
    }
}
