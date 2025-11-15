<?php
defined('BASEPATH') or exit('No direct script access allowed');

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Alignment;

class Laporan_penjualan extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Laporan_penjualan_model', 'laporan_model');
        $this->load->helper(['url', 'form']);
        $this->load->library('session');
    }

    public function index()
    {
        $tanggal_mulai = $this->input->get('tanggal_mulai');
        $tanggal_selesai = $this->input->get('tanggal_selesai');

        $data['title'] = 'Laporan Penjualan';
        $data['laporan'] = $this->laporan_model->getLaporan($tanggal_mulai, $tanggal_selesai);
        $data['tanggal_mulai'] = $tanggal_mulai;
        $data['tanggal_selesai'] = $tanggal_selesai;
        $data['success'] = $this->session->flashdata('success');

        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar');
        $this->load->view('templates/topbar');
        $this->load->view('penjualan/laporan_penjualan', $data);
        $this->load->view('templates/footer');
    }

    // ✅ Revisi: Export Excel dengan tampilan tabel rapi (PhpSpreadsheet)
    public function export()
    {
        // ✅ Tambahkan baris ini:
        require_once FCPATH . 'vendor/autoload.php';

        // Ambil data filter
        $tanggal_mulai = $this->input->get('tanggal_mulai');
        $tanggal_selesai = $this->input->get('tanggal_selesai');

        $laporan = $this->laporan_model->getLaporan($tanggal_mulai, $tanggal_selesai);
        // Buat objek spreadsheet
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // Judul laporan
        $sheet->setCellValue('A1', 'LAPORAN PENJUALAN');
        $sheet->mergeCells('A1:E1');
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(14);
        $sheet->getStyle('A1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        // Header tabel
        $header = ['No', 'No Penjualan', 'Tanggal', 'Nama Pelanggan', 'Total Harga'];
        $sheet->fromArray($header, NULL, 'A3');
        $sheet->getStyle('A3:E3')->getFont()->setBold(true);
        $sheet->getStyle('A3:E3')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('A3:E3')->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);

        // Isi data
        $rowIndex = 4;
        $no = 1;
        foreach ($laporan as $row) {
            $sheet->setCellValue('A' . $rowIndex, $no++);
            $sheet->setCellValue('B' . $rowIndex, $row->PenjualanID);
            $sheet->setCellValue('C' . $rowIndex, date('Y-m-d H:i:s', strtotime($row->TanggalPenjualan)));
            $sheet->setCellValue('D' . $rowIndex, !empty($row->NamaPelanggan) ? $row->NamaPelanggan : 'Umum');
            $sheet->setCellValue('E' . $rowIndex, (float) $row->TotalHarga);
            $rowIndex++;
        }

        // Border seluruh tabel
        $sheet->getStyle('A3:E' . ($rowIndex - 1))
            ->getBorders()->getAllBorders()
            ->setBorderStyle(Border::BORDER_THIN);

        // Rata tengah kolom tertentu
        $sheet->getStyle('A4:A' . ($rowIndex - 1))
            ->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('C4:C' . ($rowIndex - 1))
            ->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        // Format angka ribuan
        $sheet->getStyle('E4:E' . ($rowIndex - 1))
            ->getNumberFormat()->setFormatCode('#,##0');

        // Auto width kolom
        foreach (range('A', 'E') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        // Nama file export
        $filename = 'Laporan_Penjualan_' . date('Ymd_His') . '.xlsx';

        // Header download
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="' . $filename . '"');
        header('Cache-Control: max-age=0');

        // Tulis dan kirim ke browser
        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');
        exit;
    }

    public function cetak($id = null)
    {
        if ($id === null) {
            redirect('laporan_penjualan');
            return;
        }

        // ambil header penjualan
        $penjualan = $this->laporan_model->getById($id);
        if (empty($penjualan)) {
            $this->session->set_flashdata('success', 'Data tidak ditemukan.');
            redirect('laporan_penjualan');
            return;
        }

        // ambil detail (produk)
        $detail = $this->laporan_model->getDetails($id);

        $data['penjualan'] = $penjualan;
        $data['detail'] = $detail;

        // view struk sederhana (target: buka di tab baru untuk cetak)
        $this->load->view('penjualan/struk', $data);
    }
}
