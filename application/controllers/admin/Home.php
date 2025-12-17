<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Home extends CI_Controller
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
        $this->db->where('status', 0);
        $pending = $this->db->get('permohonan')->num_rows();

        $this->db->where('status', 1);
        $accept = $this->db->get('permohonan')->num_rows();

        $data = [
            'title'         => 'Dashboard User',
            'sidebar'       => 'admin/v_sidebar',
            'page'          => 'admin/v_dashboard',
            'countUser'     => $this->db->count_all('user'),
            'countPending'  => $pending,
            'countAccept'   => $accept
        ];

        $this->load->view('index', $data);
    }
}

/* End of file Home.php */
