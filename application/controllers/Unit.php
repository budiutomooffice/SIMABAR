<?php

class Unit extends CI_Controller{

    function __construct(){
        parent::__construct();
        $this->load->model('m_data');
        $this->load->helper('url');
$this->load->library('session');
            if (!$this->session->userdata('logged_in')) {
            redirect('auth');
        }
    }

    // TAMPIL DATA UNIT LAYANAN
    function index(){
        $data['unit'] = $this->m_data->get_unit()->result();
        $this->load->view('unit/v_tampil', $data);
    }

    // FORM TAMBAH UNIT
    function tambah(){
        $this->load->view('unit/v_input');
    }

    // SIMPAN DATA UNIT
    function tambah_aksi(){
        $nama_unit  = $this->input->post('nama_unit');
        $jenis_unit = $this->input->post('jenis_unit');

        $data = array(
            'nama_unit'  => $nama_unit,
            'jenis_unit' => $jenis_unit,
            'status'     => 1
        );

        $this->m_data->input_data($data, 'unit_layanan');
        redirect('unit/index');
    }

    // HAPUS DATA UNIT (SOFT DELETE)
    function hapus($id_unit){
        $where = array('id_unit' => $id_unit);

        $data = array(
            'status' => 0
        );

        $this->m_data->update_data($where, $data, 'unit_layanan');
        redirect('unit/index');
    }

    // FORM EDIT UNIT
    function edit($id_unit){
        $where = array('id_unit' => $id_unit);
        $data['unit'] = $this->m_data->edit_data($where, 'unit_layanan')->result();
        $this->load->view('unit/v_edit', $data);
    }

    // UPDATE DATA UNIT
    function update(){
        $id_unit    = $this->input->post('id_unit');
        $nama_unit  = $this->input->post('nama_unit');
        $jenis_unit = $this->input->post('jenis_unit');

        $where = array('id_unit' => $id_unit);

        $data = array(
            'nama_unit'  => $nama_unit,
            'jenis_unit' => $jenis_unit
        );

        $this->m_data->update_data($where, $data, 'unit_layanan');
        redirect('unit/index');
    }

}