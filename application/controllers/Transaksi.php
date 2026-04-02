<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Transaksi extends CI_Controller {

	public function __construct(){
		parent::__construct();
		$this->load->model('Transaksi_model');
		if($this->session->userdata('logged_in') == false){
			redirect('welcome');
		}
	}

	public function index(){
		$data = array(
			'title'			=> 'Transaksi',
			'primary_view'	=> 'transaksi/transaksi_view',
			'total'			=> $this->Transaksi_model->getTotal(),
			'pmnList'		=> $this->Transaksi_model->getPeminjaman(),
			'pmbList'		=> $this->Transaksi_model->getPengembalian(),
			'menungguList'	=> $this->Transaksi_model->getMenunggu()
		);
		$this->load->view('template_view', $data);
	}

	public function approve(){
		$id = $this->input->get('id');
		if($this->Transaksi_model->approvePinjam($id)){
			$this->session->set_flashdata('announce','Peminjaman berhasil disetujui');
		} else {
			$this->session->set_flashdata('announce','Gagal menyetujui peminjaman');
		}
		redirect('transaksi');
	}

	public function tolak(){
		$id = $this->input->get('id');
		if($this->Transaksi_model->tolakPinjam($id)){
			$this->session->set_flashdata('announce','Peminjaman berhasil ditolak');
		} else {
			$this->session->set_flashdata('announce','Gagal menolak peminjaman');
		}
		redirect('transaksi');
	}

	public function detail(){
		$id = $this->input->post('id');
		$data['detail'] = $this->Transaksi_model->getDetailPinjam($id);
		$data['buku']   = $this->Transaksi_model->getBukuPinjam($id);
		$this->load->view('transaksi/detail_transaksi_view', $data);
	}

	public function konfirmasi(){
		if($this->session->userdata('role') != 'superadmin'){
			$this->load->view('full_401_view'); return;
		}
		$id = $this->input->get('id');
		if($this->Transaksi_model->konfirmasiPeminjaman($id)){
			$this->session->set_flashdata('announce','Peminjaman berhasil dikonfirmasi');
		} else {
			$this->session->set_flashdata('announce','Gagal mengkonfirmasi peminjaman');
		}
		redirect('transaksi');
	}

}

/* End of file Transaksi.php */
/* Location: ./application/controllers/Transaksi.php */