<?php
class Grade_model extends CI_Model {

    public function get_student_grades($student_id){
        $this->db->select('
            enrollments.id as enrollment_id,
            enrollments.course_code,
            course.description,
            course.unit,
            school_year.start_year,
            school_year.end_year,
            school_year.semester,
            grades.gwa,
            grades.remarks
        ');

        $this->db->from('enrollments');

        $this->db->join('course','course.code = enrollments.course_code');
        $this->db->join('school_year','school_year.id = enrollments.school_year_id');
        $this->db->join('grades','grades.enrollment_id = enrollments.id','left');

        $this->db->where('enrollments.student_id', $student_id);
        $this->db->where('enrollments.is_accepted', 1);

        $this->db->order_by('school_year.start_year','ASC');

        return $this->db->get()->result();
    }
    public function get_students_with_subjects() {
        $this->db->select('users.id, users.fullname');
        $this->db->from('users');
        $this->db->join('enrollments','enrollments.student_id = users.id');
        $this->db->where('users.role','STUDENT');
        $this->db->group_by('users.id');
        return $this->db->get()->result();
    }
    public function get_student_subjects($student_id) {
        $this->db->select('
            enrollments.id as enrollment_id,
            enrollments.course_code,
            course.description,
            course.unit,
            grades.gwa,
            grades.remarks
        ');
        $this->db->from('enrollments');
        $this->db->join('course','course.code = enrollments.course_code');
        $this->db->join('grades','grades.enrollment_id = enrollments.id','left');
        $this->db->where('enrollments.student_id',$student_id);
        $this->db->where('enrollments.is_accepted',1);
        return $this->db->get()->result();
    }
    public function save_grade($data) {
        $this->db->where('enrollment_id',$data['enrollment_id']);
        $exists = $this->db->get('grades')->row();
        if($exists){
            $this->db->where('enrollment_id',$data['enrollment_id']);
            $this->db->update('grades',$data);
        }else{
            $this->db->insert('grades',$data);
        }
    }
    public function get_grades($user_id = null)
{
    $this->db->select('
        grades.*,
        grades.course_code,
        grades.gwa,
        grades.remarks,
        course.description,
        course.unit,
        enrollments.school_year_id,
        school_year.start_year,
        school_year.end_year,
        school_year.semester
    ');

    $this->db->from('grades');

    $this->db->join('course', 'course.code = grades.course_code', 'left');
    $this->db->join('enrollments', 'enrollments.id = grades.enrollment_id', 'left');
    $this->db->join('school_year', 'school_year.id = enrollments.school_year_id', 'left');

    if ($user_id !== null) {
        $this->db->where('grades.user_id', $user_id);
    }

    return $this->db->get()->result();
}
}