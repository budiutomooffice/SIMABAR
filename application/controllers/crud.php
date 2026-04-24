<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Crud extends CI_Controller{

    // =====================================================
    // FUNCTION: __construct
    // TUJUAN : Load model, helper, library dasar
    // =====================================================
    function __construct(){
        parent::__construct();
        $this->load->model('m_data');
        $this->load->helper('url');
        $this->load->library('session');

            if (!$this->session->userdata('logged_in')) {
            redirect('auth');
        }
    }

    // =====================================================
    // FUNCTION: index
    // TUJUAN : Menampilkan daftar master barang
    // =====================================================
    function index(){
        $data['produk'] = $this->m_data->tampil_data()->result();
        $this->load->view('v_tampil', $data);
    }

    // =====================================================
    // FUNCTION: tambah
    // TUJUAN : Menampilkan form tambah barang
    // =====================================================
    function tambah(){
        $this->load->view('v_input');
    }

    // =====================================================
    // FUNCTION: tambah_aksi
    // TUJUAN : Simpan barang baru + upload foto + generate QR code offline
    // =====================================================
    function tambah_aksi(){

        $kodebarang        = trim($this->input->post('kodebarang'));
        $namabarang        = trim($this->input->post('namabarang'));
        $merkbarang        = trim($this->input->post('merkbarang'));
        $spekbarang        = trim($this->input->post('spekbarang'));
        $no_seri           = trim($this->input->post('no_seri'));
        $ukuran            = trim($this->input->post('ukuran'));
        $bahan             = trim($this->input->post('bahan'));
        $tahun_pengadaan   = trim($this->input->post('tahun_pengadaan'));
        $tanggal_pembelian = trim($this->input->post('tanggal_pembelian'));
        $satuanbarang      = trim($this->input->post('satuanbarang'));
        $harga             = str_replace(".", "", $this->input->post('harga'));
        $stok              = (int)$this->input->post('stok');
        $catatan           = trim($this->input->post('catatan'));

        // validasi kode barang
        if (empty($kodebarang)) {
            $this->session->set_flashdata('error', 'Kode barang wajib diisi.');
            redirect('crud/tambah');
            return;
        }

        // foto wajib saat tambah
        if (empty($_FILES['fotobarang']['name'])) {
            $this->session->set_flashdata('error', 'Bukti foto / invoice wajib diupload.');
            redirect('crud/tambah');
            return;
        }

        // upload config
        $config['upload_path']   = './uploads/masterbarang/';
        $config['allowed_types'] = 'jpg|jpeg|png';
        $config['max_size']      = 8192; // 8 MB
        $config['encrypt_name']  = TRUE;

        if (!is_dir('./uploads/masterbarang/')) {
            mkdir('./uploads/masterbarang/', 0777, TRUE);
        }

        $this->load->library('upload', $config);

        if ($this->upload->do_upload('fotobarang')) {
            $upload = $this->upload->data();
            $foto = $upload['file_name'];
        } else {
            $error = strip_tags($this->upload->display_errors());

            if (stripos($error, 'exceeds') !== false || stripos($error, 'larger than the permitted size') !== false) {
                $error = 'Ukuran file terlalu besar. Maksimal 8MB.';
            } elseif (stripos($error, 'filetype you are attempting to upload is not allowed') !== false) {
                $error = 'Format file tidak didukung. Gunakan JPG, JPEG, atau PNG.';
            }

            $this->session->set_flashdata('error', $error);
            redirect('crud/tambah');
            return;
        }

        // generate QR code offline dari kodebarang
        $barcode_file = $this->generate_qrcode_offline($kodebarang);

        $data = array(
            'kodebarang'        => $kodebarang,
            'namabarang'        => $namabarang,
            'merkbarang'        => $merkbarang,
            'spesifikasi'       => $spekbarang,
            'no_seri'           => $no_seri,
            'ukuran'            => $ukuran,
            'bahan'             => $bahan,
            'tahun_pengadaan'   => $tahun_pengadaan ?: null,
            'tanggal_pembelian' => $tanggal_pembelian ?: null,
            'satuan'            => $satuanbarang ?: null,
            'harga'             => $harga ?: 0,
            'stok'              => $stok,
            'fotobarang'        => $foto,
            'barcode_file'      => $barcode_file,
            'catatan'           => $catatan,
            'statusbarang'      => 1,
            'created_at'        => date('Y-m-d H:i:s'),
            'updated_at'        => date('Y-m-d H:i:s')
        );

        $this->m_data->input_data($data, 'tb_produk');

        // penting: jangan timpa pesan error detail dari generate_qrcode_offline()
        if ($barcode_file) {
            $this->session->set_flashdata('success', 'Data barang berhasil ditambahkan.');
        }

        redirect('crud/index');
    }

    // =====================================================
    // FUNCTION: hapus
    // TUJUAN : Soft delete barang + hapus file QR code jika ada
    // =====================================================
    function hapus($id){
        $where = array('id' => $id);

        $old = $this->m_data->edit_data($where, 'tb_produk')->row();

        // hapus file qr lama jika ada
        if ($old && !empty($old->barcode_file) && file_exists('./uploads/barcode/'.$old->barcode_file)) {
            unlink('./uploads/barcode/'.$old->barcode_file);
        }

        $data = array(
            'statusbarang' => 0,
            'updated_at'   => date('Y-m-d H:i:s')
        );

        $this->m_data->update_data($where, $data, 'tb_produk');
        $this->session->set_flashdata('success', 'Data barang berhasil dihapus.');
        redirect('crud/index');
    }

    // =====================================================
    // FUNCTION: edit
    // TUJUAN : Menampilkan form edit barang
    // =====================================================
    function edit($id){
        $where = array('id' => $id);
        $data['produk'] = $this->m_data->edit_data($where, 'tb_produk')->result();
        $this->load->view('v_edit', $data);
    }

    // =====================================================
    // FUNCTION: update
    // TUJUAN : Update barang + upload foto opsional + regenerate QR code
    // =====================================================
    function update(){

        $id                = $this->input->post('id');
        $kodebarang        = trim($this->input->post('kodebarang'));
        $namabarang        = trim($this->input->post('namabarang'));
        $merkbarang        = trim($this->input->post('merkbarang'));
        $spekbarang        = trim($this->input->post('spekbarang'));
        $no_seri           = trim($this->input->post('no_seri'));
        $ukuran            = trim($this->input->post('ukuran'));
        $bahan             = trim($this->input->post('bahan'));
        $tahun_pengadaan   = trim($this->input->post('tahun_pengadaan'));
        $tanggal_pembelian = trim($this->input->post('tanggal_pembelian'));
        $satuanbarang      = trim($this->input->post('satuanbarang'));
        $harga             = str_replace(".", "", $this->input->post('harga'));
        $stok              = (int)$this->input->post('stok');
        $catatan           = trim($this->input->post('catatan'));

        if (empty($kodebarang)) {
            $this->session->set_flashdata('error', 'Kode barang wajib diisi.');
            redirect('crud/edit/'.$id);
            return;
        }

        $old = $this->m_data->edit_data(array('id' => $id), 'tb_produk')->row();

        $config['upload_path']   = './uploads/masterbarang/';
        $config['allowed_types'] = 'jpg|jpeg|png';
        $config['max_size']      = 8192; // 8 MB
        $config['encrypt_name']  = TRUE;

        if (!is_dir('./uploads/masterbarang/')) {
            mkdir('./uploads/masterbarang/', 0777, TRUE);
        }

        $this->load->library('upload', $config);

        // jika upload foto baru
        if (!empty($_FILES['fotobarang']['name'])) {

            if ($this->upload->do_upload('fotobarang')) {

                // hapus foto lama
                if ($old && $old->fotobarang && file_exists('./uploads/masterbarang/'.$old->fotobarang)) {
                    unlink('./uploads/masterbarang/'.$old->fotobarang);
                }

                $upload = $this->upload->data();
                $foto = $upload['file_name'];

                $data = array(
                    'kodebarang'        => $kodebarang,
                    'namabarang'        => $namabarang,
                    'merkbarang'        => $merkbarang,
                    'spesifikasi'       => $spekbarang,
                    'no_seri'           => $no_seri,
                    'ukuran'            => $ukuran,
                    'bahan'             => $bahan,
                    'tahun_pengadaan'   => $tahun_pengadaan ?: null,
                    'tanggal_pembelian' => $tanggal_pembelian ?: null,
                    'satuan'            => $satuanbarang ?: null,
                    'harga'             => $harga ?: 0,
                    'stok'              => $stok,
                    'fotobarang'        => $foto,
                    'catatan'           => $catatan,
                    'updated_at'        => date('Y-m-d H:i:s')
                );

            } else {
                $error = strip_tags($this->upload->display_errors());

                if (stripos($error, 'exceeds') !== false || stripos($error, 'larger than the permitted size') !== false) {
                    $error = 'Ukuran file terlalu besar. Maksimal 8MB.';
                } elseif (stripos($error, 'filetype you are attempting to upload is not allowed') !== false) {
                    $error = 'Format file tidak didukung. Gunakan JPG, JPEG, atau PNG.';
                }

                $this->session->set_flashdata('error', $error);
                redirect('crud/edit/'.$id);
                return;
            }

        } else {
            // jika tidak upload foto baru
            $data = array(
                'kodebarang'        => $kodebarang,
                'namabarang'        => $namabarang,
                'merkbarang'        => $merkbarang,
                'spesifikasi'       => $spekbarang,
                'no_seri'           => $no_seri,
                'ukuran'            => $ukuran,
                'bahan'             => $bahan,
                'tahun_pengadaan'   => $tahun_pengadaan ?: null,
                'tanggal_pembelian' => $tanggal_pembelian ?: null,
                'satuan'            => $satuanbarang ?: null,
                'harga'             => $harga ?: 0,
                'stok'              => $stok,
                'catatan'           => $catatan,
                'updated_at'        => date('Y-m-d H:i:s')
            );
        }

        // hapus QR code lama
        if ($old && !empty($old->barcode_file) && file_exists('./uploads/barcode/'.$old->barcode_file)) {
            unlink('./uploads/barcode/'.$old->barcode_file);
        }

        // generate QR code baru
        $barcode_file = $this->generate_qrcode_offline($kodebarang);
        $data['barcode_file'] = $barcode_file;

        $where = array('id' => $id);
        $this->m_data->update_data($where, $data, 'tb_produk');

        // penting: jangan timpa pesan error detail dari generate_qrcode_offline()
        if ($barcode_file) {
            $this->session->set_flashdata('success', 'Data barang berhasil diupdate.');
        }

        redirect('crud/index');
    }

    // =====================================================
    // FUNCTION: generate_qrcode_offline
    // TUJUAN : Membuat file QR code offline dari kodebarang
    // HASIL  : return nama file qrcode-BRG001.png
    // =====================================================
    function generate_qrcode_offline($kodebarang)
    {
        if (empty($kodebarang)) {
            $this->session->set_flashdata('error', 'Kode barang kosong, QR tidak bisa dibuat.');
            return null;
        }

        if (!is_dir('./uploads/barcode/')) {
            mkdir('./uploads/barcode/', 0777, TRUE);
        }

        $qrLibPath = APPPATH . 'libraries/phpqrcode/qrlib.php';

        if (!file_exists($qrLibPath)) {
            $this->session->set_flashdata('error', 'File qrlib.php tidak ditemukan di application/libraries/phpqrcode/.');
            return null;
        }

        if (!extension_loaded('gd')) {
            $this->session->set_flashdata('error', 'Ekstensi GD PHP belum aktif.');
            return null;
        }

        require_once $qrLibPath;

        if (!class_exists('QRcode')) {
            $this->session->set_flashdata('error', 'Class QRcode tidak ditemukan di qrlib.php.');
            return null;
        }

        $safe_kode = preg_replace('/[^A-Za-z0-9\-_]/', '_', $kodebarang);
        $filename  = 'qrcode-' . $safe_kode . '.png';
        $filepath  = FCPATH . 'uploads/barcode/' . $filename;

        if (file_exists($filepath)) {
            unlink($filepath);
        }

        try {
            QRcode::png($kodebarang, $filepath, 'H', 8, 2);
        } catch (Throwable $e) {
            $this->session->set_flashdata('error', 'QR gagal dibuat: ' . $e->getMessage());
            return null;
        } catch (Exception $e) {
            $this->session->set_flashdata('error', 'QR gagal dibuat: ' . $e->getMessage());
            return null;
        }

        if (file_exists($filepath)) {
            return $filename;
        }

        $this->session->set_flashdata('error', 'QR gagal dibuat. File PNG tidak terbentuk.');
        return null;
    }

    // =====================================================
    // FUNCTION: print_qr
    // TUJUAN : Menampilkan halaman cetak label QR per barang
    // =====================================================
    function print_qr($id)
    {
        $where = array('id' => $id);
        $data['barang'] = $this->m_data->edit_data($where, 'tb_produk')->row();

        if (!$data['barang']) {
            show_404();
        }

        $this->load->view('v_print_qr', $data);
    }

    // =====================================================
// FUNCTION: scan_qr
// TUJUAN : Menampilkan halaman scan QR
// =====================================================
function scan_qr()
{
    $this->load->view('v_scan_qr');
}

    // =====================================================
    // FUNCTION: cari_qr
    // TUJUAN : Cari barang berdasarkan hasil scan QR (kodebarang)
    // =====================================================
    function cari_qr($kodebarang = null)
    {
        if (empty($kodebarang)) {
            $this->session->set_flashdata('error', 'QR tidak terbaca.');
            redirect('crud/scan_qr');
            return;
        }

        $kodebarang = urldecode($kodebarang);

        $barang = $this->db
            ->where('kodebarang', $kodebarang)
            ->where('statusbarang', 1)
            ->get('tb_produk')
            ->row();

        if (!$barang) {
            $this->session->set_flashdata('error', 'Barang dengan kode ' . $kodebarang . ' tidak ditemukan.');
            redirect('crud/scan_qr');
            return;
        }

        $data['barang'] = $barang;
        $this->load->view('v_detail_scan', $data);
    }

        public function cari_kode($kode)
    {
        $barang = $this->db->get_where('tb_produk', ['kodebarang' => $kode])->row();

        if ($barang) {
            redirect('crud/detail/'.$barang->id);
        } else {
            $this->session->set_flashdata('error', 'Barang tidak ditemukan');
            redirect('crud/scan_qr');
        }
    }

        public function detail($id)
    {
        $data['barang'] = $this->db
            ->where('id', $id)
            ->where('statusbarang', 1)
            ->get('tb_produk')
            ->row();

        if (!$data['barang']) {
            show_404();
        }

        $data['stok_lokasi'] = $this->db
            ->select('stok_lokasi.*, lokasi.nama_lokasi, lokasi.lantai, unit_layanan.nama_unit')
            ->from('stok_lokasi')
            ->join('lokasi', 'lokasi.id_lokasi = stok_lokasi.id_lokasi', 'left')
            ->join('unit_layanan', 'unit_layanan.id_unit = lokasi.id_unit', 'left')
            ->where('stok_lokasi.id_barang', $id)
            ->get()
            ->result();

        $data['histori'] = $this->db
            ->where('id_barang', $id)
            ->order_by('tanggal', 'DESC')
            ->get('histori_barang')
            ->result();

        $this->load->view('v_detail_barang', $data);
    }


}