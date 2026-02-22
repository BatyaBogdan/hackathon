<?php
class Cases extends CI_Model {
    
    public function get_all_cases()
    {
        $sql = "SELECT cases.*, events.event_name, events.status event_status FROM cases, events WHERE cases.id_event = events.id_event ORDER BY events.start_date DESC";
        $result = $this->db->query($sql);
        return $result->result_array();
    }
    
    public function get_available_cases_for_team($id_team)
    {
        $sql = "SELECT cases.*, events.event_name, events.status event_status FROM cases, events WHERE cases.id_event = events.id_event AND cases.id_case NOT IN (SELECT id_case FROM applications WHERE id_team = $id_team) AND events.status = 'Регистрация' ORDER BY events.start_date DESC";
        $result = $this->db->query($sql);
        return $result->result_array();
    }
    
    public function get_event_cases($id_event)
    {
        $sql = "SELECT cases.*, (SELECT COUNT(*) FROM applications WHERE applications.id_case = cases.id_case) total_applications, (SELECT COUNT(*) FROM applications WHERE applications.id_case = cases.id_case AND applications.status = 'Одобрено') approved_applications FROM cases WHERE cases.id_event = $id_event";
        $result = $this->db->query($sql);
        return $result->result_array();
    }
    
    public function get_case($id_case)
    {
        $sql = "SELECT cases.*, events.event_name FROM cases, events WHERE cases.id_event = events.id_event AND cases.id_case = $id_case";
        $result = $this->db->query($sql);
        return $result->row_array();
    }
    
    public function get_criteria($id_case)
    {
        $sql = "SELECT criteria FROM cases WHERE id_case = $id_case";
        $result = $this->db->query($sql);
        $row = $result->row_array();
        return $row['criteria'];
    }
    
    public function create_case($case_name, $id_event, $description, $criteria, $task_file)
    {
        $sql = "INSERT INTO cases (case_name, id_event, description, criteria, task_file) VALUES ('$case_name', $id_event, '$description', '$criteria', '$task_file')";
        $result = $this->db->query($sql);
        return $result;
    }
    
    public function update_case($id_case, $case_name, $description, $criteria, $task_file)
    {
        $sql = "UPDATE cases SET case_name = '$case_name', description = '$description', criteria = '$criteria', task_file = '$task_file' WHERE id_case = $id_case";
        $result = $this->db->query($sql);
        return $result;
    }
    
    public function delete_case($id_case)
    {
        $sql = "DELETE FROM cases WHERE id_case = $id_case";
        $result = $this->db->query($sql);
        return $result;
    }
}
?>