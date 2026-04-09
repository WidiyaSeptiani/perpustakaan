<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Transaksi_model extends CI_Model {

	public function getTotal(){
		return $this->db->count_all('peminjaman');
	}

	public function getPeminjaman(){
		$this->db
			->join('anggota', 'anggota.ID_ANGGOTA = peminjaman.ID_ANGGOTA', 'left')
			->join('admin', 'admin.ID_ADMIN = peminjaman.ID_ADMIN', 'left')
			->where('peminjaman.STATS', 'Belum Kembali')
			->order_by('peminjaman.ID_PINJAM', 'ASC');
		return $this->db->get('peminjaman')->result();
	}

	public function getPengembalian(){
		$this->db
			->join('anggota', 'anggota.ID_ANGGOTA = peminjaman.ID_ANGGOTA', 'left')
			->join('admin', 'admin.ID_ADMIN = peminjaman.ID_ADMIN', 'left')
			->where('peminjaman.STATS', 'Sudah Kembali')
			->order_by('peminjaman.ID_PINJAM', 'ASC');
		return $this->db->get('peminjaman')->result();
	}

	public function getMenunggu(){
		$this->db
			->join('anggota','anggota.ID_ANGGOTA = peminjaman.ID_ANGGOTA','left')
			->join('admin','admin.ID_ADMIN = peminjaman.ID_ADMIN','left')
			->where('peminjaman.STATS','Menunggu Persetujuan')
			->order_by('peminjaman.ID_PINJAM','ASC');
		return $this->db->get('peminjaman')->result();
	}

	public function getMenungguKembali(){
		// Pastikan kolom STATS bisa menerima nilai baru
		$this->db->query("ALTER TABLE peminjaman MODIFY COLUMN STATS VARCHAR(50) DEFAULT 'Belum Kembali'");

		$this->db
			->join('anggota','anggota.ID_ANGGOTA = peminjaman.ID_ANGGOTA','left')
			->where('peminjaman.STATS','Menunggu Konfirmasi Kembali')
			->order_by('peminjaman.ID_PINJAM','ASC');
		return $this->db->get('peminjaman')->result();
	}

	public function konfirmasiKembali($id){
		// Ambil daftar buku DULU sebelum update apapun
		$bukuList = $this->db->where('ID_PINJAM', $id)->get('detail_pinjam')->result();

		// Update detail_pinjam jadi Sudah Kembali
		$this->db->where('ID_PINJAM', $id)->update('detail_pinjam', array(
			'STATUS'      => 'Sudah Kembali',
			'TGL_KEMBALI' => date('Y-m-d'),
			'DENDA'       => 0
		));

		// Update status peminjaman
		$this->db->where('ID_PINJAM', $id)->update('peminjaman', array('STATS' => 'Sudah Kembali'));

		// Kembalikan stok buku
		foreach($bukuList as $b){
			$buku = $this->db->where('ID_BUKU', $b->ID_BUKU)->get('buku')->row();
			if($buku){
				$this->db->where('ID_BUKU', $b->ID_BUKU)->update('buku', array(
					'QTY'    => (int)$buku->QTY + 1,
					'KELUAR' => max(0, (int)$buku->KELUAR - 1)
				));
			}
		}
		return true;
	}

	public function approvePinjam($id){
		// 1. Ambil daftar buku DULU sebelum update apapun
		$bukuList = $this->db->where('ID_PINJAM', $id)->get('detail_pinjam')->result();

		// 2. Update status peminjaman
		$this->db->where('ID_PINJAM', $id)->update('peminjaman', array('STATS' => 'Belum Kembali'));

		// 3. Update status detail_pinjam
		$this->db->where('ID_PINJAM', $id)->update('detail_pinjam', array('STATUS' => 'Belum Kembali'));

		// 4. Kurangi stok buku
		foreach($bukuList as $b){
			$buku = $this->db->where('ID_BUKU', $b->ID_BUKU)->get('buku')->row();
			if($buku){
				$this->db->where('ID_BUKU', $b->ID_BUKU)->update('buku', array(
					'QTY'    => max(0, (int)$buku->QTY - 1),
					'KELUAR' => (int)$buku->KELUAR + 1
				));
			}
		}

		return true;
	}

	public function tolakPinjam($id){
		// Hapus detail_pinjam terlebih dahulu karena foreign key
		$this->db->where('ID_PINJAM', $id)->delete('detail_pinjam');
		// Kemudian hapus peminjaman
		$this->db->where('ID_PINJAM', $id)->delete('peminjaman');
		return $this->db->affected_rows() > 0;
	}

	public function konfirmasiPeminjaman($id){
		$this->db->set('STATS', 'Dikonfirmasi')->where('ID_PINJAM', $id)->update('peminjaman');
		return $this->db->affected_rows() > 0;
	}

	public function getDetailPinjam($id){
		$this->db
			->join('anggota', 'anggota.ID_ANGGOTA = peminjaman.ID_ANGGOTA', 'left')
			->join('admin', 'admin.ID_ADMIN = peminjaman.ID_ADMIN', 'left')
			->where('peminjaman.ID_PINJAM', $id);
		return $this->db->get('peminjaman')->row();
	}

	public function getBukuPinjam($id){
		return $this->db->where('detail_pinjam.ID_PINJAM', $id)
			->join('buku', 'buku.ID_BUKU = detail_pinjam.ID_BUKU', 'left')
			->order_by('detail_pinjam.ID_DIPINJAM', 'asc')
			->get('detail_pinjam')->result();
	}

}
