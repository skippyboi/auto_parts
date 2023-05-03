<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Order extends CI_Controller {

	public function __construct() 	{
		parent::__construct();
		$this->load->model('Order_model', 'order_m');
		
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
		
	}
	
	public function get_order(){
		$branch_id = $this->session->userdata('branch_id');
		$datefrom = date('Y-m-d',strtotime($this->input->post('datefrom')));
		$dateto = date('Y-m-d',strtotime($this->input->post('dateto')));

		$data['cash_list'] = $this->order_m->get_order_list($branch_id,$datefrom,$dateto,"CASH");
		$data['credit_list'] = $this->order_m->get_order_list($branch_id,$datefrom,$dateto,"CREDIT");

		$this->load->view('order_list_table_view',$data);
	}

	public function get_cash_tab(){
		$branch_id = $this->session->userdata('branch_id');
		$datefrom = date('Y-m-d',strtotime($this->input->post('datefrom')));
		$dateto = date('Y-m-d',strtotime($this->input->post('dateto')));

		$data['cash_list'] = $this->order_m->get_order_list($branch_id,$datefrom,$dateto,"CASH");

		$this->load->view('cash_table_view',$data);
	}

	public function get_credit_tab(){
		$branch_id = $this->session->userdata('branch_id');
		$datefrom = date('Y-m-d',strtotime($this->input->post('datefrom')));
		$dateto = date('Y-m-d',strtotime($this->input->post('dateto')));

		$data['credit_list'] = $this->order_m->get_order_list($branch_id,$datefrom,$dateto,"CREDIT");

		$this->load->view('credit_table_view',$data);
	}

	public function get_item_desc(){
		$data['setup_branches'] = $this->site_m->get_row_specific_column_group('setup_branches', array('mode' => $this->session->userdata('branch_id')),'mode');
		$data['branch_mode'] = $data['setup_branches']['mode'];
		$data['list'] = $this->order_m->get_item_by_desc($this->input->post('item_desc'));

		$this->load->view('item_list_table_view',$data);
	}

	public function order_save_cash(){
		$arg = array(
			'data' => json_decode($this->input->post('data'),true),
			'customer_id' => $this->input->post('customer_id'),
			'customer_name' => $this->input->post('customer_name'),
			'total_amount' => str_replace(',','',$this->input->post('total_amount'))
		);
		echo $this->order_m->order_save_cash($arg);
	}

	public function print_cash_receipt(){
		$data['title'] = "Print Receipt";
		$data['main'] = $this->order_m->get_main_id($this->input->get('id'));
		$data['details'] = $this->order_m->get_detail_id($this->input->get('id'));

		$this->load->view('print_templates/print_cash_receipt_view',$data);
	}

	public function order_save_credit(){
		$arg = array(
			'data' => json_decode($this->input->post('data'),true),
			'customer_id' => $this->input->post('customer_id'),
			'customer_name' => $this->input->post('customer_name'),
			'total_amount' => str_replace(',','',$this->input->post('total_amount'))
		);
		echo $this->order_m->order_save_credit($arg);
	}

	public function print_credit_receipt(){
		$data['title'] = "Print Receipt";
		$data['main'] = $this->order_m->get_main_id($this->input->get('id'));
		$data['details'] = $this->order_m->get_detail_id($this->input->get('id'));

		$this->load->view('print_templates/print_credit_receipt_view',$data);
	}

	public function get_details(){
		$data['main'] = $this->order_m->get_main_id($this->input->post('id'));
		$data['details'] = $this->order_m->get_detail_id($this->input->post('id'));

		$this->load->view('order_list_details_view',$data);
	}

	public function cancel(){
		$arg = array(
			'id' => $this->input->post('id')
		);
		echo $this->order_m->cancel($arg);
	}

	public function edit_cash(){
		$data['setup_suppliers'] = $this->site_m->get_result('setup_customer', array('status' => 'ACTIVE'));
		$data['session_supplier'] = $this->site_m->get_row('setup_branches',array('id' => $this->session->userdata('branch_id')));
		$data['z_reading'] = $this->site_m->get_row('z_reading',array('z_reading_date' => date('Y-m-d'),'branch_id' => $this->session->userdata('branch_id')));
		$data['setup_branches'] = $this->site_m->get_row_specific_column_group('setup_branches', array('mode' => $this->session->userdata('branch_id')),'mode');
		$data['branch_mode'] = $data['setup_branches']['mode'];

		$data['main'] = $this->order_m->get_main_id($this->input->get('id'));
		$data['details'] = $this->order_m->get_detail_id($this->input->get('id'));
		$data['type'] = 'EDIT';

		$this->layout->pagename = 'Order Slip(CASH)';
		$this->layout->site_js = array('order-cash-js.js');
		$this->layout->render('order_slip_cash_view',$data);
	}

	public function edit_credit(){
		$data['customers'] = $this->site_m->get_result('setup_customer', array('status' => 'ACTIVE'));
		$data['session_supplier'] = $this->site_m->get_row('setup_branches',array('id' => $this->session->userdata('branch_id')));
		$data['z_reading'] = $this->site_m->get_row('z_reading',array('z_reading_date' => date('Y-m-d'),'branch_id' => $this->session->userdata('branch_id')));
		$data['setup_branches'] = $this->site_m->get_row_specific_column_group('setup_branches', array('mode' => $this->session->userdata('branch_id')),'mode');
		$data['branch_mode'] = $data['setup_branches']['mode'];

		$data['main'] = $this->order_m->get_main_id($this->input->get('id'));
		$data['details'] = $this->order_m->get_detail_id($this->input->get('id'));
		$data['customer_id'] = $this->input->get('customer_id');
		$data['type'] = 'EDIT';

		$this->layout->pagename = 'Order Slip(CREDIT)';
		$this->layout->site_js = array('order-credit-js.js');
		$this->layout->render('order_slip_credit_view',$data);
	}

	public function order_update_cash(){
		$arg = array(
			'trans_id' => $this->input->post('trans_id'),
			'data' => json_decode($this->input->post('data'),true),
			'customer_id' => $this->input->post('customer_id'),
			'customer_name' => $this->input->post('customer_name'),
			'total_amount' => str_replace(',','',$this->input->post('total_amount'))
		);
		echo $this->order_m->order_update_cash($arg);
	}

	public function order_update_credit(){
		$arg = array(
			'trans_id' => $this->input->post('trans_id'),
			'data' => json_decode($this->input->post('data'),true),
			'customer_id' => $this->input->post('customer_id'),
			'customer_name' => $this->input->post('customer_name'),
			'total_amount' => str_replace(',','',$this->input->post('total_amount'))
		);
		echo $this->order_m->order_update_credit($arg);
	}
}
