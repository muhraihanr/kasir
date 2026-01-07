<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Produk_model extends CI_Model
{
    private $table = 'produk';

    /* =======================
       DIPAKAI PENJUALAN
    ======================== */

    // Ambil semua produk (untuk dropdown penjualan)
    public function get_all()
    {
        return $this->db
            ->order_by('NamaProduk', 'ASC')
            ->get($this->table)
            ->result_array();
    }

    // Ambil harga produk
    public function get_harga($produkID)
    {
        $produk = $this->db
            ->select('Harga')
            ->where('ProdukID', $produkID)
            ->get($this->table)
            ->row_array();

        return $produk ? $produk['Harga'] : 0;
    }

    // Kurangi stok setelah transaksi
    public function kurangi_stok($produkID, $jumlah)
    {
        $this->db->set('Stok', 'Stok - ' . (int)$jumlah, FALSE);
        $this->db->where('ProdukID', $produkID);
        return $this->db->update($this->table);
    }

    /* =======================
       DIPAKAI PRODUK CRUD
    ======================== */

    public function get_by_id($id)
    {
        return $this->db
            ->where('ProdukID', $id)
            ->get($this->table)
            ->row_array();
    }

    public function get_by_nama($nama)
    {
        return $this->db
            ->where('LOWER(NamaProduk)', strtolower($nama))
            ->get($this->table)
            ->row_array();
    }

    public function insert($data)
    {
        return $this->db->insert($this->table, $data);
    }

    public function update($id, $data)
    {
        return $this->db
            ->where('ProdukID', $id)
            ->update($this->table, $data);
    }

    public function tambah_stok($id, $stok)
    {
        $this->db->set('Stok', 'Stok + ' . (int)$stok, FALSE);
        $this->db->where('ProdukID', $id);
        return $this->db->update($this->table);
    }
}
