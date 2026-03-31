<?php
class Clearance_model extends CI_Model {
    public function get_student_clearance($student_id) {
        $this->db->select('
            enrollments.id as enrollment_id,
            enrollments.course_code,
            course.description,
            course.unit,
            school_year.id as sy_id,
            school_year.start_year,
            school_year.end_year,
            school_year.semester,
            clearance.id as clearance_id,
            clearance.type,
            clearance.has_signed,
            clearance.signaturee_id,
            users.fullname as signed_by
        ');

        $this->db->from('enrollments');

        $this->db->join('course','course.code = enrollments.course_code');
        $this->db->join('school_year','school_year.id = enrollments.school_year_id');

        $this->db->join('clearance','clearance.enrollment_id = enrollments.id','left');

        $this->db->join('users','users.id = clearance.signaturee_id','left');

        $this->db->where('enrollments.student_id',$student_id);
        $this->db->where('enrollments.is_accepted',1);

        $this->db->order_by('school_year.start_year','ASC');

        return $this->db->get()->result();
    }
    public function sign_clearance($clearance_id,$user_id) {
        $this->db->where('id',$clearance_id);
        $this->db->update('clearance',[
            'has_signed'=>1,
            'signaturee_id'=>$user_id,
            'signed_at'=>date('Y-m-d H:i:s')
        ]);
    }
    public function create_office_clearance($enrollment_id){
        $types = [
            'LIBRARIAN',
            'FACULTY',
            'REGISTRAR',
            'SSG',
            'STUDENTORG',
            'CASHIER'
        ];

        foreach($types as $t)
        {
            $this->db->insert('clearance',[
                'enrollment_id'=>$enrollment_id,
                'type'=>$t,
                'has_signed'=>0
            ]);
        }
    }
}