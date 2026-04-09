<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends CI_Controller {

	public function __construct(){
		parent::__construct();
		$this->load->model('Dashboard_model');
		$this->load->model('Profile_model');
		if($this->session->userdata('logged_in') == false){
			redirect('login?dst=dashboard');
		}
	}

	public function index(){
		// Bersihkan session announce lama yang mungkin tersisa
		$this->session->unset_userdata('announce');

		$data = array(
			'title'			=> 'Dashboard',
			'agtCount'		=> $this->Dashboard_model->getAgtCount(),
			'bkCount'		=> $this->Dashboard_model->getBookCount(),
			'pnjCount'		=> $this->Dashboard_model->getPinjamCount(),
			'kmbCount'		=> $this->Dashboard_model->getKmbCount(),
			'terlambat'		=> $this->Dashboard_model->getTerlambat(),
			'recentPinjam'	=> $this->Dashboard_model->getRecentPinjam(),
		);

		if($this->session->userdata('role') == 'superadmin'){
			$data['primary_view'] = 'dashboard_view';
		} else {
			$data['primary_view'] = 'dashboard_view';
		}

		$this->load->view('template_view', $data);
	}

	public function logout(){
		$data = array(
			'username'	=> '',
			'logged_in'	=> false,
			'role'		=> ''
		);

		$this->session->sess_destroy();
		redirect('welcome');
	}

	public function profile(){
		$uname = $this->input->get('usr');
		if(empty($uname)){
			$uname = $this->session->userdata('username');
		}

		$detail = $this->Profile_model->getDetailByUsername($uname);
		if(empty($detail)){
			$this->load->view('full_404_view');
			return;
		}

		$data = array(
			'title' 		=> 'Profil Saya',
			'primary_view' 	=> 'profile/profile_view',
			'detail' 	=> $detail,
		);
		$this->load->view('template_view', $data);
	}

}

/* End of file Dashboard.php */
/* Location: ./application/controllers/Dashboard.php */