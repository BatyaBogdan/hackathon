<?php
class Evaluations extends CI_Model {
    
    public function get_application_evaluations($id_application)
    {
        $sql = "SELECT evaluations.*, users.first_name, users.last_name FROM evaluations, users WHERE evaluations.id_expert = users.id_user AND evaluations.id_application = $id_application ORDER BY evaluations.evaluated_at DESC";
        $result = $this->db->query($sql);
        return $result->result_array();
    }
    
    public function get_average_score($id_application)
    {
        $sql = "SELECT AVG(scores) avg_score FROM evaluations WHERE id_application = $id_application";
        $result = $this->db->query($sql);
        $row = $result->row_array();
        
        if($row['avg_score']){
            return round($row['avg_score'], 1);
        }
        return 0;
    }
    
    public function save_evaluation($id_application, $id_expert, $scores, $comment, $evaluated_at)
    {
        $sql_check = "SELECT * FROM evaluations WHERE id_application = $id_application AND id_expert = $id_expert";
        $check = $this->db->query($sql_check);
        
        if($check->num_rows() > 0){
            $sql = "UPDATE evaluations SET scores = $scores, comment = '$comment', evaluated_at = '$evaluated_at' WHERE id_application = $id_application AND id_expert = $id_expert";
            $result = $this->db->query($sql);
        } else {
            $sql = "INSERT INTO evaluations (id_application, id_expert, scores, comment, evaluated_at) VALUES ($id_application, $id_expert, $scores, '$comment', '$evaluated_at')";
            $result = $this->db->query($sql);
        }
        
        return $result;
    }
    
    public function get_evaluation($id_application, $id_expert)
    {
        $sql = "SELECT * FROM evaluations WHERE id_application = $id_application AND id_expert = $id_expert";
        $result = $this->db->query($sql);
        return $result->row_array();
    }
    
    public function is_evaluated($id_application, $id_expert)
    {
        $sql = "SELECT * FROM evaluations WHERE id_application = $id_application AND id_expert = $id_expert";
        $result = $this->db->query($sql);
        return $result->num_rows() > 0;
    }
}
?>