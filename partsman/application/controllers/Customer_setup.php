<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Customer_setup extends CI_Controller {

	public function __construct(){
		parent::__construct();
		$this->load->model('Customer_setup_model', 'customer_setup_model');
	}

	public function index() {
		$user_id = $this->session->userdata('userid');
		if ( empty($user_id) ) redirect('login');
		
		$data['mode'] = 'SAVE';
		$data['id'] = '';
		$data['main'] = '';

		if($this->input->get('mode') == 'EDIT'){
			$data['mode'] = 'EDIT';
			$data['id'] = $this->input->get('id');
			$data['main'] = $this->customer_setup_model->get_customer_id($this->input->get('id'));
		}

		$restrictions = $this->site_m->get_result('setup_restriction',array('user_id' => $this->session->userdata('userid'),'module' => 'CUSTOMERSETUP'));
		
		$this->layout->pagename = 'Customer Setup';
		$this->layout->site_js = array('customer_setup.js');

		if(count($restrictions) == 0){
			$this->layout->render('customer_setup_view', $data);
		}else{
			$this->layout->render('restriction_notice_view');
		}
	}

	public function get_customer(){
		$data['list'] = $this->customer_setup_model->get_customer();
		$data['type'] = '';

		$this->load->view('customer_setup_table_view',$data);
	}

	public function customer_save(){
		$arg = array(
				'customer_name' => $this->input->post('business_name'),
				'address' => $this->input->post('address'),
				'contact_email' => $this->input->post('contact_email'),
				'contact_no' => $this->input->post('contact_no'),
				'contact_person' => $this->input->post('contact_person'),
				'vat' => $this->input->post('vat'),
				'branch_agent' => $this->input->post('branch_agent'),
				'tin_no' => $this->input->post('tin_no'),
				'remarks' => $this->input->post('remarks')
			);

		echo $this->customer_setup_model->customer_save($arg);
	}

	public function customer_delete(){
		$arg = array(
				'id' => $this->input->post('id')
			);
		echo $this->customer_setup_model->customer_delete($arg);
	}

	public function customer_update(){
		$arg = array(
				'customer_id' => $this->input->post('customer_id'),
				'customer_name' => $this->input->post('business_name'),
				'address' => $this->input->post('address'),
				'contact_email' => $this->input->post('contact_email'),
				'contact_no' => $this->input->post('contact_no'),
				'contact_person' => $this->input->post('contact_person'),
				'vat' => $this->input->post('vat'),
				'branch_agent' => $this->input->post('branch_agent'),
				'tin_no' => $this->input->post('tin_no'),
				'remarks' => $this->input->post('remarks')
			);

		echo $this->customer_setup_model->customer_update($arg);
	}

	public function run_export(){
		$user_id = $this->session->userdata('userid');
		$branch_id = $this->session->userdata('branch_id');

		
		$data['list'] = $this->customer_setup_model->get_customer();
		$data['type'] = 'EXPORT';
	
		$filename = "customer_list";

		header('Content-type: application/vnd.ms-excel');
        header("Content-Disposition: attachment; filename=$filename.xls");

		$this->load->view('customer_setup_table_view',$data);
	}
}