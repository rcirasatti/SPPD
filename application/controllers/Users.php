<?php if (!defined('BASEPATH')) exit('No direct script access allowed');
class Users extends CI_Controller
{
	function __construct(){
		parent::__construct();
		$this->load->helper(array('text','configsession'));
		$this->load->model('Users_model'); 
		cek_login();
		cek_level('ADMIN');
	}
	function index(){
		$data['title'] = "Data Users"; 
		// print session = $session['sessionName']; sessionname in configsession_helper file.
		$data['session']= session();
		$this->template->load('_template', '_dataUsers', $data);
	}
	function getData(){
		$data = array(
			'start' => $_POST['start'],
			'length' => $_POST['length'],
			'filtervalue' => $_POST['filtervalue'],
			'filtertext' => $_POST['filtertext']
		);
		$res = $this->Users_model->getDataUsers($data); echo json_encode($res);
	}
	function getDataSelect(){
		$data = json_decode(file_get_contents('php://input'), true);
		// dari halaman Pengguna, akun dicari lewat IDPENGGUNA (bukan IDUSER)
		$res = isset($data['idpengguna']) ? $this->Users_model->getUsersPengguna($data['idpengguna']) : $this->Users_model->getUsers($data['id']);
		echo json_encode($res);
	}
	function save(){
		$data = json_decode(file_get_contents('php://input'), true);
		$check = $this->Users_model->checkId($data['USERNAME']);
		if((string) $data['PASSWORD'] === ''){
			$check = "Password kosong";
		}
		if($check == "OK"){
			$data = array(
				'IDUSER' =>$data['IDUSER'],
				'USERNAME' =>$data['USERNAME'],
				'PASSWORD' =>password_hash($data['PASSWORD'], PASSWORD_DEFAULT),
				'IDPENGGUNA' =>$data['IDPENGGUNA'],
				// 'kode_jenis' =>$data['kode_jenis'],

			);
			$this->Users_model->insertUsers($data);
		}
		$res = array("result" => $check); echo json_encode($res);
	}
	function update(){
		$data = json_decode(file_get_contents('php://input'), true);
		// $check = $this->Users_model->checkId($data['USERNAME']);
		// if($check == "OK"){
		$data = array(
			'IDUSER' =>$data['IDUSER'],
			'USERNAME' =>$data['USERNAME'],
			'PASSWORD' =>$data['PASSWORD'],
			// pemilik akun (IDPENGGUNA) tidak boleh berubah saat edit
				// 'kode_jenis' =>$data['kode_jenis'],
		);
		// password kosong = tidak diubah
		if((string) $data['PASSWORD'] === ''){
			unset($data['PASSWORD']);
		} else {
			$data['PASSWORD'] = password_hash($data['PASSWORD'], PASSWORD_DEFAULT);
		}
		$this->Users_model->updateUsers($data);
		unset($data['PASSWORD']);
		// }

		$res = array("result" => $data); echo json_encode($res);
	}
	function updateN(){
		$data = json_decode(file_get_contents('php://input'), true);
		// $check = $this->Users_model->checkId($data['USERNAME']);
		// if($check == "OK"){
		$data = array(
			'IDUSER' =>$data['IDUSER'],
			'USERNAME' =>$data['USERNAME'],
			'PASSWORD' =>$data['PASSWORD'],
				// 'kode_jenis' =>$data['kode_jenis'],
		);
		// password kosong = tidak diubah
		if((string) $data['PASSWORD'] === ''){
			unset($data['PASSWORD']);
		} else {
			$data['PASSWORD'] = password_hash($data['PASSWORD'], PASSWORD_DEFAULT);
		}
		$this->Users_model->updateUsers($data);
		unset($data['PASSWORD']);
		// }

		$res = array("result" => $data); echo json_encode($res);
	}
	function delete(){
		$data = json_decode(file_get_contents('php://input'), true);
		$data = array( 'IDUSER' => $data['id']);
		$res = $this->Users_model->deleteUsers($data); echo $res;
	}
	function checkId(){
		$data = json_decode(file_get_contents('php://input'), true);
		$check = $this->Users_model->checkId($data['id']);
		$res = array( 'res' => $check); echo json_encode($res);
	}
	function selectPengguna(){
		$res = $this->Users_model->getselectPengguna();
		echo json_encode($res);
	}
}
?>