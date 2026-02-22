<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Expert extends CI_Controller {
    
    public function __construct()
    {
        parent::__construct();
        if(!$this->session->userdata('id_user')){
            redirect('auth/login');
        }
        if($this->session->userdata('id_role') != 2){
            redirect('home/index');
        }
        
        $this->load->model('experts');
        $this->load->model('evaluations');
        $this->load->model('results');
        $this->load->model('applications');
    }
    
    public function dashboard()
    {
        $id_expert = $this->session->userdata('id_user');
        $data['applications'] = $this->experts->get_applications_for_expert($id_expert);
        $data['cases'] = $this->experts->get_expert_cases($id_expert);
        foreach($data['applications'] as &$app){
            $app['is_evaluated'] = $this->evaluations->is_evaluated($app['id_application'], $id_expert);
        }
        $this->load->view('temp/header.php');
        $this->load->view('temp/navbar_expert.php');
        $this->load->view('expert/dashboard.php', $data);
        $this->load->view('temp/footer.php');
    }

    public function evaluate($id_application){
        $id_expert = $this->session->userdata('id_user');
        if(!$this->experts->can_evaluate($id_application, $id_expert)){
            $this->session->set_flashdata('error', 'У вас нет прав для оценки этой заявки');
            redirect('expert/dashboard');
        }
        $application = $this->experts->get_application_for_evaluation($id_application, $id_expert);
        
        if(empty($application)){
            $this->session->set_flashdata('error', 'Заявка не найдена');
            redirect('expert/dashboard');
        }
        $results = $this->results->get_application_results($id_application);
        $criteria = $application['criteria'];
        $previous_evaluation = $this->evaluations->get_evaluation($id_application, $id_expert);
        $this->load->view('temp/header.php');
        $this->load->view('temp/navbar_expert.php');
        $data['application'] = $application;
        $data['results'] = $results;
        $data['criteria'] = $criteria;
        $data['previous_evaluation'] = $previous_evaluation;
        $this->load->view('expert/evaluate.php', $data);
        $this->load->view('temp/footer.php');
    }
    
    public function save_evaluation()
    {
        if(!empty($_POST)){
            $id_application = $_POST['id_application'];
            $id_expert = $this->session->userdata('id_user');
            $comment = $_POST['comment'];
            $evaluated_at = date('Y-m-d H:i:s');
            $scores = $_POST['scores'];
            $this->evaluations->save_evaluation($id_application, $id_expert, $scores, $comment, $evaluated_at);
            $this->session->set_flashdata('success', 'Оценка успешно сохранена');
            redirect('expert/dashboard');
        }
    }
    
    public function view_results($id_application)
    {
        $id_expert = $this->session->userdata('id_user');
        if(!$this->experts->can_evaluate($id_application, $id_expert)){
            $this->session->set_flashdata('error', 'У вас нет прав для просмотра этой заявки');
            redirect('expert/dashboard');
        }
        $application = $this->applications->get_application($id_application);
        $results = $this->results->get_application_results($id_application);
        $evaluations = $this->evaluations->get_application_evaluations($id_application);
        $is_my_evaluation = $this->evaluations->is_evaluated($id_application, $id_expert);
        $this->load->view('temp/header.php');
        $this->load->view('temp/navbar_expert.php');
        $data['application'] = $application;
        $data['results'] = $results;
        $data['evaluations'] = $evaluations;
        $data['is_my_evaluation'] = $is_my_evaluation;
        $this->load->view('expert/view_results.php', $data);
        $this->load->view('temp/footer.php');
    }
}
?>