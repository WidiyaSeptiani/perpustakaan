<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User extends CI_Controller {

    public function __construct(){
        parent::__construct();
        $this->load->model('User_model');
    }

    private function cekLogin(){
        if(!$this->session->userdata('user_logged_in')){
            redirect('user/login');
        }
    }

    // ── LOGIN ──────────────────────────────────────────
    public function login(){
        if($this->session->userdata('user_logged_in')){
            redirect('user/dashboard');
        }
        // Semua login sekarang di satu halaman
        redirect('login');
    }

    public function doLogin(){
        if($this->input->post('login')){
            $email = $this->input->post('email');
            $psw   = $this->input->post('password');
            $row   = $this->User_model->loginByEmail($email, $psw);
            if($row){
                $this->session->set_userdata(array(
                    'user_logged_in' => true,
                    'user_id'        => $row->ID_ANGGOTA,
                    'user_name'      => $row->FULL_NAME
                ));
                redirect('user/dashboard');
            } else {
                $this->session->set_flashdata('announce','Email atau password salah');
                redirect('user/login');
            }
        } else {
            redirect('user/login');
        }
    }

    // ── REGISTER ───────────────────────────────────────
    public function register(){
        if($this->session->userdata('user_logged_in')){
            redirect('user/dashboard');
        }
        $this->load->view('user/register_user_view');
    }

    public function doRegister(){
        if(!$this->input->post('register')){
            redirect('login');
            return;
        }

        $this->form_validation->set_rules('nama',     'Nama Lengkap', 'trim|required');
        $this->form_validation->set_rules('email',    'Email',        'trim|required|valid_email');
        $this->form_validation->set_rules('password', 'Password',     'trim|required|min_length[6]');
        $this->form_validation->set_rules('cpassword','Konfirmasi Password', 'trim|required|matches[password]');

        if($this->form_validation->run() !== true){
            $this->session->set_flashdata('announce', strip_tags(validation_errors()));
            $this->session->set_flashdata('tab', 'register');
            redirect('login');
            return;
        }

        $email = trim($this->input->post('email'));
        if($this->User_model->cekEmail($email)){
            $this->session->set_flashdata('announce', 'Email sudah terdaftar, silakan login');
            $this->session->set_flashdata('tab', 'register');
            redirect('login');
            return;
        }

        $id = $this->User_model->register();
        if($id){
            $anggota = $this->db->where('ID_ANGGOTA', $id)->get('anggota')->row();
            $this->session->set_userdata(array(
                'user_logged_in' => true,
                'user_id'        => $anggota->ID_ANGGOTA,
                'user_name'      => $anggota->FULL_NAME
            ));
            redirect('user/dashboard');
        } else {
            $this->session->set_flashdata('announce', 'Registrasi gagal, coba lagi');
            $this->session->set_flashdata('tab', 'register');
            redirect('login');
        }
    }

    public function logout(){
        $this->session->unset_userdata(array('user_logged_in','user_id','user_name'));
        redirect('login');
    }

    // ── DASHBOARD ──────────────────────────────────────
    public function dashboard(){
        $this->cekLogin();
        $id = $this->session->userdata('user_id');
        $data = array(
            'title'      => 'Dashboard',
            'pinjamList' => $this->User_model->getPeminjamanUser($id),
            'totalBuku'  => $this->db->count_all('buku'),
        );
        $this->load->view('user/template_user_view', $data + array('content_view'=>'user/dashboard_user_view'));
    }

    // ── KATALOG ────────────────────────────────────────
    public function katalog(){
        $this->cekLogin();
        $search   = $this->input->get('search') ?? '';
        $kategori = $this->input->get('kategori') ?? '';
        $data = array(
            'title'       => 'Katalog Buku',
            'list'        => $this->User_model->getKatalog($search, $kategori),
            'kategoriList'=> $this->User_model->getKategoriList(),
            'search'      => $search,
            'kategori'    => $kategori,
        );
        $this->load->view('user/template_user_view', $data + array('content_view'=>'user/katalog_view'));
    }

    public function detailBuku(){
        $this->cekLogin();
        $id  = $this->input->get('id');
        $buku = $this->User_model->getBukuDetail($id);
        if(!$buku){ redirect('user/katalog'); }
        $id_anggota = $this->session->userdata('user_id');
        $data = array(
            'title'          => $buku->TITLE,
            'buku'           => $buku,
            'ulasanList'     => $this->User_model->getUlasanBuku($id),
            'sudahPinjam'    => $this->User_model->sudahPinjamBuku($id_anggota, $id),
            'sedangMeminjam' => $this->User_model->sedangMeminjam($id_anggota, $id),
            'menunggu'       => $this->User_model->statusPinjamBuku($id_anggota, $id),
        );
        $this->load->view('user/template_user_view', $data + array('content_view'=>'user/detail_buku_view'));
    }

    public function ulasanBuku(){
        $this->cekLogin();
        $id_buku    = $this->input->get('id');
        $id_anggota = $this->session->userdata('user_id');

        if(!$id_buku){
            redirect('user/peminjaman');
            return;
        }

        $buku = $this->User_model->getBukuDetail($id_buku);
        if(!$buku){
            $this->session->set_flashdata('announce','Buku tidak ditemukan');
            redirect('user/peminjaman');
            return;
        }

        $data = array(
            'title'        => 'Tulis Ulasan',
            'buku'         => $buku,
            'ulasanList'   => $this->User_model->getUlasanBuku($id_buku),
            'content_view' => 'user/ulasan_buku_view'
        );
        $this->load->view('user/template_user_view', $data);
    }

    public function pinjam(){
        $this->cekLogin();
        $id_buku    = $this->input->post('id_buku');
        $id_anggota = $this->session->userdata('user_id');

        $buku = $this->User_model->getBukuDetail($id_buku);
        if(!$buku || ($buku->QTY - $buku->KELUAR) <= 0){
            $this->session->set_flashdata('announce_error', 'Stok buku tidak tersedia');
            redirect('user/detailBuku?id='.$id_buku);
            return;
        }
        if($this->User_model->sedangMeminjam($id_anggota, $id_buku)){
            $status = $this->User_model->statusPinjamBuku($id_anggota, $id_buku);
            if($status == 'Menunggu Persetujuan'){
                $this->session->set_flashdata('announce_error', 'Peminjaman Anda sedang menunggu persetujuan');
            } else {
                $this->session->set_flashdata('announce_error', 'Buku ini sedang Anda pinjam');
            }
            redirect('user/detailBuku?id='.$id_buku);
            return;
        }
        $id_pinjam = $this->User_model->pinjamBuku($id_anggota, $id_buku);
        if($id_pinjam){
            $this->session->set_flashdata('announce_success', 'Peminjaman berhasil! Kode: <strong>'.$id_pinjam.'</strong>');
        } else {
            $this->session->set_flashdata('announce_error', 'Peminjaman gagal, coba lagi');
        }
        redirect('user/detailBuku?id='.$id_buku);
    }

    // ── PEMINJAMAN ─────────────────────────────────────
    public function peminjaman(){
        $this->cekLogin();
        $id = $this->session->userdata('user_id');
        $data = array(
            'title'      => 'Riwayat Peminjaman',
            'pinjamList' => $this->User_model->getPeminjamanUser($id),
        );
        $this->load->view('user/template_user_view', $data + array('content_view'=>'user/peminjaman_user_view'));
    }

    public function ajukanKembali(){
        $this->cekLogin();
        $id_pinjam  = $this->input->get('id');
        $id_anggota = $this->session->userdata('user_id');

        // Pastikan kolom STATS bisa terima nilai baru
        $this->db->query("ALTER TABLE peminjaman MODIFY COLUMN STATS VARCHAR(50) DEFAULT 'Belum Kembali'");

        $pinjam = $this->db->where('ID_PINJAM', $id_pinjam)
                           ->where('ID_ANGGOTA', $id_anggota)
                           ->where('STATS', 'Belum Kembali')
                           ->get('peminjaman')->row();

        if($pinjam){
            $this->db->set('STATS', 'Menunggu Konfirmasi Kembali')
                     ->where('ID_PINJAM', $id_pinjam)
                     ->update('peminjaman');
            $this->session->set_flashdata('announce_success', 'Pengajuan pengembalian berhasil dikirim. Tunggu konfirmasi petugas.');
        } else {
            $this->session->set_flashdata('announce', 'Gagal mengajukan pengembalian.');
        }
        redirect('user/peminjaman');
    }
    public function profile(){
        $this->cekLogin();
        $id = $this->session->userdata('user_id');
        $detail = $this->User_model->getDetail($id);
        if(!$detail){
            redirect('user/dashboard');
            return;
        }
        $data = array(
            'title'       => 'Profil Saya',
            'detail'      => $detail,
            'content_view'=> 'user/profile_user_view'
        );
        $this->load->view('user/template_user_view', $data);
    }

    public function editProfile(){
        $this->cekLogin();
        $id = $this->session->userdata('user_id');
        $detail = $this->User_model->getDetail($id);
        if(!$detail){
            redirect('user/dashboard');
            return;
        }
        $data = array(
            'title'       => 'Edit Profil',
            'detail'      => $detail,
            'content_view'=> 'user/edit_profile_user_view'
        );
        $this->load->view('user/template_user_view', $data);
    }

    public function saveProfile(){
        $this->cekLogin();
        if(!$this->input->post('submit')){
            redirect('user/profile');
            return;
        }

        $this->form_validation->set_rules('fullname', 'Nama Lengkap', 'trim|required');
        $this->form_validation->set_rules('telp', 'No. Telepon', 'trim|required|numeric');
        $this->form_validation->set_rules('alamat', 'Alamat', 'trim|required');
        $this->form_validation->set_rules('email', 'Email', 'trim|required|valid_email');

        if($this->form_validation->run() !== true){
            $this->session->set_flashdata('announce', strip_tags(validation_errors()));
            redirect('user/editProfile');
            return;
        }

        $id = $this->session->userdata('user_id');
        $uploadData = null;
        if(!empty($_FILES['foto']['name'])){
            $config['upload_path']   = './assets/images/upload/anggota/';
            $config['allowed_types'] = 'gif|jpg|jpeg|png';
            $config['max_size']      = '2000';
            $this->load->library('upload', $config);

            if($this->upload->do_upload('foto')){
                $uploadData = $this->upload->data();
            } else {
                $this->session->set_flashdata('announce', strip_tags($this->upload->display_errors()));
                redirect('user/editProfile');
                return;
            }
        }

        if($this->User_model->updateProfile($id, $uploadData)){
            $this->session->set_flashdata('announce', 'Profil berhasil diperbarui.');
        } else {
            $this->session->set_flashdata('announce', 'Tidak ada perubahan data atau terjadi kesalahan.');
        }
        redirect('user/profile');
    }
    // ── CETAK BUKTI ────────────────────────────────────
    public function cetakBukti(){
        $this->cekLogin();
        $id_pinjam  = $this->input->get('id');
        $id_anggota = $this->session->userdata('user_id');
        $pinjam = $this->User_model->getPeminjamanDetail($id_pinjam, $id_anggota);
        if(!$pinjam){ redirect('user/peminjaman'); }
        $data = array(
            'pinjam'   => $pinjam,
            'bukuList' => $this->User_model->getDetailBukuPinjam($id_pinjam),
            'anggota'  => $this->db->where('ID_ANGGOTA',$id_anggota)->get('anggota')->row(),
            'perpus'   => $this->db->get('perpus')->row(),
        );
        $this->load->view('user/cetak_bukti_view', $data);
    }

    // ── ULASAN ─────────────────────────────────────────
    public function ulasan(){
        $this->cekLogin();
        if($this->input->post('kirim_ulasan')){
            $id_anggota = $this->session->userdata('user_id');
            $id_buku    = $this->input->post('id_buku');

            // Buat tabel ulasan kalau belum ada
            if(!$this->db->table_exists('ulasan')){
                $this->db->query("CREATE TABLE `ulasan` (
                    `ID_ULASAN` INT AUTO_INCREMENT PRIMARY KEY,
                    `ID_ANGGOTA` VARCHAR(10) NOT NULL,
                    `ID_BUKU` VARCHAR(10) NOT NULL,
                    `RATING` TINYINT DEFAULT 5,
                    `ULASAN` TEXT,
                    `TGL_ULASAN` DATETIME
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8");
            }

            if($this->User_model->simpanUlasan($id_anggota, $id_buku)){
                $this->session->set_flashdata('announce','Ulasan berhasil disimpan');
            } else {
                $this->session->set_flashdata('announce_error','Gagal menyimpan ulasan');
            }
            redirect('user/detailBuku?id='.$id_buku);
        }
    }
}
