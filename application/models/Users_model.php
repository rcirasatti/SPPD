<?php class Users_model extends CI_Model{
	public function getDataUsers($data){
		$queryall = $this->db->get('users');
		$kolom = kolom_filter($data['filtervalue'], array('USERNAME', 'IDUSER'));
		$sql = "SELECT u.IDUSER, u.USERNAME, l.NAMALENGKAP 
		FROM users as u join tb_pengguna as l on u.IDPENGGUNA=l.IDPENGGUNA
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
	public function getUsers($IDUSER){
		$sql = "SELECT u.IDUSER, u.USERNAME,'' as PASSWORD,l.IDPENGGUNA, l.NAMALENGKAP 
		FROM users as u join tb_pengguna as l on u.IDPENGGUNA=l.IDPENGGUNA WHERE IDUSER=? ";
		$query = $this->db->query($sql, array($IDUSER)); return $query->result();
	}
	public function getUsersPengguna($IDPENGGUNA){
		$sql = "SELECT u.IDUSER, u.USERNAME,'' as PASSWORD,l.IDPENGGUNA, l.NAMALENGKAP
		FROM users as u join tb_pengguna as l on u.IDPENGGUNA=l.IDPENGGUNA WHERE u.IDPENGGUNA=? order by u.IDUSER";
		$query = $this->db->query($sql, array((string) $IDPENGGUNA)); return $query->result();
	}
	public function insertUsers($data){
		$query = $this->db->insert('users', $data); return $query;
	}
	public function updateUsers($data){
		$this->db->where('IDUSER',$data['IDUSER']); 
		$query=$this->db->update('users',$data); return $query;
	}
	public function deleteUsers($data){
		$query=$this->db->delete('users',$data); return $query;
	}
	public function checkId($USERNAME){
		$sql = "SELECT * FROM users WHERE USERNAME=? ";
		$query = $this->db->query($sql, array($USERNAME));
		$total = $query->num_rows();
		if($total > 0){
			return "Data Sama";
		} else {
			return "OK";
		}
	}
	public function getSelectPengguna(){
		$sql = "SELECT * FROM tb_pengguna";
		$query = $this->db->query($sql);
		return $query->result();
	}
}
?>