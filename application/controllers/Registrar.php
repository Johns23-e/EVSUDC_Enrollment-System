<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Registrar extends CI_Controller {
    public function __construct() {
        parent::__construct();
        $this->load->model('Users');
        $this->load->model('Admission');
		$this->load->library('session');
        $this->load->model('Course_model');
        $this->load->model('Enrollment');
    }
	public function dashboard() {
        $this->load->view('registrar/header');
        $this->load->view('registrar/dashboard');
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
        $school_year = $this->db
            ->where('is_started', 1)
            ->order_by('id', 'DESC')
            ->get('school_year')
            ->row();
        if (!$school_year) {
            show_error('No active school year found');
        }
        $data['school_year'] = $school_year;
        if ($school_year->is_started == 1 && $school_year->is_ended == 0) {
            $data['message'] = "SCHOOL YEAR: {$school_year->start_year} - {$school_year->end_year} still ongoing.";
        } else {
            $data['message'] = null;
        }
        $this->db->select('users.id, users.fullname, enrollments.id as enrollment_id');
        $this->db->from('users');
        $this->db->join('enrollments', 'enrollments.student_id = users.id');
        $this->db->where('users.role', 'STUDENT');
        $this->db->where('enrollments.is_accepted', 1);
        $this->db->where('enrollments.school_year_id', $school_year->id);
        $students = $this->db->get()->result();
        $data['students'] = $students;
        $clearances = $this->db
            ->where('type', 'FACULTY')
            ->where('has_signed', 1)
            ->get('clearance')
            ->result();
        $signedEnrollments = [];
        foreach ($clearances as $c) {
            $signedEnrollments[$c->enrollment_id] = true;
        }
        $signedStudents = [];
        foreach ($students as $student) {
            if (isset($signedEnrollments[$student->enrollment_id])) {
                $signedStudents[$student->id] = true;
            }
        }
        $data['signed'] = $signedStudents;
        $this->load->view('registrar/header');
        $this->load->view('registrar/sign_clearance', $data);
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
                ->where('type', 'REGISTRAR')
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
                        'type'          => 'REGISTRAR',
                        'has_signed'    => 1,
                        'signaturee_id' => $faculty_id,
                        'signed_at'     => date('Y-m-d H:i:s')
                    ]);
                }
            }
        }
        echo json_encode(['status' => 'success']);
    }
    public function admission_check() {
        $data['admissions'] = $this->Admission->get_all_admissions();
        $this->load->view('registrar/header');
        $this->load->view('registrar/admission_check', $data);
    }
    public function check_admission($id) {
        $data['admission'] = $this->Admission->get_admission($id);
        $this->load->view('registrar/header');
        $this->load->view('registrar/check_admission', $data);
    }
    public function enrollment(){
        $enrollments = $this->db
            ->select('u.id, u.fullname, u.email, e.is_accepted')
            ->from('users u')
            ->join('enrollments e', 'u.id = e.student_id', 'left')
            ->where('u.role', 'STUDENT')
            ->group_by('u.id')
            ->get()
            ->result();
        $data['enrollments'] = $enrollments;
        $this->load->view('registrar/header');
        $this->load->view('registrar/enrollment', $data);
    }
    public function get_all_enrollments(){
        $this->db->select('u.id as student_id, u.fullname, u.email, e.is_accepted');
        $this->db->from('users u');
        $this->db->join('enrollments e', 'u.id = e.student_id', 'inner');
        $this->db->group_by('u.id');
        $query = $this->db->get();
        return $query->result();
    }
    public function enrollment_details($student_id) {
        $subjects = $this->db
            ->select('
                e.id as enrollment_id,
                c.code,
                c.description,
                c.unit
            ')
            ->from('enrollments e')
            ->join('course c', 'c.code = e.course_code')
            ->join('school_year sy', 'sy.id = e.school_year_id')
            ->where('e.student_id', $student_id)
            ->where('sy.is_started', 1)   // active SY
            ->where('sy.is_ended', 0)     // not ended
            ->get()
            ->result();

        echo json_encode($subjects);
    }
    public function remove_subject($enrollment_id){
        $this->db->where('id', $enrollment_id)->delete('enrollments');
        echo json_encode(['success'=>true]);
    }
    public function add_subject(){
        $student_id = $this->input->post('student_id');
        $course_code = $this->input->post('course_code');
        $school_year = $this->db
            ->where('is_started', 1)
            ->where('is_ended', 0)
            ->get('school_year')
            ->row();

        if(!$school_year){
            echo json_encode([
                'success'=>false,
                'message'=>'No valid school year found.'
            ]);
            return;
        }

        // Check if already enrolled for that school year
        $exists = $this->db->get_where('enrollments', [
            'student_id' => $student_id,
            'course_code' => $course_code,
            'school_year_id' => $school_year->id
        ])->row();

        if($exists){
            echo json_encode([
                'success'=>false,
                'message'=>'Student already enrolled in this subject'
            ]);
            return;
        }

        // Insert enrollment
        $this->db->insert('enrollments', [
            'student_id' => $student_id,
            'course_code' => $course_code,
            'school_year_id' => $school_year->id
        ]);

        echo json_encode(['success'=>true]);
    }
    public function available_courses($student_id){
        $student = $this->db->get_where('users', ['id' => $student_id])->row();
        if(!$student){
            echo json_encode([]);
            return;
        }
        $student_level = $student->year;
        $enrolled = $this->db
            ->select('course_code')
            ->from('enrollments')
            ->where('student_id', $student_id)
            ->get()
            ->result_array();
        $enrolled_codes = array_column($enrolled, 'course_code');
        $this->db->where('year_level', $student_level);
        if(!empty($enrolled_codes)){
            $this->db->where_not_in('code', $enrolled_codes);
        }
        $courses = $this->db->get('course')->result();
        echo json_encode($courses);
    }
    public function accept_student($student_id){
        $active_sy = $this->db
            ->where('is_started',1)
            ->where('is_ended',0)
            ->get('school_year')
            ->row();

        if(!$active_sy){
            echo json_encode([
                'success'=>false,
                'message'=>'No active school year.'
            ]);
            return;
        }
        $subject_count = $this->db
            ->where('student_id',$student_id)
            ->where('school_year_id',$active_sy->id)
            ->count_all_results('enrollments');

        if($subject_count == 0){
            echo json_encode([
                'success'=>false,
                'message'=>'No course selected.'
            ]);
            return;
        }
        $this->db->where('student_id',$student_id)
                ->where('school_year_id',$active_sy->id)
                ->update('enrollments',['is_accepted'=>1]);

        echo json_encode(['success'=>true]);
    }
    public function process($id) {
        $status = $this->input->post('status'); // 1 = approve, 2 = disapprove, 0 = In the process pa 
        $remarks = $this->input->post('remarks');
        $this->Admission->process_admission($id, $status, $remarks);
        redirect('registrar/admission_check');
    }
}