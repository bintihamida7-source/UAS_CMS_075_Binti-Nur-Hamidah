<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Alumni_model extends CI_Model {
    private function cari($cari) {
        if ($cari !== '') $this->db->group_start()->like('nama',$cari)->or_like('nim',$cari)->or_like('pekerjaan',$cari)->or_like('instansi',$cari)->or_like('tahun_lulus',$cari)->group_end();
    }
    public function get_all($cari='') { $this->cari($cari); return $this->db->order_by('tahun_lulus','DESC')->order_by('nama','ASC')->get('alumni')->result(); }
    public function get_by_id($id) { return $this->db->get_where('alumni',array('id'=>$id))->row(); }
    public function get_by_nim($nim) { return $this->db->get_where('alumni',array('nim'=>$nim))->row(); }
    public function insert($data) { return $this->db->insert('alumni',$data); }
    public function update($id,$data) { return $this->db->where('id',$id)->update('alumni',$data); }
    public function delete($id) { return $this->db->where('id',$id)->delete('alumni'); }
    public function count_all($cari='') { $this->cari($cari); return $this->db->count_all_results('alumni'); }
    public function get_all_paginated($cari='',$limit=10,$offset=0) { $this->cari($cari); return $this->db->order_by('tahun_lulus','DESC')->order_by('id','DESC')->limit($limit,$offset)->get('alumni')->result(); }
}
