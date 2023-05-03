<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Inventory extends CI_Controller {

	public function __construct(){
		parent::__construct();
		$this->load->model('Inventory_model', 'inventory_model');
		$this->load->model('Item_setup_model','item_setup_model');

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
		

		$data['category'] = $this->item_setup_model->get_category_data();
		$data['branch'] = $this->site_m->get_result('setup_branches', array('status' => 'ACTIVE','type' => 'ST'));
		$data['mode'] = $this->site_m->get_result('setup_branches', array('status' => 'ACTIVE'));

		$restrictions = $this->site_m->get_result('setup_restriction',array('user_id' => $this->session->userdata('user_type'),'module' => 'INVENTORY'));
		
		$this->layout->pagename = 'Inventory';
		$this->layout->site_js = array('inventory.js');

		if($this->session->userdata('user_type') == '1'){
			$this->layout->render('inventory_view', $data);
		}else{
			if(!empty($restrictions)){
				$this->layout->render('inventory_view', $data);
			}else{
				$this->layout->render('restriction_notice_view');
			}
		}
	}

	public function inventory(){
		$data['list'] = $this->inventory_model->get_inventory($this->session->userdata('branch_id'));

		$this->load->view('inventory_table_view.php',$data);
	}

	public function stock_card(){
		$arg = array(
				'id' => $this->input->post('id'),
				'branch_id' => $this->input->post('branch_id'),
				'mode' => $this->input->post('mode')
			);
		$data['item_id'] = $this->input->post('id');
		$data['branch_id'] = $this->input->post('branch_id');
		$data['qty'] = $this->input->post('qty');
		$data['name'] = $this->input->post('name');
		$data['mode'] = $this->input->post('mode');
		$data['branch'] = $this->inventory_model->get_branch_name($this->input->post('mode'));
		$data['list'] = $this->inventory_model->get_stock_card($arg);

		$this->load->view('inventory_stock_card_table_view',$data);
	}

	public function print_inventory(){
		$data['title'] = "Print Inventory";
		
		$data['category'] = "";
		$data['list'] =  $this->inventory_model->get_inventory_with_qty_all($this->uri->segment(3),$this->uri->segment(4),$this->uri->segment(5));
		$data['branch'] = $this->site_m->get_row('setup_branches', array('branch_code' => $this->uri->segment(5)));
		$data['header'] = $this->head;

		$this->load->view('print_templates/print_inventory_view',$data);
	}

	public function print_category_inventory(){
		$data['title'] = "Print Inventory";
		
		$data['category'] = $this->site_m->get_row('setup_category', array('id' => $this->uri->segment(3)));
		$data['list'] =  $this->inventory_model->get_inventory_with_qty_category($this->uri->segment(4),$this->uri->segment(3),$this->uri->segment(5),$this->uri->segment(6));
		$data['branch'] = $this->site_m->get_row('setup_branches', array('branch_code' => $this->uri->segment(6)));
		$data['header'] = $this->head;

		$this->load->view('print_templates/print_inventory_view',$data);
	}

	public function forward(){
		echo $this->inventory_model->forward($this->input->post('branch_id'),$this->input->post('mode'));
	}

	public function get_inventory_by_category(){
		$data['list'] = $this->inventory_model->get_inventory_by_category($this->input->post('branch_id'),$this->input->post('category_id'),$this->input->post('with_qty'),$this->input->post('mode'));

		$this->load->view('inventory_table_view.php',$data);
	}

	public function generate(){
		echo $this->inventory_model->generate($this->input->post('branch_id'),$this->input->post('mode'));
	}

	public function run_export(){
		$data['title'] = "Print Inventory";
		
		$data['category'] = "";
		$data['list'] =  $this->inventory_model->get_inventory_with_qty_all_export($this->input->get('branch_id'),$this->input->get('with_qty'),$this->input->get('mode'),$this->input->get('category_id'));
		$data['branch'] = $branch = $this->site_m->get_row('setup_branches', array('id' => $this->input->get('branch_id')));
		$data['mode'] = $mode = $this->input->get('mode');
		$data['header'] = $this->head;

		$filename = "inventory_".$mode;
		
		header('Content-type: application/vnd.ms-excel');
        header("Content-Disposition: attachment; filename=$filename.xml");

        $this->load->view('export_inventory_new_view',$data);
	}

	public function get_inventory_by_item(){
		$data['list'] = $this->inventory_model->get_inventory_by_item($this->input->post('branch_id'),$this->input->post('item_no'),$this->input->post('with_qty'),$this->input->post('mode'));

		$this->load->view('inventory_table_view.php',$data);
	}

	public function print_stock_card(){
		$data['title'] = "Print Stock Card";
		
		$arg = array(
				'id' => $this->uri->segment(3),
				'branch_id' => $this->uri->segment(4),
				'mode' => $this->uri->segment(5)
			);
		$data['list'] = $this->inventory_model->get_stock_card($arg);
		$data['branch'] = $this->site_m->get_row('setup_branches', array('branch_code' => $this->uri->segment(5)));
		$data['item_name'] = $this->site_m->get_row('setup_items',array('id' => $this->uri->segment(3)));
		$data['header'] = $this->head;

		$this->load->view('print_templates/print_stock_card_view',$data);
	}

	public function get_inventory_by_batch(){
		$data['list'] = $this->inventory_model->get_inventory_by_batch($this->session->userdata('branch_id'),$this->input->post('batch_no'),$this->input->post('with_qty'),$this->input->post('mode'));

		$this->load->view('inventory_table_view.php',$data);
	}

	public function print_batch_inventory(){
		$data['title'] = "Print Inventory";
		
		$data['category'] = '';
		$data['list'] =  $this->inventory_model->get_inventory_by_batch($this->uri->segment(4),$this->uri->segment(3),$this->uri->segment(5),$this->uri->segment(6));
		$data['branch'] = $this->site_m->get_row('setup_branches', array('id' => $this->uri->segment(6)));
		$data['header'] = $this->head;

		$this->load->view('print_templates/print_inventory_view',$data);
	}

	public function inventory_inquiry(){
		$user_id = $this->session->userdata('userid');
		if(empty($user_id)) redirect('login');

		$data['branch'] = $this->site_m->get_result('setup_branches', array('status' => 'ACTIVE'));

		$restrictions = $this->site_m->get_result('setup_restriction',array('user_id' => $this->session->userdata('userid'),'module' => 'AUDITTRAIL'));

		$this->layout->pagename = 'Inventory Inquiry';
		$this->layout->site_js = array('inventory.js');

		if(count($restrictions) == 0){
			$this->layout->render('inventory_inquiry_view',$data);
		}else{
			$this->layout->render('restriction_notice_view');
		}
	}

	public function get_item(){
		$data['list'] = $this->inventory_model->get_specific_item($this->input->post('item_id'));

		$this->load->view('inventory_inquiry_table_view',$data);
	}
}