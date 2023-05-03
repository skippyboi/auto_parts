<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Login extends CI_Controller {

	public function __construct() 	{
		parent::__construct();
		$this->load->model('Users_model', 'users_m');
	}
	
	public function index() {
		$data['message'] = $this->session->flashdata('login_message');
		
		$this->layout->pagename = 'Login';
		$this->layout->site_js = array();
		$this->layout->render_login('login_view', $data);
	}
	
	public function validate_login() { 
		$username = trim($this->input->post('username'));
		$password = trim($this->input->post('password'));
		
		$where = array( 
			'username' => $username, 
			'password' => $password, 
			'status' => 'ACTIVE'
		);
		$user_data = $this->site_m->get_row('setup_users', $where);
		
		if ( count($user_data) ) { 
			$sess_data = array(
				'userid' => $user_data->id,
				'username' => $user_data->username, 
				'branch_id' => $user_data->branch_id,
				'user_type' => $user_data->user_type,
				'fullname' => $user_data->firstname.' '.$user_data->lastname,
				'mode' => $user_data->mode 
			);
			$this->session->set_userdata($sess_data);
			redirect('index.php/home');
		}
		else { 
			$this->session->set_flashdata('login_message', '<p class="error">Invalid access!</p>');
			redirect('index.php/login');
		}
	}
	
	public function logout(){
		$this->session->sess_destroy();
		redirect('index.php/login');
	}
}
