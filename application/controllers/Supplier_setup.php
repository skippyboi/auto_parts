<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Supplier_setup extends CI_Controller {

	public function __construct(){
		parent::__construct();
		$this->load->model('Supplier_setup_model', 'supplier_setup_model');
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
			$data['main'] = $this->supplier_setup_model->get_suppliers($this->input->get('id'));
		}

		$restrictions = $this->site_m->get_result('setup_restriction',array('user_id' => $this->session->userdata('user_type'),'module' => 'SUPPLIERSETUP'));
		
		$this->layout->pagename = 'Supplier Setup';
		$this->layout->site_js = array('supplier_setup.js');

		if($this->session->userdata('user_type') == '1'){
			$this->layout->render('supplier_setup_view', $data);
		}else{
			if(!empty($restrictions)){
				$this->layout->render('supplier_setup_view', $data);
			}else{
				$this->layout->render('restriction_notice_view');
			}
		}
	}

	public function get_supplier(){
		$data['list'] = $this->supplier_setup_model->get_supplier();

		$this->load->view('supplier_setup_table_view',$data);
	}

	public function supplier_save(){
		$arg = array(
				'supplier_name' => $this->input->post('business_name'),
				'address' => $this->input->post('address'),
				'contact_email' => $this->input->post('contact_email'),
				'contact_no' => $this->input->post('contact_no')
			);

		echo $this->supplier_setup_model->supplier_save($arg);
	}

	public function supplier_delete(){
		$arg = array(
				'id' => $this->input->post('id')
			);
		echo $this->supplier_setup_model->supplier_delete($arg);
	}

	public function supplier_update(){
		$arg = array(
				'supplier_id' => $this->input->post('supplier_id'),
				'supplier_name' => $this->input->post('business_name'),
				'address' => $this->input->post('address'),
				'contact_email' => $this->input->post('contact_email'),
				'contact_no' => $this->input->post('contact_no')
			);

		echo $this->supplier_setup_model->supplier_update($arg);
	}
}