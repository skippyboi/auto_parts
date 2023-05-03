<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Transfer extends CI_Controller {

	public function __construct(){
		parent::__construct();
		$this->load->model('Transfer_model', 'transfer_model');
		$this->load->model('Branch_setup_model', 'branch_setup_model');

		$this->head = $this->site_m->get_header();
	}

	public function index() {
		$user_id = $this->session->userdata('userid');
		if ( empty($user_id) ) redirect('login');
		

		$data['branch'] = $this->branch_setup_model->get_all_branch_active();
		$data['list_main'] = "";
		$data['list_detail'] = "";
		$data['method'] = 'SAVE';
		$data['transfer_id'] = "";

		$restrictions = $this->site_m->get_result('setup_restriction',array('user_id' => $this->session->userdata('userid'),'module' => 'TRANSFER'));
		
		$this->layout->pagename = 'Create Transfer';
		$this->layout->site_js = array('transfer.js');

		if(count($restrictions) == 0){
			$this->layout->render('transfer_view', $data);
		}else{
			$this->layout->render('restriction_notice_view');
		}
	}

	public function transfer_list(){
		$user_id = $this->session->userdata('userid');
		if ( empty($user_id) ) redirect('login');
		

		$data = NULL;

		$restrictions = $this->site_m->get_result('setup_restriction',array('user_id' => $this->session->userdata('userid'),'module' => 'TRANSFER'));
		
		$this->layout->pagename = 'Transfers';
		$this->layout->site_js = array('transfer_list.js');

		if(count($restrictions) == 0){
			$this->layout->render('transfer_list_view', $data);
		}else{
			$this->layout->render('restriction_notice_view');
		}
	}

	public function get_transfer(){
		$arg = array(
				'datefrom' => date('Y-m-d',strtotime($this->input->post('datefrom'))),
				'dateto' => date('Y-m-d',strtotime($this->input->post('dateto')))
			);

		$data['list_main'] = $this->transfer_model->get_main($arg);

		$this->load->view('transfer_list_table_view',$data);
	}

	public function get_branch_address(){
		echo $this->transfer_model->get_branch_address($this->input->get('id'));
	}

	public function get_item_enter(){
		$q = $this->input->get('q');		
		$query_strings = preg_split('/\s+ /', $q);

		$where = "";
		 
		foreach($query_strings as $row){
			 $where = "AND item_name LIKE '%{$this->db->escape_str($row)}%'";
		}
			
		$result = $this->transfer_model->get_item_enter($where);

		echo json_encode($result);
	}

	public function get_item_code_enter(){
		$q = $this->input->get('q');		
		$query_strings = preg_split('/\s+ /', $q);

		$where = "";
		 
		foreach($query_strings as $row){
			 $where = "AND item_code LIKE '%{$this->db->escape_str($row)}%'";
		}
			
		$result = $this->transfer_model->get_item_enter($where);

		echo json_encode($result);
	}

	public function transfer_save(){
		$arg = array(
				'data' => json_decode($this->input->post('data'),true),
				'reference_no' => $this->input->post('reference_no'),
				'branch_from' => $this->input->post('branch_from'),
				'branch_name_from' => $this->input->post('branch_name_from'),
				'branch_address_from' => $this->input->post('branch_address_from'),
				'branch_to' => $this->input->post('branch_to'),
				'branch_name_to' => $this->input->post('branch_name_to'),
				'branch_address_to' => $this->input->post('branch_address_to'),
				'trans_date' => date('Y-m-d',strtotime($this->input->post('trans_date'))),
				'total_amount' => str_replace(',','',$this->input->post('total_amount')),
				'requested_by' => $this->input->post('requested_by'),
				'particulars' => $this->input->post('particulars')
			);

		echo $this->transfer_model->transfer_save($arg);
	}

	public function approve(){
		echo $this->transfer_model->approve($this->input->post('id'));
	}

	public function transfer_items_details(){
		$data['list_main'] = $this->transfer_model->get_main_id($this->input->post('id'));
		$data['list_detail'] = $this->transfer_model->get_detail_id($this->input->post('id'));

		$this->load->view('transfer_list_details_view',$data);
	}

	public function print_transfer(){
		$data['title'] = "Print Transfer";
		$data['list_main'] = $this->transfer_model->get_main_id($this->uri->segment(3));
		$data['list_detail'] = $this->transfer_model->get_detail_id($this->uri->segment(3));
		$data['header'] = $this->head;

		$data['prepared'] = $this->site_m->get_row('setup_users',array('id' => $data['list_main']['prepared_by']));
		/*$data['received'] = $this->site_m->get_row('setup_users',array('id' => $data['list_main']['received_by']));
		$data['approved'] = $this->site_m->get_row('setup_users',array('id' => $data['list_main']['approved_by']));*/

		$this->load->view('print_templates/print_transfer_view',$data);
	}

	public function cancel(){
		$arg = array(
				'id' => $this->input->post('id')
			);
		echo $this->transfer_model->cancel($arg);
	}

	public function modify(){
		$user_id = $this->session->userdata('userid');
		if ( empty($user_id) ) redirect('login');
		

		$data['branch'] = $this->branch_setup_model->get_all_branch_active();
		$data['list_main'] = $this->transfer_model->get_main_id($this->uri->segment(3));
		$data['list_detail'] = $this->transfer_model->get_detail_id($this->uri->segment(3));
		$data['method'] = 'MODIFY';
		$data['transfer_id'] = $this->uri->segment(3);
		
		$this->layout->pagename = 'Modify Transfer';
		$this->layout->site_js = array('transfer.js');
		$this->layout->render('transfer_view', $data);
	}

	public function transfer_update(){
		$arg = array(
				'data' => json_decode($this->input->post('data'),true),
				'reference_no' => $this->input->post('reference_no'),
				'branch_from' => $this->input->post('branch_from'),
				'branch_name_from' => $this->input->post('branch_name_from'),
				'branch_address_from' => $this->input->post('branch_address_from'),
				'branch_to' => $this->input->post('branch_to'),
				'branch_name_to' => $this->input->post('branch_name_to'),
				'branch_address_to' => $this->input->post('branch_address_to'),
				'trans_date' => date('Y-m-d',strtotime($this->input->post('trans_date'))),
				'total_amount' => str_replace(',','',$this->input->post('total_amount')),
				'transfer_id' => $this->input->post('transfer_id'),
				'requested_by' => $this->input->post('requested_by'),
				'particulars' => $this->input->post('particulars')
			);

		echo $this->transfer_model->transfer_update($arg);
	}

}