<?php
class Payment_model extends CI_Model {

    public function save_payment($data){
        return $this->db->insert('payments',$data);
    }

    public function get_all_payments(){
        $this->db->select('payments.*, fees.fee_name, users.fullname');
        $this->db->from('payments');
        $this->db->join('fees', 'fees.fee_id = payments.fee_id');
        $this->db->join('users', 'users.id = payments.user_id');
        return $this->db->get()->result();
    }

    public function get_all_fees(){
        return $this->db->get('fees')->result();
    }

    public function get_other_fees_total(){
        return $this->db->select_sum('amount')
                        ->where_not_in('fee_type',['TUITION','LAB','COMPUTER'])
                        ->get('fees')
                        ->row()->amount ?? 0;
    }

    public function get_student_subjects($student_id){
        $this->db->select('course.code, course.unit');
        $this->db->from('enrollments');
        $this->db->join('course','course.code=enrollments.course_code');
        $this->db->where('student_id',$student_id);
        return $this->db->get()->result();
    }

    public function get_tuition_total($student_id){
        $subjects = $this->get_student_subjects($student_id);
        $total = 0;
        foreach($subjects as $s){
            $total += $s->unit * 50;
        }
        return $total;
    }

    public function get_lab_computer_fee($student_id){
        $subjects_count = $this->db->where('student_id',$student_id)
                                   ->get('enrollments')
                                   ->num_rows();
        return $subjects_count * (475 + 200);
    }
    public function get_fees_by_type($type){
        if($type == "ALL_FEES"){
            return $this->db->get('fees')->result_array();
        }
        elseif($type == "OTHER"){
            $this->db->where_not_in('fee_type',['TUITION','LAB','COMPUTER']);
        } elseif($type == "COMPUTER"){ 
            $this->db->where_in('fee_type', ['COMPUTER','LAB']);
        } else {
            $this->db->where('fee_type', $type);
        }
        return $this->db->get('fees')->result_array();
    }
    public function get_ledger($student_id = null, $fee_type = null, $date_from = null, $date_to = null) {
        $this->db->select('p.payment_id, u.fullname AS student_name, f.fee_name, f.fee_type, p.amount_paid, p.payment_method, p.payment_status, p.reference_no, p.paid_at');
        $this->db->from('payments p');
        $this->db->join('users u', 'p.user_id = u.id');
        $this->db->join('fees f', 'p.fee_id = f.fee_id');

        if($student_id) $this->db->where('p.user_id', $student_id);
        if($fee_type) $this->db->where('f.fee_type', $fee_type);
        if($date_from) $this->db->where('DATE(p.paid_at) >=', $date_from);
        if($date_to) $this->db->where('DATE(p.paid_at) <=', $date_to);

        $this->db->order_by('p.payment_id', 'ASC');
        return $this->db->get()->result();
    }
}