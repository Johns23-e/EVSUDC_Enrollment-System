<?php
defined('BASEPATH') OR exit('No direct script access allowed');
require_once(APPPATH.'third_party/tcpdf/tcpdf.php');
class Student extends CI_Controller {
    public function __construct() {
        parent::__construct();
        $this->load->model('Users');
        $this->load->model('Admission');
        $this->load->model('Grade_model');
        $this->load->model('Activity_log_model');
		$this->load->library('session');
    }
    public function dashboard(){
        $this->load->view('student/header');
        $this->load->view('student/dashboard');
    }
    public function logout() {
        $this->session->unset_userdata('user_id');
        $this->session->unset_userdata('username');
        $this->session->unset_userdata('email');
        $this->session->unset_userdata('role');
        $this->session->set_flashdata("error", 'Successfully logged out.');
        redirect('welcome/login');
    }
    public function settings(){
        $user_id = $this->session->userdata('user_id');
        $data['user'] = $this->Users->get_user($user_id);
        $this->load->view('student/header');
        $this->load->view('student/settings', $data);
    }
    public function courses() {
        $student_id = $this->session->userdata('user_id');
        $this->db->where('is_started',1);
        $this->db->where('is_ended',0);
        $school_year = $this->db->get('school_year')->row();
        if(!$school_year){
            echo "<script>
                alert('School year has ended. To view your grade, go to Grades section. Thank you!');
                window.location.href='dashboard';
            </script>";
            return;
        }
        $current_sy = $school_year->id;
        $this->db->select('
            enrollments.course_code,
            course.description,
            course.unit,
            ia.day,
            ia.time_start,
            ia.time_end,
            u.fullname as instructor_name
        ');
        $this->db->from('enrollments');
        $this->db->join('course','course.code = enrollments.course_code');
        $this->db->join('instructor_assignment ia','ia.course_code = course.code AND ia.school_year_id='.$current_sy,'left');
        $this->db->join('users u','u.id = ia.user_id','left');

        $this->db->where('enrollments.student_id',$student_id);
        $this->db->where('enrollments.school_year_id',$current_sy);
        $this->db->where('enrollments.is_accepted',1);

        $data['selected'] = $this->db->get()->result();
        $this->db->select('
            enrollments.course_code,
            course.description,
            course.unit
        ');
        $this->db->from('enrollments');
        $this->db->join('course','course.code = enrollments.course_code');
        $this->db->where('enrollments.student_id',$student_id);
        $this->db->where('enrollments.school_year_id',$current_sy);
        $this->db->where('enrollments.is_accepted',0);
        $data['preselected'] = $this->db->get()->result();
        $this->load->view('Student/header');
        $this->load->view('Student/courses',$data);
    }
    public function add_temp_course($course_code) {
        $temp = $this->session->userdata('temp_courses') ?? [];

        if (!in_array($course_code, $temp)) {
            $temp[] = $course_code;
            $this->session->set_userdata('temp_courses', $temp);
        }

        redirect('student/courses');
    }
    public function remove_temp_course($course_code) {
        $temp = $this->session->userdata('temp_courses') ?? [];
        if (($key = array_search($course_code, $temp)) !== false) {
            unset($temp[$key]);
            $temp = array_values($temp); // reindex
            $this->session->set_userdata('temp_courses', $temp);
        }

        redirect('student/courses');
    }
    public function submit_courses() {
        $student_id = $this->session->userdata('user_id');
        $temp = $this->session->userdata('temp_courses') ?? [];

        foreach ($temp as $course_code) {
            $data = [
                'student_id'     => $student_id,
                'course_code'    => $course_code,
                'school_year_id' => 1
            ];
            $this->db->insert('enrollments', $data);
        }

        // Clear temporary courses
        $this->session->unset_userdata('temp_courses');

        redirect('student/courses');
    }
    public function remove_course($id) {
        $this->db->where('id', $id);
        $this->db->delete('enrollments');
        redirect('student/courses');
    }
    public function handbook(){
        $this->load->view('student/header');
        $this->load->view('student/handbook');
    }
    public function preselect() {

        $this->load->model('Activity_log_model');

        $student_id = $this->session->userdata('user_id');
        $student_year = $this->session->userdata('year');

        $school_year = $this->db->get_where('school_year', [
            'is_started' => 1,
            'is_ended' => 0
        ])->row();

        if (!$school_year) {

            // ❌ FAILED LOG
            $this->Activity_log_model->insert_log([
                'user_id'    => $student_id,
                'action'     => 'VIEW_PRESELECT',
                'module'     => 'ENROLLMENT',
                'description'=> 'Attempted to access preselect without active school year',
                'ip_address' => $this->input->ip_address(),
                'user_agent' => $this->input->user_agent(),
                'payload'    => null,
                'status'     => 'FAILED'
            ]);

            echo "<script>alert('No active school year.');</script>";
            redirect('student/dashboard');
            return;
        }

        $school_year_id = $school_year->id;

        $all_courses = $this->db->get_where('course', [
            'year_level' => $student_year
        ])->result();

        $this->db->select('enrollments.course_code, course.year_level');
        $this->db->join('course', 'course.code = enrollments.course_code', 'left');
        $this->db->where('enrollments.student_id', $student_id);
        $this->db->where('enrollments.school_year_id', $school_year_id);
        $existing_enrollments = $this->db->get('enrollments')->result_array();

        $existing_codes = array_column($existing_enrollments, 'course_code');

        $available_courses = array_filter($all_courses, function($course) use ($existing_codes) {
            return !in_array($course->code, $existing_codes);
        });

        $temp_preselect = $this->session->userdata('temp_preselect') ?? [];

        // ✅ SUCCESS LOG
        $this->Activity_log_model->insert_log([
            'user_id'    => $student_id,
            'action'     => 'VIEW_PRESELECT',
            'module'     => 'ENROLLMENT',
            'description'=> 'Viewed preselect page',
            'ip_address' => $this->input->ip_address(),
            'user_agent' => $this->input->user_agent(),
            'payload'    => json_encode([
                'school_year_id' => $school_year_id,
                'year_level'     => $student_year
            ]),
            'status'     => 'SUCCESS'
        ]);

        $data = [
            'student_id' => $student_id,
            'all_courses' => $all_courses,
            'available_courses' => $available_courses,
            'temp_preselect' => $temp_preselect,
            'school_year' => $school_year
        ];

        $this->load->view('Student/header');
        $this->load->view('Student/preselect', $data);
    }
    public function fhe_submit(){
        $user_id = $this->session->userdata('user_id');
        $school_year = $this->db->get_where('school_year', [
            'is_started' => 1,
            'is_ended' => 0
        ])->row();
        if (!$school_year) {
            $data['error'] = "No active school year.";
            $this->load->view('student/header');
            $this->load->view('student/fhe_submit', $data);
            return;
        }
        $submission = $this->db->get_where('fhe_submissions', [
            'user_id' => $user_id,
            'school_year_id' => $school_year->id
        ])->row();
        $data['submission'] = $submission;
        $data['school_year'] = $school_year;
        $this->load->view('student/header');
        $this->load->view('student/fhe_submit', $data);
    }
    public function upload() {
        $user_id = $this->session->userdata('user_id');
        $ip = $this->input->ip_address();
        $agent = $this->input->user_agent();
        $school_year = $this->db->get_where('school_year', [
            'is_started' => 1,
            'is_ended' => 0
        ])->row();
        if (!$school_year) {
            $this->Activity_log_model->insert_log([
                'user_id'    => $user_id,
                'action'     => 'UPLOAD_FHE',
                'module'     => 'FHE',
                'description'=> 'No active school year during FHE upload',
                'ip_address' => $ip,
                'user_agent' => $agent,
                'payload'    => null,
                'status'     => 'FAILED'
            ]);
            redirect('student/fhe_submit');
            return;
        }
        $student_sig = $this->input->post('student_signature');
        $guardian_sig = $this->input->post('guardian_signature');
        $folder = FCPATH.'uploads/fhe/signatures/';
        if(!is_dir($folder)){
            mkdir($folder,0777,true);
        }
        function save_sig($data,$path){
            $data = str_replace('data:image/png;base64,','',$data);
            $data = base64_decode($data);
            file_put_contents($path,$data);
        }
        $student_path = 'uploads/fhe/signatures/student_'.$user_id.'_'.time().'.png';
        $guardian_path = 'uploads/fhe/signatures/guardian_'.$user_id.'_'.time().'.png';
        save_sig($student_sig,FCPATH.$student_path);
        save_sig($guardian_sig,FCPATH.$guardian_path);
        $config['upload_path'] = './uploads/fhe/';
        $config['allowed_types'] = 'pdf';
        $this->load->library('upload',$config);
        if(!$this->upload->do_upload('fhe_file')){
            $this->Activity_log_model->insert_log([
                'user_id'    => $user_id,
                'action'     => 'UPLOAD_FHE',
                'module'     => 'FHE',
                'description'=> 'FHE file upload failed',
                'ip_address' => $ip,
                'user_agent' => $agent,
                'payload'    => json_encode([
                    'error' => strip_tags($this->upload->display_errors())
                ]),
                'status'     => 'FAILED'
            ]);
            echo $this->upload->display_errors();
            return;
        }
        $file = $this->upload->data();
        $data = [
            'user_id'=>$user_id,
            'school_year_id'=>$school_year->id,
            'file_path'=>'uploads/fhe/'.$file['file_name'],
            'signature_path'=>$student_path,
            'guardian_signature'=>$guardian_path,
            'type'=>'INVOLUNTARY',
            'amount'=>NULL,
            'guardian_name'=>'',
            'relationship'=>'',
            'status'=>'PENDING'
        ];
        $this->db->insert('fhe_submissions',$data);
        $this->Activity_log_model->insert_log([
            'user_id'    => $user_id,
            'action'     => 'UPLOAD_FHE',
            'module'     => 'FHE',
            'description'=> 'FHE submitted successfully',
            'ip_address' => $ip,
            'user_agent' => $agent,
            'payload'    => json_encode([
                'file' => $file['file_name'],
                'school_year_id' => $school_year->id
            ]),
            'status'     => 'SUCCESS'
        ]);
        $this->session->set_flashdata('success','FHE submitted successfully.');
        redirect('student/fhe_submit');
    }
    public function download_fhe_pdf($id){
        $submission = $this->db->get_where('fhe_submissions',['id'=>$id])->row();
        if(!$submission) show_404();

        $student = $this->db->get_where('users',['id'=>$submission->user_id])->row();
        if(!$student) show_404();

        $school_year = $this->db->get_where('school_year',['id'=>$submission->school_year_id])->row();

        require_once(APPPATH.'third_party/tcpdf/tcpdf.php');
        $pdf = new TCPDF('P','mm','A4',true,'UTF-8',false);
        $pdf->SetCreator('FHE System');
        $pdf->SetAuthor('EVSU');
        $pdf->SetTitle('Free Higher Education Certificate');
        $pdf->SetMargins(20,20,20);
        $pdf->AddPage();

        // Header
        $pdf->SetFont('helvetica','B',16);
        $pdf->Cell(0,10,'FREE HIGHER EDUCATION CERTIFICATE',0,1,'C');
        $pdf->Ln(5);
        $pdf->SetFont('helvetica','',12);
        $pdf->MultiCell(0,6,"PERSONAL INFORMATION:
            Name: {$student->fullname}
            Email: {$student->email}
            Year Level: {$student->year}",0,'L');
        $amount = $submission->amount ?? '';
        $guardian = $submission->guardian_name ?? '';
        $relationship = $submission->relationship ?? '';
        $type = $submission->type ?? 'INVOLUNTARY';
        $pdf->Ln(5);
        $semester = '2nd Sem';
        $sy_text = $school_year ? $school_year->start_year.'-'.$school_year->end_year : '';

        $pdf->MultiCell(0,6,"I certify that the above information is true and correct for purposes of availing the Free Higher Education Program.
            I am ".($type=='VOLUNTARY'?'voluntarily ':'')."contributing an amount of (PhP $amount) for the academic period $semester / $sy_text.",0,'L');
        $pdf->Ln(10);
        $pdf->MultiCell(0,6,"Conforme:
            {$student->fullname} ___________________
            Date Signed: ".date('F d, Y')."
            $guardian ___________________
            Date Signed: ".date('F d, Y'),0,'L');
        if($submission->signature_path && file_exists(FCPATH.$submission->signature_path)){
            $pdf->Image(FCPATH.$submission->signature_path, 40, $pdf->GetY()-20, 50, 20);
        }
        if($submission->guardian_signature && file_exists(FCPATH.$submission->guardian_signature)){
            $pdf->Image(FCPATH.$submission->guardian_signature, 120, $pdf->GetY()-20, 50, 20);
        }
        $pdf->Ln(25);
        $pdf->MultiCell(0,6,"Subscribed and sworn to before me this ______ day of _____________.
            ID No.: _________
            Issued by: _______
            Issued at: ________
            ARNOLD M. BRIT
            Administering Officer",0,'L');
        $pdf->Ln(10);
        $pdf->MultiCell(0,6,"ACKNOWLEDGMENT
            This is to acknowledge receipt of the Free Higher Education and Voluntary Contribution Form of {$student->fullname}, Year {$student->year}.
            JESTONY LOWAR
            Registrar
            Date Signed: __________________",0,'L');
        $pdf->Ln(10);
        $pdf->MultiCell(0,6,"Downloaded by: {$student->fullname}
            Downloaded at: ".date('Y-m-d H:i:s')."
            Powered by TCPDF (www.tcpdf.org)",0,'L');
        $pdf->Output('FHE_'.$student->fullname.'.pdf','D');
    }
    public function save_signatures(){
        $id=$this->input->post('id');
        $student=$this->input->post('student_signature');
        $guardian=$this->input->post('guardian_signature');
        $folder=FCPATH.'uploads/fhe/signatures/';
        if(!is_dir($folder)){
            mkdir($folder,0777,true);
        }
        function save_sig($data,$path){
            $data=str_replace('data:image/png;base64,','',$data);
            $data=base64_decode($data);
            file_put_contents($path,$data);
        }
        $student_path='uploads/fhe/signatures/student_'.$id.'.png';
        $guardian_path='uploads/fhe/signatures/guardian_'.$id.'.png';
        save_sig($student,FCPATH.$student_path);
        save_sig($guardian,FCPATH.$guardian_path);
        $this->db->where('id',$id);
        $this->db->update('fhe_submissions',[
            'signature_path'=>$student_path,
            'guardian_signature'=>$guardian_path
        ]);
    }
    public function update_fhe(){
        $user_id = $this->session->userdata('user_id');
        $ip = $this->input->ip_address();
        $agent = $this->input->user_agent();
        $id = $this->input->post('id');
        $data = [
            'type' => $this->input->post('type'),
            'amount' => $this->input->post('amount'),
            'guardian_name' => $this->input->post('guardian_name'),
            'relationship' => $this->input->post('relationship')
        ];
        $folder = FCPATH.'uploads/fhe/signatures/';
        if(!is_dir($folder)){
            mkdir($folder, 0777, true);
        }
        function save_sig($data, $path){
            $data = str_replace('data:image/png;base64,','',$data);
            $data = base64_decode($data);
            file_put_contents($path, $data);
        }
        if($this->input->post('student_signature')){
            $student_path = 'uploads/fhe/signatures/student_'.$id.'.png';
            save_sig($this->input->post('student_signature'), FCPATH.$student_path);
            $data['signature_path'] = $student_path;
        }
        if($this->input->post('guardian_signature')){
            $guardian_path = 'uploads/fhe/signatures/guardian_'.$id.'.png';
            save_sig($this->input->post('guardian_signature'), FCPATH.$guardian_path);
            $data['guardian_signature'] = $guardian_path;
        }
        $this->db->where('id',$id);
        $this->db->update('fhe_submissions',$data);
        $this->Activity_log_model->insert_log([
            'user_id'    => $user_id,
            'action'     => 'UPDATE_FHE',
            'module'     => 'FHE',
            'description'=> 'FHE submission updated',
            'ip_address' => $ip,
            'user_agent' => $agent,
            'payload'    => json_encode([
                'fhe_id' => $id,
                'type' => $data['type'],
                'amount' => $data['amount']
            ]),
            'status'     => 'SUCCESS'
        ]);
        $this->session->set_flashdata('success','FHE updated successfully.');
        redirect('student/fhe_submit');
    }
    public function add_temp_subject(){
        $course_code = $this->input->post('course_code');
        $description = $this->input->post('description');
        $unit = $this->input->post('unit');
        $temp = $this->session->userdata('temp_subjects') ?? [];
        $temp[$course_code] = [
            'course_code' => $course_code,
            'description' => $description,
            'unit' => $unit
        ];
        $this->session->set_userdata('temp_subjects', $temp);
        redirect('student/preselect');
    }
    public function submit_preselected() {
        $this->load->model('Activity_log_model');
        $student_id = $this->session->userdata('user_id');
        $ip = $this->input->ip_address();
        $agent = $this->input->user_agent();
        $school_year = $this->db->get_where('school_year', [
            'is_started' => 1,
            'is_ended' => 0
        ])->row();
        if (!$school_year) {
            $this->Activity_log_model->insert_log([
                'user_id'    => $student_id,
                'action'     => 'SUBMIT_PRESELECT',
                'module'     => 'ENROLLMENT',
                'description'=> 'No active school year during preselection',
                'ip_address' => $ip,
                'user_agent' => $agent,
                'payload'    => null,
                'status'     => 'FAILED'
            ]);

            $this->session->set_flashdata('error', 'No active school year. Cannot preselect subjects.');
            redirect('student/preselect');
        }

        $course_codes = $this->input->post('course_codes');

        if (empty($course_codes)) {
            $this->Activity_log_model->insert_log([
                'user_id'    => $student_id,
                'action'     => 'SUBMIT_PRESELECT',
                'module'     => 'ENROLLMENT',
                'description'=> 'No subjects selected for preselection',
                'ip_address' => $ip,
                'user_agent' => $agent,
                'payload'    => null,
                'status'     => 'FAILED'
            ]);
            $this->session->set_flashdata('error', 'No subjects selected to preselect.');
            redirect('student/preselect');
        }
        $insert_data = [];
        $skipped = [];
        foreach ($course_codes as $code) {
            $exists = $this->db->get_where('enrollments', [
                'student_id' => $student_id,
                'course_code' => $code,
                'school_year_id' => $school_year->id
            ])->row();
            if (!$exists) {
                $insert_data[] = [
                    'student_id' => $student_id,
                    'course_code' => $code,
                    'school_year_id' => $school_year->id,
                    'is_accepted' => 0,
                    'created_at' => date('Y-m-d H:i:s'),
                    'updated_at' => date('Y-m-d H:i:s')
                ];
            } else {
                $skipped[] = $code;
            }
        }
        if (!empty($insert_data)) {
            $this->db->insert_batch('enrollments', $insert_data);
            $this->Activity_log_model->insert_log([
                'user_id'    => $student_id,
                'action'     => 'SUBMIT_PRESELECT',
                'module'     => 'ENROLLMENT',
                'description'=> 'Preselected subjects successfully',
                'ip_address' => $ip,
                'user_agent' => $agent,
                'payload'    => json_encode([
                    'inserted' => array_column($insert_data, 'course_code'),
                    'skipped'  => $skipped,
                    'school_year_id' => $school_year->id
                ]),
                'status'     => 'SUCCESS'
            ]);

            $this->session->set_flashdata('success', 'Subjects successfully preselected.');
        } else {
            $this->Activity_log_model->insert_log([
                'user_id'    => $student_id,
                'action'     => 'SUBMIT_PRESELECT',
                'module'     => 'ENROLLMENT',
                'description'=> 'All selected subjects already enrolled',
                'ip_address' => $ip,
                'user_agent' => $agent,
                'payload'    => json_encode([
                    'attempted' => $course_codes
                ]),
                'status'     => 'FAILED'
            ]);
            $this->session->set_flashdata('error', 'Selected subjects are already enrolled.');
        }

        redirect('student/preselect');
    }
    public function fhe(){
        $user_id = $this->session->userdata('user_id');
        $this->db->where('is_started', 1);
        $this->db->where('is_ended', 0);
        $school_year = $this->db->get('school_year')->row();
        if($school_year){
            $this->db->where('user_id', $user_id);
            $this->db->where('school_year_id', $school_year->id);
            $existing = $this->db->get('fhe_submissions')->row();

            if($existing){
                echo"<script>
                    alert('You have an existing FHE for this school year.');
                    window.location.href='fhe_submit';
                </script>";
            }

            $data['school_year_text'] = $school_year->start_year . '-' . $school_year->end_year;
            $data['semester'] = $school_year->semester;
            $data['school_year'] = $school_year;

        } else {
            $data['school_year_text'] = '';
            $data['semester'] = '';
            $data['school_year'] = null;
        }

        $this->load->view('student/header');
        $this->load->view('student/fhe', $data);
    }
    public function generate() {
        $user_id = $this->session->userdata('user_id');
        $ip = $this->input->ip_address();
        $agent = $this->input->user_agent();
        $this->db->where('is_started', 1);
        $this->db->where('is_ended', 0);
        $school_year = $this->db->get('school_year')->row();
        if(!$school_year){
            $this->Activity_log_model->insert_log([
                'user_id'    => $user_id,
                'action'     => 'GENERATE_FHE',
                'module'     => 'FHE',
                'description'=> 'No active school year during FHE generation',
                'ip_address' => $ip,
                'user_agent' => $agent,
                'payload'    => null,
                'status'     => 'FAILED'
            ]);
            redirect('student/dashboard');
            return;
        }
        $voluntary = $this->input->post('voluntary');
        if($voluntary == 'yes'){
            $type = 'VOLUNTARY';
            $amount = $this->input->post('amount_number');
        } else {
            $type = 'INVOLUNTARY';
            $amount = NULL;
        }
        $guardian_name = $this->input->post('guardian_name');
        $relationship = $this->input->post('relationship');
        $data = array(
            'user_id' => $user_id,
            'school_year_id' => $school_year->id,
            'file_path' => '',
            'signature_path' => NULL,
            'guardian_signature' => NULL,
            'type' => $type,
            'amount' => $amount,
            'guardian_name' => $guardian_name,
            'relationship' => $relationship,
            'status' => 'PENDING'
        );
        $this->db->insert('fhe_submissions', $data);
        $this->Activity_log_model->insert_log([
            'user_id'    => $user_id,
            'action'     => 'GENERATE_FHE',
            'module'     => 'FHE',
            'description'=> 'FHE form generated',
            'ip_address' => $ip,
            'user_agent' => $agent,
            'payload'    => json_encode([
                'type' => $type,
                'amount' => $amount,
                'school_year_id' => $school_year->id
            ]),
            'status'     => 'SUCCESS'
        ]);
        echo "<script>alert('Proceed now to take your signature.');</script>";
        redirect('student/fhe_submit');
    }
    public function ledger(){
        $user_id = $this->session->userdata('user_id');
        $ip = $this->input->ip_address();
        $agent = $this->input->user_agent();
        $data['fees'] = $this->Admission->get_all_fees();
        $this->Activity_log_model->insert_log([
            'user_id'    => $user_id,
            'action'     => 'VIEW_LEDGER',
            'module'     => 'LEDGER',
            'description'=> 'Viewed ledger page',
            'ip_address' => $ip,
            'user_agent' => $agent,
            'payload'    => null,
            'status'     => 'SUCCESS'
        ]);
        $this->load->view('student/header');
        $this->load->view('student/ledger',$data);
    }
    public function help(){
        $this->load->view('student/header');
        $this->load->view('student/help');
    }
    public function update_profile() {
        $user_id = $this->session->userdata('user_id');

        $this->form_validation->set_rules('fullname', 'Full Name', 'required');
        $this->form_validation->set_rules('email', 'Email', 'required|valid_email');

        if ($this->form_validation->run() == FALSE) {
            $this->index();
        } else {
            $update_data = [
                'fullname' => $this->input->post('fullname', TRUE),
                'email' => $this->input->post('email', TRUE),
                'year' => $this->input->post('year', TRUE),
                'password' => $this->input->post('password') ? password_hash($this->input->post('password'), PASSWORD_DEFAULT) : $this->Users->get_user($user_id)->password
            ];

            // Profile picture upload
            if (!empty($_FILES['profile_pic']['name'])) {
                $config['upload_path'] = './uploads/profile_pics/';
                $config['allowed_types'] = 'jpg|jpeg|png|gif';
                $config['max_size'] = 2048;
                $config['file_name'] = 'user_'.$user_id.'_'.time();

                $this->load->library('upload', $config);

                if ($this->upload->do_upload('profile_pic')) {
                    $upload_data = $this->upload->data();
                    $update_data['profile_pic'] = $upload_data['file_name'];
                } else {
                    $this->session->set_flashdata('error', $this->upload->display_errors());
                    redirect('settings');
                }
            }

            $this->Users->update_user($user_id, $update_data);
            $this->session->set_flashdata('success', 'Profile updated successfully.');
            $this->session->set_userdata('year', $this->input->post('year', TRUE));
            redirect('student/settings');
        }
    }
    public function clearance() {
        $student_id = $this->session->userdata('user_id');
        $this->load->model('Clearance_model');
        $data['clearance'] = $this->Clearance_model->get_student_clearance($student_id);
        $this->load->view('student/header');
        $this->load->view('student/clearance',$data);
    }
    public function grades(){

        $student_id = $this->session->userdata('user_id');

        $data['grades'] = $this->Grade_model->get_student_grades($student_id);

        $this->load->view('student/header');
        $this->load->view('student/grades',$data);

    }
    public function download_pdf() {
        $this->load->library('pdf');
        $user_id = $this->session->userdata('user_id');
        $grades = $this->Grade_model->get_grades($user_id);
        if (empty($grades)) {
            show_error('No grades found.');
            return;
        }
        $grouped = [];
        foreach ($grades as $g) {
            $key = $g->start_year . '-' . $g->end_year . ' (' . $g->semester . ')';
            $grouped[$key][] = $g;
        }
        $downloaded_on = date('Y-m-d H:i:s');
        $downloaded_from = $this->input->user_agent();
        $ip_address = $this->input->ip_address();
        $html = '
            <h2>My Grades</h2>
            <p><strong>Downloaded On:</strong> ' . $downloaded_on . '</p>
            <p><strong>Downloaded From:</strong> ' . $downloaded_from . '</p>
            <p><strong>IP Address:</strong> ' . $ip_address . '</p>

            <br>
        ';
        foreach ($grouped as $sy => $subjects) {
            $html .= '<h3>School Year: ' . $sy . '</h3>';
            $html .= '<table border="1" cellpadding="5">
                        <tr>
                            <th>Code</th>
                            <th>Description</th>
                            <th>Unit</th>
                            <th>Grade</th>
                            <th>Remarks</th>
                        </tr>';
            foreach ($subjects as $s) {
                $html .= '<tr>
                            <td>' . $s->course_code . '</td>
                            <td>' . $s->description . '</td>
                            <td>' . $s->unit . '</td>
                            <td>' . ($s->gwa ?? '') . '</td>
                            <td>' . ($s->remarks ?? '') . '</td>
                        </tr>';
            }
            $html .= '</table><br><br>';
        }
        ob_clean();
        $pdf = new TCPDF();
        $pdf->AddPage();
        $pdf->writeHTML($html);
        $log_data = [
            'user_id'     => $user_id,
            'action'      => 'DOWNLOAD_PDF',
            'module'      => 'grades',
            'description' => 'Downloaded grades PDF',
            'ip_address'  => $ip_address,
            'user_agent'  => $downloaded_from,
            'created_at'  => date('Y-m-d H:i:s')
        ];

        $this->Activity_log_model->insert_log($log_data);
        $user_name = $this->session->userdata('username');
        date_default_timezone_set('Asia/Manila');
        $user_name = strtolower(str_replace(' ', '_', $user_name));
        $user_name = preg_replace('/[^a-z0-9_]/i', '', $user_name);
        $date_time = date('Y-m-d_H-i-s');
        $filename = $user_name . '_' . $date_time . '_grades.pdf';
        $pdf->Output($filename, 'D');
    }
    public function logs(){
         if(!$this->session->userdata('user_id')){
            redirect('welcome/home');
        }
        $this->load->model('Activity_log_model');
        $user_id = $this->session->userdata('user_id');
        $data['logs'] = $this->Activity_log_model->get_logs_by_user($user_id);
        $this->load->view('student/header');
        $this->load->view('student/logs', $data);
    }
}