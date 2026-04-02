<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Laporan_model extends CI_Model {

    public function getBuku(){
        return $this->db->order_by('ID_BUKU','ASC')->get('buku')->result();
    }

    public function getPeminjaman($tgl_awal = null, $tgl_akhir = null){
        $this->db
            ->join('anggota','anggota.ID_ANGGOTA = peminjaman.ID_ANGGOTA','left')
            ->join('admin','admin.ID_ADMIN = peminjaman.ID_ADMIN','left')
            ->order_by('peminjaman.TGL_PINJAM','ASC');
        if($tgl_awal && $tgl_akhir){
            $this->db->where('peminjaman.TGL_PINJAM >=', $tgl_awal)
                     ->where('peminjaman.TGL_PINJAM <=', $tgl_akhir);
        }
        return $this->db->get('peminjaman')->result();
    }

    public function getPengembalian($tgl_awal = null, $tgl_akhir = null){
        $this->db
            ->join('anggota','anggota.ID_ANGGOTA = peminjaman.ID_ANGGOTA','left')
            ->join('admin','admin.ID_ADMIN = peminjaman.ID_ADMIN','left')
            ->where('peminjaman.STATS','Sudah Kembali')
            ->order_by('peminjaman.TGL_PINJAM','ASC');
        if($tgl_awal && $tgl_akhir){
            $this->db->where('peminjaman.TGL_PINJAM >=', $tgl_awal)
                     ->where('peminjaman.TGL_PINJAM <=', $tgl_akhir);
        }
        return $this->db->get('peminjaman')->result();
    }
}
