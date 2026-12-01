<?php if (!defined('BASEPATH')) exit('No direct script access allowed');
class Permohonan extends CI_Controller
{
	function __construct(){
		parent::__construct();
		$this->load->helper(array('text','configsession',));
		$this->load->model('Permohonan_model'); 
		cek_login();
	}
	function index(){
		$data['title'] = "Data Permohonan"; 
		// print session = $session['sessionName']; sessionname in configsession_helper file.
		$data['session']= session();
		$this->template->load('_template', '_dataPermohonan', $data);
	}
	function getData(){
		
		$session= session();
		$LEVEL= $session['LEVEL'];
		// print_r($LEVEL);die();
		if($LEVEL=='PEMOHON'){
			$data = array(
				'start' => $_POST['start'],
				'length' => $_POST['length'],
				'filtervalue' => $_POST['filtervalue'],
				'filtertext' => $_POST['filtertext'],
				'IDUSER' => $session['IDUSER'],
			);

			$res = $this->Permohonan_model->getDataPemohon($data); echo json_encode($res);
		} else{
			$data = array(
				'start' => $_POST['start'],
				'length' => $_POST['length'],
				'filtervalue' => $_POST['filtervalue'],
				'filtertext' => $_POST['filtertext'],
			);
			$res = $this->Permohonan_model->getDataPermohonan($data); echo json_encode($res);
		}
	}
	function getDataSelect(){
		$data = json_decode(file_get_contents('php://input'), true);
		$res = $this->Permohonan_model->getPermohonan($data['id']); 
		echo json_encode($res);
	}

	function getDataPrint(){
		$data = json_decode(file_get_contents('php://input'), true);
		$ress = $this->Permohonan_model->getPrint($data['id']);
		$br = strtotime($ress['TGL_BERANGKAT']);
		$kb = strtotime($ress['TGL_KEMBALI']);
		$diff= $kb-$br;
		 $hari = floor($diff / (1000 * 3600 * 24)) + 1 . ' Hari'; // Umur anda dalam hitungan hari
		 $res = array('data' => $ress, 'hari' => $hari,);
		// print_r($hari);die();
		 echo json_encode($res);
		}
		function cetak()
		{
			$data = json_decode(file_get_contents('php://input'), true);
			$res = $this->Permohonan_model->getPermohonan($data['id']); 
		// $cetak= json_encode($res);
			$this->load->view('cetak',$res);
		}
		function save(){
			$data = json_decode(file_get_contents('php://input'), true);
			$date = date("Y-m-d");
			$check = $this->Permohonan_model->checkId($_POST['JUDUL']);
			if($check == "OK"){

		// configurasi Upload
				$config['upload_path'] = 'upload/';
				$config['allowed_types'] = 'pdf';
		// $config['max_size'] = 1024 * 8;
				$config['encrypt_name'] = FALSE;
				$this->load->library('upload', $config);
				$file_element_name = 'userfile';

				$data = array(
					'IDPERMOHONAN' =>generateKodeForm('PM','tambah'),
					'JUDUL' =>$_POST['JUDUL'],
					'IDPEMOHON' =>$_POST['idpemohon'],
					'TUJUAN' =>$_POST['TUJUAN'],
					'TGL_BERANGKAT' =>$_POST['TGL_BERANGKAT'],
					'TGL_KEMBALI' =>$_POST['TGL_KEMBALI'],
					'STATUS' =>'Diajukan',
					'INSERTED_AT' =>$date,
				);
			// Upload Surat Undangan
				if ($this->upload->do_upload($file_element_name)) {
					$uploadData = $this->upload->data();
					$data['FILE'] = $uploadData['file_name'];
				}
			// print_r($data); die();
				$this->Permohonan_model->insertPermohonan($data);
			}


			$res = array("result" => $check); echo json_encode($res);
		}
		function savePerintah(){
			$data = json_decode(file_get_contents('php://input'), true);
			$date = date("Y-m-d");
		// print_r($data);die();
		// $check = $this->Permohonan_model->checkId($data['NOMORSURAT']);
		// if($check == "OK"){
			$insertPerintah = array(
				'IDPERINTAH' =>$data['IDPERMOHONAN'],
				'NOMORSURAT' =>$data['NOMORSURAT'],
				'IDDANA' =>$data['IDDANA'],
				'JUMLAH' =>$data['JUMLAH'],
				'INSERT_PADA' =>$date,
			);
			$this->Permohonan_model->insertPerintah($insertPerintah);

			if($data['JUMLAHPESERTA']==1){
				$updatePerintah = array(
					'IDPERMOHONAN' =>$data['IDPERMOHONAN'],
					'PESERTA_1' =>$data['IDPENGGUNA1'],
					'PESERTA_2' =>'-',
					'STATUS' =>'Dilaksanakan',
				);
			} elseif ($data['JUMLAHPESERTA']==2) {
				$updatePerintah = array(
					'IDPERMOHONAN' =>$data['IDPERMOHONAN'],
					'PESERTA_1' =>$data['IDPENGGUNA1'],
					'PESERTA_2' =>$data['IDPENGGUNA2'],
					'STATUS' =>'Dilaksanakan',
				);
			} else{
				$updatePerintah = array(
					'IDPERMOHONAN' =>$data['IDPERMOHONAN'],
					'PESERTA_1' =>'-',
					'PESERTA_2' =>'-',
					'STATUS' =>'Dilaksanakan',
				);

			}
			$this->Permohonan_model->updatePerintah($updatePerintah);
		// }
			$res = array("result" => $data); echo json_encode($res);
		}
		function saveLaporan(){
			$data = json_decode(file_get_contents('php://input'), true);
			$date = date("Y-m-d");
		// print_r($data);die();

		// configurasi Upload
			$config['upload_path'] = 'upload/';
			$config['allowed_types'] = 'pdf';
		// $config['max_size'] = 1024 * 8;
			$config['encrypt_name'] = FALSE;
			$this->load->library('upload', $config);
			$file_element_name = 'userfile';

			$insertLaporan = array(
				'IDLAPDINAS' =>generateKodeForm('LD','tambah'),
				'DESKRIPSI' =>$_POST['DESKRIPSI'],
				'IDPELAPOR' =>$_POST['idpemohon'],
				'IDPERINTAH' =>$_POST['IDPERMOHONAN'],
				'INSERT_AT' =>$date,
			);
			if ($this->upload->do_upload($file_element_name)) {
				$uploadData = $this->upload->data();
				$insertLaporan['LAPORAN'] = $uploadData['file_name'];
			}
			// print_r($insertLaporan);die();
			$this->Permohonan_model->insertLaporan($insertLaporan);
			$updateLaporan = array(
				'IDPERMOHONAN' =>$_POST['IDPERMOHONAN'],
				'STATUS' =>'Selesai',
			);
			$this->Permohonan_model->updateLaporan($updateLaporan);
		// }
			$res = array("result" => $data); echo json_encode($res);
		}
		function update(){
			$data = json_decode(file_get_contents('php://input'), true);

			// configurasi Upload
			$config['upload_path'] = 'upload/';
			$config['allowed_types'] = 'pdf';
		// $config['max_size'] = 1024 * 8;
			$config['encrypt_name'] = FALSE;
			$this->load->library('upload', $config);
			$file_element_name = 'userfile';

			$data = array(
				'IDPERMOHONAN' =>$_POST['IDPERMOHONAN'],
				'JUDUL' =>$_POST['JUDUL'],
				'IDPEMOHON' =>$_POST['idpemohon'],
				'TUJUAN' =>$_POST['TUJUAN'],
				'TGL_BERANGKAT' =>$_POST['TGL_BERANGKAT'],
				'TGL_KEMBALI' =>$_POST['TGL_KEMBALI'],
			// 'FILE' =>$_POST['FILE'],
			// 'STATUS' =>$_POST['STATUS'],
			);
		// Upload Surat Undangan
			if ($this->upload->do_upload($file_element_name)) {
				$uploadData = $this->upload->data();
				$data['FILE'] = $uploadData['file_name'];
			}
		// print_r($data); die();
			$this->Permohonan_model->updatePermohonan($data);

			$res = array("result" => $data); echo json_encode($res);
		}
		function setuju(){
			$data = json_decode(file_get_contents('php://input'), true);
			$s= session();
		// print_r($s);die();
			$date = date("Y-m-d");
			$data = array(
				'IDPERMOHONAN' =>$data['id'],
				'STATUS' =>'Disetujui',
				'DITINDAKLANJUT_OLEH' =>$s['IDUSER'],
				'DITINDAKLANJUT_PADA' =>$date,

			);
		// print_r($data); die();
			$res = $this->Permohonan_model->setujuPermohonan($data);

			echo json_encode($res);
		}
		function tolak(){
			$data = json_decode(file_get_contents('php://input'), true);
			$s= session();
			$date = date("Y-m-d");
			$data = array(
				'IDPERMOHONAN' =>$data['id'],
				'STATUS' =>'Ditolak',
				'DITINDAKLANJUT_OLEH' =>$s['IDUSER'],
				'DITINDAKLANJUT_PADA' =>$date,
			);
		// print_r($data); die();
			$res = $this->Permohonan_model->tolakPermohonan($data);

			echo json_encode($res);
		}
		function delete(){
			$data = json_decode(file_get_contents('php://input'), true);
			$data = array( 'IDPERMOHONAN' => $data['id']);
			$res = $this->Permohonan_model->deletePermohonan($data); echo $res;
		}
		function checkId(){
			$data = json_decode(file_get_contents('php://input'), true);
			$check = $this->Permohonan_model->checkId($data['id']);
			$res = array( 'res' => $check); echo json_encode($res);
		}
		function selectDana(){
			$res = $this->Permohonan_model->getselectDana();
			echo json_encode($res);
		}
		function selectPengguna(){
			$res = $this->Permohonan_model->getselectPengguna();
			echo json_encode($res);
		}
		function selectPenggunaN(){
			$res = $this->Permohonan_model->getselectPenggunaN();
			echo json_encode($res);
		}
	}
	?>