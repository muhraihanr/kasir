<?php
class Penjualan_model extends CI_Model
{

    public function insert_penjualan($data)
    {
        $this->db->insert('penjualan', $data);
        return $this->db->insert_id();
    }

    public function insert_detail($data)
    {
        $this->db->insert('detailpenjualan', $data);
    }
    public function get_by_id($id)
    {
        return $this->db->get_where('penjualan', ['PenjualanID' => $id])->row();
    }

    public function get_detail($id)
    {
        $this->db->select('detailpenjualan.*, produk.NamaProduk, produk.Harga');
        $this->db->from('detailpenjualan');
        $this->db->join('produk', 'produk.ProdukID = detailpenjualan.ProdukID');
        $this->db->where('detailpenjualan.PenjualanID', $id);
        return $this->db->get()->result();
    }
}
