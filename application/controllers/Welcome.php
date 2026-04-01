<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Welcome extends CI_Controller {
	public function __construct() {
        parent::__construct();
        $this->load->model('Users');
		$this->load->library('session');
    }
	public function index() {
		$this->load->view('header');
		$this->load->view('index');
	}
	public function admission() {
		$open_sy = $this->db
			->where('is_started', 1)
			->where('is_ended', 0)
			->get('school_year')
			->row();
		if(!$open_sy){
			$data['last_sy'] = $this->db
				->order_by('id','DESC')
				->limit(1)
				->get('school_year')
				->row();
			$this->load->view('header');
			$this->load->view('admission', $data);
			return;
		}
		$this->load->helper(array('form', 'url'));
		$this->load->library('form_validation');
		$this->form_validation->set_rules('fullname', 'Full Name', 'required');
		$this->form_validation->set_rules('birthdate', 'Birthdate', 'required');
		$this->form_validation->set_rules('contact_number', 'Contact Number', 'required');
		$this->form_validation->set_rules('gender', 'Gender', 'required');
		$this->form_validation->set_rules('email', 'Email', 'required|valid_email');

		if ($this->form_validation->run() == FALSE) {
			$data['open_sy'] = $open_sy;
			$this->load->view('header');
			$this->load->view('admission', $data);
		} else {

			$this->load->library('upload');

			$good_moral_file = NULL;

			if (!empty($_FILES['good_moral']['name'])) {

				$config1['upload_path']   = './uploads/good-moral/';
				$config1['allowed_types'] = 'jpg|jpeg|png|pdf';
				$config1['max_size']      = 2048;

				$this->upload->initialize($config1);

				if ($this->upload->do_upload('good_moral')) {
					$good_moral_file = $this->upload->data('file_name');
				} else {
					$this->session->set_flashdata('error', $this->upload->display_errors());
					redirect('welcome/admission');
				}
			}

			$valid_id_file = NULL;

			if (!empty($_FILES['valid_id']['name'])) {

				$config2['upload_path']   = './uploads/valid-id/';
				$config2['allowed_types'] = 'jpg|jpeg|png|pdf';
				$config2['max_size']      = 2048;

				$this->upload->initialize($config2);

				if ($this->upload->do_upload('valid_id')) {
					$valid_id_file = $this->upload->data('file_name');
				} else {
					$this->session->set_flashdata('error', $this->upload->display_errors());
					redirect('welcome/admission');
				}
			}
			$data = [
				'fullname'            => $this->input->post('fullname'),
				'birthdate'           => $this->input->post('birthdate'),
				'contact_number'      => $this->input->post('contact_number'),
				'gender'              => $this->input->post('gender'),
				'email'               => $this->input->post('email'),
				'address'             => $this->input->post('address'),
				'religion'            => $this->input->post('religion'),
				'indigenous_identity' => $this->input->post('indigenous_identity'),
				'lrn'                 => $this->input->post('lrn'),
				'school_graduated'    => $this->input->post('school_graduated'),
				'year_graduated'      => $this->input->post('year_graduated'),
				'good_moral'          => $good_moral_file,
				'valid_id'            => $valid_id_file,
				'sh_gwa'              => $this->input->post('sh_gwa'),
				'mother_name'         => $this->input->post('mother_name'),
				'father_name'         => $this->input->post('father_name'),
				'school_year_id'      => $open_sy->id,
				'is_approved'         => 3
			];
			$this->Users->insert_admission($data);
			$this->session->set_flashdata('success', 'Admission submitted successfully.');
			redirect('welcome/admission');
		}
	}
	public function admission_status() {
		$this->load->view('header');
		$this->load->view('admission_status');
	}
	public function admission_status_req() {
		$email = trim($this->input->post('email'));
		$admission = $this->Users->check_status_by_email($email);
		$data = ['admission' => $admission];
		if ($data['admission'] && $data['admission']['is_approved'] == 3) {
			$data['questions'] = $this->Users->get_assessment_questions();
		}
		$this->load->view('header');
		$this->load->view('admission_status', $data);
	}
	public function verify_student_id() {
		$email = trim($this->input->post('email'));
		$lrn = trim($this->input->post('lrn'));
		$year_graduated = trim($this->input->post('year_graduated'));
		$admission = $this->Users->check_admission_by_email_lrn_year($email, $lrn, $year_graduated);
		if (!$admission) {
			$this->session->set_flashdata('message', 'Invalid LRN or Year Graduated. Please try again.');
			redirect('welcome/admission_status_req');
			return;
		}
		if (!$admission) {
			$admission = [
				'is_approved' => -1,
				'fullname' => '',
				'email' => ''
			];
		}
		$data = ['admission' => $admission];
		$this->load->view('header');
		$this->load->view('admission_status', $data, ['admission' => $admission]);
	}
	public function submit_assessment() {
		$answers = $this->input->post('answer');
		$admission_id = $this->input->post('admission_id');
		$score = 0;
		foreach ($answers as $question_id => $selected) {
			$question = $this->db
				->where('id', $question_id)
				->get('assessment_questions')
				->row_array();
			$correct = ($selected == $question['answer']) ? 1 : 0;

			if ($correct) {
				$score++;
			}
			$this->db->insert('assessment_scores', [
				'admission_id' => $admission_id,
				'question_id' => $question_id,
				'selected_answer' => $selected,
				'is_correct' => $correct
			]);
		}
		$this->db->where('id', $admission_id);
		$this->db->update('admission', [
			'assessment_score' => $score,
			'assessment_date'  => date('Y-m-d'),
			'is_approved'      => 4
		]);
		$this->session->set_flashdata('message', 'Assessment submitted successfully.');
		redirect('welcome/admission_status');
	}
	public function registerStudent() {
		$fullname   = trim($this->input->post('fullname'));
		$email      = trim($this->input->post('email'));
		$id = strtoupper(trim($this->input->post('id')));
		$role       = 'STUDENT';
		$user = $this->Users->get_by_email($email);
		if ($user) {
			$db_student_no = $this->Users->get_or_generate_student_no($user->id);
			$db_fullname   = preg_replace('/\s+/', '', strtolower($user->fullname));
			$input_fullname = preg_replace('/\s+/', '', strtolower($fullname));

			if ($id !== strtoupper($db_student_no) || $input_fullname != $db_fullname) {
				$this->session->set_flashdata('message', 'Student ID or Full Name does not match our records.');
				redirect('welcome/register');
				return;
			}
			if (!empty($user->password)) {
				$this->session->set_flashdata('message', 'EXISTING ACCOUNT!');
				redirect('welcome/register');
				return;
			}
			$data = [
				'fullname'   => $user->fullname,
				'email'      => $user->email,
				'id' => $db_student_no,
				'role'       => $user->role
			];
			$this->load->view('header');
			$this->load->view('verifyEmail', $data);

		} else {
			$this->session->set_flashdata('message', 'No account found with this email.');
			redirect('welcome/register');
		}
	}
	public function save() {
		$fullname       = $this->input->post('fullname');
		$email          = trim($this->input->post('email')); // trim spaces
		$id     = $this->input->post('id');
		$role           = $this->input->post('role');
		$password       = $this->input->post('password');
		$verifypassword = $this->input->post('verifypassword');

		if ($password != $verifypassword) {
			$this->session->set_flashdata('message', 'Passwords do not match.');
			redirect('welcome/registerStudent'); 
			return;
		}
		$hashedPassword = password_hash($password, PASSWORD_DEFAULT);
		$updated = $this->Users->update_password($email, $hashedPassword);

		if ($updated) {
			echo "<script>alert('Successfully updated.'); </script>";
			redirect('welcome/login');
		} else {
			$this->session->set_flashdata('message', 'Failed to update password.');
			redirect('welcome/registerStudent');
		}
	}
	public function login() {
		if($this->input->post()) {

			$this->load->model('Activity_log_model');

			$email = $this->input->post('email');
			$password = $this->input->post('password');
			$user = $this->Users->login($email, $password);

			// common metadata
			$ip = $this->input->ip_address();
			$agent = $this->input->user_agent();
			if($user){
				$this->session->set_userdata([
					'user_id' => $user->id,
					'username' => $user->fullname,
					'email' => $user->email,
					'role' => $user->role,
					'year' => $user->year
				]);
				$this->Activity_log_model->insert_log([
					'user_id'    => $user->id,
					'action'     => 'LOGIN',
					'module'     => 'AUTH',
					'description'=> 'User logged in successfully',
					'ip_address' => $ip,
					'user_agent' => $agent,
					'payload'    => json_encode(['email' => $email]),
					'status'     => 'SUCCESS'
				]);
				if($this->session->userdata('role') == 'STUDENT'){
					$this->session->set_flashdata('hasLogin','Successfully logged in!');
				}
				switch($user->role){
					case 'STUDENT': redirect('student/dashboard'); break;
					case 'INSTRUCTOR': redirect('instructor/dashboard'); break;
					case 'REGISTRAR': redirect('registrar/dashboard'); break;
					case 'LIBRARIAN': redirect('librarian/dashboard'); break;
					case 'FACULTY': redirect('faculty/dashboard'); break;
					case 'ADMIN': redirect('admin/dashboard'); break;
					case 'CASHIER': redirect('cashier/dashboard'); break;
					case 'SSG': redirect('ssg/dashboard'); break;
					case 'STUDENTORG': redirect('studentorg/dashboard'); break;
					default: redirect('welcome/home');
				}
			} else {
				$this->Activity_log_model->insert_log([
					'user_id'    => null,
					'action'     => 'LOGIN',
					'module'     => 'AUTH',
					'description'=> 'Failed login attempt',
					'ip_address' => $ip,
					'user_agent' => $agent,
					'payload'    => json_encode(['email' => $email]),
					'status'     => 'FAILED'
				]);
				$this->session->set_flashdata('message','Invalid email or password');
				redirect('welcome/home');
			}
		}
		$this->load->view('header');
		$this->load->view('login');
	}
	public function home(){
		$this->load->view('header');
		$this->load->view('index');
	}
	
	public function register(){
		$this->load->view('header');
		$this->load->view('register');
	}
}
