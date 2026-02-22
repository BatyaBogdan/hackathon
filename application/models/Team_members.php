<?php
class Team_members extends CI_Model {
    
    public function add_member($id_team, $id_leader, $invited_at)
    {
        $sql = "INSERT INTO team_members (id_team, id_user, status, invited_at) VALUES ($id_team, $id_leader, 'Принято', '$invited_at')";
        $result = $this->db->query($sql);
        return $result;
    }
    
    public function get_team_members($id_team)
    {
        $sql = "SELECT users.*, team_members.invited_at FROM team_members, users WHERE team_members.id_user = users.id_user AND team_members.id_team = $id_team AND team_members.status = 'Принято'";
        $result = $this->db->query($sql);
        return $result->result_array();
    }
    
    public function get_user_teams($id_user)
    {
        $sql = "SELECT teams.*, team_members.status, team_members.invited_at, users.first_name leader_name, users.last_name leader_lastname FROM team_members, teams, users WHERE team_members.id_team = teams.id_team AND teams.id_leader = users.id_user AND team_members.id_user = $id_user AND team_members.status = 'Принято' ORDER BY team_members.invited_at DESC";
        $result = $this->db->query($sql);
        return $result->result_array();
    }
    
    public function get_user_invitations($id_user)
    {
        $sql = "SELECT team_members.*, teams.team_name, users.first_name leader_name, users.last_name leader_lastname, users.email leader_email FROM team_members, teams, users WHERE team_members.id_team = teams.id_team AND teams.id_leader = users.id_user AND team_members.id_user = $id_user AND team_members.status = 'В ожидании' ORDER BY team_members.id DESC";
        $result = $this->db->query($sql);
        return $result->result_array();
    }
    
    public function invite_member($id_team, $id_user, $invited_at)
    {
        $sql_check = "SELECT * FROM team_members WHERE id_team = $id_team AND id_user = $id_user";
        $check = $this->db->query($sql_check);
        
        if($check->num_rows() == 0){
            $sql = "INSERT INTO team_members (id_team, id_user, status, invited_at) VALUES ($id_team, $id_user, 'В ожидании', '$invited_at')";
            $result = $this->db->query($sql);
            return $result;
        }
        return false;
    }
    
    public function get_pending_invitations($id_team)
    {
        $sql = "SELECT users.*, team_members.invited_at FROM team_members, users WHERE team_members.id_user = users.id_user AND team_members.id_team = $id_team AND team_members.status = 'В ожидании'";
        $result = $this->db->query($sql);
        return $result->result_array();
    }
    
    public function accept_invitation($invited_at, $id_team, $id_user)
    {
        $sql = "UPDATE team_members SET status = 'Принято', invited_at = '$invited_at' WHERE id_team = $id_team AND id_user = $id_user";
        $result = $this->db->query($sql);
        return $result;
    }
    
    public function reject_invitation($id_team, $id_user)
    {
        $sql = "UPDATE team_members SET status = 'Отклонено' WHERE id_team = $id_team AND id_user = $id_user";
        $result = $this->db->query($sql);
        return $result;
    }
    
    public function remove_member($id_team, $id_user)
    {
        $sql = "DELETE FROM team_members WHERE id_team = $id_team AND id_user = $id_user";
        $result = $this->db->query($sql);
        return $result;
    }
    
    public function is_member($id_team, $id_user)
    {
        $sql = "SELECT * FROM team_members WHERE id_team = $id_team AND id_user = $id_user AND status = 'Принято'";
        $result = $this->db->query($sql);
        return $result->num_rows() > 0;
    }
}
?>