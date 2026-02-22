<?php
class Regions extends CI_Model {
    public function select_regions(){
        $sql = "SELECT * from regions";
        $result = $this->db->query($sql);
        return $result->result_array();
    }
}
?>