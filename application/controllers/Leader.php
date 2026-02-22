<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Leader extends CI_Controller {
	public function __construct()
	{
		parent::__construct();
		if($this->session->userdata('id_role') != 4){
			redirect('home/index');
		}
		$this->load->model('teams');
		$this->load->model('team_members');
		$this->load->model('applications');
		$this->load->model('cases');
		$this->load->model('events');
		$this->load->model('users');
	}

	public function dashboard()
	{
		$data['title'] = 'Мои команды | Хакатон';
		$this->load->view('temp/header.php', $data);
		$this->load->view('temp/navbar_leader.php');
		$id_leader = $this->session->userdata('id_user');
		$data['teams'] = $this->teams->get_user_teams($id_leader);
		$data['events'] = $this->events->get_active_events();
		$this->load->view('leader/dashboard.php', $data);
		$this->load->view('leader/create_team.php');
		$this->load->view('temp/footer.php');
	}

	public function create_team()
	{
		if(!empty($_POST)){
			$team_name = $_POST['team_name'];
			$id_leader = $this->session->userdata('id_user');
			$created_at = date('Y-m-d H:i:s');
			$id_team = $this->teams->create_team($team_name, $id_leader, $created_at);
			$invited_at = date('Y-m-d H:i:s');
			$this->team_members->add_member($id_team, $id_leader, $invited_at);
			redirect('leader/team/'.$id_team);
		}
	}
	
	public function team($id_team)
	{
		if(!$this->teams->is_leader($id_team, $this->session->userdata('id_user'))) {
            $this->session->set_flashdata('error', 'У вас нет прав на управление этой командой');
            redirect('leader/dashboard');
        }
		$this->load->view('temp/header.php');
		$this->load->view('temp/navbar_leader.php');
		$data['team'] = $this->teams->get_team($id_team);
		$data['members'] = $this->team_members->get_team_members($id_team);
		$data['pending'] = $this->team_members->get_pending_invitations($id_team);
		$data['applications'] = $this->applications->get_team_applications($id_team);
		$data['cases'] = $this->cases->get_available_cases_for_team($id_team);
		$this->load->view('leader/team.php', $data);
		$this->load->view('temp/footer.php');
	}

	public function invite_member()
	{
		if(!empty($_POST)){
			$id_team = $_POST['id_team'];
			$email = $_POST['email'];
			$invited_at = date('Y-m-d H:i:s');
			if(!$this->teams->is_leader($id_team, $this->session->userdata('id_user'))){
				redirect('leader/dashboard');
			}
			$user = $this->users->get_user_by_email($email);
			if($user && $user['id_role'] == 1){
				$this->team_members->invite_member($id_team, $user['id_user'], $invited_at);
				$this->session->set_flashdata('success', 'Приглашение отправлено');
			} else {
				$this->session->set_flashdata('error', 'Пользователь не найден');
			}
			redirect('leader/team/'.$id_team);
		}
	}

	public function apply_case()
	{
		if(!empty($_POST)){
			$id_team = $_POST['id_team'];
			$id_case = $_POST['id_case'];
			if(!$this->teams->is_leader($id_team, $this->session->userdata('id_user'))){
				redirect('leader/dashboard');
			}
			$this->applications->create_application($id_team, $id_case);
			redirect('leader/team/'.$id_team);
		}
	}

	public function work($id_application)
	{
		$this->load->model('results');
		$this->load->model('evaluations');
		$application = $this->applications->get_application($id_application);
		$this->load->view('temp/header.php');
		$this->load->view('temp/navbar_leader.php');
		$data['application'] = $application;
		$data['results'] = $this->results->get_application_results($id_application);
		$data['evaluations'] = $this->evaluations->get_application_evaluations($id_application);
		$this->load->view('leader/work.php', $data);
		$this->load->view('temp/footer.php');
	}
	
	public function upload_result()
	{
		if(!empty($_POST)){
			$id_application = $_POST['id_application'];
			$result_link = $_POST['result_link'];
			$description = $_POST['description'];
			$uploaded_at = date('Y-m-d H:i:s');
			$this->load->model('results');
			$this->results->upload_result($id_application, $result_link, $description, $uploaded_at);
			$this->results->upload_result($id_application, $result_link, $description, $uploaded_at);
			redirect('leader/work/'.$id_application);
		}
	}
}
