<?php
class M_Agrilink extends CI_Model {

    // Mengambil semua data untuk tabel di dashboard
    public function get_all() {
        return $this->db->get('data_barang')->result_array();
    }

    public function get_by_id($id) {
        // Pakai 'id' lowercase — sesuaikan dengan nama kolom di database
        return $this->db->get_where('data_barang', ['id' => $id])->row_array();
    }

    public function simpan($data) {
        return $this->db->insert('data_barang', $data);
    }

public function update($id, $data) {
    // Mencari baris berdasarkan kolom 'id'
    $this->db->where('id', $id); 
    return $this->db->update('data_barang', $data);
}

    public function hapus($id) {
        // DIPERBAIKI: konsisten pakai 'id' lowercase
        $this->db->where('id', $id);
        return $this->db->delete('data_barang');
    }
}
