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

    private function seed_default_assignments_if_empty() {
        $this->ensure_registrar_assignment_table();
        $count = $this->db->count_all('registrar_alpha_assignments');
        if ($count > 0) {
            return;
        }

        $registrars = $this->db
            ->where('role', 'REGISTRAR')
            ->order_by('id', 'ASC')
            ->get('users')
            ->result();

        if (empty($registrars)) {
            return;
        }

        $ranges = [
            ['A', 'D'],
            ['E', 'I'],
            ['J', 'M'],
            ['N', 'R'],
            ['S', 'Z'],
        ];

        foreach ($ranges as $idx => $range) {
            $registrar = $registrars[$idx % count($registrars)];
            $this->db->insert('registrar_alpha_assignments', [
                'registrar_user_id' => $registrar->id,
                'start_letter'      => $range[0],
                'end_letter'        => $range[1],
            ]);
        }
    }

    private function get_current_registrar_ranges() {
        $this->seed_default_assignments_if_empty();
        $currentRegistrar = (int)$this->session->userdata('user_id');
        return $this->db
            ->where('registrar_user_id', $currentRegistrar)
            ->get('registrar_alpha_assignments')
            ->result();
    }

    private function get_assigned_student_ids() {
        $ranges = $this->get_current_registrar_ranges();
        if (empty($ranges)) {
            return [];
        }

        $students = $this->db
            ->select('id, fullname')
            ->where('role', 'STUDENT')
            ->get('users')
            ->result();

        $ids = [];
        foreach ($students as $student) {
            $first = strtoupper(substr(trim($student->fullname), 0, 1));
            foreach ($ranges as $r) {
                $start = strtoupper($r->start_letter);
                $end = strtoupper($r->end_letter);
                if ($first >= $start && $first <= $end) {
                    $ids[] = (int)$student->id;
                    break;
                }
            }
        }
        return array_values(array_unique($ids));
    }

    private function assert_student_is_assigned($student_id) {
        $assigned = $this->get_assigned_student_ids();
        return in_array((int)$student_id, $assigned, true);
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
        $assignedStudentIds = $this->get_assigned_student_ids();
        if (empty($assignedStudentIds)) {
            $data['students'] = [];
            $data['signed'] = [];
            $data['assignment_notice'] = 'No student assignment range is configured for this registrar yet.';
            $this->load->view('registrar/header');
            $this->load->view('registrar/sign_clearance', $data);
            return;
        }
        $this->db->where_in('users.id', $assignedStudentIds);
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
        // Display per-student prerequisite basis for registrar signing
        $basis = [];
        foreach ($students as $student) {
            $enrollmentIds = $this->db->select('id')
                ->where('student_id', $student->id)
                ->get('enrollments')
                ->result_array();
            $ids = array_column($enrollmentIds, 'id');
            if (empty($ids)) {
                $basis[$student->id] = ['faculty_signed' => false, 'cashier_signed' => false, 'ready' => false];
                continue;
            }

            $facultyCount = $this->db->where_in('enrollment_id', $ids)->where('type', 'FACULTY')->where('has_signed', 1)->count_all_results('clearance');
            $cashierCount = $this->db->where_in('enrollment_id', $ids)->where('type', 'CASHIER')->where('has_signed', 1)->count_all_results('clearance');
            $required = count($ids);
            $facultyOk = ($facultyCount >= $required);
            $cashierOk = ($cashierCount >= $required);
            $basis[$student->id] = [
                'faculty_signed' => $facultyOk,
                'cashier_signed' => $cashierOk,
                'ready' => ($facultyOk && $cashierOk)
            ];
        }
        $data['clearance_basis'] = $basis;
        $data['assignment_notice'] = null;
        $this->load->view('registrar/header');
        $this->load->view('registrar/sign_clearance', $data);
    }
    public function toggle_clearance() {
        $student_id = $this->input->post('student_id');
        $status     = $this->input->post('status');
        $faculty_id = $this->session->userdata('user_id');
        if (!$this->assert_student_is_assigned($student_id)) {
            echo json_encode(['status' => 'error', 'message' => 'Student is not assigned to this registrar.']);
            return;
        }

        if ((int)$status === 1) {
            $enrollmentIds = $this->db->select('id')
                ->where('student_id', $student_id)
                ->get('enrollments')
                ->result_array();
            $ids = array_column($enrollmentIds, 'id');
            if (empty($ids)) {
                echo json_encode(['status' => 'error', 'message' => 'No enrollment found for this student.']);
                return;
            }
            $required = count($ids);
            $facultyCount = $this->db->where_in('enrollment_id', $ids)->where('type', 'FACULTY')->where('has_signed', 1)->count_all_results('clearance');
            $cashierCount = $this->db->where_in('enrollment_id', $ids)->where('type', 'CASHIER')->where('has_signed', 1)->count_all_results('clearance');
            if ($facultyCount < $required || $cashierCount < $required) {
                echo json_encode(['status' => 'error', 'message' => 'Cannot sign yet. Faculty/Cashier clearance is incomplete.']);
                return;
            }
        }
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
        $assignedStudentIds = $this->get_assigned_student_ids();
        if (empty($assignedStudentIds)) {
            $data['enrollments'] = [];
            $data['assignment_notice'] = 'No student assignment range is configured for this registrar yet.';
            $this->load->view('registrar/header');
            $this->load->view('registrar/enrollment', $data);
            return;
        }

        $enrollments = $this->db
            ->select('u.id, u.fullname, u.email, e.is_accepted')
            ->from('users u')
            ->join('enrollments e', 'u.id = e.student_id', 'left')
            ->where('u.role', 'STUDENT')
            ->where_in('u.id', $assignedStudentIds)
            ->group_by('u.id')
            ->get()
            ->result();
        $data['enrollments'] = $enrollments;
        $data['assignment_notice'] = null;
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
        if (!$this->assert_student_is_assigned($student_id)) {
            echo json_encode([]);
            return;
        }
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
        $enrollment = $this->db->where('id', $enrollment_id)->get('enrollments')->row();
        if (!$enrollment || !$this->assert_student_is_assigned($enrollment->student_id)) {
            echo json_encode(['success' => false, 'message' => 'Student not assigned to this registrar.']);
            return;
        }
        $this->db->where('id', $enrollment_id)->delete('enrollments');
        echo json_encode(['success'=>true]);
    }
    public function add_subject(){
        $student_id = $this->input->post('student_id');
        $course_code = $this->input->post('course_code');
        if (!$this->assert_student_is_assigned($student_id)) {
            echo json_encode(['success' => false, 'message' => 'Student not assigned to this registrar.']);
            return;
        }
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
    public function shift_subject(){
        $student_id = $this->input->post('student_id');
        $from_enrollment_id = $this->input->post('from_enrollment_id');
        $to_course_code = $this->input->post('to_course_code');

        if (!$this->assert_student_is_assigned($student_id)) {
            echo json_encode(['success' => false, 'message' => 'Student not assigned to this registrar.']);
            return;
        }

        $from = $this->db->where('id', $from_enrollment_id)->get('enrollments')->row();
        if (!$from || (int)$from->student_id !== (int)$student_id) {
            echo json_encode(['success' => false, 'message' => 'Invalid source subject for shifting.']);
            return;
        }

        $exists = $this->db->get_where('enrollments', [
            'student_id' => $student_id,
            'course_code' => $to_course_code,
            'school_year_id' => $from->school_year_id
        ])->row();
        if ($exists) {
            echo json_encode(['success' => false, 'message' => 'Student already enrolled in target subject.']);
            return;
        }

        $this->db->where('id', $from_enrollment_id)->delete('enrollments');
        $this->db->insert('enrollments', [
            'student_id' => $student_id,
            'course_code' => $to_course_code,
            'school_year_id' => $from->school_year_id,
            'department' => $from->department,
            'has_paid' => $from->has_paid,
            'has_clearance' => $from->has_clearance,
            'is_admission' => $from->is_admission,
            'is_accepted' => $from->is_accepted
        ]);

        echo json_encode(['success' => true, 'message' => 'Subject shifted successfully.']);
    }
    public function available_courses($student_id){
        if (!$this->assert_student_is_assigned($student_id)) {
            echo json_encode([]);
            return;
        }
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