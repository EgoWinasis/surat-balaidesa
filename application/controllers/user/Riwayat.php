<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Riwayat extends CI_Controller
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
        if (!$identitas) {
            $this->session->set_flashdata('toastr-error', 'Anda Belum mengisi identitas!');
            redirect($_SERVER['HTTP_REFERER'], 'refresh');
        }

        $this->load->model('M_User', 'user');
    }

    private function _cekIdentitas()
    {
        $identitas = $this->db->get_where('identitas', ['user_id' => $this->dt_user->id])->row();
        return $identitas;
    }

    public function index()
    {
        $data = [
            'title'         => 'Riwayat Permohonan',
            'sidebar'       => 'user/v_sidebar',
            'page'          => 'user/v_riwayat',
            'identitas'     => $this->_cekIdentitas(),
            'riwayat' => $this->user->getRiwayat([
                'permohonan.createdBy' => $this->dt_user->id
            ])
        ];

        $this->load->view('index', $data);
    }
}

/* End of file Home.php */
