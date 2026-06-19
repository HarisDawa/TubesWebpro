<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pengecekan_model extends CI_Model {

    private $table = 'pengecekan_dishub';

    public function create(array $data) {
        return $this->db->insert($this->table, $data);
    }

    public function get_by_id($id) {
        return $this->db->get_where($this->table, ['id' => $id])->row();
    }

    public function get_pending() {
        return $this->db
            ->select('pengecekan_dishub.*, laporan.lokasi, laporan.deskripsi, laporan.nama_pelapor, laporan.foto AS foto_laporan')
            ->join('laporan', 'laporan.id = pengecekan_dishub.laporan_id')
            ->where('pengecekan_dishub.status_verifikasi', 'pending')
            ->order_by('pengecekan_dishub.created_at', 'ASC')
            ->get($this->table)
            ->result();
    }

    public function get_history_by_dishub($dishub_id, $limit = 10) {
        return $this->db
            ->select('pengecekan_dishub.*, laporan.lokasi')
            ->join('laporan', 'laporan.id = pengecekan_dishub.laporan_id')
            ->where('pengecekan_dishub.dishub_id', $dishub_id)
            ->order_by('pengecekan_dishub.created_at', 'DESC')
            ->limit($limit)
            ->get($this->table)
            ->result();
    }

    public function latest_for_laporan($laporan_id) {
        return $this->db
            ->where('laporan_id', $laporan_id)
            ->order_by('created_at', 'DESC')
            ->limit(1)
            ->get($this->table)
            ->row();
    }

    public function update_verification($id, $status, $admin_nama, $catatan_admin = '') {
        return $this->db->where('id', $id)->update($this->table, [
            'status_verifikasi' => $status,
            'admin_nama'        => $admin_nama,
            'catatan_admin'     => $catatan_admin,
            'verified_at'       => date('Y-m-d H:i:s'),
        ]);
    }

    public function count_by_status($status) {
        return $this->db->where('status_verifikasi', $status)->count_all_results($this->table);
    }
}
