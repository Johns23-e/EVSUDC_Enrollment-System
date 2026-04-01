<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Faculty extends CI_Controller {
    public function __construct() {
        parent::__construct();
        $this->load->model('Users');
        $this->load->model('Admission');
		$this->load->library('session');
        $this->load->model('Course_model');
        $this->load->model('Enrollment');
    }
	public function dashboard() {
        $this->load->view('Faculty/header');
        $this->load->view('Faculty/dashboard');
    }
    public function handbook(){
        $this->load->view('faculty/header');
        $this->load->view('faculty/handbook');
    }
    public function course(){
        $data['courses'] = $this->Course_model->get_all_courses();
        $this->load->view('faculty/header');
        $this->load->view('faculty/course', $data);
    }
    public function add() {
        $code = $this->input->post('code');
        $description = $this->input->post('description');
        $unit = $this->input->post('unit');
        $prerequisite = $this->input->post('prerequisite');
        $subject_type = $this->input->post('subject_type');
        $year_level = $this->input->post('year_level');

        $this->Course_model->insert_course($code, $description, $unit, $prerequisite, $subject_type, $year_level);
        redirect('faculty/course');
    }
    public function edit($code){
        $data['course'] = $this->Course_model->get_course($code);
        $data['all_courses'] = $this->Course_model->get_all_courses();
        if (!$data['course']) {
            show_error('Course not found.');
        }
        $code = urldecode($code);
        $this->load->view('faculty/edit', $data);
    }
    public function update() {
        $code = $this->input->post('code');
        $description = $this->input->post('description');
        $unit = $this->input->post('unit');
        $prerequisite = $this->input->post('prerequisite');
        $subject_type = $this->input->post('subject_type');
        $year_level = $this->input->post('year_level');

        $this->Course_model->update_course($code, $description, $unit, $prerequisite, $subject_type, $year_level);
        redirect('faculty/course');
    }
    public function delete($code) {
        $this->Course_model->delete_course($code);
        redirect('faculty/course');
    }
    public function request(){
        $this->load->view('faculty/header');
        $this->load->view('faculty/requests');
    }
    public function logout() {
        $this->session->unset_userdata('user_id');
        $this->session->unset_userdata('username');
        $this->session->unset_userdata('email');
        $this->session->unset_userdata('role');
        $this->session->set_flashdata("error", 'Successfully logged out.');
        redirect('welcome/login');
    }
    
    public function schoolyear(){
        $data['school_years'] = $this->db->order_by('id','ASC')->get('school_year')->result();
        $this->load->view('faculty/header');
        $this->load->view('faculty/schoolyear',$data);
    }
    public function create() {
        $active = $this->db->where('is_started',1)
                           ->where('is_ended',0)
                           ->get('school_year')
                           ->row();
        if($active){
            $this->session->set_flashdata('error','There is already an active school year.');
            redirect('faculty/schoolyear');
        }
        $data = [
            'start_year' => $this->input->post('start_year'),
            'end_year'   => $this->input->post('end_year'),
            'semester'   => $this->input->post('semester'),
            'is_started' => 1,
            'is_ended'   => 0
        ];
        $this->db->insert('school_year',$data);
        $this->session->set_flashdata('success','School Year Created.');
        redirect('faculty/schoolyear');
    }
    public function update_schoolyear($id){
        $data = [
            'start_year' => $this->input->post('start_year'),
            'end_year'   => $this->input->post('end_year'),
            'semester'   => $this->input->post('semester')
        ];

        $this->db->where('id',$id);
        $this->db->update('school_year',$data);

        $this->session->set_flashdata('success','School Year Updated.');
        redirect('faculty/schoolyear');
    }
    public function end($id) {
        $this->db->where('id',$id);
        $this->db->update('school_year',[
            'is_started'=>1,
            'is_ended'=>1
        ]);

        $this->session->set_flashdata('success','Semester ended.');
        redirect('faculty/schoolyear');
    }
    public function student_grade() {
        $this->load->model('Grade_model');
        $this->load->model('Instructor_model');
        $data['students'] = $this->Grade_model->get_students_with_subjects();
        $instructor_id = $this->session->userdata('user_id');
        $student_id = $this->input->get('student_id');
        if($student_id){
            $subjects = $this->Grade_model->get_student_subjects($student_id);
            $allowed_subjects = [];
            foreach($subjects as $s){
                if($this->Instructor_model->is_in_charge($instructor_id, $s->course_code, $s->school_year_id ?? 1)){
                    $s->can_edit = true;
                } else {
                    $s->can_edit = false;
                }
                $allowed_subjects[] = $s;
            }
            $data['subjects'] = $allowed_subjects;
            $data['selected_student'] = $student_id;
        }
        $this->load->view('faculty/header');
        $this->load->view('faculty/student_grade',$data);
    }
    public function save_grade() {
        $this->load->model('Grade_model');

        $data = [
            'user_id' => $this->input->post('user_id'),
            'enrollment_id' => $this->input->post('enrollment_id'),
            'course_code' => $this->input->post('course_code'),
            'gwa' => $this->input->post('gwa'),
            'remarks' => $this->input->post('remarks')
        ];

        $this->Grade_model->save_grade($data);

        redirect('faculty/student_grade?student_id='.$data['user_id']);
    }
    public function assign(){
        $data['assignments'] = $this->Course_model->get_all_assignments();
        $data['instructors'] = $this->Course_model->get_all_instructors();
        $data['courses'] = $this->Course_model->get_all_courses();
       $this->load->view('faculty/header'); 
        $this->load->view('faculty/assign', $data);
    }
    public function assignment_create($id = null) {

        $data['instructors'] = $this->Course_model->get_all_instructors();
        $data['courses'] = $this->Course_model->get_all_courses();

        // get current school year
        $this->db->where('is_started', 1);
        $this->db->where('is_ended', 0);
        $current_year = $this->db->get('school_year')->row();
        $data['school_year_id'] = $current_year ? $current_year->id : null;
        $data['school_year_display'] = $current_year ? $current_year->start_year . '-' . $current_year->end_year : 'N/A';

        if($this->input->post()) {
            $user_id = $this->input->post('user_id');
            $course_code = $this->input->post('course_code');
            $day = $this->input->post('day');
            $time_start = $this->input->post('time_start');
            $time_end = $this->input->post('time_end');
            $school_year_id = $this->input->post('school_year_id') ?: $data['school_year_id'];

            if(!$school_year_id) {
                $this->session->set_flashdata('error', 'No active school year found.');
                redirect('faculty/assignment_create');
            }

            // Check conflicts
            if($this->Course_model->has_conflict($user_id, $day, $time_start, $time_end, $id)) {
                $this->session->set_flashdata('error', 'Time conflict with existing assignment.');
                redirect('faculty/assignment_create');
            }

            // Save assignment
            $this->Course_model->create([
                'user_id'=>$user_id,
                'course_code'=>$course_code,
                'day'=>$day,
                'time_start'=>$time_start,
                'time_end'=>$time_end,
                'school_year_id'=>$school_year_id
            ]);

            $this->session->set_flashdata('success', 'Assignment created.');
            redirect('faculty/assign'); // list page
        }

        $this->load->view('faculty/assignment_create', $data);
    }
    public function assigment_edit($id) {
        if($this->input->post()) {
            $user_id = $this->input->post('user_id');
            $course_code = $this->input->post('course_code');
            $day = $this->input->post('day');
            $time_start = $this->input->post('time_start');
            $time_end = $this->input->post('time_end');
            $school_year_id = $this->input->post('school_year_id');

            // Check conflicts excluding current assignment
            if($this->InstructorAssignment_model->has_conflict($user_id, $day, $time_start, $time_end, $id)) {
                $this->session->set_flashdata('error', 'Time conflict with existing assignment.');
                redirect('instructorassignment');
            }

            $this->InstructorAssignment_model->update($id, [
                'user_id'=>$user_id,
                'course_code'=>$course_code,
                'day'=>$day,
                'time_start'=>$time_start,
                'time_end'=>$time_end,
                'school_year_id'=>$school_year_id
            ]);

            $this->session->set_flashdata('success', 'Assignment updated.');
            redirect('instructorassignment');
        }

        $data['assignment'] = $this->InstructorAssignment_model->get($id);
        $data['instructors'] = $this->User_model->get_all_instructors();
        $data['courses'] = $this->Course_model->get_all_courses();
        $this->load->view('instructor_assignment/edit', $data);
    }
    public function assigment_delete($id) {
        $this->InstructorAssignment_model->delete($id);
        $this->session->set_flashdata('success', 'Assignment deleted.');
        redirect('instructorassignment');
    }
    public function clearance() {
        $data['students'] = $this->db
            ->where('role', 'STUDENT')
            ->get('users')
            ->result();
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
        $this->load->view('faculty/header');
        $this->load->view('faculty/sign_clearance', $data);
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
                ->where('type', 'FACULTY')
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
                        'type'          => 'FACULTY',
                        'has_signed'    => 1,
                        'signaturee_id' => $faculty_id,
                        'signed_at'     => date('Y-m-d H:i:s')
                    ]);
                }
            }
        }
        echo json_encode(['status' => 'success']);
    }

    private function ensure_registrar_assignment_table() {
        $this->db->query("
            CREATE TABLE IF NOT EXISTS `registrar_alpha_assignments` (
                `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
                `registrar_user_id` INT(11) NOT NULL,
                `start_letter` CHAR(1) NOT NULL,
                `end_letter` CHAR(1) NOT NULL,
                `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
                PRIMARY KEY (`id`),
                KEY `idx_registrar_user` (`registrar_user_id`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci
        ");
    }

    public function registrar_assignment() {
        $this->ensure_registrar_assignment_table();

        if ($this->input->post()) {
            $registrar_user_id = (int)$this->input->post('registrar_user_id');
            $start_letter = strtoupper(substr(trim($this->input->post('start_letter')), 0, 1));
            $end_letter = strtoupper(substr(trim($this->input->post('end_letter')), 0, 1));

            if ($registrar_user_id <= 0 || $start_letter < 'A' || $start_letter > 'Z' || $end_letter < 'A' || $end_letter > 'Z') {
                $this->session->set_flashdata('error', 'Invalid registrar assignment input.');
                redirect('faculty/registrar_assignment');
                return;
            }

            $this->db->insert('registrar_alpha_assignments', [
                'registrar_user_id' => $registrar_user_id,
                'start_letter' => $start_letter,
                'end_letter' => $end_letter
            ]);
            $this->session->set_flashdata('success', 'Registrar assignment saved.');
            redirect('faculty/registrar_assignment');
            return;
        }

        $data['registrars'] = $this->db
            ->where('role', 'REGISTRAR')
            ->order_by('fullname', 'ASC')
            ->get('users')
            ->result();

        $data['assignments'] = $this->db
            ->select('a.id, a.registrar_user_id, a.start_letter, a.end_letter, u.fullname')
            ->from('registrar_alpha_assignments a')
            ->join('users u', 'u.id = a.registrar_user_id', 'left')
            ->order_by('a.start_letter', 'ASC')
            ->get()
            ->result();

        $this->load->view('faculty/header');
        $this->load->view('faculty/registrar_assignment', $data);
    }

    public function delete_registrar_assignment($id) {
        $this->ensure_registrar_assignment_table();
        $this->db->where('id', (int)$id)->delete('registrar_alpha_assignments');
        $this->session->set_flashdata('success', 'Registrar assignment deleted.');
        redirect('faculty/registrar_assignment');
    }
}