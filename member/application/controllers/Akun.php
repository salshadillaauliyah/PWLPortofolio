<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Akun extends CI_Controller {

	function __construct()
	{
		parent::__construct();

		if (!$this->session->userdata("id_member")) {
			redirect('/','refresh');
		}
	}

	public function index(){
		// Jika kamu nanti ingin mengaktifkan distrik, tinggal ganti baris ini
		// $this->load->model('Mongkir');
		// $data['distrik'] = $this->Mongkir->tampil_distrik();
		$data['distrik'] = array(); // default kosong

		$inputan = $this->input->post();

		$this->form_validation->set_rules("email_member", "Email", "required");
		$this->form_validation->set_rules("nama_member", "Nama Lengkap", "required");
		$this->form_validation->set_rules("alamat_member", "Alamat Lengkap", "required");
		$this->form_validation->set_rules("wa_member", "Nomor WA", "required");
		$this->form_validation->set_rules("kode_distrik_member", "Kode Distrik", "required");
		$this->form_validation->set_message("required", "%s wajib diisi");

		if ($this->form_validation->run() == TRUE) {
			$this->load->model('Mmember');
			$id_member = $this->session->userdata("id_member");

			// Tambahkan nama distrik jika perlu
			$inputan["nama_distrik_member"] = $this->input->post("nama_distrik_member");
			unset($inputan['cari']);

			// Proses update akun
			$this->Mmember->ubah($inputan, $id_member);

			$this->session->set_flashdata('pesan_sukses', 'Akun telah diubah');

			// Redirect berdasarkan role
			$role = $this->session->userdata("role");
			if ($role == "seller") {
				redirect('seller/produk', 'refresh');
			} else {
				redirect('home', 'refresh');
			}
		}

		// Tambahkan data role ke view jika ingin ditampilkan
		$data['role'] = $this->session->userdata("role");

		$this->load->view('header');
		$this->load->view('akun', $data);
		$this->load->view('footer');
	}
}
