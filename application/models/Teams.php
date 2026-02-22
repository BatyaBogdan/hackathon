<?php
class Teams extends CI_Model {
    
    public function create_team($team_name, $id_leader, $created_at)
    {
        $sql = "INSERT INTO teams (team_name, id_leader, created_at) VALUES ('$team_name', $id_leader, '$created_at')";
        $this->db->query($sql);
        return $this->db->insert_id();
    }
    
    public function get_user_teams($id_leader)
    {
        $sql = "SELECT teams.id_team, teams.team_name, COUNT(team_members.id_user) members_count FROM teams, team_members WHERE team_members.id_team = teams.id_team AND team_members.status = 'Принято' AND teams.id_leader = $id_leader GROUP BY teams.id_team, teams.team_name ORDER BY teams.created_at DESC";
        $result = $this->db->query($sql);
        return $result->result_array();
    }
    
    public function get_team($id_team)
    {
        $sql = "SELECT * FROM teams WHERE id_team = $id_team";
        $result = $this->db->query($sql);
        return $result->row_array();
    }
    
    public function is_leader($id_team, $id_user)
    {
        $sql = "SELECT * FROM teams WHERE id_team = $id_team AND id_leader = $id_user";
        $result = $this->db->query($sql);
        return $result->num_rows() > 0;
    }
    
    public function get_members_count($id_team)
    {
        $sql = "SELECT COUNT(*) count FROM team_members WHERE id_team = $id_team AND status = 'Принято'";
        $result = $this->db->query($sql);
        $row = $result->row_array();
        return $row['count'];
    }
    
    public function update_team_name($id_team, $team_name)
    {
        $sql = "UPDATE teams SET team_name = '$team_name' WHERE id_team = $id_team";
        $result = $this->db->query($sql);
        return $result;
    }
    
    public function delete_team($id_team)
    {
        $sql = "DELETE FROM teams WHERE id_team = $id_team";
        $result = $this->db->query($sql);
        return $result;
    }
    
    public function get_team_members($id_team)
    {
        $sql = "SELECT users.*, team_members.status FROM team_members, users WHERE team_members.id_user = users.id_user AND team_members.id_team = $id_team AND team_members.status = 'Принято'";
        $result = $this->db->query($sql);
        return $result->result_array();
    }
    
    public function get_total_teams()
    {
        $sql = "SELECT COUNT(*) total FROM teams";
        $result = $this->db->query($sql);
        $row = $result->row_array();
        return $row['total'];
    }
}
?>