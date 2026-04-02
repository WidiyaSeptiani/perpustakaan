<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Login extends CI_Controller {

    public function __construct(){
        parent::__construct();
        $this->load->model('Login_model');
        if($this->Login_model->accountCheck() == true){
            redirect('setup');
        }
        // Sudah login sebagai admin/petugas
        if($this->session->userdata('logged_in') == true){
            redirect('dashboard');
        }
        // Sudah login sebagai anggota
        if($this->session->userdata('user_logged_in') == true){
            redirect('user/dashboard');
        }
    }

    public function index(){
        $this->load->view('login_view');
    }

    public function dologin(){
        if(!$this->input->post('login')){
            redirect('login');
            return;
        }

        $this->form_validation->set_rules('username', 'Username/Email', 'trim|required');
        $this->form_validation->set_rules('password', 'Password', 'trim|required');

        if($this->form_validation->run() !== true){
            $this->session->set_flashdata('announce', validation_errors());
            redirect('login');
            return;
        }

        $username = trim($this->input->post('username'));
        $password = $this->input->post('password');

        // 1. Cek tabel admin (superadmin & petugas)
        $admin = $this->db->where('USERNAME', $username)
                          ->where('PASSWORD', md5($password))
                          ->get('admin')->row();

        if($admin){
            $this->session->set_userdata(array(
                'username'  => $admin->USERNAME,
                'logged_in' => true,
                'role'      => $admin->ROLE
            ));
            // Update last login
            $this->db->set('LAST_LOGIN', date('d-m-Y H:i:s'))
                     ->where('ID_ADMIN', $admin->ID_ADMIN)
                     ->update('admin');
            redirect('dashboard');
            return;
        }

        // 2. Cek tabel anggota (user)
        if($this->db->field_exists('EMAIL', 'anggota') && $this->db->field_exists('PASSWORD', 'anggota')){
            $anggota = $this->db->where('EMAIL', $username)
                                ->where('PASSWORD', md5($password))
                                ->get('anggota')->row();
            if(!$anggota){
                // Coba juga dengan ID_ANGGOTA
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
        }

        // Tidak ditemukan di mana pun
        $this->session->set_flashdata('announce', 'Username/email atau password salah');
        redirect('login');
    }
}
