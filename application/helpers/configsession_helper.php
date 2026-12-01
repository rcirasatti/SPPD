<?php 

function session(){
	$CI = get_instance();
	$result = array(
		'logged_in' => $CI->session->userdata('logged_in'), 
		'NAMALENGKAP' => $CI->session->userdata('NAMALENGKAP'), 
		'USERNAME' => $CI->session->userdata('USERNAME'), 
		'IDUSER' => $CI->session->userdata('IDUSER'), 
		'IDLEVEL' => $CI->session->userdata('IDLEVEL'), 
		'LEVEL' => $CI->session->userdata('LEVEL'), 
		'JABATAN' => $CI->session->userdata('JABATAN'), 
		'GMAIL' => $CI->session->userdata('GMAIL'), 

	);
	return $result;
}

function cek_login(){
	$CI = get_instance();
	if ($CI->session->userdata('logged_in')=="") {
		redirect('Auth');
	}
}

?>