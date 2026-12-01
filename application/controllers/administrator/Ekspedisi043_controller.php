<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Ekspedisi043_controller extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        is_admin_logged_in();
        $this->load->library(['form_validation', 'session']);
        $this->load->model('Ekspedisi043_model', 'ekspedisi_model');
    }

    public function index()
    {
        $data['list_ekspedisi'] = $this->ekspedisi_model->get_all();
        $this->load->view('administrator/templates/header');
        $this->load->view('administrator/templates/sidebar');
        $this->load->view('administrator/Ekspedisi043/index', $data);
        $this->load->view('administrator/templates/footer');
    }

    private function _set_rules()
    {
        $this->form_validation->set_rules('nama_ekspedisi043', 'Nama Ekspedisi', 'required|max_length[50]');
        $this->form_validation->set_rules('jenis_layanan043', 'Jenis Layanan', 'required|max_length[30]');
        $this->form_validation->set_rules('tarif_per_kg043', 'Tarif per Kg', 'required|numeric|max_length[10]');
        $this->form_validation->set_rules('status043', 'Status', 'required|max_length[15]');
    }

    private function _get_post_data()
    {
        return [
            'nama_ekspedisi043' => ucwords($this->input->post('nama_ekspedisi043')),
            'jenis_layanan043'  => ucwords($this->input->post('jenis_layanan043')),
            'tarif_per_kg043'   => $this->input->post('tarif_per_kg043'),
            'status043'         => ucfirst($this->input->post('status043')),
        ];
    }

    private function _set_alert($type, $pesan)
    {
        $icon  = ($type === 'success') ? 'check-circle-fill' : 'exclamation-triangle-fill';
        $label = ($type === 'success') ? 'Success:' : 'Danger:';

        $this->session->set_flashdata('message', '
            <div class="alert alert-' . $type . ' d-flex align-items-center alert-dismissible fade show" role="alert">
                <svg class="bi flex-shrink-0 me-2" width="24" height="24" role="img" aria-label="' . $label . '">
                    <use xlink:href="#' . $icon . '" />
                </svg>
                <div>' . $pesan . '</div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        ');
    }

    public function tambah_ekspedisi()
    {
        $data['title'] = 'Tambah Ekspedisi';

        $this->_set_rules();
        if ($this->form_validation->run() !== FALSE) {
            $this->_simpan_ekspedisi();
        } else {
            $this->load->view('administrator/templates/header', $data);
            $this->load->view('administrator/templates/sidebar');
            $this->load->view('administrator/Ekspedisi043/tambah_ekspedisi043');
            $this->load->view('administrator/templates/footer');
        }
    }

    private function _simpan_ekspedisi()
    {
        $data   = $this->_get_post_data();
        $simpan = $this->ekspedisi_model->tambah($data);

        if ($simpan) {
            $this->_set_alert('success', 'Berhasil menambahkan ekspedisi!!');
        } else {
            $this->_set_alert('danger', 'Gagal menambahkan ekspedisi!!');
        }
        redirect('admin/ekspedisi043');
    }

    public function hapus_ekspedisi($id)
    {
        $ekspedisi = $this->ekspedisi_model->get_by_id($id);

        if ($ekspedisi) {
            $hapus = $this->ekspedisi_model->hapus($id);
            if ($hapus) {
                $this->_set_alert('success', 'Berhasil menghapus ekspedisi!!');
            } else {
                $this->_set_alert('danger', 'Gagal menghapus ekspedisi!!');
            }
        } else {
            $this->_set_alert('danger', 'Ekspedisi tidak ditemukan!!');
        }
        redirect('admin/ekspedisi043');
    }

    public function ubah_ekspedisi($id)
    {
        $ekspedisi = $this->ekspedisi_model->get_by_id($id);

        if ($ekspedisi) {
            $this->_set_rules();
            if ($this->form_validation->run() !== FALSE) {
                $this->_ubah_ekspedisi($id);
            } else {
                $data['title']     = 'Ubah Ekspedisi';
                $data['ekspedisi'] = $ekspedisi;
                $this->load->view('administrator/templates/header', $data);
                $this->load->view('administrator/templates/sidebar');
                $this->load->view('administrator/Ekspedisi043/ubah_ekspedisi043', $data);
                $this->load->view('administrator/templates/footer');
            }
        } else {
            $this->_set_alert('danger', 'Ekspedisi tidak ditemukan!!');
            redirect('admin/ekspedisi043');
        }
    }

    private function _ubah_ekspedisi($id)
    {
        $data = $this->_get_post_data();
        $ubah = $this->ekspedisi_model->ubah($data, $id);

        if ($ubah) {
            $this->_set_alert('success', 'Berhasil mengubah ekspedisi!!');
        } else {
            $this->_set_alert('danger', 'Gagal mengubah ekspedisi!!');
        }
        redirect('admin/ekspedisi043');
    }
}