<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Controller Penyewa
 * Nama : INDRA IRIANSA - NIM 2522510005
 *
 * URL:
 *   index.php/Penyewa_C005              -> daftar penyewa
 *   index.php/Penyewa_C005/tambah       -> form entri
 *   index.php/Penyewa_C005/simpan       -> proses simpan (POST)
 *   index.php/Penyewa_C005/edit/U0001   -> form ubah
 *   index.php/Penyewa_C005/update/U0001 -> proses ubah (POST)
 *   index.php/Penyewa_C005/hapus/U0001  -> hapus data (POST)
 */
class Penyewa_C005 extends CI_Controller
{
    private $upload_dir = './uploads/penyewa/';
    private $error      = '';

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Penyewa_M005');
        $this->load->library(array('form_validation', 'upload', 'session'));
        $this->load->helper(array('url', 'form', 'html'));
    }

    /* ---------------------------------------------------------- */
    /*  Template: header (+ menu/sidebar) - isi - footer          */
    /*  Jika Anda sudah punya template dari pertemuan 1-5, cukup  */
    /*  ganti nama view header & footer di bawah ini.             */
    /* ---------------------------------------------------------- */
    private function render($view, $data = array())
    {
        $this->load->view('layout005/header', $data);
        $this->load->view($view, $data);
        $this->load->view('layout005/footer', $data);
    }

    /* =================== DAFTAR =================== */
    public function index()
    {
        $data['title']   = 'Data Penyewa';
        $data['penyewa'] = $this->Penyewa_M005->get_all();
        $this->render('penyewaview005', $data);
    }

    /* =================== TAMBAH =================== */
    public function tambah()
    {
        $data['title'] = 'Entri Data Penyewa';
        $data['kode']  = $this->Penyewa_M005->kode_otomatis();
        $data['error'] = $this->error;
        $this->render('create_penyewaview005', $data);
    }

    public function simpan()
    {
        $this->_rules(true);

        if ($this->form_validation->run() === FALSE) {
            return $this->tambah();
        }

        $username = $this->input->post('username005', TRUE);

        $ktp = $this->_upload('ft_ktp005', 'ktp_' . $username);
        if ($ktp === FALSE) return $this->tambah();
        $sim = $this->_upload('ft_sim_a005', 'sima_' . $username);
        if ($sim === FALSE) { $this->_hapus_file($ktp); return $this->tambah(); }

        $data = array(
            'user_plg005'   => $username,
            'Sandi005'      => password_hash($this->input->post('password005'), PASSWORD_DEFAULT),
            'Nik005'        => $this->input->post('nik005', TRUE),
            'nm_lngkp005'   => $this->input->post('nama005', TRUE),
            'no_hp005'      => $this->input->post('nohp005', TRUE),
            'almt_lngkp005' => $this->input->post('alamat005', TRUE),
            'ft_ktp'        => $ktp,
            'ft_sim_a'      => $sim,
        );

        $this->Penyewa_M005->insert($data);
        $this->session->set_flashdata('sukses', 'Data penyewa berhasil disimpan.');
        redirect('Penyewa_C005');
    }

    /* =================== EDIT =================== */
    public function edit($id = NULL)
    {
        $row = $this->Penyewa_M005->get_by_id($id);
        if (!$row) show_404();

        $data['title'] = 'Ubah Data Penyewa';
        $data['row']   = $row;
        $data['error'] = $this->error;
        $this->render('edit_penyewaview005', $data);
    }

    public function update($id = NULL)
    {
        $row = $this->Penyewa_M005->get_by_id($id);
        if (!$row) show_404();

        $this->_rules(false);
        if ($this->form_validation->run() === FALSE) {
            return $this->edit($id);
        }

        $data = array(
            'Nik005'        => $this->input->post('nik005', TRUE),
            'nm_lngkp005'   => $this->input->post('nama005', TRUE),
            'no_hp005'      => $this->input->post('nohp005', TRUE),
            'almt_lngkp005' => $this->input->post('alamat005', TRUE),
        );

        // Kata sandi hanya diganti jika diisi
        if ($this->input->post('password005') !== '' && $this->input->post('password005') !== NULL) {
            $data['Sandi005'] = password_hash($this->input->post('password005'), PASSWORD_DEFAULT);
        }

        // Foto hanya diganti jika ada file baru
        $ktp = $this->_upload('ft_ktp005', 'ktp_' . $id, false);
        if ($ktp === FALSE) return $this->edit($id);
        if ($ktp !== NULL) { $this->_hapus_file($row->ft_ktp); $data['ft_ktp'] = $ktp; }

        $sim = $this->_upload('ft_sim_a005', 'sima_' . $id, false);
        if ($sim === FALSE) return $this->edit($id);
        if ($sim !== NULL) { $this->_hapus_file($row->ft_sim_a); $data['ft_sim_a'] = $sim; }

        $this->Penyewa_M005->update($id, $data);
        $this->session->set_flashdata('sukses', 'Data penyewa berhasil diubah.');
        redirect('Penyewa_C005');
    }

    /* =================== HAPUS =================== */
    public function hapus($id = NULL)
    {
        if ($this->input->method() !== 'post') show_404();

        $row = $this->Penyewa_M005->get_by_id($id);
        if ($row) {
            $this->_hapus_file($row->ft_ktp);
            $this->_hapus_file($row->ft_sim_a);
            $this->Penyewa_M005->delete($id);
            $this->session->set_flashdata('sukses', 'Data penyewa berhasil dihapus.');
        }
        redirect('Penyewa_C005');
    }

    /* =================== HELPER =================== */
    private function _rules($is_create)
    {
        if ($is_create) {
            $this->form_validation->set_rules('username005', 'Username', 'required|trim|max_length[50]|is_unique[penyewa.user_plg005]',
                array('is_unique' => 'Username sudah digunakan.'));
            $this->form_validation->set_rules('password005', 'Kata Sandi', 'required|min_length[4]');
        } else {
            $this->form_validation->set_rules('password005', 'Kata Sandi', 'min_length[4]');
        }
        $this->form_validation->set_rules('nik005', 'NIK', 'required|trim|numeric|max_length[20]');
        $this->form_validation->set_rules('nama005', 'Nama Lengkap', 'required|trim|max_length[100]');
        $this->form_validation->set_rules('nohp005', 'No. Handphone', 'required|trim|numeric|max_length[20]');
        $this->form_validation->set_rules('alamat005', 'Alamat Lengkap', 'required|trim|max_length[20]');
        $this->form_validation->set_message(array(
            'required'   => '{field} wajib diisi.',
            'numeric'    => '{field} hanya boleh berisi angka.',
            'max_length' => '{field} maksimal {param} karakter.',
            'min_length' => '{field} minimal {param} karakter.',
        ));
        $this->form_validation->set_error_delimiters('<small class="text-danger d-block">', '</small>');
    }

    /**
     * @return string|null|false  nama file | null (tidak ada file) | false (gagal)
     */
    private function _upload($field, $prefix, $wajib = true)
    {
        if (empty($_FILES[$field]['name'])) {
            if ($wajib) {
                $this->error = 'File ' . ($field === 'ft_ktp005' ? 'Foto KTP' : 'Foto SIM A') . ' wajib diunggah.';
                return FALSE;
            }
            return NULL;
        }

        if (!is_dir($this->upload_dir)) mkdir($this->upload_dir, 0755, true);

        $config = array(
            'upload_path'   => $this->upload_dir,
            'allowed_types' => 'jpg|jpeg|png',
            'max_size'      => 2048,
            'file_name'     => $prefix . '_' . time(),
            'overwrite'     => TRUE,
        );
        $this->upload->initialize($config);

        if (!$this->upload->do_upload($field)) {
            $this->error = $this->upload->display_errors('', '');
            return FALSE;
        }
        return $this->upload->data('file_name');
    }

    private function _hapus_file($nama)
    {
        if ($nama && is_file($this->upload_dir . $nama)) {
            @unlink($this->upload_dir . $nama);
        }
    }
}
