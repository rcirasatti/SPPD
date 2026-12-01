<?php if (!defined('BASEPATH')) exit('No direct script access allowed');
// Untuk database lama yang password-nya masih teks biasa. Hanya dari terminal: php index.php Migrasi password
class Migrasi extends CI_Controller
{
	function __construct(){
		parent::__construct();
		if ( ! is_cli()) show_404();
	}
	function password(){
		$this->db->query('ALTER TABLE users MODIFY PASSWORD varchar(255) NOT NULL');
		$jumlah = 0;
		foreach ($this->db->get('users')->result() as $u) {
			if (password_get_info($u->PASSWORD)['algo']) continue; // sudah di-hash
			$this->db->where('IDUSER', $u->IDUSER)->update('users', array('PASSWORD' => password_hash($u->PASSWORD, PASSWORD_DEFAULT)));
			$jumlah++;
		}
		echo $jumlah." password di-hash\n";
	}
}
