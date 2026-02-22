<?php
class Applications extends CI_Model {
    
    public function create_application($id_team, $id_case)
    {
        $sql_check = "SELECT * FROM applications WHERE id_team = $id_team AND id_case = $id_case";
        $check = $this->db->query($sql_check);
        if($check->num_rows() == 0){
            $sql = "INSERT INTO applications (id_team, id_case) VALUES ($id_team, $id_case)";
            $this->db->query($sql);
            return $this->db->insert_id();
        }
        return false;
    }
    
    public function get_team_applications($id_team)
    {
        $sql = "SELECT applications.*, cases.case_name, events.event_name, events.start_date, events.end_date FROM applications, cases, events WHERE applications.id_case = cases.id_case AND cases.id_event = events.id_event AND applications.id_team = $id_team ORDER BY applications.applied_at DESC";
        $result = $this->db->query($sql);
        return $result->result_array();
    }
    
    public function get_application($id_application)
    {
        $sql = "SELECT applications.*, cases.case_name, cases.description, cases.criteria, cases.task_file, events.event_name, teams.team_name, users.first_name, users.last_name FROM applications, cases, events, teams, users WHERE applications.id_case = cases.id_case AND cases.id_event = events.id_event AND applications.id_team = teams.id_team AND teams.id_leader = users.id_user AND applications.id_application = $id_application";
        $result = $this->db->query($sql);
        return $result->row_array();
    }
    
    public function is_applied($id_team, $id_case)
    {
        $sql = "SELECT * FROM applications WHERE id_team = $id_team AND id_case = $id_case";
        $result = $this->db->query($sql);
        return $result->num_rows() > 0;
    }
    
    public function get_approved_applications($id_team)
    {
        $sql = "SELECT * FROM applications WHERE id_team = $id_team AND status = 'Одобрено'";
        $result = $this->db->query($sql);
        return $result->result_array();
    }
    
    public function can_work($id_team, $id_case)
    {
        $sql = "SELECT * FROM applications WHERE id_team = $id_team AND id_case = $id_case AND status = 'Одобрено'";
        $result = $this->db->query($sql);
        return $result->num_rows() > 0;
    }
    
    public function get_all_applications()
    {
        $sql = "SELECT applications.*, teams.team_name, cases.case_name, events.event_name, users.first_name leader_name, users.last_name leader_lastname FROM applications, teams, cases, events, users WHERE applications.id_team = teams.id_team AND applications.id_case = cases.id_case AND cases.id_event = events.id_event AND teams.id_leader = users.id_user ORDER BY applications.applied_at DESC";
        $result = $this->db->query($sql);
        return $result->result_array();
    }
    
    public function get_application_detail($id_application)
    {
        $sql = "SELECT applications.*, teams.team_name, teams.id_leader, cases.case_name, cases.description case_description, cases.task_file, events.event_name, events.start_date, events.end_date, users.first_name leader_name, users.last_name leader_lastname, users.email leader_email FROM applications, teams, cases, events, users WHERE applications.id_team = teams.id_team AND applications.id_case = cases.id_case AND cases.id_event = events.id_event AND teams.id_leader = users.id_user AND applications.id_application = $id_application";
        $result = $this->db->query($sql);
        return $result->row_array();
    }
    
    public function update_status($id_application, $status)
    {
        $sql = "UPDATE applications SET status = '$status' WHERE id_application = $id_application";
        $result = $this->db->query($sql);
        return $result;
    }
    
    public function get_total_applications()
    {
        $sql = "SELECT COUNT(*) total FROM applications";
        $result = $this->db->query($sql);
        $row = $result->row_array();
        return $row['total'];
    }
    
    public function get_total_by_status($status)
    {
        $sql = "SELECT COUNT(*) total FROM applications WHERE status = '$status'";
        $result = $this->db->query($sql);
        $row = $result->row_array();
        return $row['total'];
    }
}
?>