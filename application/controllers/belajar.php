<?php
defined('BASEPATH') OR exit('No direct script access allowed');
 
class Belajar extends CI_Controller {
	
	function __construct(){
		parent::__construct();
	//	$this->load->helper('html');
		$this->load->model('m_data');
	}
 
	//public function index(){
	//	echo "ini method 1 index pada controller belajar";
	//}
 
//	public function halo(){
//		$data=array(
//			'judul'=>"cara membuat view pada ci",
//			'tutorial' => "codeingentir 3 "
//		);
//		$this->load->view('view_produk',$data);
		
		//$data['nama_web']="belajar ngoding budi utomo"	;
		//$this->load->view('ngoding/view_produk',$data);
//	
	
	 function produk(){
			$data['produk'] = $this->m_data->ambil_data()->result();
			$this->load->view('v_produk.php',$data);
		}
 
}