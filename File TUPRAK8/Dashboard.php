<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('M_Agrilink');
    }

    public function index() {
        $id = $this->input->get('edit');

        $data['edit_data'] = null;

        if ($id) {
            $data['edit_data'] = $this->M_Agrilink->get_by_id($id);

            if (!$data['edit_data']) {
                show_error("Data dengan ID $id tidak ditemukan di database.");
            }
        }

        $data['produk'] = $this->M_Agrilink->get_all();
        $this->load->view('dashboard_view', $data);
    }

public function aksi_simpan() {
    // Memastikan ID diambil dari input hidden di form
    $id = $this->input->post('id'); 

    $data_barang = [
        'nama_barang' => $this->input->post('nama_barang'),
        'kategori'    => $this->input->post('kategori'),
        'harga'       => $this->input->post('harga'),
        'stok'        => $this->input->post('stok'),
        'deskripsi'   => $this->input->post('deskripsi'),
    ];

    if (!empty($_FILES['foto']['name'])) {
        $config['upload_path']   = './uploads/';
        $config['allowed_types'] = 'jpg|png|jpeg';
        $config['encrypt_name']  = TRUE;
        $this->load->library('upload', $config);
        $this->upload->initialize($config);

        if ($this->upload->do_upload('foto')) {
            $file = $this->upload->data();
            $data_barang['gambar'] = $file['file_name'];
        }
    }

    // Jika ID ada (tidak kosong), maka jalankan fungsi update di model
    if (!empty($id)) {
        $this->M_Agrilink->update($id, $data_barang);
    } else {
        $this->M_Agrilink->simpan($data_barang);
    }

    redirect('dashboard');
}

    public function hapus_data($id) {
        $this->M_Agrilink->hapus($id);
        redirect('dashboard');
    }
}
