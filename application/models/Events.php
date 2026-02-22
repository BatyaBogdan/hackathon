<?php
class Events extends CI_Model {
    
    public function get_all_events()
    {
        $sql = "SELECT * FROM events ORDER BY start_date DESC";
        $result = $this->db->query($sql);
        return $result->result_array();
    }
    
    public function get_active_events()
    {
        $sql = "SELECT * FROM events WHERE status = 'Регистрация' ORDER BY start_date ASC";
        $result = $this->db->query($sql);
        return $result->result_array();
    }
    
    public function get_event($id_event)
    {
        $sql = "SELECT * FROM events WHERE id_event = $id_event";
        $result = $this->db->query($sql);
        return $result->row_array();
    }
    
    public function is_registration_open($id_event)
    {
        $sql = "SELECT * FROM events WHERE id_event = $id_event AND status = 'Регистрация' AND registration_deadline >= CURDATE()";
        $result = $this->db->query($sql);
        return $result->num_rows() > 0;
    }
    
    public function create_event($event_name, $description, $registration_deadline, $start_date, $end_date, $status)
    {
        $sql = "INSERT INTO events (event_name, description, registration_deadline, start_date, end_date, status) VALUES ('$event_name', '$description', '$registration_deadline', '$start_date', '$end_date', '$status')";
        $result = $this->db->query($sql);
        return $result;
    }
    
    public function update_event($id_event, $event_name, $description, $registration_deadline, $start_date, $end_date, $status)
    {
        $sql = "UPDATE events SET event_name = '$event_name', description = '$description', registration_deadline = '$registration_deadline', start_date = '$start_date', end_date = '$end_date', status = '$status' WHERE id_event = $id_event";
        $result = $this->db->query($sql);
        return $result;
    }
    
    public function delete_event($id_event)
    {
        $sql = "DELETE FROM events WHERE id_event = $id_event";
        $result = $this->db->query($sql);
        return $result;
    }
    
    public function get_total_events()
    {
        $sql = "SELECT COUNT(*) total FROM events";
        $result = $this->db->query($sql);
        $row = $result->row_array();
        return $row['total'];
    }
}
?>