<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Buku_model extends CI_Model {

	public function insert($id_petugas, $cover = 'no-image.png'){
		// Pastikan kolom COVER ada
		if(!$this->db->field_exists('COVER', 'buku')){
			$this->db->query("ALTER TABLE buku ADD COLUMN COVER VARCHAR(255) DEFAULT 'no-image.png'");
		}
		// Pastikan kolom KATEGORI ada jika diperlukan
		if($this->input->post('kategori') != '' && !$this->db->field_exists('KATEGORI', 'buku')){
			$this->db->query("ALTER TABLE buku ADD COLUMN KATEGORI VARCHAR(100) DEFAULT NULL");
		}
		$data = array(
			'ID_BUKU'	=> $this->generateID(),
			'ID_ADMIN'	=> $id_petugas,
			'TITLE'		=> $this->input->post('judul'),
			'AUTHOR'	=> $this->input->post('penulis'),
			'PUBLISHER'	=> $this->input->post('penerbit'),
			'YEAR'		=> $this->input->post('tahun'),
			'QTY'		=> $this->input->post('jumlah'),
			'KELUAR'	=> 0,
			'COVER'		=> $cover
		);
		if($this->input->post('kategori') != ''){
			$data['KATEGORI'] = $this->input->post('kategori');
		}
		$this->db->insert('buku', $data);
		return $this->db->affected_rows() > 0;
	}

	public function update($id, $cover = null){
		// Pastikan kolom COVER ada
		if(!$this->db->field_exists('COVER', 'buku')){
			$this->db->query("ALTER TABLE buku ADD COLUMN COVER VARCHAR(255) DEFAULT 'no-image.png'");
		}
		// Pastikan kolom KATEGORI ada jika diperlukan
		if($this->input->post('kategori') != '' && !$this->db->field_exists('KATEGORI', 'buku')){
			$this->db->query("ALTER TABLE buku ADD COLUMN KATEGORI VARCHAR(100) DEFAULT NULL");
		}
		$data = array(
			'TITLE'		=> $this->input->post('judul'),
			'AUTHOR'	=> $this->input->post('penulis'),
			'PUBLISHER'	=> $this->input->post('penerbit'),
			'YEAR'		=> $this->input->post('tahun'),
			'QTY'		=> $this->input->post('jumlah')
		);
		if($this->input->post('kategori') != ''){
			$data['KATEGORI'] = $this->input->post('kategori');
		}
		if($cover !== null){
			$data['COVER'] = $cover;
		}
		$this->db->where('ID_BUKU', $id)->update('buku', $data);
		// affected_rows = 0 bisa berarti tidak ada perubahan (bukan error)
		return true;
	}

	public function getCount(){
		return $this->db->count_all('buku');
	}

	public function getList(){
		return $this->db->order_by('ID_BUKU','ASC')->get('buku')->result();
	}

	public function generateID(){
		$query = $this->db->order_by('ID_BUKU','DESC')->limit(1)->get('buku')->row('ID_BUKU');
		$lastNo = $query ? (int) substr($query, 3) : 0;
		return 'BKO' . sprintf('%03d', $lastNo + 1);
	}

	public function getDetail($id){
		return $this->db->where('ID_BUKU', $id)->get('buku')->row();
	}

	public function delete($id){
		// Cek apakah buku sedang dipinjam (belum kembali)
		$sedangDipinjam = $this->db
			->where('ID_BUKU', $id)
			->where('STATUS', 'Belum Kembali')
			->from('detail_pinjam')
			->count_all_results();

		if($sedangDipinjam > 0){
			return 'dipinjam';
		}

		// Hapus riwayat detail_pinjam dulu, baru hapus buku
		$this->db->where('ID_BUKU', $id)->delete('detail_pinjam');
		$this->db->where('ID_BUKU', $id)->delete('buku');
		return $this->db->affected_rows() > 0;
	}

	public function checkAvailability($id){
		return $this->db->where('ID_BUKU', $id)->get('buku')->num_rows() > 0;
	}
}
