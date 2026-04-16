<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Reports extends CI_Controller {
	
	public function __construct() { 
		parent::__construct();
		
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
		
		$this->load->model('Reports_model', 'reports_m');

		$this->head = $this->site_m->get_header();
	}
	
	// ================================== ITEMS SETUP ================================== 
	public function items_reorder_level() { 
		$user_id = $this->session->userdata('userid');
		$branch_id = $this->session->userdata('branch_id');
		
		/*$data['items_reorder_level'] = $this->reports_m->items_reorder_level($branch_id);*/
		$restrictions = $this->site_m->get_result('setup_restriction',array('user_id' => $this->session->userdata('userid'),'module' => 'REPORT'));
	
		$this->layout->pagename = 'ITEMS RE-ORDER LEVEL SUMMARY';
		$this->layout->site_js = array('report-items-js.js');

		if(count($restrictions) == 0){
			$this->layout->render('reports/items_reorder_level_report_view');
		}else{
			$this->layout->render('restriction_notice_view');
		}
	}

	public function get_item_reorder_level(){
		if ( !$this->input->is_ajax_request() ) { exit('Invalid access!...'); }
		
		$user_id = $this->session->userdata('userid');
		$branch_id = $this->session->userdata('branch_id');
		
		$data['branch_data'] = $this->site_m->get_row('setup_branches', array('id' => $branch_id));
		
		$data['items_reorder_level'] = $this->reports_m->items_reorder_level($branch_id);
		
		$this->load->view('ajax_request_pages/item_reorder_level_table_view', $data);
	}
	
	public function print_item_reorders() { 
		$user_id = $this->session->userdata('userid');
		$branch_id = $this->session->userdata('branch_id');
		
		$data['branch_data'] = $this->site_m->get_row('setup_branches', array('id' => $branch_id));
		$data['items_reorder_level'] = $this->reports_m->items_reorder_level($branch_id);
		
		$this->load->view('print_templates/print_report_item_reorder_view', $data);
	}

	public function run_export_item_reorder_level(){
		$user_id = $this->session->userdata('userid');
		$branch_id = $this->session->userdata('branch_id');

		$data['items_reorder_level'] = $this->reports_m->items_reorder_level($branch_id);
	
		$filename = "item_reorder_level_".$branch_id;

		header('Content-type: application/vnd.ms-excel');
        header("Content-Disposition: attachment; filename=$filename.xls");

		$this->load->view('ajax_request_pages/item_reorder_level_table_view',$data);
	}
	
	
	// ================================== PURCHASE SUMMARY ================================== 
	public function purchase_summary() { 
		$restrictions = $this->site_m->get_result('setup_restriction',array('user_id' => $this->session->userdata('userid'),'module' => 'REPORT'));

		$this->layout->pagename = 'PURCHASE SUMMARY';
		$this->layout->site_js = array('report-purchase-summary-js.js');

		if(count($restrictions) == 0){
			$this->layout->render('reports/purchases_summary_report_view');
		}else{
			$this->layout->render('restriction_notice_view');
		}
	}
	
	public function get_purchase_summary() { 
		if ( !$this->input->is_ajax_request() ) { exit('Invalid access!...'); }
		
		$user_id = $this->session->userdata('userid');
		$branch_id = $this->session->userdata('branch_id');
		
		$data['branch_data'] = $this->site_m->get_row('setup_branches', array('id' => $branch_id));
		
		$data['date_from'] = $date_from = $this->input->post('date_from');
		$data['date_to'] = $date_to = $this->input->post('date_to');
		
		$args = array(
			'branch_id' => $branch_id, 
			'date_from' => $date_from, 
			'date_to' => $date_to
		);
		$data['purchase_summary'] = $this->reports_m->get_purchase_summary($args);
		
		$this->load->view('ajax_request_pages/purchases_summary_table_view', $data);
	}
	
	public function print_purchase_summary($date_from = '', $date_to = '') { 
		$user_id = $this->session->userdata('userid');
		$branch_id = $this->session->userdata('branch_id');
		
		$data['date_from'] = $date_from;
		$data['date_to'] = $date_to;
		
		$data['branch_data'] = $this->site_m->get_row('setup_branches', array('id' => $branch_id));
		
		$args = array(
			'branch_id' => $branch_id, 
			'date_from' => $date_from, 
			'date_to' => $date_to
		);
		$data['purchase_summary'] = $this->reports_m->get_purchase_summary($args);
		$data['header'] = $this->head;
		
		$this->load->view('print_templates/print_report_purchase_summary_view', $data);
	}

	public function run_export_purchase_summary(){
		$user_id = $this->session->userdata('userid');
		$branch_id = $this->session->userdata('branch_id');
		
		$date_from = date('Y-m-d',strtotime($this->input->get('date_from')));
		$date_to = date('Y-m-d',strtotime($this->input->get('date_to')));
		
		$data['branch_data'] = $this->site_m->get_row('setup_branches', array('id' => $branch_id));
		
		$args = array(
			'branch_id' => $branch_id, 
			'date_from' => $date_from, 
			'date_to' => $date_to
		);
		$data['purchase_summary'] = $this->reports_m->get_purchase_summary($args);

		$filename = "purchase_summary_".date('Ymd',strtotime($date_from)).'-'.date('Ymd',strtotime($date_to));

		header('Content-type: application/vnd.ms-excel');
        header("Content-Disposition: attachment; filename=$filename.xls");

        $this->load->view('ajax_request_pages/purchases_summary_table_view', $data);
	}
	
	// ================================== SALES SUMMARY ================================== 
	public function sales_summary() {
		$data['sales_agent'] = $this->site_m->get_result("setup_users", $where = array("status" => 'ACTIVE') );
		$data['customer'] = $this->site_m->get_result("setup_customer", $where = array("status" => 'ACTIVE') );
		$restrictions = $this->site_m->get_result('setup_restriction',array('user_id' => $this->session->userdata('userid'),'module' => 'REPORT'));

		$this->layout->pagename = 'SALES SUMMARY';
		$this->layout->site_js = array('report-sales-summary-js.js');

		if(count($restrictions) == 0){
			$this->layout->render('reports/sales_summary_report_view',$data);
		}else{
			$this->layout->render('restriction_notice_view');
		}
	}
	
	public function get_sales_summary() { 
		if ( !$this->input->is_ajax_request() ) { exit('Invalite access!...'); }
		
		$user_id = $this->session->userdata('userid');
		$branch_id = $this->session->userdata('branch_id');
		
		$data['branch_data'] = $this->site_m->get_row('setup_branches', array('id' => $branch_id));
		
		$date_from = $this->input->post('date_from');
		$date_to = $this->input->post('date_to');
		$sales_agent = $this->input->post('sales_agent');
		$customer = $this->input->post('customer');
		$remarks = str_replace('%20','',trim($this->input->post('remarks')));
		
		$args = array(
			'branch_id' => $branch_id, 
			'date_from' => $date_from, 
			'date_to' => $date_to,
			'sales_agent' => $sales_agent,
			'customer' => $customer,
			'remarks' => $remarks
		);
		$data['sales_summary'] = $this->reports_m->get_sales_summary($args);
		
		$this->load->view('ajax_request_pages/sales_summary_table_view', $data);
	}
	
	public function print_sales_summary($date_from, $date_to,$sales_agent,$customer,$remarks = '') { 
		$user_id = $this->session->userdata('userid');
		$branch_id = $this->session->userdata('branch_id');
		
		$data['date_from'] = $date_from;
		$data['date_to'] = $date_to;
		
		$data['branch_data'] = $this->site_m->get_row('setup_branches', array('id' => $branch_id));
		
		$args = array(
			'branch_id' => $branch_id, 
			'date_from' => $date_from, 
			'date_to' => $date_to,
			'sales_agent' => $sales_agent,
			'customer' => $customer,
			'remarks' => $remarks
		);
		$data['sales_summary'] = $this->reports_m->get_sales_summary($args);
		$data['header'] = $this->head;
		
		$this->load->view('print_templates/print_report_sales_summary_view', $data);
	}

	public function run_export_sales_summary(){
		$user_id = $this->session->userdata('userid');
		$branch_id = $this->session->userdata('branch_id');

		$date_from = date('Y-m-d',strtotime($this->input->get('datefrom')));
		$date_to = date('Y-m-d',strtotime($this->input->get('dateto')));

		$args = array(
			'branch_id' => $branch_id, 
			'date_from' => $date_from, 
			'date_to' => $date_to,
			'sales_agent' => $this->input->get('sales_agent'),
			'customer' => $this->input->get('customer'),
			'remarks' => $this->input->get('remarks')
		);
		
		$data['sales_summary'] = $this->reports_m->get_sales_summary($args);
	
		$filename = "sales_summary_".date('Ymd',strtotime($date_from)).'-'.date('Ymd',strtotime($date_to));

		header('Content-type: application/vnd.ms-excel');
        header("Content-Disposition: attachment; filename=$filename.xls");

		$this->load->view('ajax_request_pages/sales_summary_table_view',$data);
	}

	// ================================== CUSTOMER LEDGER SUMMARY ================================== 
	public function customer_ledger() {
		$data['customer'] = $this->site_m->get_result("setup_customer", $where = array("status" => 'ACTIVE') );
		$restrictions = $this->site_m->get_result('setup_restriction',array('user_id' => $this->session->userdata('userid'),'module' => 'REPORT'));

		$this->layout->pagename = 'CUSTOMER LEDGER';
		$this->layout->site_js = array('report-sales-summary-js.js');

		if(count($restrictions) == 0){
			$this->layout->render('reports/customer_ledger_report_view',$data);
		}else{
			$this->layout->render('restriction_notice_view');
		}
	}

	public function get_customer_ledger() { 
		if ( !$this->input->is_ajax_request() ) { exit('Invalite access!...'); }
		
		$user_id = $this->session->userdata('userid');
		$branch_id = $this->session->userdata('branch_id');
		
		$data['branch_data'] = $this->site_m->get_row('setup_branches', array('id' => $branch_id));
		
		$date_from = $this->input->post('date_from');
		$date_to = $this->input->post('date_to');
		$customer = $this->input->post('customer');
		
		$args = array(
			'branch_id' => $branch_id, 
			'date_from' => $date_from, 
			'date_to' => $date_to,
			'customer' => $customer
		);
		$data['customer_ledger'] = $this->reports_m->get_customer_ledger($args);
		
		$this->load->view('ajax_request_pages/customer_ledger_table_view', $data);
	}

	public function print_customer_ledger($date_from, $date_to,$customer) { 
		$user_id = $this->session->userdata('userid');
		$branch_id = $this->session->userdata('branch_id');
		
		$data['date_from'] = $date_from;
		$data['date_to'] = $date_to;
		
		$data['branch_data'] = $this->site_m->get_row('setup_branches', array('id' => $branch_id));
		
		$args = array(
			'branch_id' => $branch_id, 
			'date_from' => $date_from, 
			'date_to' => $date_to,
			'customer' => $customer
		);
		$data['customer_ledger'] = $this->reports_m->get_customer_ledger($args);
		$data['header'] = $this->head;
		
		$this->load->view('print_templates/print_report_customer_ledger_view', $data);
	}

	public function run_export_customer_ledger(){
		$user_id = $this->session->userdata('userid');
		$branch_id = $this->session->userdata('branch_id');

		$date_from = date('Y-m-d',strtotime($this->input->get('datefrom')));
		$date_to = date('Y-m-d',strtotime($this->input->get('dateto')));

		$args = array(
			'branch_id' => $branch_id, 
			'date_from' => $date_from, 
			'date_to' => $date_to,
			'customer' => $this->input->get('customer'),
		);
		
		$data['customer_ledger'] = $this->reports_m->get_customer_ledger($args);
	
		$filename = "customer_ledger_".date('Ymd',strtotime($date_from)).'-'.date('Ymd',strtotime($date_to));

		header('Content-type: application/vnd.ms-excel');
        header("Content-Disposition: attachment; filename=$filename.xls");

        $this->load->view('ajax_request_pages/customer_ledger_table_view', $data);
	}

	// ================================== TRANSFER SUMMARY ================================== 

	public function transfer_summary() {
		$restrictions = $this->site_m->get_result('setup_restriction',array('user_id' => $this->session->userdata('userid'),'module' => 'REPORT'));

		$this->layout->pagename = 'TRANSFER SUMMARY';
		$this->layout->site_js = array('report-transfer-summary-js.js');

		if(count($restrictions) == 0){
			$this->layout->render('reports/transfer_summary_report_view');
		}else{
			$this->layout->render('restriction_notice_view');
		}
	}
	
	public function get_transfer_summary() { 
		if ( !$this->input->is_ajax_request() ) { exit('Invalite access!...'); }
		
		$user_id = $this->session->userdata('userid');
		$branch_id = $this->session->userdata('branch_id');
		
		$data['branch_data'] = $this->site_m->get_row('setup_branches', array('id' => $branch_id));
		
		$date_from = $this->input->post('date_from');
		$date_to = $this->input->post('date_to');
		
		$args = array(
			'branch_id' => $branch_id, 
			'date_from' => $date_from, 
			'date_to' => $date_to
		);
		$data['transfer_summary'] = $this->reports_m->get_transfer_summary($args);
		
		$this->load->view('ajax_request_pages/transfer_summary_table_view', $data);
	}

	public function print_transfer_summary($date_from = '', $date_to = '') { 
		$user_id = $this->session->userdata('userid');
		$branch_id = $this->session->userdata('branch_id');
		
		$data['date_from'] = $date_from;
		$data['date_to'] = $date_to;
		
		$data['branch_data'] = $this->site_m->get_row('setup_branches', array('id' => $branch_id));
		
		$args = array(
			'branch_id' => $branch_id, 
			'date_from' => $date_from, 
			'date_to' => $date_to
		);
		$data['transfer_summary'] = $this->reports_m->get_transfer_summary($args);
		$data['header'] = $this->head;
		
		$this->load->view('print_templates/print_report_transfer_summary_view', $data);
	}

	public function run_export_transfer_summary(){
		$user_id = $this->session->userdata('userid');
		$branch_id = $this->session->userdata('branch_id');

		$date_from = date('Y-m-d',strtotime($this->input->get('date_from')));
		$date_to = date('Y-m-d',strtotime($this->input->get('date_to')));

		$args = array(
			'branch_id' => $branch_id, 
			'date_from' => $date_from, 
			'date_to' => $date_to
		);
		$data['transfer_summary'] = $this->reports_m->get_transfer_summary($args);
	
		$filename = "transfer_summary_".date('Ymd',strtotime($date_from)).'-'.date('Ymd',strtotime($date_to));

		header('Content-type: application/vnd.ms-excel');
        header("Content-Disposition: attachment; filename=$filename.xls");

        $this->load->view('ajax_request_pages/transfer_summary_table_view', $data);
	}

	// ================================== WITHDRAW SUMMARY ================================== 

	public function withdraw_summary() {
		$restrictions = $this->site_m->get_result('setup_restriction',array('user_id' => $this->session->userdata('userid'),'module' => 'REPORT'));

		$this->layout->pagename = 'WITHDRAW SUMMARY';
		$this->layout->site_js = array('report-withdraw-summary-js.js');

		if(count($restrictions) == 0){
			$this->layout->render('reports/withdraw_summary_report_view');
		}else{
			$this->layout->render('restriction_notice_view');
		}
	}
	
	public function get_withdraw_summary() { 
		if ( !$this->input->is_ajax_request() ) { exit('Invalite access!...'); }
		
		$user_id = $this->session->userdata('userid');
		$branch_id = $this->session->userdata('branch_id');
		
		$data['branch_data'] = $this->site_m->get_row('setup_branches', array('id' => $branch_id));
		
		$date_from = $this->input->post('date_from');
		$date_to = $this->input->post('date_to');
		
		$args = array(
			'branch_id' => $branch_id, 
			'date_from' => $date_from, 
			'date_to' => $date_to
		);
		$data['withdraw_summary'] = $this->reports_m->get_withdraw_summary($args);
		
		$this->load->view('ajax_request_pages/withdraw_summary_table_view', $data);
	}

	public function print_withdraw_summary($date_from = '', $date_to = '') { 
		$user_id = $this->session->userdata('userid');
		$branch_id = $this->session->userdata('branch_id');
		
		$data['date_from'] = $date_from;
		$data['date_to'] = $date_to;
		
		$data['branch_data'] = $this->site_m->get_row('setup_branches', array('id' => $branch_id));
		
		$args = array(
			'branch_id' => $branch_id, 
			'date_from' => $date_from, 
			'date_to' => $date_to
		);
		$data['withdraw_summary'] = $this->reports_m->get_withdraw_summary($args);
		$data['header'] = $this->head;
		
		$this->load->view('print_templates/print_report_withdraw_summary_view', $data);
	}

	public function run_export_withdraw_summary(){
		$user_id = $this->session->userdata('userid');
		$branch_id = $this->session->userdata('branch_id');

		$date_from = date('Y-m-d',strtotime($this->input->get('date_from')));
		$date_to = date('Y-m-d',strtotime($this->input->get('date_to')));

		$args = array(
			'branch_id' => $branch_id, 
			'date_from' => $date_from, 
			'date_to' => $date_to
		);
		$data['withdraw_summary'] = $this->reports_m->get_withdraw_summary($args);

		$filename = "withdraw_summary_".date('Ymd',strtotime($date_from)).'-'.date('Ymd',strtotime($date_to));

		header('Content-type: application/vnd.ms-excel');
        header("Content-Disposition: attachment; filename=$filename.xls");

        $this->load->view('ajax_request_pages/withdraw_summary_table_view', $data);
	}

	// ================================== COMMISSION REPORT ================================== 

	public function commission_report() {
		$restrictions = $this->site_m->get_result('setup_restriction',array('user_id' => $this->session->userdata('userid'),'module' => 'REPORT'));

		$data['users'] = $this->site_m->get_result('setup_users', array('status' => 'ACTIVE'));

		$this->layout->pagename = 'COMMISSION REPORT';
		$this->layout->site_js = array('report-commission-js.js');

		if(count($restrictions) == 0){
			$this->layout->render('reports/commission_report_view',$data);
		}else{
			$this->layout->render('restriction_notice_view');
		}
	}

	public function get_commission_report() { 
		if ( !$this->input->is_ajax_request() ) { exit('Invalite access!...'); }
		
		$user_id = $this->session->userdata('userid');
		$branch_id = $this->session->userdata('branch_id');
				
		$date_from = $this->input->post('date_from');
		$date_to = $this->input->post('date_to');
		$sales_agent = $this->input->post('sales_agent');
		
		$args = array(
			'sales_agent' => $sales_agent, 
			'date_from' => $date_from, 
			'date_to' => $date_to
		);
		$data['sales_agent'] = $sales_agent;
		$data['commission'] = $this->reports_m->get_commission_summary($args);
		
		$this->load->view('ajax_request_pages/commission_report_table_view', $data);
	}

	public function print_commission_report($date_from = '', $date_to = '',$sales_agent = '0') { 
		$user_id = $this->session->userdata('userid');
		$branch_id = $this->session->userdata('branch_id');
		
		$args = array(
			'sales_agent' => $sales_agent, 
			'date_from' => $date_from, 
			'date_to' => $date_to
		);
		$data['date_from'] = $date_from;
		$data['date_to'] = $date_to;
		$data['sales_agent'] = $sales_agent;
		$data['sales_agent_name'] = $this->site_m->get_row('setup_users', array('id' => $sales_agent));
		$data['commission'] = $this->reports_m->get_commission_summary($args);
		$data['header'] = $this->head;
		
		$this->load->view('print_templates/print_report_commission_view', $data);
	}

	public function run_export_commission(){
		$user_id = $this->session->userdata('userid');
		$branch_id = $this->session->userdata('branch_id');

		$datefrom = date('Y-m-d',strtotime($this->input->get('datefrom')));
		$dateto = date('Y-m-d',strtotime($this->input->get('dateto')));
		$sales_agent = $this->input->get('sales_agent');

		$args = array(
				'date_from' => $datefrom,
				'date_to' => $dateto,
				'sales_agent' => $sales_agent
		);
		$data['date_from'] = $datefrom;
		$data['date_to'] = $dateto;
		$data['sales_agent'] = $sales_agent;
		$data['sales_agent_name'] = $this->site_m->get_row('setup_users', array('id' => $sales_agent));
		$data['commission'] = $this->reports_m->get_commission_summary($args);
	
		$filename = "commission_".date('Ymd',strtotime($datefrom)).'-'.date('Ymd',strtotime($dateto));

		header('Content-type: application/vnd.ms-excel');
        header("Content-Disposition: attachment; filename=$filename.xls");

		$this->load->view('commission_export_view',$data);
	}

	// ================================== ITEM RANKING REPORT ================================== 

	public function item_ranking_report() {
		$restrictions = $this->site_m->get_result('setup_restriction',array('user_id' => $this->session->userdata('userid'),'module' => 'REPORT'));

		$data['branch'] = $this->site_m->get_result('setup_branches', array('status' => 'ACTIVE'));
		$data['category'] = $this->site_m->get_result('setup_category', array('status' => 'ACTIVE'));

		$this->layout->pagename = 'ITEM RANKING REPORT';
		$this->layout->site_js = array('report-item-ranking-js.js');

		if(count($restrictions) == 0){
			$this->layout->render('reports/item_ranking_report_view',$data);
		}else{
			$this->layout->render('restriction_notice_view');
		}
	}

	public function get_item_ranking_report() { 
		if ( !$this->input->is_ajax_request() ) { exit('Invalite access!...'); }
		
		$user_id = $this->session->userdata('userid');
		$branch_id = $this->session->userdata('branch_id');
		
		$args = array(
			'branch_id' => $this->input->post('branch_id'), 
			'category_id' => $this->input->post('category_id'),
			'date_from' => $this->input->post('date_from'),
			'date_to' => $this->input->post('date_to')
		);		
		
		$data['items'] = $this->reports_m->get_item_ranking_report($args);
		
		$this->load->view('ajax_request_pages/item_ranking_report_table_view', $data);
	}

	public function print_item_ranking_report($branch_id, $category_id,$date_from,$date_to) { 
		$user_id = $this->session->userdata('userid');
		
		$args = array(
			'branch_id' => $branch_id, 
			'category_id' => $category_id,
			'date_from' => $date_from,
			'date_to' => $date_to
		);
		$data['items'] = $this->reports_m->get_item_ranking_report($args);
		$data['header'] = $this->head;
		
		$this->load->view('print_templates/print_report_item_ranking_view', $data);
	}

	public function run_export_item_ranking(){
		$user_id = $this->session->userdata('userid');
		$branch_id = $this->session->userdata('branch_id');

		$args = array(
			'branch_id' => $this->input->get('branch_id'), 
			'category_id' => $this->input->get('category_id'),
			'date_from' => $this->input->get('date_from'),
			'date_to' => $this->input->get('date_to')
		);
		$data['items'] = $this->reports_m->get_item_ranking_report($args);
	
		$filename = "item_ranking_".$this->input->get('date_from').'_'.$this->input->get('date_to');

		header('Content-type: application/vnd.ms-excel');
        header("Content-Disposition: attachment; filename=$filename.xls");

		$this->load->view('ajax_request_pages/item_ranking_report_table_view',$data);
	}

	// ================================== CUSTOMER RANKING REPORT ================================== 

	public function customer_ranking_report() {
		$restrictions = $this->site_m->get_result('setup_restriction',array('user_id' => $this->session->userdata('userid'),'module' => 'REPORT'));

		$data['branch'] = $this->site_m->get_result('setup_branches', array('status' => 'ACTIVE'));

		$this->layout->pagename = 'CUSTOMER RANKING REPORT';
		$this->layout->site_js = array('report-customer-ranking-js.js');

		if(count($restrictions) == 0){
			$this->layout->render('reports/customer_ranking_report_view',$data);
		}else{
			$this->layout->render('restriction_notice_view');
		}
	}

	public function get_customer_ranking_report() { 
		if ( !$this->input->is_ajax_request() ) { exit('Invalite access!...'); }
		
		$user_id = $this->session->userdata('userid');
		$branch_id = $this->session->userdata('branch_id');
		
		$args = array(
			'branch_id' => $this->input->post('branch_id'),
			'date_from' => $this->input->post('date_from'),
			'date_to' => $this->input->post('date_to')
		);		
		
		$data['customer'] = $this->reports_m->get_customer_ranking_report($args);
		
		$this->load->view('ajax_request_pages/customer_ranking_report_table_view', $data);
	}

	public function print_customer_ranking_report($branch_id,$date_from,$date_to) { 
		$user_id = $this->session->userdata('userid');
		
		$args = array(
			'branch_id' => $branch_id, 
			'date_from' => $date_from,
			'date_to' => $date_to
		);
		$data['customer'] = $this->reports_m->get_customer_ranking_report($args);
		$data['header'] = $this->head;
		
		$this->load->view('print_templates/print_report_customer_ranking_view', $data);
	}

	public function run_export_customer_ranking(){
		$user_id = $this->session->userdata('userid');
		$branch_id = $this->session->userdata('branch_id');

		$args = array(
			'branch_id' => $this->input->get('branch_id'), 
			'category_id' => $this->input->get('category_id'),
			'date_from' => $this->input->get('date_from'),
			'date_to' => $this->input->get('date_to')
		);
		$data['customer'] = $this->reports_m->get_customer_ranking_report($args);
	
		$filename = "customer_ranking_".$this->input->get('date_from').'_'.$this->input->get('date_to');

		header('Content-type: application/vnd.ms-excel');
        header("Content-Disposition: attachment; filename=$filename.xls");

		$this->load->view('ajax_request_pages/customer_ranking_report_table_view',$data);
	}

	// ================================== AR AGING ================================== 
	public function ar_aging() { 
		$user_id = $this->session->userdata('userid');
		$branch_id = $this->session->userdata('branch_id');
		
		$data['branches'] = $this->site_m->get_result("setup_branches",array('status' => 'ACTIVE'));
		$restrictions = $this->site_m->get_result('setup_restriction',array('user_id' => $this->session->userdata('userid'),'module' => 'REPORT'));
	
		$this->layout->pagename = 'ACOUNTS RECEIVABLE AGING';
		$this->layout->site_js = array('report-ar-aging-js.js');

		if(count($restrictions) == 0){
			$this->layout->render('reports/ar_aging_report_view',$data);
		}else{
			$this->layout->render('restriction_notice_view');
		}
	}

	public function get_ar_aging(){
		if ( !$this->input->is_ajax_request() ) { exit('Invalid access!...'); }
		
		$user_id = $this->session->userdata('userid');
		$branch_id = $this->input->post('branch_id');
		
		$data['branch_data'] = $this->site_m->get_row('setup_branches', array('id' => $branch_id));
		
		$data['ar_aging'] = $this->reports_m->get_ar_aging($branch_id);
		
		$this->load->view('ajax_request_pages/ar_aging_table_view', $data);
	}
	
	public function print_ar_aging() { 
		$user_id = $this->session->userdata('userid');
		$branch_id = $this->input->get('branch_id');
		
		$data['branch_data'] = $this->site_m->get_row('setup_branches', array('id' => $branch_id));
		$data['ar_aging'] = $this->reports_m->get_ar_aging($branch_id);
		
		$this->load->view('print_templates/print_report_ar_aging_view', $data);
	}

	public function run_export_ar_aging(){
		$user_id = $this->session->userdata('userid');
		$branch_id = $this->input->get('branch_id');

		$data['ar_aging'] = $this->reports_m->get_ar_aging($branch_id);
	
		$filename = "ar_aging_".$branch_id;

		header('Content-type: application/vnd.ms-excel');
        header("Content-Disposition: attachment; filename=$filename.xls");

		$this->load->view('ajax_request_pages/ar_aging_table_view',$data);
	}

	// ================================== AP AGING ================================== 
	public function ap_aging() { 
		$user_id = $this->session->userdata('userid');
		$branch_id = $this->session->userdata('branch_id');
		
		$data['branches'] = $this->site_m->get_result("setup_branches",array('status' => 'ACTIVE'));
		$restrictions = $this->site_m->get_result('setup_restriction',array('user_id' => $this->session->userdata('userid'),'module' => 'REPORT'));
	
		$this->layout->pagename = 'ACOUNTS PAYABLE AGING';
		$this->layout->site_js = array('report-ap-aging-js.js');

		if(count($restrictions) == 0){
			$this->layout->render('reports/ap_aging_report_view',$data);
		}else{
			$this->layout->render('restriction_notice_view');
		}
	}

	public function get_ap_aging(){
		if ( !$this->input->is_ajax_request() ) { exit('Invalid access!...'); }
		
		$user_id = $this->session->userdata('userid');
		$branch_id = $this->input->post('branch_id');
		
		$data['branch_data'] = $this->site_m->get_row('setup_branches', array('id' => $branch_id));
		
		$data['ap_aging'] = $this->reports_m->get_ap_aging($branch_id);
		
		$this->load->view('ajax_request_pages/ap_aging_table_view', $data);
	}
	
	public function print_ap_aging() { 
		$user_id = $this->session->userdata('userid');
		$branch_id = $this->input->get('branch_id');
		
		$data['branch_data'] = $this->site_m->get_row('setup_branches', array('id' => $branch_id));
		$data['ar_aging'] = $this->reports_m->get_ar_aging($branch_id);
		
		$this->load->view('print_templates/print_report_ar_aging_view', $data);
	}

	public function run_export_ap_aging(){
		$user_id = $this->session->userdata('userid');
		$branch_id = $this->input->post('branch_id');

		$data['ap_aging'] = $this->reports_m->get_ap_aging($branch_id);
	
		$filename = "ap_aging_".$branch_id;

		header('Content-type: application/vnd.ms-excel');
        header("Content-Disposition: attachment; filename=$filename.xls");

		$this->load->view('ajax_request_pages/ap_aging_table_view',$data);
	}
}
