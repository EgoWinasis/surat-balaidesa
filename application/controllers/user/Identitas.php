<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Identitas extends CI_Controller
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
    }

    public function index()
    {
        $cekId = $this->db->get_where('identitas', ['user_id' => $this->dt_user->id])->row();

        $data = [
            'title'         => 'Identitas',
            'sidebar'       => 'user/v_sidebar',
            'page'          => 'user/v_identitas',
            'identitas'     => $cekId
        ];

        $this->load->view('index', $data);
    }

    public function addIdentitas()
    {
        $data = [
            'user_id'           => $this->dt_user->id,
            'nama_lengkap'      => $this->input->post('nama_lengkap'),
            'nik'               => $this->input->post('nik'),
            'no_kk'             => $this->input->post('no_kk'),
            'tempat_lahir'      => $this->input->post('tempat_lahir'),
            'tanggal_lahir'     => $this->input->post('tanggal_lahir'),
            'jenis_kelamin'     => $this->input->post('jenis_kelamin'),
            'agama'             => $this->input->post('agama'),
            'rt'                => $this->input->post('rt'),
            'rw'                => $this->input->post('rw'),
            'kelurahan'         => $this->input->post('kelurahan'),
            'kecamatan'         => $this->input->post('kecamatan'),
            'alamat'            => $this->input->post('alamat'),
            'status_kawin'      => $this->input->post('status_kawin'),
            'golongan_darah'    => $this->input->post('golongan_darah'),
        ];

        $insert = $this->db->insert('identitas', $data);
        if ($insert) {
            $this->session->set_flashdata('toastr-success', 'Berhasil memperbaharui identitas');
        }
        redirect('user/identitas', 'refresh');
    }

    public function updateIdentitas()
    {
        $data = [
            'user_id'           => $this->dt_user->id,
            'nama_lengkap'      => $this->input->post('nama_lengkap'),
            'nik'               => $this->input->post('nik'),
            'no_kk'             => $this->input->post('no_kk'),
            'tempat_lahir'      => $this->input->post('tempat_lahir'),
            'tanggal_lahir'     => $this->input->post('tanggal_lahir'),
            'jenis_kelamin'     => $this->input->post('jenis_kelamin'),
            'agama'             => $this->input->post('agama'),
            'rt'                => $this->input->post('rt'),
            'rw'                => $this->input->post('rw'),
            'kelurahan'         => $this->input->post('kelurahan'),
            'kecamatan'         => $this->input->post('kecamatan'),
            'alamat'            => $this->input->post('alamat'),
            'status_kawin'      => $this->input->post('status_kawin'),
            'golongan_darah'    => $this->input->post('golongan_darah'),
        ];

        $this->db->where('user_id', $this->dt_user->id);
        $update = $this->db->update('identitas', $data);
        if ($update) {
            $this->session->set_flashdata('toastr-success', 'Berhasil memperbaharui identitas');
        }
        redirect('user/identitas', 'refresh');
    }
}

/* End of file Home.php */
