<?php
class Admins extends CI_Model {
    
    public function get_all_applications()
    {
        $sql = "SELECT applications.*, teams.team_name, cases.case_name, events.event_name, users.first_name leader_name, users.last_name leader_lastname FROM applications, teams, cases, events, users WHERE applications.id_team = teams.id_team AND applications.id_case = cases.id_case AND cases.id_event = events.id_event AND teams.id_leader = users.id_user ORDER BY applications.applied_at DESC";
        $result = $this->db->query($sql);
        return $result->result_array();
    }
    
    public function get_case_experts($id_case)
    {
        $sql = "SELECT users.*, (SELECT COUNT(*) FROM evaluations WHERE evaluations.id_expert = users.id_user AND evaluations.id_application IN (SELECT id_application FROM applications WHERE id_case = $id_case)) evaluations_count FROM expert_cases, users WHERE expert_cases.id_expert = users.id_user AND expert_cases.id_case = $id_case GROUP BY users.id_user";
        $result = $this->db->query($sql);
        return $result->result_array();
    }
    
    public function get_available_users_for_expert()
    {
        $sql = "SELECT * FROM users WHERE id_role IN (1, 2) ORDER BY last_name ASC";
        $result = $this->db->query($sql);
        return $result->result_array();
    }
    
    public function check_expert_assigned($id_case, $id_user)
    {
        $sql = "SELECT * FROM expert_cases WHERE id_case = $id_case AND id_expert = $id_user";
        $result = $this->db->query($sql);
        return $result->num_rows() > 0;
    }
    
    public function add_expert_to_case($id_case, $id_user)
    {
        $sql = "INSERT INTO expert_cases (id_case, id_expert) VALUES ($id_case, $id_user)";
        $result = $this->db->query($sql);
        return $result;
    }
    
    public function remove_expert_from_case($id_case, $id_user)
    {
        $sql = "DELETE FROM expert_cases WHERE id_case = $id_case AND id_expert = $id_user";
        $result = $this->db->query($sql);
        return $result;
    }
    
    public function get_application_results($id_application)
    {
        $sql = "SELECT * FROM results WHERE id_application = $id_application ORDER BY uploaded_at DESC";
        $result = $this->db->query($sql);
        return $result->result_array();
    }
    
    public function get_events_statistics()
    {
        $sql = "SELECT events.event_name, (SELECT COUNT(*) FROM applications, cases WHERE applications.id_case = cases.id_case AND cases.id_event = events.id_event) total_applications, (SELECT COUNT(*) FROM applications, cases WHERE applications.id_case = cases.id_case AND cases.id_event = events.id_event AND applications.status = 'Одобрено') approved, (SELECT COUNT(*) FROM applications, cases WHERE applications.id_case = cases.id_case AND cases.id_event = events.id_event AND applications.status = 'Отклонено') rejected, (SELECT COUNT(DISTINCT applications.id_team) FROM applications, cases WHERE applications.id_case = cases.id_case AND cases.id_event = events.id_event) teams_count FROM events ORDER BY events.start_date DESC";
        $result = $this->db->query($sql);
        return $result->result_array();
    }
    
    public function get_experts_statistics()
    {
        $sql = "SELECT users.id_user, users.first_name, users.last_name, (SELECT COUNT(*) FROM expert_cases WHERE expert_cases.id_expert = users.id_user) cases_count, (SELECT COUNT(*) FROM evaluations WHERE evaluations.id_expert = users.id_user) evaluations_count, (SELECT AVG(evaluations.scores) FROM evaluations WHERE evaluations.id_expert = users.id_user) average_score FROM users WHERE users.id_role = 2 ORDER BY users.last_name ASC";
        $result = $this->db->query($sql);
        return $result->result_array();
    }
}
?>