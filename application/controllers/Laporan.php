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
		// print_r($data['id']);die();
		$res = $this->Laporan_model->getLaporan($data['id']);
		echo json_encode($res);
	}
	function delete(){
		$data = json_decode(file_get_contents('php://input'), true);
		$data = array( 'IDLAPDINAS' => $data['id']);
		$res = $this->Laporan_model->deleteLaporan($data); echo $res;
	}
	function selectPerintah(){
		$res = $this->Laporan_model->getSelectPerintah();
		echo json_encode($res);
	}
}
?>