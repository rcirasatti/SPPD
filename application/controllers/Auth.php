<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class Auth extends CI_Controller {

	public function index() {
		$this->load->view('loginnew');
	}

	public function cek_login() {
		$data = array('USERNAME' => $this->input->post('USERNAME', TRUE),
			'PASSWORD' => $this->input->post('PASSWORD', TRUE)
		);
		$this->load->model('Auth_model'); // load Auth_model

		$hasil = $this->Auth_model->cek_user($data);
		// print_r($hasil);die();
		if ($hasil->num_rows() == 1) {

			foreach ($hasil->result() as $sess) {
				// set session data
				$sess_data['logged_in'] = 'Sudah Loggin';
				$sess_data['NAMALENGKAP'] = $sess->NAMALENGKAP;
				$sess_data['USERNAME'] = $sess->USERNAME;
				$sess_data['IDUSER'] = $sess->IDUSER;
				$sess_data['IDLEVEL'] = $sess->IDLEVEL;
				$sess_data['LEVEL'] = $sess->LEVEL;
				$sess_data['JABATAN'] = $sess->JABATAN;
				$sess_data['GMAIL'] = $sess->GMAIL;
				$this->session->set_userdata($sess_data);
				$data['sess_data'] = $this->Auth_model->tampil_data($this->session->userdata('id'));
			}
			redirect('Welcome');
		}
		else {
			echo "<script>alert('Gagal login: Cek USERNAME, PASSWORD!');history.go(-1);</script>";
		}
	}
	function getDataDiajukan(){
		$this->load->model('Auth_model'); // load Auth_model
		$data = json_decode(file_get_contents('php://input'), true);
		// print_r($data);die();
		if ($data['level']=='PEMOHON') {
		$res = $this->Auth_model->getDiajukan($data['idpemohon']); 
		} else{
		$res = $this->Auth_model->getDiajukanAll(); 
		}
		echo json_encode($res);
	}
	function getDataDisetujui(){
		$this->load->model('Auth_model'); // load Auth_model
		$data = json_decode(file_get_contents('php://input'), true);
		// print_r($data);die();
		if ($data['level']=='PEMOHON') {
		$res = $this->Auth_model->getDisetujui($data['idpemohon']); 
		} else{
		$res = $this->Auth_model->getDisetujuiAll(); 
		}
		echo json_encode($res);
	}
	function getDataDilaksanakan(){
		$this->load->model('Auth_model'); // load Auth_model
		$data = json_decode(file_get_contents('php://input'), true);
		// print_r($data);die();
		if ($data['level']=='PEMOHON') {
		$res = $this->Auth_model->getDilaksanakan($data['idpemohon']); 
		} else{
		$res = $this->Auth_model->getDilaksanakanAll(); 
		}
		echo json_encode($res);
	}
	function getDataDitolak(){
		$this->load->model('Auth_model'); // load Auth_model
		$data = json_decode(file_get_contents('php://input'), true);
		// print_r($data);die();
		if ($data['level']=='PEMOHON') {
		$res = $this->Auth_model->getDitolak($data['idpemohon']); 
		} else{
		$res = $this->Auth_model->getDitolakAll(); 
		}
		echo json_encode($res);
	}
}
?>