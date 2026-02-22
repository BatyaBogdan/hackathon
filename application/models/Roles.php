<?php
class Roles extends CI_Model {
    public function select_roles(){
        $sql = "SELECT * from roles WHERE role_name NOT IN ('Администратор')";
        $result = $this->db->query($sql);
        return $result->result_array();
    }
}
?>