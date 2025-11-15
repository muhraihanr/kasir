<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Dashboard_model extends CI_Model
{
    // total nilai penjualan hari ini
    public function get_total_penjualan_hari_ini()
    {
        $tanggal = date('Y-m-d');
        $this->db->select_sum('TotalHarga');
        $this->db->where('TanggalPenjualan', $tanggal);
        $query = $this->db->get('penjualan')->row();
        return $query ? $query->TotalHarga : 0;
    }

    // jumlah transaksi hari ini
    public function get_jumlah_transaksi_hari_ini()
    {
        $tanggal = date('Y-m-d');
        $this->db->where('TanggalPenjualan', $tanggal);
        return $this->db->count_all_results('penjualan');
    }

    // jumlah barang aktif
    public function get_jumlah_barang_aktif()
    {
        return $this->db->count_all_results('produk');
    }

    // jumlah pelanggan
    public function get_jumlah_pelanggan()
    {
        return $this->db->count_all_results('pelanggan');
    }
}
