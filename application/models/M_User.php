<?php
defined('BASEPATH') or exit('No direct script access allowed');

class M_User extends CI_Model
{
	public function getOneSurat($where)
	{
		$this->db->where($where);

		return $this->db->get('surat')->row();
	}

	public function getRiwayat($where)
	{
		$this->db->select('surat.perihal, surat.kode, permohonan.*, user.name');
		$this->db->join('surat', 'surat.id = permohonan.idSurat', 'inner');
		$this->db->join('user', 'user.id = permohonan.createdBy', 'inner');

		$this->db->where($where);

		$this->db->order_by('permohonan.id', 'desc');

		return $this->db->get('permohonan')->result();
	}
}

/* End of file M_User.php */
