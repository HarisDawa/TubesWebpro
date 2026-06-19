<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('User_model');
        $this->load->library('form_validation');
    }

    public function index() {
        $this->login();
    }

    public function login() {
        if ($this->session->userdata('user_id')) {
            $target = $this->dashboard_target($this->session->userdata('user_role'));
            redirect(base_url($target));
        }
        $data['title'] = 'Login — Smart Traffic Finder';
        $this->load->view('auth/login', $data);
    }

    public function register() {
        if ($this->session->userdata('user_id')) {
            $target = $this->dashboard_target($this->session->userdata('user_role'));
            redirect(base_url($target));
        }
        $data['title'] = 'Daftar — Smart Traffic Finder';
        $this->load->view('auth/register', $data);
    }

    public function lupa_password() {
        if ($this->session->userdata('user_id')) {
            $target = $this->dashboard_target($this->session->userdata('user_role'));
            redirect(base_url($target));
        }

        $data['title']          = 'Lupa Password - Smart Traffic Finder';
        $data['step']           = 1;
        $data['email_verified'] = '';

        $this->load->view('auth/forgot_password', $data);
    }

    public function proses_login() {
        $this->form_validation->set_rules('email',    'Email',    'required|valid_email');
        $this->form_validation->set_rules('password', 'Password', 'required');

        if ($this->form_validation->run() === FALSE) {
            $this->session->set_flashdata('error', 'Email dan password wajib diisi.');
            redirect(base_url('Auth/login'));
        }

        $email    = $this->input->post('email', TRUE);
        $password = $this->input->post('password', TRUE);
        $user     = $this->User_model->cek_login($email, $password);

        if ($user) {
            $this->session->set_userdata([
                'user_id'    => $user->id,
                'user_nama'  => $user->nama,
                'user_email' => $user->email,
                'user_role'  => $user->role,
            ]);
            redirect(base_url($this->dashboard_target($user->role)));
        } else {
            $this->session->set_flashdata('error', 'Email atau password salah!');
            redirect(base_url('Auth/login'));
        }
    }

    public function proses_register() {
        $this->form_validation->set_rules('nama_lengkap', 'Nama Lengkap', 'required|trim');
        $this->form_validation->set_rules('email',        'Email',         'required|valid_email|trim|is_unique[users.email]');
        $this->form_validation->set_rules('password',     'Password',      'required|min_length[6]');

        $this->form_validation->set_message('is_unique', 'Alamat Email sudah terdaftar.');

        if ($this->form_validation->run() === FALSE) {
            $this->session->set_flashdata('error', validation_errors(' ', ' | '));
            redirect(base_url('Auth/register'));
        }

        $data = [
            'nama_lengkap' => $this->input->post('nama_lengkap', TRUE),
            'email'        => $this->input->post('email', TRUE),
            'password'     => password_hash($this->input->post('password'), PASSWORD_DEFAULT),
            'role'         => 'user',
        ];

        $this->db->insert('users', $data);

        $this->session->set_flashdata('success', 'Pendaftaran berhasil! Silakan login.');
        redirect(base_url('Auth/login'));
    }

    public function proses_cek_email() {
        $this->form_validation->set_rules('email', 'Email', 'required|valid_email|trim');

        if ($this->form_validation->run() === FALSE) {
            $this->session->set_flashdata('error', 'Masukkan alamat email yang valid.');
            redirect(base_url('Auth/lupa_password'));
        }

        $email = $this->input->post('email', TRUE);
        $user  = $this->User_model->get_by_email($email);

        if (!$user) {
            $this->session->set_flashdata('error', 'Alamat email tidak ditemukan.');
            redirect(base_url('Auth/lupa_password'));
        }

        $data['title']          = 'Reset Password - Smart Traffic Finder';
        $data['step']           = 2;
        $data['email_verified'] = $email;

        $this->load->view('auth/forgot_password', $data);
    }

    public function proses_reset_password() {
        $this->form_validation->set_rules('email_target', 'Email', 'required|valid_email|trim');
        $this->form_validation->set_rules('pass_baru', 'Kata Sandi Baru', 'required|min_length[6]');

        if ($this->form_validation->run() === FALSE) {
            $this->session->set_flashdata('error', validation_errors(' ', ' | '));
            redirect(base_url('Auth/lupa_password'));
        }

        $email = $this->input->post('email_target', TRUE);
        $user  = $this->User_model->get_by_email($email);

        if (!$user) {
            $this->session->set_flashdata('error', 'Alamat email tidak ditemukan.');
            redirect(base_url('Auth/lupa_password'));
        }

        $this->User_model->update_password_by_email($email, $this->input->post('pass_baru'));
        $this->session->set_flashdata('success', 'Password berhasil direset. Silakan login dengan password baru.');
        redirect(base_url('Auth/login'));
    }

    public function logout() {
        $this->session->unset_userdata('user_id');
        $this->session->unset_userdata('user_nama');
        $this->session->unset_userdata('user_email');
        $this->session->unset_userdata('user_role');
        $this->session->sess_destroy();

        $cookie_name = $this->config->item('sess_cookie_name') ?: 'ci_session';
        setcookie($cookie_name, '', time() - 3600, '/');

        redirect(base_url('Auth/login'));
    }

    private function dashboard_target($role) {
        if ($role === 'admin') {
            return 'Admin';
        }

        if ($role === 'dishub') {
            return 'Dishub';
        }

        return 'Dashboard';
    }
}
