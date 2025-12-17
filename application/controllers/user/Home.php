<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Home extends CI_Controller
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

        $this->load->model('M_Admin', 'admin');
    }

    private function _cekIdentitas()
    {
        $identitas = $this->db->get_where('identitas', ['user_id' => $this->dt_user->id])->row();
        return $identitas;
    }

    public function index()
    {

        $data = [
            'title'         => 'Dashboard User',
            'sidebar'       => 'user/v_sidebar',
            'page'          => 'user/v_dashboard',
            'identitas'     => $this->_cekIdentitas()
        ];

        $this->load->view('index', $data);
    }
}

/* End of file Home.php */
