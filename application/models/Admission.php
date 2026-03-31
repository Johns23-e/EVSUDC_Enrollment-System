<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Admission extends CI_Model {
    protected $table = 'admission';
    protected $users_table = 'users';
    protected $fee_table = 'fees';
    public function get_all_admissions() {
        return $this->db->get($this->table)->result_array();
    }
    public function get_admission($id) {
        return $this->db->where('id', $id)
                        ->get($this->table)
                        ->row_array();
    }
    public function process_admission($id, $status, $remarks = null) {
        $data = ['is_approved' => $status, 'remarks' => $remarks];

        // If approved, insert into users table
        if($status == 1) {
            $admission = $this->get_admission($id);
            if($admission) {
                $user_data = [
                    'fullname' => $admission['fullname'],
                    'email' => $admission['email'],
                    'password' => '',
                    'role' => 'STUDENT'
                ];
                $this->db->insert($this->users_table, $user_data);
            }
        }

        $this->db->where('id', $id);
        return $this->db->update($this->table, $data);
    }
    public function get_student(){
        $email = $this->session->userdata('email');

        $this->db->select('users.email, users.role, admission.*'); // correct table name
        $this->db->from('users');
        $this->db->join('admission','admission.email = users.email'); 
        $this->db->where('users.email', $email);

        $student = $this->db->get()->row();

        if(!$student){
            show_error("Student admission record not found for email: $email");
        }

        return $student; // <-- must return the record
    }
    public function get_all_fees() {

        $this->db->select('fees.*');
        $this->db->from('fees');
        $this->db->join('payments','payments.fee_id = fees.fee_id');
        $this->db->join('school_year','school_year.id = payments.school_year_id');

        $this->db->where('school_year.is_started', 1);
        $this->db->where('school_year.is_ended', 0);

        $this->db->order_by('fees.fee_name','ASC');

        return $this->db->get()->result();
    }
    public function get_all_enrollments_grouped() {
        $this->db->select('e.*, s.id as student_id, s.fullname, s.email, s.lrn, s.school_graduated, s.year_graduated, s.course_code, s.department, sy.start_year, sy.end_year, sy.semester, e.has_fhe, e.has_clearance, e.is_admission, e.is_accepted, e.enrollment_datetime, sub.id as subject_id, sub.name as subject_name');
        $this->db->from('enrollments e');
        $this->db->join('students s','s.id=e.student_id');
        $this->db->join('school_year sy','sy.id=e.school_year_id');
        $this->db->join('enrollment_subjects es','es.enrollment_id=e.id','left');
        $this->db->join('subjects sub','sub.id=es.subject_id','left');
        $query = $this->db->get();
        
        $result = [];
        foreach($query->result() as $row){
            $email = $row->email;
            if(!isset($result[$email])){
                $result[$email] = [
                    'student' => $row,
                    'subjects' => []
                ];
            }
            if($row->subject_id){
                $result[$email]['subjects'][] = $row;
            }
        }
        return $result;
    }
    public function get_admissions_per_semester() {
        $this->db->select('
            school_year.id,
            school_year.start_year,
            school_year.end_year,
            school_year.semester,
            COUNT(admission.id) as total_admissions
        ');
        $this->db->from('school_year');
        $this->db->join('admission','admission.school_year_id = school_year.id','left');
        $this->db->group_by('school_year.id');
        $this->db->order_by('school_year.start_year','DESC');

        return $this->db->get()->result();
    }
}