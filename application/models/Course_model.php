<?php
class Course_model extends CI_Model {
    private $table = 'course';
    protected $instructor_table = 'instructor_assignment';
    public function get_all_courses() {
        return $this->db->get($this->table)->result();
    }
    public function insert_course($code, $description, $unit, $prerequisite, $subject_type, $year_level) {
        if ($prerequisite == '') {
            $prerequisite = NULL;
        }
        $data = [
            'code' => $code,
            'description' => $description,
            'unit' => $unit,
            'prerequisite' => $prerequisite,
            'subject_type' => $subject_type,
            'year_level' => $year_level
        ];
        return $this->db->insert($this->table, $data);
    }
    public function update_course($code, $description, $unit, $prerequisite, $subject_type, $year_level){
        if($prerequisite == '') { $prerequisite = NULL; }

        $this->db->where('code', $code);
        return $this->db->update($this->table, [
            'description' => $description,
            'unit' => $unit,
            'prerequisite' => $prerequisite,
            'subject_type' => $subject_type,
            'year_level' => $year_level
        ]);
    }
    public function delete_course($code){
        $this->db->where('code',$code);
        return $this->db->delete($this->table);
    }
    public function get_course($code){
        return $this->db->get_where('course', ['code' => $code])->row();
    }

    public function get_all_assignments() {
        $this->db->select('ia.*, u.fullname, c.description');
        $this->db->from($this->instructor_table.' as ia');
        $this->db->join('users as u','ia.user_id=u.id');
        $this->db->join('course as c','ia.course_code=c.code');
        $query = $this->db->get();
        return $query->result();
    }
    public function get_all_instructors() {
        return $this->db->where('role','FACULTY')->get('users')->result();
    }
    public function get($id) {
        return $this->db->get_where($this->instructor_table, ['id'=>$id])->row();
    }

    public function create($data) {
        return $this->db->insert($this->instructor_table, $data);
    }

    public function update($id, $data) {
        $this->db->where('id',$id);
        return $this->db->update($this->instructor_table,$data);
    }

    public function delete($id) {
        $this->db->where('id',$id);
        return $this->db->delete($this->instructor_table);
    }

    // Check time conflicts
    public function has_conflict($user_id, $day, $start, $end, $exclude_id = null) {
        $this->db->where('user_id', $user_id);
        $this->db->where('day', $day);
        if($exclude_id) $this->db->where('id !=', $exclude_id);
        $query = $this->db->get($this->instructor_table);
        foreach($query->result() as $a) {
            if(!($end <= $a->time_start || $start >= $a->time_end)) {
                return true; // overlap exists
            }
        }
        return false;
    }
}