<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Admin extends CI_Controller {
    
    public function __construct()
    {
        parent::__construct();
        if(!$this->session->userdata('id_user')){
            redirect('auth/login');
        }
        if($this->session->userdata('id_role') != 3){
            redirect('home/index');
        }
        $this->load->model('admins');
        $this->load->model('events');
        $this->load->model('cases');
        $this->load->model('applications');
        $this->load->model('users');
        $this->load->model('teams');
    }

    public function panel()
    {
        $data['applications'] = $this->admins->get_all_applications();
        
        $this->load->view('temp/header.php');
        $this->load->view('temp/navbar_admin.php');
        $this->load->view('admin/panel.php', $data);
        $this->load->view('temp/footer.php');
    }

    public function events()
    {
        $data['events'] = $this->events->get_all_events();
        
        $this->load->view('temp/header.php');
        $this->load->view('temp/navbar_admin.php');
        $this->load->view('admin/events.php', $data);
        $this->load->view('temp/footer.php');
    }
    
    public function create_event()
    {
        if(!empty($_POST)){
            $event_name = $_POST['event_name'];
            $description = $_POST['description'];
            $registration_deadline = $_POST['registration_deadline'];
            $start_date = $_POST['start_date'];
            $end_date = $_POST['end_date'];
            $status = $_POST['status'];
            $this->events->create_event($event_name, $description, $registration_deadline, $start_date, $end_date, $status);
            $this->session->set_flashdata('success', 'Мероприятие успешно создано');
            redirect('admin/events');
        }
        
        $this->load->view('temp/header.php');
        $this->load->view('temp/navbar_admin.php');
        $this->load->view('admin/create_event.php');
        $this->load->view('temp/footer.php');
    }

    public function edit_event($id_event)
    {
        if(!empty($_POST)){
            $event_name = $_POST['event_name'];
            $description = $_POST['description'];
            $registration_deadline = $_POST['registration_deadline'];
            $start_date = $_POST['start_date'];
            $end_date = $_POST['end_date'];
            $status = $_POST['status'];
            $this->events->update_event($id_event, $event_name, $description, $registration_deadline, $start_date, $end_date, $status);
            $this->session->set_flashdata('success', 'Мероприятие успешно обновлено');
            redirect('admin/events');
        }
        
        $data['event'] = $this->events->get_event($id_event);
        
        $this->load->view('temp/header.php');
        $this->load->view('temp/navbar_admin.php');
        $this->load->view('admin/edit_event.php', $data);
        $this->load->view('temp/footer.php');
    }

    public function delete_event($id_event)
    {
        $this->events->delete_event($id_event);
        $this->session->set_flashdata('success', 'Мероприятие успешно удалено');
        redirect('admin/events');
    }

    public function cases($id_event)
    {
        $data['event'] = $this->events->get_event($id_event);
        $data['cases'] = $this->cases->get_event_cases($id_event);
        $this->load->view('temp/header.php');
        $this->load->view('temp/navbar_admin.php');
        $this->load->view('admin/cases.php', $data);
        $this->load->view('temp/footer.php');
    }

    public function create_case($id_event)
    {
        if(!empty($_POST)){
            $case_name = $_POST['case_name'];
            $description = $_POST['description'];
            $criteria = $_POST['criteria'];
            $url = "tasks/";
            $task_file = "";
            if(!empty($_FILES['task_file']['name'])){
                $config['upload_path']          = 'tasks/';
                $config['allowed_types']        = 'doc|docx|pdf';
                $config['max_size']             = 5120;
                $config['file_name']           = uniqid();
                $this->load->library('upload', $config);
                if ($this->upload->do_upload('task_file'))
                {
                    $upload = $this->upload->data();
                    $task_file = $url . $upload['file_name'];
                }
                else
                {
                    $error = $this->upload->display_errors();
                }  
            }
            $this->cases->create_case($case_name, $id_event, $description, $criteria, $task_file);
            
            $this->session->set_flashdata('success', 'Кейс успешно создан');
            redirect('admin/cases/'.$id_event);
        }
        
        $data['id_event'] = $id_event;
        $this->load->view('temp/header.php');
        $this->load->view('temp/navbar_admin.php');
        $this->load->view('admin/create_case.php', $data);
        $this->load->view('temp/footer.php');
    }

    public function edit_case($id_case)
    {
        $case = $this->cases->get_case($id_case);
        $id_event = $case['id_event'];
        
        if(!empty($_POST)){
            $case_name = $_POST['case_name'];
            $description = $_POST['description'];
            $criteria = $_POST['criteria'];
            $url = "tasks/";
            $task_file = $case['task_file'];
            if(!empty($_FILES['task_file']['name'])){
                $config['upload_path']          = 'tasks/';
                $config['allowed_types']        = 'doc|docx|pdf';
                $config['max_size']             = 5120;
                $config['file_name']           = uniqid();
                $this->load->library('upload', $config);
                if ($this->upload->do_upload('task_file'))
                {
                    $upload = $this->upload->data();
                    $task_file = $url . $upload['file_name'];
                }
                else
                {
                    $error = $this->upload->display_errors();
                }  
            }
            
            $this->cases->update_case($id_case, $case_name, $description, $criteria, $task_file);
            
            $this->session->set_flashdata('success', 'Кейс успешно обновлен');
            redirect('admin/cases/'.$id_event);
        }
        
        $data['case'] = $case;
        
        $this->load->view('temp/header.php');
        $this->load->view('temp/navbar_admin.php');
        $this->load->view('admin/edit_case.php', $data);
        $this->load->view('temp/footer.php');
    }

    public function delete_case($id_case)
    {
        $case = $this->cases->get_case($id_case);
        $id_event = $case['id_event'];
        
        $this->cases->delete_case($id_case);
        $this->session->set_flashdata('success', 'Кейс успешно удален');
        redirect('admin/cases/'.$id_event);
    }

    public function assign_experts($id_case)
    {
        $data['case'] = $this->cases->get_case($id_case);
        $data['current_experts'] = $this->admins->get_case_experts($id_case);
        $data['available_users'] = $this->admins->get_available_users_for_expert();
        
        $this->load->view('temp/header.php');
        $this->load->view('temp/navbar_admin.php');
        $this->load->view('admin/assign_experts.php', $data);
        $this->load->view('temp/footer.php');
    }

    public function add_expert_to_case()
    {
        if(!empty($_POST)){
            $id_case = $_POST['id_case'];
            $id_user = $_POST['id_user'];
            $check = $this->admins->check_expert_assigned($id_case, $id_user);
            
            if(!$check){
                $this->admins->add_expert_to_case($id_case, $id_user);
                $user = $this->users->get_user($id_user);
                if($user['id_role'] != 2){
                    $this->users->update_role($id_user, 2);
                }
                $this->session->set_flashdata('success', 'Эксперт успешно назначен');
            }
            else {
                $this->session->set_flashdata('error', 'Этот пользователь уже назначен экспертом на данный кейс');
            }
            
            redirect('admin/assign_experts/'.$id_case);
        }
    }

    public function remove_expert_from_case()
    {
        if(!empty($_POST)){
            $id_case = $_POST['id_case'];
            $id_user = $_POST['id_user'];
            $this->admins->remove_expert_from_case($id_case, $id_user);
            $this->session->set_flashdata('success', 'Эксперт удален с кейса');
            redirect('admin/assign_experts/'.$id_case);
        }
    }
    
    public function applications()
    {
        $data['applications'] = $this->applications->get_all_applications();
        
        $this->load->view('temp/header.php');
        $this->load->view('temp/navbar_admin.php');
        $this->load->view('admin/applications.php', $data);
        $this->load->view('temp/footer.php');
    }

    public function view_application($id_application)
    {
        $data['application'] = $this->applications->get_application_detail($id_application);
        $data['team_members'] = $this->teams->get_team_members($data['application']['id_team']);
        $data['results'] = $this->admins->get_application_results($id_application);
        
        $this->load->view('temp/header.php');
        $this->load->view('temp/navbar_admin.php');
        $this->load->view('admin/view_application.php', $data);
        $this->load->view('temp/footer.php');
    }

    public function approve_application()
    {
        if(!empty($_POST)){
            $id_application = $_POST['id_application'];
            
            $this->applications->update_status($id_application, 'Одобрено');
            
            $this->session->set_flashdata('success', 'Заявка одобрена');
            redirect('admin/applications');
        }
    }

    public function reject_application()
    {
        if(!empty($_POST)){
            $id_application = $_POST['id_application'];
            
            $this->applications->update_status($id_application, 'Отклонено');
            
            $this->session->set_flashdata('success', 'Заявка отклонена');
            redirect('admin/applications');
        }
    }

    public function reports()
    {
        $data['total_users'] = $this->users->get_total_users();
        $data['total_teams'] = $this->teams->get_total_teams();
        $data['total_events'] = $this->events->get_total_events();
        $data['total_applications'] = $this->applications->get_total_applications();
        $data['approved_applications'] = $this->applications->get_total_by_status('Одобрено');
        $data['rejected_applications'] = $this->applications->get_total_by_status('Отклонено');
        
        $data['events_stats'] = $this->admins->get_events_statistics();
        $data['experts_stats'] = $this->admins->get_experts_statistics();
        
        $this->load->view('temp/header.php');
        $this->load->view('temp/navbar_admin.php');
        $this->load->view('admin/reports.php', $data);
        $this->load->view('temp/footer.php');
    }
}
?>