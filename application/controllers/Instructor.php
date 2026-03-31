<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Instructor extends CI_Controller {
	public function __construct() {
        parent::__construct();
        $this->load->model('Users');
		$this->load->library('session');
    }
    public function dashboard(){
        $this->load->view('instructor/header');
        $this->load->view('instructor/dashboard');
    }
    public function student_grade() {
        
        $instructor_id = $this->session->userdata('user_id');
        $this->db->select('course.code, course.description');
        $this->db->from('instructor_assignment');
        $this->db->join('course', 'course.code = instructor_assignment.course_code');
        $this->db->where('instructor_assignment.user_id', $instructor_id);
        $data['courses'] = $this->db->get()->result();
        $this->load->view('instructor/header');
        $this->load->view('instructor/student_grade', $data);
    }
    public function view_students($course_code) {
        $instructor_id = $this->session->userdata('user_id');
        $assigned = $this->db->get_where('instructor_assignment', [
            'user_id' => $instructor_id,
            'course_code' => $course_code
        ])->row();
        if (!$assigned) {
            show_error('Unauthorized');
        }
        $this->db->select('
            enrollments.id as enrollment_id,
            users.id as user_id,
            users.fullname,
            grades.gwa,
            grades.remarks
        ');
        $this->db->from('enrollments');
        $this->db->join('users', 'users.id = enrollments.student_id');
        $this->db->join('grades', 'grades.enrollment_id = enrollments.id AND grades.course_code = '.$this->db->escape($course_code), 'left');
        $this->db->where('enrollments.course_code', $course_code);
        $this->db->where('enrollments.is_accepted', 1);
        $data['students'] = $this->db->get()->result();
        $data['course_code'] = $course_code;
        $this->load->view('instructor/header');
        $this->load->view('instructor/view_students', $data);
    }
    public function save_grade() {
        $data = [
            'user_id' => $this->input->post('user_id'),
            'enrollment_id' => $this->input->post('enrollment_id'),
            'course_code' => $this->input->post('course_code'),
            'gwa' => $this->input->post('gwa'),
            'remarks' => $this->input->post('remarks'),
        ];
        $exists = $this->db->get_where('grades', [
            'user_id' => $data['user_id'],
            'course_code' => $data['course_code']
        ])->row();
        if ($exists) {
            $this->db->where('id', $exists->id)->update('grades', $data);
        } else {
            $this->db->insert('grades', $data);
        }
        redirect('instructor/student_grade');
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