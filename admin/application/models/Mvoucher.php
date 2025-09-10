<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Mvoucher extends CI_Model
{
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

    // Tambah voucher baru
    public function tambah($input)
    {
        $this->db->insert('voucher', $input);
    }

    // Ambil 1 voucher berdasarkan ID
    public function detail($id)
    {
        return $this->db->get_where('voucher', ['id_voucher' => $id])->row_array();
    }

    // Edit voucher
    public function ubah($input, $id)
    {
        $this->db->where('id_voucher', $id);
        $this->db->update('voucher', $input);
    }

    // Hapus voucher
    public function hapus($id)
    {
        $this->db->where('id_voucher', $id);
        $this->db->delete('voucher');
    }
}
