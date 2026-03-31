<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Cashier extends CI_Controller {
    public function __construct() {
        parent::__construct();
        $this->load->model('Payment_model');
        $this->load->model('Users');
    }
    public function compute_payment() {
        header('Content-Type: application/json');

        $student_id = $this->input->post("student_id");
        $type = $this->input->post("type");

        switch ($type) {
            case "OTHER":
                $this->db->select('fee_id');
                $this->db->where_not_in('fee_type',['TUITION','LAB','COMPUTER']);
                $other_fees = $this->db->get('fees')->result_array();
                $fee_ids = array_column($other_fees, 'fee_id');
                $amount = $this->Payment_model->get_other_fees_total();
                echo json_encode([
                    "amount" => $amount,
                    "fee_ids" => $fee_ids
                ]);
                break;

            case "TUITION":
                $this->db->select('fee_id');
                $this->db->where('fee_type','TUITION');
                $tuition_fee = $this->db->get('fees')->row();
                $fee_ids = $tuition_fee ? [$tuition_fee->fee_id] : [];
                $total = $this->Payment_model->get_tuition_total($student_id);
                echo json_encode([
                    "amount" => $total,
                    "fee_ids" => $fee_ids,
                    "subjects" => $this->Payment_model->get_student_subjects($student_id)
                ]);
                break;

            case "COMPUTER":
                $this->db->select('fee_id, amount, fee_name');
                $this->db->where_in('fee_type',['COMPUTER','LAB']);
                $comlab_fees = $this->db->get('fees')->result_array();

                $fee_ids = array_column($comlab_fees, 'fee_id');
                $total = $this->Payment_model->get_lab_computer_fee($student_id);
                echo json_encode([
                    "amount" => $total,
                    "fee_ids" => $fee_ids,
                    "fees" => $comlab_fees
                ]);
                break;

            case "ALL_FEES":
                $all_fees = $this->db->select('fee_id')->get('fees')->result_array();
                $fee_ids = array_column($all_fees, 'fee_id');

                $other = $this->Payment_model->get_other_fees_total();
                $tuition = $this->Payment_model->get_tuition_total($student_id);
                $comlab = $this->Payment_model->get_lab_computer_fee($student_id);
                $total = $other + $tuition + $comlab;

                echo json_encode([
                    "amount" => $total,
                    "breakdown" => [
                        "other" => $other,
                        "tuition" => $tuition,
                        "comlab" => $comlab
                    ],
                    "fee_ids" => $fee_ids
                ]);
                break;

            default:
                echo json_encode(["amount" => 0]);
        }
    }
    public function get_fees_by_type(){
        $type = $this->input->post('type');
        $this->load->model('Payment_model');
        $fees = $this->Payment_model->get_fees_by_type($type);
        echo json_encode(['fees'=>$fees]);
    }
    public function payments() {
        $data['fees'] = $this->Payment_model->get_all_fees();
        $data['students'] = $this->Users->get_students();
        $this->load->view('cashier/header');
        $this->load->view('cashier/payments', $data);
    }
    public function process_payment(){
        $user_id = $this->input->post('user_id');
        $fee_ids = $this->input->post('fee_ids');
        $payment_method = $this->input->post('payment_method');
        $reference_no = $this->input->post('reference_no');

        if(empty($fee_ids)){
            $this->session->set_flashdata('error','No fees selected.');
            redirect('cashier/payments');
            return;
        }

        $this->db->select('fee_id, amount');
        $this->db->where_in('fee_id', $fee_ids);
        $fees = $this->db->get('fees')->result_array();

        $now = date('Y-m-d H:i:s');
        $active_sy = $this->db
            ->where('is_started', 1)
            ->where('is_ended', 0)
            ->get('school_year')
            ->row();

        if(!$active_sy){
            $this->session->set_flashdata('error','No active school year found.');
            redirect('cashier/payments');
            return;
        }

        $school_year_id = $active_sy->id;
        $payments_data = [];
        foreach($fees as $f){
            $payments_data[] = [
                'fee_id' => $f['fee_id'],
                'user_id' => $user_id,
                'amount_paid' => $f['amount'],
                'school_year_id' => $school_year_id,
                'payment_method' => $payment_method,
                'reference_no' => $reference_no,
                'payment_status' => 'PAID',
                'paid_at' => $now,
                'created_at' => $now,
                'updated_at' => $now
            ];
        }

        if(!empty($payments_data)){
            $this->db->insert_batch('payments', $payments_data);
            $this->session->set_flashdata('success','Payment processed successfully.');
        } else {
            $this->session->set_flashdata('error','Payment failed.');
        }

        redirect('cashier/payments');
    }
    public function dashboard() {
        $this->load->view('cashier/header');
        $this->load->view('cashier/dashboard');
    }
    public function get_student_subjects() {
        header('Content-Type: application/json');

        $student_id = $this->input->post('student_id');

        if (!$student_id) {
            echo json_encode(['subjects' => []]);
            return;
        }

        // Join enrollments with course to get subjects for this student
        $this->db->select('c.code AS subject_code, c.description AS subject_name, c.unit AS units, c.subject_type');
        $this->db->from('enrollments e');
        $this->db->join('course c', 'e.course_code = c.code');
        $this->db->where('e.student_id', $student_id);

        $subjects = $this->db->get()->result();

        echo json_encode(['subjects' => $subjects]);
    }
    public function ledger(){
        $data['students'] = $this->Users->get_students();
        $student_id = $this->input->get('student_id');
        $fee_type = $this->input->get('fee_type');
        $date_from = $this->input->get('date_from');
        $date_to = $this->input->get('date_to');
        $data['payments'] = $this->Payment_model->get_ledger($student_id, $fee_type, $date_from, $date_to);
        $this->load->view('cashier/header');
        $this->load->view('cashier/ledger', $data);
    }
    public function logout() {
        $this->session->unset_userdata('user_id');
        $this->session->unset_userdata('username');
        $this->session->unset_userdata('email');
        $this->session->unset_userdata('role');
        $this->session->set_flashdata("error", 'Successfully logged out.');
        redirect('welcome/login');
    }
    public function clearance() {
        $data['students'] = $this->db
            ->where('role', 'STUDENT')
            ->get('users')
            ->result();
        $clearances = $this->db
            ->where('type', 'CASHIER')
            ->where('has_signed', 1)
            ->get('clearance')
            ->result();
        $signedEnrollments = [];
        foreach ($clearances as $c) {
            $signedEnrollments[$c->enrollment_id] = true;
        }
        $signedStudents = [];
        foreach ($data['students'] as $student) {
            $enrollments = $this->db
                ->where('student_id', $student->id)
                ->get('enrollments')
                ->result();
            foreach ($enrollments as $enrollment) {
                if (isset($signedEnrollments[$enrollment->id])) {
                    $signedStudents[$student->id] = true;
                    break;
                }
            }
        }
        $data['signed'] = $signedStudents;
        $this->load->view('cashier/header');
        $this->load->view('cashier/sign_clearance', $data);
    }
    public function toggle_clearance() {
        $student_id = $this->input->post('student_id');
        $status     = $this->input->post('status');
        $faculty_id = $this->session->userdata('user_id');
        $enrollments = $this->db
            ->where('student_id', $student_id)
            ->get('enrollments')
            ->result();
        foreach ($enrollments as $enrollment) {
            $clearance = $this->db
                ->where('enrollment_id', $enrollment->id)
                ->where('type', 'CASHIER')
                ->get('clearance')
                ->row();
            if ($clearance) {
                $this->db->where('id', $clearance->id);
                $this->db->update('clearance', [
                    'has_signed'    => $status,
                    'signaturee_id' => $faculty_id,
                    'signed_at'     => $status ? date('Y-m-d H:i:s') : null
                ]);
            } else {
                if ($status == 1) {
                    $this->db->insert('clearance', [
                        'enrollment_id' => $enrollment->id,
                        'course_code'   => $enrollment->course_code,
                        'type'          => 'CASHIER',
                        'has_signed'    => 1,
                        'signaturee_id' => $faculty_id,
                        'signed_at'     => date('Y-m-d H:i:s')
                    ]);
                }
            }
        }
        echo json_encode(['status' => 'success']);
    }
}