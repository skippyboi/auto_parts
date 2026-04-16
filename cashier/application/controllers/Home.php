<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Home extends CI_Controller {
	
	public function __construct() { 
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
	}

	public function index() {
		//$this->site_m->update_bundled();

		$this->layout->pagename = 'Cashier Home';
		$this->layout->site_js = array('home-js.js');
		$this->layout->render('home_view');
	}

	public function cashier_list() { 
		$this->load->model('Cashier_model', 'cashier_m');
		
		$user_id = $this->session->userdata('userid');
		$branch_id = $this->session->userdata('branch_id');		

		$restrictions = $this->site_m->get_result('setup_restriction',array('user_id' => $this->session->userdata('user_type'),'module' => 'CASHIER'));
		
		$this->layout->pagename = 'Transaction List (ORDER)';
		$this->layout->site_js = array('cashier-list-js.js');

		if($this->session->userdata('user_type') == '1'){
			$this->layout->render('cashier_list_view');
		}else{
			if(!empty($restrictions)){
				$this->layout->render('cashier_list_view');
			}else{
				$this->layout->render('restriction_notice_view');
			}
		}
	}
	

	public function create_cashier() { 
		$data['setup_suppliers'] = $this->site_m->get_result('setup_suppliers', array('status' => 'ACTIVE'));
		$data['session_supplier'] = $this->site_m->get_row('setup_branches',array('id' => $this->session->userdata('branch_id')));
		$data['z_reading'] = $this->site_m->get_row('z_reading',array('z_reading_date' => date('Y-m-d'),'branch_id' => $this->session->userdata('branch_id')));

		$this->layout->pagename = 'Cashier (ORDER)';
		$this->layout->site_js = array('cashier-js.js');
		$this->layout->render('cashier_view',$data);
	}

	public function create_cashier_po() { 
		$data['setup_suppliers'] = $this->site_m->get_result('setup_suppliers', array('status' => 'ACTIVE'));
		$data['session_supplier'] = $this->site_m->get_row('setup_branches',array('id' => $this->session->userdata('branch_id')));
		$data['z_reading'] = $this->site_m->get_row('z_reading',array('z_reading_date' => date('Y-m-d'),'branch_id' => $this->session->userdata('branch_id')));

		$this->layout->pagename = 'Cashier (PO)';
		$this->layout->site_js = array('cashier-po-js.js');
		$this->layout->render('cashier_po_view',$data);
	}

	public function z_reading() { 
		$this->load->model('Cashier_model', 'cashier_m');
		
		$user_id = $this->session->userdata('userid');
		$branch_id = $this->session->userdata('branch_id');		

		$restrictions = $this->site_m->get_result('setup_restriction',array('user_id' => $this->session->userdata('user_type'),'module' => 'REPORTS'));
		
		$this->layout->pagename = 'Z Reading Report';
		$this->layout->site_js = array('z-reading-js.js');

		if($this->session->userdata('user_type') == '1'){
			$this->layout->render('z_reading_view');
		}else{
			if(!empty($restrictions)){
				$this->layout->render('z_reading_view');
			}else{
				$this->layout->render('restriction_notice_view');
			}
		}
	}

	public function get_z_reading(){
		$branch_id = $this->session->userdata('branch_id');
		$datefrom = date('Y-m-d',strtotime($this->input->post('datefrom')));
		$dateto = date('Y-m-d',strtotime($this->input->post('dateto')));

		$data['category'] = $this->cashier_m->get_category_list($datefrom,$dateto);
		$data['salesman'] = $this->cashier_m->get_salesman_list($datefrom,$dateto);

		$this->load->view('z_reading_table_view',$data);
	}

	public function close_transactions(){
		echo $this->cashier_m->close_transactions();
	}

	public function print_z_reading(){
		$data['title'] = "Z Reading";
		$datefrom = date('Y-m-d',strtotime($this->input->get('datefrom')));
		$dateto = date('Y-m-d',strtotime($this->input->get('dateto')));

		$data['category'] = $this->cashier_m->get_category_list($datefrom,$dateto);
		$data['salesman'] = $this->cashier_m->get_salesman_list($datefrom,$dateto);
		$data['header'] = $this->site_m->get_header();

		$this->load->view('print_templates/print_z_reading_view',$data);
	}

	public function statement_account() { 
		$this->load->model('Cashier_model', 'cashier_m');
		
		$user_id = $this->session->userdata('userid');
		$branch_id = $this->session->userdata('branch_id');
		$data['customers'] = $this->site_m->get_result('setup_customer', array('status' => 'ACTIVE'));		

		$restrictions = $this->site_m->get_result('setup_restriction',array('user_id' => $this->session->userdata('user_type'),'module' => 'REPORTS'));
		
		$this->layout->pagename = 'Statement of Account';
		$this->layout->site_js = array('statement-account-js.js');

		if($this->session->userdata('user_type') == '1'){
			$this->layout->render('statement_account_view',$data);
		}else{
			if(!empty($restrictions)){
				$this->layout->render('statement_account_view',$data);
			}else{
				$this->layout->render('restriction_notice_view');
			}
		}
	}

	public function get_customer_transactions(){
		$data['transactions'] = $this->cashier_m->get_customer_transaction($this->input->post('id'));

		$this->load->view('statement_account_table_view',$data);
	}

	public function get_customer_balance(){
		echo $this->cashier_m->get_customer_balance($this->input->post('id'));
	}

	public function print_statement_account(){
		$data['title'] = "Statement of Account";
		$data['customer'] = $this->site_m->get_row('setup_customer',array('id' => $this->input->get('id')));
		$data['transactions'] = $this->cashier_m->get_customer_transaction_unpaid($this->input->get('id'));
		$data['balance'] = $this->cashier_m->get_customer_balance($this->input->get('id'));
		$data['header'] = $this->site_m->get_header();

		$this->load->view('print_templates/print_statement_account_view',$data);
	}

	public function customer_ledger() { 
		$this->load->model('Cashier_model', 'cashier_m');
		
		$user_id = $this->session->userdata('userid');
		$branch_id = $this->session->userdata('branch_id');
		$data['customers'] = $this->site_m->get_result('setup_customer', array('status' => 'ACTIVE'));		

		$restrictions = $this->site_m->get_result('setup_restriction',array('user_id' => $this->session->userdata('user_type'),'module' => 'REPORTS'));
		
		$this->layout->pagename = 'Customer Ledger';
		$this->layout->site_js = array('customer-ledger-js.js');

		if($this->session->userdata('user_type') == '1'){
			$this->layout->render('customer_ledger_view',$data);
		}else{
			if(!empty($restrictions)){
				$this->layout->render('customer_ledger_view',$data);
			}else{
				$this->layout->render('restriction_notice_view');
			}
		}
	}

	public function get_customer_ledger(){
		$data['ledger'] = $this->cashier_m->get_customer_ledger($this->input->post('id'));

		$this->load->view('customer_ledger_table_view',$data);
	}

	public function print_customer_ledger(){
		$data['title'] = "Customer Ledger";
		$data['customer'] = $this->site_m->get_row('setup_customer',array('id' => $this->input->get('id')));
		$data['ledger'] = $this->cashier_m->get_customer_ledger($this->input->get('id'));
		$data['balance'] = $this->cashier_m->get_customer_balance($this->input->get('id'));
		$data['header'] = $this->site_m->get_header();

		$this->load->view('print_templates/print_customer_ledger_view',$data);
	}

	public function cashier_list_po() { 
		$this->load->model('Cashier_model', 'cashier_m');
		
		$user_id = $this->session->userdata('userid');
		$branch_id = $this->session->userdata('branch_id');		

		$restrictions = $this->site_m->get_result('setup_restriction',array('user_id' => $this->session->userdata('user_type'),'module' => 'CASHIER'));
		
		$this->layout->pagename = 'Transaction List (PO)';
		$this->layout->site_js = array('cashier-list-po-js.js');

		if($this->session->userdata('user_type') == '1'){
			$this->layout->render('cashier_list_po_view');
		}else{
			if(!empty($restrictions)){
				$this->layout->render('cashier_list_po_view');
			}else{
				$this->layout->render('restriction_notice_view');
			}
		}
	}

	public function supplier_ledger() { 
		$this->load->model('Cashier_model', 'cashier_m');
		
		$user_id = $this->session->userdata('userid');
		$branch_id = $this->session->userdata('branch_id');
		$data['suppliers'] = $this->site_m->get_result('setup_suppliers', array('status' => 'ACTIVE'));		

		$restrictions = $this->site_m->get_result('setup_restriction',array('user_id' => $this->session->userdata('user_type'),'module' => 'REPORTS'));
		
		$this->layout->pagename = 'Supplier Ledger';
		$this->layout->site_js = array('supplier-ledger-js.js');

		if($this->session->userdata('user_type') == '1'){
			$this->layout->render('supplier_ledger_view',$data);
		}else{
			if(!empty($restrictions)){
				$this->layout->render('supplier_ledger_view',$data);
			}else{
				$this->layout->render('restriction_notice_view');
			}
		}
	}

	public function get_supplier_ledger(){
		$data['ledger'] = $this->cashier_m->get_supplier_ledger($this->input->post('id'));

		$this->load->view('supplier_ledger_table_view',$data);
	}

	public function get_supplier_balance(){
		echo $this->cashier_m->get_supplier_balance($this->input->post('id'));
	}

	public function print_supplier_ledger(){
		$data['title'] = "Supplier Ledger";
		$data['supplier'] = $this->site_m->get_row('setup_suppliers',array('id' => $this->input->get('id')));
		$data['ledger'] = $this->cashier_m->get_supplier_ledger($this->input->get('id'));
		$data['balance'] = $this->cashier_m->get_supplier_balance($this->input->get('id'));
		$data['header'] = $this->site_m->get_header();

		$this->load->view('print_templates/print_supplier_ledger_view',$data);
	}
}
