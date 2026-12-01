<?php class Pengguna_model extends CI_Model{
	public function getDataPengguna($data){
		$queryall = $this->db->get('tb_pengguna');
		$kolom = kolom_filter($data['filtervalue'], array('NAMALENGKAP', 'IDPENGGUNA'));
		$sql = "SELECT u.IDPENGGUNA,u.NIP, u.NAMALENGKAP,u.ALAMAT, u.NOHP,u.GMAIL,u.KETERANGAN, l.JABATAN FROM tb_pengguna as u join jabatan as l on u.IDJABATAN=l.IDJABATAN
		where $kolom like ?".limit_data($data);
		$query = $this->db->query($sql, array('%'.$data['filtertext'].'%'));
		$data = $query->result();
		$total = $queryall->num_rows();
		$dataRecord = array(
			"RecordsTotal" => $total,
			"RecordsFiltered" => $total,
			"Data" => $data,
		); return $dataRecord;
	}
	public function getPengguna($IDPENGGUNA){
		$sql = "SELECT u.IDPENGGUNA,u.NIP, u.NAMALENGKAP,u.ALAMAT, u.NOHP,u.GMAIL,u.KETERANGAN, u.IDJABATAN, l.JABATAN,p.IDUSER, p.USERNAME, '' as PASSWORD
		FROM tb_pengguna as u join jabatan as l on u.IDJABATAN=l.IDJABATAN left join users as p on u.IDPENGGUNA=p.IDPENGGUNA WHERE u.IDPENGGUNA=? ";
		$query = $this->db->query($sql, array($IDPENGGUNA)); return $query->result();
	}
	public function insertPengguna($data){
		$query = $this->db->insert('tb_pengguna', $data); return $query;
	}
	public function updatePengguna($data){
		$this->db->where('IDPENGGUNA',$data['IDPENGGUNA']); 
		$query=$this->db->update('tb_pengguna',$data); return $query;
	}
	public function deletePengguna($data){
		$query=$this->db->delete('tb_pengguna',$data); return $query;
	}
	public function checkId($NAMALENGKAP){
		$sql = "SELECT * FROM tb_pengguna WHERE NAMALENGKAP=? ";
		$query = $this->db->query($sql, array($NAMALENGKAP));
		$total = $query->num_rows();
		if($total > 0){
			return "Data Sama";
		} else {
			return "OK";
		}
	}
	public function jabatanAda($IDJABATAN){
		return $this->db->where('IDJABATAN', (string) $IDJABATAN)->count_all_results('jabatan') > 0;
	}
	public function getselectJabatan(){
		$sql = "SELECT * FROM jabatan";
		$query = $this->db->query($sql);
		return $query->result();
	}
}
?>
