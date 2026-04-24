<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_data extends CI_Model{

    // =========================
    // MASTER BARANG
    // =========================
    function ambil_data(){
        return $this->db->get('tb_produk');
    }

    function tampil_data(){
        $this->db->where('statusbarang', 1);
        $this->db->order_by('id', 'DESC');
        return $this->db->get('tb_produk');
    }

    function get_barang_aktif(){
        $this->db->where('statusbarang', 1);
        $this->db->order_by('namabarang', 'ASC');
        return $this->db->get('tb_produk');
    }

    function get_barang_by_id($id_barang){
        return $this->db->get_where('tb_produk', array(
            'id' => $id_barang,
            'statusbarang' => 1
        ));
    }

    // =========================
    // MASTER UNIT LAYANAN
    // =========================
    function get_unit(){
        $this->db->where('status', 1);
        $this->db->order_by('nama_unit', 'ASC');
        return $this->db->get('unit_layanan');
    }

    // =========================
    // MASTER LOKASI
    // =========================
    function get_lokasi(){
        $this->db->select('lokasi.*, unit_layanan.nama_unit, unit_layanan.jenis_unit');
        $this->db->from('lokasi');
        $this->db->join('unit_layanan', 'lokasi.id_unit = unit_layanan.id_unit');
        $this->db->where('lokasi.status', 1);
        $this->db->order_by('unit_layanan.nama_unit', 'ASC');
        $this->db->order_by('lokasi.nama_lokasi', 'ASC');
        return $this->db->get();
    }

    function get_lokasi_by_id($id_lokasi){
        $this->db->select('lokasi.*, unit_layanan.nama_unit, unit_layanan.jenis_unit');
        $this->db->from('lokasi');
        $this->db->join('unit_layanan', 'lokasi.id_unit = unit_layanan.id_unit');
        $this->db->where('lokasi.id_lokasi', $id_lokasi);
        $this->db->where('lokasi.status', 1);
        return $this->db->get();
    }

    function get_lokasi_by_unit($id_unit){
    $this->db->where('id_unit', $id_unit);
    $this->db->where('status', 1);
    $this->db->order_by('nama_lokasi', 'ASC');
    return $this->db->get('lokasi');
    }
    // =========================
    // STOK LOKASI
    // =========================
    function get_stok_lokasi(){
        $this->db->select('
            stok_lokasi.*,
            tb_produk.kodebarang,
            tb_produk.namabarang,
            tb_produk.merkbarang,
            tb_produk.spesifikasi,
            tb_produk.satuan,
            lokasi.nama_lokasi,
            lokasi.jenis_lokasi,
            unit_layanan.nama_unit
        ');
        $this->db->from('stok_lokasi');
        $this->db->join('tb_produk', 'stok_lokasi.id_barang = tb_produk.id');
        $this->db->join('lokasi', 'stok_lokasi.id_lokasi = lokasi.id_lokasi');
        $this->db->join('unit_layanan', 'lokasi.id_unit = unit_layanan.id_unit');
        $this->db->order_by('unit_layanan.nama_unit', 'ASC');
        $this->db->order_by('lokasi.nama_lokasi', 'ASC');
        $this->db->order_by('tb_produk.namabarang', 'ASC');
        return $this->db->get();
    }

    function get_stok_lokasi_by_barang($id_barang, $id_lokasi){
        return $this->db->get_where('stok_lokasi', array(
            'id_barang' => $id_barang,
            'id_lokasi' => $id_lokasi
        ));
    }

    function get_barang_stok_bebas(){
        $this->db->where('statusbarang', 1);
        $this->db->where('stok >', 0);
        $this->db->order_by('namabarang', 'ASC');
        return $this->db->get('tb_produk');
    }

    function get_barang_lokasi($id_lokasi){
        $this->db->select('
            stok_lokasi.id_stok,
            stok_lokasi.id_barang,
            stok_lokasi.id_lokasi,
            stok_lokasi.qty,
            tb_produk.kodebarang,
            tb_produk.namabarang,
            tb_produk.merkbarang,
            tb_produk.spesifikasi,
            tb_produk.satuan
        ');
        $this->db->from('stok_lokasi');
        $this->db->join('tb_produk', 'stok_lokasi.id_barang = tb_produk.id');
        $this->db->where('stok_lokasi.id_lokasi', $id_lokasi);
        $this->db->where('stok_lokasi.qty >', 0);
        $this->db->where('tb_produk.statusbarang', 1);
        $this->db->order_by('tb_produk.namabarang', 'ASC');
        return $this->db->get();
    }


    // =========================
    // DISTRIBUSI
    // =========================
    function get_distribusi(){
        $this->db->select('
            distribusi.*,
            distribusi_detail.id_barang,
            distribusi_detail.qty as qty_distribusi,
            tb_produk.kodebarang,
            tb_produk.namabarang,
            asal.nama_lokasi as lokasi_asal,
            asal.lantai as lantai_asal,
            unit_asal.nama_unit as unit_asal,
            tujuan.nama_lokasi as lokasi_tujuan,
            tujuan.lantai as lantai_tujuan,
            unit_tujuan.nama_unit as unit_tujuan,
            stok_asal.qty as qty_sisa_asal
        ');
        $this->db->from('distribusi');
        $this->db->join('distribusi_detail', 'distribusi.id_distribusi = distribusi_detail.id_distribusi', 'left');
        $this->db->join('tb_produk', 'distribusi_detail.id_barang = tb_produk.id', 'left');
        $this->db->join('lokasi as asal', 'distribusi.id_lokasi_asal = asal.id_lokasi', 'left');
        $this->db->join('unit_layanan as unit_asal', 'asal.id_unit = unit_asal.id_unit', 'left');
        $this->db->join('lokasi as tujuan', 'distribusi.id_lokasi_tujuan = tujuan.id_lokasi', 'left');
        $this->db->join('unit_layanan as unit_tujuan', 'tujuan.id_unit = unit_tujuan.id_unit', 'left');
        $this->db->join(
            'stok_lokasi as stok_asal',
            'stok_asal.id_barang = distribusi_detail.id_barang AND stok_asal.id_lokasi = distribusi.id_lokasi_asal',
            'left'
        );
        $this->db->order_by('distribusi.id_distribusi', 'DESC');
        return $this->db->get();
    }

    function get_distribusi_detail($id_distribusi){
        $this->db->select('
            distribusi_detail.*,
            tb_produk.kodebarang,
            tb_produk.namabarang,
            tb_produk.merkbarang,
            tb_produk.spesifikasi,
            tb_produk.satuan
        ');
        $this->db->from('distribusi_detail');
        $this->db->join('tb_produk', 'distribusi_detail.id_barang = tb_produk.id');
        $this->db->where('distribusi_detail.id_distribusi', $id_distribusi);
        return $this->db->get();
    }

    function get_distribusi_by_id($id_distribusi){
            $this->db->select('
                distribusi.*,
                asal.nama_lokasi as lokasi_asal,
                asal.lantai as lantai_asal,
                unit_asal.nama_unit as unit_asal,
                tujuan.nama_lokasi as lokasi_tujuan,
                tujuan.lantai as lantai_tujuan,
                unit_tujuan.nama_unit as unit_tujuan
            ');
            $this->db->from('distribusi');
            $this->db->join('lokasi as asal', 'distribusi.id_lokasi_asal = asal.id_lokasi', 'left');
            $this->db->join('unit_layanan as unit_asal', 'asal.id_unit = unit_asal.id_unit', 'left');
            $this->db->join('lokasi as tujuan', 'distribusi.id_lokasi_tujuan = tujuan.id_lokasi', 'left');
            $this->db->join('unit_layanan as unit_tujuan', 'tujuan.id_unit = unit_tujuan.id_unit', 'left');
            $this->db->where('distribusi.id_distribusi', $id_distribusi);
            return $this->db->get();
        }
    // =========================
    // HISTORI BARANG
    // =========================
    function get_histori_barang(){
        $this->db->select('
            histori_barang.*,
            tb_produk.kodebarang,
            tb_produk.namabarang,
            asal.nama_lokasi as lokasi_asal,
            tujuan.nama_lokasi as lokasi_tujuan
        ');
        $this->db->from('histori_barang');
        $this->db->join('tb_produk', 'histori_barang.id_barang = tb_produk.id', 'left');
        $this->db->join('lokasi as asal', 'histori_barang.id_lokasi_asal = asal.id_lokasi', 'left');
        $this->db->join('lokasi as tujuan', 'histori_barang.id_lokasi_tujuan = tujuan.id_lokasi', 'left');
        $this->db->order_by('histori_barang.id_histori', 'DESC');
        return $this->db->get();
    }
     // =========================
    // KIR
    // =========================
        function get_kir_lokasi(){
            $this->db->select('
                lokasi.id_lokasi,
                lokasi.nama_lokasi,
                lokasi.jenis_lokasi,
                lokasi.lantai,
                unit_layanan.nama_unit,
                unit_layanan.jenis_unit
            ');
            $this->db->from('lokasi');
            $this->db->join('unit_layanan', 'lokasi.id_unit = unit_layanan.id_unit');
            $this->db->where('lokasi.status', 1);
            $this->db->order_by('unit_layanan.nama_unit', 'ASC');
            $this->db->order_by('lokasi.nama_lokasi', 'ASC');
            return $this->db->get();
        }
        function get_kir_by_lokasi($id_lokasi){
            $this->db->select('
                stok_lokasi.*,
                tb_produk.kodebarang,
                tb_produk.namabarang,
                tb_produk.merkbarang,
                tb_produk.spesifikasi,
                tb_produk.no_seri,
                tb_produk.ukuran,
                tb_produk.bahan,
                tb_produk.tahun_pengadaan,
                tb_produk.satuan,
                tb_produk.catatan as catatan_barang,
                lokasi.nama_lokasi,
                lokasi.jenis_lokasi,
                lokasi.lantai,
                unit_layanan.nama_unit
            ');
            $this->db->from('stok_lokasi');
            $this->db->join('tb_produk', 'stok_lokasi.id_barang = tb_produk.id');
            $this->db->join('lokasi', 'stok_lokasi.id_lokasi = lokasi.id_lokasi');
            $this->db->join('unit_layanan', 'lokasi.id_unit = unit_layanan.id_unit');
            $this->db->where('stok_lokasi.id_lokasi', $id_lokasi);
            $this->db->where('tb_produk.statusbarang', 1);
            $this->db->where('stok_lokasi.qty >', 0);
            $this->db->order_by('tb_produk.namabarang', 'ASC');
            return $this->db->get();
        }


    // =========================
    // FUNGSI UMUM
    // =========================
    function input_data($data, $table){
        return $this->db->insert($table, $data);
    }

    function hapus_data($where, $table){
        $this->db->where($where);
        return $this->db->delete($table);
    }

    function edit_data($where, $table){
        return $this->db->get_where($table, $where);
    }

    function update_data($where, $data, $table){
        $this->db->where($where);
        return $this->db->update($table, $data);
    }
}