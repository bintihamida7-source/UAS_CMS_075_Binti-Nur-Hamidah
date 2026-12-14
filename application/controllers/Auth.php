<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Auth extends CI_Controller {
    public function login() {
        date_default_timezone_set('Asia/Jakarta');
        if ($this->session->userdata('admin')) redirect('home');
        if ($this->session->userdata('alumni_id')) redirect('alumni/detail/'.$this->session->userdata('alumni_id'));
        $this->load->model('Admin_model'); $this->load->model('Alumni_account_model');
        $data['error']='';
        $this->form_validation->set_rules('peran','Jenis akun','required');
        $this->form_validation->set_rules('identitas','NIM / Username','trim|required');
        $this->form_validation->set_rules('password','Kata sandi','required');
        if ($this->form_validation->run()) {
            $role=$this->input->post('peran'); $identity=$this->input->post('identitas',TRUE); $password=$this->input->post('password');
            if ($role==='admin') {
                $akun=$this->Admin_model->get_by_username($identity);
                if ($akun && password_verify($password,$akun->password)) { $this->session->sess_regenerate(TRUE); $this->session->set_userdata('admin',$akun->username); redirect('home'); }
            } elseif ($role==='alumni') {
                $akun=$this->Alumni_account_model->get_by_nim($identity);
                if ($akun && password_verify($password,$akun->password)) { $this->session->sess_regenerate(TRUE); $this->session->set_userdata(array('alumni_id'=>(int)$akun->alumni_id,'alumni_nama'=>$akun->nama)); redirect('alumni/detail/'.$akun->alumni_id); }
            }
            $data['error']='Data login tidak sesuai atau akun belum didaftarkan.';
        }
        $this->load->view('login',$data);
    }
    public function daftar_alumni() {
        $this->load->model('Alumni_model'); $this->load->model('Alumni_account_model');
        $data['error']='';
        $this->form_validation->set_rules('nim','NIM','trim|required|regex_match[/^[0-9]{12}$/]');
        $this->form_validation->set_rules('password','Kata sandi','required|min_length[8]');
        $this->form_validation->set_rules('konfirmasi','Konfirmasi kata sandi','required|matches[password]');
        if ($this->form_validation->run()) {
            $alumni=$this->Alumni_model->get_by_nim($this->input->post('nim',TRUE));
            if (!$alumni) $data['error']='NIM belum terdaftar pada data alumni. Hubungi admin untuk memastikan data sudah dimasukkan.';
            elseif ($this->Alumni_account_model->get_by_alumni_id($alumni->id)) $data['error']='Akun untuk NIM tersebut sudah dibuat. Silakan login.';
            elseif ($this->Alumni_account_model->create($alumni->id,$this->input->post('password'))) { $this->session->set_flashdata('pesan','Akun alumni berhasil dibuat. Silakan login.'); redirect('auth/login'); }
            else $data['error']='Pendaftaran belum berhasil. Coba kembali.';
        }
        $this->load->view('daftar_alumni',$data);
    }
    public function logout() { $this->session->sess_destroy(); redirect('home'); }
}
