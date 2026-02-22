<?php
class Results extends CI_Model {
    
    public function upload_result($id_application, $result_link, $description, $uploaded_at)
    {
        $sql = "INSERT INTO results (id_application, result_link, description, uploaded_at) VALUES ($id_application, '$result_link', '$description', '$uploaded_at')";
        $result = $this->db->query($sql);
        return $result;
    }
    
    public function get_application_results($id_application)
    {
        $sql = "SELECT * FROM results WHERE id_application = $id_application ORDER BY uploaded_at DESC";
        $result = $this->db->query($sql);
        return $result->result_array();
    }
    
    public function get_latest_result($id_application)
    {
        $sql = "SELECT * FROM results WHERE id_application = $id_application ORDER BY uploaded_at DESC LIMIT 1";
        $result = $this->db->query($sql);
        return $result->row_array();
    }
    
    public function delete_result($id_result)
    {
        $sql = "SELECT file_path FROM results WHERE id_result = $id_result";
        $result = $this->db->query($sql);
        $row = $result->row_array();
        
        if($row && $row['file_path']){
            $file_path = FCPATH . $row['file_path'];
            if(file_exists($file_path)){
                unlink($file_path);
            }
        }
        
        $sql_del = "DELETE FROM results WHERE id_result = $id_result";
        $result_del = $this->db->query($sql_del);
        return $result_del;
    }
}
?>