<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Produk_model extends CI_Model
{

    private $_table = "produk";

    public function get_all()
    {
        $this->db->select('produk.id_produk, produk.nama as pd_nama, produk.stok, produk.deskripsi, produk.harga, kategori.nama as kt_nama');
        $this->db->from($this->_table);
        $this->db->join('kategori', 'kategori.id_kategori = produk.id_kategori', 'left');
        $this->db->order_by('produk.id_produk', 'DESC');
        $query = $this->db->get();
        return $query->result_array();
    }

    public function get_kategori()
    {
        return $this->db->get('kategori')->result_array();
    }

    public function get_by_id($id)
    {
        $this->db->where('id_produk', $id);
        $query = $this->db->get($this->_table);
        return $query->row_array();
    }

    public function tambah($data)
    {
        // Mengembalikan ID baru jika berhasil, false jika gagal
        if ($this->db->insert($this->_table, $data)) {
            return $this->db->insert_id();
        }
        return false;
    }

    public function ubah($data, $id)
    {
        $this->db->where('id_produk', $id);
        $this->db->update($this->_table, $data);

        return ($this->db->error()['code'] == 0);
    }

    /**
     * Simpan data produk.
     * - Tanpa $id  => insert data baru
     * - Dengan $id => update data yang sudah ada
     * Mengembalikan true jika berhasil, false jika gagal.
     */
    public function simpan($data, $id = null)
    {
        if (empty($id)) {
            return $this->tambah($data) !== false;
        }

        return $this->ubah($data, $id);
    }

    public function hapus($id)
    {
        $this->db->delete($this->_table, array('id_produk' => $id));

        return ($this->db->affected_rows() > 0);
    }
}