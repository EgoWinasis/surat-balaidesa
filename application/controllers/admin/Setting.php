<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Setting extends CI_Controller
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
        $query = $this->db->get('setting', 1)->row();

        $data = [
            'title'         => 'Setting',
            'sidebar'       => 'admin/v_sidebar',
            'page'          => 'admin/v_setting',
            'setting'       => $query
        ];

        $this->load->view('index', $data);
    }

    public function update()
    {
        $data = [
            'namaLurah'     => $this->input->post('namaLurah'),
            'jabatan'     => $this->input->post('jabatan'),
            'alamat'     => $this->input->post('alamat'),
        ];

        $this->db->where('id', $this->input->post('id'));
        $update = $this->db->update('setting', $data);
        if ($update) {
            $this->session->set_flashdata('toastr-success', 'Berhasil edit setting');
        } else {
            $this->session->set_flashdata('toastr-error', 'Gagal edit setting');
        }

        redirect('admin/setting', 'refresh');
    }
}

/* End of file Home.php */
