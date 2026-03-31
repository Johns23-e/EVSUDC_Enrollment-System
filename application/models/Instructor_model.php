<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Instructor_model extends CI_Model {

    public $assignment_table = 'instructor_assignment';

    // Get all courses assigned to this instructor
    public function get_assignments($instructor_id) {
        return $this->db->where('user_id', $instructor_id)
                        ->get($this->assignment_table)
                        ->result();
    }

    // Check if instructor is assigned to a course
    public function is_in_charge($instructor_id, $course_code, $school_year_id) {
        $this->db->where('user_id', $instructor_id);
        $this->db->where('course_code', $course_code);
        $this->db->where('school_year_id', $school_year_id);
        return $this->db->get($this->assignment_table)->row() ? true : false;
    }
}