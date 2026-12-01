<?php class Laporan_model extends CI_Model{
	public function getDataLaporan($data){
		$queryall = $this->db->get('tb_lapdinas');
		$kolom = kolom_filter($data['filtervalue'], array('INSERT_AT'));
		$sql = "SELECT l.IDLAPDINAS, l.DESKRIPSI,p.NAMALENGKAP,l.INSERT_AT,l.LAPORAN,l.IDPERINTAH, o.JUDUL,CONCAT(d.SUMBERDANA,' / ',s.JUMLAH) AS SUMBERDANA  FROM `tb_lapdinas`AS l JOIN tb_pengguna as p on l.IDPELAPOR=p.IDPENGGUNA JOIN tb_perintahjalan as s on l.IDPERINTAH=s.IDPERINTAH JOIN tb_permohonan as o on o.IDPERMOHONAN=s.IDPERINTAH join tb_sumberdana AS d on s.IDDANA=d.IDDANA 
		where $kolom like ? order by INSERT_AT DESC".limit_data($data);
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
		$queryall = $this->db->get('tb_lapdinas');
		$kolom = kolom_filter($data['filtervalue'], array('INSERT_AT'));
		$sql = "SELECT l.IDLAPDINAS, l.DESKRIPSI,p.NAMALENGKAP,l.INSERT_AT,l.LAPORAN,l.IDPERINTAH, o.JUDUL,CONCAT(d.SUMBERDANA,' / ',s.JUMLAH) AS SUMBERDANA  FROM `tb_lapdinas`AS l JOIN tb_pengguna as p on l.IDPELAPOR=p.IDPENGGUNA JOIN tb_perintahjalan as s on l.IDPERINTAH=s.IDPERINTAH JOIN tb_permohonan as o on o.IDPERMOHONAN=s.IDPERINTAH join tb_sumberdana AS d on s.IDDANA=d.IDDANA join users as r on p.IDPENGGUNA=r.IDPENGGUNA  where r.IDUSER=? and $kolom like ? order by INSERT_AT DESC".limit_data($data);
		$query = $this->db->query($sql, array($data['IDUSER'], '%'.$data['filtertext'].'%'));
		$data = $query->result();
		$total = $queryall->num_rows();
		$dataRecord = array(
			"RecordsTotal" => $total,
			"RecordsFiltered" => $total,
			"Data" => $data,
		); return $dataRecord;
	}

	public function getLaporan($IDLAPDINAS){
		$sql = "SELECT l.IDLAPDINAS, l.IDPELAPOR, l.DESKRIPSI,p.NAMALENGKAP,l.INSERT_AT,l.LAPORAN,l.IDPERINTAH, o.JUDUL,CONCAT(d.SUMBERDANA,' / ',s.JUMLAH) AS SUMBERDANA  FROM `tb_lapdinas`AS l JOIN tb_pengguna as p on l.IDPELAPOR=p.IDPENGGUNA JOIN tb_perintahjalan as s on l.IDPERINTAH=s.IDPERINTAH JOIN tb_permohonan as o on o.IDPERMOHONAN=s.IDPERINTAH join tb_sumberdana AS d on s.IDDANA=d.IDDANA WHERE IDLAPDINAS=? ";
		$query = $this->db->query($sql, array((string) $IDLAPDINAS)); return $query->result();
	}
	public function deleteLaporan($data){
		$query=$this->db->delete('tb_lapdinas',$data); return $query;
	}
}
?>