<?php
defined('BASEPATH')or exit('No direct Script access is allowed');

Class Inventory_branch extends CI_Controller
{
	public function __construct(){
		parent::__construct();

		$this->load->model('Inventory_model', 'inventory_model');
		$this->load->model('Item_setup_model', 'item_setup_model');

		$this->head = $this->site_m->get_header();
	}

	public function index()
	{
		$user_id = $this->session->userdata('userid');
		if(empty($user_id)) redirect('login');

		$data['category'] = $this->item_setup_model->get_category_data();

		$restrictions = $this->site_m->get_result('setup_restriction', array('user_id' =>$this->session->userdata('userid'), 'module' =>'INVENTORY_BRANCH'));

		$this->layout->pagename = 'Inventory Branches';
		$this->layout->site_js = array('inventory_branch.js');	

		if(count($restrictions) == 0)
		{
			$this->layout->render('inventory_branch_view',$data);
		}
		else
		{
			$this->layout->render('restriction_notice_view');
		}
	}

	public function inventory(){
		$data['list'] = $this->inventory_model->get_branch($this->session->userdata('branch_id'),$this->input->post('category_id'));

		$this->load->view('inventory_branches.php',$data);
	}
}