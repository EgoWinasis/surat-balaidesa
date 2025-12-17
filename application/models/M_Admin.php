<?php
defined('BASEPATH') or exit('No direct script access allowed');

class M_Admin extends CI_Model
{
    public function getTable($table)
    {
        return $this->db->get($table)->result();
    }

    public function getPenduduk()
    {
        $this->db->where('role', 2);
        return $this->db->get('user')->result();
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

    public function getTahunIni($where = null)
    {
        $this->db->select('YEAR(createdAt) as tahun');
        if ($where) {
            $this->db->where($where);
        }

        $this->db->order_by('tahun', 'desc');
        $this->db->limit(1);

        $query = $this->db->get('permohonan');
        if ($query->num_rows() > 0) {
            $query = $query->row();
            return $query->tahun;
        } else {
            return null; // Or handle the case where no data is found
        }
    }

    public function getBulanIni($where = null)
    {
        $this->db->select('MONTH(createdAt) as bulan');
        if ($where) {
            $this->db->where($where);
        }
        $this->db->order_by('bulan', 'desc');
        $this->db->limit(1);

        $query = $this->db->get('permohonan');
        if ($query->num_rows() > 0) {
            $query = $query->row();
            return $query->bulan;
        } else {
            return null; // Or handle the case where no data is found
        }
    }

    public function getTahun($where = null)
    {
        $this->db->select('YEAR(createdAt) as tahun');
        if ($where) {
            $this->db->where($where);
        }
        $this->db->group_by('tahun');
        $this->db->order_by('tahun', 'desc');

        return $this->db->get('permohonan')->result();
    }
}

/* End of file M_Admin.php */
