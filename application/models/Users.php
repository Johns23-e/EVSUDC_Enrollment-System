<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Users extends CI_Model {
    protected $table = 'admission';
    public function __construct() {
        parent::__construct();
        $this->load->model('Users');
        $this->load->library('form_validation');
        $this->load->library('session');
    }
    public function insert_user($fullname,$email,$id,$role, $realPassword) {
        $data = [
            'fullname' => $fullname,
            'email'    => $email,
            'role'     => $role,
            'id'     => $id,
        ];
        return $this->db->insert('users', $data);
    }
    public function login($email, $password) {
        $this->db->where('email', $email);
        $query = $this->db->get('users');
        if($query->num_rows() == 1) {
            $user = $query->row();
            if(password_verify($password, $user->password)){
                return $user;
            }
        }
        return false;
    }
    public function get_open_school_year() {
        return $this->db
            ->where('is_started', 1)
            ->where('is_ended', 0)
            ->get('school_year')
            ->row();
    }
    public function get_last_school_year() {
        return $this->db
            ->order_by('id', 'DESC')
            ->limit(1)
            ->get('school_year')
            ->row();
    }
    public function get_by_email($email) {
        return $this->db->get_where('users', ['email' => $email])->row();
    }

    /**
     * Ensure public student-id column exists.
     * Internal numeric users.id stays unchanged for foreign keys.
     */
    private function ensure_student_no_column() {
        $column = $this->db
            ->query("SHOW COLUMNS FROM `users` LIKE 'student_no'")
            ->row_array();

        if (!$column) {
            $this->db->query("ALTER TABLE `users` ADD `student_no` VARCHAR(10) NULL AFTER `id`");
            $this->db->query("ALTER TABLE `users` ADD UNIQUE KEY `uk_users_student_no` (`student_no`)");
        }
    }

    private function next_student_sequence($year) {
        $prefix = $year . '-';
        $row = $this->db
            ->select('student_no')
            ->from('users')
            ->like('student_no', $prefix, 'after')
            ->order_by('student_no', 'DESC')
            ->limit(1)
            ->get()
            ->row();

        if (!$row || empty($row->student_no)) {
            return 1;
        }

        $parts = explode('-', $row->student_no);
        $lastSeq = isset($parts[1]) ? (int)$parts[1] : 0;
        return $lastSeq + 1;
    }

    public function get_or_generate_student_no($user_id, $year = null) {
        $this->ensure_student_no_column();

        $user = $this->db->get_where('users', ['id' => $user_id])->row();
        if (!$user) {
            return null;
        }

        if (!empty($user->student_no)) {
            return $user->student_no;
        }

        $year = $year ?: date('Y');
        $seq = $this->next_student_sequence($year);
        $studentNo = sprintf('%04d-%05d', (int)$year, $seq);

        $this->db->where('id', $user_id);
        $this->db->update('users', ['student_no' => $studentNo]);

        return $studentNo;
    }

    public function insert_user_record($data) {
        $this->db->insert('users', $data);
        return $this->db->insert_id();
    }
    public function update_password($email, $hashedPassword) {
        $this->db->where('email', $email);
        $this->db->update('users', ['password' => $hashedPassword]);
        return $this->db->affected_rows() > 0;
    }
    public function insert_admission($data) {
        return $this->db->insert($this->table, $data);
    }
    public function check_status_by_email($email) {
        $email = trim($email);
        $query = $this->db->get_where('admission', ['email' => $email]);

        if ($query->num_rows() > 0) {
            $row = $query->row_array();
            return [
                'id' => $row['id'],
                'is_approved' => (int)$row['is_approved'],
                'fullname'    => $row['fullname'],
                'email'       => $row['email'],
                'lrn'         => $row['lrn'] ?? null,
                'year_graduated' => $row['year_graduated'] ?? null
            ];
        }

        // Not found
        return [
            'is_approved' => -1 // indicates not found
        ];
    }
    public function check_admission_by_email_lrn_year($email, $lrn, $year_graduated) {
        $this->db->where('email', $email);
        $this->db->where('lrn', $lrn);
        $this->db->where('year_graduated', $year_graduated);
        $query = $this->db->get('admission');

        if ($query->num_rows() > 0) {
            $admission = $query->row_array();
            if ($admission['is_approved'] == 1) {
                $user = $this->db->get_where('users', ['email' => $email])->row_array();
                if (!empty($user['id'])) {
                    $admission['student_account'] = $this->get_or_generate_student_no($user['id']);
                } else {
                    $admission['student_account'] = null;
                }
            }
            return $admission;
        }
        return null;
    }
    public function get_assessment_questions() {
        return $this->db->get('assessment_questions')->result_array();
    }
    public function get_user($id) {
        return $this->db->get_where('users', ['id' => $id])->row();
    }
    public function update_user($id, $data) {
        $this->db->where('id', $id);
        $this->db->update('users', $data);
    }
    public function get_students(){
        $this->db->where('role', 'STUDENT');
        return $this->db->get('users')->result();
    }
}