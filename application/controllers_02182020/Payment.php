<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Payment extends CI_Controller {

	public function __construct(){
		parent::__construct();
		$this->load->model('Payment_model','payment_model');
		$this->load->model('Customer_setup_model','customer_setup_model');
		$this->load->model('Branch_setup_model','branch_setup_model');

		$this->head = $this->site_m->get_header();
	}

	public function index() {
		$user_id = $this->session->userdata('userid');
		if ( empty($user_id) ) redirect('login');
		

		$data['customer'] = $this->customer_setup_model->get_customer();
		$data['payment_accounts'] = $this->site_m->get_by('payment_accounts',"WHERE status = 'ACTIVE'");
		$data['list_main'] = "";
		$data['list_detail'] = "";
		$data['list_check_detail'] = "";
		$data['list_payment_account_detail'] = "";
		$data['mode'] = 'SAVE';
		$data['payment_id'] = "";
		$data['sales'] = "";

		if($this->input->get('mode') == 'EDIT'){
			$data['list_main'] = $this->payment_model->get_main_id($this->input->get('id'));
			$data['list_detail'] = $this->payment_model->get_detail_id($this->input->get('id'));
			$data['list_check_detail'] = $this->payment_model->get_check_detail_id($this->input->get('id'));
			$data['list_payment_account_detail'] = $this->payment_model->get_payment_account_detail_id($this->input->get('id'));
			$data['payment_id'] = $this->input->get('id');
			$data['mode'] = $this->input->get('mode');
			$arg = array(
					'customer_id' => $data['list_main']['customer_id']
			);
			$data['sales'] = $this->payment_model->get_sales($arg);
		}

		$restrictions = $this->site_m->get_result('setup_restriction',array('user_id' => $this->session->userdata('userid'),'module' => 'PAYMENT'));
		
		$this->layout->pagename = 'Create Payment';
		$this->layout->site_js = array('payment_new.js');
		if(count($restrictions) == 0){
			$this->layout->render('payment_view', $data);
		}else{
			$this->layout->render('restriction_notice_view');
		}
	}

	public function get_customers(){
		$result = $this->customer_setup_model->get_customer();

		echo json_encode($result);
	}

	public function get_sales(){
		$arg = array(
				'customer_id' => $this->input->get('customer_id')
			);
		$result = $this->payment_model->get_sales($arg);

		echo json_encode($result);
	}

	public function get_sales_other(){
		$arg = array(
				'customer_id' => $this->input->get('customer_id')
			);
		$result = $this->payment_model->get_sales_other($arg);

		echo json_encode($result);
	}

	public function get_sales_enter(){
		$q = $this->input->get('q');
		$customer_id = $this->input->get('customer_id');		
		$is_multiple = $this->input->get('is_multiple');
		$query_strings = preg_split('/\s+ /', $q);

		$where = "";		 

		foreach($query_strings as $row){
			 $where = "AND reference_no LIKE '%{$this->db->escape_str($row)}%'";

		}
			
		$result = $this->payment_model->get_sales_enter($where,$customer_id,$is_multiple);

		echo json_encode($result);
	}

	
	public function payment_save(){
		$arg = array(
				'data' => json_decode($this->input->post('data'),true),
				'details' => json_decode($this->input->post('details'),true),
				'payment_accounts' => json_decode($this->input->post('payment_accounts'),true),
				'customer_id' => $this->input->post('customer_id'),
				'customer_name' => $this->input->post('customer_name'),
				'trans_date' => date('Y-m-d',strtotime($this->input->post('trans_date'))),
				'total_amount' => str_replace(',','',$this->input->post('total_amount')),
				'remarks' => $this->input->post('remarks'),
				'dr_count' => $this->input->post('dr_count'),
				'payment_amount' => str_replace(',','',$this->input->post('payment_amount')),
				'pamount' => str_replace(',','',$this->input->post('pamount')),
				'payment_type' => $this->input->post('payment_type'),
				'change' => str_replace(',','',$this->input->post('change')),
				'total' => str_replace(',','',$this->input->post('total')),
				'cash_amount' => str_replace(',','',$this->input->post('cash_amount')),
				'check_amount' => str_replace(',','',$this->input->post('check_amount')),
				'reference_no' => $this->input->post('reference_no'),
				'credit_type' => $this->input->post('credit_type'),
				'card_type' => $this->input->post('card_type'),
				'trace_no' => $this->input->post('trace_no'),
				'sales_return_amount' => str_replace(',','',$this->input->post('sales_return_amount')),
				'amount' => str_replace(',','',$this->input->post('amount'))
			);

		echo $this->payment_model->payment_save($arg);
	}

	public function payment_list(){
		$user_id = $this->session->userdata('userid');
		if ( empty($user_id) ) redirect('login');
		

		$data['type'] = "PAYMENT";

		$restrictions = $this->site_m->get_result('setup_restriction',array('user_id' => $this->session->userdata('userid'),'module' => 'PAYMENT'));
		
		$this->layout->pagename = 'Payment';
		$this->layout->site_js = array('payment_list.js');

		if(count($restrictions) == 0){
			$this->layout->render('payment_list_view', $data);
		}else{
			$this->layout->render('restriction_notice_view');
		}
	}

	public function get_payment(){
		$arg = array(
				'datefrom' => date('Y-m-d',strtotime($this->input->post('datefrom'))),
				'dateto' => date('Y-m-d',strtotime($this->input->post('dateto')))
			);

		$data['list_main'] = $this->payment_model->get_main($arg);

		$this->load->view('payment_list_table_view',$data);
	}

	public function run_export(){
		$user_id = $this->session->userdata('userid');
		$branch_id = $this->session->userdata('branch_id');

		$datefrom = date('Y-m-d',strtotime($this->input->get('datefrom')));
		$dateto = date('Y-m-d',strtotime($this->input->get('dateto')));

		$arg = array(
				'datefrom' => $datefrom,
				'dateto' => $dateto
		);
		
		$data['list_main'] =  $this->payment_model->get_main($arg);
	
		$filename = "payment_list_".date('Ymd',strtotime($datefrom)).'-'.date('Ymd',strtotime($dateto));

		header('Content-type: application/vnd.ms-excel');
        header("Content-Disposition: attachment; filename=$filename.xls");

		$this->load->view('payment_list_export_view',$data);
	}

	public function approve(){
		echo $this->sales_model->approve($this->input->post('id'));
	}

	public function payment_details(){
		$data['list_main'] = $this->payment_model->get_main_id($this->input->post('id'));
		$data['list_detail'] = $this->payment_model->get_detail_id($this->input->post('id'));
		$data['list_check_detail'] = $this->payment_model->get_check_detail_id($this->input->post('id'));
		$data['list_payment_account_detail'] = $this->payment_model->get_payment_account_detail_id($this->input->post('id'));

		$this->load->view('payment_list_details_table_view',$data);
	}

	public function print_invoice(){
		$data['title'] = "Print Invoice";
		$data['list_main'] = $this->sales_model->get_main_id($this->uri->segment(3));
		$data['list_detail'] = $this->sales_model->get_detail_id($this->uri->segment(3));
		$data['type'] = "SALES";

		$this->load->view('print_templates/print_invoice_view',$data);
	}

	public function print_payment(){
		$data['title'] = "Print Invoice";
		$data['list_main'] = $this->payment_model->get_main_id($this->uri->segment(3));
		$data['list_detail'] = $this->payment_model->get_detail_id($this->uri->segment(3));
		$data['list_check_detail'] = $this->payment_model->get_check_detail_id($this->uri->segment(3));
		$data['header'] = $this->head;

		$this->load->view('print_templates/print_payment_view',$data);
	}

	public function payment_accounts(){
		$user_id = $this->session->userdata('userid');
		if ( empty($user_id) ) redirect('login');
		

		$restrictions = $this->site_m->get_result('setup_restriction',array('user_id' => $this->session->userdata('userid'),'module' => 'PAYMENTACCOUNTSSETUP'));
		$data['accounts'] = $this->site_m->get_by('acctng_account',"WHERE status = 'ACTIVE'");
		$data['list'] = "";
		$data['mode'] = 'SAVE';
		$data['id'] = $this->input->get('id');

		if($this->input->get('mode') == 'EDIT'){
			$data['list'] = $this->payment_model->get_paymentaccounts($this->input->get('id'));
			$data['mode'] = 'EDIT';
			$data['id'] = $this->input->get('id');
		}
		
		$this->layout->pagename = 'Payment Accounts Setup';
		$this->layout->site_js = array('payment_accounts_setup.js');

		if(count($restrictions) == 0){
			$this->layout->render('payment_accounts_view',$data);
		}else{
			$this->layout->render('restriction_notice_view');
		}
	}

	public function get_all_payment_accounts(){
		$data['list'] = $this->payment_model->get_payment_accounts();

		$this->load->view('payment_account_table_view',$data);
	}

	public function save_payment_account(){
        $arg = array(
        		'payment_account' => $this->input->post('payment_account'),
        		'account_id' => $this->input->post('account_id'),
        		'account_code' => $this->input->post('account_code'),
        		'amount' => str_replace(',','',$this->input->post('amount'))
        );
        echo $this->payment_model->save_payment_account($arg);
	}

	public function update_payment_account(){
		$arg = array(
				'id' => $this->input->post('id'),
        		'payment_account' => $this->input->post('payment_account'),
        		'account_id' => $this->input->post('account_id'),
        		'account_code' => $this->input->post('account_code'),
        		'amount' => str_replace(',','',$this->input->post('amount'))
        );

        echo $this->payment_model->update_payment_account($arg);
	}

	public function delete_payment_account(){
		echo $this->payment_model->delete_payment_account($this->input->post('id'));
	}

	public function payment_modify(){
		$arg = array(
				'payment_id' => $this->input->post('payment_id'),
				'data' => json_decode($this->input->post('data'),true),
				'details' => json_decode($this->input->post('details'),true),
				'payment_accounts' => json_decode($this->input->post('payment_accounts'),true),
				'customer_id' => $this->input->post('customer_id'),
				'customer_name' => $this->input->post('customer_name'),
				'trans_date' => date('Y-m-d',strtotime($this->input->post('trans_date'))),
				'total_amount' => str_replace(',','',$this->input->post('total_amount')),
				'remarks' => $this->input->post('remarks'),
				'dr_count' => $this->input->post('dr_count'),
				'payment_amount' => str_replace(',','',$this->input->post('payment_amount')),
				'pamount' => str_replace(',','',$this->input->post('pamount')),
				'payment_type' => $this->input->post('payment_type'),
				'change' => str_replace(',','',$this->input->post('change')),
				'total' => str_replace(',','',$this->input->post('total')),
				'cash_amount' => str_replace(',','',$this->input->post('cash_amount')),
				'check_amount' => str_replace(',','',$this->input->post('check_amount')),
				'reference_no' => $this->input->post('reference_no'),
				'credit_type' => $this->input->post('credit_type'),
				'card_type' => $this->input->post('card_type'),
				'trace_no' => $this->input->post('trace_no'),
				'sales_return_amount' => str_replace(',','',$this->input->post('sales_return_amount')),
				'amount' => str_replace(',','',$this->input->post('amount'))
			);

		echo $this->payment_model->payment_update($arg);
	}

	public function cancel(){
		$arg = array(
				'id' => $this->input->post('id')
		);

		echo $this->payment_model->cancel($arg);
	}

}