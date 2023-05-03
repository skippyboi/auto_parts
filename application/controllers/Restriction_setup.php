<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Restriction_setup extends CI_Controller {

	public function __construct(){
		parent::__construct();
		$this->load->model('Restriction_setup_model', 'restriction_setup_model');

		$time = date('H:i');
		$bool = 'NO';
		$time_from = $this->session->userdata('time_from');
		$time_end = $this->session->userdata('time_end');
		$allow_login = $this->session->userdata('allow_login');

		if ($time >= $time_from && $time <= $time_end){
			$bool = 'YES';
		}
		
		$user_id = $this->session->userdata('userid');
		if ( empty($user_id) ){
			redirect('index.php/login');
		}else if($bool == 'NO'){
			if($allow_login == 'LIMITED'){
				redirect('index.php/login');
			}
		}
	}

	public function index() {
		$user_id = $this->session->userdata('userid');
		if ( empty($user_id) ) redirect('login');
		

		$data['level'] = $this->site_m->get_result_custom('setup_level', "status = 'ACTIVE' AND id > '1'");
		
		$this->layout->pagename = 'Restriction Setup';
		$this->layout->site_js = array('restriction_setup.js');
		if($this->session->userdata('user_type') == '1'){
			$this->layout->render('restriction_setup_view', $data);
		}else{
			$this->layout->render('restriction_notice_view');
		}
	}

	public function get_all_data(){
		$data['list'] = $this->restriction_setup_model->get_all_data();

		$this->load->view('restriction_setup_table_view',$data);
	}

	public function save_restriction(){
		$arg = array(
				'user_id' => $this->input->post('user_id'),
				'module' => $this->input->post('module')
			);

		echo $this->restriction_setup_model->save_restriction($arg);
	}

	public function delete_restriction(){
		$arg = array(
				'id' => $this->input->post('id')
			);

		echo $this->restriction_setup_model->delete_restriction($arg); 
	}

}