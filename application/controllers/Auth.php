<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->database();
        $this->load->library('session');
        $this->load->helper(array('url', 'form'));
    }

    public function index()
    {
        if ($this->session->userdata('logged_in')) {
            redirect('crud/index');
        }

        $this->load->view('auth/v_login');
    }

    public function login_aksi()
    {
        $username = trim($this->input->post('username'));
        $password = trim($this->input->post('password'));

        if ($username == '' || $password == '') {
            $this->session->set_flashdata('error', 'Username dan password wajib diisi.');
            redirect('auth');
            return;
        }

        $user = $this->db
            ->where('username', $username)
            ->where('status', 1)
            ->get('users')
            ->row();

        if (!$user) {
            $this->session->set_flashdata('error', 'Username tidak ditemukan.');
            redirect('auth');
            return;
        }

        if (!password_verify($password, $user->password)) {
            $this->session->set_flashdata('error', 'Password salah.');
            redirect('auth');
            return;
        }

        $session = array(
            'logged_in' => true,
            'id_user'   => $user->id_user,
            'nama'      => $user->nama,
            'username'  => $user->username,
            'role'      => $user->role
        );

        $this->session->set_userdata($session);

        redirect('crud/index');
    }

    public function logout()
    {
        $this->session->sess_destroy();
        redirect('auth');
    }
}