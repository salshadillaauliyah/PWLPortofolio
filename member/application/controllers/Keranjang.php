<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Keranjang extends CI_Controller {

    function __construct() {
        parent::__construct();

        if (!$this->session->userdata('id_member')) {
            redirect('/', 'refresh');
        }
    }

    public function index() {
        $this->load->model('Mkeranjang');
        $data["keranjang"] = $this->Mkeranjang->tampil();

        $this->load->view('header');
        $this->load->view('keranjang', $data);
        $this->load->view('footer');
    }

    public function hapus($id_keranjang) {
        $this->load->model('Mkeranjang');
        $this->Mkeranjang->hapus($id_keranjang);

        $this->session->set_flashdata('pesan_sukses', 'produk telah dihapus dari keranjang');
        redirect('keranjang', 'refresh');
    }

    function checkout($id_member_jual) {
        $this->load->model('Mkeranjang');
        $this->load->model('Mmember');
        $this->load->model('Mongkir');

        $totalberat = 0;
        $data["keranjang"] = $this->Mkeranjang->tampil_member_jual($id_member_jual);

        $total = 0; // total belanja
        foreach ($data['keranjang'] as $k => $pk) {
            $berat = $pk['jumlah'] * $pk['berat_produk'];
            $total += $pk['jumlah'] * $pk['harga_produk'];
            $totalberat += $berat;
        }

        $data["member_jual"] = $this->Mmember->detail($id_member_jual);
        $id_member_beli = $this->session->userdata("id_member");
        $data["member_beli"] = $this->Mmember->detail($id_member_beli);

        $origin = $data['member_jual']['kode_distrik_member'];
        $destination = $data['member_beli']['kode_distrik_member'];
        $data['biaya'] = $this->Mongkir->biaya($origin, $destination, $totalberat);

        // Ambil semua voucher aktif
        $data['voucher_list'] = $this->Mkeranjang->get_voucher_aktif();

        // === CEK VOUCHER TERPILIH ===
        $id_voucher = $this->input->post('id_voucher');
        $potongan = 0;
        $data['voucher_terpakai'] = null;

        if ($id_voucher) {
            $voucher = $this->Mkeranjang->get_voucher_by_id($id_voucher);

            if ($voucher) {
                $potongan = $voucher['potongan'];
                $data['voucher_terpakai'] = $voucher;
                $data['voucher_berhasil'] = "Voucher berhasil digunakan: -Rp " . number_format($potongan);
            } else {
                $data['voucher_gagal'] = "Voucher tidak ditemukan atau tidak aktif.";
            }
        }

        $this->form_validation->set_rules("ongkir", "Ongkir", "required");
        $this->form_validation->set_message("required", '%s wajib diisi');

        if ($this->form_validation->run() == TRUE) {
            $ongkir = $this->input->post("ongkir");
            $ongkirterpilih = $data['biaya'][$ongkir];
            $total_bayar = $total - $potongan;

            // Proses checkout
            $id_transaksi = $this->Mkeranjang->checkout(
                $data['keranjang'],
                $data['member_jual'],
                $data['member_beli'],
                $ongkirterpilih,
                $id_voucher // simpan id voucher jika ada
            );

            $this->session->set_flashdata('pesan_sukses', 'Transaksi telah dibuat');
            redirect('transaksi/detail/' . $id_transaksi, 'refresh');
        }

        $data['potongan'] = $potongan;
        $data['total_setelah_diskon'] = $total - $potongan;

        $this->load->view('header');
        $this->load->view('checkout', $data);
        $this->load->view('footer');
    }
}
