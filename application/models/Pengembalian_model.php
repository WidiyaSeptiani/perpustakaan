<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pengembalian_model extends CI_Model {

	public function getList(){
		$this->db
			->join('anggota', 'anggota.ID_ANGGOTA = peminjaman.ID_ANGGOTA', 'left')
			->join('admin', 'admin.ID_ADMIN = peminjaman.ID_ADMIN', 'left')
			->where('peminjaman.STATS', 'Sudah Kembali')
			->order_by('peminjaman.ID_PINJAM', 'DESC');
		return $this->db->get('peminjaman')->result();
	}

	public function getCount(){
		return $this->db->where('STATS','Sudah Kembali')->from('peminjaman')->count_all_results();
	}

	public function getDetail($id){
		$this->db
			->join('peminjaman','peminjaman.ID_PINJAM = detail_pinjam.ID_PINJAM', 'left')
			->join('buku','buku.ID_BUKU = detail_pinjam.ID_BUKU', 'left')
			->join('anggota', 'anggota.ID_ANGGOTA = peminjaman.ID_ANGGOTA', 'left')
			->join('admin', 'admin.ID_ADMIN = peminjaman.ID_ADMIN', 'left')
			->where('detail_pinjam.ID_PINJAM', $id);
		return $this->db->get('detail_pinjam')->row();

		//return $this->db->where('ID_PINJAM', $id)->get('detail_pinjam')->row();
	}

	public function getBook($id){
		return $this->db->where('detail_pinjam.ID_PINJAM', $id)
					->join('buku', 'buku.ID_BUKU = detail_pinjam.ID_BUKU', 'left')
					->order_by('detail_pinjam.ID_DIPINJAM','asc')
					->get('detail_pinjam')
					->result();
	}

	public function getPnjCnt($id){
		return $this->db->where('ID_PINJAM', $id)->from('detail_pinjam')->count_all_results();
	}

	public function getPnjStt($id){
		return $this->db->where(array('ID_PINJAM' => $id, 'STATUS' => 'Sudah Kembali'))
						->from('detail_pinjam')->count_all_results();
	}

	public function kembali($id_det, $id_pnj, $denda, $complete, $id_buku){
		$kembali = array(
			'TGL_KEMBALI'	=> date("Y-m-d"),
			'DENDA'			=> $denda,
			'STATUS'		=> 'Sudah Kembali' 
		);
		$this->db->where('ID_DIPINJAM', $id_det)->update('detail_pinjam', $kembali);

		// Cek apakah semua buku sudah kembali
		$totalBuku   = $this->db->where('ID_PINJAM', $id_pnj)->from('detail_pinjam')->count_all_results();
		$sudahKembali = $this->db->where(array('ID_PINJAM' => $id_pnj, 'STATUS' => 'Sudah Kembali'))
								 ->from('detail_pinjam')->count_all_results();
		$complete = ($sudahKembali >= $totalBuku);

		//Menambah stok buku
        $qty = $this->db->where('ID_BUKU', $id_buku)->get('buku')->row('QTY');
        $this->db->set('QTY', (int)$qty + 1)->where('ID_BUKU', $id_buku)->update('buku');

        //Mengurangi kolom keluar
        $keluar = $this->db->where('ID_BUKU', $id_buku)->get('buku')->row('KELUAR');
        $this->db->set('KELUAR', max(0, (int)$keluar - 1))->where('ID_BUKU', $id_buku)->update('buku');

		if($complete){
			$this->db->set('STATS', 'Sudah Kembali')->where('ID_PINJAM', $id_pnj)->update('peminjaman');
		}

		return $this->db->affected_rows() > 0;
	}

}

/* End of file Pengembalian_model.php */
/* Location: ./application/models/Pengembalian_model.php */