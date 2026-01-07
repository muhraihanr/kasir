<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Pelanggan controller
 *
 * @property CI_Session $session
 * @property CI_Input $input
 * @property CI_Loader $load
 * @property Pelanggan_model $Pelanggan_model
 */

class Pelanggan extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Pelanggan_model');
        $this->load->library('session');
        $this->load->helper(['url', 'form']);

        // Cek login
        if (!$this->session->userdata('logged_in')) {
            redirect('auth');
            return;
        }
    }

    public function index()
    {
        $this->load->config('pagination', TRUE);

        $data['title'] = 'Data Pelanggan';
        $keyword = $this->input->get('keyword');

        // FIX page null
        $page = $this->input->get('page');
        if ($page === null || !ctype_digit($page)) {
            $page = 1;
        } else {
            $page = (int)$page;
        }

        $limit = 5;
        $offset = ($page - 1) * $limit;

        $total_rows = $this->Pelanggan_model->count_all($keyword);

        $cfg = $this->config->item('pagination');

        $cfg['base_url'] = base_url('pelanggan/index');
        $cfg['total_rows'] = $total_rows;
        $cfg['per_page'] = $limit;
        $cfg['page_query_string'] = TRUE;
        $cfg['query_string_segment'] = 'page';
        $cfg['reuse_query_string'] = TRUE;
        $cfg['enable_query_strings'] = TRUE;

        // FIX ctype_digit error
        if (!isset($_GET['page']) || !ctype_digit($_GET['page'])) {
            $_GET['page'] = "1";
        }

        $this->load->library('pagination');
        $this->pagination->initialize($cfg);

        $data['pelanggan']   = $this->Pelanggan_model->get_paginated($limit, $offset, $keyword);
        $data['pagination']  = $this->pagination->create_links();
        $data['keyword']     = $keyword;

        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar');
        $this->load->view('templates/topbar');
        $this->load->view('pelanggan/pelanggan', $data);
        $this->load->view('templates/footer');
    }

    public function tambah()
    {
        $data['title'] = 'Tambah Pelanggan';

        if ($this->input->post()) {
            $insert = [
                'NamaPelanggan' => $this->input->post('NamaPelanggan'),
                'Alamat' => $this->input->post('Alamat'),
                'NomorTelepon' => $this->input->post('NomorTelepon')
            ];
            $this->Pelanggan_model->insert($insert);
            $this->session->set_flashdata('success', 'Data pelanggan berhasil ditambahkan!');
            redirect('pelanggan');
        }

        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar');
        $this->load->view('templates/topbar');
        $this->load->view('pelanggan/tambah', $data);
        $this->load->view('templates/footer');
    }

    public function edit($id)
    {
        $data['title'] = 'Edit Pelanggan';
        $data['pelanggan'] = $this->Pelanggan_model->get_by_id($id);

        if ($this->input->post()) {
            $update = [
                'NamaPelanggan' => $this->input->post('NamaPelanggan'),
                'Alamat' => $this->input->post('Alamat'),
                'NomorTelepon' => $this->input->post('NomorTelepon')
            ];
            $this->Pelanggan_model->update($id, $update);
            $this->session->set_flashdata('success', 'Data pelanggan berhasil diperbarui!');
            redirect('pelanggan');
        }

        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar');
        $this->load->view('templates/topbar');
        $this->load->view('pelanggan/edit', $data);
        $this->load->view('templates/footer');
    }

    public function hapus($id)
    {
        $this->Pelanggan_model->delete($id);
        $this->session->set_flashdata('success', 'Data pelanggan berhasil dihapus!');
        redirect('pelanggan');
    }

    // Method search untuk AJAX
    public function search()
    {
        $keyword = $this->input->get('keyword');
        $page = $this->input->get('page');
        if ($page === null || !ctype_digit($page)) {
            $page = 1;
        } else {
            $page = (int)$page;
        }

        $limit = 5;
        $offset = ($page - 1) * $limit;

        $total_rows = $this->Pelanggan_model->count_all($keyword);
        $data = $this->Pelanggan_model->get_paginated($limit, $offset, $keyword);

        echo json_encode([
            'data' => $data,
            'total_rows' => $total_rows,
            'current_page' => $page,
            'per_page' => $limit
        ]);
    }
}
