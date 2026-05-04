<?php
 class Barang extends CI_Controller {

   public function __construct() {
      parent::__construct();
      $this->load->model('Barang_model');
      $this->load->helper('url');
   }

   // READ
   public function index() {
      $data['barang'] = $this->Barang_model->get_all();
      $this->load->view('barang/index', $data);
   }

   // CREATE FORM
   public function create() {
      $this->load->view('barang/form');
   }

   // INSERT
   public function store() {
      $data = [
         'kode_brg' => $this->input->post('kode_brg'),
         'nama_brg' => $this->input->post('nama_brg'),
          'kategori' => $this->input->post('kategori'),
          'harga_satuan' => $this->input->post('harga_satuan'),
          'stok' => $this->input->post('stok'),
          'foto' => $_FILES['foto']['name']
      ];

     // Upload foto
     move_uploaded_file($_FILES['foto']['tmp_name'], 'uploads/'.$data['foto']);

     $this->Barang_model->insert($data);
     redirect('barang');
   }

   // EDIT FORM
   public function edit($kode) {
      $data['barang'] = $this->Barang_model->get_by_id($kode);
      $this->load->view('barang/form_edit', $data);
   }

   // UPDATE
   public function update($kode) {
       $data = [
            'nama_brg' => $this->input->post('nama_brg'),
             'kategori' => $this->input->post('kategori'),
             'harga_satuan' => $this->input->post('harga_satuan'),
             'stok' => $this->input->post('stok'),
        ];

        if ($_FILES['foto']['name']) {
            $data['foto'] = $_FILES['foto']['name'];
            move_uploaded_file($_FILES['foto']['tmp_name'], 'uploads/'.$data['foto']);
         }

        $this->Barang_model->update($kode, $data);
        redirect('barang');
}

    // DELETE
    public function delete($kode) {
        $this->Barang_model->delete($kode);
        redirect('barang');
    }
}

