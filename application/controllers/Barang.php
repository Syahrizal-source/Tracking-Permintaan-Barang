<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Barang extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Barang_model');
    }

    public function index()
    {
        $data['barang'] = $this->Barang_model->get_all();
        $this->load->view('barang_view', $data);
    }

    public function tambah()
    {
        $data = array(
            'nama_barang' => $this->input->post('nama_barang'),
            'jumlah'      => $this->input->post('jumlah'),
            'supplier'    => $this->input->post('supplier'),
            'status'      => $this->input->post('status'),
            'tanggal'     => $this->input->post('tanggal')
        );

        $this->Barang_model->insert($data);
        redirect('barang');
    }
}
