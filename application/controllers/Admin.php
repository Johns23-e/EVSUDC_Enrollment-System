<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Admin extends CI_Controller {
    public function __construct() {
        parent::__construct();
        $this->load->model('Users');
		$this->load->library('session');
        $this->load->model('Admin_users_model');
        if ($this->session->userdata('role') != 'ADMIN') {
            show_error('Unauthorized');
        }
    }
	public function dashboard() {
        $this->load->view('Admin/header');
        $this->load->view('Admin/dashboard');
    }
    public function logout() {
        $this->session->unset_userdata('user_id');
        $this->session->unset_userdata('username');
        $this->session->unset_userdata('email');
        $this->session->unset_userdata('role');
        $this->session->set_flashdata("error", 'Successfully logged out.');
        redirect('welcome/login');
    }
    public function users() {
        $data['users'] = $this->Admin_users_model->get_all_users();
        $this->load->view('admin/header');
        $this->load->view('admin/users', $data);
    }
    public function create_user() {
        if ($this->input->post()) {

            $data = [
                'fullname' => $this->input->post('fullname'),
                'email'    => $this->input->post('email'),
                'password' => password_hash($this->input->post('password'), PASSWORD_DEFAULT),
                'role'     => $this->input->post('role'),
                'year'     => $this->input->post('year')
            ];

            $this->Admin_users_model->insert_user($data);
            redirect('admin/users');
        }

        $this->load->view('admin/header');
        $this->load->view('admin/create_user');
    }
    public function delete($id) {
        $this->Admin_users_model->delete_user($id);
        redirect('admin/users');
    }
    public function admission_view() {
        $data['admissions'] = $this->Admin_users_model->get_all_admissions();
        $this->load->view('admin/header');
        $this->load->view('admin/admission_view', $data);
    }
    public function course_management() {
        if ($this->input->get('delete')) {
            $this->Admin_users_model->delete_course($this->input->get('delete'));
            redirect('admin/course_management');
        }
        if ($this->input->post()) {
            $data = [
                'code' => $this->input->post('code'),
                'description' => $this->input->post('description'),
                'unit' => $this->input->post('unit'),
                'prerequisite' => $this->input->post('prerequisite') ?: NULL,
                'subject_type' => $this->input->post('subject_type'),
                'year_level' => $this->input->post('year_level')
            ];
            if ($this->input->post('is_edit')) {
                $this->Admin_users_model->update_course($this->input->post('code'), $data);
            } else {
                $this->Admin_users_model->insert_course($data);
            }
            redirect('admin/course_management');
        }
        $data['courses'] = $this->Admin_users_model->get_all_courses();
        if ($this->input->get('edit')) {
            $data['edit_course'] = $this->Admin_users_model->get_course($this->input->get('edit'));
        }
        $this->load->view('admin/header');
        $this->load->view('admin/course_management', $data);
    }
    public function enrollments_management() {
        if ($this->input->get('delete')) {
            $this->Admin_users_model->delete_enrollment($this->input->get('delete'));
            redirect('admin_users/enrollments_management');
        }
        if ($this->input->post()) {
            $data = [
                'student_id' => $this->input->post('student_id'),
                'school_year_id' => $this->input->post('school_year_id'),
                'department' => $this->input->post('department'),
                'has_paid' => $this->input->post('has_paid'),
                'has_clearance' => $this->input->post('has_clearance'),
                'is_admission' => $this->input->post('is_admission'),
                'is_accepted' => $this->input->post('is_accepted'),
                'course_code' => $this->input->post('course_code')
            ];
            if ($this->input->post('is_edit')) {
                $this->Admin_users_model->update_enrollment($this->input->post('id'), $data);
            } else {
                $this->Admin_users_model->insert_enrollment($data);
            }
            redirect('admin_users/enrollments_management');
        }
        $data['enrollments'] = $this->Admin_users_model->get_all_enrollments();
        $data['users'] = $this->Admin_users_model->get_students();
        $data['school_years'] = $this->Admin_users_model->get_school_years();
        $data['courses'] = $this->Admin_users_model->get_all_courses();
        if ($this->input->get('edit')) {
            $data['edit_enrollment'] = $this->Admin_users_model->get_enrollment($this->input->get('edit'));
        }
        $this->load->view('admin/header');
        $this->load->view('admin/enrollments_management', $data);
    }
    public function ledger() {
        $data['payments'] = $this->Admin_users_model->get_student_payments();
        $this->load->view('admin/header');
        $this->load->view('admin/ledger', $data);
    }
    public function instructor_assignment_view() {
        $data['assignments'] = $this->Admin_users_model->get_instructor_assignments();
        $this->load->view('admin/header');
        $this->load->view('admin/instructor_assignment_view', $data);
    }
    public function notifications() {
        if ($this->input->get('delete')) {
            $this->Admin_users_model->delete_notification($this->input->get('delete'));
            redirect('admin/notifications');
        }
        if ($this->input->get('read')) {
            $this->Admin_users_model->mark_as_read($this->input->get('read'));
            redirect('admin/notifications');
        }
        if ($this->input->post()) {
            $role = $this->input->post('role');
            $user_id = $this->input->post('user_id');
            if ($user_id == 'all') {
                $users = $this->Admin_users_model->get_users_by_role($role);
                foreach ($users as $u) {
                    $this->Admin_users_model->insert_notification([
                        'sender' => $this->session->userdata('fullname') ?: 'ADMIN',
                        'student_id' => $u->id,
                        'title' => $this->input->post('title'),
                        'message' => $this->input->post('message'),
                        'type' => $this->input->post('type'),
                        'url' => $this->input->post('url')
                    ]);
                }
            } else {
                $data = [
                    'sender' => $this->session->userdata('fullname') ?: 'ADMIN',
                    'student_id' => $user_id,
                    'title' => $this->input->post('title'),
                    'message' => $this->input->post('message'),
                    'type' => $this->input->post('type'),
                    'url' => $this->input->post('url')
                ];
                $this->Admin_users_model->insert_notification($data);
            }
            redirect('admin/notifications');
        }
        $data['notifications'] = $this->Admin_users_model->get_all_notifications();
        $data['roles'] = ['student', 'instructor', 'admin'];
        $data['users'] = $this->Admin_users_model->get_all_users();
        $this->load->view('admin/header');
        $this->load->view('admin/notifications', $data);
    }
    public function fhe_view() {
        $student_id = $this->input->get('student_id');
        $data['students'] = $this->Admin_users_model->get_students();
        if ($student_id) {
            $data['selected_student'] = $this->Admin_users_model->get_student($student_id);
            $data['current_fhe'] = $this->Admin_users_model->get_current_fhe($student_id);
            $data['current_fhe_amount'] = $this->Admin_users_model->get_total_fhe_amount(
                $student_id,
                $this->get_current_school_year_id()
            );
            $data['previous_fhe'] = $this->Admin_users_model->get_previous_fhe($student_id);
        } else {
            $data['selected_student'] = null;
            $data['current_fhe'] = null;
            $data['previous_fhe'] = [];
        }
        $this->load->view('admin/header');
        $this->load->view('admin/fhe_view', $data);
    }
    private function get_current_school_year_id() {
        $query = $this->db->get_where('school_year', [
            'is_started' => 1,
            'is_ended' => 0
        ])->row();

        return $query ? $query->id : null;
    }
}