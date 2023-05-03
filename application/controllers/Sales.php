<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Sales extends CI_Controller {

	public function __construct(){
		parent::__construct();
		$this->load->model('Sales_model', 'sales_model');
		$this->load->model('Customer_setup_model', 'customer_setup_model');

		$this->head = $this->site_m->get_header();
	}

	public function index() {
		$user_id = $this->session->userdata('userid');
		if ( empty($user_id) ) redirect('login');
		

		$data['customer'] = $this->customer_setup_model->get_customer();
		$data['list_main'] = "";
		$data['list_detail'] = "";
		$data['list_bundled'] = "";
		$data['method'] = 'SAVE';
		$data['sales_id'] = "";
		$data['setup_branches'] = $this->site_m->get_result('setup_branches', array('status' => 'ACTIVE'));
		$data['setup_category'] = $this->site_m->get_result('setup_category', array('status' => 'ACTIVE'));
		$data['setup_user'] = $this->site_m->get_result('setup_users', array('status' => 'ACTIVE'));

		$restrictions = $this->site_m->get_result('setup_restriction',array('user_id' => $this->session->userdata('userid'),'module' => 'SALES'));
		
		$this->layout->pagename = 'Create Invoice';
		$this->layout->site_js = array('sales.js');

		if(count($restrictions) == 0){
			$this->layout->render('sales_view', $data);
		}else{
			$this->layout->render('restriction_notice_view');
		}
	}

	public function get_item_enter(){
		$q = $this->input->get('q');
		$category_id = $this->input->get('category_id');		
		$query_strings = preg_split('/\s+ /', $q);

		$where = "";		 

		foreach($query_strings as $row){
			 $where = "AND item_name LIKE '%{$this->db->escape_str($row)}%'";

		}
			
		$result = $this->sales_model->get_item_enter($where);

		echo json_encode($result);
	}

	public function get_item_code_enter(){
		$q = $this->input->get('q');
		$category_id = $this->input->get('category_id');		
		$query_strings = preg_split('/\s+ /', $q);

		$where = "";		 

		foreach($query_strings as $row){
			 $where = "AND item_code LIKE '%{$this->db->escape_str($row)}%'";

		}
			
		$result = $this->sales_model->get_item_enter($where);

		echo json_encode($result);
	}

	public function get_customer_address(){
		$id = $this->input->get('id');

		$result = $this->customer_setup_model->get_customer_address($id);

		echo json_encode($result);
	}

	public function sales_save(){
		$arg = array(
				'data' => json_decode($this->input->post('data'),true),
				'reference_no' => $this->input->post('reference_no'),
				'customer_id' => $this->input->post('customer_id'),
				'customer_name' => $this->input->post('customer_name'),
				'address' => $this->input->post('address'),
				'trans_date' => date('Y-m-d',strtotime($this->input->post('trans_date'))),
				'total_amount' => str_replace(',','',$this->input->post('total_amount')),
				'terms' => $this->input->post('terms'),
				'due_date' => ( trim($this->input->post('due_date')) != '' ) ? date('Y-m-d',strtotime($this->input->post('due_date'))) : date('Y-m-d'),
				'total_vat_sales' => str_replace(',','',$this->input->post('total_vat_sales')),
				'total_vat' => str_replace(',','',$this->input->post('total_vat')),
				'remarks' => $this->input->post('remarks'),
				'po_no' => $this->input->post('po_no'),
				'type' => $this->input->post('type'),
				'commission' => str_replace(',','',$this->input->post('commission')),
				'trans_branch' => $this->input->post('trans_branch'),
				'sales_agent' => $this->input->post('sales_agent')
			);

		echo $this->sales_model->sales_save($arg);
	}

	public function sales_list(){
		$user_id = $this->session->userdata('userid');
		if ( empty($user_id) ) redirect('login');
		

		$data['type'] = "SALES";

		$restrictions = $this->site_m->get_result('setup_restriction',array('user_id' => $this->session->userdata('userid'),'module' => 'SALES'));
		
		$this->layout->pagename = 'Invoices';
		$this->layout->site_js = array('sales_list.js');

		if(count($restrictions) == 0){
			$this->layout->render('sales_list_view', $data);
		}else{
			$this->layout->render('restriction_notice_view');
		}
	}

	public function get_sales(){
		$arg = array(
				'datefrom' => date('Y-m-d',strtotime($this->input->post('datefrom'))),
				'dateto' => date('Y-m-d',strtotime($this->input->post('dateto')))
			);

		$data['list_main'] = $this->sales_model->get_main($arg);
		//$data['count'] = $this->sales_model->count_get_main($arg);
		$data['type'] = "SALES";

		$this->load->view('sales_list_table_view',$data);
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
		
		$data['list_main'] = $this->sales_model->get_main($arg);
		$data['type'] = "SALES";
	
		$filename = "sales_list_".date('Ymd',strtotime($datefrom)).'-'.date('Ymd',strtotime($dateto));

		header('Content-type: application/vnd.ms-excel');
        header("Content-Disposition: attachment; filename=$filename.xls");

		$this->load->view('sales_list_export_view',$data);
	}

	public function approve(){
		echo $this->sales_model->approve($this->input->post('id'));
	}

	public function sales_items_details(){
		$data['list_main'] = $this->sales_model->get_main_id($this->input->post('id'));
		$data['list_detail'] = $this->sales_model->get_detail_id($this->input->post('id'));
		$data['list_bundled'] = $this->sales_model->get_bundled_id($this->input->post('id'));
		$data['type'] = "SALES";

		$this->load->view('sales_list_details_view',$data);
	}

	public function get_due_date(){
		echo date('m/d/Y',strtotime('+'.$this->input->get('terms').' days',strtotime($this->input->get('date'))));
	}

	public function print_invoice(){
		$data['title'] = "Print Invoice";
		$data['list_main'] = $this->sales_model->get_main_id($this->uri->segment(3));
		$data['list_detail'] = $this->sales_model->get_detail_id($this->uri->segment(3));
		$data['list_bundled'] = $this->sales_model->get_bundled_id($this->uri->segment(3));
		$data['header'] = $this->head;
		$data['type'] = "SALES";
		$data['prepared'] = $this->site_m->get_row('setup_users',array('id' => $data['list_main']['prepared_by']));
		$data['approved'] = $this->site_m->get_row('setup_users',array('id' => $data['list_main']['approved_by']));
		$data['customer_address'] = $this->site_m->get_row('setup_customer',array('id' => $data['list_main']['customer_id']));
		$data['mode'] = $this->uri->segment(4);

		$this->load->view('print_templates/print_invoice_view',$data);
	}

	public function cancel(){
		$arg = array(
				'id' => $this->input->post('id')
			);
		echo $this->sales_model->cancel($arg);
	}

	public function modify(){
		$user_id = $this->session->userdata('userid');
		if ( empty($user_id) ) redirect('login');
		

		$data['customer'] = $this->customer_setup_model->get_customer();
		$data['list_main'] = $this->sales_model->get_main_id($this->uri->segment(3));
		$data['list_detail'] = $this->sales_model->get_detail_id($this->uri->segment(3));
		$data['list_bundled'] = $this->sales_model->get_bundled_id($this->uri->segment(3));
		$data['method'] = 'MODIFY';
		$data['sales_id'] = $this->uri->segment(3);
		$data['setup_branches'] = $this->site_m->get_result('setup_branches', array('status' => 'ACTIVE'));
		$data['setup_category'] = $this->site_m->get_result('setup_category', array('status' => 'ACTIVE'));
		$data['setup_user'] = $this->site_m->get_result('setup_users', array('status' => 'ACTIVE'));
		
		$this->layout->pagename = 'Modify Invoice';
		$this->layout->site_js = array('sales.js');
		$this->layout->render('sales_view', $data);
	}

	public function modifym(){
		$user_id = $this->session->userdata('userid');
		if ( empty($user_id) ) redirect('login');
		

		$data['customer'] = $this->customer_setup_model->get_customer();
		$data['list_main'] = $this->sales_model->get_main_id($this->uri->segment(3));
		$data['list_detail'] = $this->sales_model->get_detail_id($this->uri->segment(3));
		$data['list_bundled'] = $this->sales_model->get_bundled_id($this->uri->segment(3));
		$data['method'] = 'MODIFYM';
		$data['sales_id'] = $this->uri->segment(3);
		$data['setup_branches'] = $this->site_m->get_result('setup_branches', array('status' => 'ACTIVE'));
		$data['setup_category'] = $this->site_m->get_result('setup_category', array('status' => 'ACTIVE'));
		$data['setup_user'] = $this->site_m->get_result('setup_users', array('status' => 'ACTIVE'));
		
		$this->layout->pagename = 'Modify Invoice';
		$this->layout->site_js = array('sales.js');
		$this->layout->render('sales_view', $data);
	}

	public function quotation(){
		$user_id = $this->session->userdata('userid');
		if ( empty($user_id) ) redirect('login');
		

		$data['customer'] = $this->customer_setup_model->get_customer();
		$data['list_main'] = "";
		$data['list_detail'] = "";
		$data['method'] = 'SAVE';
		$data['sales_id'] = "";
		$data['setup_branches'] = $this->site_m->get_result('setup_branches', array('status' => 'ACTIVE'));
		$data['setup_category'] = $this->site_m->get_result('setup_category', array('status' => 'ACTIVE'));
		$data['setup_user'] = $this->site_m->get_result('setup_users', array('status' => 'ACTIVE'));

		$restrictions = $this->site_m->get_result('setup_restriction',array('user_id' => $this->session->userdata('userid'),'module' => 'QUOTATION'));
		
		$this->layout->pagename = 'Create Quotation';
		$this->layout->site_js = array('quotation.js');

		if(count($restrictions) == 0){
			$this->layout->render('sales_view', $data);
		}else{
			$this->layout->render('restriction_notice_view');
		}
	}

	public function quotation_list(){
		$user_id = $this->session->userdata('userid');
		if ( empty($user_id) ) redirect('login');
		

		$data['type'] = "QUOTATION";

		$restrictions = $this->site_m->get_result('setup_restriction',array('user_id' => $this->session->userdata('userid'),'module' => 'QUOTATION'));
		
		$this->layout->pagename = 'Quotation';
		$this->layout->site_js = array('quotation_list.js');

		if(count($restrictions) == 0){
			$this->layout->render('sales_list_view', $data);
		}else{
			$this->layout->render('restriction_notice_view');
		}
	}

	public function get_quotation(){
		$arg = array(
				'datefrom' => date('Y-m-d',strtotime($this->input->post('datefrom'))),
				'dateto' => date('Y-m-d',strtotime($this->input->post('dateto')))
			);

		$data['list_main'] = $this->sales_model->get_quotation_main($arg);
		$data['type'] = "QUOTATION";

		$this->load->view('sales_list_table_view',$data);
	}

	public function quotation_items_details(){
		$data['list_main'] = $this->sales_model->get_quotation_main_id($this->input->post('id'));
		$data['list_detail'] = $this->sales_model->get_quotation_detail_id($this->input->post('id'));
		$data['list_bundled'] = $this->sales_model->get_quotation_bundled_id($this->input->post('id'));
		$data['type'] = "QUOTATION";

		$this->load->view('sales_list_details_view',$data);
	}

	public function print_quotation(){
		$data['title'] = "Print Quotation";
		$data['list_main'] = $this->sales_model->get_quotation_main_id($this->uri->segment(3));
		$data['list_detail'] = $this->sales_model->get_quotation_detail_id($this->uri->segment(3));
		$data['list_bundled'] = $this->sales_model->get_quotation_bundled_id($this->uri->segment(3));
		$data['header'] = $this->head;
		$data['type'] = "QUOTATION";
		$data['prepared'] = $this->site_m->get_row('setup_users',array('id' => $data['list_main']['prepared_by']));
		$data['customer_address'] = $this->site_m->get_row('setup_customer',array('id' => $data['list_main']['customer_id']));


		$this->load->view('print_templates/print_quotation_view',$data);
	}

	public function quotation_cancel(){
		$arg = array(
				'id' => $this->input->post('id')
			);
		echo $this->sales_model->quotation_cancel($arg);
	}

	public function quotation_save(){
		$date = $this->input->post('lead_time');

		if($date == ''){
			$date = '';
		}else{
			$date = date('Y-m-d',strtotime($date));
		}

		$arg = array(
				'data' => json_decode($this->input->post('data'),true),
				'reference_no' => $this->input->post('reference_no'),
				'customer_id' => $this->input->post('customer_id'),
				'customer_name' => $this->input->post('customer_name'),
				'address' => $this->input->post('address'),
				'trans_date' => date('Y-m-d',strtotime($this->input->post('trans_date'))),
				'total_amount' => str_replace(',','',$this->input->post('total_amount')),
				'terms' => $this->input->post('terms'),
				'due_date' => ( trim($this->input->post('due_date')) != '' ) ? date('Y-m-d',strtotime($this->input->post('due_date'))) : date('Y-m-d'),
				'total_vat_sales' => str_replace(',','',$this->input->post('total_vat_sales')),
				'total_vat' => str_replace(',','',$this->input->post('total_vat')),
				'remarks' => $this->input->post('remarks'),
				'lead_time' => $date,
				'trans_branch' => $this->input->post('trans_branch')
			);

		echo $this->sales_model->quotation_save($arg);
	}

	public function sales_update(){
		$arg = array(
				'data' => json_decode($this->input->post('data'),true),
				'reference_no' => $this->input->post('reference_no'),
				'customer_id' => $this->input->post('customer_id'),
				'customer_name' => $this->input->post('customer_name'),
				'address' => $this->input->post('address'),
				'trans_date' => date('Y-m-d',strtotime($this->input->post('trans_date'))),
				'total_amount' => str_replace(',','',$this->input->post('total_amount')),
				'terms' => $this->input->post('terms'),
				'due_date' => ( trim($this->input->post('due_date')) != '' ) ? date('Y-m-d',strtotime($this->input->post('due_date'))) : date('Y-m-d'),
				'total_vat_sales' => str_replace(',','',$this->input->post('total_vat_sales')),
				'total_vat' => str_replace(',','',$this->input->post('total_vat')),
				'sales_id' => $this->input->post('sales_id'),
				'remarks' => $this->input->post('remarks'),
				'po_no' => $this->input->post('po_no'),
				'type' => $this->input->post('type'),
				'commission' => str_replace(',','',$this->input->post('commission')),
				'trans_branch' => $this->input->post('trans_branch'),
				'sales_agent' => $this->input->post('sales_agent')
			);

		echo $this->sales_model->sales_update($arg);
	}

	public function sales_updatem(){
		$arg = array(
				'data' => json_decode($this->input->post('data'),true),
				'reference_no' => $this->input->post('reference_no'),
				'customer_id' => $this->input->post('customer_id'),
				'customer_name' => $this->input->post('customer_name'),
				'address' => $this->input->post('address'),
				'trans_date' => date('Y-m-d',strtotime($this->input->post('trans_date'))),
				'total_amount' => str_replace(',','',$this->input->post('total_amount')),
				'terms' => $this->input->post('terms'),
				'due_date' => ( trim($this->input->post('due_date')) != '' ) ? date('Y-m-d',strtotime($this->input->post('due_date'))) : date('Y-m-d'),
				'total_vat_sales' => str_replace(',','',$this->input->post('total_vat_sales')),
				'total_vat' => str_replace(',','',$this->input->post('total_vat')),
				'sales_id' => $this->input->post('sales_id'),
				'remarks' => $this->input->post('remarks'),
				'po_no' => $this->input->post('po_no'),
				'type' => $this->input->post('type'),
				'commission' => str_replace(',','',$this->input->post('commission')),
				'trans_branch' => $this->input->post('trans_branch'),
				'sales_agent' => $this->input->post('sales_agent')
			);

		echo $this->sales_model->sales_updatem($arg);
	}

	public function convert_sales(){
		$user_id = $this->session->userdata('userid');
		if ( empty($user_id) ) redirect('login');
		
		

		$data['customer'] = $this->customer_setup_model->get_customer();
		$data['list_main'] = $this->sales_model->get_quotation_main_id($this->uri->segment(3));
		$data['list_detail'] = $this->sales_model->get_quotation_detail_id($this->uri->segment(3));
		$data['list_bundled'] = $this->sales_model->get_quotation_bundled_id($this->uri->segment(3));
		$data['method'] = 'SAVE';
		$data['sales_id'] = "";
		$data['setup_branches'] = $this->site_m->get_result('setup_branches', array('status' => 'ACTIVE'));
		$data['setup_category'] = $this->site_m->get_result('setup_category', array('status' => 'ACTIVE'));
		$data['setup_user'] = $this->site_m->get_result('setup_users', array('status' => 'ACTIVE'));
		
		$this->layout->pagename = 'Create Invoice';
		$this->layout->site_js = array('convert_sales.js');
		$this->layout->render('sales_view', $data);
	}

	public function get_item_bundled(){
		$result = $this->sales_model->get_item_bundled($this->input->get('item_no'));

		echo json_encode($result);
	}

	public function pickup(){
		$arg = array(
				'id' => $this->input->post('id')
			);
		echo $this->sales_model->pickup($arg);
	}

	public function delivery(){
		$arg = array(
				'id' => $this->input->post('id')
			);
		echo $this->sales_model->delivery($arg);
	}

	public function get_qty(){
		$result = $this->sales_model->get_qty($this->input->get('item_no'));

		echo json_encode($result);
	}
}