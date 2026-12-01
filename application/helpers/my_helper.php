<?php
function seo_title($s) {

    $c = array (' ');
    $d = array ('-','/','\\',',','.','#',':',';','\'','"','[',']','{','}',')','(','|','`','~','!','@','%','$','^','&','*','=','?','+');
    $s = str_replace($d, '', $s); // Hilangkan karakter yang telah disebutkan di array $d
    $s = strtolower(str_replace($c, '-', $s)); // Ganti spasi dengan tanda - dan ubah hurufnya menjadi kecil semua
    return $s;

}

function generateKodeForm($kode, $status){
	$CI = get_instance();
	$CI->load->model('HelperModel');
	$res = $CI->HelperModel->getDataUrut($kode);
	$reskode = '';
	if($status == 'get'){
		$reskode = generateId($res[0]->noUrut,$kode);
	} else {
		$CI->HelperModel->updateDataUrut($kode, $res[0]->noUrut);
		$reskode = generateId(($res[0]->noUrut+1),$kode);
	}
	return $reskode;
}

function generateId($kode,$namaForm){
	$id = substr($kode,0,3);
	$nmForm = strtoupper(substr($namaForm, 0,2));

	$tahun = date("y");
	$bulan = date("m");
	// ate("h:i:sa")
	// $detik = substr(date("sa"),0,2)+1;

	$jumlah = substr($kode,0,6);

	$hasil = $jumlah;

	$pk_n = strlen($hasil);
	if($pk_n == 1){

		$jumlah = "00000".$hasil;

	}else if($pk_n == 2){

		$jumlah = "0000".$hasil;

	}else if($pk_n == 3){

		$jumlah = "000".$hasil;

	}else if($pk_n == 4){

		$jumlah = "00".$hasil;

	}else if($pk_n == 5){

		$jumlah = "0".$hasil;

	}else if($pk_n == 6){

		$jumlah = $hasil;

	} else{

		$jumlah = "Data Error";

	}
	return $data = $nmForm.'-'.$tahun.''.$bulan.''.$jumlah;

}