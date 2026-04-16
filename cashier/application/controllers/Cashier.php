<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Cashier extends CI_Controller {

	public function __construct() 	{
		parent::__construct();
		$this->load->model('Cashier_model', 'cashier_m');
		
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
	
	public function get_cashier(){
		$branch_id = $this->session->userdata('branch_id');
		$datefrom = date('Y-m-d',strtotime($this->input->post('datefrom')));
		$dateto = date('Y-m-d',strtotime($this->input->post('dateto')));

		$data['cashier_list'] = $this->cashier_m->get_cashier_list($branch_id,$datefrom,$dateto);

		$this->load->view('cashier_list_table_view',$data);
	}

	public function get_transactions(){
		$temp = $this->input->get('temp');
		
		$where = "AND trans_no = '{$temp}'";
					
		$result = $this->cashier_m->get_transactions($where);

		echo json_encode($result);
	}

	public function get_order_main(){
		echo json_encode($this->cashier_m->get_order_main_id($this->input->get('trans_id')));
	}

	public function get_order_details(){
		echo json_encode($this->cashier_m->get_order_detail_id($this->input->get('trans_id')));
	}

	public function cashier_save(){
		$arg = array(
			'order_id' => $this->input->post('order_id'),
			'or_no' => $this->input->post('or_no'),
			'data' => json_decode($this->input->post('data'),true),
			'customer_id' => $this->input->post('customer_id'),
			'customer_name' => $this->input->post('customer_name'),
			'total_amount' => str_replace(',','',$this->input->post('total_amount')),
			'discount' => str_replace(',','',$this->input->post('discount')),
			'due' => str_replace(',','',$this->input->post('due')),
			'amount_paid' => str_replace(',','',$this->input->post('amount_paid')),
			'change' => str_replace(',','',$this->input->post('change')),
			'payment_method' => $this->input->post('payment_method'),
			'check_no' => $this->input->post('check_no')
		);
		echo $this->cashier_m->cashier_save($arg);
	}

	public function get_details(){
		$data['main'] = $this->cashier_m->get_main_id($this->input->post('id'));
		$data['details'] = $this->cashier_m->get_detail_id($this->input->post('id'));

		$this->load->view('cashier_list_details_view',$data);
	}

	public function cancel(){
		$arg = array(
			'id' => $this->input->post('id')
		);
		echo $this->cashier_m->cancel($arg);
	}

	public function cash_tab(){
		$data['cash_list'] = $this->cashier_m->get_order_list("UNPAID","CASH");

		$this->load->view('cash_table_view',$data);
	}

	public function credit_tab(){
		$data['credit_list'] = $this->cashier_m->get_order_list("UNPAID","CREDIT");

		$this->load->view('credit_table_view',$data);
	}

	public function po_tab(){
		$data['po_list'] = $this->cashier_m->get_po_list();

		$this->load->view('po_table_view',$data);
	}

	public function get_total_sales(){
		$branch_id = $this->session->userdata('branch_id');
		$datefrom = date('Y-m-d',strtotime($this->input->post('datefrom')));
		$dateto = date('Y-m-d',strtotime($this->input->post('dateto')));

		echo $this->cashier_m->get_total_sales($branch_id,$datefrom,$dateto);
	}

	public function get_total_unpaid(){
		$branch_id = $this->session->userdata('branch_id');
		$datefrom = date('Y-m-d',strtotime($this->input->post('datefrom')));
		$dateto = date('Y-m-d',strtotime($this->input->post('dateto')));

		echo $this->cashier_m->get_total_unpaid($branch_id,$datefrom,$dateto);
	}

	public function get_total_ordered(){
		$branch_id = $this->session->userdata('branch_id');
		$datefrom = date('Y-m-d',strtotime($this->input->post('datefrom')));
		$dateto = date('Y-m-d',strtotime($this->input->post('dateto')));

		echo $this->cashier_m->get_total_ordered($branch_id,$datefrom,$dateto);
	}

	public function get_po_main(){
		echo json_encode($this->cashier_m->get_po_main_id($this->input->get('trans_id')));
	}

	public function get_po_details(){
		echo json_encode($this->cashier_m->get_po_detail_id($this->input->get('trans_id')));
	}

	public function cashier_po_save(){
		$arg = array(
			'po_id' => $this->input->post('po_id'),
			'or_no' => $this->input->post('or_no'),
			'data' => json_decode($this->input->post('data'),true),
			'supplier_id' => $this->input->post('supplier_id'),
			'supplier_name' => $this->input->post('supplier_name'),
			'total_amount' => str_replace(',','',$this->input->post('total_amount')),
			'discount' => str_replace(',','',$this->input->post('discount')),
			'due' => str_replace(',','',$this->input->post('due')),
			'amount_paid' => str_replace(',','',$this->input->post('amount_paid')),
			'change' => str_replace(',','',$this->input->post('change')),
			'payment_method' => $this->input->post('payment_method'),
			'check_no' => $this->input->post('check_no')
		);
		echo $this->cashier_m->cashier_po_save($arg);
	}

	public function get_cashier_po(){
		$branch_id = $this->session->userdata('branch_id');
		$datefrom = date('Y-m-d',strtotime($this->input->post('datefrom')));
		$dateto = date('Y-m-d',strtotime($this->input->post('dateto')));

		$data['cashier_list'] = $this->cashier_m->get_cashier_list_po($branch_id,$datefrom,$dateto);

		$this->load->view('cashier_list_po_table_view',$data);
	}

	public function get_total_purchased(){
		$branch_id = $this->session->userdata('branch_id');
		$datefrom = date('Y-m-d',strtotime($this->input->post('datefrom')));
		$dateto = date('Y-m-d',strtotime($this->input->post('dateto')));

		echo $this->cashier_m->get_total_purchased($branch_id,$datefrom,$dateto);
	}

	public function get_total_punpaid(){
		$branch_id = $this->session->userdata('branch_id');
		$datefrom = date('Y-m-d',strtotime($this->input->post('datefrom')));
		$dateto = date('Y-m-d',strtotime($this->input->post('dateto')));

		echo $this->cashier_m->get_total_punpaid($branch_id,$datefrom,$dateto);
	}

	public function get_total_disbursed(){
		$branch_id = $this->session->userdata('branch_id');
		$datefrom = date('Y-m-d',strtotime($this->input->post('datefrom')));
		$dateto = date('Y-m-d',strtotime($this->input->post('dateto')));

		echo $this->cashier_m->get_total_disbursed($branch_id,$datefrom,$dateto);
	}

	public function get_details_po(){
		$data['main'] = $this->cashier_m->get_po_main_id($this->input->post('id'));
		$data['details'] = $this->cashier_m->get_po_detail_id($this->input->post('id'));

		$this->load->view('cashier_list_po_details_view',$data);
	}
}
