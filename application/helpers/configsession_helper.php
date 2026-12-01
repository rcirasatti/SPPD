<?php 

function session(){
	$CI = get_instance();
	$result = array(
		'logged_in' => $CI->session->userdata('logged_in'), 
		'NAMALENGKAP' => $CI->session->userdata('NAMALENGKAP'), 
		'USERNAME' => $CI->session->userdata('USERNAME'), 
		'IDUSER' => $CI->session->userdata('IDUSER'), 
		'IDPENGGUNA' => $CI->session->userdata('IDPENGGUNA'), 
		'IDLEVEL' => $CI->session->userdata('IDLEVEL'), 
		'LEVEL' => $CI->session->userdata('LEVEL'), 
		'JABATAN' => $CI->session->userdata('JABATAN'), 
		'GMAIL' => $CI->session->userdata('GMAIL'), 

	);
	return $result;
}

function cek_login(){
	$CI = get_instance();
	if ($CI->session->userdata('logged_in')=="" || ! $CI->session->userdata('IDPENGGUNA')) {
		redirect('Auth');
	}
}

// Batasi akses di sisi server, contoh: cek_level('ADMIN', 'PETUGAS')
function cek_level(...$level){
	$CI = get_instance();
	if ( ! in_array($CI->session->userdata('LEVEL'), $level, TRUE)) {
		show_error('Anda tidak memiliki akses ke halaman ini.', 403, 'Akses ditolak');
	}
}

// Kolom filter berasal dari browser, jadi hanya nama kolom yang terdaftar yang boleh masuk SQL
function kolom_filter($kolom, $daftar){
	return in_array($kolom, $daftar, TRUE) ? $kolom : $daftar[0];
}

function limit_data($data){
	return ' limit '.max(0, (int) $data['start']).','.min(1000, max(1, (int) $data['length']));
}

?>