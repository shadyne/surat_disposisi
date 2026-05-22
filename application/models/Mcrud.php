<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Mcrud extends CI_Model
{
    var $tbl_user        = 'tbl_user';
    var $tbl_klasifikasi = 'tbl_klasifikasi';
    var $tbl_sm          = 'tbl_surat_masuk';
    var $tbl_sk          = 'tbl_surat_keluar';
    var $tbl_link        = 'tbl_link';

    // ===== USER =====
    public function get_users()
    {
        return $this->db->get($this->tbl_user);
    }

    public function get_users_by_un($username)
    {
        $this->db->where('username', $username);
        return $this->db->get($this->tbl_user);
    }

    public function get_user_by_id($id)
    {
        $this->db->where('id_user', $id);
        return $this->db->get($this->tbl_user)->row();
    }

    public function save_user($data)
    {
        $this->db->insert($this->tbl_user, $data);
        return $this->db->insert_id();
    }

    public function update_user($where, $data)
    {
        $this->db->update($this->tbl_user, $data, $where);
        return $this->db->affected_rows();
    }

    public function delete_user($id)
    {
        $this->db->where('id_user', $id);
        $this->db->delete($this->tbl_user);
    }

    // ===== KLASIFIKASI =====
    public function get_klasifikasi($filter = [])
    {
        if (!empty($filter['search'])) {
            $this->db->like('kode', $filter['search']);
            $this->db->or_like('keterangan', $filter['search']);
        }
        $this->db->order_by('kode', 'ASC');
        return $this->db->get($this->tbl_klasifikasi);
    }

    public function get_klasifikasi_by_id($id)
    {
        $this->db->where('id_klasifikasi', $id);
        return $this->db->get($this->tbl_klasifikasi)->row();
    }

    public function save_klasifikasi($data)
    {
        $this->db->insert($this->tbl_klasifikasi, $data);
        return $this->db->insert_id();
    }

    public function update_klasifikasi($id, $data)
    {
        $this->db->where('id_klasifikasi', $id);
        $this->db->update($this->tbl_klasifikasi, $data);
        return $this->db->affected_rows();
    }

    public function delete_klasifikasi($id)
    {
        $this->db->where('id_klasifikasi', $id);
        $this->db->delete($this->tbl_klasifikasi);
    }

    // ===== SURAT MASUK =====
    public function get_surat_masuk($filter = [])
    {
        if (!empty($filter['search'])) {
            $this->db->group_start();
            $this->db->like('no_surat', $filter['search']);
            $this->db->or_like('perihal', $filter['search']);
            $this->db->or_like('pengirim', $filter['search']);
            $this->db->group_end();
        }
        if (!empty($filter['tgl_dari'])) {
            $this->db->where('tgl_diterima >=', $filter['tgl_dari']);
        }
        if (!empty($filter['tgl_sampai'])) {
            $this->db->where('tgl_diterima <=', $filter['tgl_sampai']);
        }
        $this->db->order_by('tgl_diterima', 'DESC');
        return $this->db->get($this->tbl_sm);
    }

    public function get_sm_by_id($id)
    {
        $this->db->where('id', $id);
        return $this->db->get($this->tbl_sm)->row();
    }

    public function save_sm($data)
    {
        $this->db->insert($this->tbl_sm, $data);
        return $this->db->insert_id();
    }

    public function update_sm($id, $data)
    {
        $this->db->where('id', $id);
        $this->db->update($this->tbl_sm, $data);
        return $this->db->affected_rows();
    }

    public function delete_sm($id)
    {
        $this->db->where('id', $id);
        $this->db->delete($this->tbl_sm);
    }

    public function count_sm()
    {
        return $this->db->count_all($this->tbl_sm);
    }

    // ===== SURAT KELUAR =====
    public function get_surat_keluar($filter = [])
    {
        $this->db->select('sk.*, k.kode, k.keterangan');
        $this->db->from($this->tbl_sk . ' sk');
        $this->db->join($this->tbl_klasifikasi . ' k', 'k.id_klasifikasi = sk.id_klasifikasi', 'left');
        if (!empty($filter['search'])) {
            $this->db->group_start();
            $this->db->like('sk.no_surat', $filter['search']);
            $this->db->or_like('sk.perihal', $filter['search']);
            $this->db->or_like('sk.tujuan', $filter['search']);
            $this->db->or_like('k.kode', $filter['search']);
            $this->db->group_end();
        }
        if (!empty($filter['tgl_dari'])) {
            $this->db->where('sk.tgl_pembuatan >=', $filter['tgl_dari']);
        }
        if (!empty($filter['tgl_sampai'])) {
            $this->db->where('sk.tgl_pembuatan <=', $filter['tgl_sampai']);
        }
        if (!empty($filter['id_klasifikasi'])) {
            $this->db->where('sk.id_klasifikasi', $filter['id_klasifikasi']);
        }
        $this->db->order_by('sk.tgl_pembuatan', 'DESC');
        return $this->db->get();
    }

    public function get_sk_by_id($id)
    {
        $this->db->select('sk.*, k.kode, k.keterangan');
        $this->db->from($this->tbl_sk . ' sk');
        $this->db->join($this->tbl_klasifikasi . ' k', 'k.id_klasifikasi = sk.id_klasifikasi', 'left');
        $this->db->where('sk.id', $id);
        return $this->db->get()->row();
    }

    public function save_sk($data)
    {
        $this->db->insert($this->tbl_sk, $data);
        return $this->db->insert_id();
    }

    public function update_sk($id, $data)
    {
        $this->db->where('id', $id);
        $this->db->update($this->tbl_sk, $data);
        return $this->db->affected_rows();
    }

    public function delete_sk($id)
    {
        $this->db->where('id', $id);
        $this->db->delete($this->tbl_sk);
    }

    public function count_sk()
    {
        return $this->db->count_all($this->tbl_sk);
    }

    public function get_next_no_agenda($tahun)
    {
        $this->db->select_max('CAST(no_agenda AS UNSIGNED)', 'max_agenda');
        $this->db->where('YEAR(tgl_pembuatan)', $tahun);
        $result = $this->db->get($this->tbl_sk)->row();
        return $result ? (int)$result->max_agenda + 1 : 1;
    }

    // ===== PENGUMPULAN LINK =====
    public function get_link($filter = [])
    {
        if (!empty($filter['search'])) {
            $this->db->group_start();
            $this->db->like('url', $filter['search']);
            $this->db->or_like('keterangan', $filter['search']);
            $this->db->group_end();
        }
        $this->db->order_by('created_at', 'DESC');
        return $this->db->get($this->tbl_link);
    }

    public function get_link_by_id($id)
    {
        $this->db->where('id', $id);
        return $this->db->get($this->tbl_link)->row();
    }

    public function save_link($data)
    {
        $this->db->insert($this->tbl_link, $data);
        return $this->db->insert_id();
    }

    public function update_link($id, $data)
    {
        $this->db->where('id', $id);
        $this->db->update($this->tbl_link, $data);
        return $this->db->affected_rows();
    }

    public function delete_link($id)
    {
        $this->db->where('id', $id);
        $this->db->delete($this->tbl_link);
    }

    public function count_link()
    {
        return $this->db->count_all($this->tbl_link);
    }

    public function count_klasifikasi()
    {
        return $this->db->count_all($this->tbl_klasifikasi);
    }
}
