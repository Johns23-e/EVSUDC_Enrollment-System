<?php
class Activity_log_model extends CI_Model {
    public function insert_log($data) {
        return $this->db->insert('user_activity_logs', $data);
    }
    public function get_logs_by_user($user_id){
        return $this->db
            ->where('user_id', $user_id)
            ->order_by('created_at', 'DESC')
            ->get('user_activity_logs')
            ->result();
    }
}