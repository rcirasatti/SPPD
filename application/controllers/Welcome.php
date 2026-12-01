<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Welcome extends CI_Controller {
	public function __construct() {
		parent::__construct();
		$this->load->helper(array('text','configsession'));
		cek_login();
	}
	public function index() {
		$data['session'] = session();
		// $data['username'] = $this->session->userdata('username');
		$this->template->load('_template', '_dashboard', $data);
	}
	public function logout() {
		$checkSession = array(
			'logged_in', 
			'NAMALENGKAP', 
			'USERNAME', 
			'IDLEVEL', 
			'LEVEL', 
			'JABATAN', 
			'GMAIL', 

		);

		$this->session->unset_userdata($checkSession);
		// $this->session->unset_userdata('id_level');
		session_destroy();
		redirect('Auth');
	}
}
