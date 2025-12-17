<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Akun extends CI_Controller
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

    public function index()
    {

        $data = [
            'title'         => 'Akun',
            'sidebar'       => 'user/v_sidebar',
            'page'          => 'user/v_akun',
        ];

        $this->load->view('index', $data);
    }

    public function uploadFoto()
    {
        $img = $_FILES['image']['name'];

        if ($img) {
            $config['upload_path']      = 'upload/profile';
            $config['allowed_types']    = 'jpg|jpeg|png';
            $config['max_size']         = 2048; //2MB
            $config['remove_spaces']    = TRUE;
            $config['encrypt_name']     = TRUE;

            $this->load->library('upload', $config);
            $this->upload->initialize($config);

            if (!$this->upload->do_upload('image')) {
                $this->session->set_flashdata('toastr-error', $this->upload->display_errors());
                redirect($_SERVER['HTTP_REFERER'], 'refresh');
            } else {
                $upload_data = $this->upload->data();
                $previmage = $this->input->post('previmage');

                $data = [
                    'image'     => $upload_data['file_name']
                ];

                $this->db->where('id', $this->dt_user->id);
                $insert = $this->db->update('user', $data);

                if ($insert) {
                    if ($previmage != 'default.jpg') {
                        unlink(FCPATH . 'upload/profile/' . $previmage);
                    }
                    $this->session->set_flashdata('toastr-success', 'Berhasil upload foto');
                } else {
                    $this->session->set_flashdata('toastr-error', 'Gagal upload foto');
                }
            }
        } else {
            $this->session->set_flashdata('toastr-error', 'Pilih foto terlebih dahulu');
        }
        redirect('user/akun', 'refresh');
    }

    public function updateAkun()
    {
        $data = [
            'name'  => $this->input->post('name'),
        ];

        $this->db->where('id', $this->dt_user->id);
        $update = $this->db->update('user', $data);
        if ($update) {
            $this->session->set_flashdata('toastr-success', 'Berhasil update akun');
        }

        redirect('user/akun', 'refresh');
    }

    public function updatePassword()
    {
        $old_password = $this->input->post('old_password');
        $password = $this->input->post('password');
        $conf_password = $this->input->post('conf_password');

        if (password_verify($old_password, $this->dt_user->password)) {
            if ($password === $conf_password) {
                $data = [
                    'password'  => password_hash($password, PASSWORD_BCRYPT)
                ];

                $this->db->where('id', $this->dt_user->id);
                $this->db->update('user', $data);
                $this->session->sess_destroy($this->session->userdata('log_user'));
                $this->session->set_flashdata('toastr-success', 'Password berhasil di ganti! session logout');
                redirect('auth', 'refresh');
            } else {
                $this->session->set_flashdata('toastr-error', 'Password tidak sama!');
            }
        } else {
            $this->session->set_flashdata('toastr-error', 'Password lama salah!');
        }

        redirect('user/akun', 'refresh');
    }
}

/* End of file Home.php */
