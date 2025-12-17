<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Auth extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        if (!empty($this->session->userdata('log_admin'))) {
            if ($this->uri->segment(2) != 'logout') {
                $this->session->set_flashdata('notif-error', 'Anda sudah login !');
                redirect('admin');
            }
        } elseif (!empty($this->session->userdata('log_user'))) {
            if ($this->uri->segment(2) != 'logout') {
                $this->session->set_flashdata('notif-error', 'Anda sudah login !');
                redirect('user');
            }
        }
        $this->load->model('M_Login', 'login');
    }

    public function index()
    {
        $data = [
            'title' => 'Kelurahan Kertajaya',
            'page'  => 'auth/login'
        ];

        $this->load->view('auth/index', $data);
    }

    public function proses()
    {
        $this->form_validation->set_rules('email', 'email', 'trim|required');
        $this->form_validation->set_rules('password', 'Password', 'trim|required');

        if ($this->form_validation->run() == false) {
            $res = [
                'status'  => false,
                'message' => rtrim(str_replace("\n", ", ", strip_tags(validation_errors())), ', ')
            ];
        } else {
            $email    = $this->input->post('email');
            $password = $this->input->post('password');

            $cek = $this->login->cek($email, $password);

            if ($cek == 'admin') {
                $res = [
                    'status'  => true,
                    'role'    => 1,
                    'message' => 'Silahkan cek email anda untuk kode OTP'
                ];
            } elseif ($cek == 'user') {
                $res = [
                    'status'  => true,
                    'role'    => 2,
                    'message' => 'Berhasil login'
                ];
            } else {
                $res = [
                    'status'  => false,
                    'message' => $cek
                ];
            }

            echo json_encode($res);
        }
    }

    public function otp()
    {
        $this->form_validation->set_rules('otp', 'Kode OTP', 'required|min_length[6]|max_length[6]');
        if ($this->form_validation->run() == false) {
            $res = [
                'status'  => false,
                'message' => rtrim(str_replace("\n", ", ", strip_tags(validation_errors())), ', ')
            ];
        } else {
            $otp = $this->input->post('otp');

            $date = date('Y-m-d H:i:s');

            $this->db->where('otp', $otp);
            $this->db->where('expired >=', $date);
            $this->db->where('status', 0);
            $cek = $this->db->get('otp', 1)->row();

            if ($cek) {
                $this->db->where('id', $cek->idUser);
                $user = $this->db->get('user', 1)->row();

                $login        =    array(
                    'is_logged_in'    => true,
                    'email'           => $user->email,
                    'id'              => $user->id,
                    'is_active'       => $user->is_active,
                    'role'            => 'admin'
                );

                $this->session->set_userdata('log_admin', $login);
                $this->session->set_userdata($login);

                $this->db->where('id', $cek->id);
                $this->db->update('otp', ['status' => 1]);

                $res = [
                    'status'  => true,
                    'message' => 'Berhasil login'
                ];
            } else {
                $res = [
                    'status'  => false,
                    'message' => 'Token tidak valid'
                ];
            }

            echo json_encode($res);
        }
    }

    public function registrasi()
    {
        $this->form_validation->set_rules('name', 'Nama Lengkap', 'trim|required');
        $this->form_validation->set_rules('email', 'Email', 'trim|required|valid_email|is_unique[user.email]');
        $this->form_validation->set_rules('password', 'Password', 'trim|required|min_length[6]|matches[retype_password]', [
            'min_length' => 'Password terlalu pendek, minimal 6 karakter',
            'matches'    => 'Password tidak sama!'
        ]);
        $this->form_validation->set_rules('retype_password', 'Konfirmasi Password', 'trim|required|matches[password]');


        if ($this->form_validation->run() == false) {
            $data = [
                'title' => 'Registrasi',
                'page'  => 'auth/registrasi'
            ];

            $this->load->view('auth/index', $data);
        } else {
            $data = [
                'name'      => $this->input->post('name'),
                'email'     => $this->input->post('email'),
                'password'  => password_hash($this->input->post('password'), PASSWORD_BCRYPT),
                'is_active' => 0,
                'role'      => 2,
            ];

            $token      = base64_encode(random_bytes(32));
            $user_token = [
                'email'        => $this->input->post('email'),
                'token'        => $token,
                'date_created' => time()

            ];

            $this->db->insert('user', $data);
            $this->db->insert('user_token', $user_token);

            $this->_sendEmail($token, 'verify');

            $this->session->set_flashdata('toastr-success', 'Sukses, segera aktivasi akun anda!');
            redirect('auth', 'refresh');
        }
    }

    private function _sendEmail($token, $type)
    {
        $config                 = array();
        $config['charset']      = 'utf-8';
        $config['useragent']    = 'Codeigniter';
        $config['protocol']     = "smtp";
        $config['mailtype']     = "html";
        $config['smtp_host']    = "ssl://smtp.gmail.com";
        $config['smtp_port']    = "465";
        $config['smtp_timeout'] = "5";
        $config['priority']     = 3;
        $config['smtp_user']    = "fajrixsidiq@gmail.com";
        $config['smtp_pass']    = 'mpdvtwguwdwfbvbu';
        $config['crlf']         = "\r\n";
        $config['newline']      = "\r\n";
        $config['wordwrap']     = true;
        $this->email->initialize($config);
        $this->email->from($config['smtp_user'], 'Development Mode');
        $this->email->to($this->input->post('email'));

        if ($type == 'verify') {
            $this->email->subject('Account Verification');
            $this->email->message('Click this link to verify your account : <a href="' . base_url() . 'auth/verify?email=' . $this->input->post('email') . '&token=' . urlencode($token) . '">Activate here</a>');
            $this->email->set_mailtype("html");
        } elseif ($type == 'forgot') {
            $this->email->subject('Reset Password');
            $this->email->message('Click this link to reset your password : <a href="' . base_url() . 'auth/resetPassword?email=' . $this->input->post('email') . '&token=' . urlencode($token) . '">Reset Password</a>');
            $this->email->set_mailtype("html");
        }

        if ($this->email->send()) {
            return true;
        } else {
            echo $this->email->print_debugger();
        }
    }

    public function verify()
    {
        $email = $this->input->get('email');
        $token = $this->input->get('token');

        $user = $this->db->get_where('user', ['email' => $email])->row();

        if ($user) {

            $user_token = $this->db->get_where('user_token', ['token' => $token])->row();

            if ($user_token) {
                if (time() - $user_token->date_created < (60 * 60 * 24)) {
                    # code...
                    $this->db->set('is_active', 1);
                    $this->db->where('email', $email);
                    $this->db->update('user');

                    $this->db->delete('user_token', ['email' => $email]);

                    $this->session->set_flashdata('toastr-success', 'Aktivasi berhasil, anda sudah bisa login!');
                    redirect('auth', 'refresh');
                } else {

                    $this->db->delete('user', ['email' => $email]);
                    $this->db->delete('user_token', ['email' => $email]);

                    $this->session->set_flashdata('flash-error', 'GAGAL, Token kadaluarsa');
                    redirect('auth', 'refresh');
                }
            } else {
                $this->session->set_flashdata('flash-error', 'GAGAL, Token salah!!');
                redirect('auth', 'refresh');
            }
        } else {
            $this->session->set_flashdata('flash-error', 'GAGAL, user tidak ada!');
            redirect('auth', 'refresh');
        }
    }

    public function forgotPassword()
    {

        $this->form_validation->set_rules('email', 'Email', 'trim|required|valid_email');


        if ($this->form_validation->run() == false) {
            $data = [
                'title' => 'Forgot Password',
                'page'  => 'auth/forgot_password'
            ];

            $this->load->view('auth/index', $data);
        } else {
            $email = $this->input->post('email');
            $user  = $this->db->get_where('user', ['email' => $email, 'is_active' => 1])->row();

            if ($user) {
                $token      = base64_encode(random_bytes(32));
                $user_token = [
                    'email'        => $this->input->post('email'),
                    'token'        => $token,
                    'date_created' => time()

                ];

                $this->db->insert('user_token', $user_token);

                $this->_sendEmail($token, 'forgot');
                $this->session->set_flashdata('toastr-success', 'Sukses, plis cek email anda untuk reset password');
                redirect('auth', 'refresh');
            } else {
                $this->session->set_flashdata('toastr-error', 'Email tidak terdaftar atau email belum aktif');
                redirect('auth/forgotPassword', 'refresh');
            }
        }
    }

    public function resetPassword()
    {
        $email = $this->input->get('email');
        $token = $this->input->get('token');

        $user = $this->db->get_where('user', ['email' => $email])->row();

        if ($user) {

            $user_token = $this->db->get_where('user_token', ['token' => $token])->row();

            if ($user_token) {
                if (time() - $user_token->date_created < (60 * 60 * 24)) {
                    # code...
                    $this->session->set_userdata('reset_email', $email);
                    $this->changePassword();
                } else {

                    $this->db->delete('user', ['email' => $email]);
                    $this->db->delete('user_token', ['email' => $email]);

                    $this->session->set_flashdata('flash-error', 'GAGAL, Token kadaluarsa');
                    redirect('auth', 'refresh');
                }
            } else {
                $this->session->set_flashdata('flash-error', 'GAGAL, Token salah!!');
                redirect('auth', 'refresh');
            }
        } else {
            $this->session->set_flashdata('flash-error', 'GAGAL, user tidak ada!');
            redirect('auth', 'refresh');
        }
    }

    public function changePassword()
    {

        if (!$this->session->userdata('reset_email')) {

            redirect('auth', 'refresh');
        }

        $this->form_validation->set_rules('password', 'Password', 'trim|required|min_length[6]|matches[retype_password]', [
            'min_length' => 'Password terlalu pendek, minimal 6 karakter',
            'matches'    => 'Password tidak sama!'
        ]);
        $this->form_validation->set_rules('retype_password', 'Retype Password', 'trim|required|matches[password]');


        if ($this->form_validation->run() == false) {
            # code...
            $data = [
                'title' => 'Change Password',
                'page'  => 'auth/change_password'
            ];

            $this->load->view('auth/index', $data);
        } else {
            $password = password_hash($this->input->post('password'), PASSWORD_BCRYPT);

            $email = $this->session->userdata('reset_email');

            $this->db->set('password', $password);
            $this->db->where('email', $email);
            $this->db->update('user');

            $this->session->unset_userdata('reset_email');
            $this->session->set_flashdata('toastr-success', 'Password anda berhasil di reset');
            redirect('auth', 'refresh');
        }
    }

    public function logout()
    {
        $this->session->sess_destroy();
        redirect(base_url(), 'refresh');
    }
}
