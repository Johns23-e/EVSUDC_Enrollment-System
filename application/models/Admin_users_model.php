<?php
class Admin_users_model extends CI_Model {
    public function get_all_users() {
        return $this->db->get('users')->result();
    }
    public function insert_user($data) {
        return $this->db->insert('users', $data);
    }
    public function delete_user($id) {
        return $this->db->delete('users', ['id' => $id]);
    }
    public function get_all_admissions() {
        return $this->db->get('admission')->result();
    }
    public function get_all_courses() {
        return $this->db->get('course')->result();
    }
    public function get_course($code) {
        return $this->db->get_where('course', ['code' => $code])->row();
    }
    public function insert_course($data) {
        return $this->db->insert('course', $data);
    }
    public function update_course($code, $data) {
        return $this->db->update('course', $data, ['code' => $code]);
    }
    public function delete_course($code) {
        return $this->db->delete('course', ['code' => $code]);
    }
    public function get_all_enrollments() {
        return $this->db->get('enrollments')->result();
    }
    public function get_enrollment($id) {
        return $this->db->get_where('enrollments', ['id' => $id])->row();
    }
    public function insert_enrollment($data) {
        return $this->db->insert('enrollments', $data);
    }
    public function update_enrollment($id, $data) {
        return $this->db->update('enrollments', $data, ['id' => $id]);
    }
    public function delete_enrollment($id) {
        return $this->db->delete('enrollments', ['id' => $id]);
    }
    public function get_students() {
        return $this->db->get_where('users', ['role' => 'STUDENT'])->result();
    }
    public function get_school_years() {
        return $this->db->get('school_year')->result();
    }
    public function get_student_payments() {
        $this->db->select('payments.*, users.fullname, fees.fee_name, school_year.start_year, school_year.end_year, school_year.semester');
        $this->db->from('payments');
        $this->db->join('users', 'users.id = payments.user_id');
        $this->db->join('fees', 'fees.fee_id = payments.fee_id');
        $this->db->join('school_year', 'school_year.id = payments.school_year_id', 'left');
        $this->db->where('users.role', 'STUDENT');
        return $this->db->get()->result();
    }
    public function get_instructor_assignments() {
        $this->db->select('
            instructor_assignment.*,
            users.fullname,
            course.description,
            school_year.start_year,
            school_year.end_year,
            school_year.semester
        ');
        $this->db->from('instructor_assignment');
        $this->db->join('users', 'users.id = instructor_assignment.user_id');
        $this->db->join('course', 'course.code = instructor_assignment.course_code');
        $this->db->join('school_year', 'school_year.id = instructor_assignment.school_year_id');
        return $this->db->get()->result();
    }
    public function get_all_notifications() {
        $this->db->select('notifications.*, users.fullname');
        $this->db->from('notifications');
        $this->db->join('users', 'users.id = notifications.student_id');
        $this->db->order_by('notifications.id', 'DESC');
        return $this->db->get()->result();
    }
    public function insert_notification($data) {
        return $this->db->insert('notifications', $data);
    }
    public function delete_notification($id) {
        return $this->db->delete('notifications', ['id' => $id]);
    }
    public function mark_as_read($id) {
        return $this->db->update('notifications', ['is_read' => 1], ['id' => $id]);
    }
    public function get_users_by_role($role) {
        return $this->db->get_where('users', ['role' => $role])->result();
    }
    public function get_student($id) {
        return $this->db->get_where('users', ['id' => $id])->row(); // object
    }
    public function get_current_fhe($student_id) {
        return $this->db->get_where('fhe_submissions', [
            'user_id' => $student_id,
            'status' => 'PENDING'
        ])->row();
    }
    public function get_previous_fhe($student_id) {
        $this->db->where('user_id', $student_id);
        $this->db->where('status !=', 'PENDING');
        $this->db->order_by('school_year_id', 'DESC');

        return $this->db->get('fhe_submissions')->result();
    }
    public function get_total_fhe_amount($student_id, $school_year_id) {
        $this->db->select_sum('amount_paid');
        $this->db->from('payments');
        $this->db->where([
            'user_id' => $student_id,
            'school_year_id' => $school_year_id,
            'payment_method' => 'FHE',
            'payment_status' => 'PAID'
        ]);

        $query = $this->db->get()->row();
        return $query->amount_paid ?? 0;
    }
}