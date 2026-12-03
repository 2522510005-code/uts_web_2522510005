<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Dashboard - INDRA IRIANSA (2522510005)
 */
class Dashboard extends CI_Controller
{
    public function index()
    {
        $data['title']         = 'Dashboard';
        $data['jumlah_penyewa'] = $this->db->count_all('penyewa');

        $this->load->view('layout005/header', $data);
        $this->load->view('dashboard_view005', $data);
        $this->load->view('layout005/footer', $data);
    }
}
