<?php
class Experts extends CI_Model {
    
    public function get_applications_for_expert($id_expert)
    {
        $sql = "SELECT applications.*, cases.case_name, events.event_name, teams.team_name, users.first_name leader_name, users.last_name leader_lastname FROM expert_cases, cases, events, applications, teams, users WHERE expert_cases.id_case = cases.id_case AND cases.id_event = events.id_event AND cases.id_case = applications.id_case AND applications.id_team = teams.id_team AND teams.id_leader = users.id_user AND expert_cases.id_expert = $id_expert AND applications.status = 'Одобрено' ORDER BY applications.applied_at DESC";
        $result = $this->db->query($sql);
        return $result->result_array();
    }
    
    public function get_application_for_evaluation($id_application, $id_expert)
    {
        $sql = "SELECT applications.*, cases.case_name, cases.criteria, cases.description, cases.task_file, events.event_name, teams.team_name, users.first_name leader_name, users.last_name leader_lastname FROM applications, cases, events, teams, users WHERE applications.id_case = cases.id_case AND cases.id_event = events.id_event AND applications.id_team = teams.id_team AND teams.id_leader = users.id_user AND applications.id_application = $id_application AND applications.status = 'Одобрено' AND EXISTS (SELECT 1 FROM expert_cases WHERE expert_cases.id_case = cases.id_case AND expert_cases.id_expert = $id_expert)";
        $result = $this->db->query($sql);
        return $result->row_array();
    }
    
    public function get_expert_cases($id_expert)
    {
        $sql = "SELECT cases.*, events.event_name, events.start_date, events.end_date FROM expert_cases, cases, events WHERE expert_cases.id_case = cases.id_case AND cases.id_event = events.id_event AND expert_cases.id_expert = $id_expert ORDER BY events.start_date DESC";
        $result = $this->db->query($sql);
        return $result->result_array();
    }
    
    public function can_evaluate($id_application, $id_expert)
    {
        $sql = "SELECT applications.* FROM applications, cases, expert_cases WHERE applications.id_case = cases.id_case AND cases.id_case = expert_cases.id_case AND applications.id_application = $id_application AND expert_cases.id_expert = $id_expert AND applications.status = 'Одобрено'";
        $result = $this->db->query($sql);
        return $result->num_rows() > 0;
    }
}
?>