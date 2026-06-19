<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Notifications extends MY_Controller {

    public function index() {
        $data['title']         = 'Notifikasi - Smart Traffic Finder';
        $data['user_nama']     = $this->user_nama;
        $data['inisial']       = strtoupper(substr($this->user_nama, 0, 1));
        $data['active_page']   = 'notifications';
        $data['notifications'] = $this->Notification_model->get_by_user($this->user_id);

        $this->Notification_model->mark_all_read($this->user_id);

        $this->load->view('templates/header', $data);
        $this->load->view('notifications/index', $data);
        $this->load->view('templates/footer', $data);
    }
}
