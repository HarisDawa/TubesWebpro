<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Profil extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model(['User_model', 'Laporan_model']);
    }

    public function index() {
        $user = $this->User_model->get_by_id($this->user_id);

        $lokasi_user = (!empty($user->lokasi) && $user->lokasi != '-') ? $user->lokasi : 'Bandung, ID';
        $status_user = (!empty($user->status) && $user->status != '-') ? $user->status : 'Pengguna Aktif';

        // Kepemilikan laporan memakai ID user agar tetap benar saat nama berubah.
        $total_laporan = $this->Laporan_model->count_by_pelapor($this->user_id);
        $aktivitas     = $this->Laporan_model->get_by_pelapor($this->user_id, 5);

        $data['title']          = 'Profil — Smart Traffic Finder';
        $data['user_nama']      = $this->user_nama;
        $data['inisial']        = strtoupper(substr($this->user_nama, 0, 1));
        $data['active_page']    = 'profil';
        $data['lokasi_user']    = $lokasi_user;
        $data['status_user']    = $status_user;
        $data['total_laporan']  = $total_laporan;
        $data['aktivitas']      = $aktivitas;
        $data['user_data']      = $user;

        $this->load->view('profil/index', $data);
    }
}
