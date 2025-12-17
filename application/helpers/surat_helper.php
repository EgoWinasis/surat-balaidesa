<?php
if (!defined('BASEPATH')) exit('No direct script access allowed');

function templateSurat()
{
	$CI = &get_instance();

	$CI->db->order_by('perihal', 'asc');

	return $CI->db->get('surat')->result();
}

function nama($notar)
{
	$CI = &get_instance();

	$CI->db->where('notar', $notar);
	$taruna = $CI->db->get('taruna')->row();

	if ($taruna) {
		return $taruna->nama;
	} else {
		return '';
	}
}

function cekIdentitas($idUser)
{
	$CI = &get_instance();

	$CI->db->select('user.name, identitas.*');

	$CI->db->join('user', 'user.id = identitas.user_id', 'inner');
	$identitas = $CI->db->get_where('identitas', ['user_id' => $idUser])->row();

	return $identitas;
}

function bulan($bulan)
{
	switch ($bulan) {
		case 1:
			$bulan = "Januari";
			break;
		case 2:
			$bulan = "Februari";
			break;
		case 3:
			$bulan = "Maret";
			break;
		case 4:
			$bulan = "April";
			break;
		case 5:
			$bulan = "Mei";
			break;
		case 6:
			$bulan = "Juni";
			break;
		case 7:
			$bulan = "Juli";
			break;
		case 8:
			$bulan = "Agustus";
			break;
		case 9:
			$bulan = "September";
			break;
		case 10:
			$bulan = "Oktober";
			break;
		case 11:
			$bulan = "November";
			break;
		case 12:
			$bulan = "Desember";
			break;

		default:
			$bulan = Date('F');
			break;
	}
	return $bulan;
}

function hari($hari)
{
	if ($hari == 1) {
		$hari = "Senin";
	} else if ($hari == 2) {
		$hari = "Selasa";
	} else if ($hari == 3) {
		$hari = "Rabu";
	} else if ($hari == 4) {
		$hari = "Kamis";
	} else if ($hari == 5) {
		$hari = "Jum'at";
	} else if ($hari == 6) {
		$hari = "Sabtu";
	} else if ($hari == 7) {
		$hari = "Ahad";
	}
	return $hari;
}

function tanggal($tgl)
{
	$tanggal = substr($tgl, 8, 2);
	$bulan = bulan(substr($tgl, 5, 2));
	$tahun = substr($tgl, 0, 4);
	$waktu = substr($tgl, 11);
	return $tanggal . ' ' . $bulan . ' ' . $tahun;
}

function tanggal_indo()
{
	$tanggal = Date('d') . " " . bulan(date('m')) . " " . Date('Y');
	return $tanggal;
}


function tgl_indo($tgl)
{
	$tanggal = substr($tgl, 8, 2);
	$bulan = bulan(substr($tgl, 5, 2));
	$tahun = substr($tgl, 0, 4);
	return $tanggal . ' ' . $bulan . ' ' . $tahun;
}
