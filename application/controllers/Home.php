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

		$this->layout->pagename = 'Home';
		$this->layout->site_js = array('home-js.js');
		$this->layout->render('home_view');
	}
	
	public function users_setup() { 
		$data['setup_branches'] = $this->site_m->get_result('setup_branches', array('type' => 'ST'));
		$data['level'] = $this->site_m->get_result('setup_level', array('status' => 'ACTIVE'));
		$data['mode'] = $this->site_m->get_result('setup_branches',array('status' => 'ACTIVE'));

		$restrictions = $this->site_m->get_result('setup_restriction',array('user_id' => $this->session->userdata('user_type'),'module' => 'USERSETUP'));
		
		$this->layout->pagename = 'Users Setup';
		$this->layout->site_js = array('users-js.js');

		if($this->session->userdata('user_type') == '1'){
			$this->layout->render('user_setup_view', $data);
		}else{
			if(!empty($restrictions)){
				$this->layout->render('user_setup_view', $data);
			}else{
				$this->layout->render('restriction_notice_view');
			}
		}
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

	public function receiving_list() { 
		$this->load->model('Receiving_model', 'receiving_m');
		
		$user_id = $this->session->userdata('userid');
		$branch_id = $this->session->userdata('branch_id');

		$datefrom = date('Y-m-d');
		$dateto = date('Y-m-d');

		$data['datefrom'] = '';
		$data['dateto'] = '';
		
		// $data['receiving_list'] = $this->receiving_m->get_receiving_list();
		$data['po_receiving_list'] = $this->receiving_m->get_receiving_list($branch_id, array('PO'), array('PARTIAL', 'FULL'),$datefrom,$dateto);
		$data['transfer_receiving_list'] = $this->receiving_m->get_receiving_list($branch_id, array('TRANSFER'), array('FULL'),$datefrom,$dateto);
		$data['rejected_receiving_list'] = $this->receiving_m->get_receiving_list($branch_id, array('TRANSFER', 'PO'), array('REJECTED'),$datefrom,$dateto);
		$data['direct_receiving_list'] = $this->receiving_m->get_receiving_list($branch_id, array('DIRECT'), array('FULL'),$datefrom,$dateto);
		
		$data['pending_receiving_transfers'] = $this->receiving_m->get_receiving_transfers($branch_id, 0);
		$data['pending_receiving_po'] = $this->receiving_m->get_receiving_polist($branch_id, array('receiving_status' => 'PENDING'));

		$restrictions = $this->site_m->get_result('setup_restriction',array('user_id' => $this->session->userdata('user_type'),'module' => 'RECEIVING'));
		
		$this->layout->pagename = 'Receiving List';
		$this->layout->site_js = array('receiving-list-js.js');

		if($this->session->userdata('user_type') == '1'){
			$this->layout->render('receiving_list_view', $data);
		}else{
			if(!empty($restrictions)){
				$this->layout->render('receiving_list_view', $data);
			}else{
				$this->layout->render('restriction_notice_view');
			}
		}
	}

	public function receiving_list_new() { 
		$this->load->model('Receiving_model', 'receiving_m');
		
		$user_id = $this->session->userdata('userid');
		$branch_id = $this->session->userdata('branch_id');

		$datefrom = date('Y-m-d',strtotime($this->input->get('datefrom')));
		$dateto = date('Y-m-d',strtotime($this->input->get('dateto')));

		$data['datefrom'] = $datefrom;
		$data['dateto'] = $dateto;
		
		// $data['receiving_list'] = $this->receiving_m->get_receiving_list();
		$data['po_receiving_list'] = $this->receiving_m->get_receiving_list($branch_id, array('PO'), array('PARTIAL', 'FULL'),$datefrom,$dateto);
		$data['transfer_receiving_list'] = $this->receiving_m->get_receiving_list($branch_id, array('TRANSFER'), array('FULL'),$datefrom,$dateto);
		$data['rejected_receiving_list'] = $this->receiving_m->get_receiving_list($branch_id, array('TRANSFER', 'PO'), array('REJECTED'),$datefrom,$dateto);
		$data['direct_receiving_list'] = $this->receiving_m->get_receiving_list($branch_id, array('DIRECT'), array('FULL'),$datefrom,$dateto);
		
		$data['pending_receiving_transfers'] = $this->receiving_m->get_receiving_transfers($branch_id, 0);
		$data['pending_receiving_po'] = $this->receiving_m->get_receiving_polist($branch_id, array('receiving_status' => 'PENDING'));

		$restrictions = $this->site_m->get_result('setup_restriction',array('user_id' => $this->session->userdata('user_type'),'module' => 'RECEIVING'));
		
		$this->layout->pagename = 'Receiving List';
		$this->layout->site_js = array('receiving-list-js.js');

		if($this->session->userdata('user_type') == '1'){
			$this->layout->render('receiving_list_view', $data);
		}else{
			if(!empty($restrictions)){
				$this->layout->render('receiving_list_view', $data);
			}else{
				$this->layout->render('restriction_notice_view');
			}
		}
	}
	
	public function receiving_po() { 
		$this->layout->pagename = 'Receiving PO';
		$this->layout->site_js = array('receiving-po-js.js');
		$this->layout->render('receiving_po_view');
	}
	
	public function receiving_transfers() { 
		$this->load->model('Receiving_model', 'receiving_m');
		
		$user_id = $this->session->userdata('userid');
		$branch_id = $this->session->userdata('branch_id');
	
		$data['pending_receiving_transfers'] = $this->receiving_m->get_receiving_transfers($branch_id, 0);
		$data['received_transfers'] = $this->receiving_m->get_receiving_transfers($branch_id, 1);
		
		$this->layout->pagename = 'Receiving Transfers';
		$this->layout->site_js = array('receiving-transfer-js.js');
		$this->layout->render('receiving_transfers_view', $data);
	}
	

	public function create_receiving() { 
		$data['setup_suppliers'] = $this->site_m->get_result('setup_suppliers', array('status' => 'ACTIVE'));
		$data['setup_branches'] = $this->site_m->get_result('setup_branches', array('mode' => $this->session->userdata('branch_id')));
		$data['session_supplier'] = $this->site_m->get_row('setup_branches',array('id' => $this->session->userdata('branch_id')));
		$data['mode_type'] = "Receiving";

		$this->layout->pagename = 'Receiving';
		$this->layout->site_js = array('purchase-order-js.js','webqr.js','llqrcode.js');
		$this->layout->render('purchase_order_view',$data);
	}

	public function remove_dash(){
		$data['category'] = $this->site_m->get_result('setup_category', array('status' => 'ACTIVE'));

		$this->layout->pagename = 'Remove Dash';
		$this->layout->site_js = array('remove_dash.js');
		$this->layout->render('remove_dash_view',$data);		
	}

	public function update_remove_dash(){
		$arg = array(
			'category_id' => $this->input->post('category_id')
		);

		echo $this->site_m->remove_dash($arg);
	}
}
