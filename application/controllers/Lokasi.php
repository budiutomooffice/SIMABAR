<?php

class Lokasi extends CI_Controller{

    function __construct(){
        parent::__construct();
        $this->load->model('m_data');
        $this->load->helper('url');

                    if (!$this->session->userdata('logged_in')) {
            redirect('auth');
        }
    }

    // TAMPIL DATA LOKASI
    function index(){
        $data['lokasi'] = $this->m_data->get_lokasi()->result();
        $this->load->view('lokasi/v_tampil', $data);
    }

    // FORM TAMBAH LOKASI
    function tambah(){
        $data['unit'] = $this->m_data->get_unit()->result();
        $this->load->view('lokasi/v_input', $data);
    }

    // SIMPAN DATA LOKASI
    function tambah_aksi(){
        $id_unit      = $this->input->post('id_unit');
        $nama_lokasi  = $this->input->post('nama_lokasi');
        $jenis_lokasi = $this->input->post('jenis_lokasi');
        $lantai       = $this->input->post('lantai');

        $data = array(
            'id_unit'      => $id_unit,
            'nama_lokasi'  => $nama_lokasi,
            'jenis_lokasi' => $jenis_lokasi,
            'lantai'       => $lantai,
            'status'       => 1
        );

        $this->m_data->input_data($data, 'lokasi');
        redirect('lokasi/index');
    }

    // HAPUS DATA LOKASI (SOFT DELETE)
    function hapus($id_lokasi){
        $where = array('id_lokasi' => $id_lokasi);

        $data = array(
            'status' => 0
        );

        $this->m_data->update_data($where, $data, 'lokasi');
        redirect('lokasi/index');
    }

    // FORM EDIT LOKASI
    function edit($id_lokasi){
        $where = array('id_lokasi' => $id_lokasi);
        $data['lokasi'] = $this->m_data->edit_data($where, 'lokasi')->result();
        $data['unit']   = $this->m_data->get_unit()->result();
        $this->load->view('lokasi/v_edit', $data);
    }

    // UPDATE DATA LOKASI
    function update(){
        $id_lokasi    = $this->input->post('id_lokasi');
        $id_unit      = $this->input->post('id_unit');
        $nama_lokasi  = $this->input->post('nama_lokasi');
        $jenis_lokasi = $this->input->post('jenis_lokasi');
        $lantai       = $this->input->post('lantai');

        $where = array('id_lokasi' => $id_lokasi);

        $data = array(
            'id_unit'      => $id_unit,
            'nama_lokasi'  => $nama_lokasi,
            'jenis_lokasi' => $jenis_lokasi,
            'lantai'       => $lantai
        );

        $this->m_data->update_data($where, $data, 'lokasi');
        redirect('lokasi/index');
    }   

}