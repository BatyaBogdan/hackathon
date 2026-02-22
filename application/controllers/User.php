<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User extends CI_Controller {
    
    public function __construct()
    {
        parent::__construct();
        if(!$this->session->userdata('id_user')){
            redirect('auth/login');
        }
        if($this->session->userdata('id_role') != 1){
            redirect('home/index');
        }
        
        $this->load->model('teams');
        $this->load->model('team_members');
        $this->load->model('applications');
        $this->load->model('events');
        $this->load->model('cases');
        $this->load->model('results');
    }
    
    public function lk()
    {
        $id_user = $this->session->userdata('id_user');
        $data['my_teams'] = $this->team_members->get_user_teams($id_user);
        $data['invitations'] = $this->team_members->get_user_invitations($id_user);
        $applications = array();
        foreach($data['my_teams'] as $team){
            $team_apps = $this->applications->get_team_applications($team['id_team']);
            foreach($team_apps as $app){
                $app['team_name'] = $team['team_name'];
                $applications[] = $app;
            }
        }
        $data['applications'] = $applications;
        $this->load->view('temp/header.php');
        $this->load->view('temp/navbar_user.php');
        $this->load->view('user/lk.php', $data);
        $this->load->view('temp/footer.php');
    }
    
    public function accept_invite($id_team)
    {
        $id_user = $this->session->userdata('id_user');
        $invited_at = date('Y-m-d H:i:s');
        $this->team_members->accept_invitation($invited_at, $id_team, $id_user);
        $this->session->set_flashdata('success', 'Вы приняли приглашение');
        redirect('user/lk');
    }
    
    public function reject_invite($id_team)
    {
        $id_user = $this->session->userdata('id_user');
        $this->team_members->reject_invitation($id_team, $id_user);
        $this->session->set_flashdata('success', 'Вы отклонили приглашение');
        redirect('user/lk');
    }
    
    public function view_work($id_application)
    {
        $id_user = $this->session->userdata('id_user');
        $application = $this->applications->get_application($id_application);
        if(!$this->team_members->is_member($application['id_team'], $id_user)){
            $this->session->set_flashdata('error', 'У вас нет доступа к этой работе');
            redirect('user/lk');
        }
        $data['application'] = $application;
        $data['results'] = $this->results->get_application_results($id_application);
        $data['evaluations'] = $this->get_application_evaluations($id_application);
        $this->load->view('temp/header.php');
        $this->load->view('temp/navbar_user.php');
        $this->load->view('user/view_work.php', $data);
        $this->load->view('temp/footer.php');
    }
    private function get_application_evaluations($id_application)
    {
        $sql = "SELECT evaluations.*, users.first_name, users.last_name FROM evaluations, users WHERE evaluations.id_expert = users.id_user AND evaluations.id_application = $id_application ORDER BY evaluations.evaluated_at DESC";
        $result = $this->db->query($sql, array($id_application));
        return $result->result_array();
    }
}
?>