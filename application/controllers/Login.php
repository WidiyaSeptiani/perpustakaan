<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Login extends CI_Controller {

    public function __construct(){
        parent::__construct();
        $this->load->model('Login_model');
        if($this->Login_model->accountCheck() == true){
            redirect('setup');
        }
        if($this->session->userdata('logged_in') == true){
            redirect('dashboard');
        }
        if($this->session->userdata('user_logged_in') == true){
            redirect('user/dashboard');
        }
    }

    public function index(){
        $this->load->view('login_view');
    }

    // Reset password admin - akses sekali pakai
    public function resetAdmin(){
        $username = $this->input->get('u') ?: 'admin';
        $password = $this->input->get('p') ?: 'admin123';
        
        $cek = $this->db->where('USERNAME', $username)->get('admin')->row();
        if($cek){
            $this->db->where('USERNAME', $username)
                     ->update('admin', array('PASSWORD' => md5($password)));
            echo 'Password untuk username <b>'.$username.'</b> berhasil direset menjadi: <b>'.$password.'</b>';
            echo '<br>md5: ' . md5($password);
            echo '<br><a href="'.base_url().'login">Klik di sini untuk login</a>';
        } else {
            echo 'Username <b>'.$username.'</b> tidak ditemukan.<br>';
            echo '<b>Daftar username admin:</b><br>';
            $admins = $this->db->get('admin')->result();
            foreach($admins as $a){
                echo '- ' . $a->USERNAME . ' ('. $a->ROLE .')<br>';
            }
        }
    }

    public function dologin(){
        if(!$this->input->post('login')){
            redirect('login');
            return;
        }

        $username = trim($this->input->post('username'));
        $password = $this->input->post('password');

        if(empty($username) || empty($password)){
            $this->session->set_flashdata('announce', 'Email/username dan password wajib diisi');
            redirect('login');
            return;
        }

        // 1. Cek admin/petugas
        $admin = $this->db->where('USERNAME', $username)
                          ->where('PASSWORD', md5($password))
                          ->get('admin')->row();

        if($admin){
            $this->session->set_userdata(array(
                'username'  => $admin->USERNAME,
                'logged_in' => true,
                'role'      => $admin->ROLE
            ));
            $this->db->set('LAST_LOGIN', date('d-m-Y H:i:s'))
                     ->where('ID_ADMIN', $admin->ID_ADMIN)
                     ->update('admin');
            redirect('dashboard');
            return;
        }

        // 2. Pastikan kolom EMAIL & PASSWORD ada di tabel anggota
        if(!$this->db->field_exists('EMAIL', 'anggota')){
            $this->db->query("ALTER TABLE anggota ADD COLUMN EMAIL VARCHAR(100) DEFAULT NULL");
        }
        if(!$this->db->field_exists('PASSWORD', 'anggota')){
            $this->db->query("ALTER TABLE anggota ADD COLUMN PASSWORD VARCHAR(100) DEFAULT NULL");
        }

        // 3. Cek anggota via EMAIL
        $anggota = $this->db->where('EMAIL', $username)
                            ->where('PASSWORD', md5($password))
                            ->get('anggota')->row();

        // 4. Fallback cek via ID_ANGGOTA
        if(!$anggota){
            $anggota = $this->db->where('ID_ANGGOTA', $username)
                                ->where('PASSWORD', md5($password))
                                ->get('anggota')->row();
        }

        if($anggota){
            $this->session->set_userdata(array(
                'user_logged_in' => true,
                'user_id'        => $anggota->ID_ANGGOTA,
                'user_name'      => $anggota->FULL_NAME
            ));
            redirect('user/dashboard');
            return;
        }

        $this->session->set_flashdata('announce', 'Email atau password salah');
        redirect('login');
    }
}
