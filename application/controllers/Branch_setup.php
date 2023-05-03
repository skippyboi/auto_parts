<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Branch_setup extends CI_Controller {

	public function __construct(){
		parent::__construct();
		$this->load->model('Branch_setup_model', 'branch_setup_model');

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
		
		$data['supplier'] = $this->site_m->get_result('setup_suppliers',array('status' => 'ACTIVE'));
		$data['mode'] = $this->site_m->get_result('setup_branches',array('status' => 'ACTIVE'));

		$restrictions = $this->site_m->get_result('setup_restriction',array('user_id' => $this->session->userdata('user_type'),'module' => 'BRANCHSETUP'));
		
		$this->layout->pagename = 'Branch Setup';
		$this->layout->site_js = array('branch_setup.js');

		if($this->session->userdata('user_type') == '1'){
			$this->layout->render('branch_setup_view',$data);
		}else{
			if(!empty($restrictions)){
				$this->layout->render('branch_setup_view',$data);
			}else{
				$this->layout->render('restriction_notice_view');
			}
		}
	}

	public function get_all_data(){
		$data['list'] = $this->branch_setup_model->get_all_data();

		$this->load->view('branch_setup_table_view',$data);
	}

	public function save_project(){
		$arg = array(
				'branch_code' => $this->input->post('branch_code'),
				'branch_name' => $this->input->post('project_name'),
				'location' => $this->input->post('location'),
				'city' => $this->input->post('city'),
				'supplier_id' => $this->input->post('supplier_id'),
				'type' => $this->input->post('type'),
				'mode' => $this->input->post('mode')
			);

		echo $this->branch_setup_model->save_project($arg);
	}

	public function update_project(){
		$arg = array(
				'id' => $this->input->post('id'),
				'project_code' => $this->input->post('project_code'),
				'project_name' => $this->input->post('project_name'),
				'location' => $this->input->post('location'),
				'city' => $this->input->post('city'),
				'supplier_id' => $this->input->post('supplier_id'),
				'type' => $this->input->post('type'),
				'mode' => $this->input->post('mode')
			);

		echo $this->branch_setup_model->update_project($arg);
	}

	public function delete_project(){
		$arg = array(
				'id' => $this->input->post('id')
			);

		echo $this->branch_setup_model->delete_project($arg); 
	}

}