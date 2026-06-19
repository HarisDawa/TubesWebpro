<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dishub extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $this->require_dishub();
        $this->load->model(['Laporan_model', 'Pengecekan_model']);
        $this->load->library('form_validation');
    }

    public function index() {
        $laporan = $this->Laporan_model->get_for_dishub();

        foreach ($laporan as &$item) {
            $item->pengecekan_terakhir = $this->Pengecekan_model->latest_for_laporan($item->id);
        }

        $data['title']             = 'Dashboard Dishub - Smart Traffic Finder';
        $data['user_nama']         = $this->user_nama;
        $data['laporan_tugas']     = $laporan;
        $data['riwayat']           = $this->Pengecekan_model->get_history_by_dishub($this->user_id);
        $data['pending_count']     = $this->Pengecekan_model->count_by_status('pending');
        $data['verified_count']    = $this->Pengecekan_model->count_by_status('verified');

        $this->load->view('dishub/dashboard', $data);
    }

    public function kirim_pengecekan($laporan_id) {
        $laporan = $this->Laporan_model->get_by_id($laporan_id);

        if (!$laporan || $laporan->status_verifikasi !== 'verified') {
            $this->session->set_flashdata('error', 'Laporan tidak tersedia untuk pengecekan Dishub.');
            redirect(base_url('Dishub'));
        }

        $latest = $this->Pengecekan_model->latest_for_laporan($laporan_id);
        if ($latest && $latest->status_verifikasi === 'pending') {
            $this->session->set_flashdata('error', 'Hasil pengecekan sebelumnya masih menunggu verifikasi admin.');
            redirect(base_url('Dishub'));
        }

        $this->form_validation->set_rules('catatan', 'Catatan Pengecekan', 'required|trim');
        if ($this->form_validation->run() === FALSE) {
            $this->session->set_flashdata('error', validation_errors(' ', ' | '));
            redirect(base_url('Dishub'));
        }

        if (empty($_FILES['foto_pengecekan']['name'])) {
            $this->session->set_flashdata('error', 'Foto hasil pengecekan wajib diunggah.');
            redirect(base_url('Dishub'));
        }

        $upload_dir = FCPATH.'uploads/dishub/';
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0777, TRUE);
        }

        $config = [
            'upload_path'   => $upload_dir,
            'allowed_types' => 'jpg|jpeg|png|webp',
            'max_size'      => 5120,
            'encrypt_name'  => TRUE,
        ];

        $this->load->library('upload', $config);
        if (!$this->upload->do_upload('foto_pengecekan')) {
            $this->session->set_flashdata('error', 'Upload foto gagal: '.$this->upload->display_errors('', ''));
            redirect(base_url('Dishub'));
        }

        $upload = $this->upload->data();
        $this->Pengecekan_model->create([
            'laporan_id'  => $laporan_id,
            'dishub_id'   => $this->user_id,
            'dishub_nama' => $this->user_nama,
            'foto'        => 'uploads/dishub/'.$upload['file_name'],
            'catatan'     => $this->input->post('catatan', TRUE),
        ]);

        $this->Laporan_model->update_kondisi($laporan_id, 'dalam_penanganan');
        $this->session->set_flashdata('success', 'Hasil pengecekan dikirim dan menunggu verifikasi admin.');
        redirect(base_url('Dishub'));
    }
}
