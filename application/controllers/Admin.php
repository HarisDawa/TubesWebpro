<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Admin extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $this->require_admin();
        $this->load->model(['Laporan_model', 'Pengecekan_model', 'Notification_model', 'User_model']);
    }

    public function index() {
        $data['title']            = 'Dashboard Admin - Smart Traffic Finder';
        $data['user_nama']        = $this->user_nama;
        $data['inisial']          = strtoupper(substr($this->user_nama, 0, 1));
        $data['total_laporan']    = $this->Laporan_model->count_all();
        $data['pending_count']    = $this->Laporan_model->count_by_status('pending');
        $data['verified_count']   = $this->Laporan_model->count_by_status('verified');
        $data['rejected_count']   = $this->Laporan_model->count_by_status('rejected');
        $data['laporan_pending']  = $this->Laporan_model->get_pending();
        $data['laporan_terbaru']  = $this->Laporan_model->get_all(5);
        $data['cctv_list']        = $this->get_cctv_list();
        $data['pengecekan_pending'] = $this->Pengecekan_model->get_pending();
        $data['pengecekan_pending_count'] = $this->Pengecekan_model->count_by_status('pending');

        $this->load->view('admin/dashboard', $data);
    }

    public function verifikasi($id) {
        $status = $this->input->post('status', TRUE);
        $catatan = $this->input->post('catatan_admin', TRUE);

        if (!in_array($status, ['verified', 'rejected'], TRUE)) {
            $this->session->set_flashdata('error', 'Status verifikasi tidak valid.');
            redirect(base_url('Admin'));
        }

        $laporan = $this->Laporan_model->get_by_id($id);
        if (!$laporan) {
            $this->session->set_flashdata('error', 'Laporan tidak ditemukan.');
            redirect(base_url('Admin'));
        }

        $this->Laporan_model->update_verification($id, $status, $this->user_nama, $catatan);

        $message = ($status === 'verified')
            ? 'Laporan berhasil diverifikasi.'
            : 'Laporan ditolak.';
        $this->session->set_flashdata('success', $message);
        redirect(base_url('Admin'));
    }

    public function verifikasi_pengecekan($id) {
        $status = $this->input->post('status', TRUE);
        $catatan = $this->input->post('catatan_admin', TRUE);

        if (!in_array($status, ['verified', 'rejected'], TRUE)) {
            $this->session->set_flashdata('error', 'Status verifikasi pengecekan tidak valid.');
            redirect(base_url('Admin'));
        }

        $pengecekan = $this->Pengecekan_model->get_by_id($id);
        if (!$pengecekan) {
            $this->session->set_flashdata('error', 'Data pengecekan Dishub tidak ditemukan.');
            redirect(base_url('Admin'));
        }

        if ($pengecekan->status_verifikasi !== 'pending') {
            $this->session->set_flashdata('error', 'Hasil pengecekan ini sudah pernah diverifikasi.');
            redirect(base_url('Admin'));
        }

        $laporan = $this->Laporan_model->get_by_id($pengecekan->laporan_id);
        $this->Pengecekan_model->update_verification($id, $status, $this->user_nama, $catatan);

        if ($status === 'verified') {
            $this->Laporan_model->update_kondisi($pengecekan->laporan_id, 'aman');

            if ($laporan) {
                $user = !empty($laporan->pelapor_id)
                    ? $this->User_model->get_by_id($laporan->pelapor_id)
                    : $this->User_model->get_by_name($laporan->nama_pelapor);
                if ($user) {
                    $this->Notification_model->create(
                        $user->id,
                        'Kondisi Jalan Sudah Aman',
                        'Dishub telah menyelesaikan pengecekan di '.$laporan->lokasi.'. Admin telah memverifikasi bahwa kondisi jalan sudah aman.',
                        'Laporan/detail/'.$laporan->id
                    );
                }
            }

            $message = 'Hasil Dishub diverifikasi. Kondisi jalan dinyatakan aman dan user sudah diberi notifikasi.';
        } else {
            $this->Laporan_model->update_kondisi($pengecekan->laporan_id, 'dalam_penanganan');
            $message = 'Hasil pengecekan Dishub ditolak dan perlu diperbaiki.';
        }

        $this->session->set_flashdata('success', $message);
        redirect(base_url('Admin'));
    }

    private function get_cctv_list() {
        return [
            [
                'name'     => 'Simpang Dago',
                'location' => 'Jl. Ir. H. Juanda',
                'status'   => 'Online',
                'density'  => 'Sedang',
            ],
            [
                'name'     => 'Asia Afrika',
                'location' => 'Jl. Asia Afrika',
                'status'   => 'Online',
                'density'  => 'Padat',
            ],
            [
                'name'     => 'Pasteur',
                'location' => 'Gerbang Tol Pasteur',
                'status'   => 'Online',
                'density'  => 'Lancar',
            ],
            [
                'name'     => 'Cibiru',
                'location' => 'Bundaran Cibiru',
                'status'   => 'Maintenance',
                'density'  => 'Tidak tersedia',
            ],
        ];
    }
}
