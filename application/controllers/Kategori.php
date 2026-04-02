<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Kategori extends CI_Controller {

    public function __construct(){
        parent::__construct();
        $this->load->model('Kategori_model');
        if($this->session->userdata('logged_in') == false){
            redirect('welcome');
        }
    }

    public function index(){
        $data = array(
            'title'         => 'Kategori Buku',
            'primary_view'  => 'kategori/kategori_view',
            'list'          => $this->Kategori_model->getList(),
            'total'         => $this->Kategori_model->getCount()
        );
        $this->load->view('template_view', $data);
    }

    public function add(){
        $data = array(
            'title'         => 'Tambah Kategori',
            'primary_view'  => 'kategori/add_kategori_view'
        );
        $this->load->view('template_view', $data);
    }

    public function submit(){
        if($this->input->post('submit')){
            $this->form_validation->set_rules('nama_kategori','Nama Kategori','trim|required');
            if($this->form_validation->run() == true){
                if($this->Kategori_model->insert() == true){
                    $this->session->set_flashdata('announce','Berhasil menyimpan data');
                } else {
                    $this->session->set_flashdata('announce','Gagal menyimpan data');
                }
            } else {
                $this->session->set_flashdata('announce', validation_errors());
            }
            redirect('kategori/add');
        }
    }

    public function edit(){
        $id = $this->input->get('id');
        $data = array(
            'title'         => 'Edit Kategori',
            'primary_view'  => $this->Kategori_model->checkAvailability($id) ? 'kategori/edit_kategori_view' : '404_view',
            'detail'        => $this->Kategori_model->getDetail($id)
        );
        $this->load->view('template_view', $data);
    }

    public function submitEdit(){
        if($this->input->post('submit')){
            $this->form_validation->set_rules('nama_kategori','Nama Kategori','trim|required');
            $id = $this->input->post('id');
            if($this->form_validation->run() == true){
                if($this->Kategori_model->update($id) == true){
                    $this->session->set_flashdata('announce','Berhasil menyimpan data');
                } else {
                    $this->session->set_flashdata('announce','Gagal menyimpan data');
                }
            } else {
                $this->session->set_flashdata('announce', validation_errors());
            }
            redirect('kategori/edit?id='.$id);
        }
    }

    public function delete(){
        $id = $this->input->get('id');
        if($this->Kategori_model->delete($id) == true){
            $this->session->set_flashdata('announce','Berhasil menghapus data');
        } else {
            $this->session->set_flashdata('announce','Gagal menghapus data');
        }
        redirect('kategori');
    }
}
