<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Distribusi extends CI_Controller{

    function __construct(){
        parent::__construct();
        $this->load->model('m_data');
        $this->load->helper(array('url', 'form'));
        $this->load->library('session');

            if (!$this->session->userdata('logged_in')) {
            redirect('auth');
        }
        date_default_timezone_set('Asia/Jakarta');
    }

    function index()
    {
        $kode = $this->input->get('kodebarang');

        $data['kodebarang'] = $kode;
        $data['distribusi'] = $this->m_data->get_distribusi($kode)->result();

        $this->load->view('distribusi/v_tampil', $data);
    }

    function tambah(){
        $data['unit']   = $this->m_data->get_unit()->result();
        $data['lokasi'] = $this->m_data->get_lokasi()->result();
        $data['barang'] = $this->m_data->get_barang_stok_bebas()->result();
        $data['no_distribusi'] = 'DIS-' . date('Ymd-His');
        $this->load->view('distribusi/v_input', $data);
    }

    function detail($id_distribusi){
        $data['distribusi'] = $this->m_data->get_distribusi_by_id($id_distribusi)->row();
        $data['detail'] = $this->m_data->get_distribusi_detail($id_distribusi)->result();

        if (!$data['distribusi']) {
            show_404();
        }

        $this->load->view('distribusi/v_detail', $data);
    }

    function get_barang_by_jenis(){
        $jenis = $this->input->post('jenis_distribusi');
        $id_lokasi_asal = $this->input->post('id_lokasi_asal');

        $html = '<option value="">-- Pilih Barang --</option>';

        if ($jenis == 'stok_bebas_ke_lokasi') {
            $barang = $this->m_data->get_barang_stok_bebas()->result();

            foreach($barang as $b){
                $merk = !empty($b->merkbarang) ? ' - '.$b->merkbarang : '';
                $spesifikasi = !empty($b->spesifikasi) ? ' - '.$b->spesifikasi : '';

                $html .= '<option value="'.$b->id.'">'
                    . $b->namabarang
                    . $merk
                    . $spesifikasi
                    . ' (Stok Bebas: '.$b->stok.')'
                    . '</option>';
            }
        }

        if ($jenis == 'lokasi_ke_lokasi' && !empty($id_lokasi_asal)) {
            $barang = $this->m_data->get_barang_lokasi($id_lokasi_asal)->result();

            foreach($barang as $b){
                $merk = !empty($b->merkbarang) ? ' - '.$b->merkbarang : '';
                $spesifikasi = !empty($b->spesifikasi) ? ' - '.$b->spesifikasi : '';

                $html .= '<option value="'.$b->id_barang.'">'
                    . $b->namabarang
                    . $merk
                    . $spesifikasi
                    . ' (Stok Lokasi: '.$b->qty.')'
                    . '</option>';
            }
        }

        echo $html;
    }

    function get_lokasi_by_unit(){
        $id_unit = $this->input->post('id_unit');
        $lokasi = $this->m_data->get_lokasi_by_unit($id_unit)->result();

        $html = '<option value="">-- Pilih Lokasi --</option>';
        foreach($lokasi as $l){
            $html .= '<option value="'.$l->id_lokasi.'">'.$l->nama_lokasi.'</option>';
        }

        echo $html;
    }

    function tambah_aksi(){

        $no_distribusi     = trim($this->input->post('no_distribusi'));
        $tanggal           = $this->input->post('tanggal');
        $jenis_distribusi  = $this->input->post('jenis_distribusi');
        $id_lokasi_asal    = $this->input->post('id_lokasi_asal');
        $id_lokasi_tujuan  = $this->input->post('id_lokasi_tujuan');
        $id_barang         = $this->input->post('id_barang');
        $qty               = (int)$this->input->post('qty');
        $keterangan        = trim($this->input->post('keterangan'));

        // =========================
        // VALIDASI INPUT DASAR
        // =========================
        if ($no_distribusi == '' || $tanggal == '' || $jenis_distribusi == '' || $id_lokasi_tujuan == '' || $id_barang == '' || $qty <= 0) {
            $this->session->set_flashdata('error', 'Data distribusi belum lengkap.');
            redirect('distribusi/tambah');
            return;
        }

        if ($jenis_distribusi == 'lokasi_ke_lokasi' && empty($id_lokasi_asal)) {
            $this->session->set_flashdata('error', 'Lokasi asal wajib dipilih untuk mutasi lokasi ke lokasi.');
            redirect('distribusi/tambah');
            return;
        }

        if (!empty($id_lokasi_asal) && $id_lokasi_asal == $id_lokasi_tujuan) {
            $this->session->set_flashdata('error', 'Lokasi asal dan tujuan tidak boleh sama.');
            redirect('distribusi/tambah');
            return;
        }

        $barang = $this->m_data->get_barang_by_id($id_barang)->row();
        if (!$barang) {
            $this->session->set_flashdata('error', 'Barang tidak ditemukan.');
            redirect('distribusi/tambah');
            return;
        }

        // =========================
        // VALIDASI STOK
        // =========================
        if ($jenis_distribusi == 'stok_bebas_ke_lokasi') {
            if ($barang->stok < $qty) {
                $this->session->set_flashdata('error', 'Stok bebas tidak mencukupi.');
                redirect('distribusi/tambah');
                return;
            }
        } elseif ($jenis_distribusi == 'lokasi_ke_lokasi') {
            $stok_asal = $this->m_data->get_stok_lokasi_by_barang($id_barang, $id_lokasi_asal)->row();

            if (!$stok_asal) {
                $this->session->set_flashdata('error', 'Barang tidak tersedia di lokasi asal.');
                redirect('distribusi/tambah');
                return;
            }

            if ($stok_asal->qty < $qty) {
                $this->session->set_flashdata('error', 'Stok lokasi asal tidak mencukupi.');
                redirect('distribusi/tambah');
                return;
            }
        } else {
            $this->session->set_flashdata('error', 'Jenis distribusi tidak valid.');
            redirect('distribusi/tambah');
            return;
        }

        // =========================
        // UPLOAD FOTO SERAH TERIMA
        // =========================
        $config['upload_path']   = './uploads/distribusi/';
        $config['allowed_types'] = 'jpg|jpeg|png';
        $config['max_size']      = 8192; // 8MB
        $config['encrypt_name']  = TRUE;

        if (!is_dir('./uploads/distribusi/')) {
            mkdir('./uploads/distribusi/', 0777, TRUE);
        }

        $this->load->library('upload', $config);

        $foto = null;
        if (!empty($_FILES['foto']['name'])) {
            if ($this->upload->do_upload('foto')) {
                $upload = $this->upload->data();
                $foto = $upload['file_name'];
            } else {
                $error = strip_tags($this->upload->display_errors());

                if (stripos($error, 'exceeds') !== false || stripos($error, 'larger than the permitted size') !== false) {
                    $error = 'Ukuran file terlalu besar. Maksimal upload 8MB.';
                } elseif (stripos($error, 'filetype you are attempting to upload is not allowed') !== false) {
                    $error = 'Format file tidak didukung. Gunakan JPG, JPEG, atau PNG.';
                } else {
                    $error = 'Upload foto gagal. Silakan coba lagi.';
                }

                $this->session->set_flashdata('error', $error);
                redirect('distribusi/tambah');
                return;
            }
        }

        $now = date('Y-m-d H:i:s');

        $this->db->trans_begin();

        // =========================
        // SIMPAN DISTRIBUSI HEADER
        // =========================
        $data_distribusi = array(
            'no_distribusi'      => $no_distribusi,
            'tanggal'            => $tanggal,
            'jenis_distribusi'   => $jenis_distribusi,
            'id_lokasi_asal'     => ($jenis_distribusi == 'stok_bebas_ke_lokasi') ? 0 : $id_lokasi_asal,
            'id_lokasi_tujuan'   => $id_lokasi_tujuan,
            'keterangan'         => $keterangan,
            'foto_serah_terima'  => $foto,
            'status'             => 'selesai',
            'created_at'         => $now,
            'updated_at'         => $now
        );

        $this->m_data->input_data($data_distribusi, 'distribusi');
        $id_distribusi = $this->db->insert_id();

        // =========================
        // SIMPAN DISTRIBUSI DETAIL
        // =========================
        $data_detail = array(
            'id_distribusi' => $id_distribusi,
            'id_barang'     => $id_barang,
            'qty'           => $qty
        );
        $this->m_data->input_data($data_detail, 'distribusi_detail');

        // =========================
        // UPDATE STOK ASAL
        // =========================
        if ($jenis_distribusi == 'stok_bebas_ke_lokasi') {
            $stok_baru = $barang->stok - $qty;

            $this->m_data->update_data(
                array('id' => $id_barang),
                array(
                    'stok' => $stok_baru,
                    'updated_at' => $now
                ),
                'tb_produk'
            );
        } else {
            $stok_asal = $this->m_data->get_stok_lokasi_by_barang($id_barang, $id_lokasi_asal)->row();
            $qty_asal_baru = $stok_asal->qty - $qty;

            $this->m_data->update_data(
                array('id_stok' => $stok_asal->id_stok),
                array(
                    'qty' => $qty_asal_baru,
                    'updated_at' => $now
                ),
                'stok_lokasi'
            );
        }

        // =========================
        // UPDATE / INSERT STOK TUJUAN
        // =========================
        $stok_tujuan = $this->m_data->get_stok_lokasi_by_barang($id_barang, $id_lokasi_tujuan)->row();

        if ($stok_tujuan) {
            $qty_tujuan_baru = $stok_tujuan->qty + $qty;

            $this->m_data->update_data(
                array('id_stok' => $stok_tujuan->id_stok),
                array(
                    'qty' => $qty_tujuan_baru,
                    'updated_at' => $now
                ),
                'stok_lokasi'
            );
        } else {
            $data_stok_tujuan = array(
                'id_barang'      => $id_barang,
                'id_lokasi'      => $id_lokasi_tujuan,
                'qty'            => $qty,
                'kondisi_barang' => 'baik',
                'catatan'        => null,
                'created_at'     => $now,
                'updated_at'     => $now
            );

            $this->m_data->input_data($data_stok_tujuan, 'stok_lokasi');
        }

        // =========================
        // SIMPAN HISTORI
        // =========================
        $data_histori = array(
            'tanggal'          => $now,
            'id_barang'        => $id_barang,
            'id_lokasi_asal'   => ($jenis_distribusi == 'stok_bebas_ke_lokasi') ? 0 : $id_lokasi_asal,
            'id_lokasi_tujuan' => $id_lokasi_tujuan,
            'qty'              => $qty,
            'jenis_transaksi'  => ($jenis_distribusi == 'stok_bebas_ke_lokasi') ? 'distribusi' : 'mutasi',
            'referensi_tabel'  => 'distribusi',
            'referensi_id'     => $id_distribusi,
            'keterangan'       => $keterangan,
            'created_at'       => $now
        );

        $this->m_data->input_data($data_histori, 'histori_barang');

        // =========================
        // FINAL TRANSAKSI
        // =========================
        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
            $this->session->set_flashdata('error', 'Gagal menyimpan distribusi.');
            redirect('distribusi/tambah');
        } else {
            $this->db->trans_commit();
            $this->session->set_flashdata('success', 'Distribusi berhasil disimpan.');
            redirect('distribusi/detail/'.$id_distribusi);
        }
    }
}