<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {
    public function __construct() {
        parent::__construct();
        $this->load->library('session');
    }

    public function index() {
        if ($this->session->userdata('username')) redirect('dashboard');
        $this->load->view('login_view');
    }

    public function proses_login() {
        $username = $this->input->post('username');
        $password = $this->input->post('password');
        $user = $this->db->get_where('users', ['username' => $username])->row_array();

        if ($user && password_verify($password, $user['password'])) {
            $this->session->set_userdata(['username' => $user['username']]);
            redirect('dashboard');
        } else {
            $this->session->set_flashdata('error', 'Username atau Password salah!');
            redirect('auth');
        }
    }

    public function register() {
        if ($this->session->userdata('username')) redirect('dashboard');
        $this->load->view('register_view');
    }

    public function proses_register() {
        $data = [
            'username' => $this->input->post('username'),
            'password' => password_hash($this->input->post('password'), PASSWORD_DEFAULT)
        ];
        $this->db->insert('users', $data);
        $this->session->set_flashdata('success', 'Pendaftaran berhasil! Silakan login.');
        redirect('auth');
    }

    public function logout() {
        $this->session->sess_destroy();
        redirect('auth');
    }
}

