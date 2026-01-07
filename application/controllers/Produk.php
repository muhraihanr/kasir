<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Produk Controller
 *
 * @property Produk_model $Produk_model
 * @property CI_Input $input
 * @property CI_Session $session
 * @property CI_Loader $load
 */
class Produk extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Produk_model');
        $this->load->library('session');
        $this->load->helper(['url', 'form']);

        if (!$this->session->userdata('logged_in')) {
            redirect('auth');
        }
    }

    public function index()
    {
        $data['title'] = 'Data Produk';
        $data['keyword'] = '';
        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar');
        $this->load->view('templates/topbar');
        $this->load->view('produk/produk', $data);
        $this->load->view('templates/footer');
    }

    /* ===================== AJAX SEARCH + PAGINATION ===================== */
    public function search()
    {
        $keyword = $this->input->get('keyword');
        $page = (int) $this->input->get('page');
        if ($page < 1) $page = 1;

        $limit = 5;
        $offset = ($page - 1) * $limit;

        $data = $this->Produk_model->get_paginated($limit, $offset, $keyword);
        $total = $this->Produk_model->count_all($keyword);

        echo json_encode([
            'data' => $data,
            'total_rows' => $total,
            'per_page' => $limit,
            'current_page' => $page
        ]);
    }

    /* ===================== TAMBAH ===================== */
    public function tambah()
    {
        $data['title'] = 'Tambah Produk';

        if ($this->input->post()) {
            $nama  = trim($this->input->post('NamaProduk'));
            $harga = $this->input->post('Harga');
            $stok  = $this->input->post('Stok');

            $produk = $this->Produk_model->get_by_nama($nama);

            if ($produk) {
                $this->Produk_model->tambah_stok($produk['ProdukID'], $stok);
                $this->session->set_flashdata('success', 'Produk sudah ada, stok ditambahkan.');
            } else {
                $this->Produk_model->insert([
                    'NamaProduk' => $nama,
                    'Harga' => $harga,
                    'Stok' => $stok
                ]);
                $this->session->set_flashdata('success', 'Produk berhasil ditambahkan.');
            }
            redirect('produk');
        }

        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar');
        $this->load->view('templates/topbar');
        $this->load->view('produk/tambah', $data);
        $this->load->view('templates/footer');
    }

    public function edit($id)
    {
        $data['title'] = 'Edit Produk';
        $data['produk'] = $this->Produk_model->get_by_id($id);

        if ($this->input->post()) {
            $this->Produk_model->update($id, [
                'NamaProduk' => $this->input->post('NamaProduk'),
                'Harga' => $this->input->post('Harga'),
                'Stok' => $this->input->post('Stok')
            ]);
            $this->session->set_flashdata('success', 'Produk diperbarui.');
            redirect('produk');
        }

        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar');
        $this->load->view('templates/topbar');
        $this->load->view('produk/edit', $data);
        $this->load->view('templates/footer');
    }
}
