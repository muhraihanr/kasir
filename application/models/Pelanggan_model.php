<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Pelanggan_model extends CI_Model
{
    private $table = 'pelanggan';

    public function get_all()
    {
        $this->db->order_by('PelangganID', 'DESC'); // Urutkan berdasarkan ID terbaru (terbesar)
        return $this->db->get('pelanggan')->result_array();
    }

    public function get_by_id($id)
    {
        return $this->db->get_where($this->table, ['PelangganID' => $id])->row();
    }

    public function insert($data)
    {
        return $this->db->insert($this->table, $data);
    }

    public function update($id, $data)
    {
        $this->db->where('PelangganID', $id);
        return $this->db->update($this->table, $data);
    }

    public function delete($id)
    {
        $this->db->where('PelangganID', $id);
        return $this->db->delete($this->table);
    }

    public function get_paginated($limit, $offset, $keyword = null)
    {
        if ($keyword) {
            $this->db->group_start();
            $this->db->like('NamaPelanggan', $keyword);
            $this->db->or_like('Alamat', $keyword);
            $this->db->or_like('NomorTelepon', $keyword);
            $this->db->group_end();
        }

        $this->db->order_by('PelangganID', 'DESC'); // Urutkan berdasarkan ID terbaru (terbesar)
        $this->db->limit($limit, $offset);
        return $this->db->get($this->table)->result_array();
    }

    public function count_all($keyword = null)
    {
        if ($keyword) {
            $this->db->group_start();
            $this->db->like('NamaPelanggan', $keyword);
            $this->db->or_like('Alamat', $keyword);
            $this->db->or_like('NomorTelepon', $keyword);
            $this->db->group_end();
        }

        return $this->db->count_all_results($this->table);
    }
}
