<?php 
if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class Auth_model extends CI_Model {

	public function cek_user($data) {
		$sql="SELECT u.IDUSER, u.USERNAME, u.PASSWORD, p.NAMALENGKAP, p.GMAIL, j.JABATAN, l.IDLEVEL, l.LEVEL
		FROM `users` as u 
		JOIN tb_pengguna as p on u.IDPENGGUNA=p.IDPENGGUNA
		JOIN jabatan as j on p.IDJABATAN = j.IDJABATAN
		JOIN level as l on j.IDLEVEL=l.IDLEVEL
		WHERE u.USERNAME = '".$data['USERNAME']."' and u.PASSWORD ='".$data['PASSWORD']."'";
		// print_r($sql);die();
		$query = $this->db->query($sql);
		return $query;
	}
	function tampil_data($id){
		$this->db->where('IDUSER',$id);
		$query = $this->db->get('users');
		$query->row();
	}


	public function getDiajukan($id){
		$sql = "SELECT p.IDPERMOHONAN, p.JUDUL,p.TUJUAN,p.TGL_BERANGKAT,p.TGL_KEMBALI, u.NAMALENGKAP,u.IDPENGGUNA, p.FILE, p.STATUS, p.INSERTED_AT,
		 (SELECT pe.NAMALENGKAP from tb_pengguna as pe where pe.IDPENGGUNA=p.DITINDAKLANJUT_OLEH) as DITINDAKLANJUT_OLEH
		 , p.DITINDAKLANJUT_PADA 
		FROM `tb_permohonan` as p 
		JOIN tb_pengguna as u on p.IDPEMOHON=u.IDPENGGUNA WHERE p.STATUS='Diajukan' and p.IDPEMOHON='$id' ";
		$query = $this->db->query($sql); return $query->num_rows();
	}
	public function getDiajukanAll(){
		$sql = "SELECT p.IDPERMOHONAN, p.JUDUL,p.TUJUAN,p.TGL_BERANGKAT,p.TGL_KEMBALI, u.NAMALENGKAP,u.IDPENGGUNA, p.FILE, p.STATUS, p.INSERTED_AT,
		 (SELECT pe.NAMALENGKAP from tb_pengguna as pe where pe.IDPENGGUNA=p.DITINDAKLANJUT_OLEH) as DITINDAKLANJUT_OLEH
		 , p.DITINDAKLANJUT_PADA 
		FROM `tb_permohonan` as p 
		JOIN tb_pengguna as u on p.IDPEMOHON=u.IDPENGGUNA WHERE p.STATUS='Diajukan' ";
		$query = $this->db->query($sql); return $query->num_rows();
	}

	public function getDisetujui($id){
		$sql = "SELECT p.IDPERMOHONAN, p.JUDUL,p.TUJUAN,p.TGL_BERANGKAT,p.TGL_KEMBALI, u.NAMALENGKAP,u.IDPENGGUNA, p.FILE, p.STATUS, p.INSERTED_AT,
		 (SELECT pe.NAMALENGKAP from tb_pengguna as pe where pe.IDPENGGUNA=p.DITINDAKLANJUT_OLEH) as DITINDAKLANJUT_OLEH
		 , p.DITINDAKLANJUT_PADA 
		FROM `tb_permohonan` as p 
		JOIN tb_pengguna as u on p.IDPEMOHON=u.IDPENGGUNA WHERE p.STATUS='Disetujui' and p.IDPEMOHON='$id' ";
		$query = $this->db->query($sql); return $query->num_rows();
	}
	public function getDisetujuiAll(){
		$sql = "SELECT p.IDPERMOHONAN, p.JUDUL,p.TUJUAN,p.TGL_BERANGKAT,p.TGL_KEMBALI, u.NAMALENGKAP,u.IDPENGGUNA, p.FILE, p.STATUS, p.INSERTED_AT,
		 (SELECT pe.NAMALENGKAP from tb_pengguna as pe where pe.IDPENGGUNA=p.DITINDAKLANJUT_OLEH) as DITINDAKLANJUT_OLEH
		 , p.DITINDAKLANJUT_PADA 
		FROM `tb_permohonan` as p 
		JOIN tb_pengguna as u on p.IDPEMOHON=u.IDPENGGUNA WHERE p.STATUS='Disetujui' ";
		$query = $this->db->query($sql); return $query->num_rows();
	}

	public function getDilaksanakan($id){
		$sql = "SELECT p.IDPERMOHONAN, p.JUDUL,p.TUJUAN,p.TGL_BERANGKAT,p.TGL_KEMBALI, u.NAMALENGKAP,u.IDPENGGUNA, p.FILE, p.STATUS, p.INSERTED_AT,
		 (SELECT pe.NAMALENGKAP from tb_pengguna as pe where pe.IDPENGGUNA=p.DITINDAKLANJUT_OLEH) as DITINDAKLANJUT_OLEH
		 , p.DITINDAKLANJUT_PADA 
		FROM `tb_permohonan` as p 
		JOIN tb_pengguna as u on p.IDPEMOHON=u.IDPENGGUNA WHERE p.STATUS='Dilaksanakan' and p.IDPEMOHON='$id' ";
		$query = $this->db->query($sql); return $query->num_rows();
	}
	public function getDilaksanakanAll(){
		$sql = "SELECT p.IDPERMOHONAN, p.JUDUL,p.TUJUAN,p.TGL_BERANGKAT,p.TGL_KEMBALI, u.NAMALENGKAP,u.IDPENGGUNA, p.FILE, p.STATUS, p.INSERTED_AT,
		 (SELECT pe.NAMALENGKAP from tb_pengguna as pe where pe.IDPENGGUNA=p.DITINDAKLANJUT_OLEH) as DITINDAKLANJUT_OLEH
		 , p.DITINDAKLANJUT_PADA 
		FROM `tb_permohonan` as p 
		JOIN tb_pengguna as u on p.IDPEMOHON=u.IDPENGGUNA WHERE p.STATUS='Dilaksanakan' ";
		$query = $this->db->query($sql); return $query->num_rows();
	}

	public function getDitolak($id){
		$sql = "SELECT p.IDPERMOHONAN, p.JUDUL,p.TUJUAN,p.TGL_BERANGKAT,p.TGL_KEMBALI, u.NAMALENGKAP,u.IDPENGGUNA, p.FILE, p.STATUS, p.INSERTED_AT,
		 (SELECT pe.NAMALENGKAP from tb_pengguna as pe where pe.IDPENGGUNA=p.DITINDAKLANJUT_OLEH) as DITINDAKLANJUT_OLEH
		 , p.DITINDAKLANJUT_PADA 
		FROM `tb_permohonan` as p 
		JOIN tb_pengguna as u on p.IDPEMOHON=u.IDPENGGUNA WHERE p.STATUS='Ditolak' and p.IDPEMOHON='$id' ";
		$query = $this->db->query($sql); return $query->num_rows();
	}
	public function getDitolakAll(){
		$sql = "SELECT p.IDPERMOHONAN, p.JUDUL,p.TUJUAN,p.TGL_BERANGKAT,p.TGL_KEMBALI, u.NAMALENGKAP,u.IDPENGGUNA, p.FILE, p.STATUS, p.INSERTED_AT,
		 (SELECT pe.NAMALENGKAP from tb_pengguna as pe where pe.IDPENGGUNA=p.DITINDAKLANJUT_OLEH) as DITINDAKLANJUT_OLEH
		 , p.DITINDAKLANJUT_PADA 
		FROM `tb_permohonan` as p 
		JOIN tb_pengguna as u on p.IDPEMOHON=u.IDPENGGUNA WHERE p.STATUS='Ditolak' ";
		$query = $this->db->query($sql); return $query->num_rows();
	} 

}
?>