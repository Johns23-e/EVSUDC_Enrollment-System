<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Ssg extends CI_Controller {
    public function __construct() {
        parent::__construct();
        $this->load->model('Users');
        $this->load->model('Admission');
		$this->load->library('session');
    }
	public function dashboard() {
		$this->load->view('ssg/header');
		$this->load->view('ssg/dashboard');
	}
    public function admissions() {
        $data['admissions'] = $this->Admission->get_admissions_per_semester();
		$this->load->view('ssg/header');
		$this->load->view('ssg/admissions',$data);
	}
    public function logout() {
        $this->session->unset_userdata('user_id');
        $this->session->unset_userdata('username');
        $this->session->unset_userdata('email');
        $this->session->unset_userdata('role');
        $this->session->set_flashdata("error", 'Successfully logged out.');
        redirect('welcome/login');
    }
    public function clearance() {
        $data['students'] = $this->db
            ->where('role', 'STUDENT')
            ->get('users')
            ->result();
        $clearances = $this->db
            ->where('type', 'SSG')
            ->where('has_signed', 1)
            ->get('clearance')
            ->result();
        $signedEnrollments = [];
        foreach ($clearances as $c) {
            $signedEnrollments[$c->enrollment_id] = true;
        }
        $signedStudents = [];
        foreach ($data['students'] as $student) {
            $enrollments = $this->db
                ->where('student_id', $student->id)
                ->get('enrollments')
                ->result();
            foreach ($enrollments as $enrollment) {
                if (isset($signedEnrollments[$enrollment->id])) {
                    $signedStudents[$student->id] = true;
                    break;
                }
            }
        }
        $data['signed'] = $signedStudents;
        $this->load->view('ssg/header');
        $this->load->view('ssg/sign_clearance', $data);
    }
    public function toggle_clearance() {
        $student_id = $this->input->post('student_id');
        $status     = $this->input->post('status');
        $faculty_id = $this->session->userdata('user_id');
        $enrollments = $this->db
            ->where('student_id', $student_id)
            ->get('enrollments')
            ->result();
        foreach ($enrollments as $enrollment) {
            $clearance = $this->db
                ->where('enrollment_id', $enrollment->id)
                ->where('type', 'SSG')
                ->get('clearance')
                ->row();
            if ($clearance) {
                $this->db->where('id', $clearance->id);
                $this->db->update('clearance', [
                    'has_signed'    => $status,
                    'signaturee_id' => $faculty_id,
                    'signed_at'     => $status ? date('Y-m-d H:i:s') : null
                ]);
            } else {
                if ($status == 1) {
                    $this->db->insert('clearance', [
                        'enrollment_id' => $enrollment->id,
                        'course_code'   => $enrollment->course_code,
                        'type'          => 'SSG',
                        'has_signed'    => 1,
                        'signaturee_id' => $faculty_id,
                        'signed_at'     => date('Y-m-d H:i:s')
                    ]);
                }
            }
        }
        echo json_encode(['status' => 'success']);
    }
}