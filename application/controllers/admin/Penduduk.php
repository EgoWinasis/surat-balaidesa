<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Penduduk extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        if (empty($this->session->userdata('log_admin'))) {
            $this->session->set_flashdata('toastr-error', 'Anda Belum Login');
            redirect('auth', 'refresh');
        }

        $this->db->where('id', $this->session->userdata('id'));
        $this->dt_user = $this->db->get('user')->row();

        $this->load->model('M_Admin', 'admin');
    }

    public function index()
    {
        $data = [
            'title'         => 'Data Penduduk',
            'sidebar'       => 'admin/v_sidebar',
            'page'          => 'admin/v_penduduk',
            'penduduk'      => $this->admin->getPenduduk()
        ];

        $this->load->view('index', $data);
    }
}

/* End of file Home.php */
