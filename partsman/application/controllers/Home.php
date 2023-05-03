<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Home extends CI_Controller {
	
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
	}

	public function index() {
		//$this->site_m->update_bundled();

		$this->layout->pagename = 'Parts Man Home';
		$this->layout->site_js = array('home-js.js');
		$this->layout->render('home_view');
	}
	
	public function purchases() { 
		$data['setup_suppliers'] = $this->site_m->get_result('setup_suppliers', array('status' => 'ACTIVE'));
		$restrictions = $this->site_m->get_result('setup_restriction',array('user_id' => $this->session->userdata('userid'),'module' => 'PURCHASE'));
		
		$this->layout->pagename = 'Purchases';
		$this->layout->site_js = array('purchases-js.js');

		if(count($restrictions) == 0){
			$this->layout->render('purchases_view', $data);
		}else{
			$this->layout->render('restriction_notice_view');
		}
	}

	public function order_list() { 
		$this->load->model('Order_model', 'order_m');
		
		$user_id = $this->session->userdata('userid');
		$branch_id = $this->session->userdata('branch_id');		

		$restrictions = $this->site_m->get_result('setup_restriction',array('user_id' => $this->session->userdata('user_type'),'module' => 'ORDER'));
		
		$this->layout->pagename = 'Order List';
		$this->layout->site_js = array('order-list-js.js');

		if($this->session->userdata('user_type') == '1'){
			$this->layout->render('order_list_view');
		}else{
			if(!empty($restrictions)){
				$this->layout->render('order_list_view');
			}else{
				$this->layout->render('restriction_notice_view');
			}
		}
	}
	

	public function create_order_slip_cash() { 
		$data['setup_suppliers'] = $this->site_m->get_result('setup_suppliers', array('status' => 'ACTIVE'));
		$data['session_supplier'] = $this->site_m->get_row('setup_branches',array('id' => $this->session->userdata('branch_id')));
		$data['z_reading'] = $this->site_m->get_row('z_reading',array('z_reading_date' => date('Y-m-d'),'branch_id' => $this->session->userdata('branch_id')));
		$data['setup_branches'] = $this->site_m->get_row_specific_column_group('setup_branches', array('mode' => $this->session->userdata('branch_id')),'mode');
		$data['branch_mode'] = $data['setup_branches']['mode'];

		$data['main'] = "";
		$data['details'] = "";
		$data['type'] = 'SAVE';

		$this->layout->pagename = 'Order Slip(CASH)';
		$this->layout->site_js = array('order-cash-js.js');
		$this->layout->render('order_slip_cash_view',$data);
	}

	public function create_order_slip_credit() { 
		$data['customers'] = $this->site_m->get_result('setup_customer', array('status' => 'ACTIVE'));
		$data['session_supplier'] = $this->site_m->get_row('setup_branches',array('id' => $this->session->userdata('branch_id')));
		$data['z_reading'] = $this->site_m->get_row('z_reading',array('z_reading_date' => date('Y-m-d'),'branch_id' => $this->session->userdata('branch_id')));
		$data['setup_branches'] = $this->site_m->get_row_specific_column_group('setup_branches', array('mode' => $this->session->userdata('branch_id')),'mode');
		$data['branch_mode'] = $data['setup_branches']['mode'];

		$data['main'] = "";
		$data['details'] = "";
		$data['type'] = 'SAVE';

		$this->layout->pagename = 'Order Slip(CREDIT)';
		$this->layout->site_js = array('order-credit-js.js');
		$this->layout->render('order_slip_credit_view',$data);
	}
}
