<?php

class Stok extends CI_Controller{

    function __construct(){
        parent::__construct();
        $this->load->model('m_data');
        $this->load->helper('url');
$this->load->library('session');
                    if (!$this->session->userdata('logged_in')) {
            redirect('auth');
        }
    }

    // TAMPIL DATA STOK LOKASI
    function index(){
        $data['stok'] = $this->m_data->get_stok_lokasi()->result();
        $this->load->view('stok/v_tampil', $data);
    }

}