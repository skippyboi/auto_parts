<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Returns extends CI_Controller {

	public function __construct(){
		parent::__construct();
		$this->load->model('Return_model','return_model');

		$this->head = $this->site_m->get_header();
	}

	public function index() {
		$user_id = $this->session->userdata('userid');
		if ( empty($user_id) ) redirect('login');
		
		$restrictions = $this->site_m->get_result('setup_restriction',array('user_id' => $this->session->userdata('userid'),'module' => 'RETURN'));
		
		$this->layout->pagename = 'Create Returns';
		$this->layout->site_js = array('return.js');
		if(count($restrictions) == 0){
			$this->layout->render('return_view');
		}else{
			$this->layout->render('restriction_notice_view');
		}
	}

	public function return_list(){
		$user_id = $this->session->userdata('userid');
		if ( empty($user_id) ) redirect('login');

		$restrictions = $this->site_m->get_result('setup_restriction',array('user_id' => $this->session->userdata('userid'),'module' => 'RETURN'));
		
		$this->layout->pagename = 'Returns';
		$this->layout->site_js = array('return_list.js');

		if(count($restrictions) == 0){
			$this->layout->render('return_list_view');
		}else{
			$this->layout->render('restriction_notice_view');
		}
	}

	public function get_returns(){
		$arg = array(
					'branch_id' => $this->session->userdata('branch_id'),
					'date_from' => date('Y-m-d',strtotime($this->input->post('datefrom'))),
					'date_to' => date('Y-m-d',strtotime($this->input->post('dateto'))),
					'type' => $this->input->post('type')
			);
		$data['list_main'] = $this->return_model->get_returns($arg);
		$data['type'] = $this->input->post('type');

		$this->load->view('return_list_table_view',$data);
	}

	public function print_return(){
		$arg = array(
					'id' => $this->uri->segment(3),
					'ref_id' => $this->uri->segment(4),
					'ref_type' => $this->uri->segment(5),
					'branch_id' => $this->session->userdata('branch_id')
			);

		$data['list_main'] = $this->return_model->get_main_id($arg);
		$data['list_detail'] = $this->return_model->get_detail_id($arg);
		$data['reference_no'] = $this->uri->segment(6);
		$data['reference_date'] = $this->uri->segment(7);
		$data['reference_type'] = $this->uri->segment(5);

		$data['header'] = $this->head;

		$this->load->view('print_templates/print_return_customized_view',$data);
	}

	public function get_trans_main(){
		$arg = array(
					'type' => $this->input->get('type'),
					'branch_id' => $this->session->userdata('branch_id')
			);

		$result = $this->return_model->get_trans_main($arg);

		echo json_encode($result);
	}

	public function item_details(){
		$type = $this->input->post('type');
		$reference_id = $this->input->post('reference_id');

		$arg = array(
					'type' => $type,
					'reference_id' => $reference_id,
					'branch_id' => $this->session->userdata('branch_id')
			);
		$data['details'] = $this->return_model->item_details($arg);
		$data['sub_details'] = "";
		if($type == 'SALES'){
			$data['sub_details'] = $this->return_model->sub_details($reference_id);
		}

		$this->load->view('return_item_details_view',$data);
	}

	public function return_save(){
		$arg = array(
					'data' => json_decode($this->input->post('data'),true),
					'type' => $this->input->post('type'),
					'reference_id' => $this->input->post('reference_id'),
					'total_amount' => str_replace(',','',$this->input->post('total_amount')),
					'trans_date' => date('Y-m-d'),
					'remarks' => $this->input->post('remarks'),
					'date_purchased' => $this->input->post('date_purchased'),
					'branch_id' => $this->session->userdata('branch_id'),
					'name_id' => $this->input->post('name_id')
			);
		echo $this->return_model->return_save($arg);
	}

	public function cancel_return(){
		$arg = array(
					'id' => $this->input->post('id'),
					'ref_id' => $this->input->post('ref_id'),
					'ref_type' => $this->input->post('ref_type'),
					'branch_id' => $this->session->userdata('branch_id')
			);
		echo $this->return_model->cancel_return($arg);
	}
}