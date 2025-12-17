<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Cetak extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();

        $this->load->model('M_User', 'user');
    }

    public function index()
    {
        ob_start();

        $id = $this->input->get('id');

        if (!$id) {
            $this->session->set_flashdata('toastr-error', 'Data tidak ditemukan');

            redirect($_SERVER['HTTP_REFERER'], 'refresh');
        }

        $permohonan = $this->user->getRiwayat([
            'permohonan.id' => $id
        ])[0];

        $setting = $this->db->get('setting', 1)->row();

        $data = [
            'permohonan' => $permohonan,
            'identitas'  => cekIdentitas($permohonan->createdBy),
            'setting'    => $setting
        ];

        if ($permohonan->kode == 'SUKET') {
            $conf = [
                'view' => 'surat/v_suket',
                'nama' => 'Surat-keterangan.pdf'
            ];
        } else if ($permohonan->kode == 'DOMISILI') {
            $conf = [
                'view' => 'surat/v_domisili',
                'nama' => 'Surat-keterangan-domisili.pdf'
            ];
        } else if ($permohonan->kode == 'TUGAS') {
            $conf = [
                'view' => 'surat/v_tugas',
                'nama' => 'Surat-keterangan-tugas.pdf'
            ];
        } else if ($permohonan->kode == 'KIS') {
            $conf = [
                'view' => 'surat/v_kis',
                'nama' => 'Surat-keterangan-aktif-kis.pdf'
            ];
        }

        $this->load->view($conf['view'], $data);
        $html = ob_get_contents();
        ob_end_clean();

        require './assets/html2pdf/autoload.php';

        $pdf = new Spipu\Html2Pdf\Html2Pdf('P', 'F4', 'en', false, 'UTF-8');
        $pdf->WriteHTML($html);

        $pdf->Output($conf['nama'], 'I');
    }
}

/* End of file Cetak.php */
