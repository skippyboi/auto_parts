<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Withdraw extends CI_Controller {

	public function __construct(){
		parent::__construct();
		$this->load->model('Withdraw_model', 'withdraw_model');
		$this->load->model('Branch_setup_model', 'branch_setup_model');
		$this->load->model("Customer_setup_model",'customer_setup_model');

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

		$this->head = $this->site_m->get_header();
	}

	public function index() {
		$user_id = $this->session->userdata('userid');
		if ( empty($user_id) ) redirect('login');
		

		$data['branch'] = $this->branch_setup_model->get_all_branch_active();
		$data['list_main'] = "";
		$data['list_detail'] = "";
		$data['method'] = 'SAVE';
		$data['withdraw_id'] = "";
		$data['withdraw'] = $this->withdraw_model->get_withdraw_type();
		$data['customer'] = $this->customer_setup_model->get_customer();

		
		$this->layout->pagename = 'Create Withdraw';
		$this->layout->site_js = array('withdraw.js');
		$this->layout->render('withdraw_view', $data);
		
	}

	public function withdraw_list(){
		$user_id = $this->session->userdata('userid');
		if ( empty($user_id) ) redirect('login');
		

		$data['withdraw'] = $this->withdraw_model->get_withdraw_type();
		$restrictions = $this->site_m->get_result('setup_restriction',array('user_id' => $this->session->userdata('user_type'),'module' => 'WITHDRAW'));
		
		$this->layout->pagename = 'Withdraw';
		$this->layout->site_js = array('withdraw_list.js');

		if($this->session->userdata('user_type') == '1'){
			$this->layout->render('withdraw_list_view', $data);
		}else{
			if(!empty($restrictions)){
				$this->layout->render('withdraw_list_view', $data);
			}else{
				$this->layout->render('restriction_notice_view');
			}
		}
	}

	public function get_withdraw(){
		$arg = array(
				'datefrom' => date('Y-m-d',strtotime($this->input->post('datefrom'))),
				'dateto' => date('Y-m-d',strtotime($this->input->post('dateto'))),
				'type' => $this->input->post('type')
			);

		$data['list_main'] = $this->withdraw_model->get_main($arg);

		$this->load->view('withdraw_list_table_view',$data);
		
	}

	public function get_branch_address(){
		echo $this->withdraw_model->get_branch_address($this->input->get('id'));
	}

	public function get_item_enter(){
		$q = $this->input->get('q');		
		$query_strings = preg_split('/\s+ /', $q);

		$where = "";
		 
		foreach($query_strings as $row){
			 $where = "AND setup_items.item_description LIKE '%{$this->db->escape_str($row)}%'";
		}
			
		$result = $this->withdraw_model->get_item_enter($where);

		echo json_encode($result);
	}

	public function get_item_code_enter(){
		$q = $this->input->get('q');		
		$query_strings = preg_split('/\s+ /', $q);

		$where = "";
		 
		foreach($query_strings as $row){
			 $where = "AND item_code LIKE '%{$this->db->escape_str($row)}%'";
		}
			
		$result = $this->withdraw_model->get_item_enter($where);

		echo json_encode($result);
	}

	public function get_item_code_pos_enter(){
		$temp = explode('_',$this->input->get('temp'));
		$item_code = $temp[0];

		$where = "AND id = '{$item_code}'";
					
		$result = $this->withdraw_model->get_item_enter_pos($where);

		echo json_encode($result);
	}

	public function withdraw_save(){
		$arg = array(
				'data' => json_decode($this->input->post('data'),true),
				'reference_no' => $this->input->post('reference_no'),
				'remarks' => $this->input->post('remarks'),
				'branch_id' => $this->session->userdata('branch_id'),
				'trans_date' => date('Y-m-d',strtotime($this->input->post('trans_date'))),
				'total_amount' => str_replace(',','',$this->input->post('total_amount')),
				'requested_by' => $this->input->post('requested_by'),
				'terms' => $this->input->post('terms'),
				'customer_id' => $this->input->post('customer_id'),
				'customer_name' => $this->input->post('customer_name'),
				'product_code' => $this->input->post('product_code'),
				'project_foreman' => $this->input->post('project_foreman')
			);

		echo $this->withdraw_model->withdraw_save($arg);
	}

	public function approve(){
		echo $this->withdraw_model->approve($this->input->post('id'));
	}

	public function withdraw_items_details(){
		$data['list_main'] = $this->withdraw_model->get_main_id($this->input->post('id'));
		$data['list_detail'] = $this->withdraw_model->get_detail_id($this->input->post('id'));

		$this->load->view('withdraw_list_details_view',$data);
	}

	public function print_withdraw(){
		$data['title'] = "Print Withdraw";
		$data['list_main'] = $this->withdraw_model->get_main_id($this->uri->segment(3));
		$data['list_detail'] = $this->withdraw_model->get_detail_id($this->uri->segment(3));
		$data['header'] = $this->head;

		$data['prepared'] = $this->site_m->get_row('setup_users',array('id' => $data['list_main']['prepared_by']));

		$this->load->view('print_templates/print_withdraw_view',$data);
	}

	public function cancel(){
		$arg = array(
				'id' => $this->input->post('id')
			);
		echo $this->withdraw_model->cancel($arg);
	}

	public function modify(){
		$user_id = $this->session->userdata('userid');
		if ( empty($user_id) ) redirect('login');
		

		$data['branch'] = $this->branch_setup_model->get_all_branch_active();
		$data['list_main'] = $this->withdraw_model->get_main_id($this->uri->segment(3));
		$data['list_detail'] = $this->withdraw_model->get_detail_id($this->uri->segment(3));
		$data['method'] = 'MODIFY';
		$data['withdraw_id'] = $this->uri->segment(3);
		$data['withdraw'] = $this->withdraw_model->get_withdraw_type();
		$data['customer'] = $this->customer_setup_model->get_customer();
		
		$this->layout->pagename = 'Modify Withdraw';
		$this->layout->site_js = array('withdraw.js');
		$this->layout->render('withdraw_view', $data);
	}

	public function withdraw_update(){
		$arg = array(
				'data' => json_decode($this->input->post('data'),true),
				'reference_no' => $this->input->post('reference_no'),
				'branch_id' => $this->session->userdata('branch_id'),
				'trans_date' => date('Y-m-d',strtotime($this->input->post('trans_date'))),
				'total_amount' => str_replace(',','',$this->input->post('total_amount')),
				'withdraw_id' => $this->input->post('withdraw_id'),
				'requested_by' => $this->input->post('requested_by'),
				'terms' => $this->input->post('terms'),
				'customer_id' => $this->input->post('customer_id'),
				'customer_name' => $this->input->post('customer_name'),
				'product_code' => $this->input->post('product_code'),
				'project_foreman' => $this->input->post('project_foreman')
			);

		echo $this->withdraw_model->withdraw_update($arg);
	}

	public function withdraw_type_setup(){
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

		$restrictions = $this->site_m->get_result('setup_restriction',array('user_id' => $this->session->userdata('userid'),'module' => 'WITHDRAWTYPESETUP'));
		
		$this->layout->pagename = 'Withdraw Type Setup';
		$this->layout->site_js = array('withdraw_type_setup.js');

		if(count($restrictions) == 0){
			$this->layout->render('withdraw_type_setup_view', $data);
		}else{
			$this->layout->render('restriction_notice_view');
		}
	}

	public function get_withdraw_type(){
		$data['list'] = $this->withdraw_model->get_withdraw_type();

		$this->load->view('withdraw_type_setup_table_view',$data);
	}

	public function type_save(){
		$arg = array(
				'withdraw_type' => $this->input->post('withdraw_type')
			);

		echo $this->withdraw_model->type_save($arg);
	}

	public function type_delete(){
		$arg = array(
				'id' => $this->input->post('id')
		);

		echo $this->withdraw_model->type_delete($arg);
	}

	public function type_update(){
		$arg = array(
				'id' => $this->input->post('withdraw_type_id'),
				'withdraw_type' => $this->input->post('withdraw_type')
			);

		echo $this->withdraw_model->type_update($arg);
	}

	public function print_withdraw_list(){
		$data['title'] = "Print Withdraw List";
		$data['header'] = $this->head;
		
		$arg = array(
				'datefrom' => date('Y-m-d',strtotime($this->input->get('datefrom'))),
				'dateto' => date('Y-m-d',strtotime($this->input->get('dateto'))),
				'type' => $this->input->get('type')
			);


		$data['datefrom'] = date('F j, Y',strtotime($this->input->get('datefrom')));
		$data['dateto'] = date('F j, Y',strtotime($this->input->get('dateto')));
		$data['list_main'] = $this->withdraw_model->get_main($arg);
		$data['type'] = $this->input->get('type');

		$this->load->view('print_templates/print_withdraw_list_view',$data);
	}

	public function run_export(){
		$user_id = $this->session->userdata('userid');
		$branch_id = $this->session->userdata('branch_id');

		$datefrom = date('Y-m-d',strtotime($this->input->get('datefrom')));
		$dateto = date('Y-m-d',strtotime($this->input->get('dateto')));

		$arg = array(
				'datefrom' => $datefrom,
				'dateto' => $dateto,
				'type' => $this->input->get('type')
		);
		
		$data['list_main'] = $this->withdraw_model->get_main($arg);
	
		$filename = "withdraw_list_".date('Ymd',strtotime($datefrom)).'-'.date('Ymd',strtotime($dateto));

		header('Content-type: application/vnd.ms-excel');
        header("Content-Disposition: attachment; filename=$filename.xls");

		$this->load->view('withdraw_list_export_view',$data);
	}


	public function get_inventory_qty(){
		$item_id = $this->input->get('item_id');
		$mode = $this->input->get('mode');
		$bin = $this->input->get('bin');

		echo json_encode($this->withdraw_model->get_inventory_qty($item_id,$mode,$bin));
	}

	public function withdraw_pos() {
		$restrictions = $this->site_m->get_result('setup_restriction',array('user_id' => $this->session->userdata('user_type'),'module' => 'WITHDRAW'));

		$this->layout->pagename = 'Return';
		$this->layout->site_js = array('withdraw_pos.js');

		if($this->session->userdata('user_type') == '1'){
			$this->layout->render('withdraw_pos_view');
		}else{
			if(!empty($restrictions)){
				$this->layout->render('withdraw_pos_view');
			}else{
				$this->layout->render('restriction_notice_view');
			}
		}
	}

	public function save_pos(){
	    $arg = array(
	    	'remarks' => $this->input->post('remarks'),
	    	'item_id' => $this->input->post('item_id'),
	    	'price' => $this->input->post('price'),
	    	'qty' => str_replace(',','',$this->input->post('qty')),
	    	'total_price' => str_replace(',','',$this->input->post('total_price')),
	    	'date_generated' => $this->input->post('date_generated'),
	    	'location_id' => $this->input->post('location_id'),
	    	'bin_location' => $this->input->post('bin_location'),
	    	'mode' => $this->input->post('mode')
	    );

	    echo $this->withdraw_model->save_pos($arg);
	}

	public function get_all_withdraw_pos(){
		$date_from = date('Y-m-d',strtotime($this->input->post('date_from')));
		$date_to = date('Y-m-d',strtotime($this->input->post('date_to')));
		$show_all = $this->input->post('show_all');

		$data['last'] = $this->withdraw_model->get_last_id($date_from,$date_to);
		$data['list'] = $this->withdraw_model->get_all_withdraw_pos($date_from,$date_to,$show_all);

		$this->load->view('withdraw_pos_list_table_view',$data);
	}

	public function get_bin_location(){
		$branch_id = $this->session->userdata('branch_id');
		$item_id = $this->input->get('item_id');

		$result = $this->withdraw_model->get_bin_location($branch_id,$item_id);

		echo json_encode($result);
	}

	public function withdraw_update_remarks(){
		$id = $this->input->post('id');
		$remarks = $this->input->post('remarks');

		echo $this->withdraw_model->update_remarks($id,$remarks);
	}

	public function withdraw_pos_pop_up(){
		$data['item_id'] = $this->input->post('item_id');
		$data['item_description'] = $this->input->post('item_description');
		$data['qty'] = $this->input->post('qty');
		$data['bin_location'] = $this->input->post('bin_location');
		$data['session_mode'] = $this->input->post('mode');
		$data['branch_id'] = $this->input->post('branch_id');
		$data['branch'] = $this->site_m->get_row('setup_branches', array('status' => 'ACTIVE','id' => $this->input->post('branch_id')));
		$data['trans_id'] = $this->input->post('trans_id');
		$data['trans_no'] = str_replace('WD','RX',$this->input->post('trans_no'));

		$this->load->view('withdraw_pos_pop_up_view',$data);
	}

	public function return_item(){
		$arg = array(
			'item_id' => $this->input->post('item_id'),
			'qty' => $this->input->post('qty'),
			'bin_location' => $this->input->post('bin_location'),
			'mode' => $this->input->post('mode'),
			'return_by' => $this->input->post('return_by'),
			'branch_id' => $this->input->post('branch_id'),
			'trans_id' => $this->input->post('trans_id'),
			'trans_no' => $this->input->post('trans_no')
		);

		echo $this->withdraw_model->return_item($arg);
	}

	public function return_list(){
		$user_id = $this->session->userdata('userid');
		if ( empty($user_id) ) redirect('login');
		

		$restrictions = $this->site_m->get_result('setup_restriction',array('user_id' => $this->session->userdata('user_type'),'module' => 'WITHDRAW'));
		
		$this->layout->pagename = 'Return List';
		$this->layout->site_js = array('withdraw_list.js');

		if($this->session->userdata('user_type') == '1'){
			$this->layout->render('returnlist_view');
		}else{
			if(!empty($restrictions)){
				$this->layout->render('returnlist_view');
			}else{
				$this->layout->render('restriction_notice_view');
			}
		}
	}

	public function get_return(){
		$arg = array(
				'datefrom' => date('Y-m-d',strtotime($this->input->post('datefrom'))),
				'dateto' => date('Y-m-d',strtotime($this->input->post('dateto')))
			);

		$data['list'] = $this->withdraw_model->get_return($arg);

		$this->load->view('returnlist_table_view',$data);
		
	}
}