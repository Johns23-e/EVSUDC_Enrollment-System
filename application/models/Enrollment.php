<?php
class Enrollment extends CI_Model {
    public function get_all_enrollments()
    {
        $this->db->select('
            enrollments.*,
            users.fullname,
            users.email,
            admission.lrn,
            admission.school_graduated,
            admission.year_graduated,
            school_year.start_year,
            school_year.end_year,
            school_year.semester
        ');
        $this->db->from('enrollments');
        $this->db->join('users','users.id = enrollments.student_id');
        $this->db->join('admission','admission.email = users.email','left');
        $this->db->join('school_year','school_year.id = enrollments.school_year_id');
        return $this->db->get()->result();
    }

}