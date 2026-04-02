<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Laporan extends CI_Controller {

    public function __construct(){
        parent::__construct();
        $this->load->model('Laporan_model');
        if($this->session->userdata('logged_in') == false){
            redirect('welcome');
        }
    }

    public function index(){
        $data = array(
            'title'         => 'Laporan',
            'primary_view'  => 'laporan/laporan_view'
        );
        $this->load->view('template_view', $data);
    }

    public function cetakBuku(){
        $data['list'] = $this->Laporan_model->getBuku();
        $data['title'] = 'Laporan Data Buku';
        $this->load->view('laporan/cetak_buku_view', $data);
    }

    public function cetakPeminjaman(){
        $tgl_awal  = $this->input->get('tgl_awal');
        $tgl_akhir = $this->input->get('tgl_akhir');
        $data['list']      = $this->Laporan_model->getPeminjaman($tgl_awal, $tgl_akhir);
        $data['title']     = 'Laporan Data Peminjaman';
        $data['tgl_awal']  = $tgl_awal;
        $data['tgl_akhir'] = $tgl_akhir;
        $this->load->view('laporan/cetak_peminjaman_view', $data);
    }

    public function cetakPengembalian(){
        $tgl_awal  = $this->input->get('tgl_awal');
        $tgl_akhir = $this->input->get('tgl_akhir');
        $data['list']      = $this->Laporan_model->getPengembalian($tgl_awal, $tgl_akhir);
        $data['title']     = 'Laporan Data Pengembalian';
        $data['tgl_awal']  = $tgl_awal;
        $data['tgl_akhir'] = $tgl_akhir;
        $this->load->view('laporan/cetak_pengembalian_view', $data);
    }
}
