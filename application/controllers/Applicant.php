<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Applicant extends CI_Controller {
    public function __construct() {
        parent::__construct();
        $this->load->model('Users');
		$this->load->library('session');
    }
	public function dashboard() {
        $this->load->view('Applicant/header');
        $this->load->view('Applicant/dashboard');
    }
    public function application() {
        $this->load->view('Applicant/header');
        $this->load->view('Applicant/application');
    }
    public function logout() {
        $this->session->unset_userdata('user_id');
        $this->session->unset_userdata('username');
        $this->session->unset_userdata('email');
        $this->session->unset_userdata('role');
        $this->session->set_flashdata("error", 'Successfully logged out.');
        redirect('welcome/login');
    }
}