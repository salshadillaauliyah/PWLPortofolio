<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Mvoucher extends CI_Model {
    // Ambil semua voucher aktif
    public function semua_aktif()
    {
        return $this->db->get_where('voucher', ['aktif' => 1])->result_array();
    }

    // Cek apakah kode voucher valid dan aktif
    public function cek_voucher($kode)
    {
        return $this->db->get_where('voucher', [
            'kode_voucher' => $kode,
            'aktif' => 1
        ])->row_array();
    }

    // Ambil semua data (untuk admin)
    public function semua()
    {
        return $this->db->get('voucher')->result_array();
    }

    public function get_all_voucher_aktif() {
        $this->db->where('aktif', 1);
        return $this->db->get('voucher')->result();
    }

}
