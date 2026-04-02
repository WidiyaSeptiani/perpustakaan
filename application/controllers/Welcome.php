<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Welcome extends CI_Controller {

	public function __construct(){
		parent::__construct();
		$this->load->model('Setup_model');
	}

	public function index(){
		if($this->Setup_model->checkFirst() == true){
			redirect('setup');
		}

		// Cek login admin/petugas
		if($this->session->userdata('logged_in') == true){
			redirect('dashboard');
		}

		// Cek login user/anggota
		if($this->session->userdata('user_logged_in') == true){
			redirect('user/dashboard');
		}

		// Belum login — tampilkan halaman pilih login
		$this->load->view('welcome_message');
	}
}
