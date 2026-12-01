<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class Auth extends CI_Controller {

	public function __construct() {
		parent::__construct();
		$this->load->helper('configsession');
	}

	public function index() {
		$this->load->view('loginnew');
	}

	public function cek_login() {
		$username = (string) $this->input->post('USERNAME');
		$password = (string) $this->input->post('PASSWORD');
		$this->load->model('Auth_model'); // load Auth_model

		$hasil = $this->Auth_model->cek_user($username);
		// print_r($hasil);die();
		if ($hasil->num_rows() == 1 && password_verify($password, $hasil->row()->PASSWORD)) {
			$this->session->sess_regenerate(TRUE);

			foreach ($hasil->result() as $sess) {
				// set session data
				$sess_data['logged_in'] = 'Sudah Loggin';
				$sess_data['NAMALENGKAP'] = $sess->NAMALENGKAP;
				$sess_data['USERNAME'] = $sess->USERNAME;
				$sess_data['IDUSER'] = $sess->IDUSER;
				$sess_data['IDPENGGUNA'] = $sess->IDPENGGUNA;
				$sess_data['IDLEVEL'] = $sess->IDLEVEL;
				$sess_data['LEVEL'] = $sess->LEVEL;
				$sess_data['JABATAN'] = $sess->JABATAN;
				$sess_data['GMAIL'] = $sess->GMAIL;
				$this->session->set_userdata($sess_data);
			}
			redirect('Welcome');
		}
		else {
			echo "<script>alert('Gagal login: Cek USERNAME, PASSWORD!');history.go(-1);</script>";
		}
	}
	function getDataDiajukan(){
		$this->load->model('Auth_model'); // load Auth_model
		cek_login();
		$session = session();
		if ($session['LEVEL']=='PEMOHON') {
		$res = $this->Auth_model->getDiajukan($session['IDPENGGUNA']); 
		} else{
		$res = $this->Auth_model->getDiajukanAll(); 
		}
		echo json_encode($res);
	}
	function getDataDisetujui(){
		$this->load->model('Auth_model'); // load Auth_model
		cek_login();
		$session = session();
		if ($session['LEVEL']=='PEMOHON') {
		$res = $this->Auth_model->getDisetujui($session['IDPENGGUNA']); 
		} else{
		$res = $this->Auth_model->getDisetujuiAll(); 
		}
		echo json_encode($res);
	}
	function getDataDilaksanakan(){
		$this->load->model('Auth_model'); // load Auth_model
		cek_login();
		$session = session();
		if ($session['LEVEL']=='PEMOHON') {
		$res = $this->Auth_model->getDilaksanakan($session['IDPENGGUNA']); 
		} else{
		$res = $this->Auth_model->getDilaksanakanAll(); 
		}
		echo json_encode($res);
	}
	function getDataDitolak(){
		$this->load->model('Auth_model'); // load Auth_model
		cek_login();
		$session = session();
		if ($session['LEVEL']=='PEMOHON') {
		$res = $this->Auth_model->getDitolak($session['IDPENGGUNA']); 
		} else{
		$res = $this->Auth_model->getDitolakAll(); 
		}
		echo json_encode($res);
	}
}
?>