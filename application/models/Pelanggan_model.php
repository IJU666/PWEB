<?php
class Pelanggan_model extends CI_Model {

    public function get_all() {
        return $this->db->get('pelanggan')->result();
    }

    public function get_by_id($kode) {
        return $this->db->get_where('pelanggan', ['kode_pelanggan' => $kode])->row();
    }

    public function insert($data) {
        return $this->db->insert('pelanggan', $data);
    }

    public function update($kode, $data) {
        return $this->db->update('pelanggan', $data, ['kode_pelanggan' => $kode]);
    }

    public function delete($kode) {
        return $this->db->delete('pelanggan', ['kode_pelanggan' => $kode]);
    }
}
