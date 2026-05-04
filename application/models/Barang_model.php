<?php
class Barang_model extends CI_Model {

   public function get_all() {
       return $this->db->get('barang')->result();
   }

   public function get_by_id($kode) {
      return $this->db->get_where('barang', ['kode_brg' => $kode])->row();
   }

   public function insert($data) {
      return $this->db->insert('barang', $data);
   }

   public function update($kode, $data) {
      return $this->db->update('barang', $data, ['kode_brg' => $kode]);
   }

   public function delete($kode) {
      return $this->db->delete('barang', ['kode_brg' => $kode]);
   }
}
?>
