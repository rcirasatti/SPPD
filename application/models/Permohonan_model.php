<?php class Permohonan_model extends CI_Model{
	public function getDataPermohonan($data){
		$queryall = $this->db->get('tb_permohonan');
		$kolom = kolom_filter($data['filtervalue'], array('JUDUL', 'NAMALENGKAP', 'STATUS', 'INSERTED_AT'));
		$sql = "SELECT p.IDPERMOHONAN, p.JUDUL,p.TUJUAN,p.TGL_BERANGKAT,p.TGL_KEMBALI, u.NAMALENGKAP,u.IDPENGGUNA, p.FILE, p.STATUS, p.INSERTED_AT,
		 (SELECT pe.NAMALENGKAP from tb_pengguna as pe where pe.IDPENGGUNA=p.DITINDAKLANJUT_OLEH) as DITINDAKLANJUT_OLEH
		 , p.DITINDAKLANJUT_PADA 
		FROM `tb_permohonan` as p 
		JOIN tb_pengguna as u on p.IDPEMOHON=u.IDPENGGUNA
		where $kolom like ? order by STATUS ASC, INSERTED_AT DESC".limit_data($data);
		$query = $this->db->query($sql, array('%'.$data['filtertext'].'%'));
		$data = $query->result();
		$total = $queryall->num_rows();
		$dataRecord = array(
			"RecordsTotal" => $total,
			"RecordsFiltered" => $total,
			"Data" => $data,
		); return $dataRecord;
	}
	public function getDataPemohon($data){
		$queryall = $this->db->get('tb_permohonan');
		$kolom = kolom_filter($data['filtervalue'], array('JUDUL', 'NAMALENGKAP', 'STATUS', 'INSERTED_AT'));
		$sql = "SELECT p.IDPERMOHONAN, p.JUDUL,p.TUJUAN,p.TGL_BERANGKAT,p.TGL_KEMBALI, u.NAMALENGKAP,u.IDPENGGUNA, p.FILE, p.STATUS, p.INSERTED_AT,
		 (SELECT pe.NAMALENGKAP from tb_pengguna as pe where pe.IDPENGGUNA=p.DITINDAKLANJUT_OLEH) as DITINDAKLANJUT_OLEH
		 , p.DITINDAKLANJUT_PADA 
		FROM `tb_permohonan` as p 
		JOIN tb_pengguna as u on p.IDPEMOHON=u.IDPENGGUNA
		join users as s on u.IDPENGGUNA=s.IDPENGGUNA 
		where s.IDUSER=? and $kolom like ? order by STATUS ASC, INSERTED_AT DESC".limit_data($data);
		$query = $this->db->query($sql, array($data['IDUSER'], '%'.$data['filtertext'].'%'));
		$data = $query->result();
		$total = $queryall->num_rows();
		$dataRecord = array(
			"RecordsTotal" => $total,
			"RecordsFiltered" => $total,
			"Data" => $data,
		); return $dataRecord;
	}
	public function getPermohonan($IDPERMOHONAN){
		$sql = "SELECT p.IDPERMOHONAN, p.JUDUL,p.TUJUAN,p.TGL_BERANGKAT,p.TGL_KEMBALI, u.NAMALENGKAP,u.IDPENGGUNA, p.FILE, p.STATUS, p.INSERTED_AT FROM `tb_permohonan` as p JOIN tb_pengguna as u on p.IDPEMOHON=u.IDPENGGUNA WHERE IDPERMOHONAN=? ";
		$query = $this->db->query($sql, array((string) $IDPERMOHONAN)); return $query->result();
	}
	public function getPrint($IDPERMOHONAN){
		$sql = "SELECT p.IDPERMOHONAN,p.TUJUAN,p.TGL_BERANGKAT,u.NAMALENGKAP,u.NIP,p.TGL_KEMBALI, p.JUDUL,j.JABATAN,CONCAT(u.NAMALENGKAP,' / ',u.NIP) AS PEMOHON1,u.IDPENGGUNA,s.INSERT_PADA,

		 (SELECT p1.NAMALENGKAP from tb_pengguna as p1 where p1.IDPENGGUNA=p.PESERTA_1) as PESERTA_1,
		 (SELECT p2.NAMALENGKAP from tb_pengguna as p2 where p2.IDPENGGUNA=p.PESERTA_2) as PESERTA_2, 
	

		 CONCAT('NOMOR : ',s.NOMORSURAT) AS NOMORSURAT,CONCAT('Menghadiri Undangan ',p.JUDUL,' di ',p.TUJUAN) AS UNTUK, d.IDDANA,CONCAT(d.SUMBERDANA,' / ',s.JUMLAH) AS SUMBERDANA, p.INSERTED_AT FROM `tb_permohonan` as p JOIN tb_pengguna as u on p.IDPEMOHON=u.IDPENGGUNA JOIN tb_perintahjalan as s on p.IDPERMOHONAN=s.IDPERINTAH join jabatan as j on u.IDJABATAN=j.IDJABATAN join tb_sumberdana AS d on s.IDDANA=d.IDDANA WHERE IDPERMOHONAN=? ";
		$query = $this->db->query($sql, array((string) $IDPERMOHONAN)); return $query->row_array();
	}
	public function insertPermohonan($data){
		$query = $this->db->insert('tb_permohonan', $data); return $query;
	}
	public function insertPerintah($insertPerintah){
		$query = $this->db->insert('tb_perintahjalan', $insertPerintah); return $query;
	}
	public function updatePerintah($updatePerintah){
		$this->db->where('IDPERMOHONAN',$updatePerintah['IDPERMOHONAN']); 
		$query=$this->db->update('tb_permohonan',$updatePerintah); return $query;
	}
	public function insertLaporan($insertLaporan){
		$query = $this->db->insert('tb_lapdinas', $insertLaporan); return $query;
	}
	public function updateLaporan($updateLaporan){
		$this->db->where('IDPERMOHONAN',$updateLaporan['IDPERMOHONAN']); 
		$query=$this->db->update('tb_permohonan',$updateLaporan); return $query;
	}
	public function updatePermohonan($data){
		$this->db->where('IDPERMOHONAN',$data['IDPERMOHONAN']); 
		$query=$this->db->update('tb_permohonan',$data); return $query;
	}
	public function deletePermohonan($data){
		$query=$this->db->delete('tb_permohonan',$data); return $query;
	}
	public function setujuPermohonan($data){
		$this->db->where('IDPERMOHONAN',$data['IDPERMOHONAN']); 
		$query=$this->db->update('tb_permohonan',$data); return $query;
	}
	public function tolakPermohonan($data){
		$this->db->where('IDPERMOHONAN',$data['IDPERMOHONAN']); 
		$query=$this->db->update('tb_permohonan',$data); return $query;
	}
	public function checkId($JUDUL){
		$sql = "SELECT * FROM tb_permohonan WHERE JUDUL=? ";
		$query = $this->db->query($sql, array($JUDUL));
		$total = $query->num_rows();
		if($total > 0){
			return "Data Sama";
		} else {
			return "OK";
		}
	}
	public function getSelectDana(){
		$sql = "SELECT * FROM tb_sumberdana";
		$query = $this->db->query($sql);
		return $query->result();
	}
	public function getSelectPengguna(){
		$sql = "SELECT p.IDPENGGUNA as IDPENGGUNA1, p.NAMALENGKAP as NAMALENGKAP1 FROM tb_pengguna as p";
		$query = $this->db->query($sql);
		return $query->result();
	}
	public function getSelectPenggunaN(){
		$sql = "SELECT p.IDPENGGUNA as IDPENGGUNA2, p.NAMALENGKAP as NAMALENGKAP2 FROM tb_pengguna as p";
		$query = $this->db->query($sql);
		return $query->result();
	}
}
?>