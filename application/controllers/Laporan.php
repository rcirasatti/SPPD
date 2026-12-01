<?php if (!defined('BASEPATH')) exit('No direct script access allowed');
class Laporan extends CI_Controller
{
	function __construct(){
		parent::__construct();
		$this->load->helper(array('text','configsession'));
		$this->load->model('Laporan_model'); 
		cek_login();
	}
	function index(){
		$data['title'] = "Data Model"; 
		// print session = $session['sessionName']; sessionname in configsession_helper file.
		$data['session'] = session();
		$this->template->load('_template', '_dataLaporan', $data);
	}
	function getData(){

		$session= session();
		$LEVEL= $session['LEVEL'];
		// print_r($LEVEL);die();
		if($LEVEL=='PEMOHON'){
			$data = array(
				'start' => $_POST['start'],
				'length' => $_POST['length'],
				'filtervalue' => $_POST['filtervalue'],
				'filtertext' => $_POST['filtertext'],
				'IDUSER' => $session['IDUSER'],
			);

			$res = $this->Laporan_model->getDataPemohon($data); echo json_encode($res);
		} else{
			$data = array(
				'start' => $_POST['start'],
				'length' => $_POST['length'],
				'filtervalue' => $_POST['filtervalue'],
				'filtertext' => $_POST['filtertext'],
			);
			$res = $this->Laporan_model->getDataLaporan($data); echo json_encode($res);
		}
	}

	function getDataSelect(){
		$data = json_decode(file_get_contents('php://input'), true);
		$res = $this->Laporan_model->getLaporan($data['id']);
		$session = session();
		if($session['LEVEL']=='PEMOHON' && ($res === array() || $res[0]->IDPELAPOR != $session['IDPENGGUNA'])){
			show_error('Anda tidak memiliki akses ke data ini.', 403, 'Akses ditolak');
		}
		echo json_encode($res);
	}
	function delete(){
		cek_level('ADMIN');
		$data = json_decode(file_get_contents('php://input'), true);
		$data = array( 'IDLAPDINAS' => $data['id']);
		$res = $this->Laporan_model->deleteLaporan($data); echo $res;
	}
}
?>