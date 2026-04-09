<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Peminjaman extends CI_Controller {

	public function __construct(){
		parent::__construct();
		$this->load->model('Peminjaman_model');
		if($this->session->userdata('logged_in') == false){
			redirect('welcome');
		}
	}

	public function index(){
		$this->load->model('Transaksi_model');
		$data = array(
			'title'			=> 'Peminjaman',
			'kode'			=> $this->Peminjaman_model->generateID(),
			'petugas'		=> $this->Peminjaman_model->getPetugas(),
			'anggota'		=> $this->Peminjaman_model->getAgtList(),
			'buku'			=> $this->Peminjaman_model->getBkuList(),
			'menungguList'	=> $this->Transaksi_model->getMenunggu(),
			'menungguKembaliList' => $this->Transaksi_model->getMenungguKembali(),
			'aktifList'		=> $this->Transaksi_model->getPeminjaman(),
			'primary_view'	=> 'transaksi/peminjaman_view'
		);
		$this->load->view('template_view', $data);
	}

	public function approve(){
		$this->load->model('Transaksi_model');
		$id = $this->input->get('id');
		if($this->Transaksi_model->approvePinjam($id)){
			$this->session->set_flashdata('announce','Peminjaman berhasil disetujui');
		} else {
			$this->session->set_flashdata('announce','Gagal menyetujui peminjaman');
		}
		redirect('peminjaman');
	}

	public function tolak(){
		$this->load->model('Transaksi_model');
		$id = $this->input->get('id');
		if($this->Transaksi_model->tolakPinjam($id)){
			$this->session->set_flashdata('announce','Peminjaman berhasil ditolak');
		} else {
			$this->session->set_flashdata('announce','Gagal menolak peminjaman');
		}
		redirect('peminjaman');
	}

	public function konfirmasiKembali(){
		$this->load->model('Transaksi_model');
		$id = $this->input->get('id');
		if($this->Transaksi_model->konfirmasiKembali($id)){
			$this->session->set_flashdata('announce','Pengembalian berhasil dikonfirmasi');
		} else {
			$this->session->set_flashdata('announce','Gagal mengkonfirmasi pengembalian');
		}
		redirect('peminjaman');
	}

	public function cekStats(){
		// Debug - cek kolom STATS di tabel peminjaman
		$result = $this->db->query("SHOW COLUMNS FROM peminjaman LIKE 'STATS'")->row();
		echo '<b>Tipe kolom STATS:</b> ' . $result->Type . '<br><br>';

		// Alter kolom STATS jadi VARCHAR agar bisa terima nilai apapun
		$this->db->query("ALTER TABLE peminjaman MODIFY COLUMN STATS VARCHAR(50) DEFAULT 'Belum Kembali'");
		echo '<b>Kolom STATS berhasil diubah ke VARCHAR(50)</b><br><br>';

		// Tampilkan semua data peminjaman
		$list = $this->db->join('anggota','anggota.ID_ANGGOTA = peminjaman.ID_ANGGOTA','left')
						 ->get('peminjaman')->result();
		echo '<b>Data peminjaman:</b><pre>';
		foreach($list as $p){
			echo 'ID: '.$p->ID_PINJAM.' | ANGGOTA: '.$p->FULL_NAME.' | STATS: '.$p->STATS."\n";
		}
		echo '</pre>';
	}

	public function searchAgtName(){
		$kode = $this->input->post('id');
        $anggota = $this->Peminjaman_model->cariAnggota($kode);
        if($anggota->num_rows() > 0){
            $agt = $anggota->row_array();
            echo $agt['FULL_NAME'];
        }
	}

	public function searchBookTitle(){
		$kode = $this->input->post('id');
        $judul = $this->Peminjaman_model->cariJudul($kode);
        if($judul->num_rows() > 0){
            $jdl = $judul->row_array();
            echo $jdl['TITLE'];
        }
	}

	public function searchBookAuthor(){
		$kode = $this->input->post('id');
        $judul = $this->Peminjaman_model->cariJudul($kode);
        if($judul->num_rows() > 0){
            $jdl = $judul->row_array();
            echo $jdl['AUTHOR'];
        }
	}

	public function submit(){
		if($this->input->post('submit')){
			$this->form_validation->set_rules('slcAgta', 'Kode anggota', 'trim|required');
			$this->form_validation->set_rules('slcBookCode1', 'Kode buku', 'trim|required');
			$this->form_validation->set_rules('tbDateStart', 'Tanggal pinjam', 'trim|required');
			$this->form_validation->set_rules('tbDateEnd', 'Batas kembali', 'trim|required');

			if ($this->form_validation->run() == true) {
				if($this->Peminjaman_model->insert() == true){
					$this->session->set_flashdata('announce', 'Berhasil menyimpan data');
					redirect('peminjaman');
				}else{
					$this->session->set_flashdata('announce', 'Gagal menyimpan data');
					redirect('peminjaman');
				}
			} else {
				$this->session->set_flashdata('announce', validation_errors());
				redirect('peminjaman');
			}
		}
	}
}

/* End of file Peminjaman.php */
/* Location: ./application/controllers/Peminjaman.php */