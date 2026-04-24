<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Kir extends CI_Controller {

    function __construct(){
        parent::__construct();
        $this->load->model('m_data');
        $this->load->helper('url');
$this->load->library('session');
                    if (!$this->session->userdata('logged_in')) {
            redirect('auth');
        }
    }

    function index(){
        $data['lokasi'] = $this->m_data->get_kir_lokasi()->result();
        $this->load->view('kir/v_index', $data);
    }

    function cetak($id_lokasi){
        $data['kir'] = $this->m_data->get_kir_by_lokasi($id_lokasi)->result();

        if(empty($data['kir'])){
            echo "Data KIR untuk lokasi ini belum ada.";
            return;
        }

        $data['info'] = $data['kir'][0];
        $this->load->view('kir/v_cetak', $data);
    }
}