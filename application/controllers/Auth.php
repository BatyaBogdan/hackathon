<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {
	public function __construct()
	{
		parent::__construct();
		$this->load->model('users');
		$this->load->model('regions');
	}
	public function login(){
		$data['title'] = 'Авторизация | Хакатон';
		$this->load->view('temp/header.php', $data);
		if($this->session->userdata('id_role') == 1){
			redirect('home/index');
		}
		else if($this->session->userdata('id_role') == 2){
			redirect('home/index');
		}
		else if($this->session->userdata('id_role') == 3){
			redirect('home/index');
		}
		else {
			$this->load->view('temp/navbar.php');
		}
		$this->load->view('auth/login.php');
		$this->load->view('temp/footer.php');		
	}
	public function do_login(){
		if(!empty($_POST)){
			$login = $_POST['login'];
			$password = $_POST['password'];
			$this->load->model('users');
			$user = $this->users->check_user($login, $password);
			if($user){
				$user = array(
					'id_user' => $user['id_user'],
					'first_name' => $user['first_name'],
					'last_name' => $user['last_name'],
					'email' => $user['email'],
					'id_role' => $user['id_role']
				);
				$this->session->set_userdata($user);
				if($this->session->userdata('id_role') == 1){
					redirect('user/lk');
				}
				else if($this->session->userdata('id_role') == 2){
					redirect('expert/dashboard');
				}
				else if($this->session->userdata('id_role') == 3){
					redirect('admin/panel');
				}
				else if($this->session->userdata('id_role') == 4){
					redirect('leader/dashboard');
				}
				else {
					redirect('home/index');
				}
			}
			
		}
	}
	public function register(){
		$data['title'] = 'Регистрация | Хакатон';
		$this->load->view('temp/header.php', $data);
		if($this->session->userdata('id_role') == 1){
			redirect('main/index');
		}
		else if($this->session->userdata('id_role') == 2){
			redirect('main/index');
		}
		else if($this->session->userdata('id_role') == 3){
			redirect('main/index');
		}
		else {
			$this->load->view('temp/navbar.php');
		}
		$this->load->model('regions');
		$data['regions'] = $this->regions->select_regions();
		$this->load->view('auth/register.php', $data);
		$this->load->view('temp/footer.php');		
	}
	public function do_register(){
		if(!empty($_POST)){
			$this->load->model('users');
			$last_name = $_POST['last_name'];
			$first_name = $_POST['first_name'];
			$patronymic = $_POST['patronymic'];
			$email = $_POST['email'];
			$login = $_POST['login'];
			$password = $_POST['password'];
			$repass = $_POST['repass'];
			$education = $_POST['education'];
			$educational_institution = $_POST['educational_institution'];
			$id_region = $_POST['id_region'];
			$url = "uploads/";
			$photo = "img/no_photo.jpg";
            if(!empty($_FILES['photo']['name'])){
                $config['upload_path']          = 'uploads/';
                $config['allowed_types']        = 'jpg|png';
                $config['max_size']             = 2048;
                $config['max_width']            = 2048;
                $config['max_height']           = 2048;
                $config['file_name']           = uniqid();
                $this->load->library('upload', $config);
                if ($this->upload->do_upload('photo'))
                {
                    $upload = $this->upload->data();
                    $photo = $url . $upload['file_name'];
                }
                else
                {
                    $error = $this->upload->display_errors();
                }  
            }
			$id_role = $_POST['id_role'];
			if($password != $repass){
				$this->session->set_flashdata('error', 'Пароли не совпадают');
				redirect('auth/register');
			}
			$check = $this->users->check_login($login);
			if($check->num_rows() > 0){
				$this->session->set_flashdata('login', 'Такой логин существует');
				redirect('auth/register');
			}
			else {
				$this->users->create_user($last_name, $first_name, $patronymic, $email, $login, $password, $education, $educational_institution, $id_region, $photo, $id_role);
				$this->session->set_flashdata('reg', 'Вы успешно зарегистрировались!');
				redirect('auth/login');
			}
			
		}
	}
	public function logout(){
		session_destroy();
		redirect('home/index');
	}
}
