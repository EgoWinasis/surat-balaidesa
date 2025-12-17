<?php

defined('BASEPATH') or exit('No direct script access allowed');

class M_Login extends CI_Model
{
    public function cek($email, $password)
    {
        $this->db->where('email', $email);
        $query = $this->db->get('user');
        $data = $query->row();

        if ($data) {
            if (password_verify($password, $data->password)) {
                if ($data->role == 1) {
                    $role = 'admin';
                } elseif ($data->role == 2) {
                    $role = 'user';
                }

                $login        =    array(
                    'is_logged_in'    => true,
                    'email'           => $email,
                    'id'              => $data->id,
                    'is_active'       => $data->is_active,
                    'role'            => $role
                );

                if ($login['is_active'] == 1) {
                    if ($role == 'admin') {
                        $dates    = date('Y-m-d H:i:s');
                        $date     = strtotime($dates);
                        $max_date = date("Y-m-d H:i:s", strtotime("+3 minutes", $date));

                        $kodeOtp = $this->_generateRandomString(6);

                        $otp = [
                            'idUser'  => $data->id,
                            'otp'     => $kodeOtp,
                            'expired' => $max_date
                        ];

                        $insert = $this->db->insert('otp', $otp);

                        if ($insert) {
                            $sendEmail = $this->_sendEmail($kodeOtp, $email);

                            if ($sendEmail == true) {
                                return 'admin';
                            } else {
                                return 'SMTP Error, silahkan coba lagi';
                            }
                        } else {
                            return 'Server Error!';
                        }
                    } else {
                        $this->session->set_userdata('log_' . $role, $login);
                        $this->session->set_userdata($login);
                        return $role;
                    }
                } else {
                    return 'Akun belum di aktivasi!';
                }
            } else {
                return 'Email atau Password Salah!!';
            }
        } else {
            return 'Email atau Password Salah!!';
        }
    }

    private function _generateRandomString($length = 10)
    {
        $characters = '0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $charactersLength = strlen($characters);
        $randomString = '';

        for ($i = 0; $i < $length; $i++) {
            $randomString .= $characters[random_int(0, $charactersLength - 1)];
        }
        return $randomString;
    }

    private function _sendEmail($kodeOtp, $to)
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
        $config['smtp_user'] 	= "fajrixsidiq@gmail.com";
        $config['smtp_pass'] 	= 'mpdvtwguwdwfbvbu';
        $config['crlf']         = "\r\n";
        $config['newline']      = "\r\n";
        $config['wordwrap']     = true;
        $this->email->initialize($config);
        $this->email->from($config['smtp_user'], 'Kelurahan Kertajaya');
        $this->email->to($to);

        $this->email->subject('Kode OTP From Kelurahan Kertajaya');
        $this->email->message('Kode OTP Anda adalah : <br><br><strong style="font-size: 24px;">' . $kodeOtp . '</strong>');
        $this->email->set_mailtype("html");

        if ($this->email->send()) {
            return true;
        }
    }
}

/* End of file M_Login.php */
