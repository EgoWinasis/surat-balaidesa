<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Surat extends CI_Controller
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
        $this->load->library('pdf');
    }

    public function index()
    {
        $data = [
            'title'   => 'Template Surat',
            'sidebar' => 'admin/v_sidebar',
            'page'    => 'admin/v_template',
            'surat'   => $this->admin->getTable('surat'),
        ];

        $this->load->view('index', $data);
    }

    public function addTemplate()
    {
        $data = [
            'perihal' => $this->input->post('perihal'),
            'kode'    => $this->input->post('kode'),
        ];

        $insert = $this->db->insert('surat', $data);
        if ($insert) {
            $this->session->set_flashdata('toastr-success', 'Berhasil menambah data');
        }

        redirect('admin/surat', 'refresh');
    }

    public function updateTemplate()
    {
        $data = [
            'perihal' => $this->input->post('perihal'),
            'kode'    => $this->input->post('kode'),
        ];

        $this->db->where('id', $this->input->post('id'));
        $update = $this->db->update('surat', $data);
        if ($update) {
            $this->session->set_flashdata('toastr-success', 'Berhasil update data');
        }

        redirect('admin/surat', 'refresh');
    }

    public function deleteTemplate($id)
    {
        $delete = $this->db->delete('surat', ['id' => $id]);
        if ($delete) {
            $this->session->set_flashdata('toastr-success', 'Berhasil delete data');
        }

        redirect('admin/surat', 'refresh');
    }

    public function permohonanSurat()
    {
        $th_ini  = $this->input->get('th_ini');
        $bln_ini = $this->input->get('bln_ini');

        if (!$th_ini) {
            $th_ini = $this->admin->getTahunIni();
            if (!$th_ini) {
                $th_ini = date('Y');
            }
        }

        if (!$bln_ini) {
            $bln_ini = $this->admin->getBulanIni([
                'YEAR(createdAt)' => $th_ini
            ]);
            if (!$bln_ini) {
                $bln_ini = date('m');
            }
        }

        $data = [
            'title'         => 'Pengajuan Surat',
            'sidebar'       => 'admin/v_sidebar',
            'page'          => 'admin/v_permohonan',
            'riwayat'       => $this->admin->getRiwayat([
                'YEAR(permohonan.createdAt)'  => $th_ini,
                'MONTH(permohonan.createdAt)' => $bln_ini
            ]),
            'th_ini'        => $th_ini,
            'bln_ini'       => $bln_ini,
            'tahun'         => $this->admin->getTahun(),
        ];

        // echo json_encode($data);
        // die;

        $this->load->view('index', $data);
    }

    public function detail($id)
    {
        $permohonan = $this->admin->getRiwayat([
            'permohonan.id' => $id
        ])[0];

        if ($permohonan->kode == 'SUKET') {
            $v_surat = 'admin/v_suket';
        } else if ($permohonan->kode == 'DOMISILI') {
            $v_surat = 'admin/v_domisili';
        } else if ($permohonan->kode == 'TUGAS') {
            $v_surat = 'admin/v_tugas';
        } else if ($permohonan->kode == 'KIS') {
            $v_surat = 'admin/v_kis';
        } else {
            $v_surat = null;
        }

        $data = [
            'title'      => 'Detail Permohonan Surat',
            'sidebar'    => 'admin/v_sidebar',
            'page'       => 'admin/v_detail',
            'permohonan' => $permohonan,
            'v_surat'    => $v_surat,
            'identitas'  => cekIdentitas($permohonan->createdBy)
        ];

        $this->load->view('index', $data);
    }

    public function updateStatus()
    {
        $data = [
            'nomor'  => $this->input->post('nomor'),
            'status' => $this->input->post('status'),
        ];

        // echo json_encode($data);
        // die;

        $this->db->where('id', $this->input->post('id'));
        $update = $this->db->update('permohonan', $data);

        if ($update) {
            $this->session->set_flashdata('toastr-success', 'Berhasil edit data');
        }

        redirect($_SERVER['HTTP_REFERER'], 'refresh');
    }

    public function deletePermohonan($id)
    {
        $delete = $this->db->delete('permohonan', ['id' => $id]);
        if ($delete) {
            $this->session->set_flashdata('toastr-success', 'Berhasil hapus data');
        }

        redirect($_SERVER['HTTP_REFERER'], 'refresh');
    }

    public function editPermohonan()
    {
        $post = $this->input->post();

        $this->db->where('id', $post['idSurat']);
        $surat = $this->db->get('surat')->row();

        if ($surat->kode == 'SUKET') {
            $this->_suket($post);
        } else if ($surat->kode == 'DOMISILI') {
            $this->_domisili($post);
        } else if ($surat->kode == 'TUGAS') {
            $this->_tugas($post);
        } else if ($surat->kode == 'KIS') {
            $this->_kis($post);
        }
    }

    private function _suket($post)
    {
        $data = [
            'keterangan' => $post['keterangan']
        ];

        $this->db->where('id', $post['id']);
        $query = $this->db->update('permohonan', $data);

        if ($query) {
            $this->session->set_flashdata('toastr-success', 'Berhasil simpan data');
        } else {
            $this->session->set_flashdata('toastr-error', 'Gagal simpan data');
        }

        redirect('admin/surat/permohonanSurat', 'refresh');
    }

    private function _domisili($post)
    {
        $data = [
            'kawin'      => $post['kawin'],
            'pekerjaan'  => $post['pekerjaan'],
            'keterangan' => $post['keterangan'],
            'keperluan'  => $post['keperluan'],
        ];

        $this->db->where('id', $post['id']);
        $query = $this->db->update('permohonan', $data);

        if ($query) {
            $this->session->set_flashdata('toastr-success', 'Berhasil simpan data');
        } else {
            $this->session->set_flashdata('toastr-error', 'Gagal simpan data');
        }

        redirect('admin/surat/permohonanSurat', 'refresh');
    }

    private function _tugas($post)
    {
        $data = [
            'kawin'      => $post['kawin'],
            'pekerjaan'  => $post['pekerjaan'],
            'keterangan' => $post['keterangan'],
            'keperluan'  => $post['keperluan'],
        ];

        $this->db->where('id', $post['id']);
        $query = $this->db->update('permohonan', $data);

        if ($query) {
            $this->session->set_flashdata('toastr-success', 'Berhasil simpan data');
        } else {
            $this->session->set_flashdata('toastr-error', 'Gagal simpan data');
        }

        redirect('admin/surat/permohonanSurat', 'refresh');
    }

    private function _kis($post)
    {
        $data = [
            'kawin'     => $post['kawin'],
            'pekerjaan' => $post['pekerjaan'],
            'no_kis'    => $post['no_kis'],
        ];

        $this->db->where('id', $post['id']);
        $query = $this->db->update('permohonan', $data);

        if ($query) {
            $this->session->set_flashdata('toastr-success', 'Berhasil simpan data');
        } else {
            $this->session->set_flashdata('toastr-error', 'Gagal simpan data');
        }

        redirect('admin/surat/permohonanSurat', 'refresh');
    }

    public function printRekap()
    {
        $tanggalAwal = $this->input->get('tanggalAwal');
        $tanggalAkhir = $this->input->get('tanggalAkhir');

        $query = $this->admin->getRiwayat([
            'permohonan.createdAt >=' => $tanggalAwal,
            'permohonan.createdAt <=' => $tanggalAkhir
        ]);

        $pdf = new FPDF('p', 'mm', 'A4');

        $pdf->AddPage();

        $pdf->Image('assets/img/kop-surat.jpg', 18, 9, 180, 30);

        $pdf->SetFont('Times', 'B', 12);
        // $pdf->Cell(190, 6, 'FH MULTI ADS', 0, 1, 'C');
        // $pdf->Cell(190, 6, 'Kertaharja kecamatan Kramat kabupaten tegal', 0, 1, 'C');
        // $pdf->Cell(190, 6, '082136567305', 0, 1, 'C');

        // $pdf->SetLineWidth(1);
        // $pdf->Line(10, 30, 200, 30);
        // $pdf->SetLineWidth(0);
        // $pdf->Line(10, 31, 200, 31);

        $pdf->Ln(35);

        $pdf->Cell(190, 6, 'REKAP PERMOHONAN WARGA KERTAHARJA', 0, 1, 'C');

        $pdf->Ln(4);

        $pdf->Cell(10, 6, 'No', 1, 0, 'C');
        $pdf->Cell(60, 6, 'Nama', 1, 0, 'C');
        $pdf->Cell(60, 6, 'Perihal', 1, 0, 'C');
        $pdf->Cell(30, 6, 'Tanggal', 1, 0, 'C');
        $pdf->Cell(30, 6, 'Status', 1, 1, 'C');

        // $dataTahunan = $this->admin->getPendapatan([
        //     'status_code'     => 200
        // ], 'tahun');

        $no = 1;

        $pdf->SetFont('Times', '', 12);

        foreach ($query as $data) {
            $pdf->Cell(10, 6, $no++, 1, 0, 'C');
            $pdf->Cell(60, 6, $data->name, 1, 0);
            $pdf->Cell(60, 6, $data->perihal, 1, 0);
            $pdf->Cell(30, 6, tgl_indo($data->createdAt), 1, 0, 'C');
            if ($data->status == 1) {
                $pdf->Cell(30, 6, 'Setujui', 1, 1, 'C');
            } elseif ($data->status == 2) {
                $pdf->Cell(30, 6, 'Tolak', 1, 1, 'C');
            } else {
                $pdf->Cell(30, 6, 'Pending', 1, 1, 'C');
            }
        }

        // $pdf->SetFont('Times', 'B', 12);

        // $pdf->Ln(15);
        // $pdf->Cell(128.6, 8, '', 0, 0);
        // $pdf->Cell(13, 5, 'Tegal, ', 0, 0);
        // $pdf->Cell(1, 5, date('d') . ' ' . bulan(date('m')) . ' ' . date('Y'), 0, 1);

        // $pdf->Cell(1, 5, '', 0, 1);
        // $pdf->Cell(1, 5, '', 0, 1);
        // $pdf->Cell(1, 5, '', 0, 1);
        // $pdf->Cell(1, 5, '', 0, 1);
        // $pdf->Cell(1, 5, '', 0, 1);

        // $pdf->Cell(128.6, 5, '', 0, 0);
        // $pdf->Cell(64.3, 5, '( FH MULTI ADS )', 0, 0);

        $pdf->Output('Rekap-semua-pendapatan.pdf', 'I');
    }
}

  /* End of file Home.php */
