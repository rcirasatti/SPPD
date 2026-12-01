<?php if (!defined('BASEPATH')) exit('No direct script access allowed');
class Pengguna extends CI_Controller
{
	function __construct(){
		parent::__construct();
		$this->load->helper(array('text','configsession'));
		$this->load->model('Pengguna_model');
		cek_login();
		cek_level('ADMIN');
	}
	function index(){
		$data['title'] = "Data Pengguna";
		// print session = $session['sessionName']; sessionname in configsession_helper file.
		$data['session']= session();
		$this->template->load('_template', '_dataPengguna', $data);
	}
	function getData(){
		$data = array(
			'start' => $_POST['start'],
			'length' => $_POST['length'],
			'filtervalue' => $_POST['filtervalue'],
			'filtertext' => $_POST['filtertext']
		);
		$res = $this->Pengguna_model->getDataPengguna($data); echo json_encode($res);
	}
	function getDataSelect(){
		$data = json_decode(file_get_contents('php://input'), true);
		$res = $this->Pengguna_model->getPengguna($data['id']);
		echo json_encode($res);
	}
	function save(){
		$data = json_decode(file_get_contents('php://input'), true);
		$check = $this->Pengguna_model->checkId($data['NAMALENGKAP']);
		if(empty($data['IDJABATAN']) || ! $this->Pengguna_model->jabatanAda($data['IDJABATAN'])){
			$check = "Jabatan belum dipilih";
		}
		if($check == "OK"){
			$data = array(
				'IDPENGGUNA'  =>$data['IDPENGGUNA'],
				'NIP'         =>$data['NIP'],
				'NAMALENGKAP' =>$data['NAMALENGKAP'],
				'ALAMAT'      =>$data['ALAMAT'],
				'NOHP'        =>$data['NOHP'],
				'GMAIL'       =>$data['GMAIL'],
				'IDJABATAN'   =>$data['IDJABATAN'],
				'KETERANGAN'  =>$data['KETERANGAN'],

			);
			$this->Pengguna_model->insertPengguna($data);
		}
		$res = array("result" => $check); echo json_encode($res);
	}
	function update(){
		$data = json_decode(file_get_contents('php://input'), true);
		// $check = $this->Pengguna_model->checkId($data['NAMALENGKAP']);
		// if($check == "OK"){
		$data = array(
			'IDPENGGUNA'  =>$data['IDPENGGUNA'],
			'NIP'         =>$data['NIP'],
			'NAMALENGKAP' =>$data['NAMALENGKAP'],
			'ALAMAT'      =>$data['ALAMAT'],
			'NOHP'        =>$data['NOHP'],
			'GMAIL'       =>$data['GMAIL'],
			'IDJABATAN'   =>$data['IDJABATAN'],
			'KETERANGAN'  =>$data['KETERANGAN'],
		);
		// jabatan kosong/tidak valid = tidak diubah
		if(empty($data['IDJABATAN']) || ! $this->Pengguna_model->jabatanAda($data['IDJABATAN'])){
			unset($data['IDJABATAN']);
		}
		$this->Pengguna_model->updatePengguna($data);
		// }

		$res = array("result" => $data); echo json_encode($res);
	}
	function delete(){
		$data = json_decode(file_get_contents('php://input'), true);
		$data = array( 'IDPENGGUNA' => $data['id']);
		$res = $this->Pengguna_model->deletePengguna($data); echo $res;
	}
	function checkId(){
		$data = json_decode(file_get_contents('php://input'), true);
		$check = $this->Pengguna_model->checkId($data['id']);
		$res = array( 'res' => $check); echo json_encode($res);
	}
	function selectJabatan(){
		$res = $this->Pengguna_model->getselectJabatan();
		echo json_encode($res);
	}
}
?>