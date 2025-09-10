<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Voucher extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Mvoucher');
    }

    public function index()
    {
        $data['voucher'] = $this->Mvoucher->semua();
        $this->load->view('header');
        $this->load->view('voucher_list', $data);
		$this->load->view('footer');
    }

    public function tambah()
    {
        if ($this->input->post()) {
            $input = [
                'kode_voucher' => $this->input->post('kode_voucher'),
                'potongan'     => $this->input->post('potongan'),
                'aktif'        => $this->input->post('aktif') ? 1 : 0
            ];
            $this->Mvoucher->tambah($input);
            redirect('voucher');
        }

        $this->load->view('voucher_tambah');
    }

    public function ubah($id)
    {
        $data['voucher'] = $this->Mvoucher->detail($id);

        if ($this->input->post()) {
            $input = [
                'kode_voucher' => $this->input->post('kode_voucher'),
                'potongan'     => $this->input->post('potongan'),
                'aktif'        => $this->input->post('aktif') ? 1 : 0
            ];
            $this->Mvoucher->ubah($input, $id);
            redirect('voucher');
        }

        $this->load->view('voucher_edit', $data);
    }

    public function hapus($id)
    {
        $this->Mvoucher->hapus($id);
        redirect('voucher');
    }
}
