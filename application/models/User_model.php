<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User_model extends CI_Model {

    public function login($username, $password){
        $query = $this->db->where('ID_ANGGOTA', $username)
                          ->where('PASSWORD', md5($password))
                          ->get('anggota');
        if($query->num_rows() > 0){
            return $query->row();
        }
        return false;
    }

    public function loginByEmail($email, $password){
        $query = $this->db->where('EMAIL', $email)
                          ->where('PASSWORD', md5($password))
                          ->get('anggota');
        if($query->num_rows() > 0){
            return $query->row();
        }
        return false;
    }

    public function cekEmail($email){
        // Pastikan kolom EMAIL ada
        if(!$this->db->field_exists('EMAIL', 'anggota')){
            return false; // Jika belum ada kolom, anggap email belum terdaftar
        }
        return $this->db->where('EMAIL', $email)->get('anggota')->num_rows() > 0;
    }

    public function register(){
        // Pastikan kolom EMAIL & PASSWORD ada
        if(!$this->db->field_exists('EMAIL', 'anggota')){
            $this->db->query("ALTER TABLE anggota ADD COLUMN EMAIL VARCHAR(100) DEFAULT NULL");
        }
        if(!$this->db->field_exists('PASSWORD', 'anggota')){
            $this->db->query("ALTER TABLE anggota ADD COLUMN PASSWORD VARCHAR(100) DEFAULT NULL");
        }

        $id = $this->generateID();
        $data = array(
            'ID_ANGGOTA' => $id,
            'FULL_NAME'  => $this->input->post('nama'),
            'TMP_LAHIR'  => $this->input->post('tmp_lahir') ?: '-',
            'TGL_LAHIR'  => $this->input->post('tgl_lahir') ?: date('Y-m-d'),
            'GENDER'     => $this->input->post('gender') ?: 'L',
            'TELP'       => $this->input->post('telp') ?: '-',
            'ALAMAT'     => $this->input->post('alamat') ?: '-',
            'EMAIL'      => $this->input->post('email'),
            'PASSWORD'   => md5($this->input->post('password')),
            'FOTO'       => 'default.png',
            'D_CREATED'  => date('Ymd')
        );

        // Jika kolom ID_ADMIN ada dan NOT NULL, isi dengan nilai default
        if($this->db->field_exists('ID_ADMIN', 'anggota')){
            $data['ID_ADMIN'] = '-';
        }

        $this->db->insert('anggota', $data);
        if($this->db->affected_rows() > 0) return $id;

        // Coba tanpa ID_ADMIN jika gagal
        unset($data['ID_ADMIN']);
        $this->db->insert('anggota', $data);
        if($this->db->affected_rows() > 0) return $id;

        return false;
    }

    private function generateID(){
        $query = $this->db->order_by('ID_ANGGOTA','DESC')->limit(1)->get('anggota')->row('ID_ANGGOTA');
        $lastNo = $query ? (int) substr($query, 3) : 0;
        return 'AGT' . sprintf('%03d', $lastNo + 1);
    }

    public function getKatalog($search = '', $kategori = ''){
        if($search != ''){
            $this->db->like('TITLE', $search)->or_like('AUTHOR', $search);
        }
        if($kategori != ''){
            $this->db->where('KATEGORI', $kategori);
        }
        return $this->db->order_by('TITLE','ASC')->get('buku')->result();
    }

    public function getKategoriList(){
        if(!$this->db->table_exists('kategori')) return array();
        return $this->db->order_by('NAMA_KATEGORI','ASC')->get('kategori')->result();
    }

    public function getBukuDetail($id){
        return $this->db->where('ID_BUKU', $id)->get('buku')->row();
    }

    public function getPeminjamanUser($id_anggota){
        $this->db->select('peminjaman.*, detail_pinjam.ID_DIPINJAM, detail_pinjam.ID_BUKU, detail_pinjam.TGL_KEMBALI, detail_pinjam.STATUS as STATUS_DETAIL, detail_pinjam.DENDA, buku.TITLE, buku.AUTHOR')
            ->join('detail_pinjam','detail_pinjam.ID_PINJAM = peminjaman.ID_PINJAM','inner')
            ->join('buku','buku.ID_BUKU = detail_pinjam.ID_BUKU','left')
            ->where('peminjaman.ID_ANGGOTA', $id_anggota)
            ->order_by('peminjaman.ID_PINJAM','DESC');
        return $this->db->get('peminjaman')->result();
    }

    public function getPeminjamanDetail($id_pinjam, $id_anggota){
        return $this->db->where('ID_PINJAM', $id_pinjam)
                        ->where('ID_ANGGOTA', $id_anggota)
                        ->get('peminjaman')->row();
    }

    public function getDetail($id){
        return $this->db->where('ID_ANGGOTA', $id)->get('anggota')->row();
    }

    public function updateProfile($id, $foto = null){
        $data = array(
            'FULL_NAME' => $this->input->post('fullname'),
            'EMAIL'     => $this->input->post('email'),
            'TELP'      => $this->input->post('telp'),
            'ALAMAT'    => $this->input->post('alamat')
        );
        if($foto && !empty($foto['file_name'])){
            $data['FOTO'] = $foto['file_name'];
        }
        $this->db->where('ID_ANGGOTA', $id)->update('anggota', $data);
        return $this->db->affected_rows() > 0;
    }

    public function getDetailBukuPinjam($id_pinjam){
        return $this->db->select('detail_pinjam.*, buku.TITLE, buku.AUTHOR')
                        ->join('buku','buku.ID_BUKU = detail_pinjam.ID_BUKU','left')
                        ->where('detail_pinjam.ID_PINJAM', $id_pinjam)
                        ->get('detail_pinjam')->result();
    }

    public function getUlasanBuku($id_buku){
        if(!$this->db->table_exists('ulasan')) return array();
        return $this->db->select('ulasan.*, anggota.FULL_NAME')
                        ->join('anggota','anggota.ID_ANGGOTA = ulasan.ID_ANGGOTA','left')
                        ->where('ulasan.ID_BUKU', $id_buku)
                        ->order_by('ulasan.TGL_ULASAN','DESC')
                        ->get('ulasan')->result();
    }

    public function simpanUlasan($id_anggota, $id_buku){
        if(!$this->db->table_exists('ulasan')){
            $this->db->query("CREATE TABLE IF NOT EXISTS `ulasan` (
                `ID_ULASAN` INT AUTO_INCREMENT PRIMARY KEY,
                `ID_ANGGOTA` VARCHAR(10) NOT NULL,
                `ID_BUKU` VARCHAR(10) NOT NULL,
                `RATING` TINYINT DEFAULT 5,
                `ULASAN` TEXT,
                `TGL_ULASAN` DATETIME
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8");
        }
        $cek = $this->db->where('ID_ANGGOTA',$id_anggota)->where('ID_BUKU',$id_buku)->get('ulasan');
        if($cek->num_rows() > 0){
            $this->db->where('ID_ANGGOTA',$id_anggota)->where('ID_BUKU',$id_buku)->update('ulasan', array(
                'RATING'     => $this->input->post('rating'),
                'ULASAN'     => $this->input->post('ulasan'),
                'TGL_ULASAN' => date('Y-m-d H:i:s')
            ));
        } else {
            $this->db->insert('ulasan', array(
                'ID_ANGGOTA' => $id_anggota,
                'ID_BUKU'    => $id_buku,
                'RATING'     => $this->input->post('rating'),
                'ULASAN'     => $this->input->post('ulasan'),
                'TGL_ULASAN' => date('Y-m-d H:i:s')
            ));
        }
        return $this->db->affected_rows() > 0;
    }

    public function sudahPinjamBuku($id_anggota, $id_buku){
        return $this->db->select('detail_pinjam.ID_DIPINJAM')
                        ->join('peminjaman','peminjaman.ID_PINJAM = detail_pinjam.ID_PINJAM','left')
                        ->where('peminjaman.ID_ANGGOTA', $id_anggota)
                        ->where('detail_pinjam.ID_BUKU', $id_buku)
                        ->where('detail_pinjam.STATUS', 'Sudah Kembali')
                        ->get('detail_pinjam')->num_rows() > 0;
    }

    public function sedangMeminjam($id_anggota, $id_buku){
        return $this->db->select('detail_pinjam.ID_DIPINJAM')
                        ->join('peminjaman','peminjaman.ID_PINJAM = detail_pinjam.ID_PINJAM','left')
                        ->where('peminjaman.ID_ANGGOTA', $id_anggota)
                        ->where('detail_pinjam.ID_BUKU', $id_buku)
                        ->where_in('detail_pinjam.STATUS', array('Belum Kembali','Menunggu Persetujuan'))
                        ->get('detail_pinjam')->num_rows() > 0;
    }

    // Kembalikan status aktif: 'Menunggu Persetujuan', 'Belum Kembali', atau null
    public function statusPinjamBuku($id_anggota, $id_buku){
        $row = $this->db->select('detail_pinjam.STATUS')
                        ->join('peminjaman','peminjaman.ID_PINJAM = detail_pinjam.ID_PINJAM','left')
                        ->where('peminjaman.ID_ANGGOTA', $id_anggota)
                        ->where('detail_pinjam.ID_BUKU', $id_buku)
                        ->where_in('detail_pinjam.STATUS', array('Belum Kembali','Menunggu Persetujuan'))
                        ->order_by('detail_pinjam.ID_DIPINJAM','DESC')
                        ->limit(1)
                        ->get('detail_pinjam')->row();
        return $row ? $row->STATUS : null;
    }

    public function pinjamBuku($id_anggota, $id_buku){
        $last = $this->db->order_by('ID_PINJAM','DESC')->limit(1)->get('peminjaman')->row('ID_PINJAM');
        $today = date('ymd');
        if($last){
            $lastDate = substr($last, 1, 6);
            $lastNum  = (int) substr($last, -3);
            $nowNum   = ($today === $lastDate) ? $lastNum + 1 : 1;
        } else {
            $nowNum = 1;
        }
        $id_pinjam = 'P' . $today . sprintf('%03d', $nowNum);
        $id_admin  = $this->db->order_by('ID_ADMIN','ASC')->limit(1)->get('admin')->row('ID_ADMIN');

        // Status: Menunggu Persetujuan (belum disetujui admin)
        $this->db->insert('peminjaman', array(
            'ID_PINJAM'  => $id_pinjam,
            'ID_ANGGOTA' => $id_anggota,
            'ID_ADMIN'   => $id_admin,
            'TGL_PINJAM' => date('Y-m-d'),
            'JML_BUKU'   => 1,
            'STATS'      => 'Menunggu Persetujuan'
        ));

        $this->db->insert('detail_pinjam', array(
            'ID_PINJAM'   => $id_pinjam,
            'ID_BUKU'     => $id_buku,
            'TGL_KEMBALI' => null,
            'DENDA'       => 0,
            'STATUS'      => 'Menunggu Persetujuan'
        ));

        return $this->db->affected_rows() > 0 ? $id_pinjam : false;
    }
}
