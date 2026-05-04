<?php
class Pelanggan extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Pelanggan_model');
        $this->load->helper('url');
    }

    public function index() {
        $data['pelanggan'] = $this->Pelanggan_model->get_all();
        $this->load->view('pelanggan/index', $data);
    }

    public function create() {
        $this->load->view('pelanggan/form');
    }

    public function store() {
        $data = [
            'kode_pelanggan'  => $this->input->post('kode_pelanggan'),
            'nama_pelanggan'  => $this->input->post('nama_pelanggan'),
            'alamat'          => $this->input->post('alamat'),
            'no_hp'           => $this->input->post('no_hp'),
            'keterangan'      => $this->input->post('keterangan'),
        ];
        $this->Pelanggan_model->insert($data);
        redirect('pelanggan');
    }

    public function edit($kode) {
        $data['pelanggan'] = $this->Pelanggan_model->get_by_id($kode);
        $this->load->view('pelanggan/form_edit', $data);
    }

    public function update($kode) {
        $data = [
            'nama_pelanggan'  => $this->input->post('nama_pelanggan'),
            'alamat'          => $this->input->post('alamat'),
            'no_hp'           => $this->input->post('no_hp'),
            'keterangan'      => $this->input->post('keterangan'),
        ];
        $this->Pelanggan_model->update($kode, $data);
        redirect('pelanggan');
    }

    public function delete($kode) {
        $this->Pelanggan_model->delete($kode);
        redirect('pelanggan');
    }
}
