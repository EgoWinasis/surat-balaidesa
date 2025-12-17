<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Permohonan extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        if (empty($this->session->userdata('log_user'))) {
            $this->session->set_flashdata('toastr-error', 'Anda Belum Login');
            redirect('auth', 'refresh');
        }

        $this->db->where('id', $this->session->userdata('id'));
        $this->dt_user = $this->db->get('user')->row();

        $this->db->where('id', $this->dt_user->id);
        $this->dt_identitas = $this->db->get('identitas')->row();

        $identitas = $this->db->get_where('identitas', ['user_id' => $this->dt_user->id])->row();
        if (!$this->$identitas) {
            $this->session->set_flashdata('toastr-error', 'Anda Belum mengisi identitas!');
            redirect($_SERVER['HTTP_REFERER'], 'refresh');
        }

        $this->load->model('M_User', 'user');
    }

    public function index()
    {

        echo json_encode($this->dt_identitas);
        die;

        $idSurat = $this->input->get('surat');

        if ($idSurat) {
            $this->db->where('id', $idSurat);
            $surat = $this->db->get('surat')->row();

            if ($surat->kode == 'SUKET') {
                $v_surat = 'user/v_suket';
            } else if ($surat->kode == 'DOMISILI') {
                $v_surat = 'user/v_domisili';
            } else if ($surat->kode == 'TUGAS') {
                $v_surat = 'user/v_tugas';
            } else if ($surat->kode == 'KIS') {
                $v_surat = 'user/v_kis';
            } else {
                $v_surat = null;
            }
        } else {
            $v_surat = null;
        }

        $data = [
            'title'   => 'Permohonan Surat',
            'sidebar' => 'user/v_sidebar',
            'page'    => 'user/v_permohonan',
            'v_surat' => $v_surat,
            'idSurat' => $idSurat
        ];

        $this->load->view('index', $data);
    }

    public function riwayat()
    {
        $data = [
            'title'   => 'Riwayat Permohonan',
            'sidebar' => 'user/v_sidebar',
            'page'    => 'user/v_riwayat',
            'riwayat' => $this->user->getRiwayat([
                'permohonan.createdBy' => $this->dt_user->id
            ])
        ];

        $this->load->view('index', $data);
    }

    public function detail($id)
    {
        $permohonan = $this->user->getRiwayat([
            'permohonan.id' => $id
        ])[0];

        if ($permohonan->kode == 'SUKET') {
            $v_surat = 'user/v_suket';
        } else if ($permohonan->kode == 'DOMISILI') {
            $v_surat = 'user/v_domisili';
        } else if ($permohonan->kode == 'TUGAS') {
            $v_surat = 'user/v_tugas';
        } else if ($permohonan->kode == 'KIS') {
            $v_surat = 'user/v_kis';
        } else {
            $v_surat = null;
        }

        $data = [
            'title'      => 'Detail Permohonan Surat',
            'sidebar'    => 'user/v_sidebar',
            'page'       => 'user/v_permohonan',
            'permohonan' => $permohonan,
            'v_surat'    => $v_surat,
            'idSurat'    => $permohonan->idSurat
        ];

        $this->load->view('index', $data);
    }

    public function add()
    {
        $post = $this->input->post();

        $this->db->where('id', $post['idSurat']);
        $surat = $this->db->get('surat')->row();

        if ($surat->kode == 'SUKET') {
            $this->_suket($post, $post['act']);
        } else if ($surat->kode == 'DOMISILI') {
            $this->_domisili($post, $post['act']);
        } else if ($surat->kode == 'TUGAS') {
            $this->_tugas($post, $post['act']);
        } else if ($surat->kode == 'KIS') {
            $this->_kis($post, $post['act']);
        }
    }

    private function _suket($post, $act)
    {
        $data = [
            'idSurat'    => $post['idSurat'],
            'keterangan' => $post['keterangan'],
            'createdBy'  => $this->dt_user->id
        ];

        if ($act == 'tambah') {
            $query = $this->db->insert('permohonan', $data);
        } else {
            $this->db->where('id', $post['id']);
            $query = $this->db->update('permohonan', $data);
        }

        if ($query) {
            $this->session->set_flashdata('toastr-success', 'Berhasil simpan data');
        } else {
            $this->session->set_flashdata('toastr-error', 'Gagal simpan data');
        }

        redirect('user/riwayat', 'refresh');
    }

    private function _domisili($post, $act)
    {
        $data = [
            'idSurat'    => $post['idSurat'],
            'kawin'      => $post['kawin'],
            'pekerjaan'  => $post['pekerjaan'],
            'keterangan' => $post['keterangan'],
            'keperluan'  => $post['keperluan'],
            'createdBy'  => $this->dt_user->id
        ];

        if ($act == 'tambah') {
            $query = $this->db->insert('permohonan', $data);
        } else {
            $this->db->where('id', $post['id']);
            $query = $this->db->update('permohonan', $data);
        }

        if ($query) {
            $this->session->set_flashdata('toastr-success', 'Berhasil simpan data');
        } else {
            $this->session->set_flashdata('toastr-error', 'Gagal simpan data');
        }

        redirect('user/riwayat', 'refresh');
    }

    private function _tugas($post, $act)
    {
        $data = [
            'idSurat'    => $post['idSurat'],
            'kawin'      => $post['kawin'],
            'pekerjaan'  => $post['pekerjaan'],
            'keterangan' => $post['keterangan'],
            'keperluan'  => $post['keperluan'],
            'createdBy'  => $this->dt_user->id
        ];

        if ($act == 'tambah') {
            $query = $this->db->insert('permohonan', $data);
        } else {
            $this->db->where('id', $post['id']);
            $query = $this->db->update('permohonan', $data);
        }

        if ($query) {
            $this->session->set_flashdata('toastr-success', 'Berhasil simpan data');
        } else {
            $this->session->set_flashdata('toastr-error', 'Gagal simpan data');
        }

        redirect('user/riwayat', 'refresh');
    }

    private function _kis($post, $act)
    {
        $data = [
            'idSurat'   => $post['idSurat'],
            'kawin'     => $post['kawin'],
            'pekerjaan' => $post['pekerjaan'],
            'no_kis'    => $post['no_kis'],
            'createdBy' => $this->dt_user->id
        ];

        if ($act == 'tambah') {
            $query = $this->db->insert('permohonan', $data);
        } else {
            $this->db->where('id', $post['id']);
            $query = $this->db->update('permohonan', $data);
        }

        if ($query) {
            $this->session->set_flashdata('toastr-success', 'Berhasil simpan data');
        } else {
            $this->session->set_flashdata('toastr-error', 'Gagal simpan data');
        }

        redirect('user/riwayat', 'refresh');
    }
}

/* End of file Home.php */
