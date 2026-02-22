<?php
class Users extends CI_Model {
    
    public function create_user($last_name, $first_name, $patronymic, $email, $login, $password, $education, $educational_institution, $id_region, $photo, $id_role)
    {
        $sql = "INSERT INTO users (last_name, first_name, patronymic, email, login, password, education, educational_institution, id_region, photo, id_role) VALUES ('$last_name', '$first_name', '$patronymic', '$email', '$login', '$password', '$education', '$educational_institution', $id_region, '$photo', '$id_role')";
        $result = $this->db->query($sql);
        return $result;
    }
    
    public function check_login($login)
    {
        $sql = "SELECT * FROM users WHERE login = '$login'";
        $result = $this->db->query($sql);
        return $result;
    }
    
    public function check_user($login, $password)
    {
        $sql = "SELECT * FROM users WHERE login = '$login' AND password = '$password'";
        $result = $this->db->query($sql);
        return $result->row_array();
    }
    
    public function select_users()
    {
        $sql = "SELECT * FROM users";
        $result = $this->db->query($sql);
        return $result->result_array();
    }
    
    public function get_user_by_email($email)
    {
        $sql = "SELECT * FROM users WHERE email = '$email'";
        $result = $this->db->query($sql);
        return $result->row_array();
    }
    
    public function get_user($id_user)
    {
        $sql = "SELECT * FROM users WHERE id_user = $id_user";
        $result = $this->db->query($sql);
        return $result->row_array();
    }
    
    public function update_role($id_user, $id_role)
    {
        $sql = "UPDATE users SET id_role = $id_role WHERE id_user = $id_user";
        $result = $this->db->query($sql);
        return $result;
    }
    
    public function get_total_users()
    {
        $sql = "SELECT COUNT(*) total FROM users";
        $result = $this->db->query($sql);
        $row = $result->row_array();
        return $row['total'];
    }
    
    public function get_all_users()
    {
        $sql = "SELECT * FROM users ORDER BY last_name ASC";
        $result = $this->db->query($sql);
        return $result->result_array();
    }
}
?>