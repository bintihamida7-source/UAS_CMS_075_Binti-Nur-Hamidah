<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Alumni_account_model extends CI_Model {
    public function get_by_nim($nim) {
        return $this->db->select('alumni_accounts.*, alumni.nama, alumni.nim, alumni.id AS alumni_id')->from('alumni_accounts')->join('alumni','alumni.id = alumni_accounts.alumni_id')->where('alumni.nim',$nim)->get()->row();
    }
    public function get_by_alumni_id($id) { return $this->db->get_where('alumni_accounts',array('alumni_id'=>$id))->row(); }
    public function create($alumni_id,$password) {
        return $this->db->insert('alumni_accounts',array('alumni_id'=>$alumni_id,'password'=>password_hash($password,PASSWORD_DEFAULT),'created_at'=>date('Y-m-d H:i:s')));
    }
}
