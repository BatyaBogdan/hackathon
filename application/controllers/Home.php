<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Home extends CI_Controller {
    
    public function __construct()
    {
        parent::__construct();
        $this->load->model('events');
        $this->load->model('cases');
    }

    public function index()
    {
        $this->load->view('temp/header.php');
        if($this->session->userdata('id_role') == 1){
            $this->load->view('temp/navbar_user.php');
        }
        else if($this->session->userdata('id_role') == 2){
            $this->load->view('temp/navbar_expert.php');
        }
        else if($this->session->userdata('id_role') == 3){
            $this->load->view('temp/navbar_admin.php');
        }
        else if($this->session->userdata('id_role') == 4){
            $this->load->view('temp/navbar_leader.php');
        }
        else {
            $this->load->view('temp/navbar.php');
        }
        
        
        $this->load->view('home/index.php');
        $this->load->view('temp/footer.php');
    }
    
    public function directions()
    {
        $data['events'] = $this->events->get_all_events();
        
        $this->load->view('temp/header.php');
        if($this->session->userdata('id_role') == 1){
            $this->load->view('temp/navbar_user.php');
        }
        else if($this->session->userdata('id_role') == 2){
            $this->load->view('temp/navbar_expert.php');
        }
        else if($this->session->userdata('id_role') == 3){
            $this->load->view('temp/navbar_admin.php');
        }
        else if($this->session->userdata('id_role') == 4){
            $this->load->view('temp/navbar_leader.php');
        }
        else {
            $this->load->view('temp/navbar.php');
        }
        $this->load->view('home/directions.php', $data);
        $this->load->view('temp/footer.php');
    }
    
    public function direction($id_event)
    {
        $data['event'] = $this->events->get_event($id_event);
        $data['cases'] = $this->cases->get_event_cases($id_event);
        
        $this->load->view('temp/header.php');
        if($this->session->userdata('id_role') == 1){
            $this->load->view('temp/navbar_user.php');
        }
        else if($this->session->userdata('id_role') == 2){
            $this->load->view('temp/navbar_expert.php');
        }
        else if($this->session->userdata('id_role') == 3){
            $this->load->view('temp/navbar_admin.php');
        }
        else if($this->session->userdata('id_role') == 4){
            $this->load->view('temp/navbar_leader.php');
        }
        else {
            $this->load->view('temp/navbar.php');
        }
        $this->load->view('home/direction.php', $data);
        $this->load->view('temp/footer.php');
    }
}
