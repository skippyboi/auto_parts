<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Qrcodes extends CI_Controller {

	public function __construct(){
		parent::__construct();
		$this->load->model('Qrcode_model', 'qrcode_model');

		$this->head = $this->site_m->get_header();
	}

	public function index() {
		$user_id = $this->session->userdata('userid');
		if ( empty($user_id) ) redirect('login');
		
		$data['setup_branches'] = $this->site_m->get_result('setup_branches', array('status' => 'ACTIVE'));
		$data['qrcode_id'] = "";
		$data['method'] = "SAVE";

		$restrictions = $this->site_m->get_result('setup_restriction',array('user_id' => $this->session->userdata('userid'),'module' => 'QRCODE'));
		
		$this->layout->pagename = 'Create QR Code List';
		$this->layout->site_js = array('qrcode.js');

		if(count($restrictions) == 0){
			$this->layout->render('qrcode_view', $data);
		}else{
			$this->layout->render('restriction_notice_view');
		}
	}

	public function qrcode_list(){
		$user_id = $this->session->userdata('userid');
		if ( empty($user_id) ) redirect('login');
		
		$data = "";

		$restrictions = $this->site_m->get_result('setup_restriction',array('user_id' => $this->session->userdata('userid'),'module' => 'QRCODE'));
		
		$this->layout->pagename = 'QR Code Lists';
		$this->layout->site_js = array('qrcode_list.js');

		if(count($restrictions) == 0){
			$this->layout->render('qrcode_list_view', $data);
		}else{
			$this->layout->render('restriction_notice_view');
		}
	}

	public function qrcode_save(){
		$arg = array(
				'data' => json_decode($this->input->post('data'),true),
				'remarks' => $this->input->post('remarks'),
				'location' => $this->input->post('location'),
				'title' => $this->input->post('title')
			);

		echo $this->qrcode_model->qrcode_save($arg);
	}

	public function get_qrcode_list(){
		$data['list'] = $this->qrcode_model->get_qrcode_list();

		$this->load->view('qrcode_list_table_view',$data);
	}

	public function print_qrcode(){
		$data['title'] = "Print QR Code";
		$data['main'] = $this->qrcode_model->get_main_id($this->uri->segment(3));
		$data['details'] = $this->qrcode_model->get_detail_id($this->uri->segment(3));
		$data['header'] = $this->head;

		$this->load->view('print_templates/print_qrcode_view',$data);
	}

	public function cancel(){
		$arg = array(
				'id' => $this->input->post('id')
			);
		echo $this->qrcode_model->cancel($arg);
	}
}